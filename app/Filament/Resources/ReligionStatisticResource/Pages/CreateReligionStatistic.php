<?php

namespace App\Filament\Resources\ReligionStatisticResource\Pages;

use App\Filament\Resources\ReligionStatisticResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateReligionStatistic extends CreateRecord
{
    protected static string $resource = ReligionStatisticResource::class;

    protected static ?string $title = 'إضافة إحصائية ديانة';
}
