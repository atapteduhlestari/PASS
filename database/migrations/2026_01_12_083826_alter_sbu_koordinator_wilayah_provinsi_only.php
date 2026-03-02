<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sbu_koordinator_wilayah', function (Blueprint $table) {

            // Hapus UNIQUE lama
            $table->dropUnique('sbu_wilayah_unique');

            // Tambah UNIQUE baru: provinsi HARUS unik
            $table->unique('provinsi_id', 'unique_provinsi_sbu');
        });
    }

    public function down(): void
    {
        Schema::table('sbu_koordinator_wilayah', function (Blueprint $table) {

            $table->dropUnique('unique_provinsi_sbu');

            $table->unique(
                ['sbu_koordinator_id', 'provinsi_id', 'kabupaten_id'],
                'sbu_wilayah_unique'
            );
        });
    }
};
