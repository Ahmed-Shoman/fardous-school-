<?php

namespace App\Filament\Widgets;

use App\Models\DailyAbsence;
use App\Models\StudentDetail;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class AttendanceOverviewChart extends ChartWidget
{
    protected static ?string $heading = '📊 Attendance Trends';
    protected static ?int $sort = 3;
    protected static ?string $pollingInterval = '60s';
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $days = collect();
        $presentData = [];
        $absentData = [];
        $attendanceRate = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $days->push($date->format('D, M d'));

            $absences = DailyAbsence::whereDate('date', $date->toDateString())->count();
            $totalStudents = StudentDetail::count();
            $present = max(0, $totalStudents - $absences);
            $rate = $totalStudents > 0 ? round(($present / $totalStudents) * 100, 1) : 0;

            $presentData[] = $present;
            $absentData[] = $absences;
            $attendanceRate[] = $rate;
        }

        return [
            'datasets' => [
                [
                    'label' => '✅ Present Students',
                    'data' => $presentData,
                    'backgroundColor' => 'rgba(34, 197, 94, 0.2)',
                    'borderColor' => 'rgb(34, 197, 94)',
                    'borderWidth' => 3,
                    'fill' => true,
                    'tension' => 0.4,
                    'pointRadius' => 5,
                    'pointHoverRadius' => 7,
                    'pointBackgroundColor' => 'rgb(34, 197, 94)',
                ],
                [
                    'label' => '❌ Absent Students',
                    'data' => $absentData,
                    'backgroundColor' => 'rgba(239, 68, 68, 0.2)',
                    'borderColor' => 'rgb(239, 68, 68)',
                    'borderWidth' => 3,
                    'fill' => true,
                    'tension' => 0.4,
                    'pointRadius' => 5,
                    'pointHoverRadius' => 7,
                    'pointBackgroundColor' => 'rgb(239, 68, 68)',
                ],
            ],
            'labels' => $days->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
