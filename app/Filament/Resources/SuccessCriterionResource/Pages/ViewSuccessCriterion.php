<?php

namespace App\Filament\Resources\SuccessCriterionResource\Pages;

use App\Filament\Resources\SuccessCriterionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSuccessCriterion extends ViewRecord
{
    protected static string $resource = SuccessCriterionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
