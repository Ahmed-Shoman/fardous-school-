<?php

namespace App\Filament\Resources\HealthInsuranceLetterResource\Pages;

use App\Filament\Resources\HealthInsuranceLetterResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Filament\Actions;

class CreateHealthInsuranceLetter extends CreateRecord
{
    protected static string $resource = HealthInsuranceLetterResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        // Redirect to edit page so user can access PDF buttons
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }

    public function getTitle(): string
    {
        return 'إنشاء خطاب تأمين صحي جديد';
    }

    public function getHeading(): string
    {
        return 'إنشاء خطاب تأمين صحي جديد';
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'تم إنشاء الخطاب بنجاح';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('حفظ وطباعة الخطاب'),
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
        $url = route('health-insurance.save-print', $this->record->id);

        Notification::make()
            ->title('تم إنشاء الخطاب بنجاح')
            ->body('سيتم فتح ملف PDF للطباعة')
            ->success()
            ->send();

        $this->js("window.open('{$url}', '_blank')");
    }
}
