<?php

namespace App\Filament\Resources\FeedingSchedules\Pages;

use App\Filament\Resources\FeedingSchedules\FeedingScheduleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFeedingSchedule extends CreateRecord
{
    protected static string $resource = FeedingScheduleResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}
