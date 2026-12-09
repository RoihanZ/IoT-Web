<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ManagementDevice;
use App\Services\TelegramService;

class MQTTCheckOfflineDevices extends Command
{
    protected $signature = 'mqtt:check-offline';

    protected $description = 'Check offline MQTT devices';

    public function handle()
    {
        $offlineDevices = ManagementDevice::query()

            ->where('status', 'online')

            ->whereNotNull('last_seen')

            ->where(
                'last_seen',
                '<',
                now()->subMinutes(5)
            )

            ->get();

        foreach ($offlineDevices as $device) {

            $device->update([
                'status' => 'offline',
            ]);

            TelegramService::sendMessage(
                "🔴 DEVICE OFFLINE\n\n"

                . "Nama Device : {$device->name}\n"

                . "Serial Number : {$device->serial_number}\n"

                . "Status : Offline\n"

                . "Last Seen : "

                . $device->last_seen
                    ->format('d-m-Y H:i:s')
            );

            $this->warn(
                "Device {$device->serial_number} OFFLINE"
            );
        }

        return self::SUCCESS;
    }
}
