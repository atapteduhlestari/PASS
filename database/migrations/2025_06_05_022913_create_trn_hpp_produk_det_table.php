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
        // Schema::create('trn_hpp_produk_det', function (Blueprint $table) {
        //     $table->id();
        //     $table->unsignedBigInteger('hpp_produk_id'); // FK ke trn_hpp_produk
        //     $table->unsignedBigInteger('product_id');    // Bahan baku
        //     $table->decimal('hpp_price', 15, 2)->default(0); // Harga bahan dari forecast pembelian
        //     $table->string('keterangan')->nullable();
        //     $table->timestamps();

        //     // Foreign key constraints (optional)
        //     $table->foreign('hpp_produk_id')->references('id')->on('trn_hpp_produk')->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('trn_hpp_produk_det');
    }
};
