<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendOtpRequest;
use App\Http\Requests\ResetPasswordByPhoneRequest;
use App\Models\User;
use App\Notifications\OtpSmsNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    protected $otpTtlMinutes = 5;
    protected $maxSendsPerHour = 5;

    public function sendOtp(SendOtpRequest $request)
    {
        $phone = $request->phone;


        $user = User::where('phone', $phone)->first();
        if (!$user) {
            return response()->json(['message' => 'رقم التليفون غير مسجل'], 404);
        }

        $oneHourAgo = Carbon::now()->subHour();
        $sendsCount = DB::table('phone_otps')
            ->where('phone', $phone)
            ->where('created_at', '>=', $oneHourAgo)
            ->count();

        if ($sendsCount >= $this->maxSendsPerHour) {
            return response()->json(['message' => 'تم الوصول للحد الأقصى لطلبات الاسترجاع، حاول لاحقًا'], 429);
        }

        $plainOtp = random_int(100000, 999999);

        $otpHash = Hash::make($plainOtp);
        $expiresAt = Carbon::now()->addMinutes($this->otpTtlMinutes);

        DB::table('phone_otps')->insert([
            'phone' => $phone,
            'otp_hash' => $otpHash,
            'expires_at' => $expiresAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        try {
            $user->notify(new OtpSmsNotification($plainOtp, $this->otpTtlMinutes));

            $response = ['message' => 'تم إرسال رمز التحقق إلى رقم التليفون.'];

            if (config('app.debug') && !config('services.vonage.key')) {
                $response['otp'] = $plainOtp;
                $response['note'] = 'OTP shown because Vonage is not configured';
            }

            return response()->json($response, 200);

        } catch (\Exception $e) {

            DB::table('phone_otps')->where('phone', $phone)->where('expires_at', $expiresAt)->delete();

            Log::error('Failed to send OTP SMS', [
                'phone' => $phone,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'message' => 'فشل إرسال الرسالة، حاول لاحقًا',
                'error' => $e->getMessage(),
                'phone_format' => 'تأكد أن الرقم بصيغة دولية مثل: +201234567890'
            ], 500);
        }
    }

    public function resetPassword(ResetPasswordByPhoneRequest $request)
    {
        $phone = $request->phone;
        $otp = $request->otp;
        $newPassword = $request->password;

        $record = DB::table('phone_otps')
            ->where('phone', $phone)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$record) {
            return response()->json(['message' => 'رمز التحقق غير موجود أو انتهت صلاحيته'], 404);
        }

        if (Carbon::now()->greaterThan(Carbon::parse($record->expires_at))) {

            DB::table('phone_otps')->where('id', $record->id)->delete();
            return response()->json(['message' => 'رمز التحقق انتهت صلاحيته'], 410);
        }

        if (!Hash::check($otp, $record->otp_hash)) {

            DB::table('phone_otps')->where('id', $record->id)->increment('attempts');

            if ($record->attempts + 1 >= 5) {
                DB::table('phone_otps')->where('id', $record->id)->delete();
            }

            return response()->json(['message' => 'رمز التحقق غير صحيح'], 422);
        }

        $user = User::where('phone', $phone)->first();
        if (!$user) {
            return response()->json(['message' => 'المستخدم غير موجود'], 404);
        }

        $user->password = Hash::make($newPassword);
        $user->save();

        if (method_exists($user, 'tokens')) {
            $user->tokens()->delete();
        }

        DB::table('phone_otps')->where('id', $record->id)->delete();

        return response()->json(['message' => 'تم تغيير كلمة المرور بنجاح'], 200);
    }
}
