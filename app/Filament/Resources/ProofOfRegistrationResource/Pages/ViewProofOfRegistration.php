<?php

namespace App\Filament\Resources\ProofOfRegistrationResource\Pages;

use App\Filament\Resources\ProofOfRegistrationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewProofOfRegistration extends ViewRecord
{
    protected static string $resource = ProofOfRegistrationResource::class;

    protected static ?string $title = 'عرض إثبات القيد';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('open_saved_pdf')
                ->label(' فتح PDF المحفوظ')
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
                ->label(' ارسال ايميل')
                ->icon('heroicon-o-envelope')
                ->color('success')
                ->url(fn() => route('proof-registration.print-email', $this->record->id))
                ->openUrlInNewTab(),

            Actions\Action::make('print_and_whatsapp')
                ->label(' ارسال واتساب')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('info')
                ->url(fn() => route('proof-registration.print-whatsapp', $this->record->id))
                ->openUrlInNewTab(),

            Actions\DeleteAction::make()
                ->label('🗑 حذف'),
        ];
    }

    public function getTitle(): string
    {
        return 'عرض إفادة القيد';
    }

    public function getHeading(): string
    {
        return 'تفاصيل إفادة القيد';
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = $this->record->user;

        if ($user) {
            $data['student_name'] = $user->name;
            $data['grade_name'] = $user->grade?->grade_name ?? '';
            $data['birth_date_display'] = $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y') : '';
            $data['national_id_display'] = $user->national_id ?? '';
        }

        return $data;
    }
}