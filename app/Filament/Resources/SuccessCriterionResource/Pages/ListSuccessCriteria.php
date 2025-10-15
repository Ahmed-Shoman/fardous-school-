<?php

namespace App\Filament\Resources\SuccessCriterionResource\Pages;

use App\Filament\Resources\SuccessCriterionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSuccessCriteria extends ListRecords
{
    protected static string $resource = SuccessCriterionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة إعداد نجاح جديد'),
        ];
    }
}