<?php

namespace App\Filament\Resources\NewStudentResource\Pages;

use App\Filament\Resources\NewStudentResource;
use Filament\Resources\Pages\ViewRecord;

class ViewNewStudent extends ViewRecord
{
    protected static string $resource = NewStudentResource::class;

    protected static ?string $title = 'عرض الطالب الجديد';
}
