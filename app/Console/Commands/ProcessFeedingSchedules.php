<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\FeedingSchedule;
use App\Models\DeviceCommand;
use Illuminate\Support\Str;

class ProcessFeedingSchedules extends Command
{
    // =====================================
    // SIGNATURE
    // =====================================

    protected $signature
        = 'feeding:process';

    protected $description
        = 'Process automatic feeding schedules';

    // =====================================
    // HANDLE
    // =====================================

    public function handle()
    {
        // =====================================
        // CURRENT TIME
        // =====================================

        $currentTime
            = now()->format('H:i');

        $this->info(
            "CHECKING SCHEDULE: {$currentTime}"
        );

        // =====================================
        // GET ACTIVE SCHEDULES
        // =====================================

        $schedules
            = FeedingSchedule::query()

                ->where(
                    'is_active',
                    true
                )

                ->whereTime(
                    'feed_time',
                    now()->seconds(0)
                )

                ->get();

        // =====================================
        // NO SCHEDULE
        // =====================================

        if ($schedules->isEmpty()) {
            $this->info(
                'NO SCHEDULE FOUND'
            );

            return self::SUCCESS;
        }

        // =====================================
        // LOOP SCHEDULES
        // =====================================

        foreach ($schedules as $schedule) {
            // =====================================
            // DEVICE
            // =====================================

            $device
                = $schedule->device;

            if (!$device) {
                $this->error(
                    'DEVICE NOT FOUND'
                );

                continue;
            }

            // =====================================
            // ONLINE CHECK
            // =====================================

            $isOnline
                = $device->last_seen
                && $device->last_seen->gt(
                    now()->subSeconds(30)
                );

            // =====================================
            // COMMAND UUID
            // =====================================

            $commandUuid
                = Str::uuid()->toString();

            // =====================================
            // MQTT TOPIC
            // =====================================

            $topic
                = 'arnmzSIKC/'
                . $device->serial_number
                . '/commands';

            // =====================================
            // PAYLOAD
            // =====================================

            $payload = [

                'command_uuid'
                    => $commandUuid,

                'source'
                    => 'schedule',

                'action'
                    => 'feed',

                'target_gram'
                    => (float)
                    $schedule->amount_gram,
            ];

            // =====================================
            // STATUS
            // =====================================

            $status
                = $isOnline
                ? 'pending'
                : 'failed';

            // =====================================
            // SAVE COMMAND
            // =====================================

            DeviceCommand::create([

                'device_id'
                    => $device->id,

                'command_uuid'
                    => $commandUuid,

                'action'
                    => 'feed',

                'source'
                    => 'schedule',

                'payload'
                    => $payload,

                'status'
                    => $status,

                'status_message'
                    => $isOnline
                        ? 'Waiting device response'
                        : 'Device offline',
            ]);

            // =====================================
            // MQTT PUBLISH
            // =====================================

            if ($isOnline) {
                mqtt_publish(
                    $topic,
                    json_encode($payload)
                );

                $this->info(
                    "FEED SENT: {$device->serial_number}"
                );
            } else {
                $this->error(
                    "DEVICE OFFLINE: {$device->serial_number}"
                );
            }

            // =====================================
            // LOG PAYLOAD
            // =====================================

            $this->info(
                json_encode(
                    $payload,
                    JSON_PRETTY_PRINT
                )
            );
        }

        return self::SUCCESS;
    }
}
