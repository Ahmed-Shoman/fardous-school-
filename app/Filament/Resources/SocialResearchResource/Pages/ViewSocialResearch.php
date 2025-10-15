<?php

namespace App\Filament\Resources\SocialResearchResource\Pages;

use App\Filament\Resources\SocialResearchResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSocialResearch extends ViewRecord
{
    protected static string $resource = SocialResearchResource::class;

    protected static ?string $title = 'عرض البحث الاجتماعي';

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()->label('تعديل'),
            Actions\DeleteAction::make()->label('حذف'),
        ];
    }
}
