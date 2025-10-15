<?php

namespace App\Http\Requests;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreExamScoresRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'midterm_exam' => 'nullable|numeric|min:0|max:10',
            'second_midterm_exam' => 'nullable|numeric|min:0|max:10',
            'final_exam' => 'nullable|numeric|min:0|max:60',
            'remarks' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'معرف الطالب مطلوب',
            'user_id.exists' => 'الطالب غير موجود',
            'subject_id.required' => 'معرف المادة مطلوب',
            'subject_id.exists' => 'المادة غير موجودة',
            'midterm_exam.numeric' => 'درجة اختبار الشهر الأول يجب أن تكون رقماً',
            'midterm_exam.max' => 'درجة اختبار الشهر الأول لا يمكن أن تتجاوز 10',
            'second_midterm_exam.numeric' => 'درجة اختبار الشهر الثاني يجب أن تكون رقماً',
            'second_midterm_exam.max' => 'درجة اختبار الشهر الثاني لا يمكن أن تتجاوز 10',
            'final_exam.numeric' => 'درجة الاختبار النهائي يجب أن تكون رقماً',
            'final_exam.max' => 'درجة الاختبار النهائي لا يمكن أن تتجاوز 60',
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
