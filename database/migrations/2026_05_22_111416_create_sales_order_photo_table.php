<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_order_photo', function (Blueprint $table) {
            $table->id();
            
            // Cara 1: Sebutkan nama tabel secara manual
            $table->foreignId('sales_order_tracking_id')
                  ->constrained('sales_order_tracking')  // ← kasih nama tabelnya
                  ->onDelete('cascade');
            
            $table->string('url_foto');
            $table->string('keterangan_foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_order_photo');
    }
};