<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentAbsence extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_absence_id',
        'user_id',
        'status',
        'notes',
    ];

    // العلاقات

    public function dailyAbsence(): BelongsTo
    {
        return $this->belongsTo(DailyAbsence::class, 'daily_absence_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
