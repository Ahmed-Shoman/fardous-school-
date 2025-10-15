<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_id',
        'classrooms_count',
        'boys',
        'girls',
        'muslim',
        'christian',
        'passed_and_transferred',
        'new_student',
        'failed',
        'dropped',
        'suspended',
        'passed_second_round',
        're_enrolled',
        'transferred_from_school',
        'transferred_to_school',
        'orphans',
        'foreigners',
        'integration',
        'transferred_by_law',
        'total',
    ];

    public function grade_name()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }
}
