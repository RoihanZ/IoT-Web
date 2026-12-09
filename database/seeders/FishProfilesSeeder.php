<?php

namespace Database\Seeders;

use App\Models\FishProfile;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FishProfilesSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $profiles = [
            [
                'name' => 'Ikan Nila (Oreochromis niloticus)',
                'feeding_rate' => 3.0,
                // Sesuai SNI 7550:2009 (Produksi Ikan Nila Kelas Pembesaran)
                'min_ph' => 6.5,
                'max_ph' => 8.5,
                'min_temp' => 25.0,
                'max_temp' => 32.0,
                // Parameter Fisika Tambahan
                'min_turbidity' => 0.0,
                'max_turbidity' => 25.0,
                'min_tds' => 300,
                'max_tds' => 600,
            ],
            [
                'name' => 'Ikan Lele (Clarias gariepinus)',
                'feeding_rate' => 4.0,
                // Sesuai SNI 01-6484.3-2002 (Budidaya Lele Dumbo Pembesaran)
                'min_ph' => 6.5,
                'max_ph' => 8.0,
                'min_temp' => 25.0,
                'max_temp' => 30.0,
                // Parameter Fisika Tambahan
                'min_turbidity' => 0.0,
                'max_turbidity' => 50.0,
                'min_tds' => 400,
                'max_tds' => 1000,
            ],
            [
                'name' => 'Ikan Patin (Pangasianodon hypophthalmus)',
                'feeding_rate' => 2.5,
                // Sesuai Standar Umum Dirjen Perikanan Budidaya KKP / SNI Pembesaran Patin
                'min_ph' => 6.5,
                'max_ph' => 8.5,
                'min_temp' => 25.0,
                'max_temp' => 32.0,
                // Parameter Fisika Tambahan
                'min_turbidity' => 0.0,
                'max_turbidity' => 40.0,
                'min_tds' => 200,
                'max_tds' => 500,
            ],
        ];

        foreach ($profiles as $profile) {
            FishProfile::updateOrCreate(
                ['name' => $profile['name']],
                $profile
            );
        }
    }
}
