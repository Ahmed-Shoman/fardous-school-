<?php

namespace App\Filament\Resources\ExamApplicationResource\Pages;

use App\Filament\Resources\ExamApplicationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewExamApplication extends ViewRecord
{
    protected static string $resource = ExamApplicationResource::class;

    protected static ?string $title = 'عرض طلب الامتحان';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
