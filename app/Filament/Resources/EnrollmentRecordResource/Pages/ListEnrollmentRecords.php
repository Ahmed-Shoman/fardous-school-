<?php

namespace App\Filament\Resources\EnrollmentRecordResource\Pages;

use App\Filament\Resources\EnrollmentRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListEnrollmentRecords extends ListRecords
{
    protected static string $resource = EnrollmentRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
    public function getTabs(): array
    {
        return [
            'الكل' => Tab::make('الكل')
                ->label('الكل')
                ->icon('heroicon-o-queue-list')
                ->badge(fn () => EnrollmentRecordResource::getModel()::count()),
                
            'اليوم' => Tab::make('اليوم')
                ->label('اليوم')
                ->icon('heroicon-o-calendar-days')
                ->badge(fn () => EnrollmentRecordResource::getModel()::whereDate('created_at', today())->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereDate('created_at', today())),
                
            'الاسبوع' => Tab::make('الاسبوع')
                ->label('الاسبوع')
                ->icon('heroicon-o-calendar')
                ->badge(fn () => EnrollmentRecordResource::getModel()::whereBetween('created_at', [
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
                ->badge(fn () => EnrollmentRecordResource::getModel()::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)),
                    
            'السنه' => Tab::make('السنه')
                ->label('السنه')
                ->icon('heroicon-o-chart-bar')
                ->badge(fn () => EnrollmentRecordResource::getModel()::whereYear('created_at', now()->year)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereYear('created_at', now()->year)),
        ];
    }

}
