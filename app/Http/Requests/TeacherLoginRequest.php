<?php

namespace App\Http\Requests;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
class TeacherLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'national_id' => 'required|string|exists:teachers,national_id',
            'password'    => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'national_id.required' => 'الرقم القومي مطلوب',
            'national_id.exists'   => 'الرقم القومي غير موجود',
            'password.required'    => 'كلمة المرور مطلوبة',
            'password.min'         => 'كلمة المرور يجب أن تكون على الأقل 6 أحرف',
        ];
    }

     protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            ApiResponse::sendResponse(
                422,
                $validator->errors()->first(),
                null,
                $validator->errors()
            )
        );
    }
}
