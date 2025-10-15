<?php

namespace App\Filament\Resources\HealthUnitRecordResource\Pages;

use App\Filament\Resources\HealthUnitRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewHealthUnitRecord extends ViewRecord
{
    protected static string $resource = HealthUnitRecordResource::class;

    protected static ?string $title = 'عرض سجل الوحدة الصحية';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
