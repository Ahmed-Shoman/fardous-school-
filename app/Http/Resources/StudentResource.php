<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'name'      => $this->name,
            'phone'     => $this->phone,
            'class_number'  => $this->class_number,
            'national_id'   => $this->national_id,
            'status'        => $this->status,
            'religion'      => $this->religion,
            'father' => [
                'name'          => $this->father_name ?? null,
                'phone'         => $this->father_phone ?? null,
            ],

            'mother' => [
                'name'          => $this->mother_name ?? null,
                'phone'         => $this->mother_phone ?? null,
            ],

            'guardian' => [
                'name'        => $this->guardian_name ?? null,
                'relation'    => $this->guardian_relation ?? null,
                'phone'       => $this->guardian_phone ?? null,
            ],

        ];
    }
}
