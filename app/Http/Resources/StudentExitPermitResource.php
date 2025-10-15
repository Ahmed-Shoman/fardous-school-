<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentExitPermitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'permit_date' => $this->permit_date,
            'exit_time' => $this->exit_time,
            'exit_reason' => $this->exit_reason,
            'student_name' => $this->student_name,
            'grade_name' => $this->grade_name,
            'classroom_name' => $this->classroom_name,
            'birth_date' => $this->birth_date_display,
            'national_id' => $this->national_id_display,
            'academic_year' => $this->academic_year,
            'term' => $this->term,
            'school_name' => $this->school_name,
            'stage_deputy' => $this->stage_deputy,
        ];
    }
}
