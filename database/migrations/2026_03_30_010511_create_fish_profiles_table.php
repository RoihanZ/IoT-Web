<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fish_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Ditambahkan unique() agar sinkron dengan aturan form

            $table->decimal('feeding_rate', 5, 2)->default(3.00);

            // Parameter 1: pH
            $table->decimal('min_ph', 4, 2)->default(6.50);
            $table->decimal('max_ph', 4, 2)->default(8.50);

            // Parameter 2: Suhu
            $table->decimal('min_temp', 4, 2)->default(25.00);
            $table->decimal('max_temp', 4, 2)->default(32.00);

            // Parameter 3: Kekeruhan (Turbidity)
            $table->decimal('min_turbidity', 6, 2)->default(0.00);
            $table->decimal('max_turbidity', 6, 2)->default(25.00); // nullable() dihapus, ditambahkan default

            // Parameter 4: TDS
            $table->unsignedInteger('min_tds')->default(300); // Pakai integer karena ppm biasanya berupa angka bulat
            $table->unsignedInteger('max_tds')->default(600);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fish_profiles');
    }
};
