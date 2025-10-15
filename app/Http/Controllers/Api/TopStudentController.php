<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TopStudentResource;
use App\Models\TopStudent;
use App\Helpers\ApiResponse;

class TopStudentController extends Controller
{

public function top_student()
{
    $stages = [
        1 => 'prep',
        2 => 'prim',
        3 => 'sec'
    ];

    $data = [];

    foreach ($stages as $stageId => $stageLabel) {
        $students = TopStudent::with(['stage', 'grade', 'classroom'])
            ->where('stage_id', $stageId)
            ->orderBy('rank', 'asc')
            ->take(value: 30)
            ->get();

        $data[$stageLabel] = TopStudentResource::collection($students);
    }

    return ApiResponse::sendResponse(
        200,
        'Fetched successfully',
        $data
    );
}


}
