<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected static ?string $title = 'تعديل بيانات الطالب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()->label('عرض'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return false;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (!empty($data['name'])) {
            $parts = explode(' ', trim($data['name']));
            array_shift($parts); // يشيل أول اسم (مثلاً اسم الطالب)
            $data['guardian_name'] = implode(' ', $parts); // يحط الباقي كاسم ولي الأمر
        }

        return $data;
    }
}
