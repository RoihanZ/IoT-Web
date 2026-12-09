<?php

namespace App\Filament\Resources\FeedCatalogs\Pages;

use App\Filament\Resources\FeedCatalogs\FeedCatalogResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFeedCatalog extends CreateRecord
{
    protected static string $resource = FeedCatalogResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();

        if ($user->role === 'owner') {
            $data['owner_id'] = $user->id;
        }

        if ($user->role === 'petani') {
            $data['owner_id'] = $user->owner_id;
        }

        return $data;
    }
}
