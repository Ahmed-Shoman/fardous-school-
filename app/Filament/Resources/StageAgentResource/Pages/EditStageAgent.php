<?php

namespace App\Filament\Resources\StageAgentResource\Pages;

use App\Filament\Resources\StageAgentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStageAgent extends EditRecord
{
    protected static string $resource = StageAgentResource::class;

    protected static ?string $title = 'تعديل وكيل المرحلة';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
