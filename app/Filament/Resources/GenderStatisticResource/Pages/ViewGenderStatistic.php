<?php

namespace App\Filament\Resources\GenderStatisticResource\Pages;

use App\Filament\Resources\GenderStatisticResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewGenderStatistic extends ViewRecord
{
    protected static string $resource = GenderStatisticResource::class;

    protected static ?string $title = 'عرض إحصائية النوع';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
