<?php

namespace App\Imports;

use App\Models\AnnualEvaluation;
use App\Models\AnnualEvaluationItem;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AnnualEvaluationImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $grade = Grade::firstOrCreate(['grade_name' => $row['الصف'] ?? 'غير محدد']);
        
        $classroomName = $row['الفصل'] ?? 'غير محدد';
        $classroom = Classroom::firstOrCreate(
            ['name' => $classroomName, 'grade_id' => $grade->id],
            ['full_name' => $grade->grade_name . ' - ' . $classroomName]
        );
        
        $subject = Subject::firstOrCreate(['name' => $row['المادة'] ?? 'غير محدد']);

        $evaluation = AnnualEvaluation::firstOrCreate([
            'grade_id' => $grade->id,
            'classroom_id' => $classroom->id,
            'subject_id' => $subject->id,
        ]);

        $student = User::where('name', $row['اسم_الطالب'] ?? '')->first();

        if ($student) {
            return new AnnualEvaluationItem([
                'annual_evaluation_id' => $evaluation->id,
                'user_id' => $student->id,
                'month_name' => $row['الشهر'] ?? null,
                'evaluation' => $row['التقييم'] ?? null,
            ]);
        }

        return null;
    }
}
