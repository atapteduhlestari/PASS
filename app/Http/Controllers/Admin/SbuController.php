<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sbu;
use App\Models\WilayahIndo;
use Illuminate\Http\Request;

class SbuController extends Controller
{
    public function index()
    {
        $sbus = Sbu::with(['provinsi', 'kabupaten'])->get();
        return view('admin.sbu.index', compact('sbus'));
    }

    public function create()
    {
        $provinsi = WilayahIndo::where('tipe', 'provinsi')->get();
        return view('admin.sbu.create', compact('provinsi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sbu' => 'required',
            'nama_direktur' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'provinsi_id' => 'required|exists:wilayah_indo,id',
            'kabupaten_id' => 'required|exists:wilayah_indo,id',
        ]);

        Sbu::create($request->all());

        return redirect()->route('admin.sbu.index')
            ->with('success', 'SBU berhasil ditambahkan');
    }
}
