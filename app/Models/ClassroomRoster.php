<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassroomRoster extends Model
{
    protected $fillable = [
        'grade_id',
        'classroom_id',
        'user_id',
        'list_number',
        'class_supervisor',
        'academic_year',
        'student_order',
        'student_name',
        'gender',
        'national_id',
        'notes',
        'target_lists',
    ];

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
