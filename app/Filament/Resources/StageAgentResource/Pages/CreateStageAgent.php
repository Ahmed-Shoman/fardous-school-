<?php

namespace App\Filament\Resources\StageAgentResource\Pages;

use App\Filament\Resources\StageAgentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStageAgent extends CreateRecord
{
    protected static string $resource = StageAgentResource::class;

    protected static ?string $title = 'إضافة وكيل مرحلة';
}
