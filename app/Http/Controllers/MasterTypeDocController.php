<?php

namespace App\Http\Controllers;

use App\Models\MasterTypeDoc;
use Illuminate\Http\Request;

class MasterTypeDocController extends Controller
{
    /**
     * Dropdown values
     */
    private $typeDoc = ['Gambar Project', 'RAB', 'RKS', 'Usulan RKS', 'Bon Pengantar Barang', 'Dokumen Pengiriman', 'Dokumen Penerimaan', 'Dokumen Bukti Pembayaran'];
    private $typeTransaksi = ['PL', 'SO', 'PR'];

    /**
     * List data
     */
    public function index()
    {
        $data = MasterTypeDoc::latest()->paginate(10);

        return view('master_type_doc.index', compact('data'));
    }

    /**
     * Form create
     */
    public function create()
    {
        $typeDoc = $this->typeDoc;
        $typeTransaksi = $this->typeTransaksi;

        return view('master_type_doc.create', compact('typeDoc', 'typeTransaksi'));
    }

    /**
     * Simpan data
     */
    public function store(Request $request)
    {
        // 🔥 PERBAIKAN 1: Validasi yang benar
        $validated = $request->validate([
            'type_doc' => 'required|in:' . implode(',', $this->typeDoc),
            'type_transaksi' => 'required|in:' . implode(',', $this->typeTransaksi),
            'nama' => 'required|string|max:255|unique:master_type_docs,nama'
        ]);

        MasterTypeDoc::create($validated);

        return redirect()
            ->route('admin.master-type-doc.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Detail data
     */
    public function show(MasterTypeDoc $masterTypeDoc)
    {
        return view('master_type_doc.show', compact('masterTypeDoc'));
    }

    /**
     * Form edit
     */
    public function edit(MasterTypeDoc $masterTypeDoc)
    {
        $typeDoc = $this->typeDoc;
        $typeTransaksi = $this->typeTransaksi;

        return view('master_type_doc.edit', compact(
            'masterTypeDoc',
            'typeDoc',
            'typeTransaksi'
        ));
    }

    /**
     * Update data
     */
    public function update(Request $request, MasterTypeDoc $masterTypeDoc)
    {
        // 🔥 PERBAIKAN 2: Validasi update dengan nilai yang benar
        $validated = $request->validate([
            'type_doc' => 'required|in:' . implode(',', $this->typeDoc),
            'type_transaksi' => 'required|in:' . implode(',', $this->typeTransaksi),
            'nama' => 'required|string|max:255|unique:master_type_docs,nama,' . $masterTypeDoc->id
        ]);

        $masterTypeDoc->update($validated);

        return redirect()
            ->route('admin.master-type-doc.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Hapus data
     */
    public function destroy(MasterTypeDoc $masterTypeDoc)
    {
        $masterTypeDoc->delete();

        return redirect()
            ->route('admin.master-type-doc.index')
            ->with('success', 'Data berhasil dihapus');
    }
}