<?php

namespace App\Filament\Widgets;

use App\Models\StudentDetail;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class StudentsByGenderChart extends ChartWidget
{
    protected static ?string $heading = '👥 Gender Distribution';
    protected static ?int $sort = 4;
    protected static ?string $pollingInterval = '60s';
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $genderStats = StudentDetail::select('gender', DB::raw('count(*) as total'))
            ->groupBy('gender')
            ->get();

        $labels = [];
        $data = [];
        $total = $genderStats->sum('total');

        foreach ($genderStats as $stat) {
            $percentage = $total > 0 ? round(($stat->total / $total) * 100, 1) : 0;
            $genderLabel = $stat->gender === 'male' ? '👨 Male' : ($stat->gender === 'female' ? '👩 Female' : '⚧ Other');
            $labels[] = "{$genderLabel} ({$percentage}%)";
            $data[] = $stat->total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Students',
                    'data' => $data,
                    'backgroundColor' => [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                    ],
                    'borderColor' => [
                        'rgb(59, 130, 246)',
                        'rgb(236, 72, 153)',
                        'rgb(139, 92, 246)',
                    ],
                    'borderWidth' => 3,
                    'hoverOffset' => 15,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            'cutout' => '60%',
        ];
    }
}
