<?php

namespace App\Observers;

use App\Models\Evaluation;

class EvaluationObserver
{
   
    public function created(Evaluation $evaluation): void
    {
        
        if ($evaluation->week_number !== null) {
            $this->updateFinalEvaluation($evaluation);
        }
    }


    public function updated(Evaluation $evaluation): void
    {
    
        if ($evaluation->week_number !== null) {
            $this->updateFinalEvaluation($evaluation);
        }
    }

  
    public function deleted(Evaluation $evaluation): void
    {
     
        if ($evaluation->week_number !== null) {
            $this->updateFinalEvaluation($evaluation);
        }
    }

   
    protected function updateFinalEvaluation(Evaluation $weeklyEvaluation): void
    {
        $weeklyEvaluations = Evaluation::where('user_id', $weeklyEvaluation->user_id)
            ->where('subject_id', $weeklyEvaluation->subject_id)
            ->whereNotNull('week_number')
            ->get();

        $avgWeeklyScore = $weeklyEvaluations->avg('weekly_total') ?? 0;

        $finalEvaluation = Evaluation::firstOrCreate(
            [
                'user_id' => $weeklyEvaluation->user_id,
                'subject_id' => $weeklyEvaluation->subject_id,
                'week_number' => null, 
            ],
            [
                'avg_weekly_score' => 0,
                'midterm_exam' => 0,
                'second_midterm_exam' => 0,
                'avg_midterm_exams' => 0,
                'final_exam' => 0,
                'total_evaluation' => 0,
                'status' => 'لم يتم التقييم',
                'result' => 'لم يتم التقييم',
            ]
        );

        $finalEvaluation->avg_weekly_score = $avgWeeklyScore;

        $finalEvaluation->calculateAvgMidtermExams();

        $finalEvaluation->total_evaluation = 
            ($finalEvaluation->avg_weekly_score ?? 0) +
            ($finalEvaluation->avg_midterm_exams ?? 0) +
            ($finalEvaluation->final_exam ?? 0);

        $total = $finalEvaluation->total_evaluation;
        if ($total >= 90) {
            $finalEvaluation->status = 'ممتاز';
        } elseif ($total >= 80) {
            $finalEvaluation->status = 'جيد جداً';
        } elseif ($total >= 70) {
            $finalEvaluation->status = 'جيد';
        } elseif ($total >= 60) {
            $finalEvaluation->status = 'مقبول';
        } else {
            $finalEvaluation->status = 'يحتاج متابعة';
        }

        $finalEvaluation->result = $finalEvaluation->determineResult();

        $finalEvaluation->save();
    }
}
