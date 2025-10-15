<?php

namespace App\Filament\Resources\ClassroomRosterResource\Pages;

use App\Filament\Resources\ClassroomRosterResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditClassroomRoster extends EditRecord
{
    protected static string $resource = ClassroomRosterResource::class;

    protected static ?string $title = 'تعديل كشف الفصل';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
