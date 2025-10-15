<?php

namespace App\Filament\Resources\StudentCardResource\Pages;

use App\Filament\Resources\StudentCardResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudentCard extends EditRecord
{
    protected static string $resource = StudentCardResource::class;

    protected static ?string $title = 'تعديل بطاقة الطالب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load student data for live preview
        $student = $this->record->student;
        
        if ($student) {
            $data['student_name'] = $student->name;
            $data['grade_name'] = $student->grade?->grade_name ?? '';
            $data['classroom_name'] = $student->classroom?->name ?? '';
        }
        
        return $data;
    }
}
