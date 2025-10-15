<?php

namespace App\Http\Controllers\Api\Teachers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\UploadResultRequest;
use Illuminate\Http\Request;
use App\Models\Evaluation;
use Illuminate\Support\Facades\DB;

class UploadResultController extends Controller
{

    /**
     * Step 1: Select classroom and subject context
     * @bodyParam stage_id integer required The stage ID. Example: 1
     * @bodyParam grade_id integer required The grade ID. Example: 2
     * @bodyParam classroom_id integer required The classroom ID. Example: 3
     * @bodyParam subject_id integer required The subject ID. Example: 5
     */
    public function step1(Request $request)
    {
        $request->validate([
            'stage_id' => 'required|exists:stages,id',
            'grade_id' => 'required|exists:grades,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        // Just return validated data, evaluation will be created in step 3 with user_id
        return response()->json([
            'success' => true,
            'message' => 'Step 1 completed successfully',
            'data' => [
                'teacher_id' => auth()->id(),
                'stage_id' => $request->stage_id,
                'grade_id' => $request->grade_id,
                'classroom_id' => $request->classroom_id,
                'subject_id' => $request->subject_id,
            ]
        ], 200);
    }

    /**
     * Step 2: Select week and month
     * @bodyParam teacher_id integer required The teacher ID from step 1. Example: 1
     * @bodyParam stage_id integer required The stage ID from step 1. Example: 1
     * @bodyParam grade_id integer required The grade ID from step 1. Example: 2
     * @bodyParam classroom_id integer required The classroom ID from step 1. Example: 3
     * @bodyParam subject_id integer required The subject ID from step 1. Example: 5
     * @bodyParam month integer required The month number (1-12). Example: 10
     * @bodyParam week_number integer required The week number (1-4). Example: 2
     * @bodyParam week_start date required The start date of the week. Example: 2024-10-07
     */
    public function resultStep2(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'stage_id' => 'required|exists:stages,id',
            'grade_id' => 'required|exists:grades,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'subject_id' => 'required|exists:subjects,id',
            'month' => 'required|integer|min:1|max:12',
            'week_number' => 'required|integer|min:1|max:4',
            'week_start' => 'required|date',
        ]);

        // Check authorization
        if ($request->teacher_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access',
            ], 403);
        }

        // Return all data for step 3
        return response()->json([
            'success' => true,
            'message' => 'Step 2 completed successfully',
            'data' => [
                'teacher_id' => $request->teacher_id,
                'stage_id' => $request->stage_id,
                'grade_id' => $request->grade_id,
                'classroom_id' => $request->classroom_id,
                'subject_id' => $request->subject_id,
                'month' => $request->month,
                'week_number' => $request->week_number,
                'week_start' => $request->week_start,
            ],
        ], 200);
    }


    /**
     * Step 3: Upload student scores
     * @bodyParam teacher_id integer required The teacher ID. Example: 1
     * @bodyParam stage_id integer required The stage ID. Example: 1
     * @bodyParam grade_id integer required The grade ID. Example: 2
     * @bodyParam classroom_id integer required The classroom ID. Example: 3
     * @bodyParam subject_id integer required The subject ID. Example: 5
     * @bodyParam month integer required The month number. Example: 10
     * @bodyParam week_number integer required The week number. Example: 2
     * @bodyParam week_start date required The week start date. Example: 2024-10-07
     * @bodyParam students array required Array of student evaluations.
     * @bodyParam students[].user_id integer required The student user ID. Example: 15
     * @bodyParam students[].homework_score numeric optional Homework score (0-100). Example: 85
     * @bodyParam students[].activity_score numeric optional Activity score (0-100). Example: 90
     * @bodyParam students[].class_participation numeric optional Class participation score (0-100). Example: 88
     * @bodyParam students[].performance_task numeric optional Performance task score (0-100). Example: 92
     * @bodyParam students[].weekly_test numeric optional Weekly test score (0-100). Example: 87
     * @bodyParam students[].midterm_exam numeric optional Midterm exam score (required in month 10, week 4). Example: 85
     * @bodyParam students[].second_midterm_exam numeric optional Second midterm exam score (required in month 11, week 4). Example: 88
     */
    public function step3(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'stage_id' => 'required|exists:stages,id',
            'grade_id' => 'required|exists:grades,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'subject_id' => 'required|exists:subjects,id',
            'month' => 'required|integer|min:1|max:12',
            'week_number' => 'required|integer|min:1|max:4',
            'week_start' => 'required|date',
            'students' => 'required|array|min:1',
            'students.*.user_id' => 'required|exists:users,id',
            'students.*.homework_score' => 'nullable|numeric|min:0|max:100',
            'students.*.activity_score' => 'nullable|numeric|min:0|max:100',
            'students.*.class_participation' => 'nullable|numeric|min:0|max:100',
            'students.*.performance_task' => 'nullable|numeric|min:0|max:100',
            'students.*.weekly_test' => 'nullable|numeric|min:0|max:100',
            'students.*.midterm_exam' => 'nullable|numeric|min:0|max:100',
            'students.*.second_midterm_exam' => 'nullable|numeric|min:0|max:100',
        ]);

        // Check authorization
        if ($request->teacher_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        DB::beginTransaction();
        try {
            $results = [];

            foreach ($request->students as $studentData) {
                // Filter out null/empty scores for weekly average calculation
                $weeklyScores = array_filter([
                    $studentData['homework_score'] ?? null,
                    $studentData['activity_score'] ?? null,
                    $studentData['class_participation'] ?? null,
                    $studentData['performance_task'] ?? null,
                    $studentData['weekly_test'] ?? null,
                ], function ($value) {
                    return $value !== null && $value !== '';
                });

                $weeklyTotal = count($weeklyScores) > 0 ? array_sum($weeklyScores) : null;
                $avgWeeklyScore = count($weeklyScores) > 0 ? $weeklyTotal / count($weeklyScores) : null;

                // Handle midterm exams based on month and week
                $midtermExam = null;
                $secondMidtermExam = null;
                $avgMidtermExams = null;

                if ($request->month == 10 && $request->week_number == 4) {
                    $midtermExam = $studentData['midterm_exam'] ?? null;
                }

                if ($request->month == 11 && $request->week_number == 4) {
                    $secondMidtermExam = $studentData['second_midterm_exam'] ?? null;
                }

                // Calculate average of both midterm exams if both exist
                if ($midtermExam !== null && $secondMidtermExam !== null) {
                    $avgMidtermExams = ($midtermExam + $secondMidtermExam) / 2;
                }

                // Use updateOrCreate with proper unique constraints
                $studentEvaluation = Evaluation::updateOrCreate(
                    [
                        'user_id' => $studentData['user_id'],
                        'teacher_id' => auth()->id(),
                        'stage_id' => $request->stage_id,
                        'grade_id' => $request->grade_id,
                        'classroom_id' => $request->classroom_id,
                        'subject_id' => $request->subject_id,
                        'month' => $request->month,
                        'week_number' => $request->week_number,
                    ],
                    [
                        'week_start' => $request->week_start,
                        'homework_score' => $studentData['homework_score'] ?? null,
                        'activity_score' => $studentData['activity_score'] ?? null,
                        'class_participation' => $studentData['class_participation'] ?? null,
                        'performance_task' => $studentData['performance_task'] ?? null,
                        'weekly_test' => $studentData['weekly_test'] ?? null,
                        'weekly_total' => $weeklyTotal,
                        'avg_weekly_score' => $avgWeeklyScore,
                        'midterm_exam' => $midtermExam,
                        'second_midterm_exam' => $secondMidtermExam,
                        'avg_midterm_exams' => $avgMidtermExams,
                    ]
                );

                $results[] = $studentEvaluation;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Results uploaded successfully',
                'data' => $results
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload results',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
