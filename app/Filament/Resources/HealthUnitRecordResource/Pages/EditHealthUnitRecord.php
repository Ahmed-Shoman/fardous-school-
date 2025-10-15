<?php

namespace App\Filament\Resources\HealthUnitRecordResource\Pages;

use App\Filament\Resources\HealthUnitRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHealthUnitRecord extends EditRecord
{
    protected static string $resource = HealthUnitRecordResource::class;

    protected static ?string $title = 'تعديل سجل الوحدة الصحية';

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
