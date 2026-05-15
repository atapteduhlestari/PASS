<?php
// app/Http/Controllers/ItemRequestController.php

namespace App\Http\Controllers;

use App\Models\ItemRequest;
use App\Models\ItemRequestItem;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class ItemRequestController extends Controller
{
    /**
     * Display a listing of item requests.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Gunakan Gate atau cek manual
        if (!$user->isAdmin() && !$user->isSbu() && !$user->isPartner()) {
            abort(403, 'Unauthorized access.');
        }

        // Log untuk debugging
        \Illuminate\Support\Facades\Log::info('ItemRequest Index - User:', [
            'user_id' => $user->id,
            'role' => $user->role,
            'sbu_id' => $user->sbu_id,
            'partner_id' => $user->partner_id
        ]);

        // Mulai query dengan filter forUser
        $query = ItemRequest::with(['salesOrder', 'creator', 'partner'])
            ->forUser($user)
            ->latest();

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_ir', 'like', "%{$search}%")
                    ->orWhere('nomor_ref_so', 'like', "%{$search}%")
                    ->orWhere('nama_proyek', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_ir', '>=', $request->tanggal_awal);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_ir', '<=', $request->tanggal_akhir);
        }

        // Filter berdasarkan partner (khusus SBU dan Admin)
        if ($request->filled('kode_partner') && ($user->isAdmin() || $user->isSbu())) {
            $query->where('kode_partner', $request->kode_partner);
        }

        // Hitung statistik untuk dashboard
        $statistics = null;
        if ($user->isSbu()) {
            $statistics = [
                'total' => (clone $query)->count(),
                'on_process' => (clone $query)->where('status', ItemRequest::STATUS_ON_PROCESS)->count(),
                'terkirim' => (clone $query)->where('status', ItemRequest::STATUS_TERKIRIM)->count(),
                'batal' => (clone $query)->where('status', ItemRequest::STATUS_BATAL)->count(),
            ];
        }

        $itemRequests = $query->paginate(15)->withQueryString();
        $statusList = ItemRequest::getStatusList();
        $userRole = $user->role;

        // Untuk SBU, ambil daftar partner di bawahnya untuk filter
        $partnerList = [];
        if ($user->isSbu()) {
            $partnerList = Partner::where('sbu_koordinator_id', $user->sbu_id)
                ->select('kode_partner', 'nama_perusahaan')
                ->orderBy('nama_perusahaan')
                ->get();
        }

        return view('item-requests.index', compact(
            'itemRequests',
            'statusList',
            'userRole',
            'statistics',
            'partnerList'
        ));
    }

  /**
 * Show form to create item request from sales order.
 */
public function createFromSo($salesOrderId)
{
    $user = Auth::user();

    if (!Gate::allows('create', ItemRequest::class)) {
        abort(403, 'Unauthorized action.');
    }
    
    // Cek akses: hanya admin, partner, dan sbu
    if (!$user->isAdmin() && !$user->isPartner() && !$user->isSbu()) {
        abort(403, 'Unauthorized action.');
    }

    // Ambil data sales order
    $salesOrder = SalesOrder::with(['items.product', 'creator'])
        ->where('nomor_so', $salesOrderId)
        ->orWhere('id', $salesOrderId)
        ->firstOrFail();

    // ===== PERBAIKAN: CEK AKSES UNTUK SBU =====
    $hasAccess = false;
    
    if ($user->isAdmin()) {
        // Admin: akses semua
        $hasAccess = true;
    } 
    elseif ($user->isPartner()) {
        // Partner: hanya akses SO yang dibuatnya
        $hasAccess = ($salesOrder->user_create == $user->id);
    } 
    elseif ($user->isSbu()) {
        // SBU: bisa akses jika dari partner temporary
        $isPartnerTemporary = false;
        
        // Cari penawaran dari SO ini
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
        $hasAccess = $isPartnerTemporary;
    }
    
    if (!$hasAccess) {
        abort(403, 'Anda tidak memiliki akses ke Sales Order ini.');
    }

    // Cek apakah SO bisa generate IR (minimal down payment)
    if (!$salesOrder->canGenerateItemRequest()) {
        $statusLabels = [
            'invoice' => 'Invoice',
            'down_payment' => 'Down Payment',
            'full_payment' => 'Full Payment',
            'packing' => 'Packing',
            'on_shipment' => 'On Shipment',
            'completed' => 'Completed',
            'canceled' => 'Canceled',
        ];
        $currentStatus = $statusLabels[$salesOrder->status] ?? $salesOrder->status;

        return redirect()->route($this->getRoutePrefix() . '.sales-orders.show', $salesOrder->slug)
            ->with('error', "Sales Order dengan status '$currentStatus' tidak dapat dibuatkan Item Request. Minimal status Down Payment.");
    }

    // ============================================
    // Ambil data partner dengan field yang benar
    // ============================================
    $partner = null;
    $sbuKoordinator = null;
    
    if ($user->isPartner()) {
        // Cari partner berdasarkan sbu_id
        $partner = Partner::find($user->sbu_id);
        
        if ($partner && !empty($partner->sbu_koordinator_id)) {
            $sbuKoordinator = \App\Models\SbuKoordinator::find($partner->sbu_koordinator_id);
        }
    } 
    elseif ($user->isAdmin()) {
    // Untuk admin, cari partner dari penawaran
    $penawaran = \App\Models\Penawaran::where('no_penawaran', $salesOrder->no_penawaran)
        ->with('customer.partner')
        ->first();
    
    if ($penawaran && $penawaran->customer && $penawaran->customer->partner) {
        $partner = $penawaran->customer->partner;
        
        if ($partner && !empty($partner->sbu_koordinator_id)) {
            $sbuKoordinator = \App\Models\SbuKoordinator::find($partner->sbu_koordinator_id);
        }
        
        Log::info('Admin mendapatkan partner dari penawaran', [
            'sales_order_id' => $salesOrder->id,
            'no_penawaran' => $salesOrder->no_penawaran,
            'partner_id' => $partner->id ?? null,
            'partner_name' => $partner->nama_perusahaan ?? null
        ]);
    }
}
    elseif ($user->isSbu()) {
        // Untuk SBU, cari partner dari penawaran (partner temporary)
        $penawaran = \App\Models\Penawaran::where('no_proyek', $salesOrder->nomor_proyek)
            ->orWhere('no_penawaran', $salesOrder->no_penawaran)
            ->first();
        
        if ($penawaran && $penawaran->partner_id) {
            $partner = \App\Models\Partner::find($penawaran->partner_id);
            
            if ($partner && !empty($partner->sbu_koordinator_id)) {
                $sbuKoordinator = \App\Models\SbuKoordinator::find($partner->sbu_koordinator_id);
            }
        }
        
        Log::info('SBU membuat Item Request untuk partner temporary', [
            'user_id' => $user->id,
            'partner_id' => $partner->id ?? null,
            'partner_name' => $partner->nama_perusahaan ?? null,
            'sales_order_id' => $salesOrder->id
        ]);
    }

    return view('item-requests.create-from-so', compact('salesOrder', 'partner', 'sbuKoordinator'));
}

    /**
     * Generate item request from sales order.
     */
/**
 * Generate item request from sales order.
 */
public function generateFromSo(Request $request, $salesOrderId)
{
    // ============================================
    // LANGKAH 1: CEK USER LOGIN
    // ============================================
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $user = Auth::user();

    // ============================================
    // LANGKAH 2: CEK AKSES - ADMIN, PARTNER, DAN SBU
    // ============================================
    // PERBAIKAN: Tambahkan isSbu()
    if (!$user->isAdmin() && !$user->isPartner() && !$user->isSbu()) {
        Log::warning('User tidak memiliki akses ke generateFromSo', [
            'user_id' => $user->id,
            'user_role' => $user->role,
            'isAdmin' => $user->isAdmin(),
            'isPartner' => $user->isPartner(),
            'isSbu' => $user->isSbu()
        ]);
        return redirect()->back()
            ->with('error', 'Anda tidak memiliki izin untuk membuat Item Request. Role Anda: ' . $user->role)
            ->withInput();
    }

    // ============================================
    // LANGKAH 3: VALIDASI INPUT
    // ============================================
    $validator = Validator::make($request->all(), [
        'tanggal_kirim' => 'required|date',
        'memo' => 'nullable|string|max:500',
        'nomor_kwitansi' => 'nullable|string|max:100',
        'nomor_proyek' => 'nullable|string|max:255',
        'nama_proyek' => 'nullable|string|max:255',
        'alamat_proyek' => 'nullable|string',
        'items' => 'required|array|min:1',
        'items.*.qty' => 'required|numeric|min:0.01',
        'items.*.product_id' => 'required|exists:products,id',
    ], [
        'tanggal_kirim.required' => 'Tanggal kirim wajib diisi.',
        'items.required' => 'Minimal satu item harus dipilih.',
        'items.*.qty.min' => 'Quantity tidak boleh 0.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    // ============================================
    // LANGKAH 4: AMBIL DATA SALES ORDER
    // ============================================
    $salesOrder = SalesOrder::with(['items.product'])
        ->where('nomor_so', $salesOrderId)
        ->orWhere('id', $salesOrderId)
        ->first();

    if (!$salesOrder) {
        return redirect()->back()
            ->with('error', 'Sales Order tidak ditemukan.')
            ->withInput();
    }

    // ============================================
    // LANGKAH 5: CEK AKSES KE SALES ORDER (DENGAN PARTNER TEMPORARY)
    // ============================================
    $hasAccess = false;
    
    if ($user->isAdmin()) {
        $hasAccess = true;
    } 
    elseif ($user->isPartner()) {
        $hasAccess = ($salesOrder->user_create == $user->id);
    } 
    elseif ($user->isSbu()) {
        // Cek apakah dari partner temporary
        $isPartnerTemporary = false;
        $penawaran = \App\Models\Penawaran::where('no_proyek', $salesOrder->nomor_proyek)
            ->orWhere('no_penawaran', $salesOrder->no_penawaran)
            ->first();
        
        if ($penawaran && $penawaran->partner_id) {
            $partner = \App\Models\Partner::find($penawaran->partner_id);
            if ($partner && $partner->partner_temporary == 'YES') {
                $isPartnerTemporary = true;
            }
        }
        
        $hasAccess = $isPartnerTemporary;
        
        Log::info('SBU akses ke Sales Order', [
            'user_id' => $user->id,
            'sales_order_id' => $salesOrder->id,
            'isPartnerTemporary' => $isPartnerTemporary,
            'hasAccess' => $hasAccess
        ]);
    }
    
    if (!$hasAccess) {
        return redirect()->back()
            ->with('error', 'Anda tidak memiliki akses ke Sales Order ini.')
            ->withInput();
    }

    // ============================================
    // LANGKAH 6: CEK APAKAH SO BISA GENERATE IR
    // ============================================
    if (!$salesOrder->canGenerateItemRequest()) {
        return redirect()->back()
            ->with('error', 'Sales Order tidak dapat dibuatkan Item Request karena status: ' . $salesOrder->status)
            ->withInput();
    }

    // ============================================
    // LANGKAH 7: VALIDASI QTY TIDAK MELEBIHI SO
    // ============================================
    foreach ($request->items as $index => $itemData) {
        $soItem = SalesOrderItem::where('sales_order_id', $salesOrder->id)
            ->where('product_id', $itemData['product_id'])
            ->first();

        if (!$soItem) {
            return redirect()->back()
                ->with('error', 'Item produk dengan ID ' . $itemData['product_id'] . ' tidak ditemukan di Sales Order.')
                ->withInput();
        }

        if ($itemData['qty'] > $soItem->qty) {
            return redirect()->back()
                ->with('error', "Qty untuk produk {$soItem->nama_produk} melebihi qty di Sales Order (max {$soItem->qty}).")
                ->withInput();
        }
    }

    // ============================================
    // LANGKAH 8: AMBIL DATA PARTNER
    // ============================================
    $partner = null;
    
    if ($user->isPartner()) {
        // Partner: cari partner berdasarkan sbu_id
        $partner = Partner::find($user->sbu_id);
    } 
    elseif ($user->isSbu()) {
        // SBU: cari partner dari penawaran (partner temporary)
        $penawaran = \App\Models\Penawaran::where('no_proyek', $salesOrder->nomor_proyek)
            ->orWhere('no_penawaran', $salesOrder->no_penawaran)
            ->first();
        
        if ($penawaran && $penawaran->partner_id) {
            $partner = Partner::find($penawaran->partner_id);
            Log::info('SBU mendapatkan partner dari penawaran', [
                'partner_id' => $partner->id ?? null,
                'partner_name' => $partner->nama_perusahaan ?? null
            ]);
        }
    }

    

    DB::beginTransaction();

    try {
        // ============================================
        // LANGKAH 9: BUAT HEADER ITEM REQUEST
        // ============================================
        $itemRequest = new ItemRequest();

        // Generate nomor IR
        $nomorIR = $this->generateNomorIR($partner, $salesOrder);
        $itemRequest->nomor_ir = $nomorIR;

        // Ambil kode_partner
        $kodePartner = null;
        
        if ($request->has('kode_partner') && !empty($request->kode_partner)) {
            $kodePartner = $request->kode_partner;
            Log::info('✅ Kode partner dari REQUEST: ' . $kodePartner);
        } elseif ($partner && !empty($partner->kode_partner)) {
            $kodePartner = $partner->kode_partner;
            Log::info('✅ Kode partner dari PARTNER: ' . $kodePartner);
        } else {
            Log::warning('❌ Kode partner TIDAK ADA');
        }
        
        $itemRequest->kode_partner = $kodePartner;

        // Ambil npwp
        $npwp = null;
        
        if ($request->has('npwp') && !empty($request->npwp)) {
            $npwp = $request->npwp;
            Log::info('✅ NPWP dari REQUEST: ' . $npwp);
        } elseif ($partner && !empty($partner->no_npwp)) {
            $npwp = $partner->no_npwp;
            Log::info('✅ NPWP dari PARTNER: ' . $npwp);
        } elseif (!empty($salesOrder->npwp)) {
            $npwp = $salesOrder->npwp;
        }
        
        $itemRequest->npwp = $npwp;

        // Ambil sbu_koordinator_id
        $sbuKoordinatorId = null;
        if ($request->has('sbu_koordinator_id') && !empty($request->sbu_koordinator_id)) {
            $sbuKoordinatorId = $request->sbu_koordinator_id;
        } elseif ($partner && !empty($partner->sbu_koordinator_id)) {
            $sbuKoordinatorId = $partner->sbu_koordinator_id;
        }
        
        $itemRequest->sbu_koordinator_id = $sbuKoordinatorId;

        // Field lainnya
        $itemRequest->tanggal_ir = now();
        $itemRequest->nomor_ref_so = $salesOrder->nomor_so;
        $itemRequest->syarat_pembayaran = $request->syarat_pembayaran ?? $salesOrder->syarat_pembayaran;
        $itemRequest->tanggal_kirim = $request->tanggal_kirim;
        $itemRequest->memo = $request->memo;
        $itemRequest->nomor_proyek = $request->nomor_proyek ?? $salesOrder->nomor_proyek;
        $itemRequest->nama_proyek = $request->nama_proyek ?? $salesOrder->nama_proyek;
        $itemRequest->alamat_proyek = $request->alamat_proyek ?? $salesOrder->alamat_proyek;
        $itemRequest->total_sebelum_ppn = $request->total_sebelum_ppn ?? $salesOrder->total_setelah_diskon;
        $itemRequest->ppn_penjualan = $request->ppn_penjualan ?? $salesOrder->ppn;
        $itemRequest->total = $request->total ?? $salesOrder->total;
        $itemRequest->nomor_kwitansi = $request->nomor_kwitansi;
        $itemRequest->status = ItemRequest::STATUS_ON_PROCESS;
        $itemRequest->user_create = $user->id;

        // Simpan header
        $itemRequest->save();

        Log::info('Item Request created', [
            'nomor_ir' => $itemRequest->nomor_ir,
            'user_role' => $user->role,
            'user_id' => $user->id
        ]);

        // ============================================
        // LANGKAH 10: BUAT ITEMS
        // ============================================
        foreach ($request->items as $index => $itemData) {
            $product = \App\Models\Product::find($itemData['product_id']);
            $soItem = SalesOrderItem::where('sales_order_id', $salesOrder->id)
                ->where('product_id', $itemData['product_id'])
                ->first();

            if (!$soItem) {
                throw new \Exception("Item produk tidak ditemukan di Sales Order.");
            }

            $qty = $itemData['qty'];
            $harga = $soItem->harga;
            $diskonPersen = $soItem->diskon_persen;
            $subtotal = $harga * $qty;
            $diskonNominal = $subtotal * ($diskonPersen / 100);
            $hargaSetelahDiskon = $harga - ($diskonNominal / $qty);
            $jumlah = $subtotal - $diskonNominal;

            ItemRequestItem::create([
                'item_request_id' => $itemRequest->id,
                'product_id' => $itemData['product_id'],
                'kode_produk' => $product->kode_produk,
                'nama_produk' => $product->nama_produk,
                'kategori' => $soItem->kategori,
                'unit' => $soItem->unit,
                'qty' => $qty,
                'harga' => $harga,
                'diskon_persen' => $diskonPersen,
                'diskon_nominal' => $diskonNominal,
                'harga_setelah_diskon' => $hargaSetelahDiskon,
                'jumlah' => $jumlah,
            ]);
        }

        DB::commit();

        return redirect()->route($this->getRoutePrefix() . '.item-requests.show', $itemRequest->slug)
            ->with('success', 'Item Request berhasil dibuat dengan nomor: ' . $itemRequest->nomor_ir);
            
    } catch (\Illuminate\Database\QueryException $e) {
        DB::rollBack();
        Log::error('QueryException generateFromSo', ['error' => $e->getMessage()]);
        return redirect()->back()
            ->with('error', 'Gagal menyimpan data ke database: ' . $e->getMessage())
            ->withInput();
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Exception generateFromSo', ['error' => $e->getMessage()]);
        return redirect()->back()
            ->with('error', 'Gagal membuat Item Request: ' . $e->getMessage())
            ->withInput();
    }
}
    /**
     * ✅ PERBAIKAN: Method untuk generate nomor IR dengan mengambil kode wilayah dari SO
     */
    private function generateNomorIR($partner = null, $salesOrder = null)
    {
        $prefix = 'IR/ATL';
        $kodeWilayah = '00.00';

        // Prioritas 1: Ambil kode wilayah dari Sales Order
        if ($salesOrder && preg_match('/SO\/ATL\/([\d.]+)\//', $salesOrder->nomor_so, $matches)) {
            $kodeWilayah = $matches[1];
            Log::info('generateNomorIR: Menggunakan kode wilayah dari SO: ' . $kodeWilayah);
        }
        // Prioritas 2: Ambil dari partner
        elseif ($partner && !empty($partner->kabupaten_id)) {
            $kabupatenId = $partner->kabupaten_id;
            if (strpos($kabupatenId, '-') !== false) {
                $kabupatenId = explode('-', $kabupatenId)[0];
            }
            $kodeWilayah = $kabupatenId;
            Log::info('generateNomorIR: Menggunakan kode wilayah dari partner: ' . $kodeWilayah);
        } else {
            Log::info('generateNomorIR: Menggunakan default 00.00');
        }

        // Cari nomor urut terakhir untuk kode wilayah ini
        $lastIR = ItemRequest::where('nomor_ir', 'like', $prefix . '/' . $kodeWilayah . '/%')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastIR) {
            $lastNumber = intval(substr($lastIR->nomor_ir, -5));
            $newNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '00001';
        }

        return $prefix . '/' . $kodeWilayah . '/' . $newNumber;
    }

    /**
     * Display the specified item request.
     */
public function show($slug)
{
    $user = Auth::user();

    $itemRequest = ItemRequest::with([
        'salesOrder',
        'items.product',
        'creator',
        'updater',
        'partner',
        'sbuKoordinator'
    ])
        ->where('slug', $slug)
        ->firstOrFail();
        
    // Logging untuk debugging
    Log::info('ItemRequest Show - Data:', [
        'id' => $itemRequest->id,
        'nomor_ir' => $itemRequest->nomor_ir,
        'kode_partner' => $itemRequest->kode_partner,
        'npwp' => $itemRequest->npwp,
        'has_partner' => $itemRequest->partner ? 'yes' : 'no',
        'partner_data' => $itemRequest->partner ? [
            'id' => $itemRequest->partner->id,
            'kode_partner' => $itemRequest->partner->kode_partner,
            'nama_perusahaan' => $itemRequest->partner->nama_perusahaan,
            'no_npwp' => $itemRequest->partner->no_npwp,
        ] : null
    ]);
        
    if (!Gate::allows('view', $itemRequest)) {
        abort(403, 'Unauthorized access.');
    }
    
    // Cek akses
    if ($user->isPartner() && $itemRequest->user_create != $user->id) {
        abort(403, 'Unauthorized access.');
    }

    if ($user->isSbu() && $itemRequest->sbu_koordinator_id != $user->sbu_id) {
        abort(403, 'Unauthorized access.');
    }

    $statusList = ItemRequest::getStatusList();
    $userRole = $user->role;

    return view('item-requests.show', compact('itemRequest', 'statusList', 'userRole'));
}

    /**
     * Show the form for editing the specified item request.
     */
    public function edit($slug)
    {
        $user = Auth::user();

        // Cek akses: hanya admin dan partner
        if (!$user->isAdmin() && !$user->isPartner()) {
            abort(403, 'Unauthorized action.');
        }

        $itemRequest = ItemRequest::with(['items', 'salesOrder'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Cek kepemilikan untuk partner
        if ($user->isPartner() && $itemRequest->user_create != $user->id) {
            abort(403, 'Unauthorized access.');
        }

        // Cek status
        if ($itemRequest->status === ItemRequest::STATUS_TERKIRIM) {
            return redirect()->route($this->getRoutePrefix() . '.item-requests.show', $itemRequest->slug)
                ->with('error', 'Item Request sudah terkirim dan tidak dapat diedit.');
        }

        $statusList = ItemRequest::getStatusList();
        $products = \App\Models\Product::with('category')->orderBy('nama_produk')->get();

        return view('item-requests.edit', compact('itemRequest', 'statusList', 'products'));
    }

    /**
     * Update the specified item request.
     */
    public function update(Request $request, $slug)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isPartner()) {
            abort(403, 'Unauthorized action.');
        }

        $itemRequest = ItemRequest::where('slug', $slug)->firstOrFail();

        if ($user->isPartner() && $itemRequest->user_create != $user->id) {
            abort(403, 'Unauthorized access.');
        }

        if ($itemRequest->status === ItemRequest::STATUS_TERKIRIM) {
            return redirect()->route($this->getRoutePrefix() . '.item-requests.show', $itemRequest->slug)
                ->with('error', 'Item Request sudah terkirim dan tidak dapat diupdate.');
        }

        $validator = Validator::make($request->all(), [
            'tanggal_kirim' => 'required|date',
            'memo' => 'nullable|string|max:500',
            'nomor_kwitansi' => 'nullable|string|max:100',
            'status' => 'nullable|in:' . implode(',', array_keys(ItemRequest::getStatusList())),
            'items' => 'required|array|min:1',
            'items.*.qty' => 'required|numeric|min:0.01',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Update header
            $itemRequest->tanggal_kirim = $request->tanggal_kirim;
            $itemRequest->memo = $request->memo;
            $itemRequest->nomor_kwitansi = $request->nomor_kwitansi;
            $itemRequest->status = $request->status ?? $itemRequest->status;
            $itemRequest->user_update = $user->id;
            $itemRequest->save();

            // Hapus items lama
            $itemRequest->items()->delete();

            // Buat items baru
            foreach ($request->items as $itemData) {
                $product = \App\Models\Product::find($itemData['product_id']);
                $qty = $itemData['qty'];
                $harga = $itemData['harga'] ?? 0;
                $diskonPersen = $itemData['diskon_persen'] ?? 0;

                $subtotal = $harga * $qty;
                $diskonNominal = $subtotal * ($diskonPersen / 100);
                $hargaSetelahDiskon = $harga - ($diskonNominal / $qty);
                $jumlah = $subtotal - $diskonNominal;

                ItemRequestItem::create([
                    'item_request_id' => $itemRequest->id,
                    'product_id' => $itemData['product_id'],
                    'kode_produk' => $product->kode_produk,
                    'nama_produk' => $product->nama_produk,
                    'kategori' => $itemData['kategori'] ?? $product->category->name ?? 'Umum',
                    'unit' => $itemData['unit'] ?? $product->unit ?? 'PCS',
                    'qty' => $qty,
                    'harga' => $harga,
                    'diskon_persen' => $diskonPersen,
                    'diskon_nominal' => $diskonNominal,
                    'harga_setelah_diskon' => $hargaSetelahDiskon,
                    'jumlah' => $jumlah,
                ]);
            }

            DB::commit();

            return redirect()->route($this->getRoutePrefix() . '.item-requests.show', $itemRequest->slug)
                ->with('success', 'Item Request berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update Item Request', ['error' => $e->getMessage()]);

            return redirect()->back()
                ->with('error', 'Gagal mengupdate Item Request: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified item request.
     */
    public function destroy($slug)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isPartner()) {
            abort(403, 'Unauthorized action.');
        }

        $itemRequest = ItemRequest::where('slug', $slug)->firstOrFail();
        if (!Gate::allows('delete', $itemRequest)) {
            abort(403, 'Unauthorized action.');
        }

        if ($user->isPartner() && $itemRequest->user_create != $user->id) {
            abort(403, 'Unauthorized access.');
        }

        if ($itemRequest->status === ItemRequest::STATUS_TERKIRIM) {
            return redirect()->route($this->getRoutePrefix() . '.item-requests.index')
                ->with('error', 'Item Request sudah terkirim dan tidak dapat dihapus.');
        }

        DB::beginTransaction();

        try {
            // ✅ PERBAIKAN: Hapus bagian update sales order karena kolom tidak ada
            // $salesOrder = SalesOrder::where('nomor_so', $itemRequest->nomor_ref_so)->first();
            // if ($salesOrder && $salesOrder->last_item_request_id == $itemRequest->id) {
            //     $salesOrder->last_item_request_id = null;
            //     $salesOrder->has_item_request = $salesOrder->itemRequests()->count() > 1;
            //     $salesOrder->save();
            // }

            // Hapus items
            $itemRequest->items()->delete();

            // Hapus header
            $itemRequest->delete();

            DB::commit();

            return redirect()->route($this->getRoutePrefix() . '.item-requests.index')
                ->with('success', 'Item Request berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete Item Request', ['error' => $e->getMessage()]);

            return redirect()->back()
                ->with('error', 'Gagal menghapus Item Request: ' . $e->getMessage());
        }
    }

    /**
     * Print the specified item request.
     */
    public function print($slug)
    {
        $user = Auth::user();

        $itemRequest = ItemRequest::with(['items.product', 'creator', 'partner', 'salesOrder'])
            ->where('slug', $slug)
            ->firstOrFail();
        if (!Gate::allows('print', $itemRequest)) {
            abort(403, 'Unauthorized access.');
        }
        // Cek akses
        if ($user->isPartner() && $itemRequest->user_create != $user->id) {
            abort(403, 'Unauthorized access.');
        }

        if ($user->isSbu() && $itemRequest->sbu_koordinator_id != $user->sbu_id) {
            abort(403, 'Unauthorized access.');
        }

        return view('item-requests.print', compact('itemRequest'));
    }

    /**
     * Update status item request.
     */
    public function updateStatus(Request $request, $slug)
    {
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isPartner()  && !$user->isSbu()) {
            abort(403, 'Unauthorized action.');
        }

        $itemRequest = ItemRequest::where('slug', $slug)->firstOrFail();
        if (!Gate::allows('updateStatus', $itemRequest)) {
            abort(403, 'Unauthorized action.');
        }

        if ($user->isPartner() && $itemRequest->user_create != $user->id) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(ItemRequest::getStatusList())),
        ]);

        $oldStatus = $itemRequest->status;
        $itemRequest->status = $request->status;
        $itemRequest->user_update = $user->id;
        $itemRequest->save();

        Log::info('Item Request status updated', [
            'user_id' => $user->id,
            'item_request_id' => $itemRequest->id,
            'old_status' => $oldStatus,
            'new_status' => $request->status
        ]);

        return redirect()->route($this->getRoutePrefix() . '.item-requests.show', $itemRequest->slug)
            ->with('success', 'Status Item Request berhasil diupdate.');
    }

    /**
     * Get route prefix based on user role.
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

    public function __construct()
    {
        // Middleware untuk akses
        $this->middleware('auth');
    }
}
