<?php

namespace App\Filament\Resources\ProofOfRegistrationResource\Pages;

use App\Filament\Resources\ProofOfRegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProofOfRegistration extends EditRecord
{
    protected static string $resource = ProofOfRegistrationResource::class;

    protected static ?string $title = 'تعديل إثبات القيد';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('🗑 حذف إثبات القيد'),
        ];
    }

    public function getFormActions(): array
    {
        return [
            $this->getSaveFormAction(),
            $this->getCancelFormAction(),
            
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
                ->url(fn() => route('proof-registration.save-print', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_email')
                ->label('📧 ارسال ايميل')
                ->icon('heroicon-o-envelope')
                ->color('success')
                ->url(fn() => route('proof-registration.print-email', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_whatsapp')
                ->label('💬 ارسال واتساب')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('info')
                ->url(fn() => route('proof-registration.print-whatsapp', $this->record->id))
                ->openUrlInNewTab(),
        ];
    }

    public function getTitle(): string
    {
        return 'تعديل إثبات القيد';
    }

    public function getHeading(): string
    {
        return 'تعديل بيانات إثبات القيد';
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'تم حفظ التعديلات بنجاح';
    }
}
