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
        Schema::create('mst_pipeline_items', function (Blueprint $table) {
            $table->id('pipeline_prod_id'); // SERIAL sebagai primary key
            
            // Foreign Keys
            $table->unsignedBigInteger('pipeline_id');
            $table->unsignedBigInteger('product_id')->nullable();
            
            // Informasi Produk
            $table->string('kode_produk', 50);
            $table->string('nama_produk', 255);
            $table->string('kategori', 20)->nullable();
            $table->string('unit', 20)->nullable();
            
            // Quantity dan Harga
            $table->decimal('qty', 8, 2)->default(0);
            $table->decimal('harga', 8, 2)->default(0);
            
            // Diskon
            $table->decimal('diskon_persen', 4, 2)->nullable()->default(0);
            $table->decimal('diskon_nominal', 8, 2)->nullable()->default(0);
            
            // Harga Setelah Diskon dan Jumlah
            $table->decimal('harga_setelah_diskon', 8, 2)->nullable()->default(0);
            $table->decimal('jumlah', 12, 2)->nullable()->default(0);
            
            // HPP (Harga Pokok Penjualan)
            $table->decimal('par_hpp', 4, 2)->nullable()->default(0)->comment('Persentase HPP');
            
            // User Tracking
            $table->integer('user_create')->nullable();
            $table->integer('user_update')->nullable();
            
            // Timestamps
            $table->timestamp('create_at')->nullable();
            $table->timestamp('update_at')->nullable();
            
            // Foreign Key Constraints
            $table->foreign('pipeline_id')
                  ->references('pipeline_id')
                  ->on('mst_pipeline')
                  ->onDelete('cascade');
            
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('set null');
            
            // Indexes untuk performa query
            $table->index('pipeline_id');
            $table->index('product_id');
            $table->index('kode_produk');
            $table->index('kategori');
            $table->index('user_create');
            $table->index('user_update');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_pipeline_items');
    }
};