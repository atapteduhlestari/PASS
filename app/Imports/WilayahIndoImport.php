<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\{
    ToCollection,
    WithHeadingRow,
    WithChunkReading
};

class WilayahIndoImport implements
    ToCollection,
    WithHeadingRow,
    WithChunkReading
{
    public function collection($rows)
    {
        $data = [];

        foreach ($rows as $row) {

            if (empty($row['id']) || empty($row['tipe_wilayah'])) {
                continue;
            }

            $id   = str_pad(trim($row['id']), 2, '0', STR_PAD_LEFT);
            $nama = trim($row['nama_wilayah']);
            $tipe = strtolower(trim($row['tipe_wilayah']));

            // PROVINSI
            if ($tipe === 'provinsi') {
                $data[] = [
                    'id'        => $id,
                    'parent_id' => null,
                    'tipe'      => 'provinsi',
                    'nama'      => $nama,
                ];
            }

            // KABUPATEN
            if ($tipe === 'kabupaten') {
                $data[] = [
                    'id'        => $id,
                    'parent_id' => substr($id, 0, 2),
                    'tipe'      => 'kabupaten',
                    'nama'      => $nama,
                ];
            }
        }

        if ($data) {
            DB::table('wilayah_indo')->upsert(
                $data,
                ['id'],
                ['parent_id', 'tipe', 'nama']
            );
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
