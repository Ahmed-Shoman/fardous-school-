<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected static ?string $title = 'إضافة طالب جديد';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (!empty($data['name'])) {
            $parts = explode(' ', trim($data['name']));
            array_shift($parts); // شيل أول اسم
            $data['guardian_name'] = implode(' ', $parts); // باقي الاسم يكون اسم ولي الأمر
        }

        return $data;
    }
}
