<?php

namespace App\Filament\Resources\FinalEvaluationResource\Pages;

use App\Filament\Resources\FinalEvaluationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFinalEvaluation extends CreateRecord
{
    protected static string $resource = FinalEvaluationResource::class;

    protected static ?string $title = 'إضافة درجة نهائية';
}
