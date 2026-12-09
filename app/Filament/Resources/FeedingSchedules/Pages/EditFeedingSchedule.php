<?php

namespace App\Filament\Resources\FeedingSchedules\Pages;

use App\Filament\Resources\FeedingSchedules\FeedingScheduleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFeedingSchedule extends EditRecord
{
    protected static string $resource = FeedingScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
