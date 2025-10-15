<?php

namespace App\Exports;

use App\Models\ExamApplication;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExamApplicationExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return ExamApplication::with(['user', 'grade'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'اسم الطالب',
            'الصف',
            'نوع الامتحان',
            'التاريخ',
            'الحالة',
            'تاريخ الإنشاء',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->user->name ?? '',
            $record->grade->grade_name ?? '',
            $record->exam_type ?? '',
            $record->exam_date ? date('Y-m-d', strtotime($record->exam_date)) : '',
            $record->status ?? '',
            $record->created_at->format('Y-m-d'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
