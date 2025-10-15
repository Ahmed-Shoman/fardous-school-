<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegistrationStep1Request;
use App\Http\Requests\RegistrationStep2Request;

class RegistrationController extends Controller
{
    public function step1(RegistrationStep1Request $request)
    {
        try {
            $nationalId = $request->national_id;
            $code = $request->code;

            $user = User::where('national_id', $nationalId)
                ->where('code', $code)
                ->first();

            if (!$user) {
                return ApiResponse::sendResponse(
                    404,
                    'الكود أو الرقم القومي غير صحيح أو غير مسجل بواسطة الإدارة'
                );
            }

            if (!$user->is_active) {
                return ApiResponse::sendResponse(
                    403,
                    'الحساب غير مفعل، برجاء مراجعة الإدارة'
                );
            }

            $token = $user->createToken('student_register')->plainTextToken;

            return ApiResponse::sendResponse(
                200,
                'تم التحقق بنجاح، يمكنك المتابعة للخطوة التالية',
                [
                    'token' => $token,
                    'name'   => $user->name,
                    'email'  => $user->email,
                    'role'   => 'student',
                    'next_step' => 'step2',
                ]
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء معالجة الطلب'
            );
        }
    }


    public function step2(RegistrationStep2Request  $request)
    {
        try {

            $user = auth()->user();

            if (!$user->is_active) {
                return ApiResponse::sendResponse(
                    403,
                    'الحساب غير مفعل، برجاء مراجعة الإدارة'
                );
            }

            $data = [
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
            ];

            $user->update($data);

            $token = $user->createToken('student_app')->plainTextToken;

            return ApiResponse::sendResponse(
                200,
                'تم تسجيل الحساب بنجاح',
                [
                    'token' => $token,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => 'student',
                ]
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء معالجة الطلب'
            );
        }
    }
}
