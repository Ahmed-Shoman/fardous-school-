<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolReceiptRecord extends Model
{
    protected $fillable = [
        'grade_id','classroom_id','user_id','student_name','entry_date','birth_date',
        'age_on_oct1','nationality','religion','enrollment_status','stay_duration',
        'fee_parents','fee_labs','fee_accidents','fee_libraries','fee_union','fee_notebooks','fee_total',
        'receipt_number','receipt_date',
        're_enroll_fee','re_enroll_receipt_number','re_enroll_receipt_date',
        'father_name','father_job','guardian_name','guardian_job','notes',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'birth_date' => 'date',
        'receipt_date' => 'date',
        're_enroll_receipt_date' => 'date',
    ];

    public function grade(): BelongsTo { return $this->belongsTo(Grade::class); }
    public function classroom(): BelongsTo { return $this->belongsTo(Classroom::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}