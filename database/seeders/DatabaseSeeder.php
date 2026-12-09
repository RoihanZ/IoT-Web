<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ---------------------------------------------------------
        // 1. ADMIN (Super User)
        // ---------------------------------------------------------
        User::create([
            'name' => 'ahmadroihanns',
            'email' => 'ahmadroihanns@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // ---------------------------------------------------------
        // 2. KUBU PERTAMA (Owner: Zen)
        // ---------------------------------------------------------
        $ownerZen = User::create([
            'name' => 'zen',
            'email' => 'zen@owner.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'zenpekerja',
            'email' => 'zen@kerja.com',
            'password' => Hash::make('password'),
            'role' => 'petani',
            'owner_id' => $ownerZen->id, // Pekerja milik Zen
            'email_verified_at' => now(),
        ]);

        // ---------------------------------------------------------
        // 3. KUBU KEDUA (Owner: Budi)
        // ---------------------------------------------------------
        $ownerBudi = User::create([
            'name' => 'budi',
            'email' => 'budi@owner.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'budipekerja',
            'email' => 'budi@kerja.com',
            'password' => Hash::make('password'),
            'role' => 'petani',
            'owner_id' => $ownerBudi->id, // Pekerja milik Budi
            'email_verified_at' => now(),
        ]);

        $this->command->info('Semua User (Admin, 2 Owner, 2 Petani) berhasil di-seed!');

        $this->call([
            FishProfilesSeeder::class,
            PondSeeder::class,
            FeedCatalogSeeder::class,
        ]);
    }
}
