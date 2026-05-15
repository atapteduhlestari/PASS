<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('penawaran_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penawaran_id')->constrained('penawaran')->onDelete('cascade');
            $table->string('no_penawaran', 50); // Menambahkan no_penawaran untuk pengelompokkan
            $table->foreignId('produk_id')->constrained('products')->onDelete('cascade');
            $table->string('kode_produk', 50)->nullable();
            $table->string('nama_produk', 255)->nullable();
            $table->string('kategori', 100)->nullable();
            $table->string('tipe_produk', 50)->nullable();
            $table->decimal('harga_price_list', 15, 2);
            $table->decimal('diskon_produk', 5, 2)->default(0);
            $table->integer('qty')->default(1);
            $table->decimal('total', 15, 2);
            $table->timestamps();

            // Index untuk pengelompokkan berdasarkan no_penawaran
            $table->index('no_penawaran');
            
            // Composite index untuk pencarian lebih cepat
            $table->index(['no_penawaran', 'produk_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('penawaran_details');
    }
};