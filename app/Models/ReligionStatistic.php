<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReligionStatistic extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_id',
        'classroom_id',
        'muslim_count',
        'christian_count',
        'total_count',
    ];

    public function grade()
    {
        return $this->belongsTo(\App\Models\Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(\App\Models\Classroom::class);
    }
}