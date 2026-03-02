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
        Schema::table('partners', function (Blueprint $table) {
            $table->date('masa_berlaku_kontrak_dari')->nullable()->after('nomor_kontrak');
            $table->date('masa_berlaku_kontrak_sampai')->nullable()->after('masa_berlaku_kontrak_dari');

            // (Opsional) hapus kolom lama kalau sudah tidak dipakai
            // $table->dropColumn('masa_berlaku_kontrak');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn(['masa_berlaku_kontrak_dari', 'masa_berlaku_kontrak_sampai']);
        });
    }
};
