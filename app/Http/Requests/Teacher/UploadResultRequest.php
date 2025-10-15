<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response;

class UploadResultRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'stage_id' => 'required|exists:stages,id',
            'grade_id' => 'required|exists:grades,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'subject_id' => 'required|exists:subjects,id',
            'month' => 'required|integer|min:1|max:12',
            'week_number' => 'required|integer|min:1|max:4',
            'week_start' => 'required|date',
            'students' => 'required|array|min:1',
            'students.*.user_id' => 'required|exists:users,id',
            'students.*.homework_score' => 'nullable|numeric|min:0|max:100',
            'students.*.activity_score' => 'nullable|numeric|min:0|max:100',
            'students.*.class_participation' => 'nullable|numeric|min:0|max:100',
            'students.*.performance_task' => 'nullable|numeric|min:0|max:100',
            'students.*.weekly_test' => 'nullable|numeric|min:0|max:100',
            'students.*.midterm_exam' => 'nullable|numeric|min:0|max:100',
            'students.*.second_midterm_exam' => 'nullable|numeric|min:0|max:100',
        ];
    }

     protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status'  => false,
            'message' => $validator->errors()->first(), 
            'data'    => [],
        ], Response::HTTP_UNPROCESSABLE_ENTITY));
    }
    
}