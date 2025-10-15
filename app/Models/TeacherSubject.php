<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherSubject extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'stage_id',
        'grade_id',
        'classroom_id',
        'subject_id',
    ];

    /**
     * Get the teacher that owns the subject assignment.
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the stage for this assignment.
     */
    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    /**
     * Get the grade for this assignment.
     */
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    /**
     * Get the classroom for this assignment.
     */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Get the subject for this assignment.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
