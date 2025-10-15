<?php

namespace App\Filament\Resources\SchoolFeesRegisterResource\Pages;

use App\Filament\Resources\SchoolFeesRegisterResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSchoolFeesRegister extends ViewRecord
{
    protected static string $resource = SchoolFeesRegisterResource::class;

    protected static ?string $title = 'عرض سجل المتحصلات المدرسية';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
