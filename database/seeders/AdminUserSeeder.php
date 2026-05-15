<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Partner A',
            'email' => 'partner@contoh.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(), // Jika ada kolom verifikasi
            'role' => 'partner', // Jika ada kolom role
            'partner_id' => '1',
        ]);
        
        $this->command->info('Admin user berhasil dibuat!');
    }
}