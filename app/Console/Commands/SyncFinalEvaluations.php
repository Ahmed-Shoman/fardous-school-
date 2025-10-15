<?php

namespace App\Console\Commands;

use App\Models\WeeklyEvaluation;
use App\Models\Evaluation;
use Illuminate\Console\Command;

class SyncFinalEvaluations extends Command
{
    protected $signature = 'evaluations:sync';
    protected $description = 'مزامنة الدرجات النهائية من التقييمات الأسبوعية';

    public function handle()
    {
        $this->info('بدء مزامنة الدرجات النهائية...');

        Evaluation::whereNull('week_number')->delete();
        $this->info('تم حذف الدرجات النهائية القديمة');

        $weeklyEvaluations = WeeklyEvaluation::all()
            ->groupBy(function ($item) {
                return $item->user_id . '_' . $item->subject_id;
            });

        $count = 0;
        foreach ($weeklyEvaluations as $group) {
            $firstEvaluation = $group->first();

            $avgWeeklyScore = $group->avg('weekly_total') ?? 0;

            $latestMidterm = $group->sortByDesc('created_at')->first();
            $midterm1 = $latestMidterm->midterm_exam ?? 0;
            $midterm2 = $latestMidterm->second_midterm_exam ?? 0;

            $avgMidtermExams = 0;
            if ($midterm1 > 0 && $midterm2 > 0) {
                $avgMidtermExams = ($midterm1 + $midterm2) / 2;
            } elseif ($midterm1 > 0) {
                $avgMidtermExams = $midterm1;
            } elseif ($midterm2 > 0) {
                $avgMidtermExams = $midterm2;
            }

            $user = $firstEvaluation->user;

            $totalEvaluation = $avgWeeklyScore + $avgMidtermExams;

            $status = 'يحتاج متابعة';
            if ($totalEvaluation >= 90) {
                $status = 'ممتاز';
            } elseif ($totalEvaluation >= 80) {
                $status = 'جيد جداً';
            } elseif ($totalEvaluation >= 70) {
                $status = 'جيد';
            } elseif ($totalEvaluation >= 60) {
                $status = 'مقبول';
            }

            $finalEvaluation = new Evaluation([
                'user_id' => $firstEvaluation->user_id,
                'subject_id' => $firstEvaluation->subject_id,
                'week_number' => null,
                'teacher_id' => null,
                'stage_id' => $user->stage_id ?? $firstEvaluation->grade->stage_id ?? null,
                'grade_id' => $firstEvaluation->grade_id ?? $user->grade_id ?? null,
                'classroom_id' => $firstEvaluation->classroom_id ?? $user->classroom_id ?? null,
                'avg_weekly_score' => $avgWeeklyScore,
                'midterm_exam' => $midterm1,
                'second_midterm_exam' => $midterm2,
                'avg_midterm_exams' => $avgMidtermExams,
                'final_exam' => 0,
                'total_evaluation' => $totalEvaluation,
                'status' => $status,
            ]);
            
            $finalEvaluation->result = $finalEvaluation->determineResult();
            $finalEvaluation->save();

            $count++;
        }

        $this->info("تم إنشاء {$count} درجة نهائية بنجاح!");
        return 0;
    }
}
