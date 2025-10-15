<?php

namespace App\Filament\Resources\ProofOfRegistrationResource\Pages;

use App\Filament\Resources\ProofOfRegistrationResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Filament\Actions;

class CreateProofOfRegistration extends CreateRecord
{
    protected static string $resource = ProofOfRegistrationResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }

    public function getTitle(): string
    {
        return 'إنشاء إثبات قيد جديد';
    }

    public function getHeading(): string
    {
        return 'إنشاء إثبات قيد جديد';
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'تم إنشاء إثبات القيد بنجاح';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('حفظ وطباعة إثبات القيد'),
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
        $url = route('proof-registration.save-print', $this->record->id);

        Notification::make()
            ->title('تم إنشاء إثبات القيد بنجاح')
            ->body('سيتم فتح ملف PDF للطباعة')
            ->success()
            ->send();

        $this->js("window.open('{$url}', '_blank')");
    }
}
