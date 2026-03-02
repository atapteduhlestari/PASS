<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('kode_product')->unique();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('input_satuan');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')
                ->references('unit_id')
                ->on('mst_unit')
                ->cascadeOnDelete();

            $table->decimal('harga_jual', 15, 2);
            $table->decimal('harga_hpp', 15, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
