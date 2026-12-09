<?php

namespace App\Filament\Resources\FeedingSchedules\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Tabs;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;

class FeedingSchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('device.name')
                    ->label('Device & Location')
                    ->placeholder('No Device')
                    ->description(function ($record) {
                        $device = $record->device;
                        if (!$device) return "SN: - | Pond: -";
                        
                        $sn = $device->serial_number ?? '-';
                        $pondName = $device->pond->name ?? '-';
                        
                        return "SN: {$sn} | Pond: {$pondName}";
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('feed_time')
                    ->label('Schedule')
                    ->time('H:i')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('amount_gram')
                    ->label('Portion (Grams)')
                    ->suffix(' g')
                    ->weight('bold')
                    ->color('primary'),

                IconColumn::make('is_fuzzy_enabled')
                    ->label('Fuzzy Logic')
                    ->boolean()
                    ->trueIcon('heroicon-o-cpu-chip'),

                IconColumn::make('is_active')
                    ->label('Active Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
            ])
            ->actions([
                Action::make('view_relation')
                    ->label('Details')
                    ->icon('heroicon-m-magnifying-glass')
                    ->color('info')
                    ->modalHeading('Smart Aquaculture Details')
                    ->modalSubmitAction(false)
                    ->infolist(
                        fn(Schema $schema): Schema => $schema
                        ->schema([
                            Tabs::make('DetailTree')
                                ->tabs([
                                    Tabs\Tab::make('Device & Pond')
                                        ->icon('heroicon-m-server')
                                        ->schema([
                                            Section::make('Device Identity')
                                                ->schema([
                                                    Grid::make(3)->schema([
                                                        TextEntry::make('device.name')
                                                            ->label('Device Name')
                                                            ->placeholder('-'),
                                                        TextEntry::make('device.serial_number')
                                                            ->label('S/N')
                                                            ->fontFamily('mono')
                                                            ->placeholder('-'),
                                                        TextEntry::make('device.realtime_status')
                                                            ->label('Device Status')
                                                            ->badge()
                                                            ->placeholder('-')
                                                            ->color(fn($state) => match ($state) {
                                                                'online' => 'success',
                                                                'offline' => 'danger',
                                                                'maintenance' => 'warning',
                                                                default => 'gray',
                                                            }),
                                                    ]),
                                                ]),
                                            Section::make('Pond Condition (Live)')
                                                ->schema([
                                                    Grid::make(3)->schema([
                                                        TextEntry::make('device.pond.name')
                                                            ->label('Pond Name')
                                                            ->placeholder('-'),
                                                        TextEntry::make('device.pond.seed_count')
                                                            ->label('Population')
                                                            ->suffix(' Fish')
                                                            ->placeholder('-'),
                                                        TextEntry::make('device.pond.current_mbw')
                                                            ->label('Avg. Weight')
                                                            ->suffix(' g/fish')
                                                            ->placeholder('-'),
                                                    ]),
                                                ]),
                                        ]),

                                    Tabs\Tab::make('Fish Profile')
                                        ->icon('heroicon-m-beaker')
                                        ->schema([
                                            Grid::make(2)->schema([
                                                TextEntry::make('device.pond.fishProfile.name')
                                                    ->label('Fish Species')
                                                    ->weight('bold')
                                                    ->placeholder('-'),
                                                TextEntry::make('device.pond.fishProfile.feeding_rate')
                                                    ->label('Feeding Rate')
                                                    ->suffix('%')
                                                    ->placeholder('-'),
                                                TextEntry::make('ideal_params')
                                                    ->label('Ideal Parameters')
                                                    ->getStateUsing(function ($record) {
                                                        $profile = $record->device?->pond?->fishProfile;
                                                        if (!$profile) return "Ideal Parameters: -";
                                                        
                                                        return "pH: {$profile->min_ph}-{$profile->max_ph} | Temp: {$profile->min_temp}-{$profile->max_temp}°C";
                                                    }),
                                            ]),
                                        ]),
                                ])->columnSpanFull(),
                        ])
                    ),
                EditAction::make(),
            ]);
    }
}