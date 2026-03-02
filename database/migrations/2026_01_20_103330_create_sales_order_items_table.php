<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sales_order_id')
                ->constrained('sales_orders')
                ->cascadeOnDelete();

            // Item detail
            $table->integer('line_number'); // No urut (1,2,3,...)
            $table->string('item_name'); // Nama Barang/Jasa
            $table->string('item_code')->nullable(); // ID: 1.02.3.04...
            $table->text('specification')->nullable(); // Spesifikasi

            // Qty & harga
            $table->decimal('quantity', 12, 2);
            $table->string('unit', 20); // Bundle, Pcs, Roll, dll
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2);

            // Penanda barang / jasa
            $table->enum('item_type', ['product', 'service'])->default('product');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_order_items');
    }
};
