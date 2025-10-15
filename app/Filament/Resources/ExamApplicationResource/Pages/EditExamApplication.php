<?php

namespace App\Filament\Resources\ExamApplicationResource\Pages;

use App\Filament\Resources\ExamApplicationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExamApplication extends EditRecord
{
    protected static string $resource = ExamApplicationResource::class;

    protected static ?string $title = 'تعديل طلب الامتحان';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
