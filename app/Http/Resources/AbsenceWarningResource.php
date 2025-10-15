<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AbsenceWarningResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'warning_date' => $this->warning_date,
            'absence_days' => $this->absence_days,
            'warning_number' => $this->warning_number,
            'academic_year' => $this->academic_year,
            'term' => $this->term,
            'student_name' => $this->student_name,
            'grade_name' => $this->grade_name,
            'classroom_name' => $this->classroom_name,
            'birth_date' => $this->birth_date_display,
            'national_id' => $this->national_id_display,
            'stage_deputy' => $this->stage_deputy,
            'school_name' => $this->school_name,
        ];
    }
}
