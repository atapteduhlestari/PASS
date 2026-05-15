<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            // 1. End User - Home Owner (customer_type_id = 1)
            [
                'partner_id' => 38,
                'sbu_koordinator_id' => 9,
                'customer_type_id' => 1,
                'company_name' => '',
                'customer_name' => 'Budi Hartono',
                'email' => 'budihartono@gmail.com',
                'phone' => '081234567890',
                'address' => 'Jl. Flamboyan No. 12, Pontianak Barat',
                'npwp' => '11.111.111.1-617.000',
                'latitude' => '-0.032024',
                'longitude' => '109.342377',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 2. B2B - Arsitek/Consultant (customer_type_id = 2)
            [
                'partner_id' => 38,
                'sbu_koordinator_id' => 9,
                'customer_type_id' => 2,
                'company_name' => 'CV. Arthayasa Staka',
                'customer_name' => 'Ir. Andi Wijaya',
                'email' => 'andi@arthayasa.co.id',
                'phone' => '081234567891',
                'address' => 'Jl. Gajah Mada No. 45, Pontianak Barat',
                'npwp' => '12.345.678.1-617.000',
                'latitude' => '-0.029288',
                'longitude' => '109.338991',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 3. B2B - Contractor (customer_type_id = 3)
            [
                'partner_id' => 38,
                'sbu_koordinator_id' => 9,
                'customer_type_id' => 3,
                'company_name' => 'CV. Bangun Pontianak Jaya',
                'customer_name' => 'Budi Santoso, S.T.',
                'email' => 'budi@bangunpontianakjaya.com',
                'phone' => '081234567892',
                'address' => 'Jl. Gajah Mada No. 10, Pontianak Barat',
                'npwp' => '12.345.678.2-617.000',
                'latitude' => '-0.027419',
                'longitude' => '109.338991',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 4. B2B - Project Worker (customer_type_id = 4)
            [
                'partner_id' => 38,
                'sbu_koordinator_id' => 9,
                'customer_type_id' => 4,
                'company_name' => 'PT. Tenaga Proyek Nusantara',
                'customer_name' => 'Joko Susilo',
                'email' => 'joko@tenagaproyek.com',
                'phone' => '081234567893',
                'address' => 'Jl. Budi Utomo No. 15, Pontianak Utara',
                'npwp' => '12.345.678.3-617.000',
                'latitude' => '-0.000000',
                'longitude' => '109.350000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 5. B2B - Maintenance Team (customer_type_id = 5)
            [
                'partner_id' => 38,
                'sbu_koordinator_id' => 9,
                'customer_type_id' => 5,
                'company_name' => 'CV. Perawatan Bangunan',
                'customer_name' => 'Haryanto',
                'email' => 'haryanto@perawatanbangunan.com',
                'phone' => '081234567894',
                'address' => 'Jl. Merdeka No. 18, Pontianak Kota',
                'npwp' => '12.345.678.4-617.000',
                'latitude' => '-0.023683',
                'longitude' => '109.341960',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 6. B2B - Teacher (customer_type_id = 6)
            [
                'partner_id' => 38,
                'sbu_koordinator_id' => 9,
                'customer_type_id' => 6,
                'company_name' => 'SMK Negeri 2 Pontianak',
                'customer_name' => 'Dr. Hj. Siti Aisyah, M.Pd.',
                'email' => 'siti.aisyah@smkn2-ptk.sch.id',
                'phone' => '081234567895',
                'address' => 'Jl. Lintas Pontianak Km. 5, Pontianak Timur',
                'npwp' => '12.345.678.5-617.000',
                'latitude' => '-0.015000',
                'longitude' => '109.360000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 7. B2B - Office Worker (customer_type_id = 7)
            [
                'partner_id' => 38,
                'sbu_koordinator_id' => 9,
                'customer_type_id' => 7,
                'company_name' => 'PT. Perkantoran Pontianak',
                'customer_name' => 'Dian Purnama, S.E.',
                'email' => 'dian@perkantoranptk.com',
                'phone' => '081234567896',
                'address' => 'Jl. Merdeka No. 50, Pontianak Kota',
                'npwp' => '12.345.678.6-617.000',
                'latitude' => '-0.024000',
                'longitude' => '109.342000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 8. B2B - Building Manager (customer_type_id = 8)
            [
                'partner_id' => 38,
                'sbu_koordinator_id' => 9,
                'customer_type_id' => 8,
                'company_name' => 'PT. Properti Manajemen',
                'customer_name' => 'Ir. Lukman Hakim',
                'email' => 'lukman@propertimanajemen.com',
                'phone' => '081234567897',
                'address' => 'Jl. Tanjungpura No. 25, Pontianak Kota',
                'npwp' => '12.345.678.7-617.000',
                'latitude' => '-0.021729',
                'longitude' => '109.344567',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 9. B2B - Technical Goods User (customer_type_id = 9)
            [
                'partner_id' => 38,
                'sbu_koordinator_id' => 9,
                'customer_type_id' => 9,
                'company_name' => 'PT. Teknika Solusi',
                'customer_name' => 'Ir. Heri Setiawan',
                'email' => 'heri@teknikasolusi.com',
                'phone' => '081234567898',
                'address' => 'Jl. Raya Pontianak Km. 5, Pontianak Barat',
                'npwp' => '12.345.678.8-617.000',
                'latitude' => '-0.040000',
                'longitude' => '109.320000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 10. B2B - Building Material Store (customer_type_id = 10)
            [
                'partner_id' => 38,
                'sbu_koordinator_id' => 9,
                'customer_type_id' => 10,
                'company_name' => 'UD. Sumber Makmur',
                'customer_name' => 'H. Sumarno',
                'email' => 'sumarno@sumbermakmur.com',
                'phone' => '081234567899',
                'address' => 'Jl. Gajah Mada No. 100, Pontianak Barat',
                'npwp' => '12.345.678.9-617.000',
                'latitude' => '-0.026000',
                'longitude' => '109.339000',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('customers')->insert($customers);
    }
}