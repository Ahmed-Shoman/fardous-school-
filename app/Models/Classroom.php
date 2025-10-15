<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_id',
        'name',
        'full_name',
        'capacity',
    ];


    public function grade()
    {
        return $this->belongsTo(\App\Models\Grade::class, 'grade_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function weeklyEvaluations()
    {
        return $this->hasMany(WeeklyEvaluation::class);
    }

    public function schoolFees()
    {
        return $this->hasMany(SchoolFee::class);
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }
    public function enrollmentRecords()
    {
        return $this->hasMany(EnrollmentRecord::class);
    }
}