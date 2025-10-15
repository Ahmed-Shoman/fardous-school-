<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferRequest extends Model
{
    protected $fillable = [
        'from_school',
        'student_name',
        'student_code',
        'national_id',
        'nationality',
        'stage',
        'grade',
        'education_system',
        'birth_date',
        'guardian_name',
        'guardian_national_id',
        'reason',
        'fees_status',
        'books_tablet_status',
        'transfer_fees_date',
        'transfer_entity',
        'to_school_name',
        'to_school_admin',
        'to_school_governorate',
        'request_date',
    ];
}
