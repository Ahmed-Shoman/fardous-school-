<?php

namespace App\Filament\Resources\FinalEvaluationResource\Pages;

use App\Filament\Resources\FinalEvaluationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFinalEvaluations extends ListRecords
{
    protected static string $resource = FinalEvaluationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة درجة نهائية'),
        ];
    }
}
