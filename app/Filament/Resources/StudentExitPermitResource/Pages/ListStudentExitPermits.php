<?php

namespace App\Filament\Resources\StudentExitPermitResource\Pages;

use App\Filament\Resources\StudentExitPermitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListStudentExitPermits extends ListRecords
{
    protected static string $resource = StudentExitPermitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة تصريح خروج'),
        ];
    }
    public function getTabs(): array
    {
        return [
            'الكل' => Tab::make('الكل')
                ->label('الكل')
                ->icon('heroicon-o-queue-list')
                ->badge(fn () => StudentExitPermitResource::getModel()::count()),
                
            'اليوم' => Tab::make('اليوم')
                ->label('اليوم')
                ->icon('heroicon-o-calendar-days')
                ->badge(fn () => StudentExitPermitResource::getModel()::whereDate('created_at', today())->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereDate('created_at', today())),
                
            'الاسبوع' => Tab::make('الاسبوع')
                ->label('الاسبوع')
                ->icon('heroicon-o-calendar')
                ->badge(fn () => StudentExitPermitResource::getModel()::whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])),
                
            'الشهر' => Tab::make('الشهر')
                ->label('الشهر')
                ->icon('heroicon-o-calendar-date-range')
                ->badge(fn () => StudentExitPermitResource::getModel()::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)),
                    
            'السنه' => Tab::make('السنه')
                ->label('السنه')
                ->icon('heroicon-o-chart-bar')
                ->badge(fn () => StudentExitPermitResource::getModel()::whereYear('created_at', now()->year)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereYear('created_at', now()->year)),
        ];
    }

}
