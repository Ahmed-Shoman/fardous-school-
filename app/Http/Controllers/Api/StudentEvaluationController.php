<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Models\Evaluation;

class StudentEvaluationController extends Controller
{

    public function getMonthlyExams(Request $request)
    {
        try {
            $student = $request->user();

            if (!$student) {
                return ApiResponse::sendResponse(
                    401,
                    'غير مصرح لك بالوصول'
                );
            }

            $evaluations = Evaluation::where('user_id', $student->id)
                ->with(['subject'])
                ->get();

            $data = $evaluations->map(function ($evaluation) {
                return [
                    'subject' => [
                        'id' => $evaluation->subject?->id,
                        'name' => $evaluation->subject?->name,
                    ],
                    'monthly_exams' => [
                        'midterm_exam' => $evaluation->midterm_exam ?? 0,
                        'second_midterm_exam' => $evaluation->second_midterm_exam ?? 0,
                        'avg_midterm_exams' => $evaluation->avg_midterm_exams ?? 0,
                    ]
                ];
            });

            return ApiResponse::sendResponse(
                200,
                'تم جلب امتحانات الشهور بنجاح',
                $data
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء جلب البيانات',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }

    public function getFinalResults(Request $request)
    {
        try {
            $student = $request->user();

            if (!$student) {
                return ApiResponse::sendResponse(
                    401,
                    'غير مصرح لك بالوصول'
                );
            }

            $evaluations = Evaluation::where('user_id', $student->id)
                ->with(['subject'])
                ->get();

            $totalSubjects = $evaluations->count();
            $passedSubjects = $evaluations->where('result', 'ناجح')->count();
            $failedSubjects = $evaluations->where('result', 'راسب')->count();
            $totalScore = $evaluations->sum('total_evaluation');
            $averageScore = $totalSubjects > 0 ? round($totalScore / $totalSubjects, 2) : 0;

            $data = [
                'student_id' => $student->id,
                'student_name' => $student->name,
                'stage' => $student->stage?->stage_name ?? null,
                'grade' => $student->grade?->grade_name ?? null,
                'classroom' => $student->classroom?->name ?? null,
                'total_subjects' => $totalSubjects,
                'passed_subjects' => $passedSubjects,
                'failed_subjects' => $failedSubjects,
                'total_score' => $totalScore,
                'average_score' => $averageScore,
                'subjects' => $evaluations->map(function ($evaluation) {
                    return [
                        'subject_name' => $evaluation->subject?->name,
                        'homework_score' => $evaluation->homework_score ?? 0,
                        'activity_score' => $evaluation->activity_score ?? 0,
                        'class_participation' => $evaluation->class_participation ?? 0,
                        'performance_task' => $evaluation->performance_task ?? 0,
                        'weekly_test' => $evaluation->weekly_test ?? 0,
                        'midterm_exam' => $evaluation->midterm_exam ?? 0,
                        'second_midterm_exam' => $evaluation->second_midterm_exam ?? 0,
                        'total_score' => $evaluation->total_evaluation ?? 0,
                        'result' => $evaluation->result ?? 'لم يتم التقييم',
                    ];
                })
            ];

            return ApiResponse::sendResponse(
                200,
                'تم جلب النتيجة النهائية بنجاح',
                $data
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء جلب البيانات',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }
}
