<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Livewire\AdminStatsOverview;
use App\Livewire\UserStatsOverview;
use App\Livewire\SensorStatsOverview;
use App\Livewire\WaterQualityHistoryChart;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return [
                AdminStatsOverview::class,
            ];
        }

        return [
            UserStatsOverview::class,
            SensorStatsOverview::class,
            WaterQualityHistoryChart::class,
        ];
    }
}
