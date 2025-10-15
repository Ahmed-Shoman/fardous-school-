<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExamItemResource;
use App\Models\MonthlyExamItem;
use App\Models\Evaluation;
use App\Models\WeeklyEvaluation;
use App\Helpers\ApiResponse;

class ExamController extends Controller
{
    public function myGrades()
    {
        $userId = auth()->id();

        if (!$userId) {
            return ApiResponse::sendResponse(
                401,
                'Unauthorized access'
            );
        }

        $items = MonthlyExamItem::with([
            'exam.grade:id,grade_name',
            'exam.classroom:id,name',
            'exam.subject:id,name',
        ])
            ->where('user_id', $userId)
            ->orderBy('month_name')
            ->get();

        return ApiResponse::sendResponse(
            200,
            'تم جلب الدرجات بنجاح',
            ExamItemResource::collection($items)
        );
    }

    public function myFinalResults()
    {
        $userId = auth()->id();

        if (!$userId) {
            return ApiResponse::sendResponse(
                401,
                'غير مصرح لك بالوصول'
            );
        }
        try {
            $finalEvaluations = Evaluation::where('user_id', $userId)
                ->whereNull('week_number') 
                ->with('subject:id,name')
                ->get();

            return ApiResponse::sendResponse(
                200,
                'تم جلب النتيجة النهائية بنجاح',
                \App\Http\Resources\FinalResultResource::collection($finalEvaluations)
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء جلب النتيجة',
                null,
                ['error' => $e->getMessage()]
            );
        }
    }
}
