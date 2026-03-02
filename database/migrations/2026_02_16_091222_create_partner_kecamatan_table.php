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
        Schema::create('partner_kecamatan', function (Blueprint $table) {
            $table->id();

            // relasi ke partner induk
            $table->unsignedBigInteger('partner_induk_id');

            // wilayah
            $table->string('provinsi_id');
            $table->string('kabupaten_id');
            $table->string('kecamatan_id');

            // identitas
            $table->string('kode_partner')->unique();
            $table->string('nama_perusahaan');
            $table->string('email')->nullable();

            // legalitas
            $table->string('no_ktp')->nullable();
            $table->string('upload_foto_ktp')->nullable();
            $table->string('no_npwp')->nullable();
            $table->string('upload_foto_npwp')->nullable();

            // relasi organisasi
            $table->unsignedBigInteger('sbu_koordinator_id')->nullable();

            // status
            $table->string('status_partner')->default('aktif');
            $table->boolean('is_active')->default(true);

            // foto
            $table->string('upload_foto_pribadi')->nullable();
            $table->string('upload_foto_kantor')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_kecamatan');
    }
};
