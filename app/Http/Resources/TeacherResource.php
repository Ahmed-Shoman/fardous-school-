<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'id'                => $this->id,
            'name'              => $this->name,
            'national_id'       => $this->national_id,
            'phone'             => $this->phone,
            'qualification'     => $this->qualification?->name,
            'specialization'    => $this->specialization?->name,
            'job_type'          => $this->job_type,
            'job_title'         => $this->job_title,
            'graduation_year'   => $this->graduation_year,
            'join_year'         => $this->join_year,
            'appointment_year'  => $this->appointment_year,
            'cadre_job'         => $this->cadre_job,
            'image'             => $this->image ? asset('storage/' . $this->image) : null,
         ];
    }

     
}