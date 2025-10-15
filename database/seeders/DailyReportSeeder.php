<?php

namespace Database\Seeders;

use App\Models\DailyReport;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DailyReportSeeder extends Seeder
{
    public function run(): void
    {
        $supervisors = [
            'جاسر ندى عطية مهدي',
            'محمد أحمد وجيه',
            'إبراهيم عبدالعزيز محمد حسن',
            'سمر محمد مراد تمام',
        ];

        $floorSupervisors = [
            'إسلام محمد فؤاد عبدالكريم',
        ];

        $generalSupervisors = [
            'محمود عشر محمود عبدالرحيم',
        ];

        $startDate = Carbon::create(2025, 9, 1);
        $endDate = Carbon::create(2025, 12, 31);

        // إنشاء تقارير للأيام الدراسية (من الأحد إلى الخميس)
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            // تخطي أيام الجمعة والسبت
            if ($date->isFriday() || $date->isSaturday()) {
                continue;
            }

            $totalEnrolled = [150, 145, 148, 152, 149, 151]; // لكل صف
            $absentRate = fake()->numberBetween(3, 12) / 100; // معدل الغياب بين 3-12%

            $report = [];
            $report['report_date'] = $date->toDateString();
            $report['assembly_supervisors'] = implode("\n", fake()->randomElements($supervisors, fake()->numberBetween(2, 4)));
            $report['floor_supervisor'] = fake()->randomElement($floorSupervisors);
            $report['general_supervisor_1'] = fake()->randomElement($generalSupervisors);
            $report['general_supervisor_2'] = fake()->optional(0.5)->randomElement($generalSupervisors);

            // إنشاء بيانات لكل صف من الأول للسادس
            for ($grade = 1; $grade <= 6; $grade++) {
                $enrolled = $totalEnrolled[$grade - 1];
                $absent = (int)($enrolled * $absentRate);
                $dropped = fake()->numberBetween(0, 2);
                $present = $enrolled - $absent - $dropped;

                $report["grade{$grade}_enrolled"] = $enrolled;
                $report["grade{$grade}_present"] = $present;
                $report["grade{$grade}_dropped"] = $dropped;
                $report["grade{$grade}_absent"] = $absent;
            }

            // معلومات إضافية
            $report['staff_absences'] = fake()->optional(0.3)->sentence(10);
            $report['staff_movements'] = fake()->optional(0.3)->sentence(10);
            $report['other_matters'] = fake()->optional(0.4)->sentence(15);

            DailyReport::create($report);
        }
    }
}
