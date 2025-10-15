<?php

namespace App\Filament\Resources\AbsenceWarningResource\Pages;

use App\Filament\Resources\AbsenceWarningResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Filament\Actions;

class CreateAbsenceWarning extends CreateRecord
{
    protected static string $resource = AbsenceWarningResource::class;

    protected static ?string $title = 'إنشاء إنذار غياب';

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        // Redirect to edit page so user can access PDF buttons
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }

    public function getTitle(): string
    {
        return 'إنشاء إنذار غياب جديد';
    }

    public function getHeading(): string
    {
        return 'إنشاء إنذار غياب جديد';
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'تم إنشاء الإنذار بنجاح';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('حفظ وطباعة الإنذار'),
            $this->getCancelFormAction()
                ->label('إلغاء'),
        ];
    }

    public function getCreateAnotherFormAction(): \Filament\Actions\Action
    {
        return parent::getCreateAnotherFormAction()
            ->hidden();
    }

    protected function afterCreate(): void
    {
        $url = route('absence-warning.save-print', $this->record->id);

        Notification::make()
            ->title('تم إنشاء الإنذار بنجاح')
            ->body('سيتم فتح ملف PDF للطباعة')
            ->success()
            ->send();

        $this->js("window.open('{$url}', '_blank')");
    }
}
