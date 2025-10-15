<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Teacher extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $fillable = [
        'name',
        'national_id',
        'phone',
        'qualification_id',
        'specialization_id',
        'job_type',
        'job_title',
        'graduation_year',
        'join_year',
        'appointment_year',
        'cadre_job',
        'image',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'graduation_year'   => 'integer',
        'join_year'         => 'integer',
        'appointment_year'  => 'integer',
    ];

    public const JOB_TYPES  = ['teaching', 'administrative', 'service'];
    public const JOB_TITLES = ['teacher', 'supervisor', 'manager', 'assistant'];
    public const CADRE_JOBS = ['permanent', 'contract', 'temporary'];

    public function qualification()
    {
        return $this->belongsTo(Qualification::class);
    }

    public function specialization()
    {
        return $this->belongsTo(Specialization::class);
    }
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'subject_teacher');
    }
    public function assignments()
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    public function teacherSubjects()
    {
        return $this->hasMany(TeacherSubject::class);
    }
}
