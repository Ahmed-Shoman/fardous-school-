<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WeeklyEvaluationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'month' => $this->month,
            'week_number' => $this->week_number,
            'week_start' => $this->week_start,
            'scores' => [
                'homework_score' => $this->homework_score ?? 0,
                'activity_score' => $this->activity_score ?? 0,
                'class_participation' => $this->class_participation ?? 0,
                'performance_task' => $this->performance_task ?? 0,
                'weekly_test' => $this->weekly_test ?? 0,
                'weekly_total' => $this->weekly_total ?? 0,
            ],
            'remarks' => $this->remarks,
        ];
    }
}
