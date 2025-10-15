<?php

namespace App\Filament\Resources\WeeklyEvaluationResource\Pages;

use App\Filament\Resources\WeeklyEvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWeeklyEvaluations extends ListRecords
{
    protected static string $resource = WeeklyEvaluationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة تقييم أسبوعي'),
        ];
    }
}