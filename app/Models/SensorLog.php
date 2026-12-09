<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SensorLog extends Model
{
    protected $fillable = [

        'device_id',

        'sensor',

        'feed_level_distance_cm',
        'feed_level_percent',

        'temperature',
        'ph',
        'tds',
        'turbidity',

        'payload',
    ];

    protected $casts = [

        'payload' => 'array',
    ];

    // =====================================
    // RELATION
    // =====================================

    public function device(): BelongsTo
    {
        return $this->belongsTo(
            ManagementDevice::class,
            'device_id'
        );
    }
}
