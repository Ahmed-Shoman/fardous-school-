<?php

namespace App\Filament\Widgets;

use App\Models\Blog;
use App\Models\Teacher;
use App\Models\User;
use App\Models\StudentDetail;
use App\Models\Classroom;
use App\Models\Achievement;
use App\Models\Event;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatsAdminOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected static ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
     
        $students = User::query()->count();
        $studentsLastMonth = StudentDetail::where('created_at', '>=', now()->subMonth())->count();
        
        $teachers = Teacher::query()->count();
        $teachersLastMonth = Teacher::where('created_at', '>=', now()->subMonth())->count();
        
        $classrooms = Classroom::query()->count();
        
        $achievements = Achievement::query()->count();
        $achievementsThisMonth = Achievement::whereMonth('created_at', now()->month)->count();
        
        $events = Event::query()->count();
        $upcomingEvents = Event::where('event_date', '>=', now())->count();
        
        $blog = Blog::query()->count();
        $blogThisMonth = Blog::whereMonth('created_at', now()->month)->count();

        return [
            Stat::make('الطلاب', number_format($students))
                ->description($studentsLastMonth > 0 ? "+{$studentsLastMonth} new this month" : 'No new students')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->chart($this->generateTrendData($students, 7))
                ->color('success')
                ->icon('heroicon-o-user-group'),

            Stat::make('Teaching Staff', number_format($teachers))
                ->description($teachersLastMonth > 0 ? "+{$teachersLastMonth} joined recently" : 'Stable team')
                ->descriptionIcon('heroicon-m-users')
                ->chart($this->generateTrendData($teachers, 5))
                ->color('info')
                ->icon('heroicon-o-identification'),

            Stat::make('Classrooms', number_format($classrooms))
                ->description($classrooms > 30 ? 'Well equipped' : 'Expanding facilities')
                ->descriptionIcon('heroicon-m-building-office')
                ->chart($this->generateTrendData($classrooms, 3))
                ->color('warning')
                ->icon('heroicon-o-building-office-2'),

            Stat::make('Achievements', number_format($achievements))
                ->description($achievementsThisMonth > 0 ? "{$achievementsThisMonth} this month" : 'Keep growing')
                ->descriptionIcon('heroicon-m-trophy')
                ->chart($this->generateTrendData($achievements, 6))
                ->color('success')
                ->icon('heroicon-o-trophy'),

            Stat::make('Events', number_format($events))
                ->description($upcomingEvents > 0 ? "{$upcomingEvents} upcoming" : 'Plan more events')
                ->descriptionIcon('heroicon-m-calendar')
                ->chart($this->generateTrendData($events, 4))
                ->color('danger')
                ->icon('heroicon-o-calendar-days'),

            Stat::make('Blog Posts', number_format($blog))
                ->description($blogThisMonth > 0 ? "{$blogThisMonth} published this month" : 'Create content')
                ->descriptionIcon('heroicon-m-document-text')
                ->chart($this->generateTrendData($blog, 5))
                ->color('info')
                ->icon('heroicon-o-newspaper'),
        ];
    }

    private function generateTrendData(int $current, int $days = 7): array
    {
        $data = [];
        $step = max(1, intval($current / $days));
        
        for ($i = $days; $i > 0; $i--) {
            $data[] = max(0, $current - ($step * $i) + rand(-2, 2));
        }
        $data[] = $current;
        
        return $data;
    }
}
