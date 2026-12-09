<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('device_commands', function (Blueprint $table) {
            $table->id();

            // =====================================
            // DEVICE
            // =====================================

            $table->foreignId('device_id')
                ->constrained('management_devices')
                ->cascadeOnDelete();

            // =====================================
            // UNIQUE COMMAND ID
            // =====================================

            $table->uuid('command_uuid')
                ->unique();

            // =====================================
            // ACTION
            // =====================================

            $table->string('action');

            // =====================================
            // COMMAND PAYLOAD
            // =====================================

            $table->json('payload')
                ->nullable();

            // =====================================
            // STATUS
            // =====================================

            $table->string('status')
                ->default('pending');

            // =====================================
            // RESPONSE PAYLOAD
            // =====================================

            $table->json('response_payload')
                ->nullable();

            // =====================================
            // TRACKING
            // =====================================

            $table->timestamp('received_at')
                ->nullable();

            $table->timestamp('completed_at')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'device_commands'
        );
    }
};
