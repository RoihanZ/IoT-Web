<?php

namespace App\Filament\Resources\FishProfiles\Pages;

use App\Filament\Resources\FishProfiles\FishProfileResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFishProfile extends EditRecord
{
    protected static string $resource = FishProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
