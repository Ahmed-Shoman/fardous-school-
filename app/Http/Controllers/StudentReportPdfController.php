<?php

namespace App\Http\Controllers;

use App\Models\User;
use Mpdf\Mpdf;
use Illuminate\Http\Request;

class StudentReportPdfController extends Controller
{
    public function generateReport($userId)
    {
        $student = User::with([
            'grade',
            'classroom',
            'stage',
            'collections',
            'absences',
            'studentAbsences.dailyAbsence',
            'warnings',
            'evaluations.subject',
            'weeklyEvaluations',
            'results',
            'healthInsuranceLetters',
            'parentSummons',
            'studentExitPermits',
            'timetables.subject',
            'printDocuments',
            'bookDeliveryStudents'
        ])->findOrFail($userId);

        $data = $this->prepareData($student);

        $html = view('pdfs.student-report', $data)->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
        ]);

        $mpdf->WriteHTML($html);
        
        return $mpdf->Output('student-report-' . $student->name . '.pdf', 'I');
    }

    private function prepareData(User $student): array
    {
        return [
            // بيانات الطالب الأساسية
            'student_name' => $student->name,
            'national_id' => $student->national_id ?? '',
            'birth_date' => $student->birth_date ? $student->birth_date->format('d/m/Y') : '',
            'religion' => $student->religion ?? 'مسلم',
            'gender' => $student->gender ?? '',
            'address' => $student->father_address ?? '',
            'phone' => $student->father_phone ?? '',
            
            // بيانات الدراسة
            'stage_name' => $student->stage?->stage_name ?? '',
            'grade_name' => $student->grade?->grade_name ?? '',
            'classroom_name' => $student->classroom?->name ?? '',
            'academic_year' => now()->format('Y') . '/' . now()->addYear()->format('Y'),
            
            // بيانات ولي الأمر
            'father_name' => $student->father_name ?? '',
            'father_job' => $student->father_job ?? '',
            'father_phone' => $student->father_phone ?? '',
            'mother_name' => $student->mother_name ?? '',
            'mother_phone' => $student->mother_phone ?? '',
            'guardian_name' => $student->guardian_name ?? '',
            
            // الإيصالات
            'collections' => $student->collections->map(function ($collection) {
                return [
                    'date' => $collection->created_at->format('d/m/Y'),
                    'amount' => $collection->amount ?? 0,
                    'description' => $collection->description ?? '',
                    'receipt_number' => $collection->id,
                ];
            }),
            
            // الغياب
            'absences' => $student->studentAbsences
                ->filter(function ($absence) {
                    return in_array($absence->status, ['absent', 'excused']);
                })
                ->map(function ($absence) {
                    $statusText = match($absence->status) {
                        'absent' => 'غائب',
                        'excused' => 'غياب بعذر',
                        default => 'غير محدد'
                    };
                    return [
                        'date' => $absence->dailyAbsence?->date ? $absence->dailyAbsence->date->format('d/m/Y') : '',
                        'reason' => $statusText . ($absence->notes ? ' - ' . $absence->notes : ''),
                    ];
                }),
            
            // الإنذارات
            'warnings' => $student->warnings->map(function ($warning) {
                return [
                    'date' => $warning->created_at->format('d/m/Y'),
                    'reason' => $warning->message ?? '',
                ];
            }),
            
            // التقييمات
            'evaluations' => $student->evaluations->map(function ($evaluation) {
                return [
                    'date' => $evaluation->created_at->format('d/m/Y'),
                    'subject' => $evaluation->subject?->name ?? '',
                    'week_number' => $evaluation->week_number ?? '',
                    'weekly_total' => $evaluation->weekly_total ?? 0,
                    'midterm_avg' => $evaluation->avg_midterm_exams ?? 0,
                    'final_exam' => $evaluation->final_exam ?? 0,
                    'total' => $evaluation->total_evaluation ?? 0,
                    'result' => $evaluation->result ?? '',
                ];
            }),
            
            // التقييمات الأسبوعية
            'weeklyEvaluations' => $student->weeklyEvaluations->map(function ($evaluation) {
                return [
                    'date' => $evaluation->created_at->format('d/m/Y'),
                    'week' => $evaluation->week ?? '',
                    'evaluation' => $evaluation->evaluation ?? '',
                ];
            }),
            
            // النتائج
            'results' => $student->results->map(function ($result) {
                return [
                    'date' => $result->created_at->format('d/m/Y'),
                    'subject' => $result->subject ?? '',
                    'grade' => $result->grade ?? '',
                    'total' => $result->total ?? '',
                ];
            }),
            
            // خطابات التأمين الصحي
            'healthInsuranceLetters' => $student->healthInsuranceLetters->map(function ($letter) {
                return [
                    'date' => $letter->created_at->format('d/m/Y'),
                    'academic_year' => $letter->academic_year ?? '',
                ];
            }),
            
            // استدعاءات ولي الأمر
            'parentSummons' => $student->parentSummons->map(function ($summon) {
                return [
                    'date' => $summon->summon_date ? $summon->summon_date->format('d/m/Y') : '',
                    'reason' => $summon->reason ?? '',
                ];
            }),
            
            // تصاريح الخروج
            'studentExitPermits' => $student->studentExitPermits->map(function ($permit) {
                return [
                    'date' => $permit->exit_date ? $permit->exit_date->format('d/m/Y') : '',
                    'reason' => $permit->reason ?? '',
                ];
            }),
            
            // الجداول الدراسية
            'timetables' => $student->timetables->map(function ($timetable) {
                return [
                    'day' => $timetable->day ?? '',
                    'period' => $timetable->period ?? '',
                    'subject' => $timetable->subject?->name ?? '',
                    'teacher' => $timetable->teacher_name ?? '',
                ];
            }),
            
            // المستندات المطبوعة (إثبات القيد)
            'printDocuments' => $student->printDocuments->map(function ($document) {
                return [
                    'date' => $document->created_at->format('d/m/Y'),
                    'academic_year' => $document->academic_year ?? '',
                    'status' => $document->student_status ?? '',
                ];
            }),
            
            // تسليم الكتب
            'bookDeliveryStudents' => $student->bookDeliveryStudents->map(function ($delivery) {
                return [
                    'date' => $delivery->created_at->format('d/m/Y'),
                    'book_name' => $delivery->book_name ?? '',
                    'quantity' => $delivery->quantity ?? 0,
                    'status' => $delivery->status ?? '',
                ];
            }),
            
            'school' => 'مدرسة الفردوس الرسمية المتميزة للغات',
            'administration' => 'إدارة غرب المنصورة التعليمية',
        ];
    }
}
