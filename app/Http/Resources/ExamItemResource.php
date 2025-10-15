<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id'         => $this->id,
            'student'    => [
                'id'   => $this->user?->id,
                'name' => $this->user?->name,
            ],
            'mark'       => $this->mark,
            'month_name' => $this->month_name,
            'grade'      => $this->exam?->grade?->grade_name,
            'classroom'  => $this->exam?->classroom?->name,
            'subject'    => $this->exam?->subject?->name,
        ];
    }
}
