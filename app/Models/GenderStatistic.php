<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GenderStatistic extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_id',
        'classroom_id',
        'boys_count',
        'girls_count',
        'total_count',
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}