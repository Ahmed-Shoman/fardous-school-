<?php

namespace App\Filament\Resources\AnnualEvaluationResource\Pages;

use App\Filament\Resources\AnnualEvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAnnualEvaluation extends EditRecord
{
    protected static string $resource = AnnualEvaluationResource::class;

    protected static ?string $title = 'تعديل التقييم السنوي';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
