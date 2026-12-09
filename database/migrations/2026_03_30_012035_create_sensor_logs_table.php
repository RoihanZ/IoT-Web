<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sensor_logs', function (Blueprint $table) {

            $table->id();

            // =====================================
            // DEVICE
            // =====================================

            $table->foreignId('device_id')
                ->constrained('management_devices')
                ->cascadeOnDelete();

            // =====================================
            // SENSOR TYPE
            // =====================================

            $table->string('sensor');

            // =====================================
            // SENSOR VALUES
            // =====================================

            $table->float('feed_level_distance_cm')
                ->nullable();

            $table->float('feed_level_percent')
                ->nullable();

            $table->float('temperature')
                ->nullable();

            $table->float('ph')
                ->nullable();

            $table->float('tds')
                ->nullable();

            $table->float('turbidity')
                ->nullable();

            // =====================================
            // RAW PAYLOAD
            // =====================================

            $table->json('payload')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
    }
};
