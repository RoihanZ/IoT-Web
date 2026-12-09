<?php

namespace App\Livewire;

use App\Models\ManagementDevice;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SensorStatsOverview extends StatsOverviewWidget
{
    // DIUBAH KE NULL: Mematikan auto-polling agar terhindar dari proteksi 503 LiteSpeed
    protected ?string $pollingInterval = null;

    protected function getColumns(): int
    {
        return 5;
    }

    protected function getStats(): array
    {
        $user = Filament::auth()->user();

        // Menggunakan JOIN menggantikan whereHas agar query linear dan instan
        $device = ManagementDevice::query()
            ->join('ponds', 'management_devices.pond_id', '=', 'ponds.id')
            ->where('ponds.owner_id', $user->id)
            ->select('management_devices.*')
            ->latest('management_devices.id')
            ->first();

        return [
            Stat::make(
                'Feed Level',
                $device ? round((float) $device->feed_level_percent) . '%' : '-'
            )
                ->description('JSN-SR04T hopper')
                ->icon('heroicon-o-archive-box')
                ->color(
                    $device && $device->feed_level_percent <= 20
                        ? 'danger'
                        : (
                            $device && $device->feed_level_percent <= 50
                                ? 'warning'
                                : 'success'
                        )
                ),

            Stat::make(
                'TDS',
                $device?->latest_tds !== null
                    ? round((float) $device->latest_tds) . ' ppm'
                    : '-'
            )
                ->description('Realtime water solids')
                ->icon('heroicon-o-beaker')
                ->color('info'),

            Stat::make(
                'Turbidity',
                $device?->latest_turbidity !== null
                    ? round((float) $device->latest_turbidity) . ' NTU'
                    : '-'
            )
                ->description('Realtime clarity')
                ->icon('heroicon-o-eye')
                ->color('warning'),

            Stat::make(
                'Temperature',
                $device?->latest_temperature !== null
                    ? round((float) $device->latest_temperature, 1) . ' °C'
                    : '-'
            )
                ->description('Realtime water temp')
                ->icon('heroicon-o-fire')
                ->color(
                    $device?->latest_temperature !== null
                        ? (
                            $device->latest_temperature >= 32
                                ? 'danger'
                                : (
                                    $device->latest_temperature <= 24
                                        ? 'warning'
                                        : 'success'
                                )
                        )
                        : 'gray'
                ),

            Stat::make(
                'pH',
                $device?->latest_ph !== null
                    ? round((float) $device->latest_ph, 2)
                    : '-'
            )
                ->description('Realtime water acidity')
                ->icon('heroicon-o-circle-stack')
                ->color(
                    $device?->latest_ph !== null
                        ? (
                            $device->latest_ph < 6.5 || $device->latest_ph > 8.5
                                ? 'danger'
                                : 'success'
                        )
                        : 'gray'
                ),
        ];
    }
}
