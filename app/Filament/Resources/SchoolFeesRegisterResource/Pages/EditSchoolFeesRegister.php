<?php

namespace App\Filament\Resources\SchoolFeesRegisterResource\Pages;

use App\Filament\Resources\SchoolFeesRegisterResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSchoolFeesRegister extends EditRecord
{
    protected static string $resource = SchoolFeesRegisterResource::class;

    protected static ?string $title = 'تعديل سجل المصروفات';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
