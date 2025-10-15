<?php

namespace App\Filament\Resources\FatherOrphanResource\Pages;

use App\Filament\Resources\FatherOrphanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateFatherOrphan extends CreateRecord
{
    protected static string $resource = FatherOrphanResource::class;

    protected static ?string $title = 'تسجيل يتيم الأب';
}
