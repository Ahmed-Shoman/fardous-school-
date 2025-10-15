<?php

namespace App\Filament\Resources\AdministratorResource\Pages;

use App\Filament\Resources\AdministratorResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAdministrator extends ViewRecord
{
    protected static string $resource = AdministratorResource::class;

    protected static ?string $title = 'عرض بيانات الإداري';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
