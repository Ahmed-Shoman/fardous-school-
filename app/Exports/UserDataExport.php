<?php

namespace App\Exports;

use App\Models\User;
use App\Models\WeeklyEvaluation;
use App\Models\Evaluation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UserDataExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $userId;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    public function collection()
    {
        $user = User::with(['stage', 'grade', 'classroom'])->findOrFail($this->userId);
        
        // Get all subjects with evaluations
        $evaluations = Evaluation::where('user_id', $this->userId)
            ->with('subject')
            ->get();

        // Get weekly evaluations
        $weeklyEvaluations = WeeklyEvaluation::where('user_id', $this->userId)
            ->with('subject')
            ->get();

        $data = collect();
        
        // Add user info
        $data->push([
            'type' => 'معلومات الطالب',
            'name' => $user->name,
            'code' => $user->code,
            'national_id' => $user->national_id,
            'stage' => $user->stage?->name,
            'grade' => $user->grade?->grade_name,
            'classroom' => $user->classroom?->name,
        ]);

        // Add weekly evaluations
        foreach ($weeklyEvaluations as $weekly) {
            $data->push([
                'type' => 'تقييم أسبوعي',
                'subject' => $weekly->subject->name,
                'month' => $weekly->month == 1 ? 'الشهر الأول' : 'الشهر الثاني',
                'week' => "الأسبوع {$weekly->week_number}",
                'homework' => $weekly->homework_score,
                'activity' => $weekly->activity_score,
                'participation' => $weekly->class_participation,
                'performance' => $weekly->performance_task,
                'test' => $weekly->weekly_test,
                'total' => $weekly->weekly_total,
                'remarks' => $weekly->remarks,
            ]);
        }

        // Add final evaluations
        foreach ($evaluations as $eval) {
            if ($eval->week_number === null) {
                $data->push([
                    'type' => 'تقييم نهائي',
                    'subject' => $eval->subject->name,
                    'avg_weekly' => $eval->avg_weekly_score,
                    'midterm1' => $eval->midterm_exam,
                    'midterm2' => $eval->second_midterm_exam,
                    'midterm_avg' => $eval->avg_midterm_exam,
                    'final_exam' => $eval->final_exam,
                    'total' => $eval->total_evaluation,
                    'status' => $eval->status,
                    'result' => $eval->result,
                ]);
            }
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'النوع',
            'البيانات 1',
            'البيانات 2',
            'البيانات 3',
            'البيانات 4',
            'البيانات 5',
            'البيانات 6',
            'البيانات 7',
            'البيانات 8',
            'البيانات 9',
            'البيانات 10',
            'ملاحظات',
        ];
    }

    public function map($row): array
    {
        if ($row['type'] == 'معلومات الطالب') {
            return [
                $row['type'],
                $row['name'] ?? '',
                $row['code'] ?? '',
                $row['national_id'] ?? '',
                $row['stage'] ?? '',
                $row['grade'] ?? '',
                $row['classroom'] ?? '',
                '', '', '', '', ''
            ];
        } elseif ($row['type'] == 'تقييم أسبوعي') {
            return [
                $row['type'],
                $row['subject'] ?? '',
                $row['month'] ?? '',
                $row['week'] ?? '',
                $row['homework'] ?? '',
                $row['activity'] ?? '',
                $row['participation'] ?? '',
                $row['performance'] ?? '',
                $row['test'] ?? '',
                $row['total'] ?? '',
                '',
                $row['remarks'] ?? '',
            ];
        } else {
            return [
                $row['type'],
                $row['subject'] ?? '',
                $row['avg_weekly'] ?? '',
                $row['midterm1'] ?? '',
                $row['midterm2'] ?? '',
                $row['midterm_avg'] ?? '',
                $row['final_exam'] ?? '',
                $row['total'] ?? '',
                $row['status'] ?? '',
                $row['result'] ?? '',
                '', ''
            ];
        }
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
