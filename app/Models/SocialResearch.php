<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialResearch extends Model
{
    protected $table = 'social_researches';

    protected $fillable = [
        'user_id','classroom_id','student_name','national_id',
        'gender','religion','enrollment_status','birth_date','notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function classroom(): BelongsTo { return $this->belongsTo(Classroom::class); }
}
