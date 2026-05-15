<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PipelineStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stages = [
            ['stage_percent' => 0, 'stage_name' => 'Lose', 'order' => 1],
            ['stage_percent' => 10, 'stage_name' => 'Kompetisi', 'order' => 2],
            ['stage_percent' => 20, 'stage_name' => 'Konsep', 'order' => 3],
            ['stage_percent' => 30, 'stage_name' => 'Design', 'order' => 4],
            ['stage_percent' => 40, 'stage_name' => 'Dokumentasi & Lelang', 'order' => 5],
            ['stage_percent' => 50, 'stage_name' => 'Pasca Lelang', 'order' => 6],
            ['stage_percent' => 60, 'stage_name' => 'Main Con Terpilih', 'order' => 7],
            ['stage_percent' => 70, 'stage_name' => 'Sub Con Terpilih', 'order' => 8],
            ['stage_percent' => 80, 'stage_name' => 'Konstruksi', 'order' => 9],
            ['stage_percent' => 100, 'stage_name' => 'Win', 'order' => 10],
        ];

        foreach ($stages as $stage) {
            DB::table('mst_pipeline_stage')->insert(array_merge($stage, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}