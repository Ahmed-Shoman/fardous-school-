<?php

namespace App\Filament\Resources\MonthlyExamResource\Pages;

use App\Filament\Resources\MonthlyExamResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMonthlyExam extends CreateRecord
{
    protected static string $resource = MonthlyExamResource::class;

    protected static ?string $title = 'إضافة امتحان شهري';
}
