<?php

namespace App\Filament\Resources\Ponds\Pages;

use App\Filament\Resources\Ponds\PondResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPond extends EditRecord
{
    protected static string $resource = PondResource::class;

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
