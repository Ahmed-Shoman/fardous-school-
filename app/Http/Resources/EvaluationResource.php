<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvaluationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'subject_id' => $this->subject_id,
            'week_number' => $this->week_number,
            'week_start' => $this->week_start?->format('Y-m-d'),
            'homework_score' => $this->homework_score ? (float) $this->homework_score : null,
            'activity_score' => $this->activity_score ? (float) $this->activity_score : null,
            'class_participation' => $this->class_participation ? (float) $this->class_participation : null,
            'performance_task' => $this->performance_task ? (float) $this->performance_task : null,
            'weekly_test' => $this->weekly_test ? (float) $this->weekly_test : null,
            'weekly_total' => $this->weekly_total ? (float) $this->weekly_total : null,

            'avg_weekly_score' => $this->avg_weekly_score ? (float) $this->avg_weekly_score : null,
            'midterm_exam' => $this->midterm_exam ? (float) $this->midterm_exam : null,
            'second_midterm_exam' => $this->second_midterm_exam ? (float) $this->second_midterm_exam : null,
            'avg_midterm_exams' => $this->avg_midterm_exams ? (float) $this->avg_midterm_exams : null,
            'final_exam' => $this->final_exam ? (float) $this->final_exam : null,
            'total_evaluation' => $this->total_evaluation ? (float) $this->total_evaluation : null,
            
            'status' => $this->status,
            'result' => $this->result,
            'passing_mark' => $this->getPassingMark(),
            'remarks' => $this->remarks,
            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'code' => $this->user->code,
                ];
            }),
            
            'subject' => $this->whenLoaded('subject', function () {
                return [
                    'id' => $this->subject->id,
                    'name' => $this->subject->name,
                    'code' => $this->subject->code,
                ];
            }),
            
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
