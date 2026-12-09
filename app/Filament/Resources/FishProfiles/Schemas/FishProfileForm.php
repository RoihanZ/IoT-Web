<?php

namespace App\Filament\Resources\FishProfiles\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;

class FishProfileForm
{
    public static function configure($form)
    {
        return $form->schema([
            Section::make('Fish Information')
                ->description('Name of the cultivated fish species.')
                ->schema([
                    TextInput::make('name')
                        ->label('Fish Name')
                        ->placeholder('e.g. Biofloc Tilapia')
                        ->required()
                        ->unique(ignoreRecord: true),

                    TextInput::make('feeding_rate')
                        ->label('Feeding Rate (%)')
                        ->numeric()
                        ->default(3.0)
                        ->suffix('%')
                        ->helperText('Daily feeding percentage based on total fish body weight.')
                        ->required(),
                ]),

            Section::make('Sensor Thresholds (4-Parameter Fuzzy Logic)')
                ->description('Specify lower (min) and upper (max) water condition limits for the 256 Fuzzy Rule calculations.')
                ->schema([
                    Grid::make(2)->schema([
                        // --- PARAMETER 1: pH ---
                        TextInput::make('min_ph')
                            ->label('Min pH')
                            ->numeric()
                            ->default(6.5)
                            ->step(0.1)
                            ->required(),
                        TextInput::make('max_ph')
                            ->label('Max pH')
                            ->numeric()
                            ->default(8.5)
                            ->step(0.1)
                            ->required(),

                        // --- PARAMETER 2: TEMPERATURE ---
                        TextInput::make('min_temp')
                            ->label('Min Temperature (°C)')
                            ->numeric()
                            ->default(25)
                            ->suffix(' °C')
                            ->required(),
                        TextInput::make('max_temp')
                            ->label('Max Temperature (°C)')
                            ->numeric()
                            ->default(32)
                            ->suffix(' °C')
                            ->required(),

                        // --- PARAMETER 3: TURBIDITY ---
                        TextInput::make('min_turbidity')
                            ->label('Min Turbidity (NTU)')
                            ->numeric()
                            ->default(0)
                            ->suffix('NTU')
                            ->helperText('Lower threshold for clear water conditions.')
                            ->required(),
                        TextInput::make('max_turbidity')
                            ->label('Max Turbidity (NTU)')
                            ->numeric()
                            ->default(25)
                            ->suffix('NTU')
                            ->helperText('Upper threshold before water is considered highly turbid.')
                            ->required(),

                        // --- PARAMETER 4: TDS (Total Dissolved Solids) ---
                        TextInput::make('min_tds')
                            ->label('Min TDS (ppm)')
                            ->numeric()
                            ->default(300)
                            ->suffix('ppm')
                            ->helperText('Lower limit for ideal total dissolved solids.')
                            ->required(),
                        TextInput::make('max_tds')
                            ->label('Max TDS (ppm)')
                            ->numeric()
                            ->default(600)
                            ->suffix('ppm')
                            ->helperText('Upper limit before dissolved solids become harmful.')
                            ->required(),
                    ]),
                ]),
        ]);
    }
}