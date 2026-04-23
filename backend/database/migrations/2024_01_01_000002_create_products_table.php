<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('barcode', 100)->unique()->nullable();
            $table->string('size', 50)->nullable();
            $table->string('color_code', 7)->nullable(); // hex color, e.g. "#3B82F6"
            $table->decimal('cost_price', 15, 2);        // Harga_Modal (hanya Owner)
            $table->decimal('min_price', 15, 2);         // Batas harga jual minimum
            $table->decimal('selling_price', 15, 2);     // Harga jual default
            $table->integer('stock')->default(0);
            $table->string('unit', 20);                  // e.g. "pcs", "batang", "sak"
            $table->string('image_path', 500)->nullable();
            $table->integer('stock_min_threshold')->default(5); // ambang batas Stok_Kritis
            $table->timestamps();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
