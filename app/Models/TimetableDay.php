<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimetableDay extends Model
{
    protected $fillable = [
        'timetable_id',
        'day'
    ];

    public function timetable()
    {
        return $this->belongsTo(Timetable::class);
    }

    public function periods()
    {
        return $this->hasMany(TimetablePeriod::class, 'day_id');
    }
}
