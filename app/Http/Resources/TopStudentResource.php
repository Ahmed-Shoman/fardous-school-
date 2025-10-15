<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TopStudentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'           => $this->id,
            'name'         => $this->student_name,
            'image'        => $this->image ? asset('storage/' . $this->image) : null,
            'rank'         => $this->rank,
            'cumulative'   => $this->cumulative,

            'stage'        => $this->stage?->stage_name,
            'grade'        => $this->grade?->grade_name,
            'classroom'    => $this->classroom?->classroom_name,
        ];
    }
}
