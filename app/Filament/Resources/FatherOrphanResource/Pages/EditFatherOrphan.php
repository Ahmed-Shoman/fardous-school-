<?php

namespace App\Filament\Resources\FatherOrphanResource\Pages;

use App\Filament\Resources\FatherOrphanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFatherOrphan extends EditRecord
{
    protected static string $resource = FatherOrphanResource::class;

    protected static ?string $title = 'تعديل بيانات يتيم الأب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
