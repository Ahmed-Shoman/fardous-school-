<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
    ];

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'subject_teacher');
    }

    public function teacherSubjects()
    {
        return $this->hasMany(\App\Models\TeacherSubject::class);
    }

    public function teacherAssignments()
    {
        return $this->hasMany(\App\Models\TeacherAssignment::class);
    }
}
