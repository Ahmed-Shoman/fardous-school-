<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Classroom;

class ClassroomSeeder extends Seeder
{
    public function run(): void
    {
        // حذف الفصول القديمة
        \App\Models\Classroom::query()->delete();
        
        // جلب جميع الصفوف
        $grades = \App\Models\Grade::all();
        
        // أسماء الفصول
        $classroomNames = ['أ', 'ب', 'ج', 'د'];
        
        $count = 0;
        foreach ($grades as $grade) {
            foreach ($classroomNames as $name) {
                \App\Models\Classroom::create([
                    'grade_id' => $grade->id,
                    'name' => $name,
                    'full_name' => $grade->grade_name . ' - فصل ' . $name,
                    'capacity' => 30,
                ]);
                $count++;
            }
        }

        $this->command->info("تم إنشاء {$count} فصل بنجاح.");
    }
}
