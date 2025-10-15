<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherAssignmentDetail extends Model
{
    protected $fillable = ['teacher_assignment_id', 'grade_id', 'classroom_id'];

    public function teacherAssignment()
    {
        return $this->belongsTo(TeacherAssignment::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}
