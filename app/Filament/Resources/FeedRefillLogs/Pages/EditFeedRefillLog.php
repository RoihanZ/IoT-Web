<?php

namespace App\Filament\Resources\FeedRefillLogs\Pages;

use App\Filament\Resources\FeedRefillLogs\FeedRefillLogResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFeedRefillLog extends EditRecord
{
    protected static string $resource = FeedRefillLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
