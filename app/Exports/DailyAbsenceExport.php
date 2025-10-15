<?php

namespace App\Exports;

use App\Models\DailyAbsence;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DailyAbsenceExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return DailyAbsence::with(['grade.stage', 'classroom', 'teacher', 'subject', 'studentAbsences'])->orderBy('date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'رقم الحصة',
            'المرحلة',
            'الصف',
            'الفصل',
            'المدرس',
            'المادة',
            'التاريخ',
            'وقت البداية',
            'وقت النهاية',
            'عدد الطلاب',
            'ملاحظات',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->grade->stage->stage_name ?? '',
            $record->grade->grade_name ?? '',
            $record->classroom->name ?? '',
            $record->teacher->name ?? '',
            $record->subject->name ?? '',
            $record->date ? date('Y-m-d', strtotime($record->date)) : '',
            $record->start_time ? date('H:i', strtotime($record->start_time)) : '',
            $record->end_time ? date('H:i', strtotime($record->end_time)) : '',
            $record->studentAbsences->count(),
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
