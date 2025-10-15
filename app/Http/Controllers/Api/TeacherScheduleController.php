<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\TimetablePeriod;
use Illuminate\Http\Request;

class TeacherScheduleController extends Controller
{
    /**
     * Get authenticated teacher's subjects
     */
    public function getMySubjects(Request $request)
    {
        $teacher = $request->user();

        if (!$teacher) {
            return response()->json([
                'success' => false,
                'message' => 'المعلم غير موجود'
            ], 404);
        }

        $teacher->load(['teacherSubjects.subject', 'teacherSubjects.stage', 'teacherSubjects.grade']);

        $subjects = $teacher->teacherSubjects->map(function ($teacherSubject) {
            return [
                'id' => $teacherSubject->id,
                'subject_id' => $teacherSubject->subject_id,
                'subject_name' => $teacherSubject->subject->name ?? 'غير محدد',
                'stage_id' => $teacherSubject->stage_id,
                'stage_name' => $teacherSubject->stage->stage_name ?? 'غير محدد',
                'grade_id' => $teacherSubject->grade_id,
                'grade_name' => $teacherSubject->grade->grade_name ?? 'غير محدد',
            ];
        });

        return response()->json([
            'success' => true,
            'teacher' => [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'phone' => $teacher->phone,
            ],
            'subjects' => $subjects
        ]);
    }

    /**
     * Get authenticated teacher's weekly schedule
     */
    public function getMySchedule(Request $request)
    {
        $teacher = $request->user();

        if (!$teacher) {
            return response()->json([
                'success' => false,
                'message' => 'المعلم غير موجود'
            ], 404);
        }

        // Get all periods for the teacher
        $periods = TimetablePeriod::where('teacher_id', $teacher->id)
            ->with([
                'day.timetable.stage',
                'day.timetable.grade',
                'day.timetable.classroom',
                'subject'
            ])
            ->get();

        // Organize data by days
        $schedule = $periods->groupBy(function ($period) {
            return $period->day->day ?? 'غير محدد';
        })->map(function ($dayPeriods, $dayName) {
            return [
                'day' => $dayName,
                'day_arabic' => $this->translateDay($dayName),
                'periods' => $dayPeriods->map(function ($period) {
                    return [
                        'id' => $period->id,
                        'subject' => $period->subject->name ?? 'غير محدد',
                        'start_time' => $period->start_time,
                        'end_time' => $period->end_time,
                        'stage' => $period->day->timetable->stage->stage_name ?? 'غير محدد',
                        'grade' => $period->day->timetable->grade->grade_name ?? 'غير محدد',
                        'classroom' => $period->day->timetable->classroom->name ?? 'غير محدد',
                    ];
                })->sortBy('start_time')->values()
            ];
        })->values();

        return response()->json([
            'success' => true,
            'teacher' => [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'phone' => $teacher->phone,
            ],
            'schedule' => $schedule
        ]);
    }

    /**
     * Translate day name to Arabic
     */
    private function translateDay($day)
    {
        $days = [
            'Sunday' => 'الأحد',
            'Monday' => 'الإثنين',
            'Tuesday' => 'الثلاثاء',
            'Wednesday' => 'الأربعاء',
            'Thursday' => 'الخميس',
            'Friday' => 'الجمعة',
            'Saturday' => 'السبت',
        ];

        return $days[$day] ?? $day;
    }
}
