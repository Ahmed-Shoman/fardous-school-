<?php

namespace App\Filament\Resources\SuccessCriterionResource\Pages;

use App\Filament\Resources\SuccessCriterionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSuccessCriterion extends EditRecord
{
    protected static string $resource = SuccessCriterionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
