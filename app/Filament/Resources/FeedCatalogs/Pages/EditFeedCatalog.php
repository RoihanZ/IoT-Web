<?php

namespace App\Filament\Resources\FeedCatalogs\Pages;

use App\Filament\Resources\FeedCatalogs\FeedCatalogResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFeedCatalog extends EditRecord
{
    protected static string $resource = FeedCatalogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
