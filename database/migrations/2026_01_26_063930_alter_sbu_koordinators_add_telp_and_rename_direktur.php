<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('sbu_koordinators', function (Blueprint $table) {
            $table->string('penanggung_jawab')->nullable()->after('nama_sbu');
            $table->string('telp')->nullable()->after('email');
        });

        // isi data lama (ambil dari direktur)
        DB::statement("
        UPDATE sbu_koordinators
        SET penanggung_jawab = direktur
        WHERE penanggung_jawab IS NULL
    ");

        Schema::table('sbu_koordinators', function (Blueprint $table) {
            $table->dropColumn('direktur');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sbu_koordinators', function (Blueprint $table) {
            $table->string('direktur')->nullable();
            $table->dropColumn(['penanggung_jawab', 'telp']);
        });
    }
};
