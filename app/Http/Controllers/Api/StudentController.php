<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\User;

class StudentController extends Controller
{
    public function one_student($id)
    {
        try {
            $student = User::findOrFail($id);

            return ApiResponse::sendResponse(
                200,
                'تم جلب بيانات الطالب بنجاح',
                new StudentResource($student)
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء جلب بيانات الطالب'
            );
        }
    }


    public function students()
    {
        try {
            $stages = \App\Models\Stage::with([
                'grades.classrooms' => function ($query) {
                    $query->withCount('users');
                }
            ])->get();

            $data = $stages->map(function ($stage) {
                return [
                    'stage_id' => $stage->id,
                    'stage_name' => $stage->stage_name,
                    'grades' => $stage->grades->map(function ($grade) {
                        return [
                            'grade_id' => $grade->id,
                            'grade_name' => $grade->grade_name,
                            'classrooms' => $grade->classrooms->map(function ($classroom) {
                                $students = User::where('classroom_id', $classroom->id)
                                    ->select('id', 'name', 'code', 'national_id')
                                    ->get();
                                
                                return [
                                    'classroom_id' => $classroom->id,
                                    'classroom_name' => $classroom->name,
                                    'students_count' => $students->count(),
                                    'students' => $students
                                ];
                            })
                        ];
                    })
                ];
            });

            return ApiResponse::sendResponse(
                200,
                'تم جلب قائمة الطلاب بنجاح',
                $data
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء جلب قائمة الطلاب'
            );
        }
    }

    public function getStudentsByClassroom($stage_id, $grade_id, $classroom_id)
    {
        try {
            $students = User::where('stage_id', $stage_id)
                ->where('grade_id', $grade_id)
                ->where('classroom_id', $classroom_id)
                ->select('id', 'name', 'code', 'national_id')
                ->get();

            return ApiResponse::sendResponse(
                200,
                'تم جلب قائمة الطلاب بنجاح',
                [
                    'stage_id' => (int)$stage_id,
                    'grade_id' => (int)$grade_id,
                    'classroom_id' => (int)$classroom_id,
                    'students_count' => $students->count(),
                    'students' => $students
                ]
            );
        } catch (\Exception $e) {
            return ApiResponse::sendResponse(
                500,
                'حدث خطأ أثناء جلب قائمة الطلاب'
            );
        }
    }
}
