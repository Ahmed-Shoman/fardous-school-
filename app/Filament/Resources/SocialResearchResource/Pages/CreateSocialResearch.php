<?php

namespace App\Filament\Resources\SocialResearchResource\Pages;

use App\Filament\Resources\SocialResearchResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSocialResearch extends CreateRecord
{
    protected static string $resource = SocialResearchResource::class;

    protected static ?string $title = 'إضافة بحث اجتماعي';
}
