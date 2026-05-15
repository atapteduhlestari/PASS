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
        Schema::create('mst_pipeline_stage', function (Blueprint $table) {
            $table->id();
            $table->integer('stage_percent')->unique()->comment('Persentase tahapan pipeline');
            $table->string('stage_name', 100)->comment('Nama tahapan pipeline');
            $table->integer('order')->nullable()->comment('Urutan tampilan');
            $table->boolean('is_active')->default(true)->comment('Status aktif/tidak aktif');
            $table->text('description')->nullable()->comment('Deskripsi tambahan tahapan');
            $table->timestamps();
            
            // Index untuk performa query
            $table->index('stage_percent');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_pipeline_stage');
    }
};