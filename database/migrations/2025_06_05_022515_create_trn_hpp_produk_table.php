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
        // Schema::create('trn_hpp_produk', function (Blueprint $table) {
        //     $table->id();
        //     $table->unsignedBigInteger('menu_id');        // Produk / menu id
        //     $table->unsignedBigInteger('forecast_id');    // Forecast penjualan
        //     $table->decimal('total_bahan', 15, 2)->default(0);  // Total hpp bahan
        //     $table->decimal('total_biaya', 15, 2)->default(0);  // Total biaya tambahan
        //     $table->decimal('hpp_final', 15, 2)->default(0);     // Total akhir HPP
        //     $table->timestamps();

        //     // Foreign key constraints (optional)
        //     $table->foreign('menu_id')->references('menu_id')->on('mst_menu')->onDelete('cascade');
        //     $table->foreign('forecast_id')->references('forecast_id')->on('trn_forecast_sales')->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('trn_hpp_produk');
    }
};
