<?php

namespace App\Filament\Resources\AbsenceWarningResource\Pages;

use App\Filament\Resources\AbsenceWarningResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewAbsenceWarning extends ViewRecord
{
    protected static string $resource = AbsenceWarningResource::class;

    protected static ?string $title = 'عرض إنذار الغياب';

    protected function getHeaderActions(): array
    {
        return [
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

            Actions\DeleteAction::make()
                ->label('حذف'),
        ];
    }

    public function getTitle(): string
    {
        return 'عرض إنذار الغياب';
    }

    public function getHeading(): string
    {
        return 'تفاصيل إنذار الغياب';
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = $this->record->user;

        if ($user) {
            $data['student_name'] = $user->name;
            $data['stage_name'] = $user->grade?->stage?->stage_name ?? '';
            $data['grade_name'] = $user->grade?->grade_name ?? '';
            $data['birth_date_display'] = $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y') : '';
            $data['parent_name'] = $user->guardian_name ?? $user->father_name ?? '';
            $data['national_id_display'] = $user->national_id ?? '';
            $data['religion'] = $user->religion ?? 'مسلم';
        }

        return $data;
    }
}