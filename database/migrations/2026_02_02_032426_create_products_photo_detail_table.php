<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('products_photo_detail', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->string('photo_path');

            // opsional: penanda kalau suatu saat mau ganti main photo
            $table->boolean('is_primary')->default(false);

            $table->timestamps();

            // biar 1 foto saja yang bisa jadi primary per produk (opsional)
            $table->unique(['product_id', 'photo_path']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('products_photo_detail');
    }
};
