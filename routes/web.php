<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsenceWarningPdfController;
use App\Http\Controllers\HealthInsurancePdfController;
use App\Http\Controllers\ProofOfRegistrationPdfController;
use App\Http\Controllers\ParentSummonPdfController;
use App\Http\Controllers\StudentExitPermitPdfController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

Route::get('/', function () {
    return view('welcome');
});

// Language Switcher
Route::get('/switch-language/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        Session::put('locale', $locale);
        App::setLocale($locale);
    }
    return redirect()->back();
})->name('switch.language');

// Absence Warnings
Route::controller(AbsenceWarningPdfController::class)->group(function () {
    Route::get('/absence-warnings/{record}/view', 'view')->name('absence-warning.view');
    Route::get('/absence-warnings/{record}/download', 'download')->name('absence-warning.download');
    Route::get('/absence-warnings/{record}/save-print', 'saveAndPrint')->name('absence-warning.save-print');
    Route::get('/absence-warnings/{record}/print-email', 'printAndEmail')->name('absence-warning.print-email');
    Route::get('/absence-warnings/{record}/print-whatsapp', 'printAndWhatsapp')->name('absence-warning.print-whatsapp');
    Route::get('/absence-warnings/preview/{userId}', 'preview')->name('absence-warning.preview');
});

// Health Insurance
Route::controller(HealthInsurancePdfController::class)->group(function () {
    Route::get('/health-insurance/{record}/view', 'view')->name('health-insurance.view');
    Route::get('/health-insurance/{record}/download', 'download')->name('health-insurance.download');
    Route::get('/health-insurance/{record}/save-print', 'saveAndPrint')->name('health-insurance.save-print');
    Route::get('/health-insurance/{record}/print-email', 'printAndEmail')->name('health-insurance.print-email');
    Route::get('/health-insurance/{record}/print-whatsapp', 'printAndWhatsapp')->name('health-insurance.print-whatsapp');
    Route::get('/health-insurance/preview/{userId}', 'preview')->name('health-insurance.preview');
});

// Proof of Registration
Route::controller(ProofOfRegistrationPdfController::class)->group(function () {
    Route::get('/proof-registrations/{record}/view', 'view')->name('proof-registration.view');
    Route::get('/proof-registrations/{record}/download', 'download')->name('proof-registration.download');
    Route::get('/proof-registrations/{record}/save-print', 'saveAndPrint')->name('proof-registration.save-print');
    Route::get('/proof-registrations/{record}/print-email', 'printAndEmail')->name('proof-registration.print-email');
    Route::get('/proof-registrations/{record}/print-whatsapp', 'printAndWhatsapp')->name('proof-registration.print-whatsapp');
    Route::get('/proof-registrations/preview/{userId}', 'preview')->name('proof-registration.preview');
});

// Parent Summon
Route::controller(ParentSummonPdfController::class)->group(function () {
    Route::get('/parent-summon/{record}/view', 'view')->name('parent-summon.view');
    Route::get('/parent-summon/{record}/download', 'download')->name('parent-summon.download');
    Route::get('/parent-summon/{record}/save-print', 'saveAndPrint')->name('parent-summon.save-print');
    Route::get('/parent-summon/{record}/print-email', 'printAndEmail')->name('parent-summon.print-email');
    Route::get('/parent-summon/{record}/print-whatsapp', 'printAndWhatsapp')->name('parent-summon.print-whatsapp');
    Route::get('/parent-summon/preview/{userId}', 'preview')->name('parent-summon.preview');
});

// Student Exit Permit
Route::controller(StudentExitPermitPdfController::class)->group(function () {
    Route::get('/student-exit-permit/{record}/view', 'view')->name('student-exit-permit.view');
    Route::get('/student-exit-permit/{record}/download', 'download')->name('student-exit-permit.download');
    Route::get('/student-exit-permit/{record}/save-print', 'saveAndPrint')->name('student-exit-permit.save-print');
    Route::get('/student-exit-permit/{record}/print-email', 'printAndEmail')->name('student-exit-permit.print-email');
    Route::get('/student-exit-permit/{record}/print-whatsapp', 'printAndWhatsapp')->name('student-exit-permit.print-whatsapp');
    Route::get('/student-exit-permit/preview/{userId}', 'preview')->name('student-exit-permit.preview');
});

// Student Card
Route::controller(\App\Http\Controllers\StudentCardPdfController::class)->group(function () {
    Route::get('/student-card/{record}/view', 'view')->name('student-card.view');
    Route::get('/student-card/{record}/download', 'download')->name('student-card.download');
    Route::get('/student-card/{record}/save-print', 'saveAndPrint')->name('student-card.save-print');
    Route::get('/student-card/{record}/print-email', 'printAndEmail')->name('student-card.print-email');
    Route::get('/student-card/{record}/print-whatsapp', 'printAndWhatsapp')->name('student-card.print-whatsapp');
});

// Student Report
Route::get('/student-report/{userId}', [\App\Http\Controllers\StudentReportPdfController::class, 'generateReport'])
    ->name('student.report');
