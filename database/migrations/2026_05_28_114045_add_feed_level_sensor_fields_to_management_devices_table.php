<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('management_devices', function (Blueprint $table) {
            $table->float('feed_level_distance_cm')
                ->nullable()
                ->after('hopper_capacity');

            $table->float('feed_level_percent')
                ->default(0)
                ->after('feed_level_distance_cm');

            $table->float('hopper_full_distance_cm')
                ->default(5)
                ->after('feed_level_percent');

            $table->float('hopper_empty_distance_cm')
                ->default(30)
                ->after('hopper_full_distance_cm');
        });
    }

    public function down(): void
    {
        Schema::table('management_devices', function (Blueprint $table) {
            $table->dropColumn([
                'feed_level_distance_cm',
                'feed_level_percent',
                'hopper_full_distance_cm',
                'hopper_empty_distance_cm',
            ]);
        });
    }
};
