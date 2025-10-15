<?php

namespace Database\Seeders;

use App\Models\ClassroomRoster;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClassroomRosterSeeder extends Seeder
{
    public function run(): void
    {
        $classrooms = Classroom::with('grade')->get();
        
        foreach ($classrooms as $classroom) {
    
            $students = User::where('classroom_id', $classroom->id)
                ->where('grade_id', $classroom->grade_id)
                ->get();
            
            $order = 1;
            foreach ($students as $student) {
                ClassroomRoster::create([
                    'grade_id' => $classroom->grade_id,
                    'classroom_id' => $classroom->id,
                    'user_id' => $student->id,
                    'list_number' => '1/1',
                    'class_supervisor' => fake()->randomElement([
                        'إسلام محمد فؤاد',
                        'محمود عشر محمود',
                        'سمر محمد مراد',
                        'جاسر ندى عطية',
                    ]),
                    'academic_year' => '2025/2026',
                    'student_order' => $order++,
                    'student_name' => $student->name,
                    'gender' => $student->gender,
                    'national_id' => $student->national_id,
                    'notes' => fake()->optional(0.2)->sentence(8),
                    'target_lists' => 10,
                ]);
            }
        }
    }
}
