<?php
// app/Http/Controllers/SalesOrderController.php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MasterTypeDoc;
use App\Models\Partner;
use App\Models\Penawaran;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\SalesOrderTracking;
use App\Models\SalesOrderPhoto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SalesOrderController extends Controller
{
    /**
     * Display a listing of the sales orders.
     */
    /**
     * Display a listing of the sales orders.
     */
public function index(Request $request)
{
    $user = Auth::user();

    // Mulai query dengan LEFT JOIN ke users DAN partners
    $query = SalesOrder::with(['items', 'creator'])
        ->leftJoin('users', 'sales_orders.user_create', '=', 'users.id')
        ->leftJoin('partners', 'users.partner_id', '=', 'partners.id')
        ->select('sales_orders.*')
        ->latest('sales_orders.created_at');

    // ===== FILTER BERDASARKAN ROLE =====
    if ($user->isAdmin()) {
        // Admin: lihat semua SO (tidak ada filter)
        
      } elseif ($user->isSbu()) {
        // ✅ PERBAIKAN: SBU lihat SO yang berhubungan dengan binaannya
        $query->where(function ($q) use ($user) {
            // Kondisi 1: SO milik partner binaan SBU (partner biasa)
            $q->where('partners.sbu_koordinator_id', $user->sbu_id)
              // Kondisi 2: SO yang dibuat oleh SBU sendiri
              ->orWhere('sales_orders.user_create', $user->id)
              // ✅ TAMBAHKAN: SO yang dibuat oleh Admin Pusat (user_create adalah admin)
              ->orWhere(function($subQuery) use ($user) {
                  $subQuery->whereNull('partners.sbu_koordinator_id') // Admin tidak punya partner
                           ->orWhere('partners.sbu_koordinator_id', $user->sbu_id);
              });
        });
        
    } elseif ($user->isPartner()) {
        // 🔥 PARTNER BIASA: hanya lihat SO miliknya sendiri 🔥
        $partnerId = $user->partner_id ?? $user->id;
        
        // Cek apakah partner ini adalah partner_temporary
        $partner = \App\Models\Partner::find($partnerId);
        if ($partner && $partner->partner_temporary == 'YES') {
            // Partner temporary tidak boleh login, tapi jaga-jaga
            $query->whereRaw('1 = 0');
        } else {
            // Filter berdasarkan partner_id dari user yang membuat SO
            $query->where('users.partner_id', $partnerId);
        }
    }
    
    // ===== FILTER PENCARIAN =====
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('sales_orders.nomor_so', 'like', "%{$search}%")
                ->orWhere('sales_orders.pemesan', 'like', "%{$search}%")
                ->orWhere('sales_orders.nama_proyek', 'like', "%{$search}%");
        });
    }

    // ===== FILTER STATUS =====
    if ($request->filled('status')) {
        $query->where('sales_orders.status', $request->status);
    }

    // ===== FILTER TANGGAL =====
    if ($request->filled('tanggal_awal')) {
        $query->whereDate('sales_orders.tanggal_so', '>=', $request->tanggal_awal);
    }
    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('sales_orders.tanggal_so', '<=', $request->tanggal_akhir);
    }

    // ===== FILTER WILAYAH (khusus SBU) =====
    if ($user->isSbu() && $request->filled('kode_wilayah')) {
        $query->where('sales_orders.kode_wilayah', 'like', $request->kode_wilayah . '%');
    }

    $salesOrders = $query->paginate(15)->withQueryString();

    // ===== STATISTIK UNTUK SBU =====
    $statistics = null;
    if ($user->isSbu()) {
        $statsQuery = SalesOrder::leftJoin('users', 'sales_orders.user_create', '=', 'users.id')
            ->leftJoin('partners', 'users.partner_id', '=', 'partners.id')
            ->where(function ($q) use ($user) {
                $q->where('partners.sbu_koordinator_id', $user->sbu_id)
                  ->orWhere('sales_orders.user_create', $user->id);
            });
            
        if ($request->filled('search')) {
            $search = $request->search;
            $statsQuery->where(function ($q) use ($search) {
                $q->where('sales_orders.nomor_so', 'like', "%{$search}%")
                    ->orWhere('sales_orders.pemesan', 'like', "%{$search}%")
                    ->orWhere('sales_orders.nama_proyek', 'like', "%{$search}%");
            });
        }
        if ($request->filled('status')) {
            $statsQuery->where('sales_orders.status', $request->status);
        }
        if ($request->filled('tanggal_awal')) {
            $statsQuery->whereDate('sales_orders.tanggal_so', '>=', $request->tanggal_awal);
        }
        if ($request->filled('tanggal_akhir')) {
            $statsQuery->whereDate('sales_orders.tanggal_so', '<=', $request->tanggal_akhir);
        }
        
        $statistics = [
            'total' => (clone $statsQuery)->count(),
            'invoice' => (clone $statsQuery)->where('sales_orders.status', SalesOrder::STATUS_INVOICE)->count(),
            'down_payment' => (clone $statsQuery)->where('sales_orders.status', SalesOrder::STATUS_DOWN_PAYMENT)->count(),
            'full_payment' => (clone $statsQuery)->where('sales_orders.status', SalesOrder::STATUS_FULL_PAYMENT)->count(),
            'completed' => (clone $statsQuery)->where('sales_orders.status', SalesOrder::STATUS_COMPLETED)->count(),
        ];
    }

    $userRole = $user->role;
    $statusList = SalesOrder::getStatusList();

    // ===== DATA UNTUK FILTER WILAYAH (khusus SBU) =====
    $wilayahList = [];
    if ($user->isSbu()) {
        $wilayahList = \App\Models\WilayahIndo::whereIn('id', function ($q) use ($user) {
            $q->select('kabupaten_id')
                ->from('partners')
                ->where('sbu_koordinator_id', $user->sbu_id);
        })->get();
    }

    return view('sales-orders.index', compact(
        'salesOrders',
        'userRole',
        'statusList',
        'statistics',
        'wilayahList'
    ));
}

    /**
     * Show the form for creating a new sales order.
     */
    public function create()
    {
        Log::info('Accessing create method', [
            'user' => Auth::user()->name,
            'role' => Auth::user()->role,
            'isPartner' => Auth::user()->isPartner(),
            'url' => request()->url()
        ]);

        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner()) {
            abort(403, 'Unauthorized action. Hanya Admin dan Partner yang dapat mengakses.');
        }

        $products = Product::with('category')
            ->orderBy('nama_produk')
            ->get();

        // ✅ UBAH: Mengambil data dari MstPipeline (bukan Pipeline)
        $pipelines = \App\Models\MstPipeline::orderBy('pipeline_code')
            ->get(['pipeline_id', 'pipeline_code', 'pipeline_name', 'alamat_proyek']);

        $user = Auth::user();
        $customers = collect();
        $mainProducts = Product::where('tipe_produk', 'main')
            ->with(['accessories' => function ($q) {
                $q->select('products.id', 'kode_produk', 'nama_produk', 'tipe_produk');
            }])
            ->get()
            ->mapWithKeys(function ($product) {
                return [
                    $product->id => [
                        'id' => $product->id,
                        'kode' => $product->kode_produk,
                        'nama' => $product->nama_produk,
                        'has_accessories' => $product->accessories->count() > 0,
                        'accessory_count' => $product->accessories->count()
                    ]
                ];
            });

        if ($user->isPartner()) {
            $customers = Customer::where('partner_id', $user->sbu_id)
                ->orderBy('customer_name')
                ->get();
        } elseif ($user->isAdmin()) {
            $customers = Customer::orderBy('customer_name')
                ->get();
        }

        $generated = $this->generateNomorSO();
        $nomor_so = $generated['nomor_so'];
        $kode_wilayah = $generated['kode_wilayah'];

        $selectedWilayah = null;
        if ($kode_wilayah && $kode_wilayah !== '00.00') {
            $selectedWilayah = \App\Models\WilayahIndo::with('parent')
                ->where('id', $kode_wilayah)
                ->first();
        }

        $userRole = $user->role;

        return view('sales-orders.create', compact(
            'products',
            'nomor_so',
            'kode_wilayah',
            'selectedWilayah',
            'userRole',
            'customers',
            'mainProducts',
            'pipelines'  
        ));
    }


    /**
     * Store a newly created sales order.
     */
    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner()  && !Auth::user()->isSbu()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'nomor_so' => 'required|unique:sales_orders',
            'tanggal_so' => 'required|date',
            'pemesan' => 'required|string|max:255',
            'npwp' => 'nullable|string|max:255',
            'no_penawaran' => 'nullable|string|max:255',
            'nomor_proyek' => 'nullable|string|max:255',
            'nama_proyek' => 'nullable|string|max:255',
            'alamat_proyek' => 'nullable|string',
            'nomor_ref_pelanggan' => 'nullable|string|max:255',
            'nomor_kontrak' => 'nullable|string|max:255',
            'tanggal_kontrak' => 'nullable|date',
            'syarat_pembayaran' => 'nullable|string|max:255',
            'diskon' => 'nullable|numeric|min:0',
            'ppn_persen' => 'nullable|numeric|min:0|max:100',
            'nomor_bpb' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:0.01',
            'items.*.harga' => 'required|numeric|min:0',
            'items.*.hpp_produk' => 'required|min:0',
            'items.*.diskon_persen' => 'nullable|numeric|min:0|max:100',
        ]);

        // Generate ulang untuk mendapatkan slug dan kode_wilayah
        $generated = $this->generateNomorSO();
        // ===== VALIDASI TAMBAHAN: Cek duplikasi no_penawaran =====
        if ($request->filled('no_penawaran')) {
            $existingSO = SalesOrder::where('no_penawaran', $request->no_penawaran)
                ->where('status', '!=', SalesOrder::STATUS_CANCELED)
                ->first();

            if ($existingSO) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Tidak dapat membuat Sales Order. Nomor Penawaran ' . $request->no_penawaran . ' sudah digunakan pada Sales Order: ' . $existingSO->nomor_so);
            }
        }
          $salesOrder = null;
        DB::transaction(function () use ($request, $generated, &$salesOrder) {
            // Siapkan data untuk create - TAMBAHKAN SLUG DAN KODE_WILAYAH
            $data = [
                'slug' => $generated['slug'], // TAMBAHKAN
                'kode_wilayah' => $request->kode_wilayah, // TAMBAHKAN
                'nomor_so' => $request->nomor_so, // Gunakan dari request
                'tanggal_so' => $request->tanggal_so,
                'nomor_ref_pelanggan' => $request->nomor_ref_pelanggan,
                'no_penawaran' => $request->no_penawaran,
                'nomor_kontrak' => $request->nomor_kontrak,
                'tanggal_kontrak' => $request->tanggal_kontrak,
                'syarat_pembayaran' => $request->syarat_pembayaran,
                'pemesan' => $request->pemesan,
                'npwp' => $request->npwp,
                'nomor_proyek' => $request->nomor_proyek,
                'nama_proyek' => $request->nama_proyek,
                'alamat_proyek' => $request->alamat_proyek,
                'diskon' => $request->diskon ?? 0,
                'ppn_persen' => $request->ppn_persen ?? 11,
                'nomor_bpb' => $request->nomor_bpb,
                'status' => SalesOrder::STATUS_INVOICE,
            ];

            // Buat sales order
            $salesOrder = SalesOrder::create($data);

            // Simpan items
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
             $kategori = $item['kategori'] ?? ($product->category->category_name ?? 'Umum');

                SalesOrderItem::create([
                    'sales_order_id' => $salesOrder->id,
                    'product_id' => $item['product_id'],
                    'kode_produk' => $product->kode_produk,
                    'nama_produk' => $product->nama_produk,
                    'kategori' => $kategori,
                    'unit' => $item['unit'] ?? $product->unit ?? 'PCS',
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'hpp_produk' => $item['hpp_produk'],
                    'diskon_persen' => $item['diskon_persen'] ?? 0,
                ]);
            }

            // Hitung ulang total
            $salesOrder->recalculateTotal();

// ========== UPDATE STATUS PIPELINE ==========
// Cari pipeline berdasarkan nomor_proyek yang sama dengan pipeline_code
$nomorProyek = $request->nomor_proyek;

if ($nomorProyek) {
    // Cari pipeline yang memiliki pipeline_code sama dengan nomor_proyek
    $currentPipeline = \App\Models\MstPipeline::where('pipeline_code', $nomorProyek)->first();
    
    if ($currentPipeline) {
        // Cek apakah pipeline ini memiliki projectreg_id
        $projectRegId = $currentPipeline->projectreg_id;
        
        if ($projectRegId) {
            // Jika ada projectreg_id, update semua pipeline dengan projectreg_id yang sama
            $pipelines = \App\Models\MstPipeline::where('projectreg_id', $projectRegId)->get();
            
            foreach ($pipelines as $pipeline) {
                if ($pipeline->pipeline_id == $currentPipeline->pipeline_id) {
                    // Pipeline yang membuat SO -> WIN
                    $pipeline->update([
                        'pipeline_status' => 'win',
                    ]);
                } else {
                    // Pipeline partner lain -> LOSE
                    $pipeline->update([
                        'pipeline_status' => 'lose',
                        'update_at' => now(),
                    ]);
                }
            }
        } else {
            // Jika projectreg_id null, cukup update pipeline ini saja
            $currentPipeline->update([
                'pipeline_status' => 'win',
            ]);
        }
    }
}
        });

      return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $salesOrder->slug)
    ->with('success', 'Sales Order berhasil dibuat.');
    }

    /**
     * Display the specified sales order.
     */
    public function show($slug)
    {
        $user = Auth::user();

        $salesOrder = SalesOrder::with([
            'items.product',
            'creator',
            'updater',
            'documents.typeDoc',
            'documents.creator',
            'documents.updater'
        ])
            // ->filterByUserRole($user)
            ->where('slug', $slug)
            ->firstOrFail();

        // Cek apakah user berhak melihat data ini
        if (!$salesOrder) {
            abort(403, 'Unauthorized access.');
        }

        $userRole = $user->role;
        $statusList = SalesOrder::getStatusList();
        $typeDocs = MasterTypeDoc::where('type_transaksi', 'SO')->get();

        return view('sales-orders.show', compact('salesOrder', 'userRole', 'statusList', 'typeDocs'));
    }



    /**
     * Show the form for editing the specified sales order.
     */
   public function edit($slug)
{
    if (!Auth::user()->isAdmin() && !Auth::user()->isPartner() && !Auth::user()->isSbu()) {
        abort(403, 'Unauthorized action.');
    }

    $user = Auth::user();

    $salesOrder = SalesOrder::with(['items', 'creator', 'updater', 'pipeline'])
        ->where('slug', $slug)
        ->firstOrFail();

    if (in_array($salesOrder->status, [SalesOrder::STATUS_COMPLETED, SalesOrder::STATUS_CANCELED])) {
        return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
            ->with('error', 'Sales Order sudah ' . ($salesOrder->status == SalesOrder::STATUS_COMPLETED ? 'completed/delivered' : 'canceled') . ' dan tidak dapat diedit.');
    }

    $products = Product::with('category')
        ->orderBy('nama_produk')
        ->get();

    $pipelines = \App\Models\MstPipeline::orderBy('pipeline_code')
        ->get(['pipeline_id', 'pipeline_code', 'pipeline_name', 'alamat_proyek']);

    $customers = collect();
    $mainProducts = Product::where('tipe_produk', 'main')
        ->with(['accessories' => function ($q) {
            $q->select('products.id', 'kode_produk', 'nama_produk', 'tipe_produk');
        }])
        ->get()
        ->mapWithKeys(function ($product) {
            return [
                $product->id => [
                    'id' => $product->id,
                    'kode' => $product->kode_produk,
                    'nama' => $product->nama_produk,
                    'has_accessories' => $product->accessories->count() > 0,
                    'accessory_count' => $product->accessories->count()
                ]
            ];
        });

    if ($user->isPartner()) {
        $customers = Customer::where('partner_id', $user->sbu_id)
            ->orderBy('customer_name')
            ->get();
    } elseif ($user->isAdmin()) {
        $customers = Customer::orderBy('customer_name')
            ->get();
    }

    $selectedWilayah = null;
    $kode_wilayah = $salesOrder->kode_wilayah;
    if ($salesOrder->kode_wilayah && $salesOrder->kode_wilayah !== '00.00') {
        $selectedWilayah = \App\Models\WilayahIndo::with('parent')
            ->where('id', $salesOrder->kode_wilayah)
            ->first();
    }

    $userRole = $user->role;
    $statusList = SalesOrder::getStatusList();

    // 🔥 AMBIL DATA PENAWARAN
    $penawaranData = null;
    if ($salesOrder->no_penawaran) {
        $penawaranData = \App\Models\Penawaran::where('no_penawaran', $salesOrder->no_penawaran)
            ->with(['customer'])
            ->first();
    }

    $salesOrderData = [
        'nomor_ref_pelanggan' => $salesOrder->nomor_ref_pelanggan,
        'no_penawaran' => $salesOrder->no_penawaran,
        'pemesan' => $salesOrder->pemesan,
        'npwp' => $salesOrder->npwp,
        'nomor_proyek' => $salesOrder->nomor_proyek,
        'nama_proyek' => $salesOrder->nama_proyek,
        'alamat_proyek' => $salesOrder->alamat_proyek,
        'diskon' => $salesOrder->diskon,
        'ppn_persen' => $salesOrder->ppn_persen,
    ];

    $itemsFromSalesOrder = [];
    foreach ($salesOrder->items as $item) {
        $itemsFromSalesOrder[] = [
            'product_id' => $item->product_id,
            'kode_produk' => $item->kode_produk,
            'nama_produk' => $item->nama_produk,
            'kategori' => $item->kategori,
            'unit' => $item->unit,
            'qty' => $item->qty,
            'harga' => $item->harga,
            'hpp_produk' => $item->hpp_produk,
            'diskon_persen' => $item->diskon_persen,
            'diskon_nominal' => $item->diskon_nominal,
        ];
    }

    return view('sales-orders.edit', compact(
        'salesOrder',
        'products',
        'userRole',
        'statusList',
        'selectedWilayah',
        'kode_wilayah',
        'customers',
        'mainProducts',
        'pipelines',
        'salesOrderData',
        'itemsFromSalesOrder',
        'penawaranData'  // ← TAMBAHKAN INI
    ));
}

    /**
     * Update the specified sales order.
     */
    /**
     * Update the specified sales order.
     */
    public function update(Request $request, $slug) // Ubah dari $id ke $slug
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner() && !Auth::user()->isSbu()) {
            abort(403, 'Unauthorized action.');
        }

        $user = Auth::user();

        // Cari berdasarkan slug, bukan id
        $salesOrder = SalesOrder::where('slug', $slug) // Cari berdasarkan slug
            ->firstOrFail();

        // Cek apakah user berhak mengupdate data ini
        if (!$salesOrder) {
            abort(403, 'Unauthorized access.');
        }

        if (in_array($salesOrder->status, [SalesOrder::STATUS_COMPLETED, SalesOrder::STATUS_CANCELED])) {
            return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug) // Pakai slug
                ->with('error', 'Sales Order sudah ' . ($salesOrder->status == SalesOrder::STATUS_COMPLETED ? 'completed/delivered' : 'canceled') . ' dan tidak dapat diupdate.');
        }

        $request->validate([
            'tanggal_so' => 'required|date',
            'pemesan' => 'required|string|max:255',
            'npwp' => 'nullable|string|max:255',
            'nomor_proyek' => 'nullable|string|max:255',
            'nama_proyek' => 'nullable|string|max:255',
            'alamat_proyek' => 'nullable|string',
            'no_penawaran' => 'nullable|string|max:255',
            'nomor_ref_pelanggan' => 'nullable|string|max:255',
            'nomor_kontrak' => 'nullable|string|max:255',
            'tanggal_kontrak' => 'nullable|date',
            'syarat_pembayaran' => 'nullable|string|max:255',
            'diskon' => 'nullable|numeric|min:0',
            'ppn_persen' => 'nullable|numeric|min:0|max:100',
            'nomor_bpb' => 'nullable|string|max:255',
            'status' => 'nullable|in:' . implode(',', array_keys(SalesOrder::getStatusList())),
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:0.01',
            'items.*.harga' => 'required|numeric|min:0',
              'items.*.hpp_produk' => 'required|min:0',
            'items.*.diskon_persen' => 'nullable|numeric|min:0|max:100',
        ]);

        DB::transaction(function () use ($request, $salesOrder) {
            // Siapkan data untuk update
            $data = [
                'tanggal_so' => $request->tanggal_so,
                'nomor_ref_pelanggan' => $request->nomor_ref_pelanggan,
                'no_penawaran' => $request->no_penawaran,
                'nomor_kontrak' => $request->nomor_kontrak,
                'tanggal_kontrak' => $request->tanggal_kontrak,
                'syarat_pembayaran' => $request->syarat_pembayaran,
                'pemesan' => $request->pemesan,
                'npwp' => $request->npwp,
                'nomor_proyek' => $request->nomor_proyek,
                'nama_proyek' => $request->nama_proyek,
                'alamat_proyek' => $request->alamat_proyek,
                'diskon' => $request->diskon ?? 0,
                'ppn_persen' => $request->ppn_persen ?? 11,
                'nomor_bpb' => $request->nomor_bpb,
                'status' => $request->status ?? $salesOrder->status,
            ];

            // Update sales order
            $salesOrder->update($data);

            // Hapus items lama
            $salesOrder->items()->delete();

            // Simpan items baru
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
              $kategori = $item['kategori'] ?? ($product->category->category_name ?? 'Umum');

                SalesOrderItem::create([
                    'sales_order_id' => $salesOrder->id,
                    'product_id' => $item['product_id'],
                    'kode_produk' => $product->kode_produk,
                    'nama_produk' => $product->nama_produk,
                    'kategori' => $kategori,
                    'unit' => $item['unit'] ?? $product->unit ?? 'PCS',
                    'qty' => $item['qty'],
                       'hpp_produk' => $item['hpp_produk'],
                    'harga' => $item['harga'],
                    'diskon_persen' => $item['diskon_persen'] ?? 0,
                ]);
            }

            // Hitung ulang total
            $salesOrder->recalculateTotal();
        });

        return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug) // Pakai slug
            ->with('success', 'Sales Order berhasil diupdate.');
    }


    /**
     * Remove the specified sales order.
     */
    // app/Http/Controllers/SalesOrderController.php

    public function destroy($slug) // Ubah dari $id ke $slug
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner()) {
            abort(403, 'Unauthorized action.');
        }

        $user = Auth::user();

        $salesOrder = SalesOrder::filterByUserRole($user)
            ->where('slug', $slug) // Cari berdasarkan slug
            ->firstOrFail();

        // Cek apakah user berhak menghapus data ini
        if (!$salesOrder) {
            abort(403, 'Unauthorized access.');
        }

        if (in_array($salesOrder->status, [SalesOrder::STATUS_COMPLETED, SalesOrder::STATUS_CANCELED])) {
            return redirect()->route($this->getRoutePrefix() . '.sales-orders.index')
                ->with('error', 'Sales Order sudah ' . ($salesOrder->status == SalesOrder::STATUS_COMPLETED ? 'completed/delivered' : 'canceled') . ' dan tidak dapat dihapus.');
        }

        DB::transaction(function () use ($salesOrder) {
            // ✅ Hapus file bukti_pembayaran dari header jika ada
            if ($salesOrder->bukti_pembayaran) {
                Storage::disk('public')->delete($salesOrder->bukti_pembayaran);
            }

            // ✅ Hapus semua file dokumen pembayaran
            foreach ($salesOrder->documents as $document) {
                if ($document->upload_document) {
                    Storage::disk('public')->delete($document->upload_document);
                }
            }

            // ✅ Hapus semua dokumen (akan terhapus otomatis dengan cascade, tapi file fisik perlu dihapus manual)
            $salesOrder->documents()->delete();

            // Hapus items
            $salesOrder->items()->delete();

            // Hapus sales order
            $salesOrder->delete();
        });

        return redirect()->route($this->getRoutePrefix() . '.sales-orders.index')
            ->with('success', 'Sales Order berhasil dihapus.');
    }
    /**
     * Print the specified sales order.
     */
    public function print($slug) // Ubah dari $id ke $slug
    {
        $user = Auth::user();

        $salesOrder = SalesOrder::with('items.product')
            // ->filterByUserRole($user)
            ->where('slug', $slug) // Cari berdasarkan slug
            ->firstOrFail();

        // Cek apakah user berhak melihat data ini
        if (!$salesOrder) {
            abort(403, 'Unauthorized access.');
        }

        $userRole = $user->role;

        return view('sales-orders.print', compact('salesOrder', 'userRole'));
    }


    /**
     * Update status sales order.
     */
  public function updateStatus(Request $request, $slug)
{
    $user = Auth::user();
    
    if (!$user->isAdmin() && !$user->isSbu() && !$user->isPartner()) {
        abort(403, 'Unauthorized action.');
    }

    $salesOrder = SalesOrder::where('slug', $slug)->firstOrFail();

    $request->validate([
        'status' => 'required|string|in:' . implode(',', array_keys(SalesOrder::getStatusList())),
    ]);

    if ($user->isAdmin() || $user->isSbu()) {
        $request->validate([
            'nomor_resi' => 'nullable|string|max:255',
            'jasa_pengiriman' => 'nullable|string|max:255',
            'nomor_bpb' => 'nullable|string|max:255',
            'alasan' => 'required_if:status,canceled|nullable|string|max:255',
            'rencana_tanggal_kirim' => 'nullable|date', // untuk tracking
            'foto_packing.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan_packing' => 'nullable|string',
            'foto_pengiriman.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan_pengiriman' => 'nullable|string',
        ]);
    }

    $newStatus = $request->status;
    
    // =====================================================
    // 1. UPDATE sales_orders (nomor_resi, jasa_pengiriman, nomor_bpb)
    // =====================================================
    $salesOrder->status = $newStatus;
    $salesOrder->user_update = $user->id;
    
    if ($user->isAdmin() || $user->isSbu()) {
        $salesOrder->nomor_resi = $request->nomor_resi ?? $salesOrder->nomor_resi;
        $salesOrder->jasa_pengiriman = $request->jasa_pengiriman ?? $salesOrder->jasa_pengiriman;
        $salesOrder->nomor_bpb = $request->nomor_bpb ?? $salesOrder->nomor_bpb;
    }
    
    $salesOrder->save();
    
    // =====================================================
    // 2. BUAT TRACKING DI sales_order_tracking
    // =====================================================
    $trackingData = [
        'sales_order_id' => $salesOrder->id,
        'status_so' => $newStatus,
        'keterangan' => null,
        'rencana_tanggal_kirim' => $request->tanggal_pengiriman ?? null,
        'created_by' => $user->id,
    ];
    
    // Set keterangan berdasarkan status
    if ($newStatus == 'packing') {
        $trackingData['keterangan'] = $request->keterangan_packing;
        $tracking = \App\Models\SalesOrderTracking::create($trackingData);
        
        // Upload foto packing
        if ($request->hasFile('foto_packing')) {
            foreach ($request->file('foto_packing') as $file) {
                $path = $file->store('sales-order/foto-packing', 'public');
                \App\Models\SalesOrderPhoto::create([
                    'sales_order_tracking_id' => $tracking->id,
                    'url_foto' => $path,
                    'keterangan_foto' => $request->keterangan_packing ?? 'Foto Packing',
                ]);
            }
        }
    }
    elseif ($newStatus == 'on_shipment') {
        $trackingData['keterangan'] = $request->keterangan_pengiriman;
        $tracking = \App\Models\SalesOrderTracking::create($trackingData);
        
        // Upload foto pengiriman
        if ($request->hasFile('foto_pengiriman')) {
            foreach ($request->file('foto_pengiriman') as $file) {
                $path = $file->store('sales-order/foto-pengiriman', 'public');
                \App\Models\SalesOrderPhoto::create([
                    'sales_order_tracking_id' => $tracking->id,
                    'url_foto' => $path,
                    'keterangan_foto' => $request->keterangan_pengiriman ?? 'Foto Pengiriman',
                ]);
            }
        }
    }
    elseif ($newStatus == 'completed') {
        $trackingData['keterangan'] = 'Sales Order selesai/delivered';
        \App\Models\SalesOrderTracking::create($trackingData);
    }
    elseif ($newStatus == 'canceled') {
        $trackingData['keterangan'] = $request->alasan;
        \App\Models\SalesOrderTracking::create($trackingData);
        
        // Update Item Request
        \App\Models\ItemRequest::where('nomor_ref_so', $salesOrder->nomor_so)
            ->update([
                'status' => 'canceled',
                'user_update' => $user->id,
            ]);
    }
    else {
        // Status lain (down_payment, full_payment, dll)
        \App\Models\SalesOrderTracking::create($trackingData);
    }

    return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
        ->with('success', 'Status berhasil diupdate menjadi ' . SalesOrder::getStatusList()[$newStatus]);
}
    /**
     * Generate nomor SO
     */
    private function generateNomorSO()
{
    $user = Auth::user();

    $prefix = 'SO/ATL';
    $kodeWilayah = '00.00';
    $wilayahData = null;

    try {

      // ===== UNTUK ADMIN PUSAT =====
        if ($user->isAdmin()) {
            // Ambil slug dari URL (route parameter)
            $slug = request()->route('slug');
            
            if ($slug) {
                // Cari penawaran berdasarkan slug
                $penawaran = \App\Models\Penawaran::where('slug', $slug)->first();
                
                if ($penawaran && $penawaran->partner_id) {
                    $partner = \App\Models\Partner::find($penawaran->partner_id);
                    
                    // Jika partner memiliki kabupaten_id, gunakan untuk kode wilayah
                    if ($partner && !empty($partner->kabupaten_id)) {
                        $kabupatenId = $partner->kabupaten_id;
                        
                        // Cari kode wilayah dari kabupaten_id
                        $wilayah = \App\Models\WilayahIndo::with('parent')
                            ->where('id', $kabupatenId)
                            ->first();
                        
                        if ($wilayah) {
                            $kodeWilayah = $wilayah->id;
                            $wilayahData = $wilayah;
                            
                            \Log::info('Admin: menggunakan kode wilayah dari partner penawaran', [
                                'user_id' => $user->id,
                                'penawaran_id' => $penawaran->id,
                                'partner_id' => $partner->id,
                                'partner_name' => $partner->nama_perusahaan,
                                'kabupaten_id' => $kabupatenId,
                                'kode_wilayah' => $kodeWilayah
                            ]);
                        }
                    }
                } else {
                    // Jika tidak ada penawaran, coba dari pipeline
                    $pipelineCode = request()->input('nomor_proyek');
                    if ($pipelineCode) {
                        $pipeline = \App\Models\MstPipeline::where('pipeline_code', $pipelineCode)->first();
                        if ($pipeline && $pipeline->partner_id) {
                            $partner = \App\Models\Partner::find($pipeline->partner_id);
                            if ($partner && !empty($partner->kabupaten_id)) {
                                $kodeWilayah = $partner->kabupaten_id;
                                \Log::info('Admin: menggunakan kode wilayah dari pipeline', [
                                    'kode_wilayah' => $kodeWilayah
                                ]);
                            }
                        }
                    }
                }
            }
            
            // Jika masih default, coba ambil dari request
            if ($kodeWilayah === '00.00') {
                $kodeWilayah = request()->input('kode_wilayah', '00.00');
            }
        }
        // ===== CEK APAKAH USER ADALAH SBU KOORDINATOR =====
      if ($user->role === 'sbu_koordinator') {
    // Ambil slug dari URL (route parameter)
    $slug = request()->route('slug');
    
    if ($slug) {
        // Cari penawaran berdasarkan slug
        $penawaran = \App\Models\Penawaran::where('slug', $slug)->first();
        
        if ($penawaran && $penawaran->partner_id) {
            $partner = \App\Models\Partner::find($penawaran->partner_id);
            
            // Cek apakah partner ini di bawah naungan SBU yang login
            if ($partner && $partner->sbu_koordinator_id == $user->sbu_id) {
                // Jika partner memiliki kabupaten_id, gunakan untuk kode wilayah
                if (!empty($partner->kabupaten_id)) {
                    $kabupatenId = $partner->kabupaten_id;
                    
                    // Cari kode wilayah dari kabupaten_id
                    $wilayah = \App\Models\WilayahIndo::with('parent')
                        ->where('id', $kabupatenId)
                        ->first();
                    
                    if ($wilayah) {
                        $kodeWilayah = $wilayah->id;
                        $wilayahData = $wilayah;
                        
                        \Log::info('SBU Koordinator: menggunakan kode wilayah dari partner', [
                            'user_id' => $user->id,
                            'partner_id' => $partner->id,
                            'partner_name' => $partner->nama_perusahaan,
                            'partner_temporary' => $partner->partner_temporary,
                            'kabupaten_id' => $kabupatenId,
                            'kode_wilayah' => $kodeWilayah
                        ]);
                    }
                } else {
                    \Log::info('SBU Koordinator: partner tidak memiliki kabupaten_id', [
                        'user_id' => $user->id,
                        'partner_id' => $partner->id,
                        'partner_name' => $partner->nama_perusahaan,
                        'partner_temporary' => $partner->partner_temporary
                    ]);
                }
            } else {
                \Log::warning('SBU Koordinator: partner tidak di bawah naungan', [
                    'user_id' => $user->id,
                    'user_sbu_id' => $user->sbu_id,
                    'partner_id' => $partner->id,
                    'partner_sbu_id' => $partner->sbu_koordinator_id ?? null
                ]);
            }
        }
    }
}
        // ===== UNTUK PARTNER BIASA =====
        elseif ($user->isPartner()) {
            if (!empty($user->sbu_id)) {
                $partner = \App\Models\Partner::find($user->sbu_id);

                if ($partner && !empty($partner->kabupaten_id)) {
                    $kabupatenId = $partner->kabupaten_id;

                    $wilayah = \App\Models\WilayahIndo::with('parent')
                        ->where('id', $kabupatenId)
                        ->first();

                    if ($wilayah) {
                        $kodeWilayah = $wilayah->id;
                        $wilayahData = $wilayah;

                        \Log::info('Partner: menggunakan kode wilayah sendiri', [
                            'user_id' => $user->id,
                            'partner_id' => $partner->id,
                            'kabupaten_id' => $kabupatenId,
                            'kode_wilayah' => $kodeWilayah
                        ]);
                    }
                }
            }
        }
        
    } catch (\Exception $e) {
        \Log::error('Error in generateNomorSO', [
            'message' => $e->getMessage(),
            'user_role' => $user->role
        ]);
    }

    // Cari nomor urut terakhir berdasarkan prefix dan kode wilayah
    $lastSO = SalesOrder::where('nomor_so', 'like', $prefix . '/' . $kodeWilayah . '/%')
        ->orderBy('id', 'desc')
        ->first();

    if ($lastSO) {
        $lastNumber = intval(substr($lastSO->nomor_so, -5));
        $newNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
    } else {
        $newNumber = '00001';
    }

    $nomorSO = $prefix . '/' . $kodeWilayah . '/' . $newNumber;
    
    \Log::info('Generated SO Number', [
        'nomor_so' => $nomorSO,
        'kode_wilayah' => $kodeWilayah,
        'user_role' => $user->role
    ]);

    return [
        'nomor_so' => $nomorSO,
        'kode_wilayah' => $kodeWilayah,
        'wilayah_data' => $wilayahData,
        'slug' => \Illuminate\Support\Str::random(12)
    ];
}
    /**
     * Upload document untuk sales order
     */
   /**
 * Upload document untuk sales order
 */
public function uploadDocument(Request $request, $slug)
{
    // Tambahkan isSbu() di sini
    if (!Auth::user()->isAdmin() && !Auth::user()->isSbu() && !Auth::user()->isPartner()) {
        abort(403, 'Unauthorized action.');
    }

    $user = Auth::user();
    $salesOrder = SalesOrder::where('slug', $slug)
        ->firstOrFail();

    // Hapus pengecekan ini karena firstOrFail sudah handle
    // if (!$salesOrder) {
    //     abort(403, 'Unauthorized access.');
    // }

    // Validasi status
    $allowedStatusForUpload = [
        SalesOrder::STATUS_DOWN_PAYMENT,
        SalesOrder::STATUS_FULL_PAYMENT,
        SalesOrder::STATUS_PACKING,
        SalesOrder::STATUS_ON_SHIPMENT,
    ];

    if (!in_array($salesOrder->status, $allowedStatusForUpload)) {
        return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
            ->with('error', 'Upload dokumen hanya dapat dilakukan pada status: Down Payment, Full Payment, Packing, atau On Shipment.');
    }

    try {
        $request->validate([
            'type_doc_id' => 'required|exists:master_type_docs,id',
            'upload_document' => 'required|image|mimes:jpeg,png,jpg|max:2048',
              'catatan' => 'nullable|string|max:500' // 🔥 tambahkan ini
        ], [
            'type_doc_id.required' => 'Jenis dokumen harus dipilih.',
            'type_doc_id.exists' => 'Jenis dokumen tidak valid.',
            'upload_document.required' => 'File dokumen wajib diupload.',
            'upload_document.image' => 'File harus berupa gambar.',
            'upload_document.mimes' => 'Format file harus: jpeg, png, jpg.',
            'upload_document.max' => 'Ukuran file maksimal 2MB.',
        ]);

        DB::transaction(function () use ($request, $salesOrder) {
            $path = $request->file('upload_document')->store('sales-order-documents', 'public');

            $salesOrder->documents()->create([
                'type_doc_id' => $request->type_doc_id,
                'upload_document' => $path,
                'catatan' => $request->catatan
            ]);
        });

        return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
            ->with('success', 'Dokumen berhasil diupload.');
    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
            ->with('error', $e->validator->errors()->first());
    }
}

    /**
     * Delete document
     */
    public function deleteDocument($slug, $documentId) // Ubah dari $id ke $slug
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->isPartner()) {
            abort(403, 'Unauthorized action.');
        }

        $user = Auth::user();

        $salesOrder = SalesOrder::filterByUserRole($user)
            ->where('slug', $slug) // Cari berdasarkan slug
            ->firstOrFail();

        if (!$salesOrder) {
            abort(403, 'Unauthorized access.');
        }

        // ✅ VALIDASI STATUS: Hanya bisa hapus jika status tertentu
        $allowedStatusForUpload = [
            SalesOrder::STATUS_DOWN_PAYMENT,
            SalesOrder::STATUS_FULL_PAYMENT,
            SalesOrder::STATUS_PACKING,
            SalesOrder::STATUS_ON_SHIPMENT,
        ];

        if (!in_array($salesOrder->status, $allowedStatusForUpload)) {
            return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
                ->with('error', 'Hapus dokumen hanya dapat dilakukan pada status: Down Payment, Full Payment, Packing, atau On Shipment.');
        }

        // Cek apakah status sudah completed atau canceled
        if (in_array($salesOrder->status, [SalesOrder::STATUS_COMPLETED, SalesOrder::STATUS_CANCELED])) {
            return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
                ->with('error', 'Tidak dapat menghapus dokumen karena status sudah ' .
                    ($salesOrder->status == SalesOrder::STATUS_COMPLETED ? 'completed/delivered' : 'canceled'));
        }

        $document = $salesOrder->documents()->findOrFail($documentId);

        DB::transaction(function () use ($document) {
            if ($document->upload_document) {
                Storage::disk('public')->delete($document->upload_document);
            }
            $document->delete();
        });

        return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
            ->with('success', 'Dokumen berhasil dihapus.');
    }
    /**
     * Get route prefix based on user role
     */
    private function getRoutePrefix()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return 'admin';
        } elseif ($user->isSbu()) {
            return 'sbu';
        } elseif ($user->isPartner()) {
            return 'partnership';
        }

        abort(403, 'Unauthorized access.');
    }
    /**
     * Update document
     */
    public function updateDocument(Request $request, $slug, $documentId) // Ubah dari $id ke $slug
    {
       if (!Auth::user()->isAdmin() && !Auth::user()->isSbu() && !Auth::user()->isPartner()) {
    abort(403, 'Unauthorized action.');
}

        $user = Auth::user();
        $salesOrder = SalesOrder::filterByUserRole($user)
            ->where('slug', $slug) // Cari berdasarkan slug
            ->firstOrFail();


        if (!$salesOrder) {
            abort(403, 'Unauthorized access.');
        }

        // Validasi status
        $allowedStatusForUpload = [
            SalesOrder::STATUS_DOWN_PAYMENT,
            SalesOrder::STATUS_FULL_PAYMENT,
            SalesOrder::STATUS_PACKING,
            SalesOrder::STATUS_ON_SHIPMENT,
        ];

        if (!in_array($salesOrder->status, $allowedStatusForUpload)) {
            return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
                ->with('error', 'Update dokumen hanya dapat dilakukan pada status: Down Payment, Full Payment, Packing, atau On Shipment.');
        }

        $document = $salesOrder->documents()->findOrFail($documentId);

        // Validasi request dengan pesan kustom
        try {
            $request->validate([
                'type_doc_id' => 'required|exists:master_type_docs,id',
                'upload_document' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ], [
                'type_doc_id.required' => 'Jenis dokumen harus dipilih.',
                'type_doc_id.exists' => 'Jenis dokumen tidak valid.',
                'upload_document.image' => 'File harus berupa gambar.',
                'upload_document.mimes' => 'Format file harus: jpeg, png, jpg.',
                'upload_document.max' => 'Ukuran file maksimal 2MB.',
            ]);

            DB::transaction(function () use ($request, $document) {
                $data = [
                    'type_doc_id' => $request->type_doc_id,
                ];

                // Update file jika ada upload baru
                if ($request->hasFile('upload_document')) {
                    // Cek ukuran file manual
                    $file = $request->file('upload_document');
                    if ($file->getSize() > 2048 * 1024) { // 2MB dalam bytes
                        throw new \Exception('Ukuran file terlalu besar. Maksimal 2MB.');
                    }

                    // Hapus file lama
                    if ($document->upload_document) {
                        Storage::disk('public')->delete($document->upload_document);
                    }

                    $path = $request->file('upload_document')->store('sales-order-documents', 'public');
                    $data['upload_document'] = $path;
                }

                $document->update($data);
            });

            return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
                ->with('success', 'Dokumen berhasil diupdate.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Jika validasi gagal, kembalikan dengan error
            return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
                ->with('error', $e->validator->errors()->first())
                ->with('open_edit_modal', true)
                ->with('edit_document_id', $documentId)
                ->with('edit_type_doc_id', $request->type_doc_id);
        } catch (\Exception $e) {
            // Error lainnya
            return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $slug)
                ->with('error', 'Gagal mengupdate dokumen: ' . $e->getMessage())
                ->with('open_edit_modal', true)
                ->with('edit_document_id', $documentId)
                ->with('edit_type_doc_id', $request->type_doc_id);
        }
    }
    /**
     * Get accessories for a product (API endpoint)
     */
   public function getAccessories($productId)
{
    $product = Product::with(['accessories' => function ($q) {
        $q->select(
            'products.id',
            'kode_produk',
            'nama_produk',
            'harga_price_list',
            'harga_pokok_pembelian',  // ← TAMBAHKAN INI
            'unit_id',
            'tipe_produk',
            'kategori_id'  // ← TAMBAHKAN kategori_id
        )->with(['unitData', 'category']); // ← TAMBAHKAN relasi category
    }])->findOrFail($productId);

    $accessories = $product->accessories->map(function ($item) {
        $unitName = $item->unitData ? $item->unitData->unit_name : ($item->unit ?? 'PCS');
        $kategoriName = $item->category ? $item->category->category_name : '-'; // ← AMBIL NAMA KATEGORI

        return [
            'id' => $item->id,
            'kode_produk' => $item->kode_produk,
            'nama_produk' => $item->nama_produk,
             'hpp' => $item->harga_pokok_pembelian,
            'kategori' => $kategoriName,  // ← TAMBAHKAN INI
            'harga' => $item->harga_price_list,
            'unit' => $unitName, 
            'tipe' => $item->tipe_produk
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $accessories
    ]);
}
    private function canAccessSalesOrder($salesOrder, $user)
{
    // Admin: akses semua
    if ($user->isAdmin()) {
        return true;
    }
    
    // SBU Koordinator
    if ($user->isSbu()) {
        // Cek apakah sales order ini dari partner temporary
        $isPartnerTemporary = false;
        
        // Cari penawaran berdasarkan nomor_proyek atau no_penawaran
        $penawaran = \App\Models\Penawaran::where('no_proyek', $salesOrder->nomor_proyek)
            ->orWhere('no_penawaran', $salesOrder->no_penawaran)
            ->first();
        
        if ($penawaran && $penawaran->partner_id) {
            $partner = \App\Models\Partner::find($penawaran->partner_id);
            if ($partner && $partner->partner_temporary == 'YES') {
                $isPartnerTemporary = true;
            }
        }
        
        // SBU bisa akses jika partner_temporary == YES
        if ($isPartnerTemporary) {
            return true;
        }
        
        // Optional: SBU juga bisa akses jika sales order dibuat oleh user yang partner-nya di bawah SBU
        // Cek apakah user_create memiliki partner dengan sbu_koordinator_id = $user->sbu_id
        $creator = $salesOrder->creator;
        if ($creator && $creator->partner_id) {
            $partner = \App\Models\Partner::find($creator->partner_id);
            if ($partner && $partner->sbu_koordinator_id == $user->sbu_id) {
                return true;
            }
        }
        
        return false;
    }
    
    // Partner/Partnership: akses jika dia pemilik SO
    if ($user->isPartner() || $user->role == 'partnership') {
        return $salesOrder->user_create == $user->id;
    }
    
    return false;
}
    /**
     * Display profit loss analysis for sales order.
     */
    public function profitLoss($slug)
    {
        $user = Auth::user();

        $salesOrder = SalesOrder::with([
            'items.product',
            'creator'
        ])
            // ->filterByUserRole($user)
            ->where('slug', $slug)
            ->firstOrFail();

        // Cek akses
        if (!$this->canAccessSalesOrder($salesOrder, $user)) {
            abort(403, 'Unauthorized access.');
        }

        // Hitung laba rugi
        $profitLoss = $salesOrder->profit_loss;
        $profitLossSummary = $salesOrder->profit_loss_summary;

        $userRole = $user->role;

        return view('sales-orders.profit-loss', compact(
            'salesOrder',
            'userRole',
            'profitLoss',
            'profitLossSummary'
        ));
    }

    /**
     * Print profit loss analysis.
     */
    public function profitLossPrint($slug)
    {
        $user = Auth::user();

        $salesOrder = SalesOrder::with([
            'items.product',
            'creator'
        ])
            // ->filterByUserRole($user)
            ->where('slug', $slug)
            ->firstOrFail();

        // Cek akses
        if (!$this->canAccessSalesOrder($salesOrder, $user)) {
            abort(403, 'Unauthorized access.');
        }

        // Hitung laba rugi
        $profitLoss = $salesOrder->profit_loss;
        $profitLossSummary = $salesOrder->profit_loss_summary;

        return view('sales-orders.profit-loss-print', compact(
            'salesOrder',
            'profitLoss',
            'profitLossSummary'
        ));
    }

    /**
     * Get pipeline data by code for AJAX request
     */
    public function getPipelineByCode($code)
    {
        $pipeline = \App\Models\MstPipeline::where('pipeline_code', $code)->first();

        if ($pipeline) {
            return response()->json([
                'success' => true,
                'data' => [
                    'pipeline_code' => $pipeline->pipeline_code,
                    'pipeline_name' => $pipeline->pipeline_name,
                    'alamat_proyek' => $pipeline->alamat_proyek,
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Pipeline not found'
        ]);
    }

    /**
     * Show form for creating sales order from penawaran
     */
    public function createFromPenawaran(Request $request, $param = null)
{
    Log::info('Accessing createFromPenawaran method', [
        'user' => Auth::user()->name,
        'role' => Auth::user()->role,
        'param' => $param
    ]);

    $user = Auth::user();
    $allowedRoles = ['admin_pusat', 'super_admin', 'admin', 'sbu_koordinator', 'partner', 'partnership'];
    if (!in_array($user->role, $allowedRoles)) {
        Log::warning('Unauthorized access to createFromPenawaran', [
            'user' => $user->name,
            'role' => $user->role
        ]);
        abort(403, 'Unauthorized action. Hanya Admin, SBU, dan Partner yang dapat mengakses.');
    }

    // ===== AMBIL DATA PENAWARAN BERDASARKAN ROLE =====
    $penawaran = null;
    
    // LOGIKA UNTUK PARTNER (pakai ID)
    if ($user->role === 'partner' || $user->role === 'partnership') {
        // Partner harus menggunakan ID
        if ($param && is_numeric($param)) {
            Log::info('Partner accessing via ID', ['penawaran_id' => $param]);
            $penawaran = Penawaran::with(['details', 'customer', 'details.produk'])
                ->where('id', $param)
                ->where('partner_id', $user->sbu_id) // Pastikan milik partner tersebut
                ->first();
        } else {
            abort(400, 'Partner harus menggunakan ID numerik untuk mengakses penawaran');
        }
    } 
    // LOGIKA UNTUK SBU KOORDINATOR (pakai slug)
    elseif ($user->role === 'sbu_koordinator') {
        // SBU Koordinator harus menggunakan slug
        if ($param && !is_numeric($param)) {
            Log::info('SBU Koordinator accessing via slug', ['slug' => $param]);
            $penawaran = Penawaran::with(['details', 'customer', 'details.produk'])
                ->where('slug', $param)
                ->first();
        } else {
            abort(400, 'SBU Koordinator harus menggunakan slug untuk mengakses penawaran');
        }
    }
    // LOGIKA UNTUK ADMIN (bisa ID atau slug)
    else {
        if ($param) {
            if (is_numeric($param)) {
                // Cari berdasarkan ID
                $penawaran = Penawaran::with(['details', 'customer', 'details.produk'])
                    ->where('id', $param)
                    ->first();
            } else {
                // Cari berdasarkan slug
                $penawaran = Penawaran::with(['details', 'customer', 'details.produk'])
                    ->where('slug', $param)
                    ->first();
            }
        }
    }

        // Data untuk dropdown
        $products = Product::with('category')
            ->orderBy('nama_produk')
            ->get();

        $pipelines = \App\Models\MstPipeline::orderBy('pipeline_code')
            ->get(['pipeline_id', 'pipeline_code', 'pipeline_name', 'alamat_proyek']);

        $user = Auth::user();
        $customers = collect();

        $mainProducts = Product::where('tipe_produk', 'main')
            ->with(['accessories' => function ($q) {
                $q->select('products.id', 'kode_produk', 'nama_produk', 'tipe_produk');
            }])
            ->get()
            ->mapWithKeys(function ($product) {
                return [
                    $product->id => [
                        'id' => $product->id,
                        'kode' => $product->kode_produk,
                        'nama' => $product->nama_produk,
                        'has_accessories' => $product->accessories->count() > 0,
                        'accessory_count' => $product->accessories->count()
                    ]
                ];
            });

        // Ambil customers berdasarkan role
        if ($user->isPartner()) {
            $customers = Customer::where('partner_id', $user->sbu_id)
                ->orderBy('customer_name')
                ->get();
        } elseif ($user->isAdmin()) {
            $customers = Customer::orderBy('customer_name')
                ->get();
        }

        // Generate nomor SO
        $generated = $this->generateNomorSO();
        $nomor_so = $generated['nomor_so'];
        $kode_wilayah = $generated['kode_wilayah'];

        // Data wilayah
        $selectedWilayah = null;
        if ($kode_wilayah && $kode_wilayah !== '00.00') {
            $selectedWilayah = \App\Models\WilayahIndo::with('parent')
                ->where('id', $kode_wilayah)
                ->first();
        }

        // ===== DATA DARI PENAWARAN =====
        $penawaranData = [];
        $itemsFromPenawaran = [];

    if ($penawaran) {
    // Cari pipeline berdasarkan no_proyek yang ada di penawaran
    $pipeline = \App\Models\MstPipeline::where('pipeline_code', $penawaran->no_proyek)->first();
    
    $penawaranData = [
        'nomor_ref_pelanggan' => '',
        'no_penawaran' => $penawaran->no_penawaran,
        'pemesan' => $penawaran->customer->customer_name,
        'customer_id' => $penawaran->customer->id,
        'npwp' => $penawaran->customer->npwp,
        'nomor_proyek' => $penawaran->no_proyek,
        'nama_proyek' => $penawaran->nama_proyek,
        'alamat_proyek' => $pipeline->alamat_proyek ?? '',
        'diskon' => $penawaran->diskon_header ?? 0,
        'ppn_persen' => 11,
    ];

    // Kumpulkan semua product_id dari detail
    $productIds = [];
    foreach ($penawaran->details as $detail) {
        if ($detail->produk_id) {
            $productIds[] = $detail->produk_id;
        }
    }
    
    
    // Ambil semua produk beserta kategori (join dengan categories)
    $productsWithCategory = \App\Models\Product::leftJoin('categories', 'products.kategori_id', '=', 'categories.id')
        ->whereIn('products.id', $productIds)
        ->select('products.*', 'categories.category_name')
        ->get()
        ->keyBy('id');
    
    // Items dari penawaran
    foreach ($penawaran->details as $detail) {
        $kategori = '-';
        if ($detail->produk_id && isset($productsWithCategory[$detail->produk_id])) {
            $produk = $productsWithCategory[$detail->produk_id];
            $kategori = $produk->category_name ?? '-';
        }
        
        $itemsFromPenawaran[] = [
            'product_id' => $detail->produk_id,
            'kode_produk' => $detail->kode_produk,
            'nama_produk' => $detail->nama_produk,
            'kategori' => $kategori,
            'unit' => $detail->unit,
            'qty' => $detail->qty,
            'harga' => $detail->harga,
               'hpp_produk' => $detail->hpp_produk,  // ← AMBIL LANGSUNG DARI DETAIL PENAWARAN
            'diskon_persen' => $detail->diskon_persen ?? 0,
            'diskon_nominal' => $detail->diskon_nominal ?? 0,
        ];
    }
    // dd($itemsFromPenawaran);
}

        $userRole = $user->role;

        return view('sales-orders.create', compact(
            'products',
            'nomor_so',
            'kode_wilayah',
            'selectedWilayah',
            'userRole',
            'customers',
            'mainProducts',
            'pipelines',
            'penawaranData',      // Tambahkan ini
            'itemsFromPenawaran'  // Tambahkan ini
        ));
    }
   public function updateRencanaPengiriman(Request $request, SalesOrder $salesOrder)
{
    $request->validate([
        'rencana_tanggal_kirim' => 'required|date|after_or_equal:today',
        'notes_pengiriman' => 'nullable|string|max:1000',
    ]);
    
    // 1. Buat tracking baru
    $tracking = SalesOrderTracking::create([
        'sales_order_id' => $salesOrder->id,
        'status_so' => 'preparetion',
        'keterangan' => $request->notes_pengiriman,
        'rencana_tanggal_kirim' => $request->rencana_tanggal_kirim,
        'created_by' => auth()->id(),
    ]);
    
    // 2. Update status di sales_orders (opsional, untuk akses cepat)
    $salesOrder->update([
        'status' => 'preparetion',
    ]);
    
    // 3. Jika ada foto yang diupload
    if ($request->hasFile('foto')) {
        foreach ($request->file('foto') as $file) {
            $path = $file->store('sales-order-fotos', 'public');
            SalesOrderPhoto::create([
                'sales_order_tracking_id' => $tracking->id,
                'url_foto' => $path,
                'keterangan_foto' => 'Rencana pengiriman - preparation',
            ]);
        }
    }
    
    return redirect()->back()->with('success', 'Rencana pengiriman disimpan, status berhasil diupdate ke Preparation');
}
}
