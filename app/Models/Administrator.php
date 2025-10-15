<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrator extends Model
{
    protected $fillable = [
        'governorate',
        'directorate',
        'administration',
        'school',
        'principal',
        'student_affairs_vice',
        'it_officer',
        'academic_year',
        'age_on',
        'behavior_form_on',
        'student_affairs_officer',
    ];
}