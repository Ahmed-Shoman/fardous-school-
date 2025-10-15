<?php

namespace App\Http\Requests;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BatchStoreExamScoresRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject_id' => 'required|exists:subjects,id',
            'evaluations' => 'required|array|min:1',
            'evaluations.*.user_id' => 'required|exists:users,id',
            'evaluations.*.midterm_exam' => 'nullable|numeric|min:0|max:10',
            'evaluations.*.second_midterm_exam' => 'nullable|numeric|min:0|max:10',
            'evaluations.*.final_exam' => 'nullable|numeric|min:0|max:60',
            'evaluations.*.remarks' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'subject_id.required' => 'معرف المادة مطلوب',
            'subject_id.exists' => 'المادة غير موجودة',
            'evaluations.required' => 'قائمة التقييمات مطلوبة',
            'evaluations.array' => 'قائمة التقييمات يجب أن تكون مصفوفة',
            'evaluations.min' => 'يجب إدخال تقييم واحد على الأقل',
            'evaluations.*.user_id.required' => 'معرف الطالب مطلوب',
            'evaluations.*.user_id.exists' => 'الطالب غير موجود',
            'evaluations.*.midterm_exam.max' => 'درجة اختبار الشهر الأول لا يمكن أن تتجاوز 10',
            'evaluations.*.second_midterm_exam.max' => 'درجة اختبار الشهر الثاني لا يمكن أن تتجاوز 10',
            'evaluations.*.final_exam.max' => 'درجة الاختبار النهائي لا يمكن أن تتجاوز 60',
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
