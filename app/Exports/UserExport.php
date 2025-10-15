<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class UserExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return User::with(['stage', 'grade', 'classroom'])->get();
    }

    public function headings(): array
    {
        return [
            'الكود',
            'الاسم',
            'الرقم القومي',
            'النوع',
            'تاريخ الميلاد',
            'الديانة',
            'المحافظة',
            'المرحلة',
            'الصف',
            'الفصل',
            'حالة القيد',
            'اسم الأب',
            'هاتف الأب',
            'عمل الأب',
            'مؤهل الأب',
            'الرقم القومي للأب',
            'اسم الأم',
            'هاتف الأم',
            'وظيفة الأم',
            'مؤهل الأم',
            'الرقم القومي للأم',
            'ولي الأمر',
            'صفة ولي الأمر',
            'الرقم القومي لولي الأمر',
            'وظيفة ولي الأمر',
            'عنوان ولي الأمر',
            'مبلغ المصروفات',
            'تاريخ السداد',
            'رقم قسيمة السداد',
            'البريد الإلكتروني',
            'الحالة',
            'تاريخ التسجيل',
        ];
    }

    public function map($user): array
    {
        $statusMap = [
            'new' => 'مستجد',
            'enrolled' => 'مقيد',
            'transferred' => 'منقول',
            'repeating' => 'دور تانى',
            'suspended' => 'موقوف قيده',
            'expelled' => 'مفصول',
        ];

        return [
            $user->code ?? '',
            $user->name ?? '',
            $user->national_id ?? '',
            $user->gender ?? '',
            $user->birth_date ? $user->birth_date->format('Y-m-d') : '',
            $user->religion ?? '',
            $user->governorate ?? '',
            $user->stage->stage_name ?? '',
            $user->grade->grade_name ?? '',
            $user->classroom->name ?? '',
            $statusMap[$user->status] ?? $user->status ?? '',
            $user->father_name ?? '',
            $user->father_phone ?? '',
            $user->father_job ?? '',
            $user->father_qualification ?? '',
            $user->father_national_id ?? '',
            $user->mother_name ?? '',
            $user->mother_phone ?? '',
            $user->mother_job ?? '',
            $user->mother_qualification ?? '',
            $user->mother_national_id ?? '',
            $user->guardian_name ?? '',
            $user->guardian_relation ?? '',
            $user->guardian_national_id ?? '',
            $user->guardian_job ?? '',
            $user->guardian_address ?? '',
            $user->payment_amount ?? '',
            $user->payment_date ? $user->payment_date->format('Y-m-d') : '',
            $user->payment_receipt_number ?? '',
            $user->email ?? '',
            $user->is_active ? 'نشط' : 'غير نشط',
            $user->created_at ? $user->created_at->format('Y-m-d H:i') : '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E2E8F0']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }
}
