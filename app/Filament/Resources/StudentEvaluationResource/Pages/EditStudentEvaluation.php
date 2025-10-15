<?php

namespace App\Filament\Resources\StudentEvaluationResource\Pages;

use App\Filament\Resources\StudentEvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudentEvaluation extends EditRecord
{
    protected static string $resource = StudentEvaluationResource::class;

    protected static ?string $title = 'تعديل تقييم الطالب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()->label('عرض'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
