<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pond extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'location', 'fish_profile_id', 'seed_count', 'current_mbw',
        'seed_date', 'length', 'width', 'depth', 'owner_id', 'status',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function fishProfile(): BelongsTo
    {
        return $this->belongsTo(FishProfile::class, 'fish_profile_id');
    }

    public function getStockingDensityAttribute()
    {
        $volume = $this->length * $this->width * $this->depth;
        return $volume > 0 ? round($this->seed_count / $volume, 2) : 0;
    }
}
