<?php

namespace App\Exports;

use App\Models\HealthUnitRecord;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HealthUnitRecordExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return HealthUnitRecord::with(['user', 'grade', 'classroom'])->get();
    }

    public function headings(): array
    {
        return [
            'الرقم',
            'الاسم',
            'الرقم القومي',
            'الصف',
            'الفصل',
            'رقم تليفون ولي الأمر',
            'الفرع',
            'المنطقة الطبية',
            'مكان التسجيل',
            'اسم عيادة الرابط',
            'تاريخ المسح بالمدرسة',
            'الهيموجلوبين',
            'الوزن',
            'الطول',
            'الكتلة',
            'سلبي',
            'إيجابي',
            'تاريخ الإحالة',
            'زيارة سابقة',
            'نتيجة الإحالة',
            'ملاحظات',
        ];
    }

    public function map($record): array
    {
        return [
            $record->id,
            $record->user?->name ?? '',
            $record->national_id ?? '',
            $record->grade?->grade_name ?? '',
            $record->classroom?->name ?? '',
            $record->parent_phone ?? '',
            $record->branch ?? '',
            $record->medical_area ?? '',
            $record->registration_place ?? '',
            $record->linked_clinic_name ?? '',
            $record->school_survey_date?->format('Y-m-d') ?? '',
            $record->hemoglobin ?? '',
            $record->weight ?? '',
            $record->height ?? '',
            $record->mass_result ?? '',
            $record->is_negative ? 'نعم' : 'لا',
            $record->is_positive ? 'نعم' : 'لا',
            $record->referral_date?->format('Y-m-d') ?? '',
            $record->previous_visit ?? '',
            $record->referral_result ?? '',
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
