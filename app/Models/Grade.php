<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'stage_id',
        'grade_name'
    ];

    public function stage()
    {
        return $this->belongsTo(\App\Models\Stage::class, 'stage_id');
    }

    public function classrooms()
    {
        return $this->hasMany(Classroom::class, 'grade_id');
    }

    public function studentDetails()
    {
        return $this->hasMany(StudentDetail::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForStage($query, $stageId)
    {
        return $query->where('stage_id', $stageId);
    }

    public function getNameAttribute()
    {
        return $this->grade_name;
    }

    public function getFullNameAttribute()
    {
        return $this->grade_name . ' ' . $this->stage->stage_name;
    }

    public function weeklyEvaluations()
    {
        return $this->hasMany(WeeklyEvaluation::class);
    }

    public function proofOfRegistrations()
    {
        return $this->hasMany(ProofOfRegistration::class);
    }
    public function enrollmentRecords()
    {
        return $this->hasMany(EnrollmentRecord::class);
    }
}