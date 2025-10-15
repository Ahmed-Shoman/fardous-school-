<?php

namespace App\Http\Controllers;

use App\Models\StudentCard;
use Mpdf\Mpdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class StudentCardPdfController extends Controller
{
    public function view(StudentCard $record)
    {
        return $this->generatePdf($record, 'inline');
    }

    public function download(StudentCard $record)
    {
        return $this->generatePdf($record, 'download');
    }

    public function saveAndPrint(StudentCard $record)
    {
        $response = $this->generatePdf($record, 'inline', true);
        $this->savePdfPath($record);
        return $response;
    }

    public function printAndEmail(Request $request, StudentCard $record)
    {
        try {
            // Generate and save PDF
            $this->generatePdf($record, 'inline', true);
            $this->savePdfPath($record);
            
            // Get student email
            $record->load('student');
            $email = $record->student?->father_email ?? $record->student?->email ?? '';
            $studentName = $record->student?->name ?? 'الطالب';
            
            if (empty($email)) {
                return back()->with('error', 'البريد الإلكتروني غير متوفر لهذا الطالب');
            }
            
            $pdfPath = Storage::disk('public')->path($record->pdf_path);
            
            // Send email with PDF attachment
            Mail::raw("السلام عليكم ورحمة الله وبركاته،\n\nنرسل لكم كارنيه الطالب: {$studentName}\n\nتجدون الملف مرفقاً مع هذا البريد.\n\nمع تحيات إدارة المدرسة", function ($message) use ($email, $studentName, $pdfPath) {
                $message->to($email)
                    ->subject("كارنيه الطالب - {$studentName}")
                    ->attach($pdfPath, [
                        'as' => 'كارنيه-الطالب.pdf',
                        'mime' => 'application/pdf',
                    ]);
            });
            
            return back()->with('success', 'تم إرسال البريد الإلكتروني بنجاح إلى: ' . $email);
            
        } catch (\Exception $e) {
            Log::error("Email sending failed: " . $e->getMessage());
            return back()->with('error', 'فشل إرسال البريد الإلكتروني: ' . $e->getMessage());
        }
    }

    public function printAndWhatsapp(Request $request, StudentCard $record)
    {
        // Generate and save PDF
        $this->generatePdf($record, 'inline', true);
        $this->savePdfPath($record);
        
        // Get student phone
        $record->load('student');
        $phone = $record->student?->father_phone ?? $record->student?->phone ?? '';
        
        // Remove any non-numeric characters and format phone number
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Add country code if not present (assuming Egypt +20)
        if (!str_starts_with($phone, '20') && strlen($phone) == 11) {
            $phone = '20' . ltrim($phone, '0');
        }
        
        $studentName = $record->student?->name ?? 'الطالب';
        $pdfUrl = url(Storage::url($record->pdf_path));
        
        // Create WhatsApp message
        $message = "السلام عليكم ورحمة الله وبركاته،\n\nنرسل لكم كارنيه الطالب: {$studentName}\n\nيمكنكم تحميل الملف من الرابط التالي:\n{$pdfUrl}\n\nمع تحيات إدارة المدرسة";
        
        // Redirect to WhatsApp with message
        return redirect("https://wa.me/{$phone}?text=" . urlencode($message));
    }

    private function generatePdf(StudentCard $record, string $outputType = 'inline', bool $saveToStorage = false)
    {
        set_time_limit(120);

        try {
            // Check if PDF already exists in storage and return it directly
            if (!$saveToStorage && $record->pdf_path && Storage::disk('public')->exists($record->pdf_path)) {
                $pdfContent = Storage::disk('public')->get($record->pdf_path);
                $filename = $this->getFilename($record);
                
                $headers = [
                    'Content-Type' => 'application/pdf',
                    'Content-Length' => strlen($pdfContent),
                    'Content-Disposition' => ($outputType === 'download')
                        ? "attachment; filename=\"{$filename}\""
                        : "inline; filename=\"{$filename}\"",
                ];
                
                return response($pdfContent, 200, $headers);
            }

            // Load relationships if not already loaded
            if (!$record->relationLoaded('student')) {
                $record->load(['student', 'grade', 'classroom']);
            }

            if (!$record->student) {
                Log::error("Missing student for record ID: {$record->id}");
                return response()->json(['error' => 'بيانات الطالب غير مكتملة'], 500);
            }

            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => [85.6, 53.98],
                'orientation' => 'L',
                'margin_left' => 0,
                'margin_right' => 0,
                'margin_top' => 0,
                'margin_bottom' => 0,
                'default_font' => 'dejavusans',
                'default_font_size' => 8,
                'autoScriptToLang' => true,
                'autoLangToFont' => true,
                'useSubstitutions' => false,
                'simpleTables' => true,
                'packTableData' => true,
            ]);

            $mpdf->SetDirectionality('rtl');

            $data = $this->prepareData($record);
            $html = $this->getOfficialTemplate($data);

            $mpdf->WriteHTML($html);

            $filename = $this->getFilename($record);
            $pdfContent = $mpdf->Output('', 'S');

            // Always save PDF for future use (caching)
            if ($saveToStorage || !$record->pdf_path) {
                Storage::disk('public')->put("pdfs/student-cards/{$filename}", $pdfContent);
                
                // Update record with PDF path if not set
                if (!$record->pdf_path) {
                    $record->update(['pdf_path' => "pdfs/student-cards/{$filename}"]);
                }
            }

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

    private function prepareData(StudentCard $record): array
    {
        // Optimize photo processing
        $studentPhoto = null;
        if ($record->student_photo) {
            $photoPath = public_path('storage/' . $record->student_photo);
            if (file_exists($photoPath)) {
                try {
                    // Get image content and encode to base64
                    $imageContent = file_get_contents($photoPath);
                    $imageType = mime_content_type($photoPath);
                    $studentPhoto = 'data:' . $imageType . ';base64,' . base64_encode($imageContent);
                } catch (\Exception $e) {
                    Log::warning("Failed to load photo for record {$record->id}: " . $e->getMessage());
                    $studentPhoto = null;
                }
            }
        }

        return [
            'student_name' => $record->student?->name ?? 'غير محدد',
            'school' => 'مدرسة الفردوس الرسمية المتميزة للغات',
            'class' => ($record->grade?->grade_name ?? '') . ' - ' . ($record->classroom?->name ?? ''),
            'academic_year' => $record->academic_year ?? now()->format('Y') . '/' . now()->addYear()->format('Y'),
            'school_motto' => $record->school_motto ?? 'العلم أساس التقدم',
            'deputy_name' => 'ياسر صلاح',
            'principal_name' => 'حنان',
            'student_photo' => $studentPhoto,
        ];
    }

    private function getFilename(StudentCard $record): string
    {
        $cleanStudentName = preg_replace('/[^\p{L}\p{N}\s\-_]/u', '', $record->student?->name ?? 'student');
        $filename = "كارنيه-{$cleanStudentName}.pdf";
        return str_replace([' ', '/', '\\'], ['-', '', ''], $filename);
    }

    private function savePdfPath(StudentCard $record)
    {
        try {
            $filename = $this->getFilename($record);
            $record->update([
                'pdf_path' => "pdfs/student-cards/{$filename}"
            ]);
        } catch (\Exception $e) {
            Log::error("Error saving PDF path for record ID: {$record->id}, Message: " . $e->getMessage());
        }
    }

    private function getOfficialTemplate(array $data): string
    {
        return view('pdfs.student-card', $data)->render();
    }
}
