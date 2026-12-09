<?php

namespace App\Console\Commands;

use App\Models\SensorLog;
use App\Models\ManagementDevice;
use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class MqttListenSensors extends Command
{
    protected $signature = 'mqtt:listen-sensors';

    protected $description = 'Listen sensor telemetry from ESP32';

    public function handle()
    {
        $mqtt = new MqttClient(
            env('MQTT_HOST'),
            (int) env('MQTT_PORT'),
            'laravel-sensor-listener'
        );

        $settings = (new ConnectionSettings())
            ->setUsername(env('MQTT_USERNAME'))
            ->setPassword(env('MQTT_PASSWORD'))
            ->setKeepAliveInterval(60);

        $mqtt->connect($settings, true);

        $this->info('MQTT SENSOR LISTENER CONNECTED');

        $mqtt->subscribe(
            'arnmzSIKC/+/sensors',
            function (string $topic, string $message) {
                $this->info('');
                $this->info("TOPIC: {$topic}");
                $this->info("MESSAGE: {$message}");

                $data = json_decode($message, true);

                if (!$data) {
                    $this->error('INVALID JSON');
                    return;
                }

                $serialNumber = $data['device'] ?? null;

                if (!$serialNumber) {
                    $this->error('DEVICE SERIAL NOT FOUND');
                    return;
                }

                $device = ManagementDevice::where(
                    'serial_number',
                    $serialNumber
                )->first();

                if (!$device) {
                    $this->error("DEVICE NOT FOUND: {$serialNumber}");
                    return;
                }

                $sensor = $data['sensor'] ?? null;

                if (!$sensor) {
                    $this->error('SENSOR TYPE NOT FOUND');
                    return;
                }

                // =====================================
                // FEED LEVEL SENSOR
                // =====================================

                if ($sensor === 'feed_level') {
                    $distance = $data['feed_level_distance'] ?? null;

                    if ($distance === null || $distance < 0) {
                        $this->error('INVALID FEED LEVEL DISTANCE');
                        return;
                    }

                    $full = (float) $device->hopper_full_distance_cm;
                    $empty = (float) $device->hopper_empty_distance_cm;

                    $percent = 0;

                    if ($empty > $full) {
                        $percent = (($empty - $distance) / ($empty - $full)) * 100;
                    }

                    $percent = max(0, min(100, round($percent)));

                    $device->update([
                        'feed_level_distance_cm' => $distance,
                        'feed_level_percent' => $percent,
                    ]);

                    SensorLog::create([
                        'device_id' => $device->id,
                        'sensor' => 'feed_level',
                        'feed_level_distance_cm' => $distance,
                        'feed_level_percent' => $percent,
                        'payload' => $data,
                    ]);

                    $this->info("FEED LEVEL UPDATED: {$percent}%");

                    return;
                }

                // =====================================
                // WATER QUALITY SENSOR
                // realtime update device
                // history log every 10 minutes
                // =====================================

                if ($sensor === 'water_quality') {
                    $tds = $data['tds'] ?? null;
                    $turbidity = $data['turbidity'] ?? null;
                    $temperature = $data['temperature'] ?? null;
                    $ph = $data['ph'] ?? null;

                    // REALTIME DATA
                    $device->update([
                        'latest_tds' => $tds,
                        'latest_turbidity' => $turbidity,
                        'latest_temperature' => $temperature,
                        'latest_ph' => $ph,
                        'latest_sensor_at' => now(),
                    ]);

                    // HISTORY DATA PER 10 MENIT
                    $lastLog = SensorLog::query()
                        ->where('device_id', $device->id)
                        ->where('sensor', 'water_quality')
                        ->latest()
                        ->first();

                    if (
                        !$lastLog
                        || $lastLog->created_at->lt(now()->subMinutes(10))
                    ) {
                        SensorLog::create([
                            'device_id' => $device->id,
                            'sensor' => 'water_quality',
                            'tds' => $tds,
                            'turbidity' => $turbidity,
                            'temperature' => $temperature,
                            'ph' => $ph,
                            'payload' => $data,
                        ]);

                        $this->info(
                            "WATER QUALITY LOGGED TO DB | TDS: {$tds} ppm | Turbidity: {$turbidity} NTU | Temperature: {$temperature} C | pH: {$ph}"
                        );
                    } else {
                        $this->info(
                            "WATER QUALITY REALTIME UPDATED ONLY | TDS: {$tds} ppm | Turbidity: {$turbidity} NTU | Temperature: {$temperature} C | pH: {$ph}"
                        );
                    }

                    return;
                }

                $this->error("UNKNOWN SENSOR TYPE: {$sensor}");
            },
            0
        );

        $mqtt->loop(true);
    }
}
