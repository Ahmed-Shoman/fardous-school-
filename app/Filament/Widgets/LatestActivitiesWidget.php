<?php

namespace App\Filament\Widgets;

use App\Models\Achievement;
use App\Models\Event;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestActivitiesWidget extends BaseWidget
{
    protected static ?int $sort = 5;
    protected int | string | array $columnSpan = 'full';
    protected static ?string $pollingInterval = '30s';

    public function table(Table $table): Table
    {
        return $table
            ->heading('🎯 Recent Achievements & Upcoming Events')
            ->description('Latest school activities and milestones')
            ->query(
                Achievement::query()
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('🏆 Achievement Title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->size('sm')
                    ->icon('heroicon-o-trophy')
                    ->iconColor('warning'),
                    
                Tables\Columns\TextColumn::make('description')
                    ->label('📝 Description')
                    ->limit(80)
                    ->searchable()
                    ->wrap()
                    ->size('sm'),
                    
                Tables\Columns\BadgeColumn::make('type')
                    ->label('Type')
                    ->default('Achievement')
                    ->color('success')
                    ->icon('heroicon-o-star'),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('📅 Date')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->size('sm')
                    ->since()
                    ->description(fn ($record) => $record->created_at->format('h:i A')),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->paginated(false);
    }
}
