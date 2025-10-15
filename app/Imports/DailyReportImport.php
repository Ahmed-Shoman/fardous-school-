<?php

namespace App\Imports;

use App\Models\DailyReport;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class DailyReportImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new DailyReport([
            'report_date' => !empty($row['التاريخ']) ? $row['التاريخ'] : now(),
            'assembly_supervisors' => $row['مشرفي_الطابور'] ?? null,
            'floor_supervisor' => $row['مشرف_الدور'] ?? null,
            'general_supervisor_1' => $row['المشرف_العام_الأول'] ?? null,
            'general_supervisor_2' => $row['المشرف_العام_الثاني'] ?? null,
            
            // الصف الأول
            'grade1_enrolled' => (int)($row['الأول_مقيد'] ?? 0),
            'grade1_present' => (int)($row['الأول_حاضر'] ?? 0),
            'grade1_dropped' => (int)($row['الأول_منقطع'] ?? 0),
            'grade1_absent' => (int)($row['الأول_غائب'] ?? 0),
            
            // الصف الثاني
            'grade2_enrolled' => (int)($row['الثاني_مقيد'] ?? 0),
            'grade2_present' => (int)($row['الثاني_حاضر'] ?? 0),
            'grade2_dropped' => (int)($row['الثاني_منقطع'] ?? 0),
            'grade2_absent' => (int)($row['الثاني_غائب'] ?? 0),
            
            // الصف الثالث
            'grade3_enrolled' => (int)($row['الثالث_مقيد'] ?? 0),
            'grade3_present' => (int)($row['الثالث_حاضر'] ?? 0),
            'grade3_dropped' => (int)($row['الثالث_منقطع'] ?? 0),
            'grade3_absent' => (int)($row['الثالث_غائب'] ?? 0),
            
            // الصف الرابع
            'grade4_enrolled' => (int)($row['الرابع_مقيد'] ?? 0),
            'grade4_present' => (int)($row['الرابع_حاضر'] ?? 0),
            'grade4_dropped' => (int)($row['الرابع_منقطع'] ?? 0),
            'grade4_absent' => (int)($row['الرابع_غائب'] ?? 0),
            
            // الصف الخامس
            'grade5_enrolled' => (int)($row['الخامس_مقيد'] ?? 0),
            'grade5_present' => (int)($row['الخامس_حاضر'] ?? 0),
            'grade5_dropped' => (int)($row['الخامس_منقطع'] ?? 0),
            'grade5_absent' => (int)($row['الخامس_غائب'] ?? 0),
            
            // الصف السادس
            'grade6_enrolled' => (int)($row['السادس_مقيد'] ?? 0),
            'grade6_present' => (int)($row['السادس_حاضر'] ?? 0),
            'grade6_dropped' => (int)($row['السادس_منقطع'] ?? 0),
            'grade6_absent' => (int)($row['السادس_غائب'] ?? 0),
            
            'staff_absences' => $row['غياب_العاملين'] ?? null,
            'staff_movements' => $row['تحركات_العاملين'] ?? null,
            'other_matters' => $row['أمور_أخرى'] ?? null,
        ]);
    }
}
