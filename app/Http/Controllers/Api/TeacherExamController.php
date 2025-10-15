<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadMonthlyExamRequest;
use App\Models\MonthlyExam;
use App\Models\MonthlyExamItem;
use App\Models\TeacherAssignment;
use App\Helpers\ApiResponse;

class TeacherExamController extends Controller
{
    public function upload(UploadMonthlyExamRequest $request)
    {
        try {
            $teacher = auth()->user();
            $data = $request->validated();

            $hasAccess = TeacherAssignment::where('teacher_id', $teacher->id)
                ->where('subject_id', $data['subject_id'])
                ->where('grade_id', $data['grade_id'])
                ->where('classroom_id', $data['classroom_id'])
                ->exists();

            if (!$hasAccess) {
                return ApiResponse::sendResponse(
                    403,
                    'غير مسموح لك برفع درجات لهذا الفصل أو المادة'
                );
            }

            $exam = MonthlyExam::firstOrCreate([
                'grade_id'     => $data['grade_id'],
                'classroom_id' => $data['classroom_id'],
                'subject_id'   => $data['subject_id'],
            ]);

            $count = 0;
            foreach ($data['students'] as $studentData) {
                MonthlyExamItem::updateOrCreate(
                    [
                        'exam_id' => $exam->id,
                        'user_id' => $studentData['user_id'],
                        'month_name' => $data['month_name'],
                    ],
                    [
                        'mark' => $studentData['mark'],
                    ]
                );
                $count++;
            }

            return ApiResponse::sendResponse(
                201,
                "تم رفع درجات {$count} طالب بنجاح",
                ['exam_id' => $exam->id]
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء رفع الدرجات',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }
}
