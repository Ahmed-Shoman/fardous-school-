<?php

namespace App\Filament\Resources\AbsenceWarningResource\Pages;

use App\Filament\Resources\AbsenceWarningResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAbsenceWarning extends EditRecord
{
    protected static string $resource = AbsenceWarningResource::class;

    protected static ?string $title = 'تعديل إنذار الغياب';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('حذف الإنذار'),
        ];
    }

    public function getFormActions(): array
    {
        return [
            $this->getSaveFormAction(),
            $this->getCancelFormAction(),
            
            Actions\Action::make('open_saved_pdf')
                ->label('فتح PDF المحفوظ')
                ->icon('heroicon-o-document')
                ->color('gray')
                ->visible(fn() => $this->record->hasSavedPdf())
                ->url(fn() => $this->record->getPdfUrl())
                ->openUrlInNewTab(),

            Actions\Action::make('print_pdf')
                ->label('طباعة')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->url(fn() => route('absence-warning.save-print', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_email')
                ->label('ارسال ايميل')
                ->icon('heroicon-o-envelope')
                ->color('success')
                ->url(fn() => route('absence-warning.print-email', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_whatsapp')
                ->label('ارسال واتساب')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('info')
                ->url(fn() => route('absence-warning.print-whatsapp', $this->record->id))
                ->openUrlInNewTab(),
        ];
    }

    public function getTitle(): string
    {
        return 'تعديل إنذار الغياب';
    }

    public function getHeading(): string
    {
        return 'تعديل بيانات إنذار الغياب';
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'تم حفظ التعديلات بنجاح';
    }
}
