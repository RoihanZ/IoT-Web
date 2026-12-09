<?php

namespace App\Filament\Resources\DeviceCommands\Tables;

use Filament\Tables\Table;
use Filament\Tables;

class DeviceCommandsTable
{
    public static function configure(
        Table $table
    ): Table {
        return $table
            ->columns([

                // =====================================
                // DEVICE
                // =====================================

                Tables\Columns\TextColumn::make('device.name')
                    ->label('Device')
                    ->searchable()
                    ->sortable(),

                // =====================================
                // ACTION
                // =====================================

                Tables\Columns\TextColumn::make('action')
                    ->label('Action')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'feed' => 'success',
                        'reboot' => 'warning',
                        'error' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                // =====================================
                // SOURCE
                // =====================================

                Tables\Columns\TextColumn::make('source')
                    ->label('Source')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'manual' => 'success',
                        'schedule' => 'warning',
                        'fuzzy' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                // =====================================
                // STATUS
                // =====================================

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'pending' => 'warning',
                        'received' => 'info',
                        'completed' => 'success',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                // =====================================
                // MESSAGE
                // =====================================

                Tables\Columns\TextColumn::make('status_message')
                    ->label('Message')
                    ->searchable()
                    ->wrap(),

                // =====================================
                // PAYLOAD
                // =====================================

                Tables\Columns\TextColumn::make('payload')
                    ->label('Payload')
                    ->formatStateUsing(
                        fn ($state) => $state
                            ? json_encode($state, JSON_PRETTY_PRINT)
                            : '-'
                    )
                    ->wrap()
                    ->limit(40),

                // =====================================
                // CREATED
                // =====================================

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->paginated([
                10,
                25,
                50,
            ]);
    }
}