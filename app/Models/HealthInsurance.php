<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthInsurance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school',
        'grade',
        'classroom',
        'academic_year',
        'card_number',
        'vice_principal',
        'principal',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
