<?php

namespace App\Filament\Resources\EnrollmentRecordResource\Pages;

use App\Filament\Resources\EnrollmentRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEnrollmentRecord extends EditRecord
{
    protected static string $resource = EnrollmentRecordResource::class;

    protected static ?string $title = 'تعديل سجل القيد';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
