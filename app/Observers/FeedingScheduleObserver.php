<?php

namespace App\Observers;

use App\Models\FeedingSchedule;
use App\Models\ManagementDevice;

class FeedingScheduleObserver
{
    // Fungsi ini jalan tiap kali ada jadwal baru, jadwal diupdate, atau dihapus
    public function saved(FeedingSchedule $feedingSchedule)
    {
        $this->recalculatePantry($feedingSchedule->device_id);
    }

    public function deleted(FeedingSchedule $feedingSchedule)
    {
        $this->recalculatePantry($feedingSchedule->device_id);
    }

    protected function recalculatePantry($deviceId)
    {
        $device = ManagementDevice::with(['pond.fishProfile'])->find($deviceId);

        if ($device && $device->pond && $device->pond->fishProfile) {
            $pond = $device->pond;
            $profile = $pond->fishProfile;

            // Total pakan harian
            $biomassaGram = $pond->seed_count * $pond->current_mbw;
            $totalPakanHarian = $biomassaGram * ($profile->feeding_rate / 100);

            // Cari semua jadwal untuk alat ini
            $schedules = FeedingSchedule::where('device_id', $deviceId)->get();
            $count = $schedules->count();

            if ($count > 0) {
                $porsiBaru = round($totalPakanHarian / $count);

                // Update semua jadwal milik alat ini agar angkanya sama rata
                // Gunakan query builder agar tidak memicu Observer lagi (prevent infinite loop)
                FeedingSchedule::where('device_id', $deviceId)->update([
                    'amount_gram' => $porsiBaru,
                ]);
            }
        }
    }
}
