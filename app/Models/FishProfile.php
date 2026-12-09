<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FishProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'feeding_rate',

        // Parameter 1: pH
        'min_ph',
        'max_ph',

        // Parameter 2: Suhu
        'min_temp',
        'max_temp',

        // Parameter 3: Kekeruhan (Turbidity)
        'min_turbidity',
        'max_turbidity',

        // Parameter 4: TDS
        'min_tds',
        'max_tds',
    ];

    /**
     * Relasi ke tabel Pond (Kolam)
     */
    public function ponds(): HasMany
    {
        return $this->hasMany(Pond::class);
    }
}
