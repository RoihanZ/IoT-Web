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
        Schema::table('management_devices', function (Blueprint $table) {
            $table->float('latest_tds')->nullable()->after('feed_level_percent');
            $table->float('latest_turbidity')->nullable()->after('latest_tds');
            $table->float('latest_temperature')->nullable()->after('latest_turbidity');
            $table->float('latest_ph')->nullable()->after('latest_temperature');
            $table->timestamp('latest_sensor_at')->nullable()->after('latest_ph');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('management_devices', function (Blueprint $table) {
            //
        });
    }
};
