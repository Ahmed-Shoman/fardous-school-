<?php

namespace App\Exports;

use App\Models\SchoolFee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SchoolFeeExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return SchoolFee::with(['user', 'grade'])->latest()->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'اسم الطالب',
            'الصف',
            'المبلغ',
            'حالة الدفع',
            'تاريخ الدفع',
            'ملاحظات',
            'تاريخ الإنشاء',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->user->name ?? '',
            $record->grade->grade_name ?? '',
            $record->amount ?? 0,
            $record->payment_status ?? '',
            $record->payment_date ? date('Y-m-d', strtotime($record->payment_date)) : '',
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
