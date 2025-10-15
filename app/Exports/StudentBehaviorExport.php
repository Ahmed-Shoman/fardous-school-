<?php

namespace App\Exports;

use App\Models\StudentBehavior;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentBehaviorExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return StudentBehavior::with(['user', 'grade', 'classroom'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'اسم الطالب',
            'الصف',
            'الفصل',
            'نوع السلوك',
            'الوصف',
            'التاريخ',
            'الإجراء المتخذ',
            'تاريخ الإنشاء',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->user->name ?? '',
            $record->grade->grade_name ?? '',
            $record->classroom->name ?? '',
            $record->behavior_type ?? '',
            $record->description ?? '',
            $record->date ? date('Y-m-d', strtotime($record->date)) : '',
            $record->action_taken ?? '',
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
