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
        Schema::create('trn_biaya_operasional', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_biaya')->unique();
            $table->unsignedBigInteger('forecast_id');
            $table->date('tanggal');
            $table->timestamps();
        });

        Schema::create('trn_biaya_operasional_det', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('biaya_id');
            $table->string('name');
            $table->double('amount');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trn_biaya_operasional_det');
        Schema::dropIfExists('trn_biaya_operasional');
    }
};
