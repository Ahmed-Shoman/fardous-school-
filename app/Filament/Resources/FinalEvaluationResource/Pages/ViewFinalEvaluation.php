<?php

namespace App\Filament\Resources\FinalEvaluationResource\Pages;

use App\Filament\Resources\FinalEvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewFinalEvaluation extends ViewRecord
{
    protected static string $resource = FinalEvaluationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Make readonly fields visible in view mode
        return $data;
    }
}
