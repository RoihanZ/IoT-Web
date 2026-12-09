<?php

namespace App\Filament\Resources\FishProfiles\Pages;

use App\Filament\Resources\FishProfiles\FishProfileResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFishProfile extends CreateRecord
{
    protected static string $resource = FishProfileResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}
