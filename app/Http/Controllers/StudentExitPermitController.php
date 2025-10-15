<?php

namespace App\Http\Controllers;

use App\Models\StudentExitPermit;
use Mpdf\Mpdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class StudentExitPermitController extends Controller
{
    public function view(Request $request, StudentExitPermit $record)
    {
        return $this->generatePdf($record, 'inline');
    }

    public function download(Request $request, StudentExitPermit $record)
    {
        return $this->generatePdf($record, 'download');
    }

    public function saveAndPrint(Request $request, StudentExitPermit $record)
    {
        $response = $this->generatePdf($record, 'inline', true);
        $this->savePdfPath($record);
        return $response;
    }

    private function generatePdf(StudentExitPermit $record, $outputType = 'inline', $saveToStorage = false)
    {
        try {
            $record->load(['user', 'grade', 'classroom']);

            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'orientation' => 'P',
                'margin_left' => 10,
                'margin_right' => 10,
                'margin_top' => 10,
                'margin_bottom' => 10,
                'default_font' => 'dejavusans',
                'default_font_size' => 12,
                'autoScriptToLang' => true,
                'autoLangToFont' => true,
            ]);

            $mpdf->SetDirectionality('rtl');

            $data = $this->prepareData($record);
            $html = $this->getOfficialTemplate($data);

            $mpdf->WriteHTML($html);

            $filename = $this->getFilename($record);

            if ($saveToStorage) {
                $pdfContent = $mpdf->Output('', 'S');
                Storage::disk('public')->put("pdfs/student-exit-permits/{$filename}", $pdfContent);
                Log::info("Student Exit Permit PDF saved to storage: pdfs/student-exit-permits/{$filename}");
            }

            $pdfContent = $mpdf->Output('', 'S');
            $headers = [
                'Content-Type' => 'application/pdf',
                'Content-Length' => strlen($pdfContent),
                'Content-Disposition' => ($outputType === 'download')
                    ? "attachment; filename=\"{$filename}\""
                    : "inline; filename=\"{$filename}\"",
            ];

            return response($pdfContent, 200, $headers);
        } catch (\Exception $e) {
            Log::error("Student Exit Permit PDF Generation Error for record ID: {$record->id}");
            Log::error("Error Message: " . $e->getMessage());

            return response()->json([
                'error' => 'خطأ في إنشاء تصريح الخروج: ' . $e->getMessage()
            ], 500);
        }
    }

    private function prepareData(StudentExitPermit $record): array
    {
        return [
            'student_name' => $record->user?->name ?? 'غير محدد',
            'grade_name' => $record->grade?->grade_name ?? 'غير محدد',
            'classroom_name' => $record->classroom?->name ?? 'غير محدد',
            'school' => $record->school ?? 'مدرسة الفردوس الرسمية المتميزة للغات',
            'academic_year' => $record->academic_year ?? now()->format('Y') . '/' . now()->addYear()->format('Y'),
            'exit_date' => $record->exit_date?->format('d/m/Y') ?? now()->format('d/m/Y'),
            'reason' => $record->reason ?? 'للأهمية',
            'parent_signature' => $record->parent_signature ?? '',
            'student_affairs_officer' => $record->student_affairs_officer ?? 'نادية عزمي',
            'stage_deputy' => $record->stage_deputy ?? 'مروة حامد',
            'school_principal' => $record->school_principal ?? 'مروة حامد',
            'administration' => $record->administration ?? 'إدارة غرب المنصورة التعليمية',
        ];
    }

    private function getFilename(StudentExitPermit $record): string
    {
        $cleanStudentName = preg_replace('/[^\p{L}\p{N}\s\-_]/u', '', $record->user?->name ?? 'student');
        $cleanDate = $record->exit_date?->format('Y-m-d') ?? now()->format('Y-m-d');
        $filename = "تصريح-خروج-{$cleanStudentName}-{$cleanDate}.pdf";
        return str_replace([' ', '/', '\\'], ['-', '', ''], $filename);
    }

    private function savePdfPath(StudentExitPermit $record)
    {
        try {
            $filename = $this->getFilename($record);
            $record->update([
                'pdf_path' => "pdfs/student-exit-permits/{$filename}"
            ]);
        } catch (\Exception $e) {
            Log::error("Error saving PDF path for student exit permit ID: {$record->id}, Message: " . $e->getMessage());
        }
    }

    private function getOfficialTemplate(array $data): string
    {
        return view('pdfs.student-exit-permit', $data)->render();
    }
}
