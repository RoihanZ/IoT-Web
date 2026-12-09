<?php

namespace App\Filament\Resources\FeedRefillLogs\Pages;

use App\Filament\Resources\FeedRefillLogs\FeedRefillLogResource;
use Filament\Resources\Pages\ListRecords;

class ListFeedRefillLogs extends ListRecords
{
    protected static string $resource
        = FeedRefillLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
