<?php

namespace App\Filament\Resources\FeedCatalogs\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;

class FeedCatalogForm
{
    public static function configure($form)
    {
        return $form->schema([
            Section::make('Feed Identity')
                ->description('Basic information regarding brand and fish feed type.')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('brand_name')
                            ->label('Feed Brand')
                            ->placeholder('e.g. Hi-Pro-Vite 781')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('product_code')
                            ->label('Product Code / SKU')
                            ->placeholder('e.g. HPV-781-1')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                    ]),

                    Grid::make(3)->schema([
                        Select::make('type')
                            ->label('Feed Type')
                            ->options([
                                'floating' => 'Floating',
                                'sinking' => 'Sinking',
                            ])
                            ->required(),

                        TextInput::make('pellet_size')
                            ->label('Pellet Size')
                            ->placeholder('e.g. 1.0 - 2.0 mm or 3.0 mm')
                            ->maxLength(50)
                            ->required(),

                        TextInput::make('protein_content')
                            ->label('Protein Content')
                            ->numeric()
                            ->suffix('%'),
                    ]),
                ]),

            Section::make('Stock Management & Pricing')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('price_per_kg')
                            ->label('Price per Kg')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        TextInput::make('current_stock')
                            ->label('Current Stock (Kg)')
                            ->numeric()
                            ->suffix('kg')
                            ->default(0)
                            ->helperText('Amount of feed available in the warehouse.'),
                    ]),
                ]),
        ]);
    }
}