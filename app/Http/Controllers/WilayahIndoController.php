<?php

namespace App\Http\Controllers;

use App\Models\WilayahIndo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\WilayahImport;

class WilayahIndoController extends Controller
{
    /* =====================================================
     * INDEX — dengan Search, Filter, Pagination
     * ===================================================== */
 public function index(Request $request)
{
    $user = auth()->user();
    $isPartner = $user->hasRole('partner');
    $isSbu = $user->hasRole('sbu_koordinator');
    $isAdmin = $user->hasRole('admin_pusat') || $user->isAdmin();
    
    // Ambil data partner
    $partnerProvinsiId = null;
    $partnerKabupatenId = null;
    if ($isPartner) {
        $partnerProvinsiId = $user->partner->provinsi_id ?? null;
        $partnerKabupatenId = $user->partner->kabupaten_id ?? null;
    }
    
    // 🔥 Ambil data SBU dari tabel sbu_koordinator_wilayah
    $sbuProvinsiIds = [];
    $sbuKabupatenIds = [];
    $sbuProvinsiCount = 0;
    
    if ($isSbu) {
        // Ambil semua wilayah (provinsi & kabupaten) yang menjadi tanggung jawab SBU
        $wilayahSbu = DB::table('sbu_koordinator_wilayah')
            ->where('sbu_koordinator_id', $user->sbuKoordinator->id)
            ->get();
        
     foreach ($wilayahSbu as $wilayah) {
        if ($wilayah->provinsi_id) {
            $sbuProvinsiIds[] = $wilayah->provinsi_id;
        }
    }
        
      // Hapus duplikat jika ada
    $sbuProvinsiIds = array_unique($sbuProvinsiIds);
    $sbuProvinsiCount = count($sbuProvinsiIds);
    
    // Ambil semua kabupaten yang parent_id-nya ada di $sbuProvinsiIds
    $sbuKabupatenIds = WilayahIndo::whereIn('parent_id', $sbuProvinsiIds)
        ->where('tipe', 'kabkota')
        ->pluck('id')
        ->toArray();
        
        // DEBUG: cek data
        // dd($sbuProvinsiIds, $sbuKabupatenIds);
    }
    
    $viewMode = $request->get('view', 'tree');
    $search     = $request->get('search');
    $filterTipe = $request->get('tipe');
    $filterProv = $request->get('provinsi_id');

    // Sort params
    $sortBy  = in_array($request->get('sort'), ['nama', 'id']) ? $request->get('sort') : 'nama';
    $sortDir = $request->get('dir') === 'desc' ? 'desc' : 'asc';

    /* =====================================================
     * TABLE MODE
     * ===================================================== */
    if ($viewMode === 'table') {
        $query = WilayahIndo::with('parent')
            ->when($search, fn($q) => $q->where(function ($q2) use ($search) {
                $q2->where('nama', 'ilike', "%{$search}%")
                  ->orWhere('id', 'ilike', "%{$search}%");
            }))
            ->when($filterTipe, fn($q) => $q->where('tipe', $filterTipe))
            ->when($filterProv, function ($q) use ($filterProv) {
                $q->where(function ($q2) use ($filterProv) {
                    $q2->where('id', $filterProv)
                        ->orWhere('parent_id', $filterProv)
                        ->orWhereIn('parent_id', function ($sub) use ($filterProv) {
                            $sub->select('id')
                                ->from('wilayah_indo')
                                ->where('parent_id', $filterProv);
                        });
                });
            })
            // 🔥 FILTER UNTUK SBU (hanya provinsi & kabupaten dalam naungan)
            ->when($isSbu, function ($q) use ($sbuProvinsiIds, $sbuKabupatenIds) {
                $q->where(function ($q2) use ($sbuProvinsiIds, $sbuKabupatenIds) {
                    if (!empty($sbuProvinsiIds)) {
                        $q2->orWhereIn('id', $sbuProvinsiIds)
                           ->orWhereIn('parent_id', $sbuProvinsiIds);
                    }
                    if (!empty($sbuKabupatenIds)) {
                        $q2->orWhereIn('id', $sbuKabupatenIds);
                    }
                });
            })
            ->orderBy($sortBy, $sortDir)
            ->orderBy('nama');

        $wilayahPaginated = $query->paginate(20)->withQueryString();

        $provinsiList = WilayahIndo::where('tipe', 'provinsi')
            ->when($isSbu && !empty($sbuProvinsiIds), function ($q) use ($sbuProvinsiIds) {
                $q->whereIn('id', $sbuProvinsiIds);
            })
            ->orderBy('nama')->get(['id', 'nama']);

        // Hitung stats untuk SBU
        $stats = $this->getStats();
        if ($isSbu) {
            $stats['provinsi'] = count($sbuProvinsiIds);
            $stats['kabkota'] = count($sbuKabupatenIds);
            // Hitung kecamatan dari kabupaten yang dinaungi
            $stats['kecamatan'] = WilayahIndo::whereIn('parent_id', $sbuKabupatenIds)
                ->where('tipe', 'kecamatan')
                ->count();
        }

        return view('data-master.data-wilayah-indo.index', [
            'viewMode'         => 'table',
            'wilayahPaginated' => $wilayahPaginated,
            'provinsiList'     => $provinsiList,
            'search'           => $search,
            'filterTipe'       => $filterTipe,
            'filterProv'       => $filterProv,
            'sortBy'           => $sortBy,
            'sortDir'          => $sortDir,
            'stats'            => $stats,
            'isPartner'        => $isPartner,
            'isSbu'            => $isSbu,
            'isAdmin'          => $isAdmin,
            'sbuProvinsiCount' => $sbuProvinsiCount,
            'sbuProvinsiIds'   => $sbuProvinsiIds,
            'sbuKabupatenIds'  => $sbuKabupatenIds,
        ]);
    }

    /* =====================================================
     * TREE MODE
     * ===================================================== */
    $provinsiQuery = WilayahIndo::where('tipe', 'provinsi');

    // FILTER UNTUK PARTNER
    if ($isPartner && $partnerProvinsiId) {
        $provinsiQuery->where('id', $partnerProvinsiId);
    }
    
    // 🔥 FILTER UNTUK SBU (hanya provinsi dalam naungan)
    if ($isSbu && !empty($sbuProvinsiIds)) {
        $provinsiQuery->whereIn('id', $sbuProvinsiIds);
    }

    // FILTER PROVINSI (jika dipilih)
    if ($filterProv) {
        $provinsiQuery->where('id', $filterProv);
    }

    // SEARCH
    if ($search) {
        $provinsiQuery->where(function ($q) use ($search) {
            $q->where('nama', 'ilike', "%{$search}%")
              ->orWhere('id', 'ilike', "%{$search}%")
              ->orWhereHas('children', function ($q2) use ($search) {
                  $q2->where('tipe', 'kabkota')
                     ->where(function ($q3) use ($search) {
                         $q3->where('nama', 'ilike', "%{$search}%")
                            ->orWhere('id', 'ilike', "%{$search}%");
                     });
              });
        });
    }

   $provinsi = $provinsiQuery
    ->with([
        'children' => function ($q) use ($search, $sortBy, $sortDir, $isPartner, $partnerKabupatenId, $isSbu, $sbuKabupatenIds) {
            $q->where('tipe', 'kabkota');
            
            // FILTER UNTUK PARTNER
            if ($isPartner && $partnerKabupatenId) {
                $q->where('id', $partnerKabupatenId);
            }
            
            // FILTER UNTUK SBU (hanya kabupaten dalam naungan)
            if ($isSbu && !empty($sbuKabupatenIds)) {
                $q->whereIn('id', $sbuKabupatenIds);
            }
            
            // Filter search
            if ($search) {
                $q->where(function ($q3) use ($search) {
                    $q3->where('nama', 'ilike', "%{$search}%")
                       ->orWhere('id', 'ilike', "%{$search}%");
                });
            }
            
            $q->with(['children' => function ($q2) use ($sortBy, $sortDir, $isSbu, $sbuKabupatenIds) {
                $q2->where('tipe', 'kecamatan');
                
                // 🔥 TAMBAHKAN: Load jumlah partner_kecamatan untuk setiap kecamatan
                $q2->withCount('partnerKecamatan'); // <-- INI YANG DITAMBAH
                
                // FILTER UNTUK SBU (kecamatan dalam kabupaten naungan)
                if ($isSbu && !empty($sbuKabupatenIds)) {
                    $q2->whereIn('parent_id', $sbuKabupatenIds);
                }
                
                $q2->orderBy($sortBy, $sortDir);
            }])
            ->orderBy($sortBy, $sortDir);
        }
    ])
    ->orderBy($sortBy, $sortDir)
    ->paginate(10)
    ->withQueryString();

    $provinsiList = WilayahIndo::where('tipe', 'provinsi')
        ->when($isSbu && !empty($sbuProvinsiIds), function ($q) use ($sbuProvinsiIds) {
            $q->whereIn('id', $sbuProvinsiIds);
        })
        ->orderBy('nama')->get(['id', 'nama']);

    // Hitung stats untuk SBU
    $stats = $this->getStats();
    if ($isSbu) {
        $stats['provinsi'] = count($sbuProvinsiIds);
        $stats['kabkota'] = count($sbuKabupatenIds);
        $stats['kecamatan'] = WilayahIndo::whereIn('parent_id', $sbuKabupatenIds)
            ->where('tipe', 'kecamatan')
            ->count();
    }

    return view('data-master.data-wilayah-indo.index', [
        'viewMode'         => 'tree',
        'provinsi'         => $provinsi,
        'provinsiList'     => $provinsiList,
        'search'           => $search,
        'filterTipe'       => $filterTipe,
        'filterProv'       => $filterProv,
        'sortBy'           => $sortBy,
        'sortDir'          => $sortDir,
        'stats'            => $stats,
        'isPartner'        => $isPartner,
        'isSbu'            => $isSbu,
        'isAdmin'          => $isAdmin,
        'sbuProvinsiCount' => $sbuProvinsiCount,
        'sbuProvinsiIds'   => $sbuProvinsiIds,
        'sbuKabupatenIds'  => $sbuKabupatenIds,
    ]);
}
    /* =====================================================
     * Helper — Stats Card
     * ===================================================== */
    private function getStats(): array
    {
        return WilayahIndo::selectRaw('tipe, COUNT(*) as total')
            ->groupBy('tipe')
            ->pluck('total', 'tipe')
            ->toArray();
    }

    /* =====================================================
     * AJAX — Parent Options untuk Modal
     * Dipanggil oleh form.blade.php saat tipe berubah
     * ===================================================== */
    public function parentOptions(Request $request)
    {
        $tipe = $request->get('tipe'); // 'kabkota' → parent = provinsi
        // 'kecamatan' → parent = kabkota

        $parentTipe = match ($tipe) {
            'kabkota'   => 'provinsi',
            'kecamatan' => 'kabkota',
            default     => null,
        };

        if (!$parentTipe) {
            return response()->json([]);
        }

        $data = WilayahIndo::where('tipe', $parentTipe)
            ->orderBy('nama')
            ->get(['id', 'nama', 'jenis'])
            ->map(fn($w) => [
                'id'   => $w->id,
                'nama' => $w->tipe === 'kabkota'
                    ? (($w->jenis ? ucfirst($w->jenis) . ' ' : '') . $w->nama)
                    : $w->nama,
            ]);

        return response()->json($data);
    }

    /* =====================================================
     * STORE (Universal)
     * ===================================================== */
    public function store(Request $request)
    {
        $request->validate([
            'id'        => 'required|unique:wilayah_indo,id',
            'nama'      => 'required',
            'tipe'      => 'required|in:provinsi,kabkota,kecamatan',
            'parent_id' => 'nullable',
            'jenis'     => 'nullable|in:Kabupaten,Kota'
        ]);

        if ($request->tipe === 'kabkota' && !$request->parent_id) {
            return back()->withErrors(['parent_id' => 'Kabupaten/Kota harus punya Provinsi.']);
        }

        if ($request->tipe === 'kecamatan' && !$request->parent_id) {
            return back()->withErrors(['parent_id' => 'Kecamatan harus punya Kabupaten/Kota.']);
        }

        WilayahIndo::create([
            'id'        => $request->id,
            'parent_id' => $request->parent_id,
            'tipe'      => $request->tipe,
            'jenis'     => $request->jenis,
            'nama'      => $request->nama,
        ]);

        return redirect()
            ->route('admin.wilayah.index')
            ->with('success', 'Wilayah berhasil ditambahkan.');
    }

    /* =====================================================
     * UPDATE
     * ===================================================== */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'      => 'required',
            'parent_id' => 'nullable',
            'jenis'     => 'nullable|in:Kabupaten,Kota'
        ]);

        $wilayah = WilayahIndo::findOrFail($id);

        $wilayah->update([
            'nama'      => $request->nama,
            'parent_id' => $request->parent_id,
            'jenis'     => $request->jenis,
        ]);

        return redirect()
            ->route('admin.wilayah.index')
            ->with('success', 'Wilayah berhasil diperbarui.');
    }

    /* =====================================================
     * DELETE (Auto Cascade Manual)
     * ===================================================== */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $wilayah = WilayahIndo::findOrFail($id);

            // Hapus kecamatan dari tiap kabkota (3 level)
            foreach ($wilayah->children as $child) {
                foreach ($child->children as $grandChild) {
                    $grandChild->delete();
                }
                $child->delete();
            }

            $wilayah->delete();
        });

        return back()->with('success', 'Wilayah berhasil dihapus.');
    }

    /* =====================================================
     * IMPORT EXCEL
     * ===================================================== */
    public function importProcess(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        DB::transaction(function () use ($request) {
            Excel::import(new WilayahImport, $request->file('file'));
        });

        return redirect()
            ->route('admin.wilayah.index')
            ->with('success', 'Import wilayah berhasil.');
    }
     public function getProvinsiBySbu($sbuId)
    {
        try {
            // Ambil provinsi berdasarkan sbu_id dari tabel sbu_koordinator_wilayah
            $provinsi = DB::table('wilayah_indo')
                ->join('sbu_koordinator_wilayah', 'wilayah_indo.id', '=', 'sbu_koordinator_wilayah.provinsi_id')
                ->where('sbu_koordinator_wilayah.sbu_koordinator_id', $sbuId)
                ->where('wilayah_indo.tipe', 'provinsi')
                ->select('wilayah_indo.id', 'wilayah_indo.id', 'wilayah_indo.nama')
                ->orderBy('wilayah_indo.id')
                ->get();
            
            return response()->json($provinsi);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

   public function getKabupatenByProvinsi($provinsiId)
{
    try {
        // Ambil id provinsi (misal: 50)
        $provinsi = DB::table('wilayah_indo')
            ->where('id', $provinsiId)
            ->where('tipe', 'provinsi')
            ->first();
        
        if (!$provinsi) {
            return response()->json([]);
        }
        
        // Ambil kabupaten/kota yang id-nya LIKE '50.%'
        $kabupaten = DB::table('wilayah_indo')
            ->where('id', 'LIKE', $provinsi->id . '.%')
            ->where('tipe', 'kabkota')
            ->select('id', 'nama')
            ->orderBy('id')
            ->get();
        
        return response()->json($kabupaten);
        
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
public function getKabupaten($provinsiId)
    {
        try {
            // Cari provinsi berdasarkan ID
            $provinsi = DB::table('wilayah_indo')
                ->where('id', $provinsiId)
                ->where('tipe', 'provinsi')
                ->first();
            
            if (!$provinsi) {
                return response()->json([]);
            }
            
            // Ambil kabupaten/kota dengan id LIKE 'provinsi_id.%'
            $kabupaten = DB::table('wilayah_indo')
                ->where('id', 'LIKE', $provinsi->id . '.%')
                ->where('tipe', 'kabkota')
                ->select('id', 'nama')
                ->orderBy('nama', 'asc')
                ->get();
            
            return response()->json($kabupaten);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get kecamatan berdasarkan kabupaten ID
     */
    public function getKecamatan($kabupatenId)
    {
        try {
            // Cari kabupaten berdasarkan ID
            $kabupaten = DB::table('wilayah_indo')
                ->where('id', $kabupatenId)
                ->where('tipe', 'kabkota')
                ->first();
            
            if (!$kabupaten) {
                return response()->json([]);
            }
            
            // Ambil kecamatan dengan id LIKE 'kabupaten_id.%'
            $kecamatan = DB::table('wilayah_indo')
                ->where('id', 'LIKE', $kabupaten->id . '.%')
                ->where('tipe', 'kecamatan')
                ->select('id', 'nama')
                ->orderBy('nama', 'asc')
                ->get();
            
            return response()->json($kecamatan);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
