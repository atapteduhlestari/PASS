<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1️⃣ DROP FK LAMA JIKA ADA
        DB::statement("
            ALTER TABLE sbu_koordinator_wilayah
            DROP CONSTRAINT IF EXISTS sbu_koordinator_wilayah_provinsi_id_fkey
        ");

        // 2️⃣ UBAH KOLOM JADI STRING + NULLABLE (PENTING!)
        Schema::table('sbu_koordinator_wilayah', function (Blueprint $table) {
            $table->string('provinsi_id', 20)->nullable()->change();
        });

        // 3️⃣ BERSIHKAN DATA LAMA (SET NULL)
        DB::statement("
            UPDATE sbu_koordinator_wilayah
            SET provinsi_id = NULL
        ");

        // 4️⃣ TAMBAHKAN FK BARU
        Schema::table('sbu_koordinator_wilayah', function (Blueprint $table) {
            $table->foreign('provinsi_id')
                ->references('id')
                ->on('wilayah_indo')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE sbu_koordinator_wilayah
            DROP CONSTRAINT IF EXISTS sbu_koordinator_wilayah_provinsi_id_fkey
        ");
    }
};
