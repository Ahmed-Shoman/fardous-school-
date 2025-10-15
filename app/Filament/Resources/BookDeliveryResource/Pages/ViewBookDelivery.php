<?php

namespace App\Filament\Resources\BookDeliveryResource\Pages;

use App\Filament\Resources\BookDeliveryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewBookDelivery extends ViewRecord
{
    protected static string $resource = BookDeliveryResource::class;

    protected static ?string $title = 'عرض تسليم الكتب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
