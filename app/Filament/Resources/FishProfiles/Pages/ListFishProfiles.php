<?php

namespace App\Filament\Resources\FishProfiles\Pages;

use App\Filament\Resources\FishProfiles\FishProfileResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFishProfiles extends ListRecords
{
    protected static string $resource = FishProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Adding new profile')
                ->visible(fn() => auth()->user()?->role === 'admin'),
        ];
    }
}
