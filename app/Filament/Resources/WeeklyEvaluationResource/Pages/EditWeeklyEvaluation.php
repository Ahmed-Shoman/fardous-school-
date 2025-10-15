<?php

namespace App\Filament\Resources\WeeklyEvaluationResource\Pages;

use App\Filament\Resources\WeeklyEvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWeeklyEvaluation extends EditRecord
{
    protected static string $resource = WeeklyEvaluationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
