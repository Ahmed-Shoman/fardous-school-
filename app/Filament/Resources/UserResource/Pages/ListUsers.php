<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة طالب'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'الكل' => Tab::make('الكل')
                ->label('الكل')
                ->icon('heroicon-o-users')
                ->badge(fn () => UserResource::getModel()::count()),
                
            'مستجد' => Tab::make('مستجد')
                ->label('مستجد')
                ->icon('heroicon-o-user-plus')
                ->badge(fn () => UserResource::getModel()::where('status', 'new')->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'new')),
                
            'مقيد' => Tab::make('مقيد')
                ->label('مقيد')
                ->icon('heroicon-o-check-badge')
                ->badge(fn () => UserResource::getModel()::where('status', 'enrolled')->count())
                ->badgeColor('info')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'enrolled')),
                
            'منقول' => Tab::make('منقول')
                ->label('منقول')
                ->icon('heroicon-o-arrow-right-circle')
                ->badge(fn () => UserResource::getModel()::where('status', 'transferred')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'transferred')),
                
            'دور تاني' => Tab::make('دور تاني')
                ->label('دور تاني')
                ->icon('heroicon-o-arrow-path')
                ->badge(fn () => UserResource::getModel()::where('status', 'repeating')->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'repeating')),
                
            'موقوف' => Tab::make('موقوف')
                ->label('موقوف قيده')
                ->icon('heroicon-o-pause-circle')
                ->badge(fn () => UserResource::getModel()::where('status', 'suspended')->count())
                ->badgeColor('gray')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'suspended')),
                
            'مفصول' => Tab::make('مفصول')
                ->label('مفصول')
                ->icon('heroicon-o-x-circle')
                ->badge(fn () => UserResource::getModel()::where('status', 'expelled')->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'expelled')),
        ];
    }
}
