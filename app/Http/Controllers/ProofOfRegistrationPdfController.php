<?php

namespace App\Http\Controllers;

use App\Models\ProofOfRegistration;
use Mpdf\Mpdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProofOfRegistrationPdfController extends Controller
{
    public function view(Request $request, ProofOfRegistration $record)
    {
        return $this->generatePdf($record, 'inline');
    }

    public function download(Request $request, ProofOfRegistration $record)
    {
        return $this->generatePdf($record, 'download');
    }

    public function saveAndPrint(Request $request, ProofOfRegistration $record)
    {
        $response = $this->generatePdf($record, 'inline', true);
        $this->savePdfPath($record);
        return $response;
    }

    public function printAndEmail(Request $request, ProofOfRegistration $record)
    {
        try {
            // Generate and save PDF
            $this->generatePdf($record, 'inline', true);
            $this->savePdfPath($record);
            
            // Get student and parent email
            $record->load('user');
            $email = $record->user?->father_email ?? $record->user?->email ?? '';
            $studentName = $record->user?->name ?? 'الطالب';
            
            if (empty($email)) {
                return back()->with('error', 'البريد الإلكتروني غير متوفر لهذا الطالب');
            }
            
            $pdfPath = Storage::disk('public')->path($record->pdf_path);
            
            // Send email with PDF attachment
            Mail::raw("السلام عليكم ورحمة الله وبركاته،\n\nنرسل لكم إثبات قيد الطالب: {$studentName}\n\nتجدون الملف مرفقاً مع هذا البريد.\n\nمع تحيات إدارة المدرسة", function ($message) use ($email, $studentName, $pdfPath) {
                $message->to($email)
                    ->subject("إثبات قيد - {$studentName}")
                    ->attach($pdfPath, [
                        'as' => 'إثبات-قيد.pdf',
                        'mime' => 'application/pdf',
                    ]);
            });
            
            return back()->with('success', 'تم إرسال البريد الإلكتروني بنجاح إلى: ' . $email);
            
        } catch (\Exception $e) {
            Log::error("Email sending failed: " . $e->getMessage());
            return back()->with('error', 'فشل إرسال البريد الإلكتروني: ' . $e->getMessage());
        }
    }

    public function printAndWhatsapp(Request $request, ProofOfRegistration $record)
    {
        // Generate and save PDF
        $this->generatePdf($record, 'inline', true);
        $this->savePdfPath($record);
        
        // Get student and parent phone
        $record->load('user');
        $phone = $record->user?->father_phone ?? $record->user?->phone ?? '';
        
        // Remove any non-numeric characters and format phone number
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Add country code if not present (assuming Egypt +20)
        if (!str_starts_with($phone, '20') && strlen($phone) == 11) {
            $phone = '20' . ltrim($phone, '0');
        }
        
        $studentName = $record->user?->name ?? 'الطالب';
        $pdfUrl = url(Storage::url($record->pdf_path));
        
        // Create WhatsApp message
        $message = "السلام عليكم ورحمة الله وبركاته،\n\nنرسل لكم إثبات قيد الطالب: {$studentName}\n\nيمكنكم تحميل الملف من الرابط التالي:\n{$pdfUrl}\n\nمع تحيات إدارة المدرسة";
        
        // Redirect to WhatsApp with message
        return redirect("https://wa.me/{$phone}?text=" . urlencode($message));
    }

    public function preview(Request $request, $userId)
    {
        // إنشاء record مؤقت للمعاينة فقط
        $tempRecord = new ProofOfRegistration();
        $tempRecord->user_id = $userId;
        $tempRecord->id = 0; // معرف مؤقت
        
        return $this->generatePdf($tempRecord, 'inline', false);
    }

    private function generatePdf(ProofOfRegistration $record, $outputType = 'inline', $saveToStorage = false)
    {
        try {
            $record->load(['user', 'grade']);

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
            $mpdf->autoScriptToLang = true;
            $mpdf->autoLangToFont = true;
            $data = $this->prepareData($record);
            $html = $this->getOfficialTemplate($data);

            $mpdf->WriteHTML($html);

            $filename = $this->getFilename($record);

            if ($saveToStorage) {
                $pdfContent = $mpdf->Output('', 'S');
                Storage::disk('public')->put("pdfs/proof-registrations/{$filename}", $pdfContent);
                Log::info("Proof of Registration PDF saved to storage: pdfs/proof-registrations/{$filename}");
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
            Log::error('Proof of Registration PDF Generation Error: ' . $e->getMessage());
            Log::error('Stack Trace: ' . $e->getTraceAsString());

            return response()->json([
                'error' => 'خطأ في إنشاء إفادة القيد: ' . $e->getMessage()
            ], 500);
        }
    }

    private function prepareData(ProofOfRegistration $record): array
    {
        $gradeName = $this->getGradeName($record);

        return [
            'student_name' => $record->user?->name ?? 'غير محدد',
            'national_id' => $record->national_id ?? '',
            'address' => $record->address ?? $record->user?->father_address ?? '',
            'center' => $record->center ?? '',
            'governorate' => $record->governorate ?? '',
            'directorate' => $record->directorate ?? 'الدقهلية',
            'administration' => $record->administration ?? 'إدارة غرب المنصورة التعليمية',
            'school' => $record->school ?? 'مدرسة الفردوس الرسمية المتميزة للغات',
            'academic_year' => $record->academic_year ?? now()->format('Y') . '/' . (now()->addYear()->format('Y')),
            'student_status' => $record->student_status ?? 'مقيد',
            'student_affairs_officer' => $record->student_affairs_officer ?? 'نادية عزمي',
            'stage_deputy' => $record->stage_deputy ?? 'مروة حامد',
            'school_principal' => $record->school_principal ?? 'مروة حامد',
            'birth_date' => $record->birth_date ? $record->birth_date->format('d/m/Y') : '',
            'religion' => $record->religion ?? 'مسلم',
            'notes' => $record->notes ?? '',
            'grade_name' => $gradeName,
        ];
    }

    private function getGradeName(ProofOfRegistration $record): string
    {
        if ($record->grade && $record->grade->grade_name) {
            return $record->grade->grade_name;
        }

        $grades = [
            1 => 'الأول الابتدائي',
            2 => 'الثاني الابتدائي',
            3 => 'الثالث الابتدائي',
            4 => 'الرابع الابتدائي',
            5 => 'الخامس الابتدائي',
            6 => 'السادس الابتدائي',
        ];

        return $grades[$record->grade_id] ?? 'غير محدد';
    }

    private function getFilename(ProofOfRegistration $record): string
    {
        $cleanStudentName = preg_replace('/[^\p{L}\p{N}\s\-_]/u', '', $record->user?->name ?? 'student');
        $cleanDate = now()->format('Y-m-d');
        $filename = "إفادة-قيد-{$cleanStudentName}-{$cleanDate}.pdf";
        return str_replace([' ', '/', '\\'], ['-', '', ''], $filename);
    }

    private function savePdfPath(ProofOfRegistration $record)
    {
        try {
            $filename = $this->getFilename($record);
            $record->update([
                'pdf_path' => "pdfs/proof-registrations/{$filename}"
            ]);
        } catch (\Exception $e) {
            Log::error("Error saving PDF path for proof of registration ID: {$record->id}, Message: " . $e->getMessage());
        }
    }

    private function getOfficialTemplate(array $data): string
    {
        return view('pdfs.proof-of-registration', $data)->render();
    }
}
