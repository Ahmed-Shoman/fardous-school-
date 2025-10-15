<?php

namespace App\Filament\Resources\TopStudentResource\Pages;

use App\Filament\Resources\TopStudentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTopStudent extends EditRecord
{
    protected static string $resource = TopStudentResource::class;

    protected static ?string $title = 'تعديل الطالب المتفوق';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
