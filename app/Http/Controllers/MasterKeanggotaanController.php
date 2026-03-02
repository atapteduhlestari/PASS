<?php

namespace App\Http\Controllers;

use App\Models\MasterKeanggotaan;
use Illuminate\Http\Request;

class MasterKeanggotaanController extends Controller
{
    /**
     * Display listing
     */
    public function index()
    {
        $data = MasterKeanggotaan::latest()->paginate(10);
        return view('master_keanggotaan.index', compact('data'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('master_keanggotaan.create');
    }

    /**
     * Store new data
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:20|unique:master_keanggotaan,kode',
            'nama' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        MasterKeanggotaan::create($request->all());

        return redirect()
            ->route('master-keanggotaan.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Show edit form
     */
    public function edit(MasterKeanggotaan $masterKeanggotaan)
    {
        return view('master_keanggotaan.edit', compact('masterKeanggotaan'));
    }

    /**
     * Update data
     */
    public function update(Request $request, MasterKeanggotaan $masterKeanggotaan)
    {
        $request->validate([
            'kode' => 'required|string|max:20|unique:master_keanggotaan,kode,' . $masterKeanggotaan->id,
            'nama' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $masterKeanggotaan->update($request->all());

        return redirect()
            ->route('master-keanggotaan.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Delete data (soft delete)
     */
    public function destroy(MasterKeanggotaan $masterKeanggotaan)
    {
        $masterKeanggotaan->delete();

        return redirect()
            ->route('master-keanggotaan.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
