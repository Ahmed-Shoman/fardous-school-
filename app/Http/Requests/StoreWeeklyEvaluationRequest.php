<?php

namespace App\Http\Requests;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreWeeklyEvaluationRequest extends FormRequest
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
            'month' => 'required|integer|min:1|max:2',
            'week_number' => 'required|integer|min:1|max:4',
            'week_start' => 'required|date',
            'homework_score' => 'nullable|numeric|min:0|max:5',
            'activity_score' => 'nullable|numeric|min:0|max:5',
            'class_participation' => 'nullable|numeric|min:0|max:5',
            'performance_task' => 'nullable|numeric|min:0|max:8',
            'weekly_test' => 'nullable|numeric|min:0|max:7',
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
            'week_number.required' => 'رقم الأسبوع مطلوب',
            'week_number.integer' => 'رقم الأسبوع يجب أن يكون رقماً صحيحاً',
            'week_number.min' => 'رقم الأسبوع يجب أن يكون 1 على الأقل',
            'week_start.required' => 'تاريخ بداية الأسبوع مطلوب',
            'week_start.date' => 'تاريخ بداية الأسبوع غير صحيح',
            'homework_score.numeric' => 'درجة كراسة الواجب يجب أن تكون رقماً',
            'activity_score.numeric' => 'درجة النشاط يجب أن تكون رقماً',
            'activity_score.max' => 'درجة النشاط لا يمكن أن تتجاوز 5',
            'class_participation.numeric' => 'درجة التفاعل يجب أن تكون رقماً',
            'class_participation.max' => 'درجة التفاعل لا يمكن أن تتجاوز 5',
            'performance_task.numeric' => 'درجة المهام الأدائية يجب أن تكون رقماً',
            'performance_task.max' => 'درجة المهام الأدائية لا يمكن أن تتجاوز 8',
            'weekly_test.max' => 'درجة الاختبار الأسبوعي لا يمكن أن تتجاوز 7',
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
