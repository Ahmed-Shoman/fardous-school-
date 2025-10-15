<?php

namespace App\Filament\Resources\StudentTransferResource\Pages;

use App\Filament\Resources\StudentTransferResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentTransfer extends ViewRecord
{
    protected static string $resource = StudentTransferResource::class;

    protected static ?string $title = 'عرض نقل الطالب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
