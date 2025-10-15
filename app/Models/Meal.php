<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $fillable = [
        'day',
        'date',
        'enrolled',
        'absent',
        'present',
        'meal1_in',
        'meal2_in',
        'meal1_per_student',
        'meal1_total',
        'meal2_per_student',
        'meal2_total',
        'meal1_carried',
        'meal2_carried',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}