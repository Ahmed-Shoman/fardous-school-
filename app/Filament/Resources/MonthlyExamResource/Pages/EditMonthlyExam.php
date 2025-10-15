<?php

namespace App\Filament\Resources\MonthlyExamResource\Pages;

use App\Filament\Resources\MonthlyExamResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMonthlyExam extends EditRecord
{
    protected static string $resource = MonthlyExamResource::class;

    protected static ?string $title = 'تعديل الامتحان الشهري';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
