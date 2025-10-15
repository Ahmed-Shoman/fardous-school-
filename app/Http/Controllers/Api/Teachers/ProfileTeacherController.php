<?php

namespace App\Http\Controllers\Api\Teachers;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\TeacherResource;
use App\Models\TeacherSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileTeacherController extends Controller
{
    /**
     * Get teacher subjects grouped by stage -> grade -> classroom -> subjects
     */
    public function allTeacherSubjects()
    {
        $teacher = Auth::user();
        
        if (!$teacher) {
            return ApiResponse::sendResponse(403, 'Unauthorized access', []);
        }
        
        $teacherSubjects = TeacherSubject::where('teacher_id', $teacher->id)
            ->with(['stage', 'grade', 'classroom', 'subject'])
            ->get();

        if ($teacherSubjects->isEmpty()) {
            return ApiResponse::sendResponse(404, 'No subjects found for this teacher', []);
        }

        $formattedSubjects = $this->formatTeacherSubjects($teacherSubjects);

        return ApiResponse::sendResponse(200, 'Teacher subjects retrieved successfully', $formattedSubjects);
    }

    /**
     * Format teacher subjects grouped by stage -> grade -> classroom -> subjects
     */
    private function formatTeacherSubjects($teacherSubjects)
    {
        $grouped = [];

        foreach ($teacherSubjects as $teacherSubject) {
            $stageId = $teacherSubject->stage_id;
            $gradeId = $teacherSubject->grade_id;
            $classroomId = $teacherSubject->classroom_id;

            // Initialize stage
            if (!isset($grouped[$stageId])) {
                $grouped[$stageId] = [
                    'stage_id' => $stageId,
                    'stage_name' => $teacherSubject->stage?->name,
                    'grades' => []
                ];
            }

            // Initialize grade
            if (!isset($grouped[$stageId]['grades'][$gradeId])) {
                $grouped[$stageId]['grades'][$gradeId] = [
                    'grade_id' => $gradeId,
                    'grade_name' => $teacherSubject->grade?->name,
                    'classrooms' => []
                ];
            }

            // Initialize classroom
            if (!isset($grouped[$stageId]['grades'][$gradeId]['classrooms'][$classroomId])) {
                $grouped[$stageId]['grades'][$gradeId]['classrooms'][$classroomId] = [
                    'classroom_id' => $classroomId,
                    'classroom_name' => $teacherSubject->classroom?->name,
                    'subjects' => []
                ];
            }

            // Add subject
            $grouped[$stageId]['grades'][$gradeId]['classrooms'][$classroomId]['subjects'][] = [
                'subject_id' => $teacherSubject->subject_id,
                'subject_name' => $teacherSubject->subject?->name,
            ];
        }

        // Convert to indexed arrays
        return array_values(array_map(function ($stage) {
            $stage['grades'] = array_values(array_map(function ($grade) {
                $grade['classrooms'] = array_values($grade['classrooms']);
                return $grade;
            }, $stage['grades']));
            return $stage;
        }, $grouped));
    }
}