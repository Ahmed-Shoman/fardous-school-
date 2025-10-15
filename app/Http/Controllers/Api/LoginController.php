<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(LoginRequest $request)
    {

        $user = User::where('national_id', $request->national_id)->first();

        if (!$user) {
            return ApiResponse::sendResponse(404, 'الرقم القومي غير صحيح');
        }

        if (!Hash::check($request->password, $user->password)) {
            return ApiResponse::sendResponse(401, 'كلمة المرور غير صحيحة');
        }

        if (!$user->is_active) {
            return ApiResponse::sendResponse(403, 'الحساب غير مفعل، برجاء مراجعة الإدارة');
        }

        $token = $user->createToken('api_token')->plainTextToken;

        return ApiResponse::sendResponse(200, 'تم تسجيل الدخول بنجاح', [
            'user_id' => $user->id,
            'name'    => $user->name,
            'email'   => $user->email,
            'phone'   => $user->phone,
            'role'    => 'student',
            'token'   => $token,
        ]);
    }
    public function logout()
    {
        $user = auth()->user();

        if ($user) {
            $user->currentAccessToken()->delete();
            return ApiResponse::sendResponse(200, 'تم تسجيل الخروج بنجاح');
        }

        return ApiResponse::sendResponse(401, 'غير مصرح');
    }
}
