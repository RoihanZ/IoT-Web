<?php

namespace App\Livewire;

use App\Models\ManagementDevice;
use App\Models\FeedingSchedule;
use App\Models\DeviceCommand;
use App\Models\SensorLog;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UserStatsOverview extends StatsOverviewWidget
{
    // Dinonaktifkan ke null agar shared hosting tidak terbebani polling berulang
    protected ?string $pollingInterval = null;

    protected function getColumns(): int
    {
        return 5;
    }

    protected function getStats(): array
    {
        $user = Filament::auth()->user();

        // Menggunakan JOIN yang jauh lebih ringan dibanding whereHas
        $deviceIds = ManagementDevice::query()
            ->join('ponds', 'management_devices.pond_id', '=', 'ponds.id')
            ->where('ponds.owner_id', $user->id)
            ->pluck('management_devices.id')
            ->toArray();

        $myDevices = count($deviceIds);

        // Jika user belum memiliki alat, langsung hentikan query ke bawahnya
        if ($myDevices === 0) {
            return [
                Stat::make('Devices', 0)->description('Accessible smart feeders')->icon('heroicon-o-cpu-chip')->color('primary'),
                Stat::make('Online Devices', 0)->description('Realtime connected')->icon('heroicon-o-signal')->color('success'),
                Stat::make('Today Feeding', 0)->description('Commands executed today')->icon('heroicon-o-beaker')->color('info'),
                Stat::make('Schedules', 0)->description('Automatic feeding schedules')->icon('heroicon-o-calendar-days')->color('warning'),
                Stat::make('Failed Commands', 0)->description('Need attention')->icon('heroicon-o-x-circle')->color('danger'),
            ];
        }

        // Query dioptimalkan menggunakan array ID yang sudah didapatkan di atas
        $onlineDevices = ManagementDevice::query()
            ->whereIn('id', $deviceIds)
            ->where('last_seen', '>', now()->subSeconds(30))
            ->count();

        // Menggunakan '>=' jauh lebih cepat mengeksekusi indeks daripada whereDate()
        $todayFeed = DeviceCommand::query()
            ->whereIn('device_id', $deviceIds)
            ->where('created_at', '>=', today())
            ->count();

        $schedules = FeedingSchedule::query()
            ->whereIn('device_id', $deviceIds)
            ->count();

        $failedCommands = DeviceCommand::query()
            ->whereIn('device_id', $deviceIds)
            ->where('status', 'failed')
            ->count();

        return [
            Stat::make('Devices', $myDevices)
                ->description('Accessible smart feeders')
                ->icon('heroicon-o-cpu-chip')
                ->color('primary'),

            Stat::make('Online Devices', $onlineDevices)
                ->description('Realtime connected')
                ->icon('heroicon-o-signal')
                ->color('success'),

            Stat::make('Today Feeding', $todayFeed)
                ->description('Commands executed today')
                ->icon('heroicon-o-beaker')
                ->color('info'),

            Stat::make('Schedules', $schedules)
                ->description('Automatic feeding schedules')
                ->icon('heroicon-o-calendar-days')
                ->color('warning'),

            Stat::make('Failed Commands', $failedCommands)
                ->description('Need attention')
                ->icon('heroicon-o-x-circle')
                ->color('danger'),
        ];
    }
}
