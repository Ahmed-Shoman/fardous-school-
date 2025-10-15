<?php

namespace App\Filament\Resources\StudentExitPermitResource\Pages;

use App\Filament\Resources\StudentExitPermitResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Filament\Actions;

class CreateStudentExitPermit extends CreateRecord
{
    protected static string $resource = StudentExitPermitResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }

    public function getTitle(): string
    {
        return 'إنشاء تصريح خروج جديد';
    }

    public function getHeading(): string
    {
        return 'إنشاء تصريح خروج جديد';
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'تم إنشاء تصريح الخروج بنجاح';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('حفظ وطباعة التصريح'),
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
        $url = route('student-exit-permit.save-print', $this->record->id);

        Notification::make()
            ->title('تم إنشاء تصريح الخروج بنجاح')
            ->body('سيتم فتح ملف PDF للطباعة')
            ->success()
            ->send();

        $this->js("window.open('{$url}', '_blank')");
    }
}
