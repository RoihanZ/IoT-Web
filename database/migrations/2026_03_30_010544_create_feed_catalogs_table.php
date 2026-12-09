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
        Schema::create('feed_catalogs', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name'); // Nama merek pakan
            $table->string('product_code')->nullable()->unique(); // SKU/Kode
            $table->enum('type', ['floating', 'sinking']); // Terapung atau tenggelam
            $table->string('pellet_size')->nullable(); // Ukuran dalam mm
            $table->float('protein_content')->nullable(); // % Protein
            $table->decimal('price_per_kg', 12, 2); // Harga per kilogram
            $table->float('current_stock')->default(0); // Stok di gudang (kg)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feed_catalogs');
    }
};
