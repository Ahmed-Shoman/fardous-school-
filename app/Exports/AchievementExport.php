<?php

namespace App\Exports;

use App\Models\Achievement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AchievementExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Achievement::latest()->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'العنوان',
            'الوصف',
            'الصورة',
            'تاريخ الإنشاء',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->title ?? '',
            $record->description ?? '',
            $record->image ?? '',
            $record->created_at->format('Y-m-d H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
