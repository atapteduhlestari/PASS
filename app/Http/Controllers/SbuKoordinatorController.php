<?php

namespace App\Http\Controllers;

use App\Models\SbuKoordinator;
use App\Models\Partner;
use App\Models\SbuKoordinatorWilayah;
use App\Models\WilayahIndo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SbuKoordinatorController extends Controller
{
    /* =========================
     * INDEX
     * ========================= */
    public function index(Request $request)
    {
        $query = SbuKoordinator::with('provinsis')
            ->withCount('provinsis');

        // ── 1. Search: nama_sbu atau penanggung_jawab ──
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_sbu', 'ILIKE', "%{$search}%")
                    ->orWhere('penanggung_jawab', 'ILIKE', "%{$search}%");
            });
        }

        // ── 2. Filter provinsi (dropdown) ──
        if ($request->filled('provinsi_id')) {
            $query->whereHas('provinsis', function ($q) use ($request) {
                $q->where('wilayah_indo.id', $request->provinsi_id);
            });
        }

        // ── 3. Filter minimum jumlah wilayah ──
        if ($request->filled('min_wilayah')) {
            $minWilayah = (int) $request->min_wilayah;
            $query->whereHas('provinsis', fn($q) => $q, '>=', $minWilayah);
        }

        // ── 4. Sort ──
        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'nama_asc':
                $query->orderBy('nama_sbu', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('nama_sbu', 'desc');
                break;
            case 'wilayah_asc':
                $query->orderBy('provinsis_count', 'asc');
                break;
            case 'wilayah_desc':
                $query->orderBy('provinsis_count', 'desc');
                break;
            case 'id_asc':
                $query->orderBy('id', 'asc');
                break;
            case 'id_desc':
                $query->orderBy('id', 'desc');
                break;
            default: // 'latest'
                $query->latest();
                break;
        }

        $sbus = $query->paginate(10)->withQueryString();

        // Untuk dropdown provinsi di filter bar
        $allProvinsi = WilayahIndo::where('tipe', 'provinsi')
            ->orderBy('nama')
            ->get();

        return view('data-master.sbu-koordinator.index', compact('sbus', 'allProvinsi'));
    }

    /* =========================
     * CREATE
     * ========================= */
    public function create()
    {
        $provinsiTerpakai = SbuKoordinatorWilayah::pluck('provinsi_id')
            ->map(fn($id) => (string) $id)
            ->toArray();

        $provinsi = WilayahIndo::where('tipe', 'provinsi')
            ->whereNotIn('id', $provinsiTerpakai)
            ->orderBy('nama')
            ->get();

        $lastId    = SbuKoordinator::max('id');
        $previewId = $lastId ? $lastId + 1 : 1;

        return view(
            'data-master.sbu-koordinator.create',
            compact('provinsi', 'previewId')
        );
    }

    /* =========================
     * STORE
     * ========================= */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sbu'         => 'required|string|max:150',
            'penanggung_jawab' => 'required|string|max:150',
            'email'            => 'nullable|email|max:150',
            'telp'             => 'nullable|string|max:30',
            'alamat'           => 'nullable|string',
            'provinsi_id'      => 'required|array|min:1',
            'provinsi_id.*'    => 'required|distinct|exists:wilayah_indo,id',
        ]);

        

        DB::transaction(function () use ($validated) {
            $sbu = SbuKoordinator::create([
                'nama_sbu'         => $validated['nama_sbu'],
                'penanggung_jawab' => $validated['penanggung_jawab'],
                'email'            => $validated['email'] ?? null,
                'telp'             => $validated['telp'] ?? null,
                'alamat'           => $validated['alamat'] ?? null,
            ]);

            foreach ($validated['provinsi_id'] as $provinsiId) {
                $sbu->wilayah()->create(['provinsi_id' => $provinsiId]);
            }
        });

        return redirect()
            ->route('admin.sbu.index')
            ->with('success', 'Data SBU Koordinator berhasil disimpan.');
    }

    /* =========================
     * EDIT
     * ========================= */
    public function edit(SbuKoordinator $sbu)
    {
        $sbu->load('wilayah');

        $provinsiDipakaiSbuLain = SbuKoordinatorWilayah::where('sbu_koordinator_id', '!=', $sbu->id)
            ->pluck('provinsi_id')
            ->map(fn($id) => (string) $id)
            ->toArray();

        $provinsi = WilayahIndo::where('tipe', 'provinsi')
            ->whereNotIn('id', $provinsiDipakaiSbuLain)
            ->orderBy('nama')
            ->get();

        return view('data-master.sbu-koordinator.edit', compact('sbu', 'provinsi'));
    }

    /* =========================
     * UPDATE
     * ========================= */
    public function update(Request $request, SbuKoordinator $sbu)
    {
        $validated = $request->validate([
            'nama_sbu'         => 'required|string|max:150',
            'penanggung_jawab' => 'required|string|max:150',
            'email'            => 'nullable|email|max:150',
            'telp'             => 'nullable|string|max:30',
            'alamat'           => 'nullable|string',
            'provinsi_id'      => 'required|array|min:1',
            'provinsi_id.*'    => 'required|distinct|exists:wilayah_indo,id',
        ]);

        DB::transaction(function () use ($validated, $sbu) {
            $sbu->update([
                'nama_sbu'         => $validated['nama_sbu'],
                'penanggung_jawab' => $validated['penanggung_jawab'],
                'email'            => $validated['email'] ?? null,
                'telp'             => $validated['telp'] ?? null,
                'alamat'           => $validated['alamat'] ?? null,
            ]);

            $sbu->wilayah()->delete();

            foreach ($validated['provinsi_id'] as $provinsiId) {
                $sbu->wilayah()->create(['provinsi_id' => $provinsiId]);
            }
        });

       return redirect()
    ->route('admin.sbu.show', $sbu)
    ->with('success', 'Data SBU Koordinator berhasil diperbarui.'); 
    }

    /* =========================
     * SHOW
     * ========================= */
 public function show(SbuKoordinator $sbu)
{
    // Load provinsi
    $sbu->load('provinsis');
    
    foreach ($sbu->provinsis as $provinsi) {
        // Hitung jumlah partner aktif di provinsi
        $provinsi->partners_count = Partner::where('provinsi_id', $provinsi->id)
            ->where('status_partner', 'aktif')
            ->count();
        
        // Ambil kabupaten/kota berdasarkan id yang panjangnya 5 digit dan dimulai dengan id provinsi
        $kabupatens = WilayahIndo::where('id', 'LIKE', $provinsi->id . '%')
            ->whereRaw('LENGTH(id) = 5') // id dengan panjang 5 digit
            ->where('tipe', 'kabkota')
            ->get();
        
        foreach ($kabupatens as $kabupaten) {
            // Hitung jumlah partner aktif di kabupaten
            $kabupaten->partners_count = Partner::where('kabupaten_id', $kabupaten->id)
                ->where('status_partner', 'aktif')
                ->count();
        }
        
        $provinsi->kabupatens = $kabupatens;
    }
    
    return view('data-master.sbu-koordinator.show', compact('sbu'));
}

    /* =========================
     * DESTROY
     * ========================= */
    public function destroy(SbuKoordinator $sbu)
    {
        DB::transaction(function () use ($sbu) {
            $sbu->wilayah()->delete();
            $sbu->delete();
        });

        return redirect()
            ->route('admin.sbu.index')
            ->with('success', 'Data SBU Koordinator berhasil dihapus.');
    }
}
