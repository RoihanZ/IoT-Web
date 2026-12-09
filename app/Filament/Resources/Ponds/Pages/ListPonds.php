<?php

namespace App\Filament\Resources\Ponds\Pages;

use App\Filament\Resources\Ponds\PondResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPonds extends ListRecords
{
    protected static string $resource = PondResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
