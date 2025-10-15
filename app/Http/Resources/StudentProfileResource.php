<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'stage' => $this->stage?->stage_name,
            'grade' => $this->grade?->grade_name,
            'classroom' => $this->classroom?->name,
            'personal_info' => [
                'national_id' => $this->national_id,
                'student_code' => $this->code,
                'email' => $this->email,
                'phone' => $this->phone,
                'religion' => $this->religion,
                'birth_date' => $this->birth_date,
                'status' => $this->status,
            ],
            'academic_info' => [
                'classroom_number' => $this->classroom?->classroom_name ?? $this->class_number,
                'school_transfers' => $this->school_transfers,
                'school_fees' => $this->school_fees ?? 0,
                'payment_receipt_number' => $this->payment_receipt_number,
                'payment_date' => $this->payment_date,
                'payment_amount' => $this->payment_amount,
            ],
            'parent_info' => [
                'father_name' => $this->father_name,
                'father_phone' => $this->father_phone,
                'father_national_id' => $this->father_national_id,
                'father_job' => $this->father_job,
                'father_address' => $this->father_address,
                'mother_name' => $this->mother_name,
                'mother_phone' => $this->mother_phone,
                'mother_national_id' => $this->mother_national_id,
                'mother_job' => $this->mother_job,
            ],
            'address_info' => [
                'father_address' => $this->father_address,
                'mother_address' => $this->mother_address,
                'guardian_address' => $this->guardian_address,
            ],
        ];
    }
}
