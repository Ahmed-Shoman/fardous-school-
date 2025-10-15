<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FatherOrphan extends Model
{
    protected $table = 'father_orphans';

    protected $fillable = [
        'grade_id','classroom_id','user_id',
        'student_name','national_id','birth_date','age_on_2025_10_01',
        'gender','religion','enrollment_status','status','orphans_total',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function grade(): BelongsTo { return $this->belongsTo(Grade::class); }
    public function classroom(): BelongsTo { return $this->belongsTo(Classroom::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}