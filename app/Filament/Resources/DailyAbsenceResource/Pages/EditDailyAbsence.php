<?php

namespace App\Filament\Resources\DailyAbsenceResource\Pages;

use App\Filament\Resources\DailyAbsenceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDailyAbsence extends EditRecord
{
    protected static string $resource = DailyAbsenceResource::class;

    protected static ?string $title = 'تعديل الغياب اليومي';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
