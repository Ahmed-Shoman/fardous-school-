<?php

namespace App\Filament\Resources\ClassroomRosterResource\Pages;

use App\Filament\Resources\ClassroomRosterResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewClassroomRoster extends ViewRecord
{
    protected static string $resource = ClassroomRosterResource::class;

    protected static ?string $title = 'عرض قائمة الفصل';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
