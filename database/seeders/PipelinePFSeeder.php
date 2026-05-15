<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PipelinePFSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pfs = [
            ['pf_percent' => 5, 'pf_name' => 'Collect Data', 'order' => 1],
            ['pf_percent' => 10, 'pf_name' => 'Presentasi Awal', 'order' => 2],
            ['pf_percent' => 15, 'pf_name' => 'Presentasi Lebih Detail', 'order' => 3],
            ['pf_percent' => 20, 'pf_name' => 'Collect Gambar', 'order' => 4],
            ['pf_percent' => 25, 'pf_name' => 'Hitung BoQ', 'order' => 5],
            ['pf_percent' => 30, 'pf_name' => 'Penawaran I', 'order' => 6],
            ['pf_percent' => 35, 'pf_name' => 'Spec Unique', 'order' => 7],
            ['pf_percent' => 40, 'pf_name' => 'Komparasi Dengan Kompetitor', 'order' => 8],
            ['pf_percent' => 45, 'pf_name' => 'Spec Masuk ke dalam RKS (Rencana Kerja & Syarat)', 'order' => 9],
            ['pf_percent' => 50, 'pf_name' => 'Dokumen Tender', 'order' => 10],
            ['pf_percent' => 55, 'pf_name' => 'Proses Tender', 'order' => 11],
            ['pf_percent' => 60, 'pf_name' => 'Tender Klarifikasi', 'order' => 12],
            ['pf_percent' => 65, 'pf_name' => 'Penawaran II', 'order' => 13],
            ['pf_percent' => 70, 'pf_name' => 'Penentuan Pemenang Tender', 'order' => 14],
            ['pf_percent' => 75, 'pf_name' => 'Penawaran III', 'order' => 15],
            ['pf_percent' => 80, 'pf_name' => 'Negosiasi', 'order' => 16],
            ['pf_percent' => 85, 'pf_name' => 'Draft Kontrak', 'order' => 17],
            ['pf_percent' => 90, 'pf_name' => 'Tanda Tangan Kontrak', 'order' => 18],
            ['pf_percent' => 95, 'pf_name' => 'Terima Down Payment', 'order' => 19],
            ['pf_percent' => 100, 'pf_name' => 'Kirim Barang', 'order' => 20],
        ];

        foreach ($pfs as $pf) {
            DB::table('mst_pipeline_pf')->insert(array_merge($pf, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}