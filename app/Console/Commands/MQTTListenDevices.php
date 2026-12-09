<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ManagementDevice;
use App\Services\TelegramService;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class MQTTListenDevices extends Command
{
    protected $signature = 'mqtt:listen-devices';

    protected $description = 'Listen MQTT heartbeat devices';

    public function handle()
    {
        $this->info('MQTT Listener Started...');

        $server = env('MQTT_HOST');
        $port = env('MQTT_PORT');

        $clientId = 'laravel-listener-' . uniqid();

        $connectionSettings = (new ConnectionSettings())
            ->setUsername(env('MQTT_USERNAME'))
            ->setPassword(env('MQTT_PASSWORD'))
            ->setKeepAliveInterval(60);

        $mqtt = new MqttClient(
            $server,
            $port,
            $clientId
        );

        $mqtt->connect(
            $connectionSettings,
            true
        );

        $this->info('Connected to Broker');

        $mqtt->subscribe(
            'arnmzSIKC/+/status',
            function (
                string $topic,
                string $message
            ) {

                $this->info('');
                $this->info("TOPIC: {$topic}");
                $this->info("MESSAGE: {$message}");

                $parts = explode('/', $topic);

                $serial = $parts[1] ?? null;

                if (!$serial) {
                    $this->error('Serial not found');
                    return;
                }

                $device = ManagementDevice::where(
                    'serial_number',
                    $serial
                )->first();

                if (!$device) {
                    $this->error("Device {$serial} not found");
                    return;
                }

                $data = json_decode(
                    $message,
                    true
                );

                if (!$data) {
                    $this->error('Invalid JSON payload');
                    return;
                }

                $wasOffline
                    = $device->status !== 'online';

                $device->update([

                    'status' => 'online',

                    'last_seen' => now(),

                    'ip_address'
                        => $data['ip_address']
                        ?? $device->ip_address,

                    'mac_address'
                        => $data['mac_address']
                        ?? $device->mac_address,

                    'firmware_version'
                        => $data['firmware_version']
                        ?? $device->firmware_version,
                ]);

                if ($wasOffline) {

                    TelegramService::sendMessage(
                        "🟢 DEVICE ONLINE\n\n"

                        . "Nama Device : {$device->name}\n"

                        . "Serial Number : {$device->serial_number}\n"

                        . "Status : Online\n"

                        . "Waktu : " . now()->format('d-m-Y H:i:s')
                    );
                }

                $this->info(
                    "Heartbeat received from {$serial}"
                );
            },
            0
        );

        $mqtt->loop(true);
    }
}
