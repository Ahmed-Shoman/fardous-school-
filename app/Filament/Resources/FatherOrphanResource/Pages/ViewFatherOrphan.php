<?php

namespace App\Filament\Resources\FatherOrphanResource\Pages;

use App\Filament\Resources\FatherOrphanResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewFatherOrphan extends ViewRecord
{
    protected static string $resource = FatherOrphanResource::class;

    protected static ?string $title = 'عرض بيانات يتيم الأب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
