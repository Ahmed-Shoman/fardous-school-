<?php
namespace App\Http\Requests;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ResetPasswordByPhoneRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'phone' => 'required|string',
            'otp'   => 'required|string',
            'password' => 'required|string|min:8|confirmed', 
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
