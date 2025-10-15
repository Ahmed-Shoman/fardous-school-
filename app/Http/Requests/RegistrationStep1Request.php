<?php

namespace App\Http\Requests;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegistrationStep1Request extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'national_id' => [
                'required',
                'string',
                'size:14',
                'regex:/^[0-9]{14}$/'
            ],
            'code' => [
                'required',
                'string',
                'max:50'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'national_id.required' => 'الرقم القومي مطلوب',
            'national_id.string' => 'الرقم القومي يجب أن يكون نص',
            'national_id.size' => 'الرقم القومي يجب أن يكون 14 رقم بالضبط',
            'national_id.regex' => 'الرقم القومي يجب أن يحتوي على أرقام فقط',

            'code.required' => 'الكود مطلوب',
            'code.string' => 'الكود يجب أن يكون نص',
            'code.max' => 'الكود لا يمكن أن يكون أكثر من 50 حرف',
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
