<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Helpers\ApiResponse;
use App\Http\Resources\StudentProfileResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        if (!$user) {
            return ApiResponse::sendResponse(401, 'غير مصرح، برجاء تسجيل الدخول');
        }

        return ApiResponse::sendResponse(
            200, 
            'تم جلب البيانات بنجاح', 
            new StudentProfileResource($user)
        );
    }

    public function update(UpdateProfileRequest $request)
    {
        try {
            $user = auth()->user();

            if (!$user) {
                return ApiResponse::sendResponse(401, 'غير مصرح، برجاء تسجيل الدخول');
            }

            $allowedFields = [
                'email',
                'phone',
                'religion',
                'birth_date',
                'father_name',
                'father_phone',
                'father_national_id',
                'father_job',
                'father_address',
                'mother_name',
                'mother_phone',
                'mother_national_id',
                'mother_job',
                'mother_address',
                'guardian_name',
                'guardian_address',
            ];

            $data = [];
            foreach ($allowedFields as $field) {
                if ($request->filled($field)) {
                    $data[$field] = $request->input($field);
                }
            }

            if ($request->hasFile('image')) {
                if ($user->image) {
                    Storage::disk('public')->delete($user->image);
                }
                $path = $request->file('image')->store('users/images', 'public');
                $data['image'] = $path;
            }

            if (!empty($data)) {
                $user->update($data);
            }

            return ApiResponse::sendResponse(
                200, 
                'تم تحديث البروفايل بنجاح', 
                new StudentProfileResource($user->fresh())
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500, 
                'حدث خطأ أثناء تحديث البروفايل',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }
}
