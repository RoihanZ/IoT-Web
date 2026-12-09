<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('management_devices', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Zen Dev (Utara)
            $table->string('serial_number')->unique(); // Contoh: SN-2026-001
            $table->string('mac_address')->nullable();
            $table->string('token')->unique(); // Keamanan API untuk ESP32

            // RELASI KE KOLAM & PAKAN
            $table->foreignId('pond_id')->constrained('ponds')->onDelete('cascade');
            $table->foreignId('feed_catalog_id')
                  ->nullable()
                  ->constrained('feed_catalogs')
                  ->nullOnDelete();

            // SENSOR & KALIBRASI
            $table->float('calibration_ph')->default(7.0);

            // SISTEM PENAMPUNGAN (HOPPER) PADA ALAT
            $table->float('hopper_capacity')->default(2.0); // Kapasitas maks wadah alat (kg)

            // STATUS OPERASIONAL
            $table->enum('status', ['online', 'offline', 'maintenance'])->default('offline');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('management_devices');
    }
};
