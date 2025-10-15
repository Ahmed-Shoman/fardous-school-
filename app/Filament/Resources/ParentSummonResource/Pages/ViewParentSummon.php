<?php

namespace App\Filament\Resources\ParentSummonResource\Pages;

use App\Filament\Resources\ParentSummonResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewParentSummon extends ViewRecord
{
    protected static string $resource = ParentSummonResource::class;

    protected static ?string $title = 'عرض استدعاء ولي الأمر';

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

            Actions\DeleteAction::make()
                ->label('🗑 حذف'),
        ];
    }

    public function getTitle(): string
    {
        return 'عرض استدعاء ولي الأمر';
    }

    public function getHeading(): string
    {
        return 'تفاصيل استدعاء ولي الأمر';
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = $this->record->user;

        if ($user) {
            $data['student_name'] = $user->name;
            $data['grade_name'] = $user->grade?->grade_name ?? '';
            $data['classroom_name'] = $user->classroom?->name ?? '';
            $data['parent_name_display'] = $this->record->parent_name ?? '';
        }

        return $data;
    }
}
