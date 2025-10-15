<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewStudent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'grade_id',
        'classroom_id',
        'place_of_birth',
        'total_mark',
        'school_transferring_from',
        'code',
        'national_id',
        'parent_name',
        'parent_phone',
        'parent_address',
        'birth_date',
        'gender',
        'religion',
        'nationality',
        'registration_date',
        'academic_year',
        'status',
        'notes'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'registration_date' => 'date',
        'total_mark' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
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
