<?php

namespace App\Filament\Resources\StageAgentResource\Pages;

use App\Filament\Resources\StageAgentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStageAgent extends ViewRecord
{
    protected static string $resource = StageAgentResource::class;

    protected static ?string $title = 'عرض وكيل المرحلة';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
