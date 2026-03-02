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
                    $q2->where('nama', 'like', "%{$search}%")
                        ->orWhere('id', 'like', "%{$search}%");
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
                ->orderBy($sortBy, $sortDir)
                ->orderBy('nama'); // secondary sort

            $wilayahPaginated = $query->paginate(20)->withQueryString();

            $provinsiList = WilayahIndo::where('tipe', 'provinsi')
                ->orderBy('nama')->get(['id', 'nama']);

            return view('data-master.data-wilayah-indo.index', [
                'viewMode'         => 'table',
                'wilayahPaginated' => $wilayahPaginated,
                'provinsiList'     => $provinsiList,
                'search'           => $search,
                'filterTipe'       => $filterTipe,
                'filterProv'       => $filterProv,
                'sortBy'           => $sortBy,
                'sortDir'          => $sortDir,
                'stats'            => $this->getStats(),
            ]);
        }

        /* =====================================================
         * TREE MODE
         * ===================================================== */
        $provinsiQuery = WilayahIndo::where('tipe', 'provinsi');

        if ($search) {
            $provinsiQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%")
                    ->orWhereHas('children', function ($q2) use ($search) {
                        $q2->where('nama', 'like', "%{$search}%")
                            ->orWhere('id', 'like', "%{$search}%")
                            ->orWhereHas('children', fn($q3) => $q3->where('nama', 'like', "%{$search}%")
                                ->orWhere('id', 'like', "%{$search}%"));
                    });
            });
        }

        $provinsi = $provinsiQuery
            ->with([
                'children' => function ($q) use ($search, $sortBy, $sortDir) {
                    $q->where('tipe', 'kabkota')
                        ->when($search, fn($q2) => $q2->where(function ($q3) use ($search) {
                            $q3->where('nama', 'like', "%{$search}%")
                                ->orWhere('id', 'like', "%{$search}%")
                                ->orWhereHas('children', fn($q4) => $q4->where('nama', 'like', "%{$search}%")
                                    ->orWhere('id', 'like', "%{$search}%"));
                        }))
                        ->with(['children' => function ($q2) use ($search, $sortBy, $sortDir) {
                            $q2->where('tipe', 'kecamatan')
                                ->when($search, fn($q3) => $q3->where(function ($q4) use ($search) {
                                    $q4->where('nama', 'like', "%{$search}%")
                                        ->orWhere('id', 'like', "%{$search}%");
                                }))
                                ->orderBy($sortBy, $sortDir);
                        }])
                        ->orderBy($sortBy, $sortDir);
                }
            ])
            ->orderBy($sortBy, $sortDir)
            ->paginate(10)
            ->withQueryString();

        $provinsiList = WilayahIndo::where('tipe', 'provinsi')
            ->orderBy('nama')->get(['id', 'nama']);

        return view('data-master.data-wilayah-indo.index', [
            'viewMode'     => 'tree',
            'provinsi'     => $provinsi,
            'provinsiList' => $provinsiList,
            'search'       => $search,
            'filterTipe'   => $filterTipe,
            'filterProv'   => $filterProv,
            'sortBy'       => $sortBy,
            'sortDir'      => $sortDir,
            'stats'        => $this->getStats(),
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
            'jenis'     => 'nullable|in:kabupaten,kota'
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
            'jenis'     => 'nullable|in:kabupaten,kota'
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
}
