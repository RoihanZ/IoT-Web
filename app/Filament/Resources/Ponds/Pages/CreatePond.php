<?php

namespace App\Filament\Resources\Ponds\Pages;

use App\Filament\Resources\Ponds\PondResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePond extends CreateRecord
{
    protected static string $resource = PondResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
