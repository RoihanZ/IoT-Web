<?php

namespace App\Filament\Resources\SensorLogs\Pages;

use App\Filament\Resources\SensorLogs\SensorLogResource;
use Filament\Resources\Pages\ListRecords;

class ListSensorLogs extends ListRecords
{
    protected static string $resource = SensorLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
