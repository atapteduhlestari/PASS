<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partners', function (Blueprint $table) {

            /* =========================
             * RENAME COLUMN
             * ========================= */
            $table->renameColumn('nama_partner', 'nama_perusahaan');

            /* =========================
             * DATA UMUM
             * ========================= */
            $table->string('tipe')->default('kontraktor')->after('nama_perusahaan');
            $table->string('nama_pic')->change();

            /* =========================
             * IDENTITAS
             * ========================= */
            $table->string('no_ktp')->nullable()->after('no_hp');
            $table->string('upload_foto_ktp')->nullable();
            $table->string('no_npwp')->nullable();
            $table->string('upload_foto_npwp')->nullable();

            $table->string('keanggotaan')->nullable(); // IAI / KADIN / HIPMI

            /* =========================
             * ALAMAT + MAPS
             * ========================= */
            $table->text('alamat')->change();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            /* =========================
             * FOTO
             * ========================= */
            $table->string('upload_foto_pribadi')->nullable();
            $table->string('upload_foto_kantor')->nullable();

            /* =========================
             * STATUS PARTNER
             * ========================= */
            $table->string('status_partner')->default('calon');

            /* =========================
             * KONTRAK
             * ========================= */
            $table->string('nomor_kontrak')->nullable();
            $table->date('masa_berlaku_kontrak')->nullable();
            $table->date('mulai_bergabung')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->renameColumn('nama_perusahaan', 'nama_partner');

            $table->dropColumn([
                'tipe',
                'no_ktp',
                'upload_foto_ktp',
                'no_npwp',
                'upload_foto_npwp',
                'keanggotaan',
                'latitude',
                'longitude',
                'upload_foto_pribadi',
                'upload_foto_kantor',
                'status_partner',
                'nomor_kontrak',
                'masa_berlaku_kontrak',
                'mulai_bergabung',
            ]);
        });
    }
};
