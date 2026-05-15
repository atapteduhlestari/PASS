<?php

namespace App\Http\Controllers;

use App\Models\VisitType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class VisitTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = VisitType::query();

        // Fitur pencarian
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('nama_visit', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('jenis_visit', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Filter berdasarkan jenis visit
        if ($request->has('jenis_visit') && !empty($request->jenis_visit)) {
            $query->where('jenis_visit', $request->jenis_visit);
        }

        // Sorting
        $query->orderBy('nama_visit', 'asc');

        // Pagination
        $visitTypes = $query->paginate(10)->withQueryString();
        
        // Ambil daftar jenis untuk filter dropdown
        $jenisList = VisitType::getDistinctJenis();

        return view('visit-types.index', compact('visitTypes', 'jenisList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Opsi jenis visit (bisa juga diambil dari database atau konstanta)
        $jenisOptions = ['Rutin', 'Non-Rutin', 'Layanan', 'Emergency'];
        
        return view('visit-types.create', compact('jenisOptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_visit' => 'required|string|max:20|unique:visit_type,nama_visit',
            'jenis_visit' => 'required|string|max:20',
        ]);

        VisitType::create([
            'nama_visit' => $request->nama_visit,
            'jenis_visit' => $request->jenis_visit,
            // slug akan otomatis digenerate oleh model boot()
        ]);

        return redirect()->route('admin.visit-types.index')
            ->with('success', 'Visit Type "' . $request->nama_visit . '" berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        try {
            $visitType = VisitType::where('slug', $slug)->firstOrFail();
            return view('visit-types.show', compact('visitType'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.visit-types.index')
                ->with('error', 'Visit Type tidak ditemukan.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        try {
            $visitType = VisitType::where('slug', $slug)->firstOrFail();
            $jenisOptions = ['Rutin', 'Non-Rutin', 'Layanan', 'Emergency'];
            
            return view('visit-types.edit', compact('visitType', 'jenisOptions'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.visit-types.index')
                ->with('error', 'Visit Type tidak ditemukan.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
    {
        try {
            $visitType = VisitType::where('slug', $slug)->firstOrFail();

            $request->validate([
                'nama_visit' => 'required|string|max:20|unique:visit_type,nama_visit,' . $visitType->id,
                'jenis_visit' => 'required|string|max:20',
            ]);

            $visitType->update([
                'nama_visit' => $request->nama_visit,
                'jenis_visit' => $request->jenis_visit,
                // slug akan otomatis ter-update jika nama_visit berubah (dari model boot)
            ]);

            return redirect()->route('admin.visit-types.index')
                ->with('success', 'Visit Type "' . $request->nama_visit . '" berhasil diupdate.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.visit-types.index')
                ->with('error', 'Visit Type tidak ditemukan.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        try {
            $visitType = VisitType::where('slug', $slug)->firstOrFail();
            $namaVisit = $visitType->nama_visit;
            $visitType->delete();

            return redirect()->route('admin.visit-types.index')
                ->with('success', 'Visit Type "' . $namaVisit . '" berhasil dihapus.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.visit-types.index')
                ->with('error', 'Visit Type tidak ditemukan.');
        }
    }
}