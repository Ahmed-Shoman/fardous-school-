<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SuccessCriterion;
use App\Models\Stage;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\Subject;

class SuccessCriterionSeeder extends Seeder
{
    public function run(): void
    {
        
        $stages = Stage::all();
        $subjects = Subject::all();

      
        foreach ($stages as $stage) {
            foreach ($subjects as $subject) {
                // تحديد درجة النجاح بناءً على المرحلة
                $passingMark = 50; // الافتراضي
                
                // يمكن تخصيص درجة النجاح حسب المرحلة أو المادة
                if (str_contains($stage->stage_name, 'الابتدائية')) {
                    $passingMark = 50;
                } elseif (str_contains($stage->stage_name, 'الإعدادية')) {
                    $passingMark = 50;
                } elseif (str_contains($stage->stage_name, 'الثانوية')) {
                    $passingMark = 50;
                }

                SuccessCriterion::updateOrCreate(
                    [
                        'stage_id' => $stage->id,
                        'subject_id' => $subject->id,
                    ],
                    [
                        'passing_mark' => $passingMark,
                    ]
                );
            }
        }

        $this->command->info('✅ تم إنشاء إعدادات النجاح بنجاح!');
    }
}
