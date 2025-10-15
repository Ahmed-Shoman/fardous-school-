<?php

namespace App\Filament\Resources\StudentCardResource\Pages;

use App\Filament\Resources\StudentCardResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentCard extends CreateRecord
{
    protected static string $resource = StudentCardResource::class;

    protected static ?string $title = 'إنشاء بطاقة طالب';
}
