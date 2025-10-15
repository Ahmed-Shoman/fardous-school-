<?php

namespace App\Filament\Resources\DailyReportResource\Pages;

use App\Filament\Resources\DailyReportResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDailyReport extends CreateRecord
{
    protected static string $resource = DailyReportResource::class;

    protected static ?string $title = 'إضافة تقرير يومي';

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
