<?php

namespace App\Http\Controllers\Ajax;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\WilayahIndo;
use App\Http\Controllers\Controller;

class WilayahAjaxController extends Controller
{
    /**
     * PROVINSI BY SBU
     */
    public function provinsiBySbu($sbuId)
    {
        return WilayahIndo::query()
            ->join('sbu_koordinator_wilayah as skw', 'skw.provinsi_id', '=', 'wilayah_indo.id')
            ->where('skw.sbu_koordinator_id', $sbuId)
            ->where('wilayah_indo.tipe', 'provinsi')
            ->select([
                'wilayah_indo.id',
                'wilayah_indo.nama'
            ])
            ->distinct()
            ->orderBy('wilayah_indo.nama')
            ->get();
    }

    public function kabupatenByProvinsi($provinsiId)
    {
        return WilayahIndo::where('parent_id', $provinsiId)
            ->where('tipe', 'kabupaten')
            ->select('id', 'nama')
            ->orderBy('nama')
            ->get();
    }
}
