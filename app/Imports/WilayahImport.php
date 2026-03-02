<?php

namespace App\Imports;

use App\Models\WilayahIndo;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class WilayahImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            // Skip header
            if ($index === 0) {
                continue;
            }

            $id        = trim((string) ($row[0] ?? ''));
            $parent_id = trim((string) ($row[1] ?? '')) ?: null;
            $tipe      = trim($row[2] ?? '');
            $jenis     = trim($row[3] ?? '') ?: null;
            $nama      = trim($row[4] ?? '');

            if (!$id || !$tipe || !$nama) {
                continue;
            }

            WilayahIndo::updateOrCreate(
                ['id' => $id],
                [
                    'parent_id' => $parent_id,
                    'tipe'      => $tipe,
                    'jenis'     => $jenis,
                    'nama'      => $nama,
                ]
            );
        }
    }
}
