<?php

namespace App\Filament\Resources\TransferRequestResource\Pages;

use App\Filament\Resources\TransferRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTransferRequest extends ViewRecord
{
    protected static string $resource = TransferRequestResource::class;

    protected static ?string $title = 'عرض طلب التحويل';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
