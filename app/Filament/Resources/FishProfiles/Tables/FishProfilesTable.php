<?php

namespace App\Filament\Resources\FishProfiles\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class FishProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Fish Species')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('feeding_rate')
                    ->label('Feeding Rate')
                    ->suffix('%')
                    ->sortable()
                    ->badge()
                    ->color('warning'),

                TextColumn::make('ph_range')
                    ->label('Ideal pH Range')
                    ->getStateUsing(fn($record) => "{$record->min_ph} - {$record->max_ph}")
                    ->badge()
                    ->color('success'),

                TextColumn::make('temp_range')
                    ->label('Ideal Temp')
                    // Menggunakan &deg;C + html() agar aman dari masalah encoding UTF-8
                    ->getStateUsing(fn($record) => "{$record->min_temp}&deg;C - {$record->max_temp}&deg;C")
                    ->html()
                    ->badge()
                    ->color('info'),

                TextColumn::make('turbidity_range')
                    ->label('Ideal Turbidity')
                    ->getStateUsing(fn($record) => "{$record->min_turbidity} - {$record->max_turbidity} NTU")
                    ->badge()
                    ->color('gray'),

                TextColumn::make('tds_range')
                    ->label('Ideal TDS')
                    ->getStateUsing(fn($record) => "{$record->min_tds} - {$record->max_tds} ppm")
                    ->badge()
                    ->color('primary'),

                TextColumn::make('ponds_count')
                    ->label('Used In')
                    ->counts('ponds')
                    ->suffix(' Ponds')
                    ->sortable(),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make()->visible(fn() => auth()->user()->role === 'admin'),
                DeleteAction::make()->visible(fn() => auth()->user()->role === 'admin'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn() => auth()->user()->role === 'admin'),
                ]),
            ]);
    }
}