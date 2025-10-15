<?php

namespace App\Http\Controllers\Api;

use App\Models\Teacher;
use App\Models\TeacherFile;
use App\Models\Evaluation;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\TeacherResource;
use App\Http\Requests\TeacherFileRequest;
use App\Http\Requests\TeacherLoginRequest;
use App\Http\Resources\TeacherFileResource;

class TeacherController extends Controller
{
    public function login(TeacherLoginRequest $request)
    {
        $teacher = Teacher::where('national_id', $request->national_id)->first();

        if (!$teacher || !Hash::check($request->password, $teacher->password)) {
            return ApiResponse::sendResponse(
                401,
                'البيانات المدخلة غير صحيحة'
            );
        }

        $token = $teacher->createToken('TeacherToken')->plainTextToken;

        return ApiResponse::sendResponse(
            200,
            'تم تسجيل الدخول بنجاح',
            [
                'token'   => $token,
                'role'    => 'teacher',
            ]
        );
    }

    public function profile()
    {
        $teacher = Auth::user();

        return ApiResponse::sendResponse(
            200,
            'تم جلب بيانات المعلم بنجاح',
            new TeacherResource($teacher)
        );
    }

    public function logout()
    {
        $teacher = Auth::user();

        if ($teacher) {
            $teacher->currentAccessToken()->delete();
            return ApiResponse::sendResponse(200, 'تم تسجيل الخروج بنجاح');
        }

        return ApiResponse::sendResponse(401, 'غير مصرح');
    }



    public function upload(TeacherFileRequest $request)
    {

        $path = $request->file('file')->store('teacher_files', 'public');


        $file = TeacherFile::create([
            'teacher_id' => Auth::id(),
            'stage_id'   => $request->stage_id,
            'grade_id'   => $request->grade_id, 
            'title'      => $request->title,
            'file_path'  => $path,
        ]);



        return ApiResponse::sendResponse(
            201,
            'تم رفع الملف بنجاح',
            new TeacherFileResource($file)
        );
    }


    public function file()
    {
        $files = TeacherFile::with([
            'teacher:id,name',
            'stage:id,name',
            'grade:id,name'
        ])->latest()->get();

        return ApiResponse::sendResponse(
            200,
            'تم جلب الملفات بنجاح',
            TeacherFileResource::collection($files)
        );
    }

    public function getFinalResults()
    {
        try {
            $teacher = Auth::user();

            // Get all evaluations for students taught by this teacher
            $evaluations = Evaluation::where('teacher_id', $teacher->id)
                ->with(['user', 'subject', 'grade', 'classroom'])
                ->whereNotNull('user_id')
                ->get();

            // If no data found, return debug info
            if ($evaluations->isEmpty()) {
                $totalEvaluations = Evaluation::where('teacher_id', $teacher->id)->count();
                $allEvaluations = Evaluation::count();
                return ApiResponse::sendResponse(
                    200,
                    'لا توجد نتائج نهائية',
                    [
                        'debug' => [
                            'teacher_id' => $teacher->id,
                            'teacher_name' => $teacher->name,
                            'total_evaluations_in_system' => $allEvaluations,
                            'total_evaluations_by_teacher' => $totalEvaluations,
                            'message' => 'تأكد من أن teacher_id في جدول evaluations يطابق id المعلم'
                        ]
                    ]
                );
            }

            // Group by classroom first, then by student
            $classroomsData = [];

            $evaluationsByClassroom = $evaluations->groupBy('classroom_id');

            foreach ($evaluationsByClassroom as $classroomId => $classroomEvaluations) {
                $classroom = $classroomEvaluations->first()->classroom;
                $grade = $classroomEvaluations->first()->grade;

                $studentsResults = [];
                $evaluationsByStudent = $classroomEvaluations->groupBy('user_id');

                foreach ($evaluationsByStudent as $userId => $studentEvaluations) {
                    $student = $studentEvaluations->first()->user;

                    // Group by subject and get the latest/highest total_evaluation
                    $subjectGroups = $studentEvaluations->groupBy('subject_id');
                    
                    $subjects = $subjectGroups->map(function ($subjectEvaluations) {
                        // Get the evaluation with the highest total_evaluation
                        $bestEvaluation = $subjectEvaluations->sortByDesc('total_evaluation')->first();
                        
                        return [
                            'subject_name' => $bestEvaluation->subject?->name,
                            'final_score' => $bestEvaluation->total_evaluation ?? 0,
                        ];
                    })->values();

                    $studentsResults[] = [
                        'student_id' => $student->id,
                        'student_name' => $student->name,
                        'subjects' => $subjects,
                    ];
                }

                $classroomsData[] = [
                    'classroom_id' => $classroomId,
                    'classroom_name' => $classroom?->name ?? 'غير محدد',
                    'grade_name' => $grade?->grade_name ?? 'غير محدد',
                    'total_students' => count($studentsResults),
                    'students' => $studentsResults,
                ];
            }

            return ApiResponse::sendResponse(
                200,
                'تم جلب النتائج النهائية بنجاح',
                $classroomsData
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

    public function getMyEvaluations()
    {
        try {
            $teacher = Auth::user();

            // Verify this is the correct method
            \Log::info('getMyEvaluations called for teacher: ' . $teacher->id);

            // Get all evaluations where teacher_id matches
            $evaluations = Evaluation::with(['user', 'subject', 'grade', 'classroom'])
                ->whereNotNull('user_id')
                ->where('teacher_id', $teacher->id)
                ->orderBy('created_at', 'desc')
                ->get();

            // Debug info
            $allEvaluations = Evaluation::count();
            $byThisTeacher = Evaluation::where('teacher_id', $teacher->id)->count();
            $withUserId = Evaluation::where('teacher_id', $teacher->id)->whereNotNull('user_id')->count();

            \Log::info('Evaluations found: ' . $evaluations->count());

            // If no data found, return debug info
            if ($evaluations->isEmpty()) {
                return ApiResponse::sendResponse(
                    200,
                    'لا توجد تقييمات',
                    [
                        'debug' => [
                            'method' => 'getMyEvaluations',
                            'teacher_id' => $teacher->id,
                            'teacher_name' => $teacher->name,
                            'total_evaluations_in_system' => $allEvaluations,
                            'evaluations_by_this_teacher' => $byThisTeacher,
                            'evaluations_with_user_id' => $withUserId
                        ]
                    ]
                );
            }

            // Group by classroom
            $classroomsData = [];
            $evaluationsByClassroom = $evaluations->groupBy('classroom_id');

            foreach ($evaluationsByClassroom as $classroomId => $classroomEvaluations) {
                $classroom = $classroomEvaluations->first()->classroom;
                $grade = $classroomEvaluations->first()->grade;

                $studentsResults = [];
                $evaluationsByStudent = $classroomEvaluations->groupBy('user_id');

                foreach ($evaluationsByStudent as $userId => $studentEvaluations) {
                    $student = $studentEvaluations->first()->user;

                    $evaluationsList = $studentEvaluations->map(function ($evaluation) {
                        return [
                            'subject_name' => $evaluation->subject?->name,
                            'week_number' => $evaluation->week_number,
                            'month' => $evaluation->month,
                            'week_start' => $evaluation->week_start,
                            'homework_score' => $evaluation->homework_score ?? 0,
                            'activity_score' => $evaluation->activity_score ?? 0,
                            'class_participation' => $evaluation->class_participation ?? 0,
                            'performance_task' => $evaluation->performance_task ?? 0,
                            'weekly_test' => $evaluation->weekly_test ?? 0,
                            'avg_weekly_score' => $evaluation->avg_weekly_score ?? 0,
                            'midterm_exam' => $evaluation->midterm_exam ?? 0,
                            'second_midterm_exam' => $evaluation->second_midterm_exam ?? 0,
                            'total_evaluation' => $evaluation->total_evaluation ?? 0,
                        ];
                    });

                    $studentsResults[] = [
                        'student_id' => $student->id,
                        'student_name' => $student->name,
                        'evaluations' => $evaluationsList,
                    ];
                }

                $classroomsData[] = [
                    'classroom_id' => $classroomId,
                    'classroom_name' => $classroom?->name ?? 'غير محدد',
                    'grade_name' => $grade?->grade_name ?? 'غير محدد',
                    'total_students' => count($studentsResults),
                    'students' => $studentsResults,
                ];
            }

            return ApiResponse::sendResponse(
                200,
                'تم جلب التقييمات بنجاح',
                $classroomsData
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
