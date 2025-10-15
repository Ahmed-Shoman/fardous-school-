<?php

namespace App\Filament\Resources\ParentSummonResource\Pages;

use App\Filament\Resources\ParentSummonResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditParentSummon extends EditRecord
{
    protected static string $resource = ParentSummonResource::class;

    protected static ?string $title = 'تعديل استدعاء ولي الأمر';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('حذف الاستدعاء'),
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
                ->url(fn() => route('parent-summon.save-print', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_email')
                ->label('📧 ارسال ايميل')
                ->icon('heroicon-o-envelope')
                ->color('success')
                ->url(fn() => route('parent-summon.print-email', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_whatsapp')
                ->label('💬 ارسال واتساب')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('info')
                ->url(fn() => route('parent-summon.print-whatsapp', $this->record->id))
                ->openUrlInNewTab(),
        ];
    }

    public function getTitle(): string
    {
        return 'تعديل استدعاء ولي الأمر';
    }

    public function getHeading(): string
    {
        return 'تعديل بيانات استدعاء ولي الأمر';
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'تم حفظ التعديلات بنجاح';
    }
}
