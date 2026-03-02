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
        // Schema::create('trn_selling_price_det', function (Blueprint $table) {
        //     $table->id();
        //     $table->unsignedBigInteger('selling_price_id');
        //     $table->unsignedInteger('menu_id');
        //     $table->double('hpp_final')->default(0);
        //     $table->double('margin_percent')->default(0);
        //     $table->double('margin_value')->default(0);
        //     $table->double('target_price')->nullable();
        //     $table->double('harga_setelah_margin')->default(0);
        //     $table->double('diskon_percent')->default(0);
        //     $table->double('nilai_diskon')->default(0);
        //     $table->double('pajak_percent')->default(0);
        //     $table->double('nilai_pajak')->default(0);
        //     $table->double('harga_jual_final')->default(0);
        //     $table->timestamps();

        //     $table->foreign('selling_price_id')->references('id')->on('trn_selling_price')->onDelete('cascade');
        //     $table->foreign('menu_id')->references('menu_id')->on('mst_menu')->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('trn_selling_price_det');
    }
};
