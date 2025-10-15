<?php

namespace App\Exports;

use App\Models\Classroom;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClassroomExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Classroom::with(['grade', 'stage'])->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'اسم الفصل',
            'المرحلة',
            'الصف',
            'السعة',
            'تاريخ الإنشاء',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->name ?? '',
            $record->stage->stage_name ?? '',
            $record->grade->grade_name ?? '',
            $record->capacity ?? '',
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
