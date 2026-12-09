<?php

namespace Database\Seeders;

use App\Models\Pond;
use App\Models\User;
use App\Models\FishProfile;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PondSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $ownerZen = User::where('email', 'zen@owner.com')->first();
        $ownerBudi = User::where('email', 'budi@owner.com')->first();

        $nila = FishProfile::where('name', 'like', '%Nila%')->first();
        $lele = FishProfile::where('name', 'like', '%Lele%')->first();

        $ponds = [
            [
                'name' => 'Kolam Nila Zen',
                'fish_profile_id' => $nila->id,
                'seed_count' => 1000,
                'current_mbw' => 15.0, // 15 gram
                'seed_date' => now()->subMonths(1),
                'length' => 5.0,
                'width' => 3.0,
                'depth' => 1.2,
                'owner_id' => $ownerZen->id,
                'status' => 'active',
            ],
            [
                'name' => 'Kolam Lele Budi',
                'fish_profile_id' => $lele->id,
                'seed_count' => 2500,
                'current_mbw' => 45.0, // 45 gram
                'seed_date' => now()->subMonths(2),
                'length' => 4.0,
                'width' => 4.0,
                'depth' => 1.0,
                'owner_id' => $ownerBudi->id,
                'status' => 'active',
            ],
        ];

        foreach ($ponds as $pond) {
            Pond::create($pond);
        }
    }
}
