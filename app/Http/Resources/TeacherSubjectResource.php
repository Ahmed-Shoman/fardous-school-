<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherSubjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'teacher'       => [
                'id'    => $this->teacher?->id,
                'name'  => $this->teacher?->name,
            ],
            'stage'         => [
                'id'    => $this->stage?->id,
                'name'  => $this->stage?->stage_name,
            ],
            'grade'         => [
                'id'    => $this->grade?->id,
                'name'  => $this->grade?->grade_name,
            ],
            'classroom'     => [
                'id'    => $this->classroom?->id,
                'name'  => $this->classroom?->name,
            ],
            'subject'       => [
                'id'    => $this->subject?->id,
                'name'  => $this->subject?->name,
                'code'  => $this->subject?->code,
            ],
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,
        ];
    }
}
