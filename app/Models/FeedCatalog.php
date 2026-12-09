<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedCatalog extends Model
{
    protected $fillable = [
        'owner_id',
        'brand_name',
        'product_code',
        'type',
        'pellet_size',
        'protein_content',
        'price_per_kg',
        'current_stock',
    ];

    public function feedRefillLogs(): HasMany
    {
        return $this->hasMany(
            FeedRefillLog::class,
            'feed_catalog_id'
        );
    }

    public function managementDevices(): HasMany
    {
        return $this->hasMany(
            ManagementDevice::class,
            'feed_catalog_id'
        );
    }

    public function owner()
    {
        return $this->belongsTo(
            User::class,
            'owner_id'
        );
    }
}
