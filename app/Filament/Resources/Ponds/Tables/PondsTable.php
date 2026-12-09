<?php

namespace App\Filament\Resources\Ponds\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;

class PondsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Pond Name')
                    ->searchable()
                    ->sortable(),

                // FISH COLUMN WITH MODAL ACTION
                TextColumn::make('fishProfile.name')
                    ->label('Fish')
                    ->badge()
                    ->color('info')
                    ->icon('heroicon-m-information-circle')
                    ->action(
                        Action::make('view_fish_detail')
                            ->modalHeading('Fish Profile Details')
                            ->modalSubmitAction(false)
                            ->modalWidth('lg')
                            ->infolist(
                                fn(Schema $schema, $record): Schema => $schema
                                ->schema([
                                    Section::make('Species Information')
                                        ->description('Biological data and feeding requirements.')
                                        ->schema([
                                            Grid::make(2)->schema([
                                                TextEntry::make('fishProfile.name')
                                                    ->label('Species Name')
                                                    ->weight('bold'),
                                                TextEntry::make('fishProfile.feeding_rate')
                                                    ->label('Feeding Rate')
                                                    ->suffix('% / Day'),
                                            ]),
                                        ]),

                                    Section::make('Ideal Environmental Parameters')
                                        ->description('Smart Aquaculture sensor tolerance limits.')
                                        ->schema([
                                            Grid::make(3)->schema([
                                                TextEntry::make('fishProfile.min_ph')
                                                    ->label('pH Range')
                                                    ->formatStateUsing(fn($record) => "{$record->fishProfile->min_ph} - {$record->fishProfile->max_ph}"),
                                                TextEntry::make('fishProfile.min_temp')
                                                    ->label('Ideal Temp')
                                                    ->formatStateUsing(fn($record) => "{$record->fishProfile->min_temp} - {$record->fishProfile->max_temp} °C"),
                                                TextEntry::make('fishProfile.max_turbidity')
                                                    ->label('Max. Turbidity')
                                                    ->suffix(' NTU'),
                                            ]),
                                        ]),
                                ])
                            )
                    ),

                TextColumn::make('current_mbw')
                    ->label('Fish Weight')
                    ->getStateUsing(fn($record) => $record->current_mbw . ' g/fish')
                    ->description(fn($record) => "Total Biomass: " . number_format(($record->seed_count * $record->current_mbw) / 1000, 2) . " kg")
                    ->badge()
                    ->color('primary'),

                TextColumn::make('stocking_density')
                    ->label('Stocking Density')
                    ->getStateUsing(fn($record) => $record->stocking_density . ' fish/m³')
                    ->description(fn($record) => "Total: {$record->seed_count} fish")
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'active' => 'success',
                        'maintenance' => 'warning',
                        'harvested' => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('owner.name')
                    ->label('Owner')
                    ->visible(fn() => auth()->user()->role === 'admin'),
            ])
            ->actions([
                EditAction::make()
                    ->visible(fn() => in_array(auth()->user()->role, ['admin', 'owner'])),
            ]);
    }
}