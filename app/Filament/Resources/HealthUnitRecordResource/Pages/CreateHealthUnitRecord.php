<?php

namespace App\Filament\Resources\HealthUnitRecordResource\Pages;

use App\Filament\Resources\HealthUnitRecordResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHealthUnitRecord extends CreateRecord
{
    protected static string $resource = HealthUnitRecordResource::class;

    protected static ?string $title = 'إضافة سجل وحدة صحية';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
