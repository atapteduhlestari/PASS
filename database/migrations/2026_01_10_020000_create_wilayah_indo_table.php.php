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
        Schema::create('wilayah_indo', function (Blueprint $table) {
            $table->string('id', 10)->primary();
            $table->string('parent_id', 10)->nullable();
            $table->enum('tipe', ['provinsi', 'kabupaten']);
            $table->string('nama');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wilayah_indo');
    }
};
