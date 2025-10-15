<?php

namespace App\Http\Requests;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => 'nullable|string|min:10|max:15',
            'religion' => 'nullable|string|max:50',
            'birth_date' => 'nullable|date',
            'father_name' => 'nullable|string|max:255',
            'father_phone' => 'nullable|string|min:10|max:15',
            'father_national_id' => 'nullable|string|size:14',
            'father_job' => 'nullable|string|max:255',
            'father_address' => 'nullable|string|max:500',
            'mother_name' => 'nullable|string|max:255',
            'mother_phone' => 'nullable|string|min:10|max:15',
            'mother_national_id' => 'nullable|string|size:14',
            'mother_job' => 'nullable|string|max:255',
            'mother_address' => 'nullable|string|max:500',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.min' => 'رقم الهاتف يجب ألا يقل عن 10 أرقام',
            'phone.max' => 'رقم الهاتف يجب ألا يزيد عن 15 رقم',
            'father_phone.min' => 'رقم هاتف الأب يجب ألا يقل عن 10 أرقام',
            'mother_phone.min' => 'رقم هاتف الأم يجب ألا يقل عن 10 أرقام',
            'image.image' => 'الملف يجب أن يكون صورة',
            'image.mimes' => 'الصورة يجب أن تكون بصيغة jpeg, png, jpg, أو gif',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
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
