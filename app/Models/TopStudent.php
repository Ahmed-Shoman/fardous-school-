<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TopStudent extends Model
{
    use HasFactory;

    protected $fillable = [
        'stage_id',
        'grade_id',
        'classroom_id',
        'student_name',
        'cumulative',
        'address',
        'guardian_phone',
        'level_one',
        'level_two',
        'rank',
        'image',
    ];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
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
