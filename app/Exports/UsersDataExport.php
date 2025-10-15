<?php

namespace App\Exports;

use App\Models\User;
use App\Models\WeeklyEvaluation;
use App\Models\Evaluation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsersDataExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $userIds;

    public function __construct(array $userIds)
    {
        $this->userIds = $userIds;
    }

    public function collection()
    {
        $data = collect();
        
        foreach ($this->userIds as $userId) {
            $user = User::with(['stage', 'grade', 'classroom'])->find($userId);
            
            if (!$user) continue;

            // Add user header
            $data->push([
                'نوع البيانات' => '========== معلومات الطالب ==========',
                'البيان 1' => '',
                'البيان 2' => '',
                'البيان 3' => '',
                'البيان 4' => '',
                'البيان 5' => '',
                'البيان 6' => '',
                'البيان 7' => '',
                'البيان 8' => '',
                'البيان 9' => '',
                'البيان 10' => '',
            ]);

            // Add user info
            $data->push([
                'نوع البيانات' => 'بيانات أساسية',
                'البيان 1' => 'الاسم: ' . $user->name,
                'البيان 2' => 'الكود: ' . $user->code,
                'البيان 3' => 'الرقم القومي: ' . $user->national_id,
                'البيان 4' => 'المرحلة: ' . ($user->stage?->name ?? '-'),
                'البيان 5' => 'الصف: ' . ($user->grade?->grade_name ?? '-'),
                'البيان 6' => 'الفصل: ' . ($user->classroom?->name ?? '-'),
                'البيان 7' => 'البريد: ' . ($user->email ?? '-'),
                'البيان 8' => 'الهاتف: ' . ($user->phone ?? '-'),
                'البيان 9' => '',
                'البيان 10' => '',
            ]);

            // Add weekly evaluations header
            $weeklyEvals = WeeklyEvaluation::where('user_id', $userId)
                ->with('subject')
                ->orderBy('subject_id')
                ->orderBy('month')
                ->orderBy('week_number')
                ->get();

            if ($weeklyEvals->count() > 0) {
                $data->push([
                    'نوع البيانات' => '========== التقييمات الأسبوعية ==========',
                    'البيان 1' => '',
                    'البيان 2' => '',
                    'البيان 3' => '',
                    'البيان 4' => '',
                    'البيان 5' => '',
                    'البيان 6' => '',
                    'البيان 7' => '',
                    'البيان 8' => '',
                    'البيان 9' => '',
                    'البيان 10' => '',
                ]);

                $data->push([
                    'نوع البيانات' => 'المادة',
                    'البيان 1' => 'الشهر',
                    'البيان 2' => 'الأسبوع',
                    'البيان 3' => 'الواجب (5)',
                    'البيان 4' => 'النشاط (5)',
                    'البيان 5' => 'التفاعل (5)',
                    'البيان 6' => 'المهام (8)',
                    'البيان 7' => 'الاختبار (7)',
                    'البيان 8' => 'المجموع (30)',
                    'البيان 9' => 'التاريخ',
                    'البيان 10' => 'ملاحظات',
                ]);

                foreach ($weeklyEvals as $weekly) {
                    $data->push([
                        'نوع البيانات' => $weekly->subject->name,
                        'البيان 1' => $weekly->month == 1 ? 'الأول' : 'الثاني',
                        'البيان 2' => $weekly->week_number,
                        'البيان 3' => $weekly->homework_score ?? 0,
                        'البيان 4' => $weekly->activity_score ?? 0,
                        'البيان 5' => $weekly->class_participation ?? 0,
                        'البيان 6' => $weekly->performance_task ?? 0,
                        'البيان 7' => $weekly->weekly_test ?? 0,
                        'البيان 8' => $weekly->weekly_total ?? 0,
                        'البيان 9' => $weekly->week_start?->format('Y-m-d') ?? '-',
                        'البيان 10' => $weekly->remarks ?? '-',
                    ]);
                }
            }

            // Add final evaluations
            $finalEvals = Evaluation::where('user_id', $userId)
                ->whereNull('week_number')
                ->with('subject')
                ->get();

            if ($finalEvals->count() > 0) {
                $data->push([
                    'نوع البيانات' => '========== التقييمات النهائية ==========',
                    'البيان 1' => '',
                    'البيان 2' => '',
                    'البيان 3' => '',
                    'البيان 4' => '',
                    'البيان 5' => '',
                    'البيان 6' => '',
                    'البيان 7' => '',
                    'البيان 8' => '',
                    'البيان 9' => '',
                    'البيان 10' => '',
                ]);

                $data->push([
                    'نوع البيانات' => 'المادة',
                    'البيان 1' => 'متوسط الأسابيع (30)',
                    'البيان 2' => 'شهر 1 (10)',
                    'البيان 3' => 'شهر 2 (10)',
                    'البيان 4' => 'متوسط الشهرين (10)',
                    'البيان 5' => 'الاختبار النهائي (60)',
                    'البيان 6' => 'المجموع (100)',
                    'البيان 7' => 'الحالة',
                    'البيان 8' => 'النتيجة',
                    'البيان 9' => '',
                    'البيان 10' => 'ملاحظات',
                ]);

                foreach ($finalEvals as $eval) {
                    $data->push([
                        'نوع البيانات' => $eval->subject->name,
                        'البيان 1' => $eval->avg_weekly_score ?? 0,
                        'البيان 2' => $eval->midterm_exam ?? 0,
                        'البيان 3' => $eval->second_midterm_exam ?? 0,
                        'البيان 4' => $eval->avg_midterm_exam ?? 0,
                        'البيان 5' => $eval->final_exam ?? 0,
                        'البيان 6' => $eval->total_evaluation ?? 0,
                        'البيان 7' => $eval->status ?? '-',
                        'البيان 8' => $eval->result ?? '-',
                        'البيان 9' => '',
                        'البيان 10' => $eval->remarks ?? '-',
                    ]);
                }
            }

            // Add empty row between students
            $data->push([
                'نوع البيانات' => '',
                'البيان 1' => '',
                'البيان 2' => '',
                'البيان 3' => '',
                'البيان 4' => '',
                'البيان 5' => '',
                'البيان 6' => '',
                'البيان 7' => '',
                'البيان 8' => '',
                'البيان 9' => '',
                'البيان 10' => '',
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'نوع البيانات',
            'البيان 1',
            'البيان 2',
            'البيان 3',
            'البيان 4',
            'البيان 5',
            'البيان 6',
            'البيان 7',
            'البيان 8',
            'البيان 9',
            'البيان 10',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }

    public function title(): string
    {
        return 'بيانات الطلاب';
    }
}
