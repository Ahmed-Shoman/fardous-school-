<?php

namespace App\Filament\Resources\ExamApplicationResource\Pages;

use App\Filament\Resources\ExamApplicationResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateExamApplication extends CreateRecord
{
    protected static string $resource = ExamApplicationResource::class;

    protected static ?string $title = 'إضافة طلب امتحان';
}
