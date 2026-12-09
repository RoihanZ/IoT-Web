<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedingSchedule extends Model
{
    protected $fillable = [
        'device_id',
        'feed_time',
        'amount_gram',
        'is_fuzzy_enabled',
        'is_active',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(ManagementDevice::class, 'device_id');
    }
}
