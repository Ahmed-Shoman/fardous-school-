<?php

namespace App\Filament\Resources\SubjectResource\Pages;

use App\Filament\Resources\SubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListSubjects extends ListRecords
{
    protected static string $resource = SubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة مادة'),
        ];
    }
    // public function getTabs(): array
    // {
    //     return [
    //         'الكل' => Tab::make('الكل')
    //             ->label('الكل')
    //             ->icon('heroicon-o-queue-list')
    //             ->badge(fn () => SubjectResource::getModel()::count()),

    //         'اليوم' => Tab::make('اليوم')
    //             ->label('اليوم')
    //             ->icon('heroicon-o-calendar-days')
    //             ->badge(fn () => SubjectResource::getModel()::whereDate('created_at', today())->count())
    //             ->badgeColor('success')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->whereDate('created_at', today())),

    //         'الاسبوع' => Tab::make('الاسبوع')
    //             ->label('الاسبوع')
    //             ->icon('heroicon-o-calendar')
    //             ->badge(fn () => SubjectResource::getModel()::whereBetween('created_at', [
    //                 now()->startOfWeek(),
    //                 now()->endOfWeek()
    //             ])->count())
    //             ->badgeColor('info')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->whereBetween('created_at', [
    //                 now()->startOfWeek(),
    //                 now()->endOfWeek()
    //             ])),

    //         'الشهر' => Tab::make('الشهر')
    //             ->label('الشهر')
    //             ->icon('heroicon-o-calendar-date-range')
    //             ->badge(fn () => SubjectResource::getModel()::whereMonth('created_at', now()->month)
    //                 ->whereYear('created_at', now()->year)->count())
    //             ->badgeColor('warning')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->whereMonth('created_at', now()->month)
    //                 ->whereYear('created_at', now()->year)),

    //         'السنه' => Tab::make('السنه')
    //             ->label('السنه')
    //             ->icon('heroicon-o-chart-bar')
    //             ->badge(fn () => SubjectResource::getModel()::whereYear('created_at', now()->year)->count())
    //             ->badgeColor('danger')
    //             ->modifyQueryUsing(fn (Builder $query) => $query->whereYear('created_at', now()->year)),
    //     ];
    // }

}
