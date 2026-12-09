<?php

namespace App\Filament\Resources\ManagementDevices\Pages;

use App\Filament\Resources\ManagementDevices\ManagementDeviceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListManagementDevices extends ListRecords
{
    protected static string $resource = ManagementDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
