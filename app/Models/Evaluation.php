<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'teacher_id',
        'stage_id',
        'grade_id',
        'classroom_id',
        'subject_id',
        'month',
        'week_number',
        'week_start',
        'homework_score',
        'activity_score',
        'class_participation',
        'performance_task',
        'weekly_test',
        'weekly_total',
        'avg_weekly_score',
        'midterm_exam',
        'second_midterm_exam',
        'avg_midterm_exams',
        'final_exam',
        'total_evaluation',
        'status',
        'result',
        'remarks',
    ];
// test
    protected $casts = [
        'week_start' => 'date',
        'homework_score' => 'decimal:2',
        'activity_score' => 'decimal:2',
        'class_participation' => 'decimal:2',
        'performance_task' => 'decimal:2',
        'weekly_test' => 'decimal:2',
        'weekly_total' => 'decimal:2',
        'avg_weekly_score' => 'decimal:2',
        'midterm_exam' => 'decimal:2',
        'second_midterm_exam' => 'decimal:2',
        'avg_midterm_exams' => 'decimal:2',
        'final_exam' => 'decimal:2',
        'total_evaluation' => 'decimal:2',
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function successCriterion()
    {
        return $this->hasOneThrough(
            SuccessCriterion::class,
            Subject::class,
            'id',
            'subject_id',
            'subject_id',
            'id'
        )->where(function ($query) {
            $query->where('grade_id', $this->user->grade_id)
                  ->where(function ($q) {
                      $q->where('classroom_id', $this->user->classroom_id)
                        ->orWhereNull('classroom_id');
                  });
        });
    }
    public static function boot()
    {
        parent::boot();

        static::saving(function ($evaluation) {
            $evaluation->weekly_total = 
                ($evaluation->homework_score ?? 0) +
                ($evaluation->activity_score ?? 0) +
                ($evaluation->class_participation ?? 0) +
                ($evaluation->performance_task ?? 0) +
                ($evaluation->weekly_test ?? 0);
        });
    }

    public function scopeForStudent($query, $userId, $subjectId)
    {
        return $query->where('user_id', $userId)
                     ->where('subject_id', $subjectId);
    }

    public function scopeWeeklyOnly($query)
    {
        return $query->whereNotNull('week_number');
    }

    public function calculateAvgMidtermExams()
    {
        $midterm1 = $this->midterm_exam ?? 0;
        $midterm2 = $this->second_midterm_exam ?? 0;
        
        if ($midterm1 > 0 && $midterm2 > 0) {
            $this->avg_midterm_exams = ($midterm1 + $midterm2) / 2;
        } elseif ($midterm1 > 0) {
            $this->avg_midterm_exams = $midterm1;
        } elseif ($midterm2 > 0) {
            $this->avg_midterm_exams = $midterm2;
        } else {
            $this->avg_midterm_exams = 0;
        }
        
        return $this->avg_midterm_exams;
    }

    public function calculateTotalEvaluation()
    {
        $this->calculateAvgMidtermExams();
        
        $this->total_evaluation = 
            ($this->avg_weekly_score ?? 0) +
            ($this->avg_midterm_exams ?? 0) +
            ($this->final_exam ?? 0);
        
        $this->save();
        
        return $this->total_evaluation;
    }

    public function determineResult()
    {
        if (!$this->total_evaluation || $this->total_evaluation == 0) {
            return 'لم يتم التقييم';
        }

        $passingMark = $this->getPassingMark();

        if (!$passingMark) {
            $passingMark = 50;
        }

        $total = $this->total_evaluation;

        if ($total >= $passingMark) {
            return 'ناجح';
        } elseif ($total >= ($passingMark * 0.75)) {
            return 'دور ثاني';
        } else {
            return 'راسب';
        }
    }

    public function getPassingMark()
    {
        if (!$this->user || !$this->subject_id) {
            return null;
        }

        // جدول success_criteria يستخدم stage_id وليس grade_id
        $criterion = SuccessCriterion::where('subject_id', $this->subject_id)
            ->where('stage_id', $this->user->stage_id)
            ->first();

        return $criterion?->passing_mark ?? 50; 
    }
}
