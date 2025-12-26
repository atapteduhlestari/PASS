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
        Schema::create('trn_penyusutan_aset', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_biaya')->unique();
            $table->unsignedBigInteger('forecast_id');
            $table->date('tanggal');
            $table->timestamps();
        });

        Schema::create('trn_penyusutan_aset_det', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('biaya_id');
            $table->string('name');
            $table->double('amount');
            $table->integer('umur_bulan');
            $table->double('penyusutan_perbulan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trn_penyusutan_aset_det');
        Schema::dropIfExists('trn_penyusutan_aset');
    }
};
