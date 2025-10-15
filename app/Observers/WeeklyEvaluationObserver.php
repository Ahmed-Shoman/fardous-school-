<?php

namespace App\Observers;

use App\Models\WeeklyEvaluation;
use App\Models\Evaluation;

class WeeklyEvaluationObserver
{
    public function saving(WeeklyEvaluation $weeklyEvaluation): void
    {
        $weeklyEvaluation->weekly_total = 
            ($weeklyEvaluation->homework_score ?? 0) +
            ($weeklyEvaluation->activity_score ?? 0) +
            ($weeklyEvaluation->class_participation ?? 0) +
            ($weeklyEvaluation->performance_task ?? 0) +
            ($weeklyEvaluation->weekly_test ?? 0);

        $midterm1 = $weeklyEvaluation->midterm_exam ?? 0;
        $midterm2 = $weeklyEvaluation->second_midterm_exam ?? 0;
        
        if ($midterm1 > 0 && $midterm2 > 0) {
            $weeklyEvaluation->avg_midterm_exams = ($midterm1 + $midterm2) / 2;
        } elseif ($midterm1 > 0) {
            $weeklyEvaluation->avg_midterm_exams = $midterm1;
        } elseif ($midterm2 > 0) {
            $weeklyEvaluation->avg_midterm_exams = $midterm2;
        } else {
            $weeklyEvaluation->avg_midterm_exams = 0;
        }

        $weeklyEvaluation->total_with_midterms = 
            ($weeklyEvaluation->weekly_total ?? 0) +
            ($weeklyEvaluation->avg_midterm_exams ?? 0);
    }

    public function saved(WeeklyEvaluation $weeklyEvaluation): void
    {
        $this->updateFinalEvaluation($weeklyEvaluation);
    }

    public function deleted(WeeklyEvaluation $weeklyEvaluation): void
    {
        $this->updateFinalEvaluation($weeklyEvaluation);
    }

    /**
     * تحديث الدرجة النهائية في جدول evaluations
     */
    protected function updateFinalEvaluation(WeeklyEvaluation $weeklyEvaluation): void
    {
        // الحصول على جميع التقييمات الأسبوعية للطالب في نفس المادة
        $weeklyEvaluations = WeeklyEvaluation::where('user_id', $weeklyEvaluation->user_id)
            ->where('subject_id', $weeklyEvaluation->subject_id)
            ->get();

        // حساب متوسط التقييمات الأسبوعية
        $avgWeeklyScore = $weeklyEvaluations->avg('weekly_total') ?? 0;

        // الحصول على آخر قيم للاختبارات الشهرية
        $latestMidterm = $weeklyEvaluations->sortByDesc('created_at')->first();
        $midterm1 = $latestMidterm->midterm_exam ?? 0;
        $midterm2 = $latestMidterm->second_midterm_exam ?? 0;

        // حساب متوسط الشهرين
        $avgMidtermExams = 0;
        if ($midterm1 > 0 && $midterm2 > 0) {
            $avgMidtermExams = ($midterm1 + $midterm2) / 2;
        } elseif ($midterm1 > 0) {
            $avgMidtermExams = $midterm1;
        } elseif ($midterm2 > 0) {
            $avgMidtermExams = $midterm2;
        }

        // الحصول على بيانات الطالب
        $user = $weeklyEvaluation->user;
        
        // البحث عن الدرجة النهائية أو إنشاء واحدة جديدة
        $finalEvaluation = Evaluation::firstOrCreate(
            [
                'user_id' => $weeklyEvaluation->user_id,
                'subject_id' => $weeklyEvaluation->subject_id,
                'week_number' => null, // الدرجة النهائية ليس لها week_number
            ],
            [
                'teacher_id' => $user->teacher_id ?? null,
                'stage_id' => $user->stage_id ?? $weeklyEvaluation->grade->stage_id ?? null,
                'grade_id' => $weeklyEvaluation->grade_id ?? $user->grade_id ?? null,
                'classroom_id' => $weeklyEvaluation->classroom_id ?? $user->classroom_id ?? null,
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

        // تحديث البيانات
        $finalEvaluation->avg_weekly_score = $avgWeeklyScore;
        $finalEvaluation->midterm_exam = $midterm1;
        $finalEvaluation->second_midterm_exam = $midterm2;
        $finalEvaluation->avg_midterm_exams = $avgMidtermExams;
        
        // حساب المجموع النهائي
        $finalEvaluation->total_evaluation = 
            ($finalEvaluation->avg_weekly_score ?? 0) +
            ($finalEvaluation->avg_midterm_exams ?? 0) +
            ($finalEvaluation->final_exam ?? 0);

        // تحديد الحالة بناءً على المجموع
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

        // تحديد النتيجة
        $finalEvaluation->result = $finalEvaluation->determineResult();

        $finalEvaluation->saveQuietly(); // استخدام saveQuietly لتجنب infinite loop
    }
}
