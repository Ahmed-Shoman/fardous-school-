<?php

namespace App\Filament\Resources\SocialResearchResource\Pages;

use App\Filament\Resources\SocialResearchResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSocialResearch extends EditRecord
{
    protected static string $resource = SocialResearchResource::class;

    protected static ?string $title = 'تعديل البحث الاجتماعي';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
