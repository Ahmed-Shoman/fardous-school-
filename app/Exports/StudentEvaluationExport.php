<?php

namespace App\Exports;

use App\Models\StudentEvaluation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentEvaluationExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return StudentEvaluation::with(['user', 'grade', 'classroom'])->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'اسم الطالب',
            'الصف',
            'الفصل',
            'المادة',
            'الترم',
            'العام الدراسي',
            
            // أكتوبر
            'أكتوبر-أسبوع1',
            'أكتوبر-أسبوع2',
            'أكتوبر-أسبوع3',
            'أكتوبر-أسبوع4',
            'أكتوبر-أسبوع5',
            'أكتوبر-المجموع',
            
            // نوفمبر
            'نوفمبر-أسبوع1',
            'نوفمبر-أسبوع2',
            'نوفمبر-أسبوع3',
            'نوفمبر-أسبوع4',
            'نوفمبر-أسبوع5',
            'نوفمبر-المجموع',
            
            // ديسمبر
            'ديسمبر-أسبوع1',
            'ديسمبر-أسبوع2',
            'ديسمبر-أسبوع3',
            'ديسمبر-أسبوع4',
            'ديسمبر-أسبوع5',
            'ديسمبر-المجموع',
            
            'المجموع النهائي',
            'المتوسط',
            'ملاحظات',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->user?->name ?? '',
            $record->grade?->grade_name ?? '',
            $record->classroom?->name ?? '',
            $record->subject,
            $record->term,
            $record->academic_year,
            
            // أكتوبر
            $record->october_week1,
            $record->october_week2,
            $record->october_week3,
            $record->october_week4,
            $record->october_week5,
            $record->october_total,
            
            // نوفمبر
            $record->november_week1,
            $record->november_week2,
            $record->november_week3,
            $record->november_week4,
            $record->november_week5,
            $record->november_total,
            
            // ديسمبر
            $record->december_week1,
            $record->december_week2,
            $record->december_week3,
            $record->december_week4,
            $record->december_week5,
            $record->december_total,
            
            $record->final_total,
            $record->average,
            $record->notes ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
