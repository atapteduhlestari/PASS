<?php

namespace App\Http\Controllers;

use App\Models\DetailPenawaran; 
use App\Models\MstPipeline;
use App\Models\MstPipelineItems;
use App\Models\Penawaran;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SalesOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PenawaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $user = auth()->user();
    $query = Penawaran::with('customer');
    
    // Filter berdasarkan role
    if ($user->role === 'admin_pusat') {
        // Admin Pusat: bisa filter berdasarkan partner
        if ($request->filled('partner_id')) {
            $query->where('partner_id', $request->partner_id);
        }
    } elseif ($user->role === 'sbu_koordinator') {
        // SBU: lihat penawaran dari partner yang berada di bawah naungan SBU ini
        $sbuId = $user->sbu_id ?? $user->id;
        
        // Ambil semua partner yang berada di bawah SBU ini
        $partnerIds = \App\Models\Partner::where('sbu_koordinator_id', $sbuId)
            ->pluck('id')
            ->toArray();
        
        if (!empty($partnerIds)) {
            $query->whereIn('partner_id', $partnerIds);
        } else {
            // Jika tidak ada partner, tampilkan data kosong
            $query->whereRaw('1 = 0');
        }
        
        // Filter tambahan untuk SBU (bisa filter partner tertentu)
        if ($request->filled('partner_id')) {
            $query->where('partner_id', $request->partner_id);
        }
    } else {
        // Partner: lihat penawaran milik sendiri
        $query->where('partner_id', $user->partner_id);
    }
    
    // Filter berdasarkan search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('no_penawaran', 'LIKE', "%{$search}%")
              ->orWhere('perihal_penawaran', 'LIKE', "%{$search}%")
              ->orWhereHas('customer', function($q) use ($search) {
                  $q->where('company_name', 'LIKE', "%{$search}%")
                    ->orWhere('customer_name', 'LIKE', "%{$search}%");
              })
              ->orWhere('nama_proyek', 'LIKE', "%{$search}%")
              ->orWhere('no_proyek', 'LIKE', "%{$search}%");
        });
    }
    
    // Filter tipe penawaran
    if ($request->filled('tipe_penawaran')) {
        $query->where('tipe_penawaran', $request->tipe_penawaran);
    }
    
    // Filter wilayah
    if ($request->filled('kode_wilayah_id')) {
        $query->where('kode_wilayah_id', $request->kode_wilayah_id);
    }
    
    // Filter tanggal update
    if ($request->filled('tanggal_update')) {
        $query->whereDate('tgl_update', $request->tanggal_update);
    }
    
    // Ambil data untuk dropdown filter
    $partners = [];
    $wilayah = [];
    
    if ($user->role === 'admin_pusat') {
        // Admin Pusat: semua partner
        $partners = DB::table('partners')->orderBy('nama_perusahaan')->get();
    } elseif ($user->role === 'sbu_koordinator') {
        // SBU: hanya partner di bawah naungannya
        $sbuId = $user->sbu_id ?? $user->id;
        $partners = DB::table('partners')
            ->where('sbu_koordinator_id', $sbuId)
            ->orderBy('nama_perusahaan')
            ->get();
    }
    
    // Ambil wilayah Kabupaten/Kota (ID 5 karakter)
    $wilayah = DB::table('wilayah_indo')
        ->whereRaw('LENGTH(id) = 5')
        ->orderBy('nama')
        ->get(['id', 'nama', 'tipe']);
    
    // Ambil data dengan pagination
    $penawarans = $query->latest()->paginate(10);
    $penawarans->appends($request->all());
    
    // Data untuk display filter aktif
    $selectedPartner = null;
    $selectedWilayah = null;
    
    if ($request->filled('partner_id')) {
        $selectedPartner = DB::table('partners')->where('id', $request->partner_id)->first();
    }
    
    if ($request->filled('kode_wilayah_id')) {
        $selectedWilayah = DB::table('wilayah_indo')->where('id', $request->kode_wilayah_id)->first();
    }
    
    // Hitung revisi terakhir
    $revisiTerakhir = [];
    foreach ($penawarans as $p) {
        $noPenawaran = $p->no_penawaran;
        $currentRevisi = $p->revisi_penawaran;
        $currentNumber = ($currentRevisi == '-') ? 0 : (int)$currentRevisi;
        
        if (!isset($revisiTerakhir[$noPenawaran]) || $currentNumber > $revisiTerakhir[$noPenawaran]['number']) {
            $revisiTerakhir[$noPenawaran] = [
                'revisi' => $currentRevisi,
                'number' => $currentNumber,
                'id' => $p->id
            ];
        }
    }
    
    return view('penawaran.index', compact(
        'penawarans', 
        'revisiTerakhir',
        'partners',
        'wilayah',
        'selectedPartner',
        'selectedWilayah'
    ));
}
    /**
     * Show the form for creating a new resource.
     */
 public function create(Request $request)
{
    $user = auth()->user();
     $pipelines = collect();
    
    // ===== UNTUK ADMIN PUSAT =====
    if ($user->role === 'admin_pusat') {
        // Admin Pusat: Tidak perlu partnerRelasi dari user
        // Tapi kita tetap butuh data untuk ditampilkan
        
        // Ambil data pipelines
        $pipelines = MstPipeline::all();
        
        // Ambil data products
        $products = Product::with('category','unitData')
                      ->orderBy('nama_produk')
                      ->get([
                          'id', 
                          'kode_produk', 
                          'nama_produk', 
                          'harga_price_list',
                             'harga_pokok_pembelian', // TAMBAHKAN INI
                          'kategori_id',
                          'tipe_produk',
                          'unit_id'
                      ]);
        
        // ===== DATA UNTUK ADMIN =====
        // Ambil semua SBU Koordinator
        $sbuKoordinator = DB::table('sbu_koordinators')
                           ->orderBy('nama_sbu')
                           ->get();
        
        // Ambil semua Partner (termasuk data sbu_koordinator_id)
        $partners = DB::table('partners')
                     ->select('id', 'nama_perusahaan', 'sbu_koordinator_id')
                     ->orderBy('nama_perusahaan')
                     ->get();
        
        // Data customers kosong dulu (akan diisi via AJAX setelah pilih partner)
        $customers = collect();
        $customerList = collect();
        
        // Data dummy untuk preview
        $noPenawaran = '-';
        $kodePartner = '-';
        $namaWilayah = '-';
        $noUrut = '0001';
        $bulanRomawi = $this->getBulanRomawi(date('n'));
        $tahun = date('Y');
        
        Log::info('Admin Pusat accessing create form', [
            'sbu_count' => count($sbuKoordinator),
            'partner_count' => count($partners)
        ]);
        
        return view('penawaran.create', compact(
            'products', 
            'pipelines', 
            'user', 
            'noPenawaran',
            'noUrut',
            'bulanRomawi',
            'tahun',
            'kodePartner',
            'customers',
            'customerList',
            'namaWilayah',
            'sbuKoordinator',
            'partners'
        ));
    }
    
    // ===== UNTUK USER BIASA (PARTNER) =====
    $partnerRelasi = $user->partner_id;
    
    // CEK APAKAH USER PUNYA PARTNER
    if (!$partnerRelasi) {
        return redirect()
            ->route('penawaran.index')
            ->with('error', 'Anda tidak memiliki akses partner. Hubungi administrator.');
    }
    // Ambil nomor urut terakhir dari database
    $last = DB::table('penawaran')
              ->where('partner_id', $partnerRelasi)
              ->orderBy('no_urut_partner', 'desc')
              ->first();
    
    $nextNoUrut = $last ? $last->no_urut_partner + 1 : 1;
    $noUrut = str_pad($nextNoUrut, 4, '0', STR_PAD_LEFT);
    
    // Ambil kode partner dari tabel partners berdasarkan partner_id dari user
    $partner = DB::table('partners')
                ->where('id', $user->partner_id)
                ->first();
    
    // Ambil kode_partner
    $kodePartnerFull = $partner ? $partner->kode_partner : '00.00-000';
    $kodePartner = explode('-', $kodePartnerFull)[0];
    
    // Ambil nama wilayah
    $namaWilayah = '-';
    $wilayah = DB::table('wilayah_indo')
                ->where('id', $kodePartner)
                ->first();
    
    if ($wilayah) {
        $namaWilayah = $wilayah->nama;
    } else {
        $namaWilayah = 'Wilayah ' . $kodePartner;
    }
    
    // Bulan romawi
    $bulanRomawi = $this->getBulanRomawi(date('n'));
    $tahun = date('Y');
    
    // Default tipe (Q1)
    $defaultTipe = 'Q1';
    $noPenawaran = "{$noUrut}/SPH-{$defaultTipe}/{$kodePartner}/{$bulanRomawi}/{$tahun}";
    
    // Ambil data pipelines
      $pipelines = MstPipeline::whereNotNull('pipeline_code')
        ->where('partner_id', $user->partner_id)
        ->orderBy('pipeline_code', 'desc')
        ->get();
    
    // Ambil data products
    $products = Product::with('category','unitData')
                  ->orderBy('nama_produk')
                  ->get([
                      'id', 
                      'kode_produk', 
                      'nama_produk', 
                      'harga_price_list',
                         'harga_pokok_pembelian', // TAMBAHKAN INI JUGA
                      'kategori_id',
                      'tipe_produk',
                      'unit_id'
                  ]);
    
    // Ambil data customer berdasarkan partner_id yang login
    $customers = DB::table('customers')
                  ->where('partner_id', $partnerRelasi)
                  ->orderBy('customer_name')
                  ->get();
    
    $customerList = DB::table('customers')
                     ->where('partner_id', $partnerRelasi)
                     ->select('id', 'customer_name', 'address', 'phone', 'company_name')
                     ->orderBy('customer_name')
                     ->get();

    return view('penawaran.create', compact(
        'products', 
        'pipelines', 
        'user', 
        'noPenawaran',
        'noUrut',
        'bulanRomawi',
        'tahun',
        'kodePartner',
        'customers',
        'customerList',
        'namaWilayah',
        'partner'
    ));
}

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    // dd($request->all()); // Cara yang benar
    try {
        DB::beginTransaction();

        // Ambil data user yang login
        $user = auth()->user();
        
        // ===== PERBAIKAN UNTUK ADMIN =====
        // Cek apakah user adalah admin
        $isAdmin = $user->role === 'admin_pusat';
        
        // Jika admin, gunakan partner_id dari form (yang dipilih di dropdown)
        // Jika bukan admin, gunakan partner_id dari user
        $partnerRelasi = $isAdmin ? $request->partner_id : $user->partner_id;
        
        if (!$partnerRelasi) {
            throw new \Exception('Partner ID tidak ditemukan. Pastikan Anda memilih partner terlebih dahulu.');
        }
        
        // Ambil kode partner dari tabel partners berdasarkan partner_id yang digunakan
        $partner = DB::table('partners')
                    ->where('id', $partnerRelasi)
                    ->first();
        
        if (!$partner) {
            throw new \Exception('Data partner tidak ditemukan dengan ID: ' . $partnerRelasi);
        }
        
        // Ambil kode_partner, jika tidak ada berikan default '00.00'
        $kodePartnerFull = $partner->kode_partner ?? '00.00-000';
        
        // Ambil hanya bagian sebelum tanda "-" (36.72)
        $kodePartner = explode('-', $kodePartnerFull)[0];
        
        // Cek nomor urut terakhir untuk partner_relasi ini
        $lastPenawaran = Penawaran::where('partner_id', $partnerRelasi)
                                  ->orderBy('no_urut_partner', 'desc')
                                  ->first();
        
        // Hitung nomor urut berikutnya
        $nextNoUrut = $lastPenawaran ? $lastPenawaran->no_urut_partner + 1 : 1;
        
        // Format nomor urut dengan 4 digit (untuk no_penawaran)
        $noUrutFormatted = str_pad($nextNoUrut, 4, '0', STR_PAD_LEFT);
        
        // Ambil tipe dari form (Q1/Q2/Q3)
        $tipe = $request->tipe;
        
        // Bulan romawi
        $bulanRomawi = $this->getBulanRomawi(date('n'));
        $tahun = date('Y');
        
        // Generate no_penawaran lengkap DENGAN KODE PARTNER
        $noPenawaran = "{$noUrutFormatted}/SPH-{$tipe}/{$kodePartner}/{$bulanRomawi}/{$tahun}";

        // Simpan data penawaran
        $penawaran = new Penawaran();
        $penawaran->tanggal_penawaran = $request->tanggal_penawaran;
        $penawaran->tipe_penawaran = $tipe; // Q1/Q2/Q3
        $penawaran->revisi_penawaran = $request->revisi; // Disimpan di kolom sendiri
        $penawaran->no_penawaran = $noPenawaran; // 0059/SPH-Q1/36.72/I/2026
        $penawaran->no_urut_partner = $nextNoUrut; // 59 (integer, tanpa leading zero)
        $penawaran->partner_id = $partnerRelasi; // Partner yang dipilih (untuk admin) atau partner user
        $penawaran->no_proyek = $request->no_proyek;
        $penawaran->nama_proyek = $request->nama_proyek;
        $penawaran->info_proyek = $request->info_proyek;
        $penawaran->perihal_penawaran = $request->perihal;
        $penawaran->customer_id = $request->kepada;  
        $penawaran->sub_total = $request->sub_total;
        $penawaran->diskon_header = $request->diskon;
        $penawaran->harga_diskon = $request->harga_setelah_diskon;
        $penawaran->ppn = $request->ppn;
        $penawaran->total_harga = $request->total_harga;
        $penawaran->catatan = $request->catatan;
        $penawaran->kode_wilayah_id = $kodePartner;
        
        // Data user create
        $penawaran->user_create = Auth::user()->id ?? 'System';
        $penawaran->tgl_create = now()->format('Y-m-d');
        
        $penawaran->save();

        // Simpan detail produk (kode Anda yang sudah ada)
        if ($request->has('produk_id')) {
            foreach ($request->produk_id as $index => $produkId) {
                if (empty($produkId)) continue;
                
                $detail = new DetailPenawaran();
                $detail->penawaran_id = $penawaran->id;
                $detail->no_penawaran = $penawaran->no_penawaran;
                $detail->produk_id = $produkId;
                $detail->kode_produk = $request->kode_produk[$index] ?? '';
                $detail->nama_produk = $request->produk_nama[$index] ?? '';
                $detail->kategori = $request->kategori[$index] ?? '';
                $detail->tipe_produk = $request->tipe_produk[$index] ?? '';
                $detail->unit = $request->unit_produk[$index] ?? '-'; 
                $detail->harga = $request->harga_price_list[$index] ?? 0;
                // Simpan diskon persen dan rupiah per produk
                $detail->diskon_persen = $request->diskon_persen_produk[$index] ?? 0;
                $detail->diskon_nominal = $request->diskon_rupiah_produk[$index] ?? 0;
                $detail->qty = $request->qty[$index] ?? 1;
                $detail->jumlah = $request->total[$index] ?? 0;
                $detail->harga_setelah_diskon = $request->harga_setelah_diskon_per_unit[$index] ?? 0;
                $detail->hpp_produk = $request->harga_pokok_produk[$index] ?? 0;
                $detail->save();
            }
        }

        DB::commit();

       return redirect()->route('penawaran.show', $penawaran->slug)
                 ->with('success', 'Data berhasil disimpan');

    } catch (\Exception $e) {
        DB::rollBack();
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Error: ' . $e->getMessage());
    }
}
    /**
     * Display the specified resource.
     */
  // Di controller show penawaran
public function show($slug)
{
    $penawaran = Penawaran::where('slug', $slug)->firstOrFail();
    
    // Ambil revisi terakhir per no_penawaran
    $revisiTerakhir = Penawaran::select('id', 'no_penawaran', 'revisi_penawaran')
        ->whereIn('no_penawaran', function($query) {
            $query->select('no_penawaran')
                  ->from('penawaran')
                  ->groupBy('no_penawaran');
        })
        ->orderBy('revisi_penawaran', 'desc')
        ->get()
        ->keyBy('no_penawaran')
        ->toArray();
    
    return view('penawaran.show', compact('penawaran', 'revisiTerakhir'));
}

    /**
     * Show the form for editing the specified resource.
     */
public function edit(string $slug)
{
    $penawaran = Penawaran::with('details','customer','creator','updater','partner')
                  ->where('slug', $slug)
                  ->firstOrFail();
    
    $pipelines = MstPipeline::all();
    
    // PERBAIKAN: Ambil semua field produk termasuk harga_pokok_pembelian
    $products = Product::with('category','unitData')
                  ->orderBy('nama_produk')
                  ->get([
                      'id',
                      'kode_produk',
                      'nama_produk',
                      'harga_price_list',
                      'harga_pokok_pembelian', // TAMBAHKAN INI
                      'kategori_id',
                      'tipe_produk',
                      'unit_id'
                  ]);
    
    $user = auth()->user();
    
    // ===== CEK ROLE UNTUK CUSTOMER =====
    if ($user->role === 'admin_pusat') {
        // Admin bisa edit penawaran partner mana pun
        // Ambil semua customer berdasarkan partner_id dari penawaran ini
        $customers = DB::table('customers')
                      ->where('partner_id', $penawaran->partner_id)
                      ->orderBy('customer_name')
                      ->get(['id', 'customer_name', 'company_name', 'phone', 'address']);
    } else {
        // User biasa hanya bisa lihat customer dari partner mereka
        $customers = DB::table('customers')
                      ->where('partner_id', $user->partner_id)
                      ->orderBy('customer_name')
                      ->get(['id', 'customer_name', 'company_name', 'phone', 'address']);
    }
    
    // ===== AMBIL DATA SBU DAN PARTNER UNTUK ADMIN =====
    $sbuKoordinator = [];
    $partners = [];
    
    if ($user->role === 'admin_pusat') {
        // Ambil semua SBU Koordinator
        $sbuKoordinator = DB::table('sbu_koordinators')
                           ->orderBy('nama_sbu')
                           ->get();
        
        // Ambil semua Partner
        $partners = DB::table('partners')
                     ->select('id', 'nama_perusahaan', 'sbu_koordinator_id')
                     ->orderBy('nama_perusahaan')
                     ->get();
        
        // Log untuk debugging
        Log::info('Edit - Admin accessing', [
            'penawaran_id' => $penawaran->id,
            'partner_id' => $penawaran->partner_id,
            'sbu_id' => $penawaran->partner->sbu_koordinator_id ?? null
        ]);
    }
    
    return view('penawaran.edit', compact(
        'penawaran', 
        'products', 
        'pipelines',
        'customers',
        'user',
        'sbuKoordinator',
        'partners'
    ));
}
    /**
     * Update the specified resource in storage.
     */

public function update(Request $request, string $slug)
{
    try {
        DB::beginTransaction();

        $penawaran = Penawaran::where('slug', $slug)->firstOrFail();

        $cleanNumber = function($value) {
            if (empty($value)) return 0;
            return (float) str_replace(['Rp', '.', ' '], '', $value);
        };

        // Update header penawaran
        $penawaran->tanggal_penawaran = $request->tanggal_penawaran;
        $penawaran->tipe_penawaran = $request->tipe;
        $penawaran->revisi_penawaran = $request->revisi;
        $penawaran->no_penawaran = $request->no_penawaran;
        $penawaran->no_proyek = $request->no_proyek;
        $penawaran->nama_proyek = $request->nama_proyek;
        $penawaran->info_proyek = $request->info_proyek;
        $penawaran->perihal_penawaran = $request->perihal;
        $penawaran->customer_id = $request->customer_id;
        $penawaran->sub_total = $cleanNumber($request->sub_total_display ?? $request->sub_total);
        $penawaran->diskon_header = $cleanNumber($request->diskon_display ?? $request->diskon);
        $penawaran->harga_diskon = $cleanNumber($request->harga_setelah_diskon_display ?? $request->harga_setelah_diskon);
        $penawaran->ppn = $cleanNumber($request->ppn_display ?? $request->ppn);
        $penawaran->total_harga = $cleanNumber($request->total_harga_display ?? $request->total_harga);
        $penawaran->catatan = $request->catatan;
        $penawaran->kode_wilayah_id = $request->kode_wilayah_id; 
        $penawaran->user_update = auth()->user()->id ?? 'System';
        $penawaran->tgl_update = now()->format('Y-m-d');
        $penawaran->updated_at = now();
        

        $penawaran->save();

      // ========== UPDATE MST_PIPELINE ==========
// Cari pipeline berdasarkan no_proyek
$pipeline = MstPipeline::where('pipeline_code', $request->no_proyek)->first();
if ($pipeline) {
    // Hitung subtotal dari pipeline items
    $totalPipelineValue = MstPipelineItems::where('pipeline_id', $pipeline->pipeline_id)->sum('jumlah');
    
    // Ambil diskon dari request (diskon header)
    $diskonHeader = $cleanNumber($request->diskon_display ?? $request->diskon ?? 0);
    
    // Update pipeline
    $pipeline->update([
        'subtotal' => $totalPipelineValue,
        'diskon' => $diskonHeader,
        'total_setelah_diskon' => $totalPipelineValue - $diskonHeader,
        'update_at' => now(),
    ]);
}

        // --- PROSES DETAIL ---
        $produkIdsUpdate = $request->produk_id ?? [];

        // Hapus detail yang tidak ada di update
        DetailPenawaran::where('penawaran_id', $penawaran->id)
            ->whereNotIn('produk_id', $produkIdsUpdate)
            ->delete();

        // Hapus pipeline items yang tidak ada di update (jika pipeline ditemukan)
        if ($pipeline) {
            MstPipelineItems::where('pipeline_id', $pipeline->pipeline_id)
                ->whereNotIn('product_id', $produkIdsUpdate)
                ->delete();
        }

        // Update atau insert detail yang ada
        foreach ($produkIdsUpdate as $index => $produkId) {
            if (empty($produkId)) continue;

            $harga = $request->harga_price_list[$index] ?? 0;
            $total = $request->total[$index] ?? 0;

            if (is_string($harga) && strpos($harga, 'Rp') !== false) {
                $harga = $cleanNumber($harga);
            }
            if (is_string($total) && strpos($total, 'Rp') !== false) {
                $total = $cleanNumber($total);
            }

            $diskonRupiah = $request->diskon_rupiah_produk[$index] ?? 0;
            if (is_string($diskonRupiah) && strpos($diskonRupiah, 'Rp') !== false) {
                $diskonRupiah = $cleanNumber($diskonRupiah);
            }

            $hppProduk = $request->harga_pokok_produk[$index] ?? 0;
            if (is_string($hppProduk) && strpos($hppProduk, 'Rp') !== false) {
                $hppProduk = $cleanNumber($hppProduk);
            }

            // 1. Update ke DetailPenawaran
            DetailPenawaran::updateOrCreate(
                [
                    'penawaran_id' => $penawaran->id,
                    'produk_id' => $produkId,
                ],
                [
                    'no_penawaran' => $penawaran->no_penawaran,
                    'kode_produk' => $request->kode_produk[$index] ?? '',
                    'nama_produk' => $request->produk_nama[$index] ?? '',
                    'kategori' => $request->kategori[$index] ?? '',
                    'tipe_produk' => $request->tipe_produk[$index] ?? '',
                    'unit' => $request->unit_produk[$index] ?? '-',
                    'harga' => $harga,
                    'harga_setelah_diskon' => $request->harga_setelah_diskon_per_unit[$index] ?? 0,
                    'diskon_persen' => $request->diskon_persen_produk[$index] ?? 0,
                    'diskon_nominal' => $diskonRupiah,
                    'qty' => $request->qty[$index] ?? 1,
                    'jumlah' => $total,
                    'hpp_produk' => $hppProduk,
                ]
            );

            // 2. Update ke MstPipelineItems (jika pipeline ditemukan)
            if ($pipeline) {
                MstPipelineItems::updateOrCreate(
                    [
                        'pipeline_id' => $pipeline->pipeline_id,
                        'product_id' => $produkId,
                    ],
                    [
                        'kode_produk' => $request->kode_produk[$index] ?? '',
                        'nama_produk' => $request->produk_nama[$index] ?? '',
                        'kategori' => $request->kategori[$index] ?? '',
                        'tipe_produk' => $request->tipe_produk[$index] ?? '',
                        'unit' => $request->unit_produk[$index] ?? '-',
                        'harga' => $harga,
                        'qty' => $request->qty[$index] ?? 1,
                        'diskon_persen' => $request->diskon_persen_produk[$index] ?? 0,
                        'diskon_nominal' => $diskonRupiah,
                        'harga_setelah_diskon' => $request->harga_setelah_diskon_per_unit[$index] ?? 0,
                        'jumlah' => $total,
                        'hpp' => $hppProduk,
                        'update_at' => now(),
                    ]
                );
            }
        }

        // Update total nilai pipeline setelah update items
        if ($pipeline) {
            $totalPipelineValue = MstPipelineItems::where('pipeline_id', $pipeline->pipeline_id)->sum('jumlah');
            $pipeline->update([
                'subtotal' => $totalPipelineValue,
                'total_setelah_diskon' => $totalPipelineValue - ($pipeline->diskon ?? 0),
                'update_at' => now(),
            ]);
        }

        DB::commit();

      return redirect()
    ->route('penawaran.show', $penawaran->slug)
    ->with('success', 'Data penawaran berhasil diupdate');

    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $slug)
{
    try {
        DB::beginTransaction();
        
        $penawaran = Penawaran::where('slug', $slug)->firstOrFail();
        
        // PERBAIKAN: ganti $id dengan $penawaran->id
        DetailPenawaran::where('penawaran_id', $penawaran->id)->delete();
        $penawaran->delete();
        
        DB::commit();
        
        return redirect()
            ->route('penawaran.index')
            ->with('success', 'Data berhasil dihapus');
            
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Gagal menghapus data');
    }
}
  public function invoice($slug)
{
    // Load penawaran dengan relasi details dan partner
    $penawaran = Penawaran::with('details', 'customer', 'partner')->where('slug', $slug)->firstOrFail();
    
    $noPenawaran = $penawaran->no_penawaran;
    $parts = explode('/', $noPenawaran);
    $kodeWilayah = $parts[2] ?? null;
    
    // Ambil nama wilayah berdasarkan kode wilayah
    $wilayah = DB::table('wilayah_indo')->where('id', $kodeWilayah)->first();
    $namaWilayah = $wilayah ? $wilayah->nama : 'Simulasi';
    
    // ===== AMBIL DATA PARTNER DARI PENAWARAN =====
    $partner = $penawaran->partner;
    
    if ($partner) {
        $namaPerusahaan = $partner->nama_perusahaan ?? '';
        $noTeleponPartner = $partner->no_hp ?? '';
        $namaPICPartner = $partner->nama_pic ?? '';
    } else {
        // Fallback jika tidak ada partner
        $namaPerusahaan = 'PT. ATAP TEDUH LESTARI';
        $noTeleponPartner = '-';
        $namaPICPartner = auth()->user()->name ?? 'Administrator';
    }
    
    // ===== PERHITUNGAN =====
    $subtotal = (float) $penawaran->details->sum('jumlah');
    $diskon = (float) ($penawaran->diskon_header ?? $penawaran->diskon ?? 0);
    $ppn = (float) ($penawaran->ppn ?? 0);
    $totalSetelahDiskon = $subtotal - $diskon;
    $nilaiPPN = $ppn;
    $totalAkhir = $totalSetelahDiskon + $nilaiPPN;
    
    return view('penawaran.invoice', compact(
        'penawaran', 
        'subtotal', 
        'diskon', 
        'ppn', 
        'totalSetelahDiskon', 
        'nilaiPPN', 
        'totalAkhir',
        'namaWilayah',
        'kodeWilayah',
        'namaPerusahaan',
        'noTeleponPartner',
        'namaPICPartner'
    ));
}
private function generateNoPenawaran($partnerId, $kodeWilayah = null)
{
    $user = Auth::user();
    
    // Jika admin atau SBU, mereka bisa memilih partner
    if ($user->hasRole('admin_pusat') || $user->hasRole('sbu')) {
        // Jika partnerId tidak dikirim, coba ambil dari request atau pipeline
        if (!$partnerId) {
            // Untuk admin, no_urut berdasarkan kode_wilayah saja
            $last = DB::table('penawaran')
                ->where('kode_wilayah_id', $kodeWilayah)
                ->whereYear('created_at', date('Y'))
                ->orderBy('no_urut_partner', 'desc')
                ->first();
            
            $nextNoUrut = $last ? $last->no_urut_partner + 1 : 1;
        } else {
            // Jika memilih partner tertentu
            $last = DB::table('penawaran')
                ->where('partner_id', $partnerId)
                ->whereYear('created_at', date('Y'))
                ->orderBy('no_urut_partner', 'desc')
                ->first();
            
            $nextNoUrut = $last ? $last->no_urut_partner + 1 : 1;
        }
    } else {
        // Partner biasa
        $last = DB::table('penawaran')
            ->where('partner_id', $partnerId)
            ->whereYear('created_at', date('Y'))
            ->orderBy('no_urut_partner', 'desc')
            ->first();
        
        $nextNoUrut = $last ? $last->no_urut_partner + 1 : 1;
    }
    
    // Format nomor urut
    $noUrutFormatted = str_pad($nextNoUrut, 4, '0', STR_PAD_LEFT);
    
    // Bulan romawi
    $bulanRomawi = $this->getBulanRomawi(date('n'));
    
    // Format lengkap
    return "{$noUrutFormatted}/SPH-Q1/{$kodeWilayah}/{$bulanRomawi}/" . date('Y');
}
private function getBulanRomawi($bulan)
{
    $romawi = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
        9 => 'IX',
        10 => 'X',
        11 => 'XI',
        12 => 'XII'
    ];
    
    return $romawi[$bulan] ?? '';
}
// Di ProductController.php, tambahkan method ini:
public function getAccessories($id)
{
    try {
        $product = \App\Models\Product::with('accessories')->find($id);
        
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
        
        $accessories = $product->accessories()->with(['category', 'unitData'])->get();
        
        $formattedAccessories = $accessories->map(function($accessory) {
            return [
                'id' => $accessory->id,
                'kode_produk' => $accessory->kode_produk,
                'nama_produk' => $accessory->nama_produk,
                'harga_price_list' => $accessory->harga_price_list,
                  'harga_pokok_pembelian' => $accessory->harga_pokok_pembelian ?? 0,  // PASTIKAN INI ADA
                'category_name' => $accessory->category->category_name ?? '-',
                'unit_name' => $accessory->unitData->unit_name ?? '-'
            ];
        });
        
        return response()->json([
            'success' => true,
            'data' => $formattedAccessories
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data accessories'
        ], 500);
    }
}
public function getAksesories($id)
{
    $aksesories = DB::table('product_accessories as pa')
        ->join('products as p', 'p.id', '=', 'pa.accessory_id')
        ->leftJoin('categories as k', 'k.id', '=', 'p.kategori_id')
        ->leftJoin('mst_unit as u', 'u.unit_id', '=', 'p.unit_id')
        ->where('pa.product_id', $id)
        ->select(
            'p.id',
            'p.nama_produk',
            'p.harga_price_list',
            'p.harga_pokok_pembelian',
            'p.kode_produk',
            'k.category_name as kategori',
            'p.tipe_produk',
            'u.unit_name as unit'
        )
        ->get();

    return response()->json($aksesories);
}
public function createRevisi(Request $request, $slug)
{
    // Ambil data user yang login
    $user = auth()->user();
    
    // Ambil data penawaran lama berdasarkan slug
    $penawaran = Penawaran::with(['details', 'customer', 'creator', 'wilayah', 'partner'])
                          ->where('slug', $slug)
                          ->firstOrFail();
    
    // ===== CEK AKSES & TENTUKAN PARTNER ID =====
    $partnerId = null;
    $isPartnerTemporary = false;
    
    // Cek apakah partner dari penawaran adalah temporary
    if($penawaran->partner_id) {
        $partner = \App\Models\Partner::find($penawaran->partner_id);
        if($partner && $partner->partner_temporary == 'YES') {
            $isPartnerTemporary = true;
        }
    }
    
    if ($user->role === 'admin_pusat') {
        // ADMIN: bisa akses semua partner, gunakan partner_id dari penawaran
        $partnerId = $penawaran->partner_id;
        
        Log::info('Admin membuat revisi', [
            'user' => $user->name,
            'penawaran_id' => $penawaran->id,
            'partner_id' => $partnerId
        ]);
    } 
   elseif ($user->role === 'sbu_koordinator') {
    // SBU KOORDINATOR: Bisa revisi untuk SEMUA partner di bawah naungannya
    $partner = \App\Models\Partner::find($penawaran->partner_id);
    
    // Cek apakah partner ini di bawah naungan SBU yang login
    if (!$partner || $partner->sbu_koordinator_id != $user->sbu_id) {
        Log::warning('SBU Koordinator ditolak akses revisi (bukan partner di bawah naungan)', [
            'user' => $user->name,
            'user_id' => $user->id,
            'user_sbu_id' => $user->sbu_id,
            'penawaran_id' => $penawaran->id,
            'partner_id' => $penawaran->partner_id,
            'partner_sbu_id' => $partner->sbu_koordinator_id ?? null
        ]);
        
        return redirect()
            ->route('penawaran.index')
            ->with('error', 'Anda tidak memiliki akses untuk merevisi penawaran ini.');
    }
    
    // Gunakan partner_id dari penawaran
    $partnerId = $penawaran->partner_id;
    
    Log::info('SBU Koordinator membuat revisi', [
        'user' => $user->name,
        'penawaran_id' => $penawaran->id,
        'partner_id' => $partnerId,
        'partner_temporary' => $partner->partner_temporary ?? null
    ]);
}
    else {
        // USER BIASA (PARTNER/PARTNERSHIP): harus punya partner dan sesuai dengan penawaran
        $partnerId = $user->partner_id;
        
        if (!$partnerId) {
            return redirect()
                ->route('penawaran.index')
                ->with('error', 'Anda tidak memiliki akses partner. Hubungi administrator.');
        }
        
        // CEK APAKAH PENAWARAN MILIK PARTNER INI
        if ($penawaran->partner_id != $partnerId) {
            return redirect()
                ->route('penawaran.index')
                ->with('error', 'Anda tidak memiliki akses ke penawaran ini.');
        }
    }
    
    // Ambil data untuk dropdown
    $pipelines = MstPipeline::all();
    $products = Product::with('category', 'unitData')->orderBy('nama_produk')->get();
    
    // Ambil data customers berdasarkan PARTNER ID yang sudah ditentukan
    $customers = DB::table('customers')
                  ->where('partner_id', $partnerId)
                  ->orderBy('customer_name')
                  ->get(['id', 'customer_name', 'company_name', 'phone', 'address']);
    
    // ===== PARAMETER REVISI =====
    // Cari semua penawaran dengan NO PENAWARAN yang SAMA
    $semuaPenawaran = Penawaran::where('no_penawaran', $penawaran->no_penawaran)
                               ->where('partner_id', $partnerId)
                               ->orderBy('created_at', 'asc')
                               ->get();
    
    // Hitung revisi tertinggi yang sudah ada
    $maxRevisi = 0;
    foreach ($semuaPenawaran as $p) {
        if ($p->revisi_penawaran !== '-' && is_numeric($p->revisi_penawaran)) {
            $revisiAngka = (int)$p->revisi_penawaran;
            if ($revisiAngka > $maxRevisi) {
                $maxRevisi = $revisiAngka;
            }
        }
    }
    
    // Revisi berikutnya = maxRevisi + 1
    $nextRevisi = $maxRevisi + 1;
    
    Log::info('Parameter Revisi', [
        'user_role' => $user->role,
        'no_penawaran' => $penawaran->no_penawaran,
        'max_revisi_ada' => $maxRevisi,
        'next_revisi' => $nextRevisi,
        'partner_id' => $partnerId,
        'is_partner_temporary' => $isPartnerTemporary
    ]);
    
    // Nomor penawaran tetap sama untuk semua revisi
    $noPenawaranBaru = $penawaran->no_penawaran;
    
    // Ambil nama wilayah
    $namaWilayah = '-';
    if ($penawaran->wilayah) {
        $namaWilayah = $penawaran->wilayah->nama;
    } else {
        $wilayah = DB::table('wilayah_indo')
                    ->where('kode_wilayah', $penawaran->kode_wilayah_id)
                    ->first();
        $namaWilayah = $wilayah ? $wilayah->nama : 'Wilayah ' . $penawaran->kode_wilayah_id;
    }
    
    // ===== DATA UNTUK ADMIN & SBU =====
    $sbuKoordinator = [];
    $partners = [];
    
    if ($user->role === 'admin_pusat' || $user->role === 'sbu_koordinator') {
        $sbuKoordinator = DB::table('sbu_koordinators')->orderBy('nama_sbu')->get();
        $partners = DB::table('partners')
                     ->select('id', 'nama_perusahaan', 'sbu_koordinator_id', 'partner_temporary')
                     ->orderBy('nama_perusahaan')
                     ->get();
    }

    return view('penawaran.createRevisi', compact(
        'penawaran', 
        'pipelines', 
        'products', 
        'nextRevisi', 
        'noPenawaranBaru',
        'customers',
        'namaWilayah',
        'sbuKoordinator',
        'partners',
        'user',
        'isPartnerTemporary' // Kirim ke view untuk indikasi
    ));
}
public function storeRevisi(Request $request)
{
    Log::info('=== STORE REVISI START ===');
    Log::info('Request data:', $request->all());
    Log::info('User role: ' . auth()->user()->role);
    Log::info('User partner_id: ' . auth()->user()->partner_id);
    
    try {
        DB::beginTransaction();

        $user = auth()->user();
        
        // ===== TENTUKAN PARTNER ID =====
        $partnerId = null;
        
        // Ambil penawaran asli (revisi ke-0 atau '-')
        $penawaranAsli = Penawaran::where('no_penawaran', $request->no_penawaran)
                                  ->where('revisi_penawaran', '-')
                                  ->first();
        
        if (!$penawaranAsli) {
            Log::error('Penawaran asli tidak ditemukan', ['no_penawaran' => $request->no_penawaran]);
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Tidak ditemukan penawaran asli dengan nomor ' . $request->no_penawaran);
        }
        
        // CEK APAKAH PARTNER_TEMPORARY == YES
        $isPartnerTemporary = false;
        if($penawaranAsli->partner_id) {
            $partner = \App\Models\Partner::find($penawaranAsli->partner_id);
            if($partner && $partner->partner_temporary == 'YES') {
                $isPartnerTemporary = true;
            }
        }
        
        Log::info('Partner temporary check', [
            'penawaran_asli_partner_id' => $penawaranAsli->partner_id,
            'is_partner_temporary' => $isPartnerTemporary
        ]);
        
        // ===== LOGIKA PENENTUAN PARTNER ID =====
        if ($user->role === 'admin_pusat') {
            // Admin Pusat: gunakan partner_id dari penawaran asli
            $partnerId = $penawaranAsli->partner_id;
            Log::info('Admin store revisi', ['partner_id' => $partnerId, 'revisi' => $request->revisi]);
        } 
       elseif ($user->role === 'sbu_koordinator') {
    // SBU Koordinator: Bisa revisi untuk SEMUA partner di bawah naungannya
    $partner = \App\Models\Partner::find($penawaranAsli->partner_id);
    
    // Cek apakah partner ini di bawah naungan SBU yang login
    if (!$partner || $partner->sbu_koordinator_id != $user->sbu_id) {
        Log::warning('SBU Koordinator mencoba revisi partner yang bukan di bawah naungannya', [
            'user_id' => $user->id,
            'user_sbu_id' => $user->sbu_id,
            'penawaran_id' => $penawaranAsli->id,
            'partner_id' => $penawaranAsli->partner_id,
            'partner_sbu_id' => $partner->sbu_koordinator_id ?? null
        ]);
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Anda tidak memiliki akses untuk merevisi penawaran ini');
    }
    
    // Gunakan partner_id dari penawaran asli
    $partnerId = $penawaranAsli->partner_id;
    
    Log::info('SBU Koordinator store revisi', [
        'partner_id' => $partnerId,
        'partner_temporary' => $partner->partner_temporary,
        'revisi' => $request->revisi
    ]);
}
        else {
            // Partner/Partnership biasa: gunakan partner_id dari user yang login
            $partnerId = $user->partner_id;
            
            if (!$partnerId) {
                Log::error('User tidak memiliki partner_id', ['user_id' => $user->id]);
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Anda tidak memiliki akses partner. Hubungi administrator.');
            }
            
            // Validasi apakah penawaran milik partner ini
            if ($penawaranAsli->partner_id != $partnerId) {
                Log::warning('User mencoba revisi penawaran milik partner lain', [
                    'user_partner_id' => $partnerId,
                    'penawaran_partner_id' => $penawaranAsli->partner_id
                ]);
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Anda tidak memiliki akses ke penawaran ini.');
            }
        }
        
        // Validasi final: pastikan partnerId tidak null
        if (!$partnerId) {
            Log::error('Partner ID masih null setelah validasi', [
                'user_role' => $user->role,
                'penawaran_asli_partner_id' => $penawaranAsli->partner_id
            ]);
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: Partner ID tidak ditemukan.');
        }
        
        // ========== AMBIL PROJECTREG_ID DARI PENAWARAN ASLI ==========
        $projectregId = $penawaranAsli->projectreg_id;
        Log::info('Projectreg ID dari penawaran asli', ['projectreg_id' => $projectregId]);
        
        // CEK VALIDASI - apakah revisi ini sudah ada?
        $existing = Penawaran::where('no_penawaran', $request->no_penawaran)
                             ->where('revisi_penawaran', $request->revisi)
                             ->where('partner_id', $partnerId)
                             ->first();
        
        if ($existing) {
            Log::warning('Revisi sudah ada', ['no_penawaran' => $request->no_penawaran, 'revisi' => $request->revisi]);
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Penawaran dengan nomor ' . $request->no_penawaran . ' dan revisi ke-' . $request->revisi . ' sudah ada!');
        }
        
        // CEK VALIDASI REVISI BERTANTAI
        if ($request->revisi > 1) {
            $revisiSebelumnya = $request->revisi - 1;
            
            $revisiSebelumnyaExists = Penawaran::where('no_penawaran', $request->no_penawaran)
                                              ->where('revisi_penawaran', $revisiSebelumnya)
                                              ->where('partner_id', $partnerId)
                                              ->exists();
            
            if (!$revisiSebelumnyaExists) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Tidak ditemukan revisi ke-' . $revisiSebelumnya . ' untuk nomor ' . $request->no_penawaran);
            }
        }

        // Helper function untuk membersihkan format rupiah
        $cleanNumber = function($value) {
            if (empty($value)) return 0;
            if (is_numeric($value)) return (float) $value;
            return (float) str_replace(['Rp', '.', ' '], '', $value);
        };

        // Simpan data penawaran revisi
        $penawaran = new Penawaran();
        $penawaran->tanggal_penawaran = $request->tanggal_penawaran;
        $penawaran->tipe_penawaran = $request->tipe;
        $penawaran->revisi_penawaran = $request->revisi;
        $penawaran->no_penawaran = $request->no_penawaran;
        $penawaran->no_urut_partner = $penawaranAsli->no_urut_partner;
        $penawaran->partner_id = $partnerId; // ← SEKARANG PASTI TERISI
        $penawaran->no_proyek = $request->no_proyek;
        $penawaran->nama_proyek = $request->nama_proyek;
        $penawaran->info_proyek = $request->info_proyek;
        $penawaran->perihal_penawaran = $request->perihal;
        $penawaran->customer_id = $request->customer_id;
        $penawaran->sub_total = $cleanNumber($request->sub_total ?? 0);
        $penawaran->diskon_header = $cleanNumber($request->diskon ?? 0);
        $penawaran->harga_diskon = $cleanNumber($request->harga_setelah_diskon ?? 0);
        $penawaran->ppn = $cleanNumber($request->ppn ?? 0);
        $penawaran->total_harga = $cleanNumber($request->total_harga ?? 0);
        $penawaran->catatan = $request->catatan;
        $penawaran->kode_wilayah_id = $request->kode_wilayah_id;
        
        // ========== TAMBAHKAN PROJECTREG_ID ==========
        $penawaran->projectreg_id = $projectregId;
        
        // User create dan update
        $penawaran->user_create = auth()->id();
        $penawaran->tgl_create = $request->tanggal_create ?? now()->format('Y-m-d');
        $penawaran->user_update = auth()->id();
        $penawaran->tgl_update = now()->format('Y-m-d');
        $penawaran->created_at = now();
        
        Log::info('Data penawaran sebelum save:', [
            'no_penawaran' => $penawaran->no_penawaran,
            'revisi' => $penawaran->revisi_penawaran,
            'partner_id' => $penawaran->partner_id,
            'projectreg_id' => $penawaran->projectreg_id
        ]);
        
        $penawaran->save();
        Log::info('Penawaran saved with ID: ' . $penawaran->id);

        // Hapus detail lama jika ada
        DetailPenawaran::where('penawaran_id', $penawaran->id)->delete();

        // Simpan detail produk
        if ($request->has('produk_id') && is_array($request->produk_id)) {
            foreach ($request->produk_id as $index => $produkId) {
                if (empty($produkId)) continue;
                
                $hppProduk = $request->harga_pokok_produk[$index] ?? 0;
                
                if (is_string($hppProduk) && strpos($hppProduk, 'Rp') !== false) {
                    $hppProduk = $cleanNumber($hppProduk);
                }
                
                $detail = new DetailPenawaran();
                $detail->penawaran_id = $penawaran->id;
                $detail->no_penawaran = $penawaran->no_penawaran;
                $detail->produk_id = $produkId;
                $detail->kode_produk = $request->kode_produk[$index] ?? '';
                $detail->nama_produk = $request->produk_nama[$index] ?? '';
                $detail->kategori = $request->kategori[$index] ?? '';
                $detail->tipe_produk = $request->tipe_produk[$index] ?? '';
                $detail->unit = $request->unit_produk[$index] ?? '-'; 
                $detail->harga = $request->harga_price_list[$index] ?? 0;
                $detail->diskon_persen = $request->diskon_persen_produk[$index] ?? 0;
                $detail->diskon_nominal = $request->diskon_rupiah_produk[$index] ?? 0;
                $detail->qty = $request->qty[$index] ?? 1;
                $detail->jumlah = $request->total[$index] ?? 0;
                $detail->revisi_penawaran = $request->revisi;
                $detail->harga_setelah_diskon = $request->harga_setelah_diskon_per_unit[$index] ?? 0;
                $detail->hpp_produk = $hppProduk;
                
                $detail->save();
                
                Log::info('Detail saved for produk_id: ' . $produkId . ' dengan HPP: ' . $hppProduk);
            }
        }

        DB::commit();
        Log::info('Store revisi SUCCESS');

        return redirect()->route('penawaran.show', $penawaran->slug)
                 ->with('success', 'Revisi penawaran berhasil disimpan');

    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('=== STORE REVISI ERROR ===');
        Log::error('Message: ' . $e->getMessage());
        Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Error: ' . $e->getMessage());
    }
}
public function getPartnerData($partnerId)
{
    try {
        // Ambil data partner
        $partner = DB::table('partners')->where('id', $partnerId)->first();
        
        if (!$partner) {
            return response()->json(['error' => 'Partner tidak ditemukan'], 404);
        }
        
        // Ambil kode_partner
        $kodePartnerFull = $partner->kode_partner ?? '00.00-000';
        $kodePartner = explode('-', $kodePartnerFull)[0];
        
        // Ambil nama wilayah
        $namaWilayah = '-';
        $wilayah = DB::table('wilayah_indo')->where('id', $kodePartner)->first();
        $namaWilayah = $wilayah ? $wilayah->nama : 'Wilayah ' . $kodePartner;
        
        // Ambil nomor urut terakhir untuk partner ini
        $last = DB::table('penawaran')
                  ->where('partner_id', $partnerId)
                  ->orderBy('no_urut_partner', 'desc')
                  ->first();
        
        $nextNoUrut = $last ? $last->no_urut_partner + 1 : 1;
        $noUrut = str_pad($nextNoUrut, 4, '0', STR_PAD_LEFT);
        
        // Bulan romawi dan tahun
        $bulanRomawi = $this->getBulanRomawi(date('n'));
        $tahun = date('Y');
        
        // Ambil tipe dari request
        $tipe = request()->get('tipe', 'Q1');
        $noPenawaran = "{$noUrut}/SPH-{$tipe}/{$kodePartner}/{$bulanRomawi}/{$tahun}";
        
        return response()->json([
            'success' => true,
            'kode_partner' => $kodePartner,
            'nama_wilayah' => $namaWilayah,
            'no_penawaran' => $noPenawaran,
            'no_urut' => $nextNoUrut
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error getPartnerData: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

public function getCustomersByPartner($partnerId)
{
    try {
        $customers = DB::table('customers')
                      ->where('partner_id', $partnerId)
                      ->select('id', 'customer_name', 'address', 'phone', 'company_name')
                      ->orderBy('company_name')
                      ->get();
        
        return response()->json([
            'success' => true,
            'customers' => $customers
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error getCustomersByPartner: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
public function labaRugi(Penawaran $penawaran)
{
    $items = $penawaran->details;
    
    $labaRugiItems = [];
    $totalHargaJual = 0;
    $totalHpp = 0;
    $totalLabaRugi = 0;
    
    foreach ($items as $index => $item) {
        // Hitung harga setelah diskon per unit
        $hargaPerUnit = $item->harga; // harga awal per unit
        $diskonPersen = $item->diskon_persen ?? 0;
        $diskonNominal = $item->diskon_nominal ?? 0;
        
        // Hitung harga setelah diskon per unit
        if ($diskonPersen > 0) {
            $hargaSetelahDiskonPerUnit = $hargaPerUnit - ($hargaPerUnit * $diskonPersen / 100);
        } elseif ($diskonNominal > 0) {
            // Jika diskon nominal, bagi dengan qty untuk mendapatkan diskon per unit
            $diskonPerUnit = $diskonNominal / $item->qty;
            $hargaSetelahDiskonPerUnit = $hargaPerUnit - $diskonPerUnit;
        } else {
            $hargaSetelahDiskonPerUnit = $hargaPerUnit;
        }
        
        // Total harga jual = harga setelah diskon per unit * qty
        $hargaJualTotal = $hargaSetelahDiskonPerUnit * $item->qty;
        
        // AMBIL HPP DARI DETAIL PENAWARAN (BUKAN DARI PRODUCTS)
        $hppPerUnit = $item->hpp_produk ?? 0; // LANGSUNG DARI DETAIL
        $hppTotal = $hppPerUnit * $item->qty;
        
        // Laba/Rugi = Total Jual - Total HPP
        $labaRugi = $hargaJualTotal - $hppTotal;
        
        // Akumulasi total
        $totalHargaJual += $hargaJualTotal;
        $totalHpp += $hppTotal;
        $totalLabaRugi += $labaRugi;
        
        // Status HPP (berdasarkan data di detail)
        $hppStatus = $hppPerUnit > 0 ? 'available' : 'not_set';
        
        $labaRugiItems[] = [
            'no' => $index + 1,
            'kode_produk' => $item->kode_produk,
            'nama_produk' => $item->nama_produk,
            'qty' => $item->qty,
            'satuan' => $item->unit,
            'harga_awal_unit' => $hargaPerUnit,
            'diskon_persen' => $diskonPersen,
            'diskon_nominal' => $diskonNominal,
            'harga_jual_unit' => round($hargaSetelahDiskonPerUnit),
            'harga_jual_total' => round($hargaJualTotal),
            'hpp_unit' => $hppPerUnit,
            'hpp_total' => $hppTotal,
            'laba_rugi' => round($labaRugi),
            'hpp_status' => $hppStatus,
        ];
    }
    
    // Ambil data customer
    $customer = null;
    if ($penawaran->customer_id) {
        $customer = \App\Models\Customer::find($penawaran->customer_id);
    }
    
    // Hitung margin
    $marginPersen = $totalHargaJual > 0 ? round(($totalLabaRugi / $totalHargaJual) * 100, 2) : 0;
    
    // Cek apakah ada produk tanpa HPP
    $produkTanpaHpp = collect($labaRugiItems)->filter(function($item) {
        return $item['hpp_unit'] == 0;
    })->count();
    
    return view('penawaran.reporting', compact(
        'penawaran',
        'customer',
        'labaRugiItems',
        'totalHargaJual',
        'totalHpp',
        'totalLabaRugi',
        'marginPersen',
        'produkTanpaHpp'
    ));
}
public function labaRugiPrint(Penawaran $penawaran)
{
    // Reuse logic yang sama dari method labaRugi()
    $items = $penawaran->details;
    
    $labaRugiItems = [];
    $totalHargaJual = 0;
    $totalHpp = 0;
    $totalLabaRugi = 0;
    
    foreach ($items as $index => $item) {
        // Hitung harga setelah diskon per unit
        $hargaPerUnit = $item->harga; // harga awal per unit
        $diskonPersen = $item->diskon_persen ?? 0;
        $diskonNominal = $item->diskon_nominal ?? 0;
        
        // Hitung harga setelah diskon per unit
        if ($diskonPersen > 0) {
            $hargaSetelahDiskonPerUnit = $hargaPerUnit - ($hargaPerUnit * $diskonPersen / 100);
        } elseif ($diskonNominal > 0) {
            // Jika diskon nominal, bagi dengan qty untuk mendapatkan diskon per unit
            $diskonPerUnit = $diskonNominal / $item->qty;
            $hargaSetelahDiskonPerUnit = $hargaPerUnit - $diskonPerUnit;
        } else {
            $hargaSetelahDiskonPerUnit = $hargaPerUnit;
        }
        
        // Total harga jual = harga setelah diskon per unit * qty
        $hargaJualTotal = $hargaSetelahDiskonPerUnit * $item->qty;
        
        // AMBIL HPP DARI DETAIL PENAWARAN (BUKAN DARI PRODUCTS)
        $hppPerUnit = $item->hpp_produk ?? 0; // LANGSUNG DARI DETAIL
        $hppTotal = $hppPerUnit * $item->qty;
        
        // Laba/Rugi = Total Jual - Total HPP
        $labaRugi = $hargaJualTotal - $hppTotal;
        
        // Akumulasi total
        $totalHargaJual += $hargaJualTotal;
        $totalHpp += $hppTotal;
        $totalLabaRugi += $labaRugi;
        
        // Status HPP (berdasarkan data di detail)
        $hppStatus = $hppPerUnit > 0 ? 'available' : 'not_set';
        
        $labaRugiItems[] = [
            'no' => $index + 1,
            'kode_produk' => $item->kode_produk,
            'nama_produk' => $item->nama_produk,
            'qty' => $item->qty,
            'satuan' => $item->unit,
            'harga_awal_unit' => $hargaPerUnit,
            'diskon_persen' => $diskonPersen,
            'diskon_nominal' => $diskonNominal,
            'harga_jual_unit' => round($hargaSetelahDiskonPerUnit),
            'harga_jual_total' => round($hargaJualTotal),
            'hpp_unit' => $hppPerUnit,
            'hpp_total' => $hppTotal,
            'laba_rugi' => round($labaRugi),
            'hpp_status' => $hppStatus
        ];
    }
    
    // Ambil data customer
    $customer = null;
    if ($penawaran->customer_id) {
        $customer = \App\Models\Customer::find($penawaran->customer_id);
    }
    
    $marginPersen = $totalHargaJual > 0 ? round(($totalLabaRugi / $totalHargaJual) * 100, 2) : 0;
    $produkTanpaHpp = collect($labaRugiItems)->filter(function($item) {
        return $item['hpp_unit'] == 0;
    })->count();
    
    return view('penawaran.cetak_reporting', compact(
        'penawaran',
        'customer',
        'labaRugiItems',
        'totalHargaJual',
        'totalHpp',
        'totalLabaRugi',
        'marginPersen',
        'produkTanpaHpp'
    ));
}
// public function generateSO(Penawaran $penawaran)
// {
//     // Logika untuk generate Sales Order dari Penawaran
//     // Ini bisa berupa:
//     // 1. Membuat data SO baru berdasarkan data penawaran
//     // 2. Redirect ke halaman create SO dengan data terisi
//     // 3. Atau langsung membuat SO dan redirect ke halaman SO
    
//     // Contoh sederhana: redirect ke halaman create SO dengan parameter
//     return redirect()->route('sales-order.create', [
//         'penawaran_id' => $penawaran->id,
//         'no_penawaran' => $penawaran->no_penawaran
//     ])->with('success', 'Silakan lengkapi data Sales Order berdasarkan penawaran ini.');
// }

    /**
     * Generate Sales Order from Penawaran
     */
   public function generateSO($slug)
{
    // Ambil data penawaran
    $penawaran = Penawaran::with(['details', 'customer', 'creator', 'wilayah'])
        ->where('slug', $slug)
        ->firstOrFail();

    if (!$penawaran->customer) {
        return redirect()
            ->route('penawaran.show', $penawaran->slug)
            ->with('error', 'Penawaran tidak memiliki data customer.');
    }

    // Cek sudah ada SO atau belum
    $existingSO = SalesOrder::where('no_penawaran', $penawaran->no_penawaran)
        // ->where('status', '!=', SalesOrder::STATUS_CANCELED)
        ->first();

    if ($existingSO) {
        return redirect()
            ->route('penawaran.show', $penawaran->slug)
            ->with('error_generate', 'Sales Order sudah pernah dibuat dengan nomor SO: ' . $existingSO->nomor_so);
    }

    // ===== AMBIL DATA PIPELINE DARI DATABASE =====
    $pipeline = \App\Models\MstPipeline::where('pipeline_code', $penawaran->no_proyek)->first();

    $routePrefix = $this->getSalesOrderRoutePrefix();

    return redirect()
        ->route($routePrefix . '.sales-orders.create-from-penawaran', [
            'penawaranId' => $penawaran->id,
            'slug' => $penawaran->slug,
            'nomor_proyek' => $pipeline->pipeline_code ?? '',
            'nama_proyek' => $pipeline->pipeline_name ?? '',
            'alamat_proyek' => $pipeline->alamat_proyek ?? '',
        ]);
}


    /**
     * Get route prefix for sales order based on user role
     */
    private function getSalesOrderRoutePrefix()
    {
        $user = auth()->user();

        if ($user->role === 'admin_pusat') {
            return 'admin';
        } elseif ($user->role === 'sbu_koordinator') {
            return 'sbu';
        }
        elseif ($user->role === 'partner') {
            return 'partnership';
        }

        return 'admin'; // default
    }

    public function checkCanGenerateSO($slug)
    {
        $penawaran = Penawaran::where('slug', $slug)->firstOrFail();

        $existingSO = SalesOrder::where('no_penawaran', $penawaran->no_penawaran)
            // ->where('status', '!=', SalesOrder::STATUS_CANCELED)
            ->first();

        return response()->json([
            'can_generate' => !$existingSO,
            'message' => $existingSO ? 'Sales Order sudah ada dengan nomor: ' . $existingSO->nomor_so : 'Bisa generate',
            'existing_so' => $existingSO ? [
                'nomor_so' => $existingSO->nomor_so,
                'status' => $existingSO->status,
                'status_label' => SalesOrder::getStatusList()[$existingSO->status] ?? $existingSO->status,
                'tanggal_so' => $existingSO->tanggal_so ? \Carbon\Carbon::parse($existingSO->tanggal_so)->format('d/m/Y') : '-'  // TAMBAHKAN INI
            ] : null
        ]);
    }

public function createFromPipeline($customer_id, $pipeline_slug)
{
    $customer = Customer::findOrFail($customer_id);
    $pipeline = MstPipeline::where('slug', $pipeline_slug)->firstOrFail();
    
    // Ambil partner_id dari pipeline
    $partnerId = $pipeline->partner_id ?? null;
    $kodePartnerFull = $pipeline->partner->kode_partner ?? 'XXXXX';
    
    // Ambil 5 digit pertama untuk kode wilayah
    $kodeWilayah = substr($kodePartnerFull, 0, 5);
    
    // Ambil 2 digit untuk provinsi (misal: digit ke 3-4 atau 4-5, sesuaikan)
    $kodeProvinsi = substr($kodePartnerFull, 0, 2); // 2 digit pertama
    // atau
    // $kodeProvinsi = substr($kodePartnerFull, 2, 2); // digit ke 3-4
    // atau
    // $kodeProvinsi = substr($kodePartnerFull, 3, 2); // digit ke 4-5
    
    // Generate no penawaran berdasarkan partner_id
    $noPenawaran = $this->generateNoPenawaran($partnerId, $kodeWilayah);
    
    // Ambil nama wilayah dari kode wilayah (5 digit)
    $namaWilayah = '';
    $wilayah = \App\Models\WilayahIndo::find($kodeWilayah);
    if ($wilayah) $namaWilayah = $wilayah->nama;
    
    // Ambil nama provinsi dari kode provinsi (2 digit)
    $namaProvinsi = '';
    $provinsi = \App\Models\WilayahIndo::where('id', $kodeProvinsi)->first();
    if ($provinsi) $namaProvinsi = $provinsi->nama;
    
    // Ambil semua produk (main, aksesoris, dan jasa)
    $products = Product::with(['category', 'unitData'])->get();
    
    // Ambil hanya produk main untuk dipilih
    $mainProducts = Product::with(['category', 'unitData'])
        ->where(function($query) {
            $query->where('tipe_produk', 'main')
                  ->orWhereNull('tipe_produk');
        })
        ->get();

          $projectregId = $pipeline->projectreg_id; 
    
    return view('penawaran.createFromPipeline', compact(
        'customer', 
        'pipeline', 
        'products',
        'mainProducts',
        'noPenawaran', 
        'kodeWilayah',
        'kodeProvinsi',
        'namaWilayah',
        'namaProvinsi',
        'partnerId',
            'projectregId' // Kirim ke view
    ));
}

public function getAksesorisByProduct($productId)
{
    try {
        $product = Product::findOrFail($productId);
        
        // Ambil accessory_ids dari tabel product_accessories
        $accessoryIds = DB::table('product_accessories')
            ->where('product_id', $productId)
            ->pluck('accessory_id')
            ->toArray();
        
        // Jika tidak ada aksesoris
        if (empty($accessoryIds)) {
            return response()->json([
                'success' => true,
                'data' => [],
                'main_product' => $product,
                'message' => 'Tidak ada aksesoris untuk produk ini'
            ]);
        }
        
        // Ambil data aksesoris
        $aksesoris = DB::table('products')
            ->leftJoin('categories', 'products.kategori_id', '=', 'categories.id')
            ->leftJoin('mst_unit', 'products.unit_id', '=', 'mst_unit.unit_id')
            // ->where('products.tipe_produk', 'aksesoris')
            ->whereIn('products.id', $accessoryIds)
            ->select(
                'products.*',
                'categories.category_name',
                'mst_unit.unit_name'
            )
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $aksesoris,
            'main_product' => $product
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
   public function storeFromPipeline(Request $request)
{
    // Log awal request
    Log::info('START storeFromPipeline', [
        'user_id' => Auth::id(),
        'ip' => $request->ip(),
        'data' => $request->except(['_token'])
    ]);

    try {
        // Validasi request
        $validated = $request->validate([
            // ... validasi yang sudah ada ...
            'projectreg_id' => 'nullable|exists:mst_projectreg,id',
        ]);

        Log::info('Validasi berhasil', [
            'no_penawaran' => $request->no_penawaran,
            'total_harga' => $request->total_harga
        ]);

        DB::beginTransaction();
        Log::info('Memulai transaction database');

        $user = Auth::user();
        $partnerId = null;
        
       if ($user->hasRole('partner')) {
            // Partner: ambil dari user
            $partnerId = $user->partner_id;
            Log::info('Partner role: partner_id from user', ['partner_id' => $partnerId]);
            
        } elseif ($user->hasRole('admin_pusat')) {
            // Admin Pusat: coba dari berbagai sumber
            
            // 1. Dari request (jika ada)
            if ($request->filled('partner_id')) {
                $partnerId = $request->partner_id;
                Log::info('Admin: partner_id from request', ['partner_id' => $partnerId]);
            }
            
            // 2. Dari pipeline
            if (!$partnerId && $request->filled('pipeline_id')) {
                $pipeline = MstPipeline::find($request->pipeline_id);
                $partnerId = $pipeline->partner_id ?? null;
                Log::info('Admin: partner_id from pipeline', ['partner_id' => $partnerId]);
            }
            
            // 3. Dari customer
            if (!$partnerId && $request->filled('customer_id')) {
                $customer = Customer::find($request->customer_id);
                $partnerId = $customer->partner_id ?? null;
                Log::info('Admin: partner_id from customer', ['partner_id' => $partnerId]);
            }
            
            // 4. Dari no_proyek (pipeline_code)
            if (!$partnerId && $request->filled('no_proyek')) {
                $pipeline = MstPipeline::where('pipeline_code', $request->no_proyek)->first();
                $partnerId = $pipeline->partner_id ?? null;
                Log::info('Admin: partner_id from no_proyek', ['partner_id' => $partnerId]);
            }
            
            if (!$partnerId) {
                throw new \Exception('Tidak dapat menentukan partner. Silakan coba lagi.');
            }
            
        } elseif ($user->hasRole('sbu_koordinator')) {
            // SBU: ambil dari pipeline atau customer
            if ($request->filled('pipeline_id')) {
                $pipeline = MstPipeline::find($request->pipeline_id);
                $partnerId = $pipeline->partner_id ?? null;
            }
            
            if (!$partnerId && $request->filled('customer_id')) {
                $customer = Customer::find($request->customer_id);
                $partnerId = $customer->partner_id ?? null;
            }
            
            Log::info('SBU role: partner_id determined', ['partner_id' => $partnerId]);
        }
        
        // ========== HITUNG NO_URUT_PARTNER (SETELAH PARTNER_ID DAPAT) ==========
        $noUrutPartner = null;
        if ($partnerId) {
            $lastPenawaran = Penawaran::where('partner_id', $partnerId)
                ->whereYear('created_at', date('Y'))
                ->orderBy('no_urut_partner', 'desc')
                ->first();
            
            $noUrutPartner = $lastPenawaran ? $lastPenawaran->no_urut_partner + 1 : 1;
            
            Log::info('No urut partner generated', [
                'partner_id' => $partnerId,
                'no_urut_partner' => $noUrutPartner,
                'last_no_urut' => $lastPenawaran->no_urut_partner ?? null
            ]);
        } else {
            Log::warning('Partner ID is null, cannot generate no_urut_partner');
        }

        // 1. Simpan data penawaran
        $penawaran = Penawaran::create([
            'no_penawaran' => $request->no_penawaran,
            'tanggal_penawaran' => $request->tanggal_penawaran,
            'tipe_penawaran' => $request->tipe ?? 'Q1',
            'revisi_penawaran' => $request->revisi ?? '-',
            'kode_wilayah_id' => $request->kode_wilayah,
            'customer_id' => $request->customer_id,
            'no_proyek' => $request->no_proyek,
            'nama_proyek' => $request->nama_proyek,
            'info_proyek' => $request->info_proyek,
            'perihal_penawaran' => $request->perihal,
            'sub_total' => $request->sub_total,
            'partner_id' => $partnerId,
            'no_urut_partner' => $noUrutPartner,
            'diskon_header' => $request->diskon ?? 0,
            'harga_diskon' => $request->harga_setelah_diskon,
            'ppn' => $request->ppn,
            'total_harga' => $request->total_harga,
            'catatan' => $request->catatan,
            'projectreg_id' => $request->projectreg_id,
            'user_create' => Auth::user()->id ?? 'System',
            'tgl_create' => now()->format('Y-m-d'),
        ]);

        Log::info('Penawaran tersimpan', [
            'penawaran_id' => $penawaran->id,
            'no_penawaran' => $penawaran->no_penawaran
        ]);

       // 2. Simpan detail produk ke DetailPenawaran dan MstPipelineItems
$detailCount = 0;
$pipelineItemsCount = 0;

// Cari pipeline untuk referensi
$pipeline = MstPipeline::where('pipeline_code', $request->no_proyek)->first();
$pipelineId = $pipeline->pipeline_id ?? null;

// ============ HAPUS DATA LAMA DI MST_PIPELINE_ITEMS ============
if ($pipelineId) {
    // Hapus semua item lama untuk pipeline ini
    $deletedCount = MstPipelineItems::where('pipeline_id', $pipelineId)->delete();
    Log::info('Menghapus pipeline items lama', [
        'pipeline_id' => $pipelineId,
        'deleted_count' => $deletedCount
    ]);
}

foreach ($request->produk_id as $index => $produkId) {
    if (!empty($produkId)) {
        // 2a. Simpan ke DetailPenawaran (selalu tambah baru)
        DetailPenawaran::create([
            'penawaran_id' => $penawaran->id,
            'no_penawaran' => $request->no_penawaran,
            'produk_id' => $produkId,
            'kode_produk' => $request->kode_produk[$index] ?? null,
            'nama_produk' => $request->produk_nama[$index] ?? null,
            'kategori' => $request->kategori[$index] ?? null,
            'tipe_produk' => $request->tipe_produk_item[$index] ?? null,
            'unit' => $request->unit_produk[$index] ?? null,
            'harga' => $request->harga_price_list[$index] ?? 0,
            'hpp_produk' => $request->hpp[$index] ?? 0,
            'qty' => $request->qty[$index] ?? 1,
            'diskon_persen' => $request->diskon_persen_produk[$index] ?? 0,
            'diskon_nominal' => $request->diskon_rupiah_produk[$index] ?? 0,
            'harga_setelah_diskon' => $request->harga_setelah_diskon_per_unit[$index] ?? 0,
            'jumlah' => $request->total[$index] ?? 0,
        ]);
        $detailCount++;
        
        // 2b. Simpan ke MstPipelineItems (data BARU untuk pipeline ini)
        if ($pipelineId) {
            try {
                MstPipelineItems::create([
                    'pipeline_id' => $pipelineId,
                    'product_id' => $produkId,
                    'kode_produk' => $request->kode_produk[$index] ?? null,
                    'nama_produk' => $request->produk_nama[$index] ?? null,
                    'kategori' => $request->kategori[$index] ?? null,
                    'tipe_produk' => $request->tipe_produk_item[$index] ?? null,
                    'unit' => $request->unit_produk[$index] ?? null,
                    'harga' => $request->harga_price_list[$index] ?? 0,
                    'hpp' => $request->hpp[$index] ?? 0,
                    'qty' => $request->qty[$index] ?? 1,
                    'diskon_persen' => $request->diskon_persen_produk[$index] ?? 0,
                    'diskon_nominal' => $request->diskon_rupiah_produk[$index] ?? 0,
                    'harga_setelah_diskon' => $request->harga_setelah_diskon_per_unit[$index] ?? 0,
                    'jumlah' => $request->total[$index] ?? 0,
                    'create_at' => now(),
                    'update_at' => now(),
                ]);
                $pipelineItemsCount++;
                
                Log::info('Pipeline item tersimpan (baru)', [
                    'pipeline_id' => $pipelineId,
                    'produk_id' => $produkId,
                    'qty' => $request->qty[$index]
                ]);
            } catch (\Exception $e) {
                Log::warning('Gagal simpan ke pipeline items', [
                    'error' => $e->getMessage(),
                    'produk_id' => $produkId
                ]);
            }
        }
        
        Log::info('Detail produk tersimpan', [
            'produk_id' => $produkId,
            'qty' => $request->qty[$index],
            'total' => $request->total[$index]
        ]);
    }
}

Log::info('Total detail produk', [
    'detail_penawaran_count' => $detailCount,
    'pipeline_items_count' => $pipelineItemsCount,
    'old_items_deleted' => $deletedCount ?? 0
]);

        // ============ UPDATE PIPELINE STATUS (SEBELUM COMMIT) ============
       try {
    // Cari pipeline berdasarkan no_proyek (pipeline_code)
    $pipeline = MstPipeline::where('pipeline_code', $request->no_proyek)->first();
    
    if ($pipeline) {
        Log::info('Pipeline ditemukan, akan diupdate ke ON PROSES', [
            'pipeline_id' => $pipeline->pipeline_id,
            'status_sebelum' => $pipeline->pipeline_status,
            'partner_id' => $pipeline->partner_id
        ]);
        
        // Update total nilai pipeline berdasarkan items yang baru disimpan
        $totalPipelineValue = MstPipelineItems::where('pipeline_id', $pipeline->pipeline_id)->sum('jumlah');
        $diskonHeader = $request->diskon ?? 0;
        
        // HANYA UPDATE PIPELINE INI SAJA (milik partner yang bersangkutan)
        $pipeline->update([
            'pipeline_status' => 'on_proses',
            'subtotal' => $totalPipelineValue,
            'diskon' => $diskonHeader,
            'total_setelah_diskon' => $totalPipelineValue +  $diskonHeader,
            'cust_id' => $request->customer_id,
            'update_at' => now()
        ]);
        
        Log::info('Updated pipeline status to ON PROSES', [
            'pipeline_id' => $pipeline->pipeline_id,
            'pipeline_code' => $pipeline->pipeline_code,
            'partner_id' => $pipeline->partner_id,
            'total_value' => $totalPipelineValue
        ]);
        
        // TIDAK ADA UPDATE UNTUK PIPELINE LAINNYA
        
    } else {
        Log::warning('Pipeline tidak ditemukan untuk code: ' . $request->no_proyek);
    }
} catch (\Exception $e) {
    Log::error('Failed to update pipeline status: ' . $e->getMessage());
}
        DB::commit();
        Log::info('Transaction commit berhasil', [
            'penawaran_id' => $penawaran->id,
            'detail_count' => $detailCount,
            'pipeline_items_count' => $pipelineItemsCount
        ]);

        return redirect()
            ->route('penawaran.show', $penawaran->slug)
            ->with('success', 'Penawaran berhasil dibuat!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        Log::warning('Validasi gagal', [
            'errors' => $e->errors(),
            'request_data' => $request->except(['_token'])
        ]);
        
        return redirect()
            ->back()
            ->withInput()
            ->withErrors($e->errors())
            ->with('error', 'Data tidak lengkap atau tidak valid. Silakan periksa kembali.');

    } catch (\Illuminate\Database\QueryException $e) {
        DB::rollBack();
        Log::error('Database error', [
            'error_code' => $e->getCode(),
            'error_message' => $e->getMessage(),
            'sql' => $e->getSql() ?? null,
            'bindings' => $e->getBindings() ?? null,
            'trace' => $e->getTraceAsString()
        ]);
        
        $errorMessage = 'Terjadi kesalahan database. ';
        if (str_contains($e->getMessage(), 'unique')) {
            $errorMessage .= 'Nomor penawaran sudah digunakan.';
        } elseif (str_contains($e->getMessage(), 'foreign')) {
            $errorMessage .= 'Data referensi tidak ditemukan.';
        } else {
            $errorMessage .= 'Silakan coba lagi.';
        }
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', $errorMessage);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('General error storeFromPipeline', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
            'request_data' => $request->except(['_token'])
        ]);
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
// Di PenawaranController.php
public function cetakLabaRugi($slug)
{
    $penawaran = Penawaran::with(['details', 'customer'])->where('slug', $slug)->firstOrFail();
    
    // Ambil data customer
    $customer = $penawaran->customer;
    
    // Ambil data detail produk dengan HPP dari database
    $labaRugiItems = [];
    $totalHargaJual = 0;
    $totalHpp = 0;
    $produkTanpaHpp = 0;
    
    foreach ($penawaran->details as $index => $detail) {
        // Cari produk di database berdasarkan produk_id atau nama_produk
        $produk = \App\Models\Product::where('id', $detail->produk_id)
            ->orWhere('nama_produk', $detail->nama_produk)
            ->first();
        
        $hppPerUnit = $produk ? $produk->harga_pokok_pembelian : 0;
        if ($hppPerUnit == 0) $produkTanpaHpp++;
        
        $hppTotal = $hppPerUnit * $detail->qty;
        $hargaJualTotal = $detail->jumlah;
        $labaRugi = $hargaJualTotal - $hppTotal;
        
        $totalHargaJual += $hargaJualTotal;
        $totalHpp += $hppTotal;
        
        $labaRugiItems[] = [
            'no' => $index + 1,
            'kode_produk' => $detail->kode_produk,
            'nama_produk' => $detail->nama_produk,
            'qty' => $detail->qty,
            'satuan' => $detail->unit,
            'harga_jual_unit' => $detail->harga,
            'harga_jual_total' => $hargaJualTotal,
            'diskon_persen' => $detail->diskon_persen ?? 0,
            'diskon_nominal' => $detail->diskon_produk ?? 0,
            'hpp_unit' => $hppPerUnit,
            'hpp_total' => $hppTotal,
            'laba_rugi' => $labaRugi,
        ];
    }
    
    $totalLabaRugi = $totalHargaJual - $totalHpp;
    $marginPersen = $totalHargaJual > 0 ? round(($totalLabaRugi / $totalHargaJual) * 100, 2) : 0;
    
    // ========== TAMBAHKAN INI ==========
    // Ambil data dari penawaran untuk ringkasan keuangan
    $totalDiskon = $penawaran->diskon_header ?? 0;
    $ppn = $penawaran->ppn ?? 0;
    $totalAkhir = $penawaran->total_harga ?? 0;
    // ===================================
    
    // Data untuk signature
    $namaPICPartner = Auth::user()->name ?? 'Admin';
    $noTeleponPartner = Auth::user()->phone ?? '-';
    $namaPerusahaan = Auth::user()->company_name ?? 'PT. ATAP TEDUH LESTARI';
    
    return view('penawaran.cetak_laba_rugi', compact(
        'penawaran',
        'customer',
        'labaRugiItems',
        'totalHargaJual',
        'totalHpp',
        'totalLabaRugi',
        'marginPersen',
        'produkTanpaHpp',
        'namaPICPartner',
        'noTeleponPartner',
        'namaPerusahaan',
        'totalDiskon',   // ← tambahkan ini
        'ppn',           // ← tambahkan ini
        'totalAkhir'     // ← tambahkan ini
    ));
}


public function generateNewForm(Request $request,$slug)
{
  $penawaran = Penawaran::with('details','customer','creator','updater','partner')
                  ->where('slug', $slug)
                  ->firstOrFail();
    
    // 🔥 AMBIL TIPE DARI URL 🔥
    $tipeDariModal = $request->query('tipe_penawaran'); // Q1, Q2, atau Q3
    
    // 🔥 GENERATE NOMOR PENAWARAN BARU DENGAN TIPE BARU 🔥
    $noPenawaranBaru = $this->generateNewPenawaranNumber($penawaran->no_penawaran, $penawaran->partner_id, $tipeDariModal);
    
    $pipelines = MstPipeline::all();

    
    // PERBAIKAN: Ambil semua field produk termasuk harga_pokok_pembelian
    $products = Product::with('category','unitData')
                  ->orderBy('nama_produk')
                  ->get([
                      'id',
                      'kode_produk',
                      'nama_produk',
                      'harga_price_list',
                      'harga_pokok_pembelian',
                      'kategori_id',
                      'tipe_produk',
                      'unit_id'
                  ]);
    
    $user = auth()->user();
    
    // ===== CEK ROLE UNTUK CUSTOMER =====
    if ($user->role === 'admin_pusat') {
        $customers = DB::table('customers')
                      ->where('partner_id', $penawaran->partner_id)
                      ->orderBy('customer_name')
                      ->get(['id', 'customer_name', 'company_name', 'phone', 'address']);
    } 
    elseif ($user->role === 'sbu_koordinator') {
        $customers = DB::table('customers')
                      ->where('partner_id', $penawaran->partner_id)
                      ->orderBy('customer_name')
                      ->get(['id', 'customer_name', 'company_name', 'phone', 'address']);
    } else {
        $customers = DB::table('customers')
                      ->where('partner_id', $user->partner_id)
                      ->orderBy('customer_name')
                      ->get(['id', 'customer_name', 'company_name', 'phone', 'address']);
    }
    
    // ===== AMBIL DATA SBU DAN PARTNER UNTUK ADMIN =====
    $sbuKoordinator = [];
    $partners = [];
    
    if ($user->role === 'admin_pusat') {
        $sbuKoordinator = DB::table('sbu_koordinators')->orderBy('nama_sbu')->get();
        $partners = DB::table('partners')
                     ->select('id', 'nama_perusahaan', 'sbu_koordinator_id')
                     ->orderBy('nama_perusahaan')
                     ->get();
        
        Log::info('Edit - Admin accessing', [
            'penawaran_id' => $penawaran->id,
            'partner_id' => $penawaran->partner_id,
            'sbu_id' => $penawaran->partner->sbu_koordinator_id ?? null
        ]);
    }
    
    // 🔥 KIRIM NO PENAWARAN BARU KE VIEW 🔥
    return view('penawaran.generate-new', compact(
        'penawaran', 
        'products', 
        'pipelines',
        'customers',
        'user',
        'sbuKoordinator',
        'partners',
        'tipeDariModal',  // <-- KIRIM TIPE KE VIEW
        'noPenawaranBaru'  // <-- TAMBAHKAN INI
    ));
}

/**
 * Store penawaran hasil generate
 */
public function generateNewStore(Request $request, $slug)
{
    $penawaranAsli = Penawaran::where('slug', $slug)->firstOrFail();

    // 🔥 HITUNG NOMOR URUT PARTNER TERBARU 🔥
    $lastNomorUrut = Penawaran::where('partner_id', $penawaranAsli->partner_id)
        ->max('no_urut_partner');
    
    $newNomorUrut = ($lastNomorUrut ?? 0) + 1;
    
    // Validasi
    $validated = $request->validate([
        'no_penawaran' => 'required|string|unique:penawaran,no_penawaran',
        'tanggal_penawaran' => 'required|date',
        'tipe_penawaran' => 'required|in:Q1,Q2,Q3',
        'kepada' => 'required|string',
        'up' => 'required|string',
        'nomor_hp' => 'required|string',
        'alamat' => 'required|string',
        'no_proyek' => 'required|string',
        'perihal' => 'required|string',
        'produk_id' => 'required|array|min:1',
        'produk_id.*' => 'exists:products,id',
        'qty.*' => 'required|numeric|min:0.01',
        'harga_price_list.*' => 'required|numeric|min:0',
    ]);
    
    // Hitung total dan siapkan items
    $subTotal = 0;
    $items = [];
    
    foreach ($request->produk_id as $index => $productId) {
        if (empty($productId)) continue;
        
        $qty = $request->qty[$index];
        $harga = $request->harga_price_list[$index];
        $diskonPersen = $request->diskon_persen_produk[$index] ?? 0;
        $diskonRupiah = ($harga * $qty) * ($diskonPersen / 100);
        $total = ($harga * $qty) - $diskonRupiah;
        
        $subTotal += $total;
        
        $items[] = [
            'produk_id' => $productId,
            'kode_produk' => $request->kode_produk[$index],
            'nama_produk' => $request->produk_nama[$index],
            'kategori' => $request->kategori[$index],
            'tipe_produk' => $request->tipe_produk[$index],
            'unit' => $request->unit_produk[$index],
            'qty' => $qty,
            'harga' => $harga,
            'diskon_persen' => $diskonPersen,
            'diskon_nominal' => $diskonRupiah,
            'jumlah' => $total,
            'hpp_produk' => $request->harga_pokok_produk[$index] ?? 0,
        ];
    }
    
    // Diskon header
    $diskonHeader = str_replace(['Rp', '.', ' '], '', $request->diskon_display ?? '0');
    $diskonHeader = (int) $diskonHeader;
    $hargaSetelahDiskon = $subTotal - $diskonHeader;
    $ppn = $hargaSetelahDiskon * 0.11;
    $totalHarga = $hargaSetelahDiskon + $ppn;
    
    // 🔥 BUAT PENAWARAN BARU 🔥
    $penawaranBaru = Penawaran::create([
        'no_penawaran' => $request->no_penawaran,
        'no_urut_partner' => $newNomorUrut,
        'tanggal_penawaran' => $request->tanggal_penawaran,
        'tipe_penawaran' => $request->tipe_penawaran,
        'revisi_penawaran' => $request->revisi ?? '-',
        'penawaran_kepada' => $request->kepada,
        'up' => $request->up,
        'kode_wilayah_id' => $request->kode_wilayah_id,
        'alamat' => $request->alamat,
        'nomor_hp' => $request->nomor_hp,
        'npwp' => $request->npwp,
        'customer_id' => $request->customer_id,
        'no_proyek' => $request->no_proyek,
        'nama_proyek' => $request->nama_proyek,
        'info_proyek' => $request->info_proyek,
        'perihal_penawaran' => $request->perihal,
        'catatan' => $request->catatan,
        'kode_wilayah' => $request->kode_wilayah,
        'partner_id' => $penawaranAsli->partner_id,
         'projectreg_id' => $penawaranAsli->projectreg_id, // 🔥 TAMBAHKAN INI 🔥
        'sub_total' => $subTotal,
        'diskon_header' => $diskonHeader,
        'harga_diskon' => $hargaSetelahDiskon,
        'ppn' => $ppn,
        'total_harga' => $totalHarga,
        'user_create' => auth()->id(),
        'tgl_create' => now(),
    ]);
    
    // 🔥 SIMPAN DETAIL PRODUK KE PENAWARAN_ITEMS 🔥
    foreach ($items as $item) {
        $penawaranBaru->details()->create([
            'penawaran_id' => $penawaranBaru->id,
            'no_penawaran' => $penawaranBaru->no_penawaran,
            'produk_id' => $item['produk_id'],
            'kode_produk' => $item['kode_produk'],
            'nama_produk' => $item['nama_produk'],
            'kategori' => $item['kategori'],
            'tipe_produk' => $item['tipe_produk'],
            'unit' => $item['unit'],
            'qty' => $item['qty'],
            'harga' => $item['harga'],
            'diskon_persen' => $item['diskon_persen'],
            'diskon_nominal' => $item['diskon_nominal'],
            'jumlah' => $item['jumlah'],
            'hpp_produk' => $item['hpp_produk'],
        ]);
    }
    
  // 🔥 SIMPAN DETAIL PRODUK KE MST_PIPELINE_ITEMS 🔥
// Cari pipeline berdasarkan no_proyek
$pipeline = MstPipeline::where('pipeline_code', $request->no_proyek)->first();

if ($pipeline) {
    // 🔥 HAPUS SEMUA ITEM LAMA UNTUK PIPELINE INI 🔥
    MstPipelineItems::where('pipeline_id', $pipeline->pipeline_id)->delete();
    
    // 🔥 BUAT ITEM BARU DARI PENAWARAN 🔥
    foreach ($items as $item) {
        MstPipelineItems::create([
            'pipeline_id' => $pipeline->pipeline_id,
            'product_id' => $item['produk_id'],
            'kode_produk' => $item['kode_produk'],
            'nama_produk' => $item['nama_produk'],
            'kategori' => $item['kategori'],
            'tipe_produk' => $item['tipe_produk'],
            'unit' => $item['unit'],
            'qty' => $item['qty'],
            'harga' => $item['harga'],
            'jumlah' => $item['jumlah'],
            'diskon_persen' => $item['diskon_persen'],
            'diskon_nominal' => $item['diskon_nominal'],
        ]);
    }
    
    // 🔥 UPDATE TOTAL NILAI DI PIPELINE 🔥
    $pipeline->update([
        'total_setelah_diskon' => $subTotal,
    ]);
}
    
    return redirect()->route('penawaran.show', $penawaranBaru->slug)
        ->with('success', 'Penawaran baru berhasil dibuat dari ' . $penawaranAsli->no_penawaran);
}
private function generateNewPenawaranNumber($oldNumber, $partnerId, $newTipe = null)
{
    // Cari nomor urut tertinggi untuk partner ini (SEMUA tipe, wilayah, bulan, tahun)
    $lastPenawaran = Penawaran::where('partner_id', $partnerId)
        ->orderByRaw("CAST(SPLIT_PART(no_penawaran, '/', 1) AS INTEGER) DESC")
        ->first();
    
    if ($lastPenawaran) {
        $lastParts = explode('/', $lastPenawaran->no_penawaran);
        $lastNomor = (int) $lastParts[0];
        $newNomorUrut = str_pad($lastNomor + 1, 4, '0', STR_PAD_LEFT);
    } else {
        $newNomorUrut = '0001';
    }
    
    // Ambil bagian lain dari penawaran lama
    $parts = explode('/', $oldNumber);
    
    if (count($parts) >= 5) {
        $kodeWilayah = $parts[2];
        $bulanRomawi = $parts[3];
        $tahun = $parts[4];
        $sphTipe = $newTipe ? 'SPH-' . $newTipe : $parts[1];
    } else {
        $kodeWilayah = '00.00';
        $bulanRomawi = $this->getRomawi(date('n'));
        $tahun = date('Y');
        $sphTipe = $newTipe ? 'SPH-' . $newTipe : 'SPH-Q1';
    }
    
    return $newNomorUrut . '/' . $sphTipe . '/' . $kodeWilayah . '/' . $bulanRomawi . '/' . $tahun;
}
/**
 * Konversi angka bulan ke Romawi
 */
private function getRomawi($bulan)
{
    $romawi = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
        7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
    ];
    return $romawi[$bulan] ?? 'I';
}
}