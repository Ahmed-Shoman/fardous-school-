<?php

namespace App\Filament\Resources\GenderStatisticResource\Pages;

use App\Filament\Resources\GenderStatisticResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateGenderStatistic extends CreateRecord
{
    protected static string $resource = GenderStatisticResource::class;

    protected static ?string $title = 'إضافة إحصائية نوع';
}
