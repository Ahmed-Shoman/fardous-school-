<?php

namespace App\Filament\Resources\StudentDetailResource\Pages;

use App\Filament\Resources\StudentDetailResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudentDetail extends EditRecord
{
    protected static string $resource = StudentDetailResource::class;

    protected static ?string $title = 'تعديل تفاصيل الطالب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
