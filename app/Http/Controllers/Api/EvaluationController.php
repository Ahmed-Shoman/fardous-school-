<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\User;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Http\Requests\StoreWeeklyEvaluationRequest;
use App\Http\Requests\BatchStoreWeeklyEvaluationRequest;
use App\Http\Requests\StoreExamScoresRequest;
use App\Http\Requests\BatchStoreExamScoresRequest;
use App\Http\Resources\EvaluationResource;
use App\Http\Resources\SubjectResource;
use App\Http\Resources\StudentEvaluationResource;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EvaluationController extends Controller
{
     
    private function checkTeacherSubject($teacherId, $subjectId)
    {
        // التحقق من جدول teacher_subjects (الجدول الأساسي)
        $exists = \App\Models\TeacherSubject::where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->exists();
        
        // إذا لم يوجد، نتحقق من teacher_assignments
        if (!$exists) {
            $exists = TeacherAssignment::where('teacher_id', $teacherId)
                ->where('subject_id', $subjectId)
                ->exists();
        }
        
        // إذا لم يوجد، نتحقق من جدول subject_teacher القديم
        if (!$exists) {
            $exists = DB::table('subject_teacher')
                ->where('teacher_id', $teacherId)
                ->where('subject_id', $subjectId)
                ->exists();
        }
        
        return $exists;
    }
    // للتشخيص - عرض معلومات المعلم ومواده
    public function debugTeacherInfo(Request $request)
    {
        try {
            $teacher = $request->user();
            
            // الجدول الأساسي: teacher_subjects
            $teacherSubjects = \App\Models\TeacherSubject::where('teacher_id', $teacher->id)
                ->with(['subject', 'stage', 'grade', 'classroom'])
                ->get();
            
            // الجدول الاحتياطي: teacher_assignments
            $assignments = TeacherAssignment::where('teacher_id', $teacher->id)
                ->with('subject')
                ->get();
            
            // الجدول القديم: subject_teacher
            $subjectTeacher = DB::table('subject_teacher')
                ->where('teacher_id', $teacher->id)
                ->get();
            
            return ApiResponse::sendResponse(
                200,
                'معلومات المعلم',
                [
                    'teacher_id' => $teacher->id,
                    'teacher_name' => $teacher->name,
                    'teacher_subjects_count' => $teacherSubjects->count(),
                    'teacher_subjects' => $teacherSubjects->map(function($ts) {
                        return [
                            'id' => $ts->id,
                            'subject_id' => $ts->subject_id,
                            'subject_name' => $ts->subject->name ?? 'N/A',
                            'stage' => $ts->stage->stage_name ?? 'N/A',
                            'grade' => $ts->grade->grade_name ?? 'N/A',
                            'classroom' => $ts->classroom->name ?? 'N/A',
                        ];
                    }),
                    'teacher_assignments_count' => $assignments->count(),
                    'teacher_assignments' => $assignments->map(function($assignment) {
                        return [
                            'id' => $assignment->id,
                            'subject_id' => $assignment->subject_id,
                            'subject_name' => $assignment->subject->name ?? 'N/A',
                        ];
                    }),
                    'subject_teacher_count' => $subjectTeacher->count(),
                    'subject_teacher' => $subjectTeacher,
                    'check_subject_1' => $this->checkTeacherSubject($teacher->id, 1),
                ]
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }

    public function getMySubjects(Request $request)
    {
        try {
            $teacher = $request->user();
            
            // جلب المواد من teacher_subjects أولاً
            $subjects = Subject::whereHas('teacherSubjects', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })->get();
            
            // إذا لم توجد مواد، نجرب من teacher_assignments
            if ($subjects->isEmpty()) {
                $subjects = Subject::whereHas('teacherAssignments', function ($query) use ($teacher) {
                    $query->where('teacher_id', $teacher->id);
                })->get();
            }

            return ApiResponse::sendResponse(
                200,
                'تم جلب المواد بنجاح',
                SubjectResource::collection($subjects)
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

     
    public function getAvailableWeeks(Request $request)
    {
        try {
            $teacher = $request->user();
            
            $subjects = Subject::whereHas('teacherAssignments', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })->get();

            return ApiResponse::sendResponse(
                200,
                'تم جلب الأسابيع المتاحة بنجاح',
                \App\Http\Resources\AvailableWeeksResource::collection($subjects)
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

    public function getStudentsBySubject(Request $request, $subjectId)
    {
        try {
            $teacher = $request->user();
            
            if (!$this->checkTeacherSubject($teacher->id, $subjectId)) {
                return ApiResponse::sendResponse(
                    403,
                    'ليس لديك صلاحية لعرض هذه المادة'
                );
            }

            $subject = Subject::findOrFail($subjectId);
            $students = User::with(['stage', 'grade', 'classroom'])
                ->whereNotNull('classroom_id')
                ->get();

            return ApiResponse::sendResponse(
                200,
                'تم جلب الطلاب بنجاح',
                [
                    'subject' => new SubjectResource($subject),
                    'students' => StudentEvaluationResource::collection($students)
                ]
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

    public function storeWeeklyEvaluation(StoreWeeklyEvaluationRequest $request)
    {
        $teacher = $request->user();
        if (!$this->checkTeacherSubject($teacher->id, $request->subject_id)) {
            return ApiResponse::sendResponse(
                403,
                'ليس لديك صلاحية لإدخال درجات هذه المادة'
            );
        }

        $currentWeek = $request->week_number;
        $currentMonth = $request->month;
        
        if ($currentWeek > 1) {
            $previousWeekExists = \App\Models\WeeklyEvaluation::where('user_id', $request->user_id)
                ->where('subject_id', $request->subject_id)
                ->where('month', $currentMonth)
                ->where('week_number', $currentWeek - 1)
                ->exists();
            
            if (!$previousWeekExists) {
                return ApiResponse::sendResponse(
                    400,
                    "يجب إدخال الأسبوع " . ($currentWeek - 1) . " أولاً قبل إدخال الأسبوع " . $currentWeek
                );
            }
        }
        
        if ($currentMonth == 2 && $currentWeek == 1) {
            $month1Complete = \App\Models\WeeklyEvaluation::where('user_id', $request->user_id)
                ->where('subject_id', $request->subject_id)
                ->where('month', 1)
                ->where('week_number', 4)
                ->exists();
            
            if (!$month1Complete) {
                return ApiResponse::sendResponse(
                    400,
                    'يجب إكمال جميع أسابيع الشهر الأول (4 أسابيع) قبل البدء في الشهر الثاني'
                );
            }
        }

        try {
            DB::beginTransaction();

            $weeklyEvaluation = \App\Models\WeeklyEvaluation::updateOrCreate(
                [
                    'user_id' => $request->user_id,
                    'subject_id' => $request->subject_id,
                    'month' => $request->month,
                    'week_number' => $request->week_number,
                ],
                [
                    'week_start' => $request->week_start,
                    'homework_score' => $request->homework_score,
                    'activity_score' => $request->activity_score,
                    'class_participation' => $request->class_participation,
                    'performance_task' => $request->performance_task,
                    'weekly_test' => $request->weekly_test,
                    'remarks' => $request->remarks,
                ]
            );

            $avgWeeklyScore = $this->calculateAverageWeeklyScore($request->user_id, $request->subject_id);

            $mainEvaluation = Evaluation::firstOrCreate(
                [
                    'user_id' => $request->user_id,
                    'subject_id' => $request->subject_id,
                ],
                []
            );

            if ($request->has('midterm_exam')) {
                $mainEvaluation->midterm_exam = $request->midterm_exam;
            }
            if ($request->has('second_midterm_exam')) {
                $mainEvaluation->second_midterm_exam = $request->second_midterm_exam;
            }
            if ($request->has('final_exam')) {
                $mainEvaluation->final_exam = $request->final_exam;
            }

            $mainEvaluation->avg_weekly_score = $avgWeeklyScore;
            $mainEvaluation->save();
            $mainEvaluation->calculateTotalEvaluation();

            $status = $this->determineStatus($mainEvaluation->total_evaluation);
            $mainEvaluation->status = $status;

            $result = $mainEvaluation->determineResult();
            $mainEvaluation->result = $result;
            $mainEvaluation->save();

            DB::commit();

            return ApiResponse::sendResponse(
                201,
                'تم حفظ التقييم بنجاح',
                [
                    'weekly_evaluation' => $weeklyEvaluation->load(['user', 'subject']),
                    'main_evaluation' => $mainEvaluation->load(['user', 'subject'])
                ]
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء حفظ التقييم',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }

  
    public function storeExamScores(StoreExamScoresRequest $request)
    {
        $teacher = $request->user();
        if (!$this->checkTeacherSubject($teacher->id, $request->subject_id)) {
            return ApiResponse::sendResponse(
                403,
                'ليس لديك صلاحية لإدخال درجات هذه المادة'
            );
        }

        try {
            $evaluation = Evaluation::firstOrCreate(
                [
                    'user_id' => $request->user_id,
                    'subject_id' => $request->subject_id,
                ],
            );

            if ($request->has('midterm_exam')) {
                $evaluation->midterm_exam = $request->midterm_exam;
            }
            if ($request->has('second_midterm_exam')) {
                $evaluation->second_midterm_exam = $request->second_midterm_exam;
            }
            if ($request->has('final_exam')) {
                $evaluation->final_exam = $request->final_exam;
            }
            if ($request->has('remarks')) {
                $evaluation->remarks = $request->remarks;
            }

            $avgWeeklyScore = $this->calculateAverageWeeklyScore($request->user_id, $request->subject_id);

            $evaluation->avg_weekly_score = $avgWeeklyScore;
            $evaluation->save();
            $evaluation->calculateTotalEvaluation();
            $status = $this->determineStatus($evaluation->total_evaluation);
            $evaluation->status = $status;
            $result = $evaluation->determineResult();
            $evaluation->result = $result;
            $evaluation->save();

            return ApiResponse::sendResponse(
                200,
                'تم حفظ درجات الامتحانات بنجاح',
                new EvaluationResource($evaluation->load(['user', 'subject']))
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء حفظ الدرجات',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }

    public function getStudentEvaluations($userId, $subjectId)
    {
        try {
            $weeklyEvaluations = Evaluation::where('user_id', $userId)
                ->where('subject_id', $subjectId)
                ->whereNotNull('week_number')
                ->orderBy('week_number')
                ->get();

            $finalEvaluation = Evaluation::where('user_id', $userId)
                ->where('subject_id', $subjectId)
                ->whereNull('week_number')
                ->first();

            return ApiResponse::sendResponse(
                200,
                'تم جلب التقييمات بنجاح',
                [
                    'weekly_evaluations' => EvaluationResource::collection($weeklyEvaluations),
                    'final_evaluation' => $finalEvaluation ? new EvaluationResource($finalEvaluation) : null
                ]
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء جلب التقييمات',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }


    public function batchStoreWeeklyEvaluations(BatchStoreWeeklyEvaluationRequest $request)
    {
     
        $teacher = $request->user();
        if (!$this->checkTeacherSubject($teacher->id, $request->subject_id)) {
            return ApiResponse::sendResponse(
                403,
                'ليس لديك صلاحية لإدخال درجات هذه المادة'
            );
        }

      
        $currentWeek = $request->week_number;
        $currentMonth = $request->month;
        
        if ($currentWeek > 1) {
            
            $previousWeekExists = \App\Models\WeeklyEvaluation::where('subject_id', $request->subject_id)
                ->where('month', $currentMonth)
                ->where('week_number', $currentWeek - 1)
                ->exists();
            
            if (!$previousWeekExists) {
                return ApiResponse::sendResponse(
                    400,
                    "يجب إدخال الأسبوع " . ($currentWeek - 1) . " أولاً قبل إدخال الأسبوع " . $currentWeek
                );
            }
        }
        
        if ($currentMonth == 2 && $currentWeek == 1) {
            $month1Complete = \App\Models\WeeklyEvaluation::where('subject_id', $request->subject_id)
                ->where('month', 1)
                ->where('week_number', 4)
                ->exists();
            
            if (!$month1Complete) {
                return ApiResponse::sendResponse(
                    400,
                    'يجب إكمال جميع أسابيع الشهر الأول (4 أسابيع) قبل البدء في الشهر الثاني'
                );
            }
        }

        try{
            DB::beginTransaction();

            $savedEvaluations = [];

            foreach ($request->evaluations as $evalData) {
                $weeklyTotal = 
                    ($evalData['homework_score'] ?? 0) +
                    ($evalData['activity_score'] ?? 0) +
                    ($evalData['class_participation'] ?? 0) +
                    ($evalData['performance_task'] ?? 0) +
                    ($evalData['weekly_test'] ?? 0);

                $evaluation = \App\Models\WeeklyEvaluation::updateOrCreate(
                    [
                        'user_id' => $evalData['user_id'],
                        'subject_id' => $request->subject_id,
                        'month' => $request->month,
                        'week_number' => $request->week_number,
                    ],
                    [
                        'week_start' => $request->week_start,
                        'homework_score' => $evalData['homework_score'] ?? null,
                        'activity_score' => $evalData['activity_score'] ?? null,
                        'class_participation' => $evalData['class_participation'] ?? null,
                        'performance_task' => $evalData['performance_task'] ?? null,
                        'weekly_test' => $evalData['weekly_test'] ?? null,
                        'weekly_total' => $weeklyTotal,
                        'remarks' => $evalData['remarks'] ?? null,
                    ]
                );

                $savedEvaluations[] = $evaluation;

                $this->calculateAverageWeeklyScore($evalData['user_id'], $request->subject_id);
            }

            DB::commit();

            return ApiResponse::sendResponse(
                201,
                'تم حفظ التقييمات بنجاح',
                ['count' => count($savedEvaluations)]
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء حفظ التقييمات',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }


    private function calculateAverageWeeklyScore($userId, $subjectId)
    {

        $month1Evaluations = \App\Models\WeeklyEvaluation::where('user_id', $userId)
            ->where('subject_id', $subjectId)
            ->where('month', 1)
            ->get();

        $month2Evaluations = \App\Models\WeeklyEvaluation::where('user_id', $userId)
            ->where('subject_id', $subjectId)
            ->where('month', 2)
            ->get();

        $month1Total = $month1Evaluations->sum('weekly_total');
        $month1Count = $month1Evaluations->count();

        $month2Total = $month2Evaluations->sum('weekly_total');
        $month2Count = $month2Evaluations->count();

        $month1Score = 0;
        $month2Score = 0;
        
        if ($month1Count > 0) {
          
            $month1Average = $month1Total / $month1Count;
            $month1Score = ($month1Average / 30) * 15;
        }
        
        if ($month2Count > 0) {
         
            $month2Average = $month2Total / $month2Count;
            $month2Score = ($month2Average / 30) * 15;
        }
        
        $average = $month1Score + $month2Score;
        Evaluation::updateOrCreate(
            [
                'user_id' => $userId,
                'subject_id' => $subjectId,
                'week_number' => null,
            ],
            [
                'avg_weekly_score' => $average,
            ]
        );

        return $average;
    }


    public function batchStoreExamScores(BatchStoreExamScoresRequest $request)
    {
        
        $teacher = $request->user();
        if (!$this->checkTeacherSubject($teacher->id, $request->subject_id)) {
            return ApiResponse::sendResponse(
                403,
                'ليس لديك صلاحية لإدخال درجات هذه المادة'
            );
        }

        try {
            DB::beginTransaction();

            $savedEvaluations = [];

            foreach ($request->evaluations as $evalData) {
           
                $evaluation = Evaluation::firstOrCreate(
                    [
                        'user_id' => $evalData['user_id'],
                        'subject_id' => $request->subject_id,
                        'week_number' => null,
                    ],
                    []
                );

                $evaluation->update([
                    'midterm_exam' => $evalData['midterm_exam'] ?? null,
                    'second_midterm_exam' => $evalData['second_midterm_exam'] ?? null,
                    'final_exam' => $evalData['final_exam'] ?? null,
                    'remarks' => $evalData['remarks'] ?? null,
                ]);

                $avgWeeklyScore = $this->calculateAverageWeeklyScore($evalData['user_id'], $request->subject_id);

                $evaluation->avg_weekly_score = $avgWeeklyScore;
                $evaluation->save();

                $evaluation->calculateTotalEvaluation();

                $status = $this->determineStatus($evaluation->total_evaluation);
                $evaluation->status = $status;

                $result = $evaluation->determineResult();
                $evaluation->result = $result;
                $evaluation->save();

                $savedEvaluations[] = $evaluation;

                app(\App\Observers\EvaluationObserver::class)->updated($evaluation);
            }

            DB::commit();

            return ApiResponse::sendResponse(
                200,
                'تم حفظ درجات الامتحانات بنجاح',
                ['count' => count($savedEvaluations)]
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء حفظ الدرجات',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }

    private function determineStatus($totalScore)
    {
        if ($totalScore >= 85) {
            return 'ممتاز';
        } elseif ($totalScore >= 75) {
            return 'جيد جداً';
        } elseif ($totalScore >= 65) {
            return 'جيد';
        } elseif ($totalScore >= 50) {
            return 'مقبول';
        } else {
            return 'يحتاج متابعة';
        }
    }
}
