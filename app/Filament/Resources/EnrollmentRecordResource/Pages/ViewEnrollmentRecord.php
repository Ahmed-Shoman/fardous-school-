<?php

namespace App\Filament\Resources\EnrollmentRecordResource\Pages;

use App\Filament\Resources\EnrollmentRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewEnrollmentRecord extends ViewRecord
{
    protected static string $resource = EnrollmentRecordResource::class;

    protected static ?string $title = 'عرض سجل القيد';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
