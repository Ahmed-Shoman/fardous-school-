<?php

namespace App\Filament\Resources\ParentSummonResource\Pages;

use App\Filament\Resources\ParentSummonResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Filament\Actions;

class CreateParentSummon extends CreateRecord
{
    protected static string $resource = ParentSummonResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }

    public function getTitle(): string
    {
        return 'إنشاء استدعاء ولي أمر جديد';
    }

    public function getHeading(): string
    {
        return 'إنشاء استدعاء ولي أمر جديد';
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'تم إنشاء الاستدعاء بنجاح';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('حفظ وطباعة الاستدعاء'),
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
        $url = route('parent-summon.save-print', $this->record->id);

        Notification::make()
            ->title('تم إنشاء الاستدعاء بنجاح')
            ->body('سيتم فتح ملف PDF للطباعة')
            ->success()
            ->send();

        $this->js("window.open('{$url}', '_blank')");
    }
}
