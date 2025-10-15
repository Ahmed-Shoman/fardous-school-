<?php

namespace App\Filament\Resources\ReligionStatisticResource\Pages;

use App\Filament\Resources\ReligionStatisticResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewReligionStatistic extends ViewRecord
{
    protected static string $resource = ReligionStatisticResource::class;

    protected static ?string $title = 'عرض إحصائية الديانة';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
