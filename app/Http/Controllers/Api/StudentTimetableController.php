<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TimetableResource;
use App\Helpers\ApiResponse;

class StudentTimetableController extends Controller
{
    public function index()
    {
        $student = auth()->user();

        $timetable = $student->classroom
            ? $student->classroom->timetables()->with('days.periods.subject')->first()
            : null;

        if (!$timetable) {
            return ApiResponse::sendResponse(
                404,
                'لا يوجد جدول دراسي لهذا الطالب',
                []
            );
        }

        return ApiResponse::sendResponse(
            200,
            'تم جلب الجدول الدراسي بنجاح',
            new TimetableResource($timetable)
        );
    }
}
