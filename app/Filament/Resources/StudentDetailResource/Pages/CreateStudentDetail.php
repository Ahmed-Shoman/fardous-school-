<?php

namespace App\Filament\Resources\StudentDetailResource\Pages;

use App\Filament\Resources\StudentDetailResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentDetail extends CreateRecord
{
    protected static string $resource = StudentDetailResource::class;

    protected static ?string $title = 'إضافة تفاصيل طالب';
}
