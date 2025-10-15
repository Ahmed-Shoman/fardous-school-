<?php

namespace App\Http\Controllers;

use App\Models\AbsenceWarning;
use Mpdf\Mpdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AbsenceWarningPdfController extends Controller
{
    public function view(Request $request, AbsenceWarning $record)
    {
        return $this->generatePdf($record, 'inline');
    }

    public function download(Request $request, AbsenceWarning $record)
    {
        return $this->generatePdf($record, 'download');
    }

    public function saveAndPrint(Request $request, AbsenceWarning $record)
    {
        $response = $this->generatePdf($record, 'inline', true);
        $this->savePdfPath($record);
        return $response;
    }

    public function printAndEmail(Request $request, AbsenceWarning $record)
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
            Mail::raw("السلام عليكم ورحمة الله وبركاته،\n\nنرسل لكم إنذار غياب للطالب: {$studentName}\n\nتجدون الملف مرفقاً مع هذا البريد.\n\nمع تحيات إدارة المدرسة", function ($message) use ($email, $studentName, $pdfPath) {
                $message->to($email)
                    ->subject("إنذار غياب - {$studentName}")
                    ->attach($pdfPath, [
                        'as' => 'إنذار-غياب.pdf',
                        'mime' => 'application/pdf',
                    ]);
            });
            
            return back()->with('success', 'تم إرسال البريد الإلكتروني بنجاح إلى: ' . $email);
            
        } catch (\Exception $e) {
            Log::error("Email sending failed: " . $e->getMessage());
            return back()->with('error', 'فشل إرسال البريد الإلكتروني: ' . $e->getMessage());
        }
    }

    public function printAndWhatsapp(Request $request, AbsenceWarning $record)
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
        $message = "السلام عليكم ورحمة الله وبركاته،\n\nنرسل لكم إنذار غياب للطالب: {$studentName}\n\nيمكنكم تحميل الملف من الرابط التالي:\n{$pdfUrl}\n\nمع تحيات إدارة المدرسة";
        
        // Redirect to WhatsApp with message
        return redirect("https://wa.me/{$phone}?text=" . urlencode($message));
    }

    public function preview(Request $request, $userId)
    {
        // إنشاء record مؤقت للمعاينة فقط
        $tempRecord = new AbsenceWarning();
        $tempRecord->user_id = $userId;
        $tempRecord->id = 0; // معرف مؤقت
        
        return $this->generatePdf($tempRecord, 'inline', false);
    }

    private function generatePdf(AbsenceWarning $record, string $outputType = 'inline', bool $saveToStorage = false)
    {
        set_time_limit(300);

        try {
            $record->load(['user.grade.stage']);

            if (!$record->user) {
                Log::error("Missing user for AbsenceWarning ID: {$record->id}");
                return response()->json(['error' => 'بيانات الطالب غير مكتملة'], 500);
            }

            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'orientation' => 'P',
                'margin_left' => 15,
                'margin_right' => 15,
                'margin_top' => 15,
                'margin_bottom' => 15,
                'default_font' => 'dejavusans',
                'default_font_size' => 11,
                'autoScriptToLang' => true,
                'autoLangToFont' => true,
                'shrink_tables_to_fit' => 1,
            ]);

            $mpdf->SetDirectionality('rtl');

            $data = $this->prepareData($record);
            $html = $this->getTemplate($data);

            Log::info("Generating PDF for AbsenceWarning ID: {$record->id}, HTML Length: " . strlen($html));

            $mpdf->WriteHTML($html);

            $filename = $this->getFilename($record);

            if ($saveToStorage) {
                $pdfContent = $mpdf->Output('', 'S');
                Storage::disk('public')->put("pdfs/absence-warnings/{$filename}", $pdfContent);
                Log::info("PDF saved to storage: pdfs/absence-warnings/{$filename}");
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
            Log::error("PDF Generation Error for AbsenceWarning ID: " . ($record->id ?? 'unknown'));
            Log::error("Error Message: " . $e->getMessage());
            Log::error("Stack Trace: " . $e->getTraceAsString());

            return response()->json([
                'error' => 'خطأ في إنشاء PDF: ' . $e->getMessage(),
                'details' => $e->getTraceAsString()
            ], 500);
        }
    }

    private function prepareData(AbsenceWarning $record): array
    {
        // جلب بيانات الطالب من User مباشرة
        $user = $record->user;
        
        // تنسيق تاريخ الميلاد
        $birthDate = '........';
        if ($user && $user->birth_date) {
            try {
                if ($user->birth_date instanceof \Carbon\Carbon) {
                    $birthDate = $user->birth_date->format('d/m/Y');
                } else {
                    $birthDate = \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y');
                }
            } catch (\Exception $e) {
                $birthDate = $user->birth_date; // استخدم القيمة كما هي
            }
        }
        
        return [
            'student_name' => $user?->name ?? 'غير محدد',
            'stage_name' => $user?->grade?->stage?->stage_name ?? '',
            'grade_name' => $user?->grade?->grade_name ?? 'غير محدد',
            'school_name' => 'مدرسة الفردوس الرسمية المتميزة للغات',
            'academic_year' => now()->format('Y') . '/' . now()->addYear()->format('Y'),
            'birth_date' => $birthDate,
            'parent_name' => $user?->guardian_name ?? $user?->father_name ?? '........',
            'national_id' => $user?->national_id ?? '........',
            'religion' => $user?->religion ?? 'مسلم',
            'message' => 'قد تغيب عن المدرسة (15) يوماً ولم ترد منكم الأسباب المقبولة بعدم الحضور لذا نذكركم بأنه إذا لم يتقدم الطالب بسبب مقنع لفترة الغياب ستقوم المدرسة باتخاذ الإجراءات القانونية اللازمة وشكراً.',
            'student_affairs_officer' => 'نادية عزمي',
            'stage_deputy' => 'مروة حامد',
            'school_principal' => 'مروة حامد',
            'administration' => 'إدارة شرق مدينة نصر التعليمية',
            'issued_on_day' => now()->format('d/m/Y'),
        ];
    }

    private function getFilename(AbsenceWarning $record): string
    {
        $cleanStudentName = preg_replace('/[^\p{L}\p{N}\s\-_]/u', '', $record->user?->name ?? 'student');
        $cleanDate = now()->format('Y-m-d');
        $filename = "إنذار-غياب-{$cleanStudentName}-{$cleanDate}.pdf";
        return str_replace([' ', '/', '\\'], ['-', '', ''], $filename);
    }

    private function savePdfPath(AbsenceWarning $record)
    {
        try {
            $filename = $this->getFilename($record);
            $record->update([
                'pdf_path' => "pdfs/absence-warnings/{$filename}"
            ]);
        } catch (\Exception $e) {
            Log::error("Error saving PDF path for AbsenceWarning ID: {$record->id}, Message: " . $e->getMessage());
        }
    }

    private function getTemplate(array $data): string
    {
        return view('pdfs.absence-warning', $data)->render();
    }
}
