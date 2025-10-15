<?php

namespace App\Filament\Resources\ClassroomRosterResource\Pages;

use App\Filament\Resources\ClassroomRosterResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateClassroomRoster extends CreateRecord
{
    protected static string $resource = ClassroomRosterResource::class;

    protected static ?string $title = 'إضافة كشف فصل';
}
