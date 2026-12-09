<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Pond;
use App\Models\ManagementDevice;
use App\Models\DeviceCommand;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    // =====================================
    // COLUMNS
    // =====================================

    protected int|string|array $columnSpan
        = 'full';

    protected function getColumns(): int
    {
        return 4;
    }

    // =====================================
    // STATS
    // =====================================

    protected function getStats(): array
    {
        // =====================================
        // DEVICES
        // =====================================

        $totalDevices
            = ManagementDevice::count();

        $onlineDevices
            = ManagementDevice::query()

                ->where(
                    'last_seen',
                    '>',
                    now()->subSeconds(30)
                )

                ->count();

        $offlineDevices
            = $totalDevices
            - $onlineDevices;

        // =====================================
        // COMMANDS
        // =====================================

        $failedCommands
            = DeviceCommand::query()

                ->where(
                    'status',
                    'failed'
                )

                ->count();

        $pendingCommands
            = DeviceCommand::query()

                ->where(
                    'status',
                    'pending'
                )

                ->count();

        // =====================================
        // USERS
        // =====================================

        $totalUsers
            = User::count();

        // =====================================
        // PONDS
        // =====================================

        $totalPonds
            = Pond::count();

        // =====================================
        // RETURN
        // =====================================

        return [

            // =====================================
            // ONLINE DEVICES
            // =====================================

            Stat::make(
                'Online Devices',
                $onlineDevices
            )

                ->description(
                    'Realtime MQTT connected'
                )

                ->descriptionIcon(
                    'heroicon-m-arrow-trending-up'
                )

                ->icon(
                    'heroicon-o-signal'
                )

                ->color(
                    'success'
                )

                ->chart([
                    2,
                    4,
                    5,
                    7,
                    9,
                    12,
                    15,
                ]),

            // =====================================
            // OFFLINE DEVICES
            // =====================================

            Stat::make(
                'Offline Devices',
                $offlineDevices
            )

                ->description(
                    'Need troubleshooting'
                )

                ->descriptionIcon(
                    'heroicon-m-exclamation-triangle'
                )

                ->icon(
                    'heroicon-o-wifi'
                )

                ->color(
                    'danger'
                )

                ->chart([
                    10,
                    8,
                    7,
                    5,
                    4,
                    3,
                    1,
                ]),

            // =====================================
            // FAILED COMMANDS
            // =====================================

            Stat::make(
                'Failed Commands',
                $failedCommands
            )

                ->description(
                    'Command delivery failed'
                )

                ->descriptionIcon(
                    'heroicon-m-x-circle'
                )

                ->icon(
                    'heroicon-o-x-circle'
                )

                ->color(
                    'danger'
                )

                ->chart([
                    1,
                    2,
                    1,
                    3,
                    2,
                    1,
                    0,
                ]),

            // =====================================
            // PENDING COMMANDS
            // =====================================

            Stat::make(
                'Pending Commands',
                $pendingCommands
            )

                ->description(
                    'Waiting device response'
                )

                ->descriptionIcon(
                    'heroicon-m-clock'
                )

                ->icon(
                    'heroicon-o-clock'
                )

                ->color(
                    'warning'
                )

                ->chart([
                    1,
                    3,
                    2,
                    5,
                    4,
                    3,
                    2,
                ]),

            // =====================================
            // TOTAL DEVICES
            // =====================================

            Stat::make(
                'Total Devices',
                $totalDevices
            )

                ->description(
                    'Registered smart feeders'
                )

                ->descriptionIcon(
                    'heroicon-m-cpu-chip'
                )

                ->icon(
                    'heroicon-o-cpu-chip'
                )

                ->color(
                    'primary'
                ),

            // =====================================
            // TOTAL USERS
            // =====================================

            Stat::make(
                'Total Users',
                $totalUsers
            )

                ->description(
                    'Registered platform users'
                )

                ->descriptionIcon(
                    'heroicon-m-users'
                )

                ->icon(
                    'heroicon-o-users'
                )

                ->color(
                    'info'
                ),

            // =====================================
            // TOTAL PONDS
            // =====================================

            Stat::make(
                'Total Ponds',
                $totalPonds
            )

                ->description(
                    'Managed aquaculture ponds'
                )

                ->descriptionIcon(
                    'heroicon-m-globe-asia-australia'
                )

                ->icon(
                    'heroicon-o-globe-asia-australia'
                )

                ->color(
                    'warning'
                ),
        ];
    }
}
