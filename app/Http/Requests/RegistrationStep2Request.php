<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use App\Helpers\ApiResponse;

class RegistrationStep2Request extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/'
            ],
            'confirm_password' => [
                'required',
                'string',
                'same:password'
            ],
            'phone' => ['required', 'string', 'regex:/^01[0-9]{9}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'رقم الهاتف مطلوب',
            'phone.regex' => 'رقم الهاتف يجب أن يكون مكون من 11 رقم ويبدأ بـ 01',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.string' => 'كلمة المرور يجب أن تكون نص',
            'password.min' => '✓ تحتوي على 8 أحرف أو أكثر',
            'password.max' => 'كلمة المرور لا يمكن أن تكون أكثر من 255 حرف',
            'password.regex' => 'كلمة المرور يجب أن تحتوي على:
✓ تحتوي على 8 أحرف أو أكثر
✓ تحتوي على حرف كبير
✓ تحتوي على أرقام
✓ تحتوي على رمز خاص',
            'confirm_password.required' => 'تأكيد كلمة المرور مطلوب',
            'confirm_password.string' => 'تأكيد كلمة المرور يجب أن يكون نص',
            'confirm_password.same' => 'تأكيد كلمة المرور لا يطابق كلمة المرور',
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
