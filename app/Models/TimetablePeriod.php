<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimetablePeriod extends Model
{
    protected $fillable = [
        'day_id',
        'subject_id',
        'teacher_id',
        'start_time',
        'end_time'
    ];

    public function day()
    {
        return $this->belongsTo(TimetableDay::class, 'day_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
