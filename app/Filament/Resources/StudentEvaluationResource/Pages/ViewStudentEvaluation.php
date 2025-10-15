<?php

namespace App\Filament\Resources\StudentEvaluationResource\Pages;

use App\Filament\Resources\StudentEvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentEvaluation extends ViewRecord
{
    protected static string $resource = StudentEvaluationResource::class;

    protected static ?string $title = 'عرض تقييم الطالب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
