<?php

namespace App\Filament\Resources\ManagementDevices\Pages;

use App\Filament\Resources\ManagementDevices\ManagementDeviceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditManagementDevice extends EditRecord
{
    protected static string $resource = ManagementDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
