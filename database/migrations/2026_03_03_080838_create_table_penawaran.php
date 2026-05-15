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
        Schema::create('penawaran', function (Blueprint $table) {
            $table->id();
            
            // Informasi dasar penawaran
            $table->string('tanggal_penawaran');
            $table->string('tipe_penawaran');
            $table->string('revisi_penawaran')->nullable();
            $table->string('no_penawaran')->unique();
            
            // Informasi proyek
            $table->string('info_proyek')->nullable();
            $table->string('no_proyek')->nullable();
            $table->string('nama_proyek');
            $table->text('perihal_penawaran')->nullable();
            
            // Informasi customer
            $table->string('penawaran_kepada');
            $table->string('kontak_customer')->nullable();
            $table->string('no_hp_customer')->nullable();
            $table->text('alamat')->nullable();
            
            // Informasi user
            $table->string('user_create')->nullable();
            $table->timestamp('tgl_create')->nullable();
            $table->string('user_update')->nullable();
            $table->timestamp('tgl_update')->nullable();
            
            // Informasi keuangan
            $table->decimal('sub_total', 15, 2)->default(0);
            $table->decimal('diskon_header', 10, 2)->default(0);
            $table->decimal('harga_diskon', 15, 2)->default(0);
            $table->decimal('ppn', 10, 2)->default(0);
            $table->decimal('total_harga', 15, 2)->default(0);
            
            // Catatan
            $table->text('catatan')->nullable();
            
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penawaran');
    }
};