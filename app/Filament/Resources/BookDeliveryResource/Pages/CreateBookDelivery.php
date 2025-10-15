<?php

namespace App\Filament\Resources\BookDeliveryResource\Pages;

use App\Filament\Resources\BookDeliveryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBookDelivery extends CreateRecord
{
    protected static string $resource = BookDeliveryResource::class;

    protected static ?string $title = 'تسجيل تسليم كتاب';
}
