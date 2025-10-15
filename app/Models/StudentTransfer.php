<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentTransfer extends Model
{
    use HasFactory;

    protected $table = 'student_transfers';


    protected $fillable = [
        'student_name',
        'grade',
        'status',
        'religion',
        'national_id',
        'gender',
        'birth_date',
        'previous_administration',
        'previous_school',
        'payment_status',
    ];


    protected $dates = [
        'birth_date',
    ];
}
