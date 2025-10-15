<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyExam extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_id',
        'classroom_id',
        'subject_id',
    ];

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function items()
    {
        return $this->hasMany(MonthlyExamItem::class, 'exam_id');
    }
}
