<?php

namespace App\Filament\Resources\FeedCatalogs\Pages;

use App\Filament\Resources\FeedCatalogs\FeedCatalogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFeedCatalogs extends ListRecords
{
    protected static string $resource = FeedCatalogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
