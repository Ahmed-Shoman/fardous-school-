<?php

namespace App\Filament\Resources\SchoolFeesRegisterResource\Pages;

use App\Filament\Resources\SchoolFeesRegisterResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSchoolFeesRegister extends CreateRecord
{
    protected static string $resource = SchoolFeesRegisterResource::class;

    protected static ?string $title = 'إضافة سجل مصروفات';
}
