<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnrollmentRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_name',
        'national_id',
        'student_code',
        'age_on_october',
        'birth_date',
        'gender',
        'birth_governorate',
        'religion',
        'enrollment_status',
        'classroom_id',   // ✅ لازم نضيفه هنا
        'school_fees',
        'school_entry_date',
        'transfer_status',
        'transfer_school',
        'insurance_number',
        'guardian_name',
        'guardian_address',
        'guardian_job',
        'guardian_phone',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}
