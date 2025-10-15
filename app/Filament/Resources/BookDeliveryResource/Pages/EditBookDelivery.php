<?php

namespace App\Filament\Resources\BookDeliveryResource\Pages;

use App\Filament\Resources\BookDeliveryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBookDelivery extends EditRecord
{
    protected static string $resource = BookDeliveryResource::class;

    protected static ?string $title = 'تعديل تسليم الكتاب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
