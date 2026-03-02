<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partner_kecamatan', function (Blueprint $table) {

            $table->string('tipe')->nullable()->after('nama_pic');
            $table->string('keanggotaan')->nullable()->after('upload_foto_npwp');

            $table->string('latitude')->nullable()->after('alamat');
            $table->string('longitude')->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('partner_kecamatan', function (Blueprint $table) {
            $table->dropColumn([
                'tipe',
                'keanggotaan',
                'latitude',
                'longitude',
            ]);
        });
    }
};
