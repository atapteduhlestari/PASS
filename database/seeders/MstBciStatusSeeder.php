<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MstBciStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            // bci_stage_id = 1 (Lose)
            ['bci_stage_id' => 1, 'bci_status_name' => 'Proyek Tidak Lanjut', 'order' => 1],
            ['bci_stage_id' => 1, 'bci_status_name' => 'Kalah Harga', 'order' => 2],
            ['bci_stage_id' => 1, 'bci_status_name' => 'Tidak Memenuhi Syarat', 'order' => 3],
            
            // bci_stage_id = 2 (Kompetisi)
            ['bci_stage_id' => 2, 'bci_status_name' => 'Identifikasi Pesaing', 'order' => 1],
            ['bci_stage_id' => 2, 'bci_status_name' => 'Analisis Kompetitor', 'order' => 2],
            ['bci_stage_id' => 2, 'bci_status_name' => 'Strategi Kompetisi', 'order' => 3],
            
            // bci_stage_id = 3 (Konsep)
            ['bci_stage_id' => 3, 'bci_status_name' => 'Penyusunan Konsep', 'order' => 1],
            ['bci_stage_id' => 3, 'bci_status_name' => 'Review Konsep', 'order' => 2],
            ['bci_stage_id' => 3, 'bci_status_name' => 'Finalisasi Konsep', 'order' => 3],
            
            // bci_stage_id = 4 (Design)
            ['bci_stage_id' => 4, 'bci_status_name' => 'Desain Awal', 'order' => 1],
            ['bci_stage_id' => 4, 'bci_status_name' => 'Desain Detail', 'order' => 2],
            ['bci_stage_id' => 4, 'bci_status_name' => 'Review Desain', 'order' => 3],
            
            // bci_stage_id = 5 (Dokumentasi & Lelang)
            ['bci_stage_id' => 5, 'bci_status_name' => 'Persiapan Dokumen', 'order' => 1],
            ['bci_stage_id' => 5, 'bci_status_name' => 'Penyusunan RAB', 'order' => 2],
            ['bci_stage_id' => 5, 'bci_status_name' => 'Pengajuan Penawaran', 'order' => 3],
            
            // bci_stage_id = 6 (Pasca Lelang)
            ['bci_stage_id' => 6, 'bci_status_name' => 'Evaluasi Hasil Lelang', 'order' => 1],
            ['bci_stage_id' => 6, 'bci_status_name' => 'Negosiasi Pasca Lelang', 'order' => 2],
            ['bci_stage_id' => 6, 'bci_status_name' => 'Klarifikasi Teknis', 'order' => 3],
            
            // bci_stage_id = 7 (Main Con Terpilih)
            ['bci_stage_id' => 7, 'bci_status_name' => 'Verifikasi Main Con', 'order' => 1],
            ['bci_stage_id' => 7, 'bci_status_name' => 'Koordinasi dengan Main Con', 'order' => 2],
            ['bci_stage_id' => 7, 'bci_status_name' => 'Kontrak dengan Main Con', 'order' => 3],
            
            // bci_stage_id = 8 (Sub Con Terpilih)
            ['bci_stage_id' => 8, 'bci_status_name' => 'Seleksi Sub Con', 'order' => 1],
            ['bci_stage_id' => 8, 'bci_status_name' => 'Negosiasi dengan Sub Con', 'order' => 2],
            ['bci_stage_id' => 8, 'bci_status_name' => 'Kontrak dengan Sub Con', 'order' => 3],
            
            // bci_stage_id = 9 (Konstruksi)
            ['bci_stage_id' => 9, 'bci_status_name' => 'Persiapan Konstruksi', 'order' => 1],
            ['bci_stage_id' => 9, 'bci_status_name' => 'Pelaksanaan Konstruksi', 'order' => 2],
            ['bci_stage_id' => 9, 'bci_status_name' => 'Monitoring Konstruksi', 'order' => 3],
            
            // bci_stage_id = 10 (Win)
            ['bci_stage_id' => 10, 'bci_status_name' => 'Proyek Dimenangkan', 'order' => 1],
            ['bci_stage_id' => 10, 'bci_status_name' => 'Kontrak Ditandatangani', 'order' => 2],
            ['bci_stage_id' => 10, 'bci_status_name' => 'Proyek Dimulai', 'order' => 3],
        ];
        
        // Insert data ke tabel
        foreach ($statuses as $status) {
            DB::table('mst_bci_status')->insert([
                'bci_stage_id' => $status['bci_stage_id'],
                'bci_status_name' => $status['bci_status_name'],
                'description' => $status['bci_status_name'],
                'order' => $status['order'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        $this->command->info('BCI Status seeded successfully!');
    }
}