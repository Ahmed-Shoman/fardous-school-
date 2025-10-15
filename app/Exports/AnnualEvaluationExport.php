<?php

namespace App\Exports;

use App\Models\AnnualEvaluation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AnnualEvaluationExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return AnnualEvaluation::with(['grade', 'classroom', 'subject', 'items.user'])->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'الصف',
            'الفصل',
            'المادة',
            'اسم الطالب',
            'الشهر',
            'التقييم',
            'تاريخ الإنشاء',
        ];
    }

    public function map($record): array
    {
        $rows = [];
        
        foreach ($record->items as $item) {
            $rows[] = [
                $record->id,
                $record->grade->grade_name ?? '',
                $record->classroom->name ?? '',
                $record->subject->name ?? '',
                $item->user->name ?? '',
                $item->month_name ?? '',
                $item->evaluation ?? '',
                $record->created_at->format('Y-m-d'),
            ];
        }
        
        return $rows ?: [[
            $record->id,
            $record->grade->grade_name ?? '',
            $record->classroom->name ?? '',
            $record->subject->name ?? '',
            '',
            '',
            '',
            $record->created_at->format('Y-m-d'),
        ]];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
