<?php

namespace App\Filament\Resources\StudentExitPermitResource\Pages;

use App\Filament\Resources\StudentExitPermitResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStudentExitPermit extends ViewRecord
{
    protected static string $resource = StudentExitPermitResource::class;

    protected static ?string $title = 'عرض تصريح الخروج';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('open_saved_pdf')
                ->label('📄 فتح PDF المحفوظ')
                ->icon('heroicon-o-document')
                ->color('gray')
                ->visible(fn() => $this->record->hasSavedPdf())
                ->url(fn() => $this->record->getPdfUrl())
                ->openUrlInNewTab(),

            Actions\Action::make('print_pdf')
                ->label('🖨 طباعة')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->url(fn() => route('student-exit-permit.save-print', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_email')
                ->label('📧 ارسال ايميل')
                ->icon('heroicon-o-envelope')
                ->color('success')
                ->url(fn() => route('student-exit-permit.print-email', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_whatsapp')
                ->label('💬 ارسال واتساب')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('info')
                ->url(fn() => route('student-exit-permit.print-whatsapp', $this->record->id))
                ->openUrlInNewTab(),

            Actions\DeleteAction::make()
                ->label('🗑 حذف'),
        ];
    }

    public function getTitle(): string
    {
        return 'عرض تصريح الخروج';
    }

    public function getHeading(): string
    {
        return 'تفاصيل تصريح الخروج';
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = $this->record->user;

        if ($user) {
            $data['student_name'] = $user->name;
            $data['grade_name'] = $user->grade?->grade_name ?? '';
            $data['classroom_name'] = $user->classroom?->name ?? '';
        }

        return $data;
    }
}
