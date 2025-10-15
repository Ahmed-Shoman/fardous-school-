<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Helpers\ApiResponse;

class UploadMonthlyExamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'grade_id'     => 'required|integer|exists:grades,id',
            'classroom_id' => 'required|integer|exists:classrooms,id',
            'subject_id'   => 'required|integer|exists:subjects,id',
            'month_name'   => 'required|string|max:20',
            'students'     => 'required|array|min:1',
            'students.*.user_id' => 'required|integer|exists:users,id',
            'students.*.mark'    => 'required|numeric|min:0|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'grade_id.required' => 'رقم الصف مطلوب',
            'classroom_id.required' => 'رقم الفصل مطلوب',
            'subject_id.required' => 'رقم المادة مطلوب',
            'students.required' => 'لابد من إدخال درجات الطلاب',
            'students.array' => 'بيانات الطلاب يجب أن تكون في شكل مصفوفة',
            'students.*.user_id.required' => 'رقم الطالب مطلوب',
            'students.*.mark.required' => 'درجة الطالب مطلوبة',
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
