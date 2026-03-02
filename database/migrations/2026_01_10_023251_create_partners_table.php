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
        Schema::create('partners', function (Blueprint $table) {
            $table->id(); // auto increment internal

            // ID bisnis berbasis wilayah (kode provinsi + kab/kota)
            $table->string('kode_partner', 10)->unique();

            $table->string('nama_partner');
            $table->string('npwp')->nullable();
            $table->string('nama_pic')->nullable();
            $table->string('email')->unique();
            $table->string('no_hp')->nullable();
            $table->text('alamat')->nullable();
            $table->string('kode_pos', 10)->nullable();

            // Wilayah → string agar cocok dengan wilayah_indo.id
            $table->string('provinsi_id', 10);
            $table->string('kabupaten_id', 10);

            // Relasi SBU
            $table->foreignId('sbu_koordinator_id')
                ->constrained()
                ->restrictOnDelete();

            // Login
            $table->string('password');

            // Bisnis
            $table->enum('syarat_pembayaran', [
                'CBD',        // Cash Before Delivery (default)
                'TERMIN_30'
            ])->default('CBD');

            $table->boolean('is_active')->default(true);

            // Dokumen kontrak
            $table->string('file_kontrak')->nullable();

            $table->timestamps();

            // Foreign key untuk provinsi dan kabupaten/kota
            $table->foreign('provinsi_id')
                ->references('id')
                ->on('wilayah_indo')
                ->restrictOnDelete();

            $table->foreign('kabupaten_id')
                ->references('id')
                ->on('wilayah_indo')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
