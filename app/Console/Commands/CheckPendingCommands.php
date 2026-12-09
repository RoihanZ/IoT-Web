<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DeviceCommand;

class CheckPendingCommands extends Command
{
    // =====================================
    // SIGNATURE
    // =====================================

    protected $signature
        = 'commands:check-timeout';

    protected $description
        = 'Check pending MQTT commands timeout';

    // =====================================
    // HANDLE
    // =====================================

    public function handle()
    {
        // =====================================
        // GET PENDING COMMANDS
        // =====================================

        $commands
            = DeviceCommand::query()

                ->where(
                    'status',
                    'pending'
                )

                ->where(
                    'created_at',
                    '<',
                    now()->subSeconds(5)
                )

                ->get();

        // =====================================
        // LOOP COMMANDS
        // =====================================

        foreach ($commands as $command) {
            $command->update([

                'status'
                    => 'failed',

                'status_message'
                    => 'Timeout waiting ACK',
            ]);

            $this->error(
                'COMMAND TIMEOUT: '

                . $command->command_uuid
            );
        }

        return self::SUCCESS;
    }
}
