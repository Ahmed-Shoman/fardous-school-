<?php

namespace App\Exports;

use App\Models\DailyReport;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DailyReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return DailyReport::orderBy('report_date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'التاريخ',
            'مشرفي الطابور',
            'مشرف الدور',
            'المشرف العام الأول',
            'المشرف العام الثاني',
            
            'الأول-مقيد',
            'الأول-حاضر',
            'الأول-منقطع',
            'الأول-غائب',
 
            'الثاني-مقيد',
            'الثاني-حاضر',
            'الثاني-منقطع',
            'الثاني-غائب',
            
            // الصف الثالث
            'الثالث-مقيد',
            'الثالث-حاضر',
            'الثالث-منقطع',
            'الثالث-غائب',
            
            // الصف الرابع
            'الرابع-مقيد',
            'الرابع-حاضر',
            'الرابع-منقطع',
            'الرابع-غائب',
            
            // الصف الخامس
            'الخامس-مقيد',
            'الخامس-حاضر',
            'الخامس-منقطع',
            'الخامس-غائب',
            
            // الصف السادس
            'السادس-مقيد',
            'السادس-حاضر',
            'السادس-منقطع',
            'السادس-غائب',
            
            'إجمالي المقيدين',
            'إجمالي الحاضرين',
            'إجمالي المنقطعين',
            'إجمالي الغياب',
            'نسبة الحضور %',
            
            'غياب العاملين',
            'تحركات العاملين',
            'أمور أخرى',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->report_date->format('Y-m-d'),
            $record->assembly_supervisors ?? '',
            $record->floor_supervisor ?? '',
            $record->general_supervisor_1 ?? '',
            $record->general_supervisor_2 ?? '',
            
            // الصف الأول
            $record->grade1_enrolled,
            $record->grade1_present,
            $record->grade1_dropped,
            $record->grade1_absent,
            
            // الصف الثاني
            $record->grade2_enrolled,
            $record->grade2_present,
            $record->grade2_dropped,
            $record->grade2_absent,
            
            // الصف الثالث
            $record->grade3_enrolled,
            $record->grade3_present,
            $record->grade3_dropped,
            $record->grade3_absent,
            
            // الصف الرابع
            $record->grade4_enrolled,
            $record->grade4_present,
            $record->grade4_dropped,
            $record->grade4_absent,
            
            // الصف الخامس
            $record->grade5_enrolled,
            $record->grade5_present,
            $record->grade5_dropped,
            $record->grade5_absent,
            
            // الصف السادس
            $record->grade6_enrolled,
            $record->grade6_present,
            $record->grade6_dropped,
            $record->grade6_absent,
            
            $record->total_enrolled,
            $record->total_present,
            $record->total_dropped,
            $record->total_absent,
            $record->attendance_rate,
            
            $record->staff_absences ?? '',
            $record->staff_movements ?? '',
            $record->other_matters ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
