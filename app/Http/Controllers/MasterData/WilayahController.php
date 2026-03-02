<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Imports\WilayahImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class WilayahController extends Controller
{
    public function import(Request $request)
    {

        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new WilayahImport, $request->file('file'));

        return response()->json([
            'message' => 'Import wilayah berhasil'
        ]);
    }
}
