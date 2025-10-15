<?php

namespace App\Filament\Resources\StudentCardResource\Pages;

use App\Filament\Resources\StudentCardResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentCard extends ViewRecord
{
    protected static string $resource = StudentCardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('print')
                ->label('طباعة الكارنيه')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->url(fn ($record) => route('student-card.save-print', $record))
                ->openUrlInNewTab(),
            
            Actions\Action::make('download')
                ->label('تحميل PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('primary')
                ->url(fn ($record) => route('student-card.download', $record))
                ->openUrlInNewTab(),
            
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
