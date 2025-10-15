<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\WeeklyEvaluation;

class AvailableWeeksResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $subjectId = $this->id;
        
        // جلب آخر أسبوع تم إدخاله
        $lastWeek = WeeklyEvaluation::where('subject_id', $subjectId)
            ->orderBy('month', 'desc')
            ->orderBy('week_number', 'desc')
            ->first();
        
        $availableWeeks = [];
        
        if (!$lastWeek) {
            // لم يتم إدخال أي أسبوع بعد
            $availableWeeks = [
                [
                    'month' => 1,
                    'week_number' => 1,
                    'status' => 'متاح',
                    'message' => 'ابدأ بإدخال الأسبوع الأول من الشهر الأول'
                ]
            ];
        } else {
            // تحديد الأسبوع التالي المتاح
            $nextMonth = $lastWeek->month;
            $nextWeek = $lastWeek->week_number + 1;
            
            if ($nextWeek > 4) {
                // الانتقال للشهر التالي
                $nextMonth = 2;
                $nextWeek = 1;
            }
            
            if ($nextMonth <= 2 && $nextWeek <= 4) {
                $availableWeeks = [
                    [
                        'month' => $nextMonth,
                        'week_number' => $nextWeek,
                        'status' => 'متاح',
                        'message' => "يمكنك الآن إدخال الأسبوع {$nextWeek} من الشهر " . ($nextMonth == 1 ? 'الأول' : 'الثاني')
                    ]
                ];
            } else {
                $availableWeeks = [
                    [
                        'status' => 'مكتمل',
                        'message' => 'تم إدخال جميع الأسابيع (الشهرين كاملين)'
                    ]
                ];
            }
        }
        
        return [
            'subject_id' => $this->id,
            'subject_name' => $this->name,
            'completed_weeks' => $this->getCompletedWeeks($subjectId),
            'available_weeks' => $availableWeeks,
        ];
    }
    
    /**
     * Get list of completed weeks
     */
    private function getCompletedWeeks($subjectId)
    {
        return WeeklyEvaluation::where('subject_id', $subjectId)
            ->select('month', 'week_number')
            ->distinct()
            ->orderBy('month')
            ->orderBy('week_number')
            ->get()
            ->map(function ($week) {
                return [
                    'month' => $week->month,
                    'week_number' => $week->week_number,
                    'label' => "الشهر " . ($week->month == 1 ? 'الأول' : 'الثاني') . " - الأسبوع {$week->week_number}"
                ];
            });
    }
}
