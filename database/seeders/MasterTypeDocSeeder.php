<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterTypeDoc;

class MasterTypeDocSeeder extends Seeder
{
    public function run(): void
    {
        $documents = [
            [
                'slug' => 'project-register-gambar',
                'type_doc' => 'Gambar Project',
                'type_transaksi' => 'PR',
                'nama' => 'Gambar Project',
            ],
            [
                'slug' => 'project-register-rab',
                'type_doc' => 'RAB',
                'type_transaksi' => 'PR',
                'nama' => 'RAB Project',
            ],
        ];

        foreach ($documents as $document) {
            MasterTypeDoc::updateOrCreate(
                ['slug' => $document['slug']],
                $document
            );
        }
        
        $this->command->info('Master Type Documents seeded successfully!');
    }
}