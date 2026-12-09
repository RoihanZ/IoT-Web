<?php

namespace App\Livewire;

use App\Models\ManagementDevice;
use App\Models\SensorLog;
use Filament\Facades\Filament;
use Filament\Widgets\ChartWidget;

class WaterQualityHistoryChart extends ChartWidget
{
    protected ?string $heading = 'Water Quality History';

    protected ?string $pollingInterval = null;

    protected int|string|array $columnSpan = 'full';

    // Gunakan 'tds' sebagai default
    public ?string $filter = 'tds';

    public function mount(): void
    {
        if (blank($this->filter)) {
            $this->filter = 'tds';
        }
    }

    protected function getFilters(): ?array
    {
        return [
            'tds' => 'TDS',
            'turbidity' => 'Turbidity',
            'temp' => 'Temperature', // <-- KUNCI 1: Ubah key menjadi 'temp' agar request AJAX lolos dari Firewall Hosting
            'ph' => 'pH',
        ];
    }

    protected function getData(): array
    {
        $user = Filament::auth()->user();

        $deviceIds = ManagementDevice::query()
            ->join('ponds', 'management_devices.pond_id', '=', 'ponds.id')
            ->where('ponds.owner_id', $user->id)
            ->pluck('management_devices.id')
            ->toArray();

        if (empty($deviceIds)) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        // Ambil filter aktif dari Livewire ('tds', 'turbidity', 'temp', atau 'ph')
        $currentFilter = $this->filter ?? 'tds';

        // KUNCI 2: Jika filter bernilai 'temp', belokkan query database agar tetap membaca kolom 'temperature' asli
        $column = ($currentFilter === 'temp') ? 'temperature' : $currentFilter;

        $logs = SensorLog::query()
            ->select('id', 'created_at', 'tds', 'turbidity', 'temperature', 'ph')
            ->whereIn('device_id', $deviceIds)
            ->where('sensor', 'water_quality')
            ->whereNotNull($column)
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get()
            ->reverse()
            ->values();

        // KUNCI 3: Sesuaikan label grafik berdasarkan filter Livewire ('temp')
        $label = match ($currentFilter) {
            'tds' => 'TDS (ppm)',
            'turbidity' => 'Turbidity (NTU)',
            'temp' => 'Temperature (°C)',
            'ph' => 'pH',
            default => ucfirst($currentFilter),
        };

        return [
            'datasets' => [
                [
                    'label' => $label,
                    'data' => $logs->map(function ($log) use ($column) {
                        $attributes = $log->getAttributes();
                        $value = $attributes[$column] ?? 0;
                        return is_numeric($value) ? (float) $value : 0.0;
                    })->toArray(),
                    'borderWidth' => 2,
                    'fill' => false,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $logs->map(function ($log) {
                if ($log->created_at instanceof \Carbon\Carbon) {
                    return $log->created_at->format('H:i:s');
                }
                $rawDate = $log->getAttributes()['created_at'] ?? null;
                return $rawDate ? date('H:i:s', strtotime($rawDate)) : now()->format('H:i:s');
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
