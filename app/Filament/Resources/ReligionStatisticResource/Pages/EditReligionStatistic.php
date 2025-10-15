<?php

namespace App\Filament\Resources\ReligionStatisticResource\Pages;

use App\Filament\Resources\ReligionStatisticResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReligionStatistic extends EditRecord
{
    protected static string $resource = ReligionStatisticResource::class;

    protected static ?string $title = 'تعديل إحصائية الديانة';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
