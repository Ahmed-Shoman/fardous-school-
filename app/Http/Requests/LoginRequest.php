<?php

namespace App\Http\Requests;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'national_id' => 'required|string|digits:14',
            'password' => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'national_id.required' => 'الرقم القومي مطلوب',
            'national_id.digits'   => 'الرقم القومي يجب أن يكون 14 رقم',
            'password.required'    => 'كلمة المرور مطلوبة',
            'password.min'         => 'كلمة المرور يجب ألا تقل عن 6 أحرف',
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
