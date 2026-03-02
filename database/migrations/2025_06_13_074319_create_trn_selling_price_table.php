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
        // Schema::create('trn_selling_price', function (Blueprint $table) {
        //     $table->id();
        //     $table->unsignedBigInteger('forecast_id');
        //     $table->integer('total_produk')->default(0);
        //     $table->double('total_harga_jual')->default(0);
        //     $table->unsignedBigInteger('create_user')->nullable();
        //     $table->timestamp('create_date')->nullable();
        //     $table->unsignedBigInteger('update_user')->nullable();
        //     $table->timestamp('update_date')->nullable();

        //     $table->foreign('forecast_id')->references('forecast_id')->on('trn_forecast_sales')->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('trn_selling_price');
    }
};
