<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sbu_koordinators', function (Blueprint $table) {
            $table->id();

            // Informasi utama
            $table->string('nama_sbu', 150);
            $table->string('direktur', 150)->nullable();
            $table->text('alamat')->nullable();
            $table->string('email', 150)->nullable();

            // Metadata
            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index('nama_sbu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sbu_koordinators');
    }
};
