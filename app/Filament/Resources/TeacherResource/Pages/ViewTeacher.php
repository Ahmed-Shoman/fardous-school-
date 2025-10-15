<?php

namespace App\Filament\Resources\TeacherResource\Pages;

use App\Filament\Resources\TeacherResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;

class ViewTeacher extends ViewRecord
{
    protected static string $resource = TeacherResource::class;

    protected static ?string $title = 'عرض بيانات المعلم';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }

    protected function resolveRecord($key): Model
    {
        return static::getResource()::resolveRecordRouteBinding($key)
            ->load([
                'teacherSubjects.stage',
                'teacherSubjects.grade',
                'teacherSubjects.classroom',
                'teacherSubjects.subject',
                'qualification',
                'specialization'
            ]);
    }
}
