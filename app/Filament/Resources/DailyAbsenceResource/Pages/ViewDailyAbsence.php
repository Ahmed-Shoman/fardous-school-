<?php

namespace App\Filament\Resources\DailyAbsenceResource\Pages;

use App\Filament\Resources\DailyAbsenceResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewDailyAbsence extends ViewRecord
{
    protected static string $resource = DailyAbsenceResource::class;

    protected static ?string $title = 'عرض الغياب اليومي';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
