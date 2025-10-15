<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Models\AbsenceWarning;
use App\Models\HealthInsuranceLetter;
use App\Models\StudentExitPermit;
use App\Models\ParentSummon;
use App\Models\ProofOfRegistration;
use App\Http\Resources\AbsenceWarningResource;
use App\Http\Resources\HealthInsuranceLetterResource;
use App\Http\Resources\StudentExitPermitResource;
use App\Http\Resources\ParentSummonResource;
use App\Http\Resources\ProofOfRegistrationResource;

class StudentAffairsController extends Controller
{
    public function getStudentCard(Request $request)
    {
        try {
            $student = $request->user();

            if (!$student) {
                return ApiResponse::sendResponse(
                    401,
                    'غير مصرح لك بالوصول'
                );
            }

            $studentCard = \App\Models\StudentCard::where('user_id', $student->id)
                ->with(['student', 'grade', 'classroom'])
                ->first();

            if (!$studentCard) {
                return ApiResponse::sendResponse(
                    404,
                    'لا يوجد كارنيه للطالب'
                );
            }

            $data = [
                'student_name' => $studentCard->student?->name,
                'student_photo' => $studentCard->student_photo ? asset('storage/' . $studentCard->student_photo) : null,
                'grade' => $studentCard->grade?->grade_name ?? null,
                'classroom' => $studentCard->classroom?->name ?? null,
                'academic_year' => $studentCard->academic_year,
                'school_motto' => $studentCard->school_motto,
            ];

            return ApiResponse::sendResponse(
                200,
                'تم جلب بيانات الكارنيه بنجاح',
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

    public function getAbsenceWarnings(Request $request)
    {
        try {
            $student = $request->user();

            if (!$student) {
                return ApiResponse::sendResponse(
                    401,
                    'غير مصرح لك بالوصول'
                );
            }

            $absenceWarnings = AbsenceWarning::where('user_id', $student->id)
                ->with(['user', 'grade.stage'])
                ->orderBy('created_at', 'desc')
                ->get();

            $data = $absenceWarnings->map(function ($warning) {
                return [
                    'school_name' => $warning->school,
                    'academic_year' => $warning->academic_year,
                    'student_name' => $warning->user?->name,
                    'stage_name' => $warning->grade?->stage?->stage_name ?? '',
                    'grade_name' => $warning->grade?->grade_name,
                    'birth_date' => $warning->birth_date,
                    'parent_name' => $warning->parent_name,
                    'national_id' => $warning->national_id,
                    'religion' => $warning->religion,
                    'message' => $warning->message,
                    'issued_on_day' => $warning->issued_on_day,
                    'student_affairs_officer' => $warning->student_affairs_officer,
                    'stage_deputy' => $warning->stage_deputy,
                    'school_principal' => $warning->school_principal,
                    'administration' => $warning->administration,
                ];
            });

            return ApiResponse::sendResponse(
                200,
                'تم جلب إنذارات الغياب بنجاح',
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

    public function getHealthInsuranceLetters(Request $request)
    {
        try {
            $student = $request->user();

            if (!$student) {
                return ApiResponse::sendResponse(
                    401,
                    'غير مصرح لك بالوصول'
                );
            }

            $healthInsuranceLetters = HealthInsuranceLetter::where('user_id', $student->id)
                ->with(['user', 'grade', 'classroom'])
                ->orderBy('created_at', 'desc')
                ->get();

            $data = $healthInsuranceLetters->map(function ($letter) {
                return [
                    'school_name' => $letter->school_name,
                    'academic_year' => $letter->academic_year,
                    'student_name' => $letter->user?->name,
                    'grade_name' => $letter->grade?->grade_name,
                    'classroom_name' => $letter->classroom?->name,
                    'code' => $letter->user?->code,
                    'health_office' => $letter->health_office,
                    'student_affairs_officer' => $letter->student_affairs_officer,
                    'stage_deputy' => $letter->stage_deputy,
                    'school_principal' => $letter->school_principal,
                    'administration' => $letter->administration,
                ];
            });

            return ApiResponse::sendResponse(
                200,
                'تم جلب خطابات التأمين الصحي بنجاح',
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

    public function getExitPermits(Request $request)
    {
        try {
            $student = $request->user();

            if (!$student) {
                return ApiResponse::sendResponse(
                    401,
                    'غير مصرح لك بالوصول'
                );
            }

            $exitPermits = StudentExitPermit::where('user_id', $student->id)
                ->with(['user', 'grade', 'classroom'])
                ->orderBy('created_at', 'desc')
                ->get();

            $data = $exitPermits->map(function ($permit) {
                return [
                    'school' => $permit->school,
                    'academic_year' => $permit->academic_year,
                    'student_name' => $permit->user?->name,
                    'grade_name' => $permit->grade?->grade_name,
                    'classroom_name' => $permit->classroom?->name,
                    'exit_date' => $permit->exit_date,
                    'reason' => $permit->reason,
                    'parent_signature' => $permit->parent_signature,
                    'stage_deputy' => $permit->stage_deputy,
                    'school_principal' => $permit->school_principal,
                    'administration' => $permit->administration,
                ];
            });

            return ApiResponse::sendResponse(
                200,
                'تم جلب تصاريح الخروج بنجاح',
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

    public function getParentSummons(Request $request)
    {
        try {
            $student = $request->user();

            if (!$student) {
                return ApiResponse::sendResponse(
                    401,
                    'غير مصرح لك بالوصول'
                );
            }

            $parentSummons = ParentSummon::where('user_id', $student->id)
                ->with(['user', 'grade', 'classroom'])
                ->orderBy('created_at', 'desc')
                ->get();

            $data = $parentSummons->map(function ($summon) {
                return [
                    'school_name' => $summon->school,
                    'academic_year' => $summon->academic_year,
                    'student_name' => $summon->user?->name,
                    'grade_name' => $summon->grade?->grade_name,
                    'classroom_name' => $summon->classroom?->name,
                    'parent_name' => $summon->parent_name,
                    'reason' => $summon->reason,
                    'student_affairs_officer' => $summon->student_affairs_officer,
                    'stage_deputy' => $summon->stage_deputy,
                    'school_principal' => $summon->school_principal,
                    'administration' => $summon->administration,
                ];
            });

            return ApiResponse::sendResponse(
                200,
                'تم جلب استدعاءات ولي الأمر بنجاح',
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

    public function getProofOfRegistrations(Request $request)
    {
        try {
            $student = $request->user();

            if (!$student) {
                return ApiResponse::sendResponse(
                    401,
                    'غير مصرح لك بالوصول'
                );
            }

            $proofOfRegistrations = ProofOfRegistration::where('user_id', $student->id)
                ->with(['user', 'grade'])
                ->orderBy('created_at', 'desc')
                ->get();

            $data = $proofOfRegistrations->map(function ($proof) {
                return [
                    'school' => $proof->school,
                    'academic_year' => $proof->academic_year,
                    'student_name' => $proof->user?->name,
                    'grade_name' => $proof->grade?->grade_name,
                    'student_status' => $proof->student_status,
                    'national_id' => $proof->user?->national_id,
                    'birth_date' => $proof->user?->birth_date,
                    'religion' => $proof->user?->religion,
                    'address' => $proof->user?->father_address,
                    'student_affairs_officer' => $proof->student_affairs_officer,
                    'stage_deputy' => $proof->stage_deputy,
                    'school_principal' => $proof->school_principal,
                    'administration' => $proof->administration,
                ];
            });

            return ApiResponse::sendResponse(
                200,
                'تم جلب إفادات القيد بنجاح',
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
