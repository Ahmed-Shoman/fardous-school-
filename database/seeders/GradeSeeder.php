<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;
use App\Models\Stage;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     
        Grade::query()->delete();

        $stages = Stage::all();

        foreach ($stages as $stage) {

            if ($stage->stage_name == 'المرحلة الابتدائية') {
                $grades = [
                    'الصف الأول الابتدائي',
                    'الصف الثاني الابتدائي',
                    'الصف الثالث الابتدائي',
                    'الصف الرابع الابتدائي',
                    'الصف الخامس الابتدائي',
                    'الصف السادس الابتدائي'
                ];
            } elseif ($stage->stage_name == 'المرحلة الإعدادية') {
                $grades = [
                    'الصف الأول الإعدادي',
                    'الصف الثاني الإعدادي',
                    'الصف الثالث الإعدادي'
                ];
            } elseif ($stage->stage_name == 'المرحلة الثانوية') {
                $grades = [
                    'الصف الأول الثانوي',
                    'الصف الثاني الثانوي',
                    'الصف الثالث الثانوي'
                ];
            } else {
                $grades = [];
            }


            foreach ($grades as $grade_name) {
                Grade::create([
                    'stage_id' => $stage->id,
                    'grade_name' => $grade_name,
                ]);
            }
        }
    }
}
