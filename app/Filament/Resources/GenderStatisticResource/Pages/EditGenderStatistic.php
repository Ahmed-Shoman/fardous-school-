<?php

namespace App\Filament\Resources\GenderStatisticResource\Pages;

use App\Filament\Resources\GenderStatisticResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGenderStatistic extends EditRecord
{
    protected static string $resource = GenderStatisticResource::class;

    protected static ?string $title = 'تعديل إحصائية النوع';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
