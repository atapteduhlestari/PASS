<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterKeanggotaanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('master_keanggotaan')->insert([
            [
                'kode' => 'IAI',
                'nama' => null,
                'deskripsi' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'KADIN',
                'nama' => null,
                'deskripsi' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode' => 'HIPMI',
                'nama' => null,
                'deskripsi' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
