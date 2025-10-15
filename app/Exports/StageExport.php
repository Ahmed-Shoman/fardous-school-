<?php

namespace App\Exports;

use App\Models\Stage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StageExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Stage::withCount('studentDetails')->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'اسم المرحلة',
            'عدد الطلاب',
            'تاريخ الإنشاء',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->stage_name ?? '',
            $record->student_details_count ?? 0,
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
