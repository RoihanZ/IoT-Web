<?php

namespace App\Filament\Resources\ManagementDevices\Schemas;

use App\Models\FeedCatalog;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ManagementDeviceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Device Information')
                ->description('Primary device details and installation location.')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')
                            ->label('Device Name')
                            ->disabled(fn() => auth()->user()->role !== 'admin')
                            ->dehydrated(fn() => auth()->user()->role === 'admin')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('serial_number')
                            ->label('Serial Number')
                            ->readonly()
                            ->dehydrated(false),
                    ]),

                    Grid::make(2)->schema([
                        Select::make('pond_id')
                            ->label('Installed at Pond')
                            ->relationship(
                                name: 'pond',
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query) {
                                    $user = auth()->user();

                                    if ($user->role === 'admin') {
                                        return $query;
                                    }

                                    if ($user->role === 'owner') {
                                        return $query->where('owner_id', $user->id);
                                    }

                                    if ($user->role === 'petani') {
                                        return $query->where('owner_id', $user->owner_id);
                                    }

                                    return $query->where('id', 0);
                                }
                            )
                            ->searchable()
                            ->preload()
                            ->disabled(fn() => auth()->user()->role !== 'admin')
                            ->dehydrated(fn() => auth()->user()->role === 'admin')
                            ->required(),

                        Select::make('feed_catalog_id')
                            ->label('Active Feed Brand')
                            ->options(function () {
                                $user = auth()->user();

                                $query = FeedCatalog::query()
                                    ->orderBy('brand_name');

                                if ($user->role === 'owner') {
                                    $query->where('owner_id', $user->id);
                                }

                                if ($user->role === 'petani') {
                                    $query->where('owner_id', $user->owner_id);
                                }

                                return $query->pluck('brand_name', 'id');
                            })
                            ->searchable()
                            ->preload(),
                    ]),

                    Grid::make(2)->schema([
                        TextInput::make('firmware_version')
                            ->label('Firmware')
                            ->readonly()
                            ->dehydrated(false),

                        Select::make('status')
                            ->label('Device Status')
                            ->options(fn() => auth()->user()->role === 'admin'
                                ? [
                                    'online' => 'Online',
                                    'offline' => 'Offline',
                                    'maintenance' => 'Maintenance',
                                ]
                                : [
                                    'offline' => 'Normal',
                                    'maintenance' => 'Maintenance',
                                ])
                            ->default('offline'),
                    ]),
                ]),

            Section::make('Hopper Configuration')
                ->description('Capacity settings and feed level calibration.')
                ->schema([
                    Grid::make(3)->schema([
                        TextInput::make('hopper_capacity')
                            ->label('Hopper Capacity')
                            ->numeric()
                            ->default(2.0)
                            ->suffix('kg')
                            ->required(),

                        TextInput::make('hopper_full_distance_cm')
                            ->label('Full Distance')
                            ->numeric()
                            ->default(20)
                            ->suffix('cm')
                            ->required(),

                        TextInput::make('hopper_empty_distance_cm')
                            ->label('Empty Distance')
                            ->numeric()
                            ->default(100)
                            ->suffix('cm')
                            ->required(),
                    ]),

                    Grid::make(2)->schema([
                        TextInput::make('calibration_ph')
                            ->label('pH Calibration')
                            ->numeric()
                            ->default(7.0)
                            ->suffix('pH'),

                        TextInput::make('last_seen')
                            ->label('Last Online')
                            ->readonly()
                            ->dehydrated(false),
                    ]),
                ]),

            Section::make('Real-time Monitoring')
                ->description('Latest data received from device sensors.')
                ->schema([
                    Grid::make(3)->schema([
                        TextInput::make('feed_level_percent')
                            ->label('Feed Level')
                            ->numeric()
                            ->suffix('%')
                            ->readonly()
                            ->dehydrated(false),

                        TextInput::make('feed_level_distance_cm')
                            ->label('Sensor Distance')
                            ->numeric()
                            ->suffix('cm')
                            ->readonly()
                            ->dehydrated(false),

                        TextInput::make('latest_sensor_at')
                            ->label('Sensor Updated At')
                            ->readonly()
                            ->dehydrated(false),
                    ]),

                    Grid::make(4)->schema([
                        TextInput::make('latest_tds')
                            ->label('TDS')
                            ->suffix('ppm')
                            ->readonly()
                            ->dehydrated(false),

                        TextInput::make('latest_turbidity')
                            ->label('Turbidity')
                            ->suffix('NTU')
                            ->readonly()
                            ->dehydrated(false),

                        TextInput::make('latest_temperature')
                            ->label('Temperature')
                            ->suffix("\u{00B0}C")
                            ->readonly()
                            ->dehydrated(false),

                        TextInput::make('latest_ph')
                            ->label('pH')
                            ->readonly()
                            ->dehydrated(false),
                    ]),
                ])
                ->collapsible(),

            Section::make('Developer / MQTT')
                ->description('Technical device information. Admin only.')
                ->visible(fn() => auth()->user()->role === 'admin')
                ->collapsed()
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('mqtt_client_id')
                            ->label('MQTT Client ID')
                            ->readonly()
                            ->dehydrated(false),

                        TextInput::make('mqtt_topic_base')
                            ->label('MQTT Base Topic')
                            ->readonly()
                            ->dehydrated(false),
                    ]),

                    Grid::make(2)->schema([
                        TextInput::make('mac_address')
                            ->label('MAC Address')
                            ->readonly()
                            ->dehydrated(false),

                        TextInput::make('ip_address')
                            ->label('IP Address')
                            ->readonly()
                            ->dehydrated(false),
                    ]),

                    TextInput::make('token')
                        ->label('Device Token')
                        ->readonly()
                        ->dehydrated(false),
                ]),
        ]);
    }
}