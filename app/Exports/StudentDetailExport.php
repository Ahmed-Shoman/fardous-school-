<?php

namespace App\Exports;

use App\Models\StudentDetail;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentDetailExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return StudentDetail::with(['user', 'stage', 'grade', 'classroom'])->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'اسم الطالب',
            'الرقم القومي',
            'رقم شهادة الميلاد',
            'تاريخ الميلاد',
            'الجنس',
            'كود الطالب',
            'المرحلة',
            'الصف',
            'الفصل',
            'ملاحظات',
            'تاريخ الإنشاء',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->user->name ?? '',
            $record->national_id ?? '',
            $record->birth_certificate_id ?? '',
            $record->birth_date ? $record->birth_date->format('Y-m-d') : '',
            $record->gender === 'male' ? 'ذكر' : 'أنثى',
            $record->student_code ?? '',
            $record->stage->stage_name ?? '',
            $record->grade->grade_name ?? '',
            $record->classroom->name ?? '',
            $record->notes ?? '',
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
