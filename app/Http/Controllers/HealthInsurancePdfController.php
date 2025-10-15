<?php

namespace App\Http\Controllers;

use App\Models\HealthInsuranceLetter;
use Mpdf\Mpdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class HealthInsurancePdfController extends Controller
{
    public function view(Request $request, HealthInsuranceLetter $record)
    {
        return $this->generatePdf($record, 'inline');
    }

    public function download(Request $request, HealthInsuranceLetter $record)
    {
        return $this->generatePdf($record, 'download');
    }

    public function saveAndPrint(Request $request, HealthInsuranceLetter $record)
    {
        $response = $this->generatePdf($record, 'inline', true);
        $this->savePdfPath($record);
        return $response;
    }

    public function printAndEmail(Request $request, HealthInsuranceLetter $record)
    {
        try {
         
            $this->generatePdf($record, 'inline', true);
            $this->savePdfPath($record);
    
            $record->load('user');
            $email = $record->user?->father_email ?? $record->user?->email ?? '';
            $studentName = $record->user?->name ?? 'الطالب';
            
            if (empty($email)) {
                return back()->with('error', 'البريد الإلكتروني غير متوفر لهذا الطالب');
            }
            
            $pdfPath = Storage::disk('public')->path($record->pdf_path);
 
            Mail::raw("السلام عليكم ورحمة الله وبركاته،\n\nنرسل لكم خطاب التأمين الصحي للطالب: {$studentName}\n\nتجدون الملف مرفقاً مع هذا البريد.\n\nمع تحيات إدارة المدرسة", function ($message) use ($email, $studentName, $pdfPath) {
                $message->to($email)
                    ->subject("خطاب تأمين صحي - {$studentName}")
                    ->attach($pdfPath, [
                        'as' => 'خطاب-تأمين-صحي.pdf',
                        'mime' => 'application/pdf',
                    ]);
            });
            
            return back()->with('success', 'تم إرسال البريد الإلكتروني بنجاح إلى: ' . $email);
            
        } catch (\Exception $e) {
            Log::error("Email sending failed: " . $e->getMessage());
            return back()->with('error', 'فشل إرسال البريد الإلكتروني: ' . $e->getMessage());
        }
    }

    public function printAndWhatsapp(Request $request, HealthInsuranceLetter $record)
    {
        $this->generatePdf($record, 'inline', true);
        $this->savePdfPath($record);
    
        $record->load('user');
        $phone = $record->user?->father_phone ?? $record->user?->phone ?? '';
        
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
     
        if (!str_starts_with($phone, '20') && strlen($phone) == 11) {
            $phone = '20' . ltrim($phone, '0');
        }
        
        $studentName = $record->user?->name ?? 'الطالب';
        $pdfUrl = url(Storage::url($record->pdf_path));
        
    
        $message = "السلام عليكم ورحمة الله وبركاته،\n\nنرسل لكم خطاب التأمين الصحي للطالب: {$studentName}\n\nيمكنكم تحميل الملف من الرابط التالي:\n{$pdfUrl}\n\nمع تحيات إدارة المدرسة";
        
  
        return redirect("https://wa.me/{$phone}?text=" . urlencode($message));
    }

    public function preview(Request $request, $userId)
    {
        $tempRecord = new HealthInsuranceLetter();
        $tempRecord->user_id = $userId;
        $tempRecord->id = 0;
        
        return $this->generatePdf($tempRecord, 'inline', false);
    }

    private function generatePdf(HealthInsuranceLetter $record, string $outputType = 'inline', bool $saveToStorage = false)
    {
        set_time_limit(300);

        try {
            $record->load(['user', 'grade', 'classroom']);

            if (!$record->user || !$record->grade || !$record->classroom) {
                Log::error("Missing relationships for record ID: {$record->id}");
                return response()->json(['error' => 'بيانات الطالب غير مكتملة'], 500);
            }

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

            Log::info("Generating PDF for record ID: {$record->id}, HTML Length: " . strlen($html));

            $mpdf->WriteHTML($html);

            $filename = $this->getFilename($record);

            if ($saveToStorage) {
                $pdfContent = $mpdf->Output('', 'S');
                Storage::disk('public')->put("pdfs/health-insurance/{$filename}", $pdfContent);
                Log::info("PDF saved to storage: pdfs/health-insurance/{$filename}");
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
            Log::error("PDF Generation Error for record ID: " . ($record->id ?? 'unknown'));
            Log::error("Error Message: " . $e->getMessage());
            Log::error("Stack Trace: " . $e->getTraceAsString());

            return response()->json([
                'error' => 'خطأ في إنشاء PDF: ' . $e->getMessage(),
                'details' => $e->getTraceAsString()
            ], 500);
        }
    }

    private function prepareData(HealthInsuranceLetter $record): array
    {
        return [
            'student_name' => $record->user?->name ?? 'غير محدد',
            'grade_name' => $record->grade?->grade_name ?? 'غير محدد',
            'classroom_name' => $record->classroom?->name ?? 'غير محدد',
            'school_name' => $record->school_name ?? 'مدرسة الفردوس الرسمية المتميزة للغات',
            'academic_year' => $record->academic_year ?? now()->format('Y') . '/' . now()->addYear()->format('Y'),
            'code' => $record->user?->code ?? '',
            'health_office' => $record->health_office ?? 'مكتب الصحة بغرب المنصورة',
            'student_affairs_officer' => $record->student_affairs_officer ?? 'نادية عزمي',
            'stage_deputy' => $record->stage_deputy ?? 'غير محدد',
            'school_principal' => $record->school_principal ?? 'مروة حامد',
            'administration' => $record->administration ?? '........',
        ];
    }

    private function getFilename(HealthInsuranceLetter $record): string
    {
        $cleanStudentName = preg_replace('/[^\p{L}\p{N}\s\-_]/u', '', $record->user?->name ?? 'student');
        $cleanDate = now()->format('Y-m-d');
        $filename = "خطاب-تأمين-صحي-{$cleanStudentName}-{$cleanDate}.pdf";
        return str_replace([' ', '/', '\\'], ['-', '', ''], $filename);
    }

    private function savePdfPath(HealthInsuranceLetter $record)
    {
        try {
            $filename = $this->getFilename($record);
            $record->update([
                'pdf_path' => "pdfs/health-insurance/{$filename}"
            ]);
        } catch (\Exception $e) {
            Log::error("Error saving PDF path for record ID: {$record->id}, Message: " . $e->getMessage());
        }
    }

    private function getOfficialTemplate(array $data): string
    {
        return view('pdfs.health-insurance', $data)->render();
    }
}
