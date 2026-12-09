<?php

namespace App\Filament\Resources\SensorLogs\Tables;

use Filament\Tables;
use Filament\Tables\Table;

class SensorLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Timestamp')
                    ->dateTime('d M Y H:i:s')
                    ->sortable(),

                Tables\Columns\TextColumn::make('device.name')
                    ->label('Device')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sensor')
                    ->label('Sensor')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'feed_level' => 'success',
                        'temperature' => 'info',
                        'ph' => 'warning',
                        'tds' => 'gray',
                        'turbidity' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('feed_level_percent')
                    ->label('Feed Level')
                    ->suffix('%')
                    ->placeholder('-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('feed_level_distance_cm')
                    ->label('Distance')
                    ->suffix(' cm')
                    ->placeholder('-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('temperature')
                    ->label('Temperature')
                    ->suffix(' °C')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('ph')
                    ->label('pH')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('tds')
                    ->label('TDS')
                    ->suffix(' ppm')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('turbidity')
                    ->label('Turbidity')
                    ->suffix(' NTU')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('payload')
                    ->label('Payload')
                    ->formatStateUsing(
                        fn($state) => $state
                            ? json_encode($state, JSON_PRETTY_PRINT)
                            : '-'
                    )
                    ->limit(50)
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([
                10,
                25,
                50,
            ]);
    }
}