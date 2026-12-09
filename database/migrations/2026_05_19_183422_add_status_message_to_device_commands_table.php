<<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table(
            'device_commands',
            function (Blueprint $table) {
                // =====================================
                // STATUS MESSAGE
                // =====================================

                $table->string('status_message')

                    ->nullable()

                    ->after('status');
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'device_commands',
            function (Blueprint $table) {
                $table->dropColumn([
                    'status_message',
                ]);
            }
        );
    }
};
