<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sbu_koordinator_wilayah', function (Blueprint $table) {
            $table->id();

            // FK ke sbu_koordinators
            $table->foreignId('sbu_koordinator_id')
                ->constrained('sbu_koordinators')
                ->cascadeOnDelete();

            // FK ke wilayah_indo (BIGINT)
            $table->unsignedBigInteger('provinsi_id');
            $table->unsignedBigInteger('kabupaten_id')->nullable();

            $table->timestamps();

            // Foreign key wilayah
            $table->foreign('provinsi_id')
                ->references('id')
                ->on('wilayah_indo')
                ->restrictOnDelete();

            $table->foreign('kabupaten_id')
                ->references('id')
                ->on('wilayah_indo')
                ->restrictOnDelete();

            // Hindari duplikasi wilayah
            $table->unique([
                'sbu_koordinator_id',
                'provinsi_id',
                'kabupaten_id'
            ], 'sbu_wilayah_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sbu_koordinator_wilayah');
    }
};
