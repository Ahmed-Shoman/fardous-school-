<?php

namespace App\Filament\Resources\EnrollmentRecordResource\Pages;

use App\Filament\Resources\EnrollmentRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateEnrollmentRecord extends CreateRecord
{
    protected static string $resource = EnrollmentRecordResource::class;

    protected static ?string $title = 'تسجيل قيد';
}
