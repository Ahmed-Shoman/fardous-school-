<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WeeklyEvaluation;
use Illuminate\Support\Facades\DB;

class RemoveDuplicateWeeklyEvaluations extends Command
{
    protected $signature = 'evaluations:remove-duplicates';
    protected $description = 'Remove duplicate weekly evaluations for same student, subject, month and week';

    public function handle()
    {
        $this->info('جاري البحث عن التقييمات المكررة...');

        // Find duplicates
        $duplicates = WeeklyEvaluation::select('user_id', 'subject_id', 'month', 'week_number', DB::raw('COUNT(*) as count'))
            ->groupBy('user_id', 'subject_id', 'month', 'week_number')
            ->having('count', '>', 1)
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info('✅ لا توجد تقييمات مكررة');
            return 0;
        }

        $this->info("تم العثور على {$duplicates->count()} مجموعة مكررة");

        $deletedCount = 0;

        foreach ($duplicates as $duplicate) {
            // Get all records for this combination
            $records = WeeklyEvaluation::where('user_id', $duplicate->user_id)
                ->where('subject_id', $duplicate->subject_id)
                ->where('month', $duplicate->month)
                ->where('week_number', $duplicate->week_number)
                ->orderBy('created_at', 'asc')
                ->get();

            // Keep the first one, delete the rest
            $first = $records->shift();
            
            $this->info("الاحتفاظ بالسجل #{$first->id} - حذف " . $records->count() . " سجل مكرر");

            foreach ($records as $record) {
                $record->delete();
                $deletedCount++;
            }
        }

        $this->info("✅ تم حذف {$deletedCount} سجل مكرر");

        return 0;
    }
}
