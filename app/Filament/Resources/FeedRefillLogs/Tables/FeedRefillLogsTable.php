<?php

namespace App\Filament\Resources\FeedRefillLogs\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class FeedRefillLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Timestamp')
                    ->dateTime('d M Y H:i:s')
                    ->sortable(),

                TextColumn::make('device.name')
                    ->label('Device')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('feedCatalog.brand_name')
                    ->label('Feed Brand')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('amount_kg')
                    ->label('Refill Amount')
                    ->suffix(' kg')
                    ->sortable(),

                TextColumn::make('stock_before_kg')
                    ->label('Stock Before')
                    ->suffix(' kg')
                    ->sortable(),

                TextColumn::make('stock_after_kg')
                    ->label('Stock After')
                    ->suffix(' kg')
                    ->sortable(),

                TextColumn::make('creator.name')
                    ->label('Refilled By')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('note')
                    ->label('Note')
                    ->placeholder('-')
                    ->limit(40),
            ])
            ->defaultSort('created_at', 'desc');
    }
}