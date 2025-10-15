<?php

namespace App\Filament\Resources\HealthInsuranceLetterResource\Pages;

use App\Filament\Resources\HealthInsuranceLetterResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHealthInsuranceLetter extends EditRecord
{
    protected static string $resource = HealthInsuranceLetterResource::class;

    protected static ?string $title = 'تعديل خطاب التأمين الصحي';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('🗑 حذف الخطاب'),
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
                ->url(fn() => route('health-insurance.save-print', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_email')
                ->label('📧 ارسال ايميل')
                ->icon('heroicon-o-envelope')
                ->color('success')
                ->url(fn() => route('health-insurance.print-email', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_whatsapp')
                ->label('💬 ارسال واتساب')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('info')
                ->url(fn() => route('health-insurance.print-whatsapp', $this->record->id))
                ->openUrlInNewTab(),
        ];
    }

    public function getTitle(): string
    {
        return 'تعديل خطاب التأمين الصحي';
    }

    public function getHeading(): string
    {
        return 'تعديل بيانات خطاب التأمين الصحي';
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'تم حفظ التعديلات بنجاح';
    }
}
