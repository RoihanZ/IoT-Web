<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use App\Models\DeviceCommand;
use App\Services\TelegramService;

class MqttListenResponses extends Command
{
    protected $signature = 'mqtt:listen-responses';

    protected $description = 'Listen MQTT responses from ESP32';

    public function handle()
    {
        $server = env('MQTT_HOST');
        $port = env('MQTT_PORT');
        $username = env('MQTT_USERNAME');
        $password = env('MQTT_PASSWORD');

        $clientId = 'laravel-response-listener';

        $mqtt = new MqttClient(
            $server,
            $port,
            $clientId
        );

        $connectionSettings = (new ConnectionSettings())
            ->setUsername($username)
            ->setPassword($password)
            ->setKeepAliveInterval(60);

        $mqtt->connect(
            $connectionSettings,
            true
        );

        $this->info('MQTT RESPONSE LISTENER CONNECTED');

        $mqtt->subscribe(
            'arnmzSIKC/+/responses',
            function (
                string $topic,
                string $message
            ) {

                $this->info('');
                $this->info('MQTT RESPONSE RECEIVED');
                $this->info("Topic: {$topic}");
                $this->info("Payload: {$message}");

                $data = json_decode($message, true);

                if (!$data) {
                    $this->error('INVALID JSON');
                    return;
                }

                $status = $data['status'] ?? 'unknown';
                $action = $data['action'] ?? 'unknown';
                $deviceSerial = $data['device'] ?? 'unknown';
                $commandUuid = $data['command_uuid'] ?? null;

                $this->info("DEVICE : {$deviceSerial}");
                $this->info("ACTION : {$action}");
                $this->info("STATUS : {$status}");
                $this->info("UUID : {$commandUuid}");

                if (!$commandUuid) {
                    $this->error('COMMAND UUID MISSING');
                    return;
                }

                $command = DeviceCommand::query()
                    ->where('command_uuid', $commandUuid)
                    ->first();

                if (!$command) {
                    $this->error('COMMAND NOT FOUND');
                    return;
                }

                if ($status === 'received') {
                    $command->update([
                        'status' => 'received',
                        'status_message' => 'Device received command',
                        'received_at' => now(),
                        'response_payload' => $data,
                    ]);

                    $this->info('COMMAND RECEIVED UPDATED');
                } elseif ($status === 'completed') {
                    $command->update([
                        'status' => 'completed',
                        'status_message' => 'Feeding completed',
                        'completed_at' => now(),
                        'response_payload' => $data,
                    ]);

                    TelegramService::sendMessage(
                        "🍽 FEEDING BERHASIL\n\n"
                        . "Device : {$deviceSerial}\n"
                        . "Action : {$action}\n"
                        . "Status : Selesai\n"
                        . "Waktu : " . now()->format('d-m-Y H:i:s')
                    );

                    $this->info('COMMAND COMPLETED UPDATED');
                } elseif ($status === 'error') {
                    $command->update([
                        'status' => 'failed',
                        'response_payload' => $data,
                    ]);

                    TelegramService::sendMessage(
                        "❌ FEEDING GAGAL\n\n"
                        . "Device : {$deviceSerial}\n"
                        . "Action : {$action}\n"
                        . "Status : Error\n"
                        . "Waktu : " . now()->format('d-m-Y H:i:s')
                    );

                    $this->error('COMMAND FAILED UPDATED');
                }
            },
            0
        );

        $mqtt->loop(true);
    }
}
