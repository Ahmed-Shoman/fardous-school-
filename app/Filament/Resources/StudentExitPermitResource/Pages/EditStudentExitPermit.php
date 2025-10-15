<?php

namespace App\Filament\Resources\StudentExitPermitResource\Pages;

use App\Filament\Resources\StudentExitPermitResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStudentExitPermit extends EditRecord
{
    protected static string $resource = StudentExitPermitResource::class;

    protected static ?string $title = 'تعديل تصريح الخروج';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label(' حذف التصريح'),
        ];
    }

    public function getFormActions(): array
    {
        return [
            $this->getSaveFormAction(),
            $this->getCancelFormAction(),

            Actions\Action::make('open_saved_pdf')
                ->label(' فتح PDF المحفوظ')
                ->icon('heroicon-o-document')
                ->color('gray')
                ->visible(fn() => $this->record->hasSavedPdf())
                ->url(fn() => $this->record->getPdfUrl())
                ->openUrlInNewTab(),

            Actions\Action::make('print_pdf')
                ->label(' طباعة')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->url(fn() => route('student-exit-permit.save-print', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_email')
                ->label(' ارسال ايميل')
                ->icon('heroicon-o-envelope')
                ->color('success')
                ->url(fn() => route('student-exit-permit.print-email', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_whatsapp')
                ->label(' ارسال واتساب')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('info')
                ->url(fn() => route('student-exit-permit.print-whatsapp', $this->record->id))
                ->openUrlInNewTab(),
        ];
    }

    public function getTitle(): string
    {
        return 'تعديل تصريح الخروج';
    }

    public function getHeading(): string
    {
        return 'تعديل بيانات تصريح الخروج';
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'تم حفظ التعديلات بنجاح';
    }
}