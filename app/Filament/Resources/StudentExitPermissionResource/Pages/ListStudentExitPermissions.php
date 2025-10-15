<?php

namespace App\Filament\Resources\StudentExitPermissionResource\Pages;

use App\Filament\Resources\StudentExitPermissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStudentExitPermissions extends ListRecords
{
    protected static string $resource = StudentExitPermissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
