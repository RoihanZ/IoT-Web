<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('management_devices', function (Blueprint $table) {

            $table->string('mqtt_client_id')
                ->nullable()
                ->after('token');

            $table->string('mqtt_topic_base')
                ->nullable()
                ->after('mqtt_client_id');

            $table->timestamp('last_seen')
                ->nullable()
                ->after('mqtt_topic_base');

            $table->string('firmware_version')
                ->nullable()
                ->after('last_seen');

            $table->ipAddress('ip_address')
                ->nullable()
                ->after('firmware_version');
        });
    }

    public function down(): void
    {
        Schema::table('management_devices', function (Blueprint $table) {

            $table->dropColumn([
                'mqtt_client_id',
                'mqtt_topic_base',
                'last_seen',
                'firmware_version',
                'ip_address',
            ]);
        });
    }
};
