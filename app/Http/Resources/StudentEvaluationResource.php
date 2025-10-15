<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentEvaluationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'classroom' => $this->classroom?->name,
            'stage' => $this->stage?->stage_name,
            'grade' => $this->grade?->grade_name,

            'weekly_evaluations' => $this->when(isset($this->weekly_evaluations), $this->weekly_evaluations),
            'final_evaluation' => $this->when(isset($this->final_evaluation), $this->final_evaluation),
            'avg_weekly_score' => $this->when(isset($this->avg_weekly_score), $this->avg_weekly_score),
            'midterm_exam' => $this->when(isset($this->midterm_exam), $this->midterm_exam),
            'final_exam' => $this->when(isset($this->final_exam), $this->final_exam),
            'total_evaluation' => $this->when(isset($this->total_evaluation), $this->total_evaluation),
            'status' => $this->when(isset($this->status), $this->status),
        ];
    }
}
