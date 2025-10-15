<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'academic_year',
        'national_id',
        'gender',
        'birth_date',
        'birth_governorate',
        'birth_center',
        'birth_village',
        'registration_date',
        'nationality',
        'religion',
        'enrollment_status',
        'enrollment_date',
        'exam_absence_count',
        'class_enrollment_status',
        'father_name',
        'father_address',
        'father_phone',
        'seat_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
