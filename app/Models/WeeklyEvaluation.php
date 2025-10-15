<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyEvaluation extends Model
{
    use HasFactory;

    protected $table = 'weekly_evaluations';

    protected $fillable = [
        'user_id',
        'subject_id',
        'grade_id',
        'classroom_id',
        'month',
        'week_number',
        'week_start',
        'homework_score',
        'activity_score',
        'class_participation',
        'performance_task',
        'weekly_test',
        'weekly_total',
        'midterm_exam',
        'second_midterm_exam',
        'avg_midterm_exams',
        'total_with_midterms',
        'remarks',
    ];

    protected $casts = [
        'week_start' => 'date',
        'homework_score' => 'decimal:2',
        'activity_score' => 'decimal:2',
        'class_participation' => 'decimal:2',
        'performance_task' => 'decimal:2',
        'weekly_test' => 'decimal:2',
        'weekly_total' => 'decimal:2',
        'midterm_exam' => 'decimal:2',
        'second_midterm_exam' => 'decimal:2',
        'avg_midterm_exams' => 'decimal:2',
        'total_with_midterms' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function scopeMonth($query, $month)
    {
        return $query->where('month', $month);
    }

    public function scopeWeek($query, $week)
    {
        return $query->where('week_number', $week);
    }
}
