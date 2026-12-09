<?php

namespace App\Filament\Resources\FeedingSchedules\Pages;

use App\Filament\Resources\FeedingSchedules\FeedingScheduleResource;
use App\Models\DeviceCommand;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ListFeedingSchedules extends ListRecords
{
    protected static string $resource = FeedingScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),

            Actions\Action::make('feed_now')
                ->label('Feed Now')
                ->icon('heroicon-m-paper-airplane')
                ->color('success')
                ->modalHeading('Manual Feeding')
                ->modalDescription('Send real-time feeding command to ESP32.')
                ->form([
                    Select::make('device_id')
                        ->label('Select Device')
                        ->options(function () {
                            $user = auth()->user();
                            
                            $devices = DB::table('management_devices')
                                ->leftJoin('ponds', 'management_devices.pond_id', '=', 'ponds.id')
                                ->select('management_devices.id', 'management_devices.name as device_name', 'ponds.name as pond_name');

                            if ($user->role === 'owner') {
                                $devices->where('ponds.owner_id', $user->id);
                            } elseif ($user->role === 'petani') {
                                $devices->where('ponds.owner_id', $user->owner_id);
                            } elseif ($user->role !== 'admin') {
                                $devices->where('management_devices.id', 0);
                            }

                            return $devices->get()->mapWithKeys(function ($item) {
                                $pondName = $item->pond_name ?? 'No Pond';
                                return [
                                    $item->id => "{$item->device_name} - {$pondName}"
                                ];
                            })->toArray();
                        })
                        ->searchable()
                        ->required(),

                    TextInput::make('target_gram')
                        ->label('Feed Amount')
                        ->numeric()
                        ->suffix('g')
                        ->minValue(1)
                        ->required(),
                ])
                ->action(function (array $data) {
                    $user = auth()->user();
                    
                    $device = DB::table('management_devices')
                        ->leftJoin('ponds', 'management_devices.pond_id', '=', 'ponds.id')
                        ->select('management_devices.id', 'management_devices.serial_number', 'management_devices.last_seen', 'ponds.owner_id')
                        ->where('management_devices.id', $data['device_id'])
                        ->first();

                    if (!$device) {
                        Notification::make()
                            ->title('Device Not Found')
                            ->body('Device is not available or does not belong to this account.')
                            ->danger()
                            ->send();
                        return;
                    }

                    if ($user->role === 'owner' && $device->owner_id !== $user->id) {
                        return;
                    } elseif ($user->role === 'petani' && $device->owner_id !== $user->owner_id) {
                        return;
                    }

                    $isOnline = false;
                    if ($device->last_seen) {
                        $lastSeenTimestamp = strtotime($device->last_seen);
                        $isOnline = (time() - $lastSeenTimestamp) <= 30;
                    }

                    $commandUuid = Str::uuid()->toString();
                    $topic = 'arnmzSIKC/' . $device->serial_number . '/commands';

                    $payload = [
                        'command_uuid' => $commandUuid,
                        'source' => 'manual',
                        'action' => 'feed',
                        'target_gram' => (float) $data['target_gram'],
                    ];

                    // Save command status as pending
                    DeviceCommand::create([
                        'device_id' => $device->id,
                        'command_uuid' => $commandUuid,
                        'action' => 'feed',
                        'source' => 'manual',
                        'payload' => $payload,
                        'status' => 'pending',
                        'status_message' => 'Waiting Node.js bridge dispatch response',
                    ]);

                    // Attempt MQTT publish safely
                    try {
                        if (function_exists('mqtt_publish')) {
                            mqtt_publish($topic, json_encode($payload));
                        }
                    } catch (\Throwable $e) {
                        // Suppress hosting port errors
                    }

                    Notification::make()
                        ->title('Feeding Saved!')
                        ->body('Feeding command successfully logged to the bridge system.')
                        ->success()
                        ->send();
                }),
        ];
    }
}