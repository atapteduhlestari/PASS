<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('products', function (Blueprint $table) {

            if (!Schema::hasColumn('products', 'harga_price_list')) {
                $table->decimal('harga_price_list', 15, 2)->default(0);
            }

            if (!Schema::hasColumn('products', 'harga_pokok_pembelian')) {
                $table->decimal('harga_pokok_pembelian', 15, 2)->default(0);
            }

            if (!Schema::hasColumn('products', 'tipe_produk')) {
                $table->string('tipe_produk')->nullable();
            }

            if (!Schema::hasColumn('products', 'photo_produk')) {
                $table->string('photo_produk')->nullable();
            }

            if (!Schema::hasColumn('products', 'spesifikasi_produk')) {
                $table->text('spesifikasi_produk')->nullable();
            }

            if (!Schema::hasColumn('products', 'deskripsi_produk')) {
                $table->text('deskripsi_produk')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {

            $table->dropColumn([
                'harga_price_list',
                'harga_pokok_pembelian',
                'tipe_produk',
                'photo_produk',
                'spesifikasi_produk',
                'deskripsi_produk',
            ]);
        });
    }
};
