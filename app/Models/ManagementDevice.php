<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ManagementDevice extends Model
{
    protected $fillable = [

        // DEVICE INFO
        'name',
        'serial_number',
        'mac_address',
        'token',

        // RELATION
        'pond_id',
        'feed_catalog_id',

        // CALIBRATION
        'calibration_ph',

        // FEED STORAGE
        'hopper_capacity',
        'feed_level_distance_cm',
        'feed_level_percent',
        'hopper_full_distance_cm',
        'hopper_empty_distance_cm',
        // MANUAL STATUS
        // ONLY:
        // maintenance
        'status',

        // MQTT
        'mqtt_client_id',
        'mqtt_topic_base',

        // HEARTBEAT
        'last_seen',

        // DEVICE INFO
        'firmware_version',
        'ip_address',
    ];

    protected $casts = [

        'last_seen' => 'datetime',
    ];

    // =========================================
    // RELATIONS
    // =========================================

    public function pond(): BelongsTo
    {
        return $this->belongsTo(
            Pond::class
        );
    }

    public function feedCatalog(): BelongsTo
    {
        return $this->belongsTo(
            FeedCatalog::class,
            'feed_catalog_id'
        );
    }

    public function feedingSchedules(): HasMany
    {
        return $this->hasMany(
            FeedingSchedule::class,
            'device_id'
        );
    }

    public function sensorLogs(): HasMany
    {
        return $this->hasMany(
            SensorLog::class,
            'device_id'
        );
    }

    public function feedRefillLogs(): HasMany
    {
        return $this->hasMany(
            FeedRefillLog::class,
            'device_id'
        );
    }

    // =========================================
    // BOOT
    // =========================================

    protected static function booted()
    {
        static::creating(function ($device) {

            // =========================================
            // GENERATE SERIAL NUMBER
            // =========================================

            $dateCode
                = now()->format('Ym');

            $lastDevice
                = self::where(
                    'serial_number',
                    'like',
                    "AQ-{$dateCode}-%"
                )
                ->latest('id')
                ->first();

            $lastNumber = 0;

            if ($lastDevice) {

                $lastNumber
                    = (int) substr(
                        $lastDevice->serial_number,
                        -4
                    );
            }

            $newNumber
                = str_pad(
                    $lastNumber + 1,
                    4,
                    '0',
                    STR_PAD_LEFT
                );

            $serial
                = "AQ-{$dateCode}-{$newNumber}";

            $device->serial_number
                = $serial;

            // =========================================
            // GENERATE TOKEN
            // =========================================

            $device->token
                = 'AQ-'
                . strtoupper(
                    Str::random(16)
                );

            // =========================================
            // MQTT CONFIG
            // =========================================

            $device->mqtt_client_id
                = $serial;

            $device->mqtt_topic_base
                = 'arnmzSIKC/'
                . $serial;

            // =========================================
            // DEFAULTS
            // =========================================

            $device->firmware_version
                = '1.0.0';

            // IMPORTANT:
            // status hanya untuk:
            // maintenance
            // jangan untuk online/offline

            $device->status
                = 'offline';
        });
    }

    // =========================================
    // REALTIME STATUS
    // =========================================

    public function getRealtimeStatusAttribute(): string
    {
        // =========================================
        // MAINTENANCE MODE
        // =========================================

        if (
            $this->status === 'maintenance'
        ) {
            return 'maintenance';
        }

        // =========================================
        // NEVER CONNECTED
        // =========================================

        if (!$this->last_seen) {

            return 'offline';
        }

        // =========================================
        // HEARTBEAT CHECK
        // =========================================

        // heartbeat tiap 10 detik
        // offline timeout:
        // 30 detik

        return $this->last_seen->gt(
            now()->subSeconds(30)
        )
            ? 'online'
            : 'offline';
    }
}
