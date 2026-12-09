<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('feed_refill_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('device_id')
                ->constrained('management_devices')
                ->cascadeOnDelete();

            $table->foreignId('feed_catalog_id')
                ->constrained('feed_catalogs')
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->decimal('amount_kg', 10, 2);

            $table->decimal('stock_before_kg', 10, 2)
                ->default(0);

            $table->decimal('stock_after_kg', 10, 2)
                ->default(0);

            $table->text('note')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feed_refill_logs');
    }
};
