<?php

namespace Database\Seeders;

use App\Models\DailyAbsence;
use App\Models\StudentAbsence;
use App\Models\User;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DailyAbsenceSeeder extends Seeder
{
    public function run(): void
    {
        // حذف البيانات القديمة
        StudentAbsence::query()->delete();
        DailyAbsence::query()->delete();
        
        $classrooms = Classroom::with('grade')->get();
        $teachers = Teacher::all();
        $subjects = Subject::all();
        $startDate = Carbon::create(2025, 9, 1);
        $endDate = Carbon::create(2025, 12, 31);

        if ($classrooms->isEmpty() || $teachers->isEmpty() || $subjects->isEmpty()) {
            $this->command->warn('No classrooms, teachers or subjects found. Skipping DailyAbsence seeding.');
            return;
        }

        
        foreach ($classrooms->take(5) as $classroom) {
            for ($i = 0; $i < 10; $i++) {
                $date = fake()->dateTimeBetween($startDate, $endDate);
 
                while (Carbon::parse($date)->isFriday() || Carbon::parse($date)->isSaturday()) {
                    $date = fake()->dateTimeBetween($startDate, $endDate);
                }

                $dailyAbsence = DailyAbsence::create([
                    'grade_id' => $classroom->grade_id,
                    'classroom_id' => $classroom->id,
                    'teacher_id' => $teachers->random()->id,
                    'subject_id' => $subjects->random()->id,
                    'date' => Carbon::parse($date),
                    'start_time' => fake()->time('H:i:s'),
                    'end_time' => fake()->time('H:i:s'),
                    'notes' => fake()->optional(0.3)->sentence(8),
                ]);

                // إضافة غياب/حضور للطلاب في هذا الفصل
                $students = User::where('classroom_id', $classroom->id)->get();
                
                foreach ($students as $student) {
                    StudentAbsence::create([
                        'daily_absence_id' => $dailyAbsence->id,
                        'user_id' => $student->id,
                        'status' => fake()->randomElement(['present', 'absent', 'late', 'excused', 'sick']),
                        'notes' => fake()->optional(0.2)->sentence(5),
                    ]);
                }
            }
        }
    }
}
