<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceCommand extends Model
{
    protected $fillable = [

        'device_id',

        'command_uuid',

        'action',

        'source',

        'payload',

        'status',

        'status_message',

        'response_payload',

        'received_at',

        'completed_at',
    ];

    // =====================================
    // CASTS
    // =====================================

    protected $casts = [

        'payload'
            => 'array',

        'response_payload'
            => 'array',

        'received_at'
            => 'datetime',

        'completed_at'
            => 'datetime',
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
