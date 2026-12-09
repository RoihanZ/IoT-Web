<?php

namespace App\Filament\Resources\ManagementDevices\Pages;

use App\Filament\Resources\ManagementDevices\ManagementDeviceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateManagementDevice extends CreateRecord
{
    protected static string $resource = ManagementDeviceResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
