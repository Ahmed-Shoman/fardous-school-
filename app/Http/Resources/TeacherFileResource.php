<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherFileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
         return [
            'id'       => $this->id,
            'title'    => $this->title,
            'file_url' => asset('storage/' . $this->file_path),

            'teacher'  => [
                'id'   => $this->teacher->id ?? null,
                'name' => $this->teacher->name ?? null,
            ],

            'stage'    => [
                'id'   => $this->stage->id ?? null,
                'name' => $this->stage->stage_name ?? null,
            ],

            'grade'    => [
                'id'   => $this->grade->id ?? null,
                'name' => $this->grade->grade_name ?? null,
            ],

            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
