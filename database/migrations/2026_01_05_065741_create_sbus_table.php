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
        Schema::create('sbus', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_sbu');
            $table->string('nama_direktur');
            $table->text('alamat');
            $table->string('no_hp');
            $table->unsignedBigInteger('provinsi_id');
            $table->unsignedBigInteger('kabupaten_id');
            $table->timestamps();

            $table->foreign('provinsi_id')->references('id')->on('wilayah_indo');
            $table->foreign('kabupaten_id')->references('id')->on('wilayah_indo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sbus');
    }
};
