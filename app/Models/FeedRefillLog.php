<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedRefillLog extends Model
{
    protected $fillable = [
        'device_id',
        'feed_catalog_id',
        'created_by',
        'amount_kg',
        'stock_before_kg',
        'stock_after_kg',
        'note',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(
            ManagementDevice::class,
            'device_id'
        );
    }

    public function feedCatalog(): BelongsTo
    {
        return $this->belongsTo(
            FeedCatalog::class,
            'feed_catalog_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }
}
