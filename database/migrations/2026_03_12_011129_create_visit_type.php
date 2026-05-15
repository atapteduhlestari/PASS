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
        Schema::create('visit_type', function (Blueprint $table) {
            $table->id();
            $table->string('nama_visit', 20);
            $table->string('jenis_visit', 20);
            $table->string('slug', 12)->unique(); // Kolom slug unique
            $table->timestamps();
            
            // Optional: menambahkan index untuk pencarian lebih cepat
            $table->index('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visit_type');
    }
};