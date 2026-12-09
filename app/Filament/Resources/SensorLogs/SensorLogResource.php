<?php

namespace App\Filament\Resources\SensorLogs;

use App\Filament\Resources\SensorLogs\Pages\ListSensorLogs;
use App\Filament\Resources\SensorLogs\Tables\SensorLogsTable;
use App\Models\SensorLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class SensorLogResource extends Resource
{
    protected static ?string $model = SensorLog::class;

    protected static \BackedEnum|string|null $navigationIcon
        = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel
        = 'Sensor Logs';

    protected static ?int $navigationSort
        = 3;

    public static function table(Table $table): Table
    {
        return SensorLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSensorLogs::route('/'),
        ];
    }
}
