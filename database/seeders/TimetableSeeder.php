<?php

namespace Database\Seeders;

use App\Models\Timetable;
use App\Models\TimetableDay;
use App\Models\TimetablePeriod;
use App\Models\Classroom;
use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class TimetableSeeder extends Seeder
{
    public function run(): void
    {
     
        TimetablePeriod::query()->delete();
        TimetableDay::query()->delete();
        Timetable::query()->delete();
        
        $classrooms = Classroom::with('grade')->get();
        $teachers = Teacher::all();
        $subjects = Subject::all();
    
        $days = ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس'];
        
    
        $periods = [
            ['start_time' => '08:00', 'end_time' => '08:45'],
            ['start_time' => '08:45', 'end_time' => '09:30'],
            ['start_time' => '09:30', 'end_time' => '10:15'],
            ['start_time' => '10:30', 'end_time' => '11:15'], 
            ['start_time' => '11:15', 'end_time' => '12:00'],
            ['start_time' => '12:00', 'end_time' => '12:45'],
        ];

        foreach ($classrooms->take(10) as $classroom) { 
        
            $timetable = Timetable::create([
                'stage_id' => $classroom->grade->stage_id,
                'grade_id' => $classroom->grade_id,
                'classroom_id' => $classroom->id,
            ]);

            foreach ($days as $dayName) {
                $day = TimetableDay::create([
                    'timetable_id' => $timetable->id,
                    'day' => $dayName,
                ]);
                foreach ($periods as $periodData) {
                    TimetablePeriod::create([
                        'day_id' => $day->id,
                        'subject_id' => $subjects->random()->id,
                        'teacher_id' => $teachers->random()->id,
                        'start_time' => $periodData['start_time'],
                        'end_time' => $periodData['end_time'],
                    ]);
                }
            }
        }
    }
}
