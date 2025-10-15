<?php

namespace App\Http\Requests;

use App\Helpers\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BatchStoreWeeklyEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject_id' => 'required|exists:subjects,id',
            'month' => 'required|integer|min:1|max:2',
            'week_number' => 'required|integer|min:1|max:4',
            'week_start' => 'required|date',
            'evaluations' => 'required|array|min:1',
            'evaluations.*.user_id' => 'required|exists:users,id',
            'evaluations.*.homework_score' => 'nullable|numeric|min:0|max:5',
            'evaluations.*.activity_score' => 'nullable|numeric|min:0|max:5',
            'evaluations.*.class_participation' => 'nullable|numeric|min:0|max:5',
            'evaluations.*.performance_task' => 'nullable|numeric|min:0|max:8',
            'evaluations.*.weekly_test' => 'nullable|numeric|min:0|max:7',
            'evaluations.*.remarks' => 'nullable|string|max:500',
        ];
    }
    public function messages(): array
    {
        return [
            'subject_id.required' => 'معرف المادة مطلوب',
            'subject_id.exists' => 'المادة غير موجودة',
            'month.required' => 'رقم الشهر مطلوب',
            'month.integer' => 'رقم الشهر يجب أن يكون رقماً صحيحاً',
            'month.min' => 'رقم الشهر يجب أن يكون 1 أو 2',
            'month.max' => 'رقم الشهر يجب أن يكون 1 أو 2',
            'week_number.required' => 'رقم الأسبوع مطلوب',
            'week_number.integer' => 'رقم الأسبوع يجب أن يكون رقماً صحيحاً',
            'week_number.min' => 'رقم الأسبوع يجب أن يكون من 1 إلى 4',
            'week_number.max' => 'رقم الأسبوع يجب أن يكون من 1 إلى 4',
            'week_start.required' => 'تاريخ بداية الأسبوع مطلوب',
            'week_start.date' => 'تاريخ بداية الأسبوع غير صحيح',
            'evaluations.required' => 'قائمة التقييمات مطلوبة',
            'evaluations.array' => 'قائمة التقييمات يجب أن تكون مصفوفلة',
            'evaluations.min' => 'يجب إدخال تقييم واحد على الأقل',
            'evaluations.*.user_id.required' => 'معرف الطالب مطلوب',
            'evaluations.*.user_id.exists' => 'الطالب غير موجود',
            'evaluations.*.homework_score.max' => 'درجة كراسة الواجب لا يمكن أن تتجاوز 5',
            'evaluations.*.activity_score.max' => 'درجة النشاط لا يمكن أن تتجاوز 5',
            'evaluations.*.class_participation.max' => 'درجة التفاعل لا يمكن أن تتجاوز 5',
            'evaluations.*.performance_task.max' => 'درجة المهام الأدائية لا يمكن أن تتجاوز 8',
            'evaluations.*.weekly_test.max' => 'درجة الاختبار الأسبوعي لا يمكن أن تتجاوز 7',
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
