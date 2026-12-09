<?php

namespace App\Filament\Resources\FeedCatalogs\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Tabs;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Schemas\Components\Grid;

class FeedCatalogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('brand_name')
                    ->label('Brand & Type')
                    ->description(fn($record) => "Size: {$record->pellet_size} | Protein: {$record->protein_content}%")
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->color(fn($state) => $state === 'floating' ? 'success' : 'warning')
                    ->formatStateUsing(fn($state) => ucfirst($state)),

                TextColumn::make('price_per_kg')
                    ->label('Price/Kg')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('current_stock')
                    ->label('Stock')
                    ->suffix(' kg')
                    ->weight('bold')
                    ->color(fn($state) => $state <= 10 ? 'danger' : 'success')
                    ->sortable(),
            ])

            ->actions([
                Action::make('view_details')
                    ->label('View Feed')
                    ->icon('heroicon-m-shopping-bag')
                    ->color('info')
                    ->modalHeading('Feed Catalog Details')
                    ->modalSubmitAction(false)
                    ->infolist(
                        fn(Schema $schema): Schema => $schema
                            ->schema([
                                Tabs::make('FeedDetail')
                                    ->tabs([
                                        Tabs\Tab::make('Nutrition & Physical')
                                            ->icon('heroicon-m-academic-cap')
                                            ->schema([
                                                Grid::make(4)->schema([
                                                    TextEntry::make('brand_name')
                                                        ->label('Brand')
                                                        ->weight('bold'),

                                                    TextEntry::make('pellet_size')
                                                        ->label('Size')
                                                        ->suffix(' mm'),

                                                    TextEntry::make('protein_content')
                                                        ->label('Protein')
                                                        ->suffix(' %'),

                                                    TextEntry::make('type')
                                                        ->label('Type')
                                                        ->badge(),
                                                ]),
                                            ]),

                                        Tabs\Tab::make('Economy & Stock')
                                            ->icon('heroicon-m-banknotes')
                                            ->schema([
                                                Grid::make(2)->schema([
                                                    TextEntry::make('price_per_kg')
                                                        ->label('Price/Kg')
                                                        ->money('IDR'),

                                                    TextEntry::make('current_stock')
                                                        ->label('Remaining Stock')
                                                        ->suffix(' Kg')
                                                        ->color(fn($state) => $state <= 10 ? 'danger' : 'success')
                                                        ->weight('bold'),
                                                ]),
                                            ]),

                                        Tabs\Tab::make('Refill History')
                                            ->icon('heroicon-m-arrow-down-tray')
                                            ->schema([
                                                RepeatableEntry::make('feedRefillLogs')
                                                    ->label('Feed Transfers to Device')
                                                    ->schema([
                                                        Grid::make(4)->schema([
                                                            TextEntry::make('created_at')
                                                                ->label('Timestamp')
                                                                ->dateTime('d M Y H:i'),

                                                            TextEntry::make('device.name')
                                                                ->label('Device')
                                                                ->weight('bold'),

                                                            TextEntry::make('amount_kg')
                                                                ->label('Amount')
                                                                ->suffix(' kg'),

                                                            TextEntry::make('creator.name')
                                                                ->label('Refilled By')
                                                                ->placeholder('-'),
                                                        ]),

                                                        Grid::make(3)->schema([
                                                            TextEntry::make('stock_before_kg')
                                                                ->label('Stock Before')
                                                                ->suffix(' kg'),

                                                            TextEntry::make('stock_after_kg')
                                                                ->label('Stock After')
                                                                ->suffix(' kg'),

                                                            TextEntry::make('note')
                                                                ->label('Note')
                                                                ->placeholder('-'),
                                                        ]),
                                                    ])
                                                    ->columns(1)
                                                    ->contained()
                                                    ->placeholder('No refill history available.'),
                                            ]),
                                    ])
                                    ->columnSpanFull(),
                            ])
                    ),

                EditAction::make(),
                DeleteAction::make(),
            ])

            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}