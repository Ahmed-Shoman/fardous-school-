<?php

namespace App\Exports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TeacherExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Teacher::with(['user', 'qualification', 'specialization'])->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'اسم المعلم',
            'البريد الإلكتروني',
            'رقم الهاتف',
            'المؤهل',
            'التخصص',
            'تاريخ التعيين',
            'سنوات الخبرة',
            'تاريخ الإنشاء',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->user->name ?? '',
            $record->user->email ?? '',
            $record->user->phone ?? '',
            $record->qualification->name ?? '',
            $record->specialization->name ?? '',
            $record->hire_date ? $record->hire_date->format('Y-m-d') : '',
            $record->years_of_experience ?? '',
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
