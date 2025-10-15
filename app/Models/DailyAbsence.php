<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyAbsence extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_id',
        'classroom_id',
        'teacher_id',
        'subject_id',
        'date',
        'start_time',
        'end_time',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    // العلاقات

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function studentAbsences()
    {
        return $this->hasMany(StudentAbsence::class, 'daily_absence_id');
    }

    // Accessor للمرحلة عبر الصف
    public function stage()
    {
        return $this->hasOneThrough(Stage::class, Grade::class, 'id', 'id', 'grade_id', 'stage_id');
    }
}
