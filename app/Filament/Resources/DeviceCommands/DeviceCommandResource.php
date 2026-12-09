<?php

namespace App\Filament\Resources\DeviceCommands;

use App\Filament\Resources\DeviceCommands\Pages\ListDeviceCommands;
use App\Filament\Resources\DeviceCommands\Schemas\DeviceCommandForm;
use App\Filament\Resources\DeviceCommands\Tables\DeviceCommandsTable;
use App\Models\DeviceCommand;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DeviceCommandResource extends Resource
{
    protected static ?string $model
        = DeviceCommand::class;

    protected static \BackedEnum|string|null $navigationIcon
        = 'heroicon-o-command-line';

    protected static ?string $navigationLabel
        = 'Device Commands';

    protected static ?int $navigationSort
        = 4;

    // =====================================
    // FORM
    // =====================================

    public static function form(
        Schema $schema
    ): Schema {
        return DeviceCommandForm::configure(
            $schema
        );
    }

    // =====================================
    // TABLE
    // =====================================

    public static function table(
        Table $table
    ): Table {
        return DeviceCommandsTable::configure(
            $table
        );
    }

    // =====================================
    // SECURITY
    // =====================================

    public static function getEloquentQuery(): Builder
    {
        $user
            = auth()->user();

        $query
            = parent::getEloquentQuery();

        // =====================================
        // ADMIN
        // =====================================

        if ($user->role === 'admin') {
            return $query;
        }

        // =====================================
        // OWNER
        // =====================================

        if ($user->role === 'owner') {
            return $query->whereHas(
                'device.pond',
                function ($q) use ($user) {
                    $q->where(
                        'owner_id',
                        $user->id
                    );
                }
            );
        }

        // =====================================
        // PETANI
        // =====================================

        if ($user->role === 'petani') {
            return $query->whereHas(
                'device.pond',
                function ($q) use ($user) {
                    $q->where(
                        'owner_id',
                        $user->owner_id
                    );
                }
            );
        }

        return $query;
    }

    // =====================================
    // PAGES
    // =====================================

    public static function getPages(): array
    {
        return [

            'index'
                => ListDeviceCommands::route('/'),
        ];
    }
}
