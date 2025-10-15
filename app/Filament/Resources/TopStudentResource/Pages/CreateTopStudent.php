<?php

namespace App\Filament\Resources\TopStudentResource\Pages;

use App\Filament\Resources\TopStudentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTopStudent extends CreateRecord
{
    protected static string $resource = TopStudentResource::class;

    protected static ?string $title = 'إضافة طالب متفوق';
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
