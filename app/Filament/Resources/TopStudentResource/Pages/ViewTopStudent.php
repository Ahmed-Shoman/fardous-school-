<?php

namespace App\Filament\Resources\TopStudentResource\Pages;

use App\Filament\Resources\TopStudentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTopStudent extends ViewRecord
{
    protected static string $resource = TopStudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
