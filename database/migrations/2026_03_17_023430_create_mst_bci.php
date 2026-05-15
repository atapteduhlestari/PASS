<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mst_bci', function (Blueprint $table) {
            // Primary key
            $table->id();
            
            // Kolom utama - sesuai query
            $table->integer('bci_stage')->default(0); // Persentase 0-100
            $table->string('bci_status', 50)->nullable(); // Status BCI
            
            // Kolom tambahan untuk kelengkapan
            $table->string('nama_bci', 100)->nullable(); // Nama lengkap BCI
            $table->string('kode_bci', 20)->nullable()->unique(); // Kode unik
            $table->text('deskripsi')->nullable();
            
            // Warna untuk UI
            $table->string('warna', 20)->nullable()->default('#3b82f6');
            
            // Urutan
            $table->integer('urutan')->default(0);
            
            // Status aktif
            $table->boolean('is_active')->default(true);
            
            // User tracking
            $table->unsignedBigInteger('user_create')->nullable();
            $table->unsignedBigInteger('user_update')->nullable();
            
            // Timestamps
            $table->timestamp('create_at')->nullable();
            $table->timestamp('update_at')->nullable();
            
            // Indexes
            $table->index('bci_stage');
            $table->index('bci_status');
            $table->index('urutan');
            $table->index('is_active');
        });

        // Insert data BCI sesuai query
        DB::table('mst_bci')->insert([
            [
                'bci_stage' => 0,
                'bci_status' => 'Lose',
                'nama_bci' => 'Lose',
                'kode_bci' => 'LOSE',
                'warna' => '#ef4444', // Merah
                'urutan' => 1,
                'deskripsi' => 'Proyek tidak dimenangkan / kalah',
                'create_at' => now()
            ],
            [
                'bci_stage' => 10,
                'bci_status' => 'Kompetisi',
                'nama_bci' => 'Kompetisi',
                'kode_bci' => 'KOMP',
                'warna' => '#94a3b8', // Abu-abu
                'urutan' => 2,
                'deskripsi' => 'Tahap kompetisi / persaingan',
                'create_at' => now()
            ],
            [
                'bci_stage' => 20,
                'bci_status' => 'Konsep',
                'nama_bci' => 'Konsep',
                'kode_bci' => 'KONSEP',
                'warna' => '#60a5fa', // Biru muda
                'urutan' => 3,
                'deskripsi' => 'Tahap pengembangan konsep',
                'create_at' => now()
            ],
            [
                'bci_stage' => 30,
                'bci_status' => 'Design',
                'nama_bci' => 'Design',
                'kode_bci' => 'DESIGN',
                'warna' => '#3b82f6', // Biru
                'urutan' => 4,
                'deskripsi' => 'Tahap perancangan / design',
                'create_at' => now()
            ],
            [
                'bci_stage' => 40,
                'bci_status' => 'Dokumentasi & Lelang',
                'nama_bci' => 'Dokumentasi & Lelang',
                'kode_bci' => 'DOKLELANG',
                'warna' => '#8b5cf6', // Ungu
                'urutan' => 5,
                'deskripsi' => 'Tahap dokumentasi dan proses lelang',
                'create_at' => now()
            ],
            [
                'bci_stage' => 50,
                'bci_status' => 'Pasca Lelang',
                'nama_bci' => 'Pasca Lelang',
                'kode_bci' => 'PASCALELANG',
                'warna' => '#ec4899', // Pink
                'urutan' => 6,
                'deskripsi' => 'Tahap setelah lelang',
                'create_at' => now()
            ],
            [
                'bci_stage' => 60,
                'bci_status' => 'Main Con Terpilih',
                'nama_bci' => 'Main Con Terpilih',
                'kode_bci' => 'MAINCON',
                'warna' => '#f59e0b', // Orange
                'urutan' => 7,
                'deskripsi' => 'Kontraktor utama terpilih',
                'create_at' => now()
            ],
            [
                'bci_stage' => 70,
                'bci_status' => 'Sub Con Terpilih',
                'nama_bci' => 'Sub Con Terpilih',
                'kode_bci' => 'SUBCON',
                'warna' => '#10b981', // Hijau
                'urutan' => 8,
                'deskripsi' => 'Sub kontraktor terpilih',
                'create_at' => now()
            ],
            [
                'bci_stage' => 80,
                'bci_status' => 'Konstruksi',
                'nama_bci' => 'Konstruksi',
                'kode_bci' => 'KONSTRUKSI',
                'warna' => '#059669', // Hijau tua
                'urutan' => 9,
                'deskripsi' => 'Tahap konstruksi / pembangunan',
                'create_at' => now()
            ],
            [
                'bci_stage' => 100,
                'bci_status' => 'Win',
                'nama_bci' => 'Win',
                'kode_bci' => 'WIN',
                'warna' => '#047857', // Hijau gelap
                'urutan' => 10,
                'deskripsi' => 'Proyek dimenangkan',
                'create_at' => now()
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_bci');
    }
};