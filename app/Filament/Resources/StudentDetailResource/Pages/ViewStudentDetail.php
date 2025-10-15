<?php

namespace App\Filament\Resources\StudentDetailResource\Pages;

use App\Filament\Resources\StudentDetailResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentDetail extends ViewRecord
{
    protected static string $resource = StudentDetailResource::class;

    protected static ?string $title = 'عرض تفاصيل الطالب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
