<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DynamicUsersExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $selectedUserIds;
    protected $selectedColumns;
    
    protected $columnLabels = [
        'id' => 'الرقم التعريفي',
        'code' => 'كود الطالب',
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'phone' => 'رقم الهاتف',
        'national_id' => 'الرقم القومي',
        'stage' => 'المرحلة',
        'grade' => 'الصف الدراسي',
        'classroom' => 'الفصل',
        'birth_date' => 'تاريخ الميلاد',
        'religion' => 'الديانة',
        'gender' => 'النوع',
        'governorate' => 'المحافظة',
        'district' => 'المنطقة',
        'address' => 'العنوان',
        'father_name' => 'اسم الأب',
        'father_phone' => 'هاتف الأب',
        'father_national_id' => 'رقم قومي الأب',
        'mother_name' => 'اسم الأم',
        'mother_phone' => 'هاتف الأم',
        'mother_national_id' => 'رقم قومي الأم',
        'guardian_name' => 'اسم ولي الأمر',
        'guardian_phone' => 'هاتف ولي الأمر',
        'guardian_relation' => 'صلة القرابة',
        'school_fees' => 'الرسوم الدراسية',
        'payment_date' => 'تاريخ السداد',
        'status' => 'الحالة',
    ];

    public function __construct(array $selectedUserIds, array $selectedColumns)
    {
        $this->selectedUserIds = $selectedUserIds;
        $this->selectedColumns = $selectedColumns;
    }

    public function collection()
    {
        $users = User::with(['stage', 'grade', 'classroom'])
            ->whereIn('id', $this->selectedUserIds)
            ->get();

        return $users->map(function ($user) {
            $row = [];
            
            foreach ($this->selectedColumns as $column) {
                $row[] = $this->getColumnValue($user, $column);
            }
            
            return $row;
        });
    }

    protected function getColumnValue($user, $column)
    {
        switch ($column) {
            case 'id':
                return $user->id;
            case 'code':
                return $user->code;
            case 'name':
                return $user->name;
            case 'email':
                return $user->email;
            case 'phone':
                return $user->phone;
            case 'national_id':
                return $user->national_id;
            case 'stage':
                return $user->stage?->stage_name;
            case 'grade':
                return $user->grade?->grade_name;
            case 'classroom':
                return $user->classroom?->name;
            case 'birth_date':
                return $user->birth_date?->format('Y-m-d');
            case 'religion':
                return $user->religion;
            case 'gender':
                return $user->gender;
            case 'governorate':
                return $user->governorate;
            case 'district':
                return $user->district;
            case 'address':
                return $user->address;
            case 'father_name':
                return $user->father_name;
            case 'father_phone':
                return $user->father_phone;
            case 'father_national_id':
                return $user->father_national_id;
            case 'mother_name':
                return $user->mother_name;
            case 'mother_phone':
                return $user->mother_phone;
            case 'mother_national_id':
                return $user->mother_national_id;
            case 'guardian_name':
                return $user->guardian_name;
            case 'guardian_phone':
                return $user->guardian_phone;
            case 'guardian_relation':
                return $user->guardian_relation;
            case 'school_fees':
                return $user->school_fees;
            case 'payment_date':
                return $user->payment_date?->format('Y-m-d');
            case 'status':
                return $user->status;
            default:
                return '';
        }
    }

    public function headings(): array
    {
        $headings = [];
        
        foreach ($this->selectedColumns as $column) {
            $headings[] = $this->columnLabels[$column] ?? $column;
        }
        
        return $headings;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        $widths = [];
        
        foreach ($this->selectedColumns as $index => $column) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $widths[$columnLetter] = 20;
        }
        
        return $widths;
    }
}
