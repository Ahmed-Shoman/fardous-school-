<?php

namespace App\Filament\Resources\DailyAbsenceResource\Pages;

use App\Filament\Resources\DailyAbsenceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDailyAbsence extends CreateRecord
{
    protected static string $resource = DailyAbsenceResource::class;

    protected static ?string $title = 'تسجيل غياب يومي';
}
