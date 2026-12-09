<?php

namespace App\Filament\Resources\DeviceCommands\Pages;

use App\Filament\Resources\DeviceCommands\DeviceCommandResource;
use Filament\Resources\Pages\ListRecords;

class ListDeviceCommands extends ListRecords
{
    protected static string $resource
        = DeviceCommandResource::class;
}
