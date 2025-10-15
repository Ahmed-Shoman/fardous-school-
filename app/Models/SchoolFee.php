<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'user_id',
        'national_id',
        'grade_id',
        'payment_status',
        'receipt_number',
        'receipt_date',
        'amount_pounds',
        'amount_piasters',
        'notes',
        'academic_year',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

     public function grade()
    {
        return $this->belongsTo(Grade::class);
    }
}
