<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    protected static ?string $title = 'عرض بيانات الطالب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('print_report')
                ->label('طباعة تقرير شامل')
                ->icon('heroicon-o-document-text')
                ->color('success')
                ->url(fn() => route('student.report', $this->record->id))
                ->openUrlInNewTab(),

            Actions\EditAction::make()
                ->label('تعديل'),

            Actions\DeleteAction::make()
                ->label('حذف'),
        ];
    }
    
    public function getRelationManagers(): array
    {
        return UserResource::getViewRelations();
    }
}
