<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyExamItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'user_id',
        'month_name',
        'mark',
    ];

    public function exam()
    {
        return $this->belongsTo(MonthlyExam::class, 'exam_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
