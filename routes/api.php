<?php

use App\Http\Controllers\Api\AchievementController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\ForgotPasswordController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\RegistrationController;
use App\Http\Controllers\Api\StudentAffairsController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\StudentEvaluationController;
use App\Http\Controllers\Api\StudentTimetableController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\TeacherExamController;
use App\Http\Controllers\Api\Teachers\ProfileTeacherController;
use App\Http\Controllers\Api\Teachers\UploadResultController;
use App\Http\Controllers\Api\TeacherScheduleController;
use App\Http\Controllers\Api\TopStudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

##top-students
Route::get('top-students', [TopStudentController::class, 'top_student']);

##blogs
Route::get('blogs', [BlogController::class, 'blogs']);
Route::get('blogs/{blog:slug}', [BlogController::class, 'show']);

// Registration Routes
Route::prefix('registration')->group(function () {
    Route::post('/step1', [RegistrationController::class, 'step1']);
    Route::middleware('auth:sanctum')->post('/step2', [RegistrationController::class, 'step2']);
});

#Log in
Route::post('login', [LoginController::class, 'login']);
Route::middleware('auth:sanctum')->post('logout', [LoginController::class, 'logout']);

#forgot-password
Route::post('auth/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp']);
Route::post('auth/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword']);

#Student (auth:sanctum)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('profile', [ProfileController::class, 'show']);
    Route::post('profile/update', [ProfileController::class, 'update']);
    Route::get('/monthly-exams', [StudentEvaluationController::class, 'getMonthlyExams']);
    Route::get('/final-results', [StudentEvaluationController::class, 'getFinalResults']);
    Route::get('/student/timetable', [StudentTimetableController::class, 'index']);
});


#Get students
Route::get('/students', [StudentController::class, 'students']);
Route::get('/students/{id}', [StudentController::class, 'one_student']);
Route::get('/students/classroom/{stage_id}/{grade_id}/{classroom_id}', [StudentController::class, 'getStudentsByClassroom']);


#teacher
Route::post('/teacher/login', [TeacherController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/teacher/logout', [TeacherController::class, 'logout']);
    Route::get('/teacher/profile', [TeacherController::class, 'profile']);
    Route::get('teacher/subjects', [ProfileTeacherController::class, 'allTeacherSubjects']);
});

#exam
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/my-grades', [ExamController::class, 'myGrades']);
    Route::get('/my-final-results', [ExamController::class, 'myFinalResults']);
});

#achievements
Route::get('/achievements', [AchievementController::class, 'index']);
Route::get('/achievements/{slug}', [AchievementController::class, 'show']);

#events
Route::get('events', [EventController::class, 'index']);
Route::get('events/{slug}', [EventController::class, 'show']);

#TeacherExam
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/teacher/exams/upload', [TeacherExamController::class, 'upload']);
});

#Teacher Routes (auth:sanctum)
Route::middleware('auth:sanctum')->prefix('teacher')->group(function () {
    // Results
    Route::post('/results-step1', [UploadResultController::class, 'step1']);
    Route::post('/results-step2', [UploadResultController::class, 'resultStep2']);
    Route::post('/results-step3', [UploadResultController::class, 'step3']);
    Route::get('/my-evaluations', [TeacherController::class, 'getMyEvaluations']);
    Route::get('/students-final-results', [TeacherController::class, 'getFinalResults']);
    
    // Files
    Route::post('/files/upload', [TeacherController::class, 'upload']);
    Route::get('/files', [TeacherController::class, 'file']);
    
    // Schedule & Subjects
    Route::get('/subjects-list', [TeacherScheduleController::class, 'getMySubjects']);
    Route::get('/weekly-schedule', [TeacherScheduleController::class, 'getMySchedule']);
});

#Teacher Evaluations (auth:teacher)
Route::middleware(['auth:teacher'])->group(function () {
    Route::get('/debug-info', [\App\Http\Controllers\Api\EvaluationController::class, 'debugTeacherInfo']);
    Route::get('/my-subjects', [\App\Http\Controllers\Api\EvaluationController::class, 'getMySubjects']);
    Route::get('/students/{subject_id}', [\App\Http\Controllers\Api\EvaluationController::class, 'getStudentsBySubject']);
    Route::post('/weekly', [\App\Http\Controllers\Api\EvaluationController::class, 'storeWeeklyEvaluation']);
    Route::post('/batch-weekly', [\App\Http\Controllers\Api\EvaluationController::class, 'batchStoreWeeklyEvaluations']);
    Route::post('/exams', [\App\Http\Controllers\Api\EvaluationController::class, 'storeExamScores']);
    Route::post('/batch-exams', [\App\Http\Controllers\Api\EvaluationController::class, 'batchStoreExamScores']);
    Route::get('/{user_id}/{subject_id}', [\App\Http\Controllers\Api\EvaluationController::class, 'getStudentEvaluations']);
});

#Student Affairs (auth:sanctum)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/student-card', [StudentAffairsController::class, 'getStudentCard']);
    Route::get('/absence-warnings', [StudentAffairsController::class, 'getAbsenceWarnings']);
    Route::get('/health-insurance-letters', [StudentAffairsController::class, 'getHealthInsuranceLetters']);
    Route::get('/exit-permits', [StudentAffairsController::class, 'getExitPermits']);
    Route::get('/parent-summons', [StudentAffairsController::class, 'getParentSummons']);
    Route::get('/proof-of-registrations', [StudentAffairsController::class, 'getProofOfRegistrations']);
});

