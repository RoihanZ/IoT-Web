<?php

namespace App\Filament\Resources\ManagementDevices\Tables;

use App\Models\DeviceCommand;
use App\Models\FeedCatalog;
use App\Models\FeedRefillLog;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ManagementDevicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('10s') // Automatically refresh data every 10 seconds
            ->columns([
                TextColumn::make('name')
                    ->label('Device')
                    ->description(fn($record) => "S/N: {$record->serial_number}")
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pond.name')
                    ->label('Pond')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('feedCatalog.brand_name')
                    ->label('Feed Brand')
                    ->placeholder('Unassigned')
                    ->badge()
                    ->color('info')
                    ->searchable(),

                TextColumn::make('feed_level_percent')
                    ->label('Level')
                    ->formatStateUsing(function ($state, $record) {
                        $percentage = min(max(round((float) $state), 0), 100);

                        $hexColor = '#10b981';

                        if ($percentage <= 20) {
                            $hexColor = '#f43f5e';
                        } elseif ($percentage <= 50) {
                            $hexColor = '#f59e0b';
                        }

                        return view('filament.tables.columns.feed-progress', [
                            'percentage' => $percentage,
                            'hexColor' => $hexColor,
                            'brand' => $record->feedCatalog?->brand_name ?? 'No Feed',
                            'gram' => null,
                        ]);
                    })
                    ->html(),

                TextColumn::make('realtime_status')
                    ->label('Status')
                    ->badge()
                    ->getStateUsing(fn($record) => $record->realtime_status)
                    ->color(fn($state) => match ($state) {
                        'online' => 'success',
                        'offline' => 'danger',
                        'maintenance' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('latest_temperature')
                    ->label('Temp')
                    ->formatStateUsing(function ($state) {
                        if ($state === null || $state === '') {
                            return '-';
                        }
                        return number_format((float) $state, 2) . ' &deg;C';
                    })
                    ->html()
                    ->toggleable(),

                TextColumn::make('latest_ph')
                    ->label('pH')
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('latest_tds')
                    ->label('TDS')
                    ->suffix(' ppm')
                    ->placeholder('-')
                    ->toggleable()
                    ->sortable(),

                TextColumn::make('latest_turbidity')
                    ->label('Turbidity')
                    ->suffix(' NTU')
                    ->placeholder('-')
                    ->toggleable()
                    ->sortable(),

                TextColumn::make('last_seen')
                    ->label('Last Seen')
                    ->since()
                    ->placeholder('Never Online')
                    ->sortable(),

                TextColumn::make('firmware_version')
                    ->label('FW')
                    ->badge()
                    ->color('info')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('ip_address')
                    ->label('IP')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Action::make('refill_hopper')
                    ->label('Refill')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->visible(fn() => in_array(Auth::user()?->role, ['admin', 'owner']))
                    ->modalHeading('Refill Hopper')
                    ->modalDescription('Record the actual feed amount poured into the hopper. Warehouse stock will be deducted.')
                    ->schema([
                        Select::make('feed_catalog_id')
                            ->label('Feed Brand')
                            ->options(function () {
                                $user = Auth::user();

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
                            ->default(fn($record) => $record->feed_catalog_id)
                            ->searchable()
                            ->required(),

                        TextInput::make('amount_kg')
                            ->label('Amount Refilled')
                            ->numeric()
                            ->suffix('kg')
                            ->rules(['required', 'numeric', 'min:0.01'])
                            ->helperText('Enter the exact amount of feed poured into the hopper.')
                            ->required(),

                        TextInput::make('note')
                            ->label('Note')
                            ->placeholder('Optional')
                            ->maxLength(255),
                    ])
                    ->action(function (array $data, $record) {
                        $success = false;

                        DB::transaction(function () use ($data, $record, &$success) {
                            $user = Auth::user();

                            $feedQuery = FeedCatalog::query()
                                ->lockForUpdate();

                            if ($user->role === 'owner') {
                                $feedQuery->where('owner_id', $user->id);
                            }

                            if ($user->role === 'petani') {
                                $feedQuery->where('owner_id', $user->owner_id);
                            }

                            $feedCatalog = $feedQuery->findOrFail($data['feed_catalog_id']);

                            $amountKg = (float) $data['amount_kg'];
                            $stockBefore = (float) $feedCatalog->current_stock;

                            if ($stockBefore < $amountKg) {
                                Notification::make()
                                    ->title('Insufficient Stock')
                                    ->body("Warehouse stock is only {$stockBefore} kg.")
                                    ->danger()
                                    ->send();

                                return;
                            }

                            $stockAfter = $stockBefore - $amountKg;

                            $feedCatalog->update([
                                'current_stock' => $stockAfter,
                            ]);

                            $record->update([
                                'feed_catalog_id' => $feedCatalog->id,
                            ]);

                            FeedRefillLog::create([
                                'device_id' => $record->id,
                                'feed_catalog_id' => $feedCatalog->id,
                                'created_by' => Auth::id(),
                                'amount_kg' => $amountKg,
                                'stock_before_kg' => $stockBefore,
                                'stock_after_kg' => $stockAfter,
                                'note' => $data['note'] ?? null,
                            ]);

                            $success = true;
                        });

                        if (!$success) {
                            return;
                        }

                        Notification::make()
                            ->title('Refill Successful')
                            ->body('Warehouse stock deducted and refill log saved. Click Check Feed to update hopper level from JSN.')
                            ->success()
                            ->send();
                    }),

                Action::make('check_feed_level')
                    ->label('Check Feed')
                    ->icon('heroicon-o-scale')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Check Feed Level')
                    ->modalDescription('Send a command to ESP32 to read the JSN-SR04T sensor.')
                    ->action(function ($record) {
                        $isOnline
                            = $record->last_seen
                            && $record->last_seen->gt(now()->subSeconds(30));

                        $commandUuid = Str::uuid()->toString();

                        $topic
                            = 'arnmzSIKC/'
                            . $record->serial_number
                            . '/commands';

                        $payload = [
                            'command_uuid' => $commandUuid,
                            'source' => 'manual',
                            'action' => 'check_feed_level',
                        ];

                        DeviceCommand::create([
                            'device_id' => $record->id,
                            'command_uuid' => $commandUuid,
                            'action' => 'check_feed_level',
                            'source' => 'manual',
                            'payload' => $payload,
                            'status' => $isOnline ? 'pending' : 'failed',
                            'status_message' => $isOnline
                                ? 'Waiting device response'
                                : 'Device offline',
                        ]);

                        if (!$isOnline) {
                            Notification::make()
                                ->title('Device Offline')
                                ->body('Cannot check feed level because the device is offline.')
                                ->danger()
                                ->send();

                            return;
                        }

                        mqtt_publish(
                            $topic,
                            json_encode($payload)
                        );

                        Notification::make()
                            ->title('Command Sent')
                            ->body('Check feed level command sent to ESP32.')
                            ->success()
                            ->send();
                    }),

                EditAction::make()
                    ->label('Manage')
                    ->color('warning')
                    ->visible(fn($record) => Auth::user()?->role === 'admin'
                        || (
                            Auth::user()?->role === 'owner'
                            && $record->pond?->owner_id === Auth::id()
                        )),
            ]);
    }
}