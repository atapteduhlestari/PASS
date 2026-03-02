<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerTypeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // ===== END USER =====
            [
                'category' => 'End User',
                'name' => 'Home Owner',
                'description' => 'Pemilik rumah / hunian pribadi',
            ],

            // ===== B2B =====
            [
                'category' => 'B2B',
                'name' => 'Arsitek/Consultant',
                'description' => 'Arsitek atau konsultan perencana bangunan',
            ],
            [
                'category' => 'B2B',
                'name' => 'Contractor',
                'description' => 'Perusahaan atau individu pelaksana proyek konstruksi',
            ],
            [
                'category' => 'B2B',
                'name' => 'Project Worker',
                'description' => 'Tukang atau pekerja proyek lapangan',
            ],
            [
                'category' => 'B2B',
                'name' => 'Maintenance Team',
                'description' => 'Tim perawatan gedung/perusahaan',
            ],
            [
                'category' => 'B2B',
                'name' => 'Teacher',
                'description' => 'Guru/Dosen di sekolah atau universitas',
            ],
            [
                'category' => 'B2B',
                'name' => 'Office Worker',
                'description' => 'Pekerja kantor/gedung',
            ],
            [
                'category' => 'B2B',
                'name' => 'Building Manager',
                'description' => 'Pengelola atau pengurus gedung',
            ],
            [
                'category' => 'B2B',
                'name' => 'Technical Goods User',
                'description' => 'Orang yang rutin memakai barang-barang teknik',
            ],
            [
                'category' => 'B2B',
                'name' => 'Building Material Store',
                'description' => 'Toko bahan bangunan',
            ],
        ];

        foreach ($data as $row) {
            DB::table('customer_types')->insert([
                'category' => $row['category'],
                'name' => $row['name'],
                'description' => $row['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
