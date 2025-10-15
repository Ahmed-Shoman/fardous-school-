<?php

namespace App\Filament\Resources\StudentEvaluationResource\Pages;

use App\Filament\Resources\StudentEvaluationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentEvaluation extends CreateRecord
{
    protected static string $resource = StudentEvaluationResource::class;

    protected static ?string $title = 'إضافة تقييم طالب';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
