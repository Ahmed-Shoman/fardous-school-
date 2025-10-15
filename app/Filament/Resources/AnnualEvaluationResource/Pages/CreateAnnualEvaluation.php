<?php

namespace App\Filament\Resources\AnnualEvaluationResource\Pages;

use App\Filament\Resources\AnnualEvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAnnualEvaluation extends CreateRecord
{
    protected static string $resource = AnnualEvaluationResource::class;

    protected static ?string $title = 'إضافة تقييم سنوي';
}
