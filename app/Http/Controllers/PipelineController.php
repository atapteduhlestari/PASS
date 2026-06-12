<?php

namespace App\Http\Controllers;

use App\Models\MstPipeline;
use App\Models\MstPipelineItems;
use App\Models\MstPipelineSh;
use App\Models\MstPipelineDoc;
use App\Models\MstPipelineAct;
use App\Models\MstPipelineStage;
use App\Models\MstPipelinePF;
use App\Models\MasterTypeDoc;
use App\Models\SbuKoordinator;
use App\Models\Partner;
use App\Models\MstBci;
use App\Models\WilayahIndo;
use App\Models\Customer;
use App\Models\VisitType;
use App\Models\CustomerType;
use App\Models\Product;
use App\Models\ProductAccessory;
use App\Models\ProjectRegister;
use App\Models\ProjectRegisterDocument;
use App\Models\ProjectRegisterStackholder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;  // <-- INI YANG KURANG!
use Illuminate\Support\Facades\Storage;  // <-- INI YANG KURANG!
use PhpOffice\PhpSpreadsheet\Spreadsheet;      // ← TAMBAHKAN INI
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;       // ← TAMBAHKAN INI
use PhpOffice\PhpSpreadsheet\Style\Alignment;   // ← TAMBAHKAN INI (opsional)
use PhpOffice\PhpSpreadsheet\Style\Fill;        // ← TAMBAHKAN INI (opsional)
use PhpOffice\PhpSpreadsheet\Style\Border;      // ← TAMBAHKAN INI (opsional)


class PipelineController extends Controller
{
    /**
     * Display a listing of the pipeline.
     */
public function index(Request $request)
{
    $user = auth()->user();
    $isAdminPusat = $user->hasRole('admin_pusat');
    $isSbu = $user->hasRole('sbu_koordinator');

   
    
    // Query dasar
    $query = MstPipeline::with(['customer','wilayah', 'projectRegister']);
    
    // Filter berdasarkan role
    if ($isAdminPusat) {
        // Admin pusat: lihat semua pipeline
        // Tidak ada filter tambahan
        $customers = Customer::orderBy('customer_name')->get();

        
    } elseif ($isSbu) {
        // SBU: lihat pipeline milik partner yang berada di bawah naungan SBU ini
        $sbuId = $user->sbu_id ?? $user->id;
        
        // Ambil semua partner yang berada di bawah SBU ini
        $partnerIds = Partner::where('sbu_koordinator_id', $sbuId)
            ->pluck('id')
            ->toArray();
        
        if (!empty($partnerIds)) {
            $query->whereIn('partner_id', $partnerIds);

               $customers = Customer::where('partner_id', $partnerIds)
        ->orderBy('customer_name')
        ->get();
        } else {
            // Jika tidak ada partner, tampilkan data kosong
            $query->whereRaw('1 = 0');
        }
        
    } else {
        // Partner biasa: lihat pipeline miliknya sendiri
        $partnerId = $user->partner_id ?? $user->id;
        $query->where('partner_id', $partnerId);

          $customers = Customer::where('partner_id', $partnerId)
        ->orderBy('customer_name')
        ->get();
    }
    
    // Filter search - untuk semua user
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('pipeline_code', 'LIKE', "%{$search}%")
              ->orWhere('pipeline_name', 'LIKE', "%{$search}%");
        });
    }

     if (auth()->user()->hasRole('sbu_koordinator')) {
        $partners = \App\Models\Partner::where('sbu_koordinator_id', auth()->user()->sbu_id)->get();
    }
    
    // Filter status - untuk semua user
    if ($request->filled('status')) {
        $query->where('pipeline_status', $request->status);
    }
    
    // Filter collaboration - untuk semua user
    if ($request->filled('collaboration')) {
        $query->where('collaboration', $request->collaboration);
    }
    
    // Filter wilayah - untuk semua user
    if ($request->filled('wilayah')) {
        $query->where('kode_wilayah_id', $request->wilayah);
    }
    
    // Filter khusus admin pusat
    if ($isAdminPusat) {
        if ($request->filled('sbu_id')) {
            $query->where('sbu_id', $request->sbu_id);
        }
        if ($request->filled('partner_id')) {
            $query->where('partner_id', $request->partner_id);
        }
    }
    
    // Filter khusus SBU (bisa filter berdasarkan partner)
    if ($isSbu && $request->filled('partner_id')) {
        $query->where('partner_id', $request->partner_id);
    }
    
    // Order by terbaru
    $query->orderBy('create_at', 'desc');
    
    // Paginate
    $pipelines = $query->paginate(10);
    
    // Transformasi data
    $pipelines->getCollection()->transform(function($pipeline) {
        return [
            'id' => $pipeline->id,
            'projectreg_id' => $pipeline->projectreg_id,
            'projectreg_code' => $pipeline->projectRegister->projectreg_code ?? null,
            'pipeline_code' => $pipeline->pipeline_code,
            'pipeline_name' => $pipeline->pipeline_name,
            'pipeline_status' => $pipeline->pipeline_status,
            'collaboration' => $pipeline->collaboration,
             'customer' => $pipeline->customer->name ?? $pipeline->customer->customer_name ?? '-',
            'wilayah_nama' => $pipeline->wilayah->nama ?? '-',
            'has_pipeline' => true,
            'pipeline_slug' => $pipeline->slug,
            'pipeline_id' => $pipeline->id,
            'source' => 'pipeline',
            'stakeholder' => null,
            'project_id' => $pipeline->projectreg_id,
        ];
    });
    
    // Data untuk dropdown filter
    $wilayah = WilayahIndo::where('tipe', 'kabkota')->orderBy('nama')->get();
    
    // Data untuk admin pusat
    $sbus = [];
    $partners = [];
    if ($isAdminPusat) {
        $sbus = SbuKoordinator::orderBy('nama_sbu')->get();
        $partners = Partner::orderBy('nama_perusahaan')->get();
    }
    
    // Data untuk SBU (dropdown partner yang di bawah naungannya)
    if ($isSbu) {
        $sbuId = $user->sbu_id ?? $user->id;
        $partners = Partner::where('sbu_koordinator_id', $sbuId)
            ->orderBy('nama_perusahaan')
            ->get();
    }

     $stages = MstPipelineStage::active()->orderByPercent()->get();
    $pfs = MstPipelinePF::active()->orderByPercent()->get();
    
    return view('pipeline.index', compact('pipelines', 'wilayah', 'sbus', 'partners', 'isAdminPusat', 'isSbu', 'stages', 'pfs','customers'));
}
    /**
     * Show the form for creating a new pipeline.
     */
public function create()
{
    $user = Auth::user();
    
    // Cek role user
    if ($user->hasRole('admin_pusat')) {
        // ========== UNTUK ADMIN PUSAT ==========

           $currentUser = $user->name; // atau $user->username
        
        // Generate pipeline code untuk admin (akan diisi via AJAX)
        $pipeline_code = '';
        
        // Ambil data SBU
        $sbus = SbuKoordinator::orderBy('nama_sbu', 'asc')->get();
        
        // Ambil semua partner (bisa difilter berdasarkan SBU nanti via AJAX)
        $partners = Partner::orderBy('nama_perusahaan', 'asc')
            ->get();
        
        // Customer (untuk admin pusat, bisa ambil semua customer atau kosong)
        $customers = collect(); // Kosong, akan diisi via AJAX setelah pilih partner
        
        $customerTypes = CustomerType::orderBy('name')->get();
        
        // Wilayah (semua)
        $wilayah = WilayahIndo::whereRaw('LENGTH(id) = 5')
            ->orderBy('nama')
            ->get()
            ->map(function($kab) {
                // Ambil kode provinsi (2 digit pertama dari id kabupaten)
                $kodeProvinsi = substr($kab->id, 0, 2);
                
                // Cari provinsi berdasarkan kode
                $provinsi = WilayahIndo::where('id', $kodeProvinsi)
                    ->where('tipe', 'provinsi')
                    ->first();
                
                $namaProvinsi = $provinsi ? $provinsi->nama : '';
                
                // Format: kode - Nama Kab/Kota, Nama Provinsi
                $kab->display_name = $kab->id . ' - ' . $kab->nama . ', ' . $namaProvinsi;
                
                return $kab;
            });
        
        // BCI
        $bciList = MstBci::orderBy('bci_stage', 'asc')->get();
        
        // Document Types
        $documentTypes = MasterTypeDoc::orderBy('nama', 'asc')->get();
        
        // Products - HANYA YANG TIPE 'main'
        $products = Product::with(['unitData', 'category'])
            ->where('tipe_produk', 'main')  // <-- TAMBAHKAN FILTER INI
            ->orderBy('nama_produk')
            ->get()
            ->map(function($product) {
                $product->unit_name = $product->unitData ? $product->unitData->unit_name : '-';
                $product->category_name = $product->kategori ? $product->kategori->name : '-';
                return $product;
            });

             $stages = MstPipelineStage::active()
            ->orderByPercent()
            ->get();
        $pfs = MstPipelinePF::active()->orderByPercent()->get(['id', 'pf_percent', 'pf_name']);
        // Visit Types
        $visitTypes = VisitType::orderBy('id', 'asc')->get();
        
        return view('pipeline.create', compact(
            'sbus',
            'partners',
            'customers',
            'customerTypes',
            'wilayah',
            'products',
            'pipeline_code',
            'bciList',
            'documentTypes',
            'visitTypes',
            'stages',
            'pfs'
        ));
        
    } else {
        // ========== UNTUK PARTNER (YANG LOGIN) ==========
        
        // Generate pipeline code untuk partner
        $pipeline_code = $this->generatePipelineCode();
        
        // Customer hanya dari wilayah partner yang login
        $partnerId = $user->partner_id;
        
        $customers = Customer::with('customerType')
            ->where('partner_id', $partnerId)
            ->orderBy('company_name')
            ->get();
        
        $customerTypes = CustomerType::orderBy('name')->get();
        
        // Wilayah
        $wilayah = WilayahIndo::whereRaw('LENGTH(id) = 5')
            ->orderBy('nama')
            ->get()
            ->map(function($kab) {
                // Ambil kode provinsi (2 digit pertama dari id kabupaten)
                $kodeProvinsi = substr($kab->id, 0, 2);
                
                // Cari provinsi berdasarkan kode
                $provinsi = WilayahIndo::where('id', $kodeProvinsi)
                    ->where('tipe', 'provinsi')
                    ->first();
                
                $namaProvinsi = $provinsi ? $provinsi->nama : '';
                
                // Format: kode - Nama Kab/Kota, Nama Provinsi
                $kab->display_name = $kab->id . ' - ' . $kab->nama . ', ' . $namaProvinsi;
                
                return $kab;
            });
        
        // BCI
        $bciList = MstBci::orderBy('bci_stage', 'asc')->get();
        
        // Document Types
        $documentTypes = MasterTypeDoc::orderBy('nama', 'asc')->get();
        
        // Products - HANYA YANG TIPE 'main'
        $products = Product::with(['unitData', 'category'])
            ->where('tipe_produk', 'main')  // <-- TAMBAHKAN FILTER INI
            ->orderBy('nama_produk')
            ->get()
            ->map(function($product) {
                $product->unit_name = $product->unitData ? $product->unitData->unit_name : '-';
                $product->category_name = $product->kategori ? $product->kategori->name : '-';
                return $product;
            });
        $stages = MstPipelineStage::active()
            ->orderByPercent()
            ->get();
        // Visit Types
        $visitTypes = VisitType::orderBy('id', 'asc')->get();
        $pfs = MstPipelinePF::active()->orderByPercent()->get(['id', 'pf_percent', 'pf_name']);
        
        return view('pipeline.create', compact(
            'customers',
            'customerTypes',
            'wilayah',
            'products',
            'pipeline_code',
            'bciList',
            'documentTypes',
            'visitTypes',
            'stages',
            'pfs'
        ));
    }
}
/**
 * Generate pipeline code
 */
/**
 * Generate pipeline code dengan format: PL.[NO_URUT].[KODE_WILAYAH]
 * Contoh: PL.0001.36.72
 */
private function generatePipelineCode()
{
    $prefix = 'PL';
    
    // Ambil kode wilayah dari partner yang login
    $user = Auth::user();
    $partner = $user->partner;
    $kodeWilayah = $partner->kabupaten_id ?? '00.00'; // Format: 36.72
    
    // Ambil partner_id untuk filtering
    $partnerId = $user->partner_id;
    
    // Cari semua pipeline milik partner ini untuk menentukan no urut berikutnya
    // Ambil semua kode yang dimulai dengan prefix dan milik partner yang sama
    $allPipelines = MstPipeline::where('pipeline_code', 'like', $prefix . '.%')
        ->where('partner_id', $partnerId) // FILTER BERDASARKAN PARTNER_ID
        ->orderBy('pipeline_code', 'desc')
        ->get();
    
    $maxNumber = 0;
    
    foreach ($allPipelines as $pipeline) {
        // Pisahkan kode: PL.0001.36.72
        $parts = explode('.', $pipeline->pipeline_code);
        
        // Pastikan formatnya sesuai (minimal 3 bagian: PL, nomor, wilayah)
        if (count($parts) >= 3) {
            // Ambil bagian nomor urut (bagian ke-2)
            $number = intval($parts[1] ?? 0);
            if ($number > $maxNumber) {
                $maxNumber = $number;
            }
        }
    }
    
    // Nomor urut berikutnya
    $newNumber = str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
    
    // Format: PL.0001.36.72
    $newCode = $prefix . '.' . $newNumber . '.' . $kodeWilayah;
    
    \Log::info('Generated pipeline code', [
        'prefix' => $prefix,
        'partner_id' => $partnerId, // Tambahkan log partner_id
        'number' => $newNumber,
        'wilayah' => $kodeWilayah,
        'new_code' => $newCode,
        'last_max_number' => $maxNumber
    ]);
    
    return $newCode;
}
public function generatePipelineCodeForAdmin($partnerId)
{
    try {
        $prefix = 'PL';
        
        // Ambil data partner
        $partner = Partner::find($partnerId);
        
        if (!$partner) {
            return response()->json([
                'pipeline_code' => $prefix . '.0000.00.00'
            ]);
        }
        
        // Ambil kode wilayah dari partner yang dipilih
        $kodeWilayah = $partner->kabupaten_id ?? '00.00';
        
        // Cari semua pipeline milik partner ini
        $allPipelines = MstPipeline::where('pipeline_code', 'like', $prefix . '.%')
            ->where('partner_id', $partnerId)
            ->orderBy('pipeline_code', 'desc')
            ->get();
        
        $maxNumber = 0;
        
        foreach ($allPipelines as $pipeline) {
            // Pisahkan kode: PL.0001.36.72
            $parts = explode('.', $pipeline->pipeline_code);
            
            if (count($parts) >= 3) {
                $number = intval($parts[1] ?? 0);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
        }
        
        // Nomor urut berikutnya
        $newNumber = str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
        
        // Format: PL.0001.36.72
        $newCode = $prefix . '.' . $newNumber . '.' . $kodeWilayah;
        
        \Log::info('Generated pipeline code for admin', [
            'partner_id' => $partnerId,
            'kode_wilayah' => $kodeWilayah,
            'max_number' => $maxNumber,
            'new_number' => $newNumber,
            'pipeline_code' => $newCode
        ]);
        
        return response()->json([
            'pipeline_code' => $newCode,
            'success' => true
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error generating pipeline code for admin: ' . $e->getMessage());
        
        return response()->json([
            'pipeline_code' => '',
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}
    /**
     * Store a newly created pipeline in storage.
     */
public function store(Request $request)
{
    // dd($request->all()); // Cara yang benar

    // Start timing for performance log
    $startTime = microtime(true);
    
    // Log request data
    \Log::info('========== PIPELINE STORE REQUEST START ==========');
    \Log::info('User', [
        'id' => Auth::id(),
        'name' => Auth::user()->name ?? 'Unknown',
        'email' => Auth::user()->email ?? 'Unknown',
        'ip' => $request->ip()
    ]);
    
    // Bersihkan format Rupiah dari input sebelum validasi
    if ($request->has('estimate_value')) {
        $cleanEstimateValue = preg_replace('/[^0-9,-]/', '', $request->estimate_value);
        $cleanEstimateValue = str_replace(',', '.', $cleanEstimateValue);
        $request->merge(['estimate_value' => $cleanEstimateValue]);
    }
    
    if ($request->has('diskon')) {
        $cleanDiskon = preg_replace('/[^0-9,-]/', '', $request->diskon);
        $cleanDiskon = str_replace(',', '.', $cleanDiskon);
        $request->merge(['diskon' => $cleanDiskon]);
    }
    
    // Untuk kode wilayah - ambil hanya angka pertama jika kolom integer
    $kodeWilayahId = $request->kode_wilayah_id;
    if ($request->filled('kode_wilayah_id')) {
        preg_match('/^\d+/', $request->kode_wilayah_id, $matches);
        $kodeWilayahId = $matches[0] ?? null;
        
        \Log::info('Wilayah conversion', [
            'original' => $request->kode_wilayah_id,
            'converted' => $kodeWilayahId
        ]);
    }
    
    \Log::info('Request Data Summary', [
        'pipeline_name' => $request->pipeline_name,
        'pipeline_code' => $request->pipeline_code,
        'status' => $request->status,
        'bci_stage_id' => $request->bci_id,
        'estimate_value_clean' => $request->estimate_value,
        'diskon_clean' => $request->diskon,
        'items_count' => is_array($request->items) ? count($request->items) : 0,
        'stakeholders_count' => is_array($request->stakeholders) ? count($request->stakeholders) : 0,
        'documents_count' => is_array($request->documents) ? count($request->documents) : 0,
        'kode_wilayah_id_original' => $request->kode_wilayah_id,
        'kode_wilayah_id_converted' => $kodeWilayahId
    ]);

    try {

     $numericFields = ['estimate_value', 'diskon', 'subtotal', 'total_setelah_diskon', 'ppn_persen', 'jumlah'];
    
    foreach ($numericFields as $field) {
        if ($request->has($field) && $request->$field === '') {
            $request->merge([$field => null]);
        }
    }
        // Validate request
        \Log::debug('Starting validation...');
        
        $validated = $request->validate([
            'pipeline_name' => 'required|string|max:200',
            'pipeline_code' => 'required|string|max:20|unique:mst_pipeline,pipeline_code',
            'status' => 'required|in:new,op',
            'projectreg_name' => 'nullable|string|max:200',
            'projectreg_type' => 'nullable|in:B,O,L,W,S', // Ubah dari '1,2,3' menjadi 'B,O'
            'kode_wilayah_id' => 'nullable|string|max:50',
            'collaboration' => 'nullable|in:Y,N',
            'alamat_proyek' => 'nullable|string',
            'bci_stage_id' => 'nullable|exists:mst_bci,id', // Validasi ke tabel mst_bci
            'estimate_value' => 'nullable|numeric|min:0',
            'suggested_product' => 'nullable|array', // Ubah dari string ke array
            'suggested_product.*' => 'nullable|string|max:255',
            'estimate_const_start' => 'nullable|date',
            'estimate_const_end' => 'nullable|date|after_or_equal:estimate_const_start',
            'catatan' => 'nullable|string',
            'luas_proyek' => 'nullable|string',
            'diskon' => 'nullable|numeric|min:0',
            
            // Items validation
           'items' => 'nullable|array',
'items.*.product_id' => 'nullable|exists:products,id',
'items.*.qty' => 'nullable|numeric|min:1',
'items.*.harga' => 'nullable|numeric|min:0',
'items.*.diskon_persen' => 'nullable|numeric|min:0|max:100',
'items.*.diskon_nominal' => 'nullable|numeric|min:0',
'items.*.jumlah' => 'nullable|numeric|min:0',
            
            // Stakeholders validation
            'stakeholders' => 'nullable|array',
            'stakeholders.*.cust_id' => 'nullable|exists:customers,id',
            
            // Documents validation - SESUAIKAN dengan form baru
            'documents' => 'nullable|array',
            'documents.*.type_doc_id' => 'required|exists:master_type_docs,id',
            'documents.*.file' => 'required|file|max:2048|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',

            
// Tambahkan validasi untuk activities
'activities' => 'nullable|array',
'activities.*.tanggal' => 'required|date',
'activities.*.customer_id' => 'required|exists:customers,id', // <-- TAMBAHKAN INI
'activities.*.type_visit_id' => 'required|exists:visit_type,id',
'activities.*.subject' => 'required|string|max:50',
'activities.*.stage' => [
    'nullable',
    'exists:mst_pipeline_stage,id'  // validasi ID stage
],
'activities.*.result' => 'nullable|string',
'activities.*.pf' => 'nullable|exists:mst_pipeline_pf,id',
'activities.*.user' => 'nullable|string|max:100',
'activities.*.partner_id' => 'nullable|exists:partners,id', // Tambahkan ini
        ]);

        \Log::info('Validation passed successfully');

    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('VALIDATION FAILED', [
            'errors' => $e->errors(),
            'pipeline_code' => $request->pipeline_code,
            'user_id' => Auth::id()
        ]);
        
        throw $e;
    }

    try {
        DB::beginTransaction();
        \Log::debug('Database transaction started');

        // Generate slug dari pipeline_name
        $slug = Str::random(16);
        
        $count = MstPipeline::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
            \Log::debug('Slug modified', ['old' => Str::slug($request->pipeline_name), 'new' => $slug]);
        }

        // Hitung subtotal dari items
        $subtotal = 0;
        if ($request->has('items') && is_array($request->items)) {
            foreach ($request->items as $item) {
                $subtotal += floatval($item['jumlah'] ?? 0);
            }
        }

        // Hitung total setelah diskon
        $diskon = floatval($request->diskon ?? 0);
        $totalSetelahDiskon = $subtotal - $diskon;
        
        // Hitung PPN 11%
        $ppn = $totalSetelahDiskon * 0.11;
        $grandTotal = $totalSetelahDiskon + $ppn;
        
        \Log::debug('Financial calculations', [
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total_setelah_diskon' => $totalSetelahDiskon,
            'ppn' => $ppn,
            'grand_total' => $grandTotal
        ]);

        

        $suggestedProduct = $request->suggested_product;
if (is_array($suggestedProduct)) {
    // Gabungkan dengan koma
    $suggestedProduct = implode(', ', array_filter($suggestedProduct));
} elseif (is_string($suggestedProduct)) {
    $suggestedProduct = $suggestedProduct;
} else {
    $suggestedProduct = null;
}
$partnerId = $request->partner_id ?? Auth::user()->partner_id;
        // Create pipeline - HAPUS bci_stage_id dan bci_status_id
        $pipelineData = [
            'pipeline_name' => $request->pipeline_name,
            'pipeline_code' => $request->pipeline_code,
            'pipeline_status' => $request->status,
            'slug' => $slug,
            'projectreg_name' => $request->projectreg_name,
            'projectreg_type' => $request->projectreg_type,
            'kode_wilayah_id' =>  $request->kode_wilayah_id,
            'collaboration' => $request->collaboration ?? 'N',
            'alamat_proyek' => $request->alamat_proyek,
            'bci_stage_id' => $request->bci_id, // CUKUP INI SAJA
            'bci_id' => $request->bci_id_manual, // CUKUP INI SAJA
            'estimate_value' => $request->estimate_value,
            'suggested_product' => $suggestedProduct, // <-- PAKAI YANG SUDAH DIKONVERSI
            'estimate_const_start' => $request->estimate_const_start,
            'estimate_const_end' => $request->estimate_const_end,
            'catatan' => $request->catatan,
            'luas_proyek' => $request->luas_proyek,
            'due_date_proyek' => $request->due_date_proyek,
            
            // Nilai perhitungan
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total_setelah_diskon' => $totalSetelahDiskon,
            'ppn_persen' => $ppn,
            'jumlah' => $grandTotal,
             'partner_id' => $partnerId, // PASTIKAN INI ADA
            'user_create' => Auth::id(),
            'create_at' => now(),
        ];

        $pipeline = MstPipeline::create($pipelineData);
        
        \Log::info('Pipeline created', [
            'pipeline_id' => $pipeline->pipeline_id,
            'pipeline_code' => $pipeline->pipeline_code
        ]);

        // Create pipeline items
        if ($request->has('items') && is_array($request->items)) {
            \Log::info('Processing items', ['count' => count($request->items)]);
            
            foreach ($request->items as $index => $itemData) {
                try {
                    $jumlah = $itemData['jumlah'] ?? ($itemData['qty'] * $itemData['harga']);
                    
                   $item = new MstPipelineItems();
$item->pipeline_id = $pipeline->pipeline_id;
$item->product_id = $itemData['product_id'] ?? null;
$item->kode_produk = $itemData['kode_produk'] ?? null;
$item->nama_produk = $itemData['nama_produk'] ?? null;
$item->unit = $itemData['unit_name'] ?? null;
$item->kategori = $itemData['category_name'] ?? null;
$item->qty = $itemData['qty'] ?? null;
$item->harga = $itemData['harga'] ?? null;
$item->diskon_persen = $itemData['diskon_persen'] ?? null;
$item->diskon_nominal = $itemData['diskon_nominal'] ?? null;
$item->jumlah = $jumlah ?? null;
$item->user_create = Auth::id();
$item->create_at = now();

$item->save();
                    
                    \Log::debug('Item saved', [
                        'index' => $index,
                        'product_id' => $itemData['product_id'],
                        'item_id' => $item->pipeline_prod_id ?? 'N/A'
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Failed to save item', [
                        'index' => $index,
                        'product_id' => $itemData['product_id'],
                        'error' => $e->getMessage()
                    ]);
                    throw $e;
                }
            }
        }

        // Create pipeline stakeholders
       if ($request->has('stakeholders') && is_array($request->stakeholders)) {
    \Log::info('Processing stakeholders', ['data' => $request->stakeholders]);
    
    $allCustIds = [];
    
    // Kumpulkan semua cust_id
    foreach ($request->stakeholders as $stakeholdersByRole) {
        if (is_array($stakeholdersByRole)) {
            foreach ($stakeholdersByRole as $stakeholderData) {
                if (is_array($stakeholderData) && isset($stakeholderData['cust_id'])) {
                    $allCustIds[] = $stakeholderData['cust_id'];
                }
            }
        }
    }
    
    // Simpan ke database
    foreach ($allCustIds as $custId) {
        try {
            $stakeholder = new MstPipelineSh();
            $stakeholder->pipeline_id = $pipeline->pipeline_id;
            $stakeholder->cust_id = $custId;
            $stakeholder->user_create = Auth::id();
            $stakeholder->create_at = now();
            $stakeholder->save();
            
            \Log::debug('Stakeholder saved', ['cust_id' => $custId]);
        } catch (\Exception $e) {
            \Log::error('Failed to save stakeholder', [
                'cust_id' => $custId,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    \Log::info('Stakeholders saved', ['total' => count($allCustIds)]);
}

        // Create pipeline documents - SESUAIKAN dengan form baru
        if ($request->has('documents') && is_array($request->documents)) {
            \Log::info('Processing documents', ['count' => count($request->documents)]);
            
            foreach ($request->documents as $index => $documentData) {
                try {
                    if (isset($documentData['file']) && $documentData['file'] instanceof \Illuminate\Http\UploadedFile) {
                        $file = $documentData['file'];
                        
                        // Generate unique filename
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        
                        \Log::debug('Uploading document', [
                            'type_doc_id' => $documentData['type_doc_id'],
                            'original_name' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                            'mime' => $file->getMimeType()
                        ]);
                        
                        // Store file in storage
                        $path = $file->storeAs('pipeline-documents', $fileName, 'public');
                        
                        \Log::debug('Document uploaded', ['path' => $path]);
                        
                        // Ambil nama dokumen dari master_type_docs (opsional)
                        $typeDoc = \App\Models\MasterTypeDoc::find($documentData['type_doc_id']);
                        
                        $document = new MstPipelineDoc();
                        $document->pipeline_id = $pipeline->pipeline_id;
                        $document->type_doc_id = $documentData['type_doc_id']; // Simpan type_doc_id
                        $document->catatan = $documentData['note']; // Simpan type_doc_id
                        $document->upload_document = $path;
                        $document->user_create = Auth::id();
                        $document->create_at = now();
                        $document->save();
                        
                        \Log::debug('Document record saved', [
                            'index' => $index,
                            'type_doc_id' => $documentData['type_doc_id'],
                            'doc_id' => $document->pipeline_doc_id ?? 'N/A'
                        ]);
                    }
                } catch (\Exception $e) {
                    \Log::error('Failed to save document', [
                        'index' => $index,
                        'type_doc_id' => $documentData['type_doc_id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                    throw $e;
                }
            }
        }

        // ============ CREATE PIPELINE ACTIVITIES ============
if ($request->has('activities') && is_array($request->activities)) {
    \Log::info('Processing activities', ['count' => count($request->activities)]);
    
    foreach ($request->activities as $index => $activityData) {
        try {
            // Validasi data activity sebelum insert
            \Log::debug('Processing activity', [
                'index' => $index,
                'tanggal' => $activityData['tanggal'] ?? null,
                'type_visit_id' => $activityData['type_visit_id'] ?? null,
                'subject' => $activityData['subject'] ?? null,
                'stage' => $activityData['stage'] ?? null,
                'pf' => $activityData['pf'] ?? null,
                'user' => $activityData['user'] ?? null
            ]);
            
            // Pastikan data yang diperlukan ada
            if (empty($activityData['tanggal'])) {
                throw new \Exception("Tanggal activity tidak boleh kosong pada index {$index}");
            }
            
            if (empty($activityData['type_visit_id'])) {
                throw new \Exception("Type visit ID tidak boleh kosong pada index {$index}");
            }
            
            if (empty($activityData['subject'])) {
                throw new \Exception("Subject activity tidak boleh kosong pada index {$index}");
            }
            
            // Create activity record
            $activity = new MstPipelineAct();
            $activity->partner_id = $partnerId; // <-- INI KUNCINYA
             $activity->customer_id = $activityData['customer_id']; // <-- TAMBAHKAN INI
            $activity->pipeline_id = $pipeline->pipeline_id;
            $activity->tanggal_activity = $activityData['tanggal'];
            $activity->type_visit = $activityData['type_visit_id'];
            $activity->subject = $activityData['subject'];
            $activity->result = $activityData['result'] ?? null;
            $activity->stage = $activityData['stage'] ?? null;
            $activity->pf = isset($activityData['pf']) ? floatval($activityData['pf']) : null;
            
            // User diisi manual dari input form, jika kosong pakai user login
            $activity->user_activity = !empty($activityData['user']) 
                ? $activityData['user'] 
                : Auth::user()->name;
            $activity->save();
            
            \Log::debug('Activity saved successfully', [
                'index' => $index,
                'activity_id' => $activity->id,
                'pipeline_id' => $pipeline->pipeline_id,
                'tanggal' => $activity->tanggal_activity,
                'user' => $activity->user,
                'user_create' => $activity->user_create
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to save activity', [
                'index' => $index,
                'activity_data' => $activityData ?? null,
                'error' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine()
            ]);
            throw $e;
        }
    }
}

        DB::commit();
        
        $executionTime = microtime(true) - $startTime;
        
        \Log::info('PIPELINE STORE SUCCESS', [
            'pipeline_id' => $pipeline->pipeline_id,
            'pipeline_code' => $pipeline->pipeline_code,
            'execution_time' => round($executionTime, 2) . ' seconds',
            'items_count' => is_array($request->items) ? count($request->items) : 0,
            'stakeholders_count' => is_array($request->stakeholders) ? count($request->stakeholders) : 0,
            'documents_count' => is_array($request->documents) ? count($request->documents) : 0
        ]);
        
        \Log::info('========== PIPELINE STORE REQUEST END ==========');

        return redirect()->route('pipeline.show', $pipeline->slug)
                 ->with('success', 'Data berhasil disimpan');

    } catch (\Exception $e) {
        DB::rollBack();
        
        $executionTime = microtime(true) - $startTime;
        
        \Log::error('========== PIPELINE STORE FAILED ==========');
        \Log::error('Error Message: ' . $e->getMessage());
        \Log::error('Error Code: ' . $e->getCode());
        \Log::error('Error File: ' . $e->getFile() . ':' . $e->getLine());
        \Log::error('Error Trace: ' . $e->getTraceAsString());
        
        \Log::error('Request Data at failure:', [
            'pipeline_name' => $request->pipeline_name,
            'pipeline_code' => $request->pipeline_code,
            'pipeline_status' => $request->status,
            'bci_id' => $request->bci_id,
            'kode_wilayah_id_original' => $request->kode_wilayah_id,
            'kode_wilayah_id_converted' => $kodeWilayahId ?? null,
            'estimate_value' => $request->estimate_value,
            'diskon' => $request->diskon,
            'items_count' => is_array($request->items) ? count($request->items) : 0,
            'stakeholders_count' => is_array($request->stakeholders) ? count($request->stakeholders) : 0,
            'documents_count' => is_array($request->documents) ? count($request->documents) : 0,
            'execution_time' => round($executionTime, 2) . ' seconds',
            'user_id' => Auth::id(),
            'ip' => $request->ip()
        ]);
        
        \Log::error('========== PIPELINE STORE FAILED END ==========');

        $userMessage = 'Terjadi kesalahan saat menyimpan pipeline.';
        
        if (str_contains($e->getMessage(), 'Duplicate entry')) {
            $userMessage = 'Kode pipeline sudah digunakan. Silakan gunakan kode lain.';
        } elseif (str_contains($e->getMessage(), 'SQLSTATE[23000]') || str_contains($e->getMessage(), 'SQLSTATE[42P01]') || str_contains($e->getMessage(), 'SQLSTATE[42703]')) {
            $userMessage = 'Data yang dimasukkan tidak valid. ' . $e->getMessage();
        } elseif (str_contains($e->getMessage(), 'upload')) {
            $userMessage = 'Gagal mengupload file. Periksa kembali file anda.';
        } elseif (str_contains($e->getMessage(), 'Allowed memory')) {
            $userMessage = 'File terlalu besar. Maksimal 2MB.';
        } elseif (str_contains($e->getMessage(), 'column') && str_contains($e->getMessage(), 'does not exist')) {
            $userMessage = 'Error database: Kolom tidak ditemukan. Hubungi administrator.';
        }

        return back()->withInput()
            ->with('error', $userMessage);
    }
}


    /**
     * Display the specified pipeline.
     */
public function show($slug)
{
    $pipeline = MstPipeline::with([
        'wilayah', 
        'customer', 
        'customer.customerType',
        'customer.partner',
        'items', 
        'stakeholders', 
        'stakeholders.customer',
        'stakeholders.customer.customerType',
        'stakeholders.customer.partner',
        'documents', 
        'activities',
        'projectRegister'
    ])->where('slug', $slug)->firstOrFail();
    
    // ============ AMBIL SEMUA STAKEHOLDER DARI MST_PIPELINE_SH ============
    $allPipelineStakeholders = collect();
    
    if ($pipeline->projectreg_id) {
        $allPipelineStakeholders = MstPipelineSh::with([
            'customer.customerType',
            'customer.partner.sbuKoordinator'
        ])->where('projectreg_id', $pipeline->projectreg_id)->get();
        
        Log::info('Stakeholders from mst_pipeline_sh by projectreg_id:', [
            'projectreg_id' => $pipeline->projectreg_id,
            'count' => $allPipelineStakeholders->count()
        ]);
    } else {
        $allPipelineStakeholders = $pipeline->stakeholders;
        Log::info('No projectreg_id, using pipeline stakeholders:', [
            'count' => $allPipelineStakeholders->count()
        ]);
    }
    
    // ============ AMBIL ACTIVITIES BERDASARKAN PROJECTREG_ID (KOLABORASI) ============
    $activities = collect();
    
    if ($pipeline->projectreg_id) {
        // Ambil semua activity dari semua pipeline yang memiliki projectreg_id yang sama
        $activities = MstPipelineAct::with(['customer', 'visitType'])
            ->where('projectreg_id', $pipeline->projectreg_id)
            ->orderBy('tanggal_activity', 'desc')
            ->get();
        
        Log::info('Activities from collaboration (projectreg_id):', [
            'projectreg_id' => $pipeline->projectreg_id,
            'count' => $activities->count()
        ]);
    } else {
        // Ambil hanya activity dari pipeline ini
        $activities = $pipeline->activities()->with(['customer', 'visitType'])->get();
        Log::info('Activities from this pipeline only:', [
            'count' => $activities->count()
        ]);
    }
    
    // Tentukan partner utama pipeline
    $mainPartnerId = $pipeline->partner_id;
    if (!$mainPartnerId && $pipeline->customer && $pipeline->customer->partner_id) {
        $mainPartnerId = $pipeline->customer->partner_id;
    }
    
    // Data BCI jika ada
    $dataBci = null;
    if ($pipeline->projectreg_type == 'B') {
        $dataBci = MstBci::where('id', $pipeline->bci_stage_id)->first();
    }
    
    // Ambil document types untuk form upload
    $documentTypes = \App\Models\MasterTypeDoc::where('type_transaksi', 'PL')
    ->orderBy('nama')
    ->get();
    $documents = collect();

if ($pipeline->projectreg_id) {
    // Ambil semua dokumen dari semua pipeline dengan projectreg_id yang sama
    $documents = MstPipelineDoc::with('documentType')
        ->where('projectreg_id', $pipeline->projectreg_id)
        ->orderBy('create_at', 'desc')
        ->get();
} else {
    $documents = $pipeline->documents;
}

 // ============ AMBIL DATA STAGES DARI MASTER ============
    $stages = \App\Models\MstPipelineStage::active()
        ->orderBy('stage_percent', 'asc')
        ->get(['id', 'stage_name', 'stage_percent']);
        $pfs = MstPipelinePF::active()->orderByPercent()->get();
        $lastActivity = $activities->last(); // Activity terbaru
$lastStageId = $lastActivity ? $lastActivity->stage : null;
$lastPfId = $lastActivity ? $lastActivity->pf : null;
    
    $visitTypes = VisitType::all();
  $dueDateProyek = $pipeline->due_date_proyek ? \Carbon\Carbon::parse($pipeline->due_date_proyek)->format('Y-m-d') : '';
    
    return view('pipeline.show', compact(
        'pipeline', 
        'dataBci', 
        'mainPartnerId', 
        'allPipelineStakeholders', 
        'documentTypes', 
        'visitTypes',
        'documents',
        'stages',
        'pfs',
        'dueDateProyek',
        'activities',
        'lastStageId', 
        'lastPfId'  // Kirim activities ke view
    ));
}
    /**
     * Show the form for editing the specified pipeline.
     */
public function edit($slug)
{
    $pipeline = MstPipeline::with([
        'items',
        'documents',
        'projectRegister',
        'wilayah'
    ])->where('slug', $slug)->firstOrFail();
    
    // Ambil stakeholder berdasarkan projectreg_id yang sama
    if ($pipeline->projectreg_id) {
        $stakeholders = MstPipelineSh::with([
            'customer.customerType', 
            'customer.sbuKoordinator', 
            'customer.partner'
        ])
        ->where('projectreg_id', $pipeline->projectreg_id)
        ->get();
    } else {
        $stakeholders = $pipeline->stakeholders ?? collect();
    }
    
    // DEBUG: Log untuk memastikan
    \Log::info('=== EDIT PIPELINE ===');
    \Log::info('Pipeline ID: ' . $pipeline->pipeline_id);
    \Log::info('Projectreg ID: ' . $pipeline->projectreg_id);
    \Log::info('Pipeline Partner ID: ' . $pipeline->partner_id);
    \Log::info('Stakeholders found: ' . $stakeholders->count());
    
    // Jika pipeline belum punya code, generate baru
    if (empty($pipeline->pipeline_code)) {
        $pipeline_code = $this->generatePipelineCode();
    } else {
        $pipeline_code = $pipeline->pipeline_code;
    }
    
    $user = Auth::user();
    
    // === PERBAIKAN: Ambil customer berdasarkan partner_id dari PIPELINE ===
    $customers = collect(); // default kosong
    
    if ($user->isPartner()) {
        // Jika user adalah partner, ambil customer milik partner tersebut
        $partnerId = $user->partner_id;
        $customers = Customer::where('partner_id', $partnerId)
            ->orderBy('company_name')
            ->get();
    } elseif ($user->isAdmin()|| $user->isSbu()) {
        // Jika user adalah admin pusat, ambil customer berdasarkan partner_id PIPELINE
        if ($pipeline->partner_id) {
            $customers = Customer::where('partner_id', $pipeline->partner_id)
                ->orderBy('company_name')
                ->get();
            
            \Log::info('Admin: Customers found for partner ' . $pipeline->partner_id . ': ' . $customers->count());
        } else {
            \Log::warning('Admin: Pipeline has no partner_id');
        }
    }
    $partner = \App\Models\Partner::find($pipeline->partner_id);
$sbuName = $partner->sbuKoordinator->nama_sbu ?? '-';
$wilayahName = '';
if ($partner->kabupaten_id) {
    $kabupaten = \App\Models\WilayahIndo::where('id', $partner->kabupaten_id)->first();
    $kodeProvinsi = substr($partner->kabupaten_id, 0, 2);
    $provinsi = \App\Models\WilayahIndo::where('id', $kodeProvinsi)->where('tipe', 'provinsi')->first();
    if ($kabupaten) {
        $wilayahName = $partner->kabupaten_id . ' - ' . $kabupaten->nama;
        if ($provinsi) {
            $wilayahName .= ', ' . $provinsi->nama;
        }
    }
}

    $wilayah = WilayahIndo::whereRaw('LENGTH(id) = 5')
        ->orderBy('nama')
        ->get();
    
    $bciList = MstBci::orderBy('bci_stage', 'asc')->get();
    
    $documentTypes = MasterTypeDoc::where('type_transaksi', 'PL')
    ->orWhereNull('type_transaksi') // Optional: ambil juga yang NULL
    ->orderBy('nama', 'asc')
    ->get();
    
    $products = Product::with(['unitData', 'category'])
        ->orderBy('nama_produk')
        ->get()
        ->map(function($product) {
            $product->unit_name = $product->unitData ? $product->unitData->unit_name : '-';
            $product->category_name = $product->category->category_name ?? '-';
            return $product;
        });

    $visitTypes = VisitType::orderBy('id', 'asc')->get();

    $stages = MstPipelineStage::active()
        ->orderByPercent()
        ->get();
    $pfs = MstPipelinePF::active()->orderByPercent()->get(['id', 'pf_percent', 'pf_name']);
    
    // 🔥 TAMBAHKAN INI - Ambil data customer types
    $customerTypes = \App\Models\CustomerType::orderBy('name')->get();
    
    return view('pipeline.edit', compact(
        'pipeline',
        'stakeholders',
        'customers',
        'wilayah',
        'products',
        'pipeline_code',
        'bciList',
        'documentTypes',
        'visitTypes',
        'stages',
        'pfs','partner', 'sbuName', 'wilayahName',
        'customerTypes' // 🔥 TAMBAHKAN INI
    ));
}
public function editFromProject($slug)
{
    $pipeline = MstPipeline::with([
        'items',
        'documents',
        'projectRegister',
        'wilayah'
    ])->where('slug', $slug)->firstOrFail();
    
    // Ambil stakeholder berdasarkan projectreg_id yang sama
    if ($pipeline->projectreg_id) {
        $stakeholders = MstPipelineSh::with([
            'customer.customerType', 
            'customer.sbuKoordinator', 
            'customer.partner'
        ])
        ->where('projectreg_id', $pipeline->projectreg_id)
        ->get();
    } else {
        $stakeholders = $pipeline->stakeholders ?? collect();
    }
    
    $user = Auth::user();
    $isAdminPusat = $user->hasRole('admin_pusat');
    
    // ============ PIPELINE CODE ============
    // Kalau sudah ada, pake yang sudah ada. Kalau kosong, baru generate
    if (empty($pipeline->pipeline_code)) {
        if ($isAdminPusat) {
            // Admin pusat: generate berdasarkan partner dari pipeline
            $partnerIdDariPipeline = $pipeline->partner_id;
            $pipeline_code = $this->generatePipelineCodeByPartner($partnerIdDariPipeline);
        } else {
            // Partner: generate standar
            $pipeline_code = $this->generatePipelineCode();
        }
    } else {
        // Sudah ada, pake yang ada
        $pipeline_code = $pipeline->pipeline_code;
    }
    
    // ============ CUSTOMER ============
    $partnerId = $user->partner_id;
    $customers = Customer::where('partner_id', $partnerId)
        ->orderBy('company_name')
        ->get();
    
    $wilayah = WilayahIndo::whereRaw('LENGTH(id) = 5')
        ->orderBy('nama')
        ->get();
    
    $bciList = MstBci::orderBy('bci_stage', 'asc')->get();
    
    $documentTypes = MasterTypeDoc::orderBy('nama', 'asc')->get();
    
    $products = Product::with(['unitData', 'category'])
        ->orderBy('nama_produk')
        ->get()
        ->map(function($product) {
            $product->unit_name = $product->unitData ? $product->unitData->unit_name : '-';
            $product->category_name = $product->category->category_name ?? '-';
            return $product;
        });

    $visitTypes = VisitType::orderBy('id', 'asc')->get();
    
    return view('pipeline.edit_project_pipeline', compact(
        'pipeline',
        'stakeholders',
        'customers',
        'wilayah',
        'products',
        'pipeline_code',
        'bciList',
        'documentTypes',
        'visitTypes'
    ));
}

private function generatePipelineCodeByPartner($partnerId)
{
    $partner = Partner::find($partnerId);
    $kodeWilayah = $partner->kabupaten_id ?? '00.00';
    
    $lastPipeline = MstPipeline::where('partner_id', $partnerId)
        ->orderBy('pipeline_id', 'desc')
        ->first();
    
    if ($lastPipeline && preg_match('/PL\.(\d+)\./', $lastPipeline->pipeline_code, $matches)) {
        $lastNumber = (int)$matches[1];
        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    } else {
        $newNumber = '0001';
    }
    
    return "PL.{$newNumber}.{$kodeWilayah}";
}

    /**
     * Update the specified pipeline in storage.
     */
public function update(Request $request, $id)
{
    // dd($request->all()); // Cara yang benar

      // ============ KONVERSI SUGGESTED PRODUCT DARI ARRAY KE STRING ============
    if ($request->has('suggested_product') && is_array($request->suggested_product)) {
        $suggestedProduct = implode(', ', array_filter($request->suggested_product));
        $request->merge(['suggested_product' => $suggestedProduct]);
    }
    
    // ============ KONVERSI ESTIMATE VALUE (HAPUS RP) ============
    if ($request->has('estimate_value') && is_string($request->estimate_value)) {
        $estimateValue = preg_replace('/[^0-9]/', '', $request->estimate_value);
        $request->merge(['estimate_value' => $estimateValue]);
    }
    
    // ============ KONVERSI DISKON (HAPUS RP) ============
    if ($request->has('diskon') && is_string($request->diskon)) {
        $diskon = preg_replace('/[^0-9]/', '', $request->diskon);
        $request->merge(['diskon' => $diskon]);
    }
    
    Log::info('=== UPDATE PIPELINE STARTED ===', $request->all());
    
    // Validasi data
    try {
        $validated = $request->validate([
            'pipeline_name' => 'required|string|max:255',
            'pipeline_code' => 'required|string|unique:mst_pipeline,pipeline_code,' . $id . ',pipeline_id',
            'status' => 'required|in:on_proses,new,on_hold,complete',
            'kode_wilayah_id' => 'nullable|exists:wilayah_indo,id',
            'collaboration' => 'nullable|in:Y,N',
            'bci_id' => 'nullable|exists:mst_bci,id',
            'estimate_value' => 'nullable|numeric',
            'suggested_product' => 'nullable|string', // SEKARANG SUDAH STRING
            'alamat_proyek' => 'nullable|string',
            'estimate_const_start' => 'nullable|date',
            'estimate_const_end' => 'nullable|date|after_or_equal:estimate_const_start',
            'catatan' => 'nullable|string',
            'diskon' => 'nullable|numeric|min:0',
            'items' => 'nullable|array',
            'items.*.product_id' => 'required_with:items|exists:products,id',
            'items.*.qty' => 'required_with:items|numeric|min:1',
            'items.*.harga' => 'required_with:items|numeric|min:0',
            'items.*.diskon_persen' => 'nullable|numeric|min:0|max:100',
            'items.*.diskon_nominal' => 'nullable|numeric|min:0',
            'items.*.jumlah' => 'nullable|numeric',
            'stakeholders' => 'nullable|array',
            'stakeholders.*.cust_id' => 'nullable:stakeholders|exists:customers,id',
            // ============ VALIDASI ACTIVITIES ============
            'activities' => 'nullable|array',
            'activities.*.id' => 'nullable|exists:mst_pipeline_act,id',
            'activities.*.tanggal' => 'required|date',
            'activities.*.type_visit_id' => 'required|exists:visit_type,id',
            'activities.*.subject' => 'required|string|max:50',
            'activities.*.result' => 'nullable|string',
            'activities.*.stage' => 'nullable|exists:mst_pipeline_pf,id',
            'activities.*.pf' => 'nullable|exists:mst_pipeline_pf,id',
            'activities.*.user' => 'nullable|string|max:100',
            'new_activities' => 'nullable|array',
            'new_activities.*.cust_id' => 'required|exists:customers,id',
            'new_activities.*.tanggal' => 'required|date',
            'new_activities.*.type_visit_id' => 'required|exists:visit_type,id',
            'new_activities.*.subject' => 'required|string|max:50',
            'new_activities.*.result' => 'nullable|string',
            'new_activities.*.stage' => 'nullable|exists:mst_pipeline_pf,id',
            'new_activities.*.pf' => 'nullable|exists:mst_pipeline_pf,id',
            'new_activities.*.user' => 'nullable|string|max:100',
            'deleted_activities' => 'nullable|array',
            'deleted_activities.*' => 'exists:mst_pipeline_act,id',
        ]);
        
        Log::info('Validasi berhasil');
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('Validasi gagal', ['errors' => $e->errors()]);
        throw $e;
    }
    DB::beginTransaction();
    
    try {
        $pipeline = MstPipeline::findOrFail($id);
        
        // Update data pipeline
        $pipeline->pipeline_name = $request->pipeline_name;
        $pipeline->pipeline_code = $request->pipeline_code;
        $pipeline->pipeline_status = $request->status;
        $pipeline->projectreg_type = $request->projectreg_type;
        $pipeline->cust_id = $request->cust_id;
        $pipeline->kode_wilayah_id = $request->kode_wilayah_id;
        $pipeline->collaboration = $request->collaboration;
        $pipeline->bci_stage_id = $request->bci_id;
        $pipeline->bci_id = $request->bci_id_manual;
        
        // Handle estimate_value (bersihkan dari format Rp)
        $estimateValue = $request->estimate_value;
        if (is_string($estimateValue)) {
            $estimateValue = preg_replace('/[^0-9]/', '', $estimateValue);
        }
        $pipeline->estimate_value = $estimateValue ?: null;
        
        $pipeline->suggested_product = $request->suggested_product;
        $pipeline->alamat_proyek = $request->alamat_proyek;
        $pipeline->estimate_const_start = $request->estimate_const_start;
        $pipeline->estimate_const_end = $request->estimate_const_end;
        $pipeline->due_date_proyek = $request->due_date_proyek;
        $pipeline->catatan = $request->catatan;
        $pipeline->luas_proyek = $request->luas_proyek;
        $pipeline->diskon = $request->diskon ?? 0;
        $pipeline->user_update = Auth::id();
        $pipeline->save();
        
        // Update items - hapus dulu semua, lalu tambah baru
        // MstPipelineItems::where('pipeline_id', $pipeline->pipeline_id)->delete();
        
        // if ($request->has('items') && is_array($request->items)) {
        //     foreach ($request->items as $item) {
        //         $pipelineItem = new MstPipelineItems();
        //         $pipelineItem->pipeline_id = $pipeline->pipeline_id;
        //         $pipelineItem->product_id = $item['product_id'];
        //         $pipelineItem->kode_produk = $item['kode_produk'] ?? null;
        //         $pipelineItem->nama_produk = $item['nama_produk'] ?? null;
        //         $pipelineItem->unit = $item['unit_name'] ?? null;
        //         $pipelineItem->kategori = $item['category_name'] ?? null;
        //         $pipelineItem->qty = $item['qty'];
        //         $pipelineItem->harga = $item['harga'];
        //         $pipelineItem->diskon_persen = $item['diskon_persen'] ?? 0;
        //         $pipelineItem->diskon_nominal = $item['diskon_nominal'] ?? 0;
        //         $pipelineItem->jumlah = $item['jumlah'] ?? ($item['qty'] * $item['harga']);
        //         $pipelineItem->save();
        //     }
        // }
        
        MstPipelineSh::where('pipeline_id', $pipeline->pipeline_id)->delete();

if ($request->has('stakeholders') && is_array($request->stakeholders)) {
    \Log::info('Updating stakeholders', ['data' => $request->stakeholders]);
    
    $stakeholdersSaved = 0;
    
    // Loop berdasarkan role (owner, arsitek, kontraktor)
    foreach ($request->stakeholders as $role => $stakeholdersByRole) {
        if (is_array($stakeholdersByRole)) {
            foreach ($stakeholdersByRole as $index => $stakeholderData) {
                // Pastikan stakeholderData adalah array dan memiliki key 'cust_id'
                if (is_array($stakeholderData) && isset($stakeholderData['cust_id'])) {
                    try {
                        $pipelineSh = new MstPipelineSh();
                        $pipelineSh->pipeline_id = $pipeline->pipeline_id;
                        $pipelineSh->cust_id = $stakeholderData['cust_id'];
                        $pipelineSh->save();
                        
                        $stakeholdersSaved++;
                        
                        \Log::debug('Stakeholder updated', [
                            'role' => $role,
                            'index' => $index,
                            'cust_id' => $stakeholderData['cust_id']
                        ]);
                    } catch (\Exception $e) {
                        \Log::error('Failed to save stakeholder', [
                            'role' => $role,
                            'cust_id' => $stakeholderData['cust_id'],
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }
        }
    }
    
    \Log::info('Stakeholders updated', ['total' => $stakeholdersSaved]);
}
        
        // ============ HANDLE DOKUMEN ============
        Log::info('=== DOKUMEN DEBUG ===');
        
        // 1. CEK EXISTING DOCUMENTS
        Log::info('Existing documents from request:', [
            'has_existing' => $request->has('existing_documents'),
            'existing_documents' => $request->input('existing_documents', [])
        ]);
        
        // 2. CEK DELETED DOCUMENTS
        Log::info('Deleted documents from request:', [
            'has_deleted' => $request->has('deleted_documents'),
            'deleted_documents' => $request->input('deleted_documents', [])
        ]);
        
        // 3. CEK NEW DOCUMENTS (FILE)
        Log::info('New documents files:', [
            'has_files' => $request->hasFile('new_documents'),
            'files' => $request->file('new_documents', []),
            'all_files' => $request->allFiles()
        ]);
        
        // Update existing documents (type_doc_id)
        if ($request->has('existing_documents') && is_array($request->existing_documents)) {
    foreach ($request->existing_documents as $docId => $docData) {
        if (isset($docData['id']) && $docData['id']) {
            $doc = MstPipelineDoc::find($docData['id']);
            if ($doc) {
                $doc->type_doc_id = $docData['type_doc_id'];
                $doc->save();
                Log::info('Document updated', ['doc_id' => $doc->pipeline_doc_id]);
            }
        }
    }
}
        
        // Hapus dokumen yang ditandai
       if ($request->has('deleted_documents') && is_array($request->deleted_documents)) {
    foreach ($request->deleted_documents as $docId) {
        $doc = MstPipelineDoc::find($docId);
        if ($doc) {
            if (Storage::disk('public')->exists($doc->upload_document)) {
                Storage::disk('public')->delete($doc->upload_document);
            }
            $doc->delete();
            Log::info('Document deleted', ['doc_id' => $docId]);
        }
    }
}
        
        // Upload dokumen baru
       // 3. Upload new documents
if ($request->has('new_documents') && is_array($request->new_documents)) {
    Log::info('Processing new documents...');
    
    foreach ($request->new_documents as $index => $docData) {
        // Cek apakah ada file yang diupload
        if (isset($docData['file']) && $docData['file'] instanceof \Illuminate\Http\UploadedFile) {
            $file = $docData['file'];
            $typeDocId = $docData['type_doc_id'] ?? null;
              $note = $docData['note'] ?? null; // <-- TAMBAHKAN INI
            
            Log::info('Processing new document', [
                'index' => $index,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'type_doc_id' => $typeDocId,
                 'note' => $note  // <-- LOG NOTE
            ]);
            
            if ($file->isValid()) {
                // Generate nama file
                $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('pipeline_documents', $fileName, 'public');
                
                // Simpan ke database
                $pipelineDoc = new MstPipelineDoc();
                $pipelineDoc->pipeline_id = $pipeline->pipeline_id;
                $pipelineDoc->type_doc_id = $typeDocId;
                 $pipelineDoc->catatan = $note;  // <-- TAMBAHKAN INI
                $pipelineDoc->upload_document = $filePath;
                $pipelineDoc->save();
                
                Log::info('New document saved', [
                    'doc_id' => $pipelineDoc->pipeline_doc_id,
                    'file_path' => $filePath
                ]);
            } else {
                Log::error('File not valid', ['index' => $index]);
            }
        } else {
            Log::error('No file found for new document', ['index' => $index, 'docData' => $docData]);
        }
    }
}
        
        // ============ HANDLE ACTIVITIES ============
        Log::info('=== ACTIVITIES DEBUG ===');
        
        // 1. Hapus activities yang ditandai
        if ($request->has('deleted_activities') && is_array($request->deleted_activities)) {
            foreach ($request->deleted_activities as $activityId) {
                Log::info('Deleting activity:', ['activity_id' => $activityId]);
                
                $activity = MstPipelineAct::find($activityId);
                if ($activity) {
                    $activity->delete();
                    Log::info('Activity deleted successfully', ['activity_id' => $activityId]);
                } else {
                    Log::warning('Activity to delete not found', ['activity_id' => $activityId]);
                }
            }
        }
        
        // 2. Update existing activities
        if ($request->has('activities') && is_array($request->activities)) {
            foreach ($request->activities as $activityData) {
                if (isset($activityData['id']) && !empty($activityData['id'])) {
                    Log::info('Updating existing activity:', $activityData);
                    
                    $activity = MstPipelineAct::find($activityData['id']);
                    if ($activity) {
                        $activity->tanggal_activity = $activityData['tanggal'];
                        $activity->type_visit = $activityData['type_visit_id'];
                        $activity->subject = $activityData['subject'];
                        $activity->result = $activityData['result'] ?? null;
                        $activity->stage = $activityData['stage'] ?? null;
                        $activity->pf = isset($activityData['pf']) ? floatval($activityData['pf']) : null;
                        $activity->user_activity = $activityData['user'] ?? Auth::user()->name;
                        $activity->save();
                        
                        Log::info('Activity updated successfully', ['activity_id' => $activity->id]);
                    } else {
                        Log::warning('Activity not found', ['activity_id' => $activityData['id']]);
                    }
                }
            }
        }
        
        // 3. Add new activities
       if ($request->has('new_activities') && is_array($request->new_activities)) {
    foreach ($request->new_activities as $activityData) {
        Log::info('Adding new activity:', $activityData);
        
        $activity = new MstPipelineAct();
        $activity->partner_id = Auth::user()->partner_id ?? $pipeline->partner_id;
        $activity->pipeline_id = $pipeline->pipeline_id;
        $activity->customer_id = $activityData['cust_id'] ?? null; // <-- TAMBAHKAN INI
        $activity->tanggal_activity = $activityData['tanggal'];
        $activity->type_visit = $activityData['type_visit_id'];
        $activity->subject = $activityData['subject'];
        $activity->result = $activityData['result'] ?? null;
        $activity->stage = $activityData['stage'] ?? null;
        $activity->pf = isset($activityData['pf']) ? floatval($activityData['pf']) : null;
        $activity->user_activity = $activityData['user'] ?? Auth::user()->name;
        $activity->save();
        
        Log::info('New activity saved successfully', [
            'activity_id' => $activity->id,
            'cust_id' => $activity->cust_id  // <-- LOG CUST_ID
        ]);
    }
}
        
        // Hitung ulang total
        $this->calculatePipelineTotals($pipeline);
        
        DB::commit();
        
        Log::info('=== UPDATE PIPELINE SUCCESS ===', [
            'pipeline_id' => $pipeline->pipeline_id,
            'documents_count' => $pipeline->documents()->count(),
            'activities_count' => $pipeline->activities()->count()
        ]);
        
        return redirect()->route('pipeline.show', $pipeline->slug)
            ->with('success', 'Pipeline berhasil diupdate');
        
    } catch (\Exception $e) {
        DB::rollback();
        
        Log::error('=== UPDATE PIPELINE FAILED ===', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return back()->withErrors(['error' => 'Gagal update pipeline: ' . $e->getMessage()])->withInput();
    }
}

    /**
     * Remove the specified pipeline from storage.
     */
    public function destroy($slug)
    {
        try {
            DB::beginTransaction();

            $pipeline = MstPipeline::where('slug', $slug)->firstOrFail();
            
            // Hapus semua relasi (cascade akan otomatis karena foreign key)
            $pipeline->delete();

            DB::commit();

            return redirect()->route('pipeline.index')
                ->with('success', 'Pipeline berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display pipeline documents.
     */
    public function documents($slug)
    {
        $pipeline = MstPipeline::where('slug', $slug)->firstOrFail();
        $documents = MstPipelineDoc::with(['creator'])
            ->where('pipeline_id', $pipeline->pipeline_id)
            ->orderBy('create_at', 'desc')
            ->get();

        return view('pipeline.documents', compact('pipeline', 'documents'));
    }

    /**
     * Upload document for pipeline.
     */
    public function uploadDocument(Request $request, $slug)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:2048',
            'type_doc_id' => 'nullable|integer',
        ]);

        try {
            $pipeline = MstPipeline::where('slug', $slug)->firstOrFail();

            // Upload file
            $path = $request->file('document')->store('pipeline-documents', 'public');

            // Create document record
            MstPipelineDoc::create([
                'pipeline_id' => $pipeline->pipeline_id,
                'type_doc_id' => $request->type_doc_id,
                'upload_document' => $path,
                'user_create' => Auth::id(),
                'create_at' => now(),
            ]);

            return back()->with('success', 'Dokumen berhasil diupload.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal upload dokumen: ' . $e->getMessage());
        }
    }

    /**
     * Delete document.
     */
    public function deleteDocument($docId)
    {
        try {
            $doc = MstPipelineDoc::findOrFail($docId);
            
            // Delete file from storage
            if ($doc->upload_document && \Storage::disk('public')->exists($doc->upload_document)) {
                \Storage::disk('public')->delete($doc->upload_document);
            }
            
            $doc->delete();

            return back()->with('success', 'Dokumen berhasil dihapus.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus dokumen: ' . $e->getMessage());
        }
    }

    /**
     * Add stakeholder to pipeline.
     */
    public function addStakeholder(Request $request, $slug)
    {
        $request->validate([
            'cust_id' => 'required|exists:customers,id',
        ]);

        try {
            $pipeline = MstPipeline::where('slug', $slug)->firstOrFail();

            // Check if already exists
            $exists = MstPipelineSh::where('pipeline_id', $pipeline->pipeline_id)
                ->where('cust_id', $request->cust_id)
                ->exists();

            if ($exists) {
                return back()->with('error', 'Stakeholder sudah terdaftar.');
            }

            MstPipelineSh::create([
                'pipeline_id' => $pipeline->pipeline_id,
                'cust_id' => $request->cust_id,
                'user_create' => Auth::id(),
                'create_at' => now(),
            ]);

            return back()->with('success', 'Stakeholder berhasil ditambahkan.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambah stakeholder: ' . $e->getMessage());
        }
    }

    /**
     * Remove stakeholder from pipeline.
     */
    public function removeStakeholder($shId)
    {
        try {
            $sh = MstPipelineSh::findOrFail($shId);
            $sh->delete();

            return back()->with('success', 'Stakeholder berhasil dihapus.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus stakeholder: ' . $e->getMessage());
        }
    }

    /**
     * Generate report for pipeline.
     */
    public function report($slug)
    {
        $pipeline = MstPipeline::with([
            'customer',
            'wilayah',
            'items.product',
            'stakeholders.customer'
        ])->where('slug', $slug)->firstOrFail();

        // Hitung total dan margin
        $totalHargaJual = $pipeline->total_setelah_diskon ?? 0;
        $totalHpp = 0;
        
        foreach ($pipeline->items as $item) {
            if ($item->product && $item->product->harga_pokok_pembelian) {
                $totalHpp += $item->product->harga_pokok_pembelian * $item->qty;
            }
        }
        
        $totalLabaRugi = $totalHargaJual - $totalHpp;
        $marginPersen = $totalHargaJual > 0 ? round(($totalLabaRugi / $totalHargaJual) * 100, 2) : 0;

        return view('pipeline.report', compact(
            'pipeline', 
            'totalHargaJual', 
            'totalHpp', 
            'totalLabaRugi', 
            'marginPersen'
        ));
    }

/**
 * API: Get accessories for a product
 */

public function getProductAccessories($productId)
{
    try {
        \Log::info('========== GET PRODUCT ACCESSORIES ==========');
        \Log::info('Product ID: ' . $productId);
        
        // Validasi productId
        if (!is_numeric($productId)) {
            \Log::error('Product ID tidak valid: ' . $productId);
            return response()->json([
                'success' => false,
                'message' => 'Product ID tidak valid'
            ], 400);
        }
        
        // Cek apakah model ProductAccessory ada
        if (!class_exists('App\Models\ProductAccessory')) {
            \Log::error('Model ProductAccessory tidak ditemukan');
            return response()->json([
                'success' => false,
                'message' => 'Model ProductAccessory tidak ditemukan'
            ], 500);
        }
        
        // Ambil data accessory dari tabel product_accessories
        \Log::info('Querying product_accessories with product_id: ' . $productId);
        
        $accessories = \App\Models\ProductAccessory::where('product_id', $productId)->get();
        
        \Log::info('Found ' . $accessories->count() . ' accessory records');
        
        if ($accessories->isEmpty()) {
            \Log::info('No accessories found for product ID: ' . $productId);
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => 'Tidak ada aksesoris untuk produk ini'
            ]);
        }
        
        // Ambil accessory_ids
        $accessoryIds = $accessories->pluck('accessory_id')->toArray();
        \Log::info('Accessory IDs: ' . json_encode($accessoryIds));
        
        if (empty($accessoryIds)) {
            \Log::warning('Accessory IDs array is empty');
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => 'Tidak ada accessory IDs'
            ]);
        }
        
        // Ambil data produk - ambil SEMUA kolom yang diperlukan
        \Log::info('Querying products with IDs: ' . json_encode($accessoryIds));
        
       $products = \App\Models\Product::with(['unitData', 'category']) // Tambahkan relasi kategori
            ->whereIn('id', $accessoryIds)
            ->select(
                'id', 
                'kode_produk', 
                'nama_produk', 
                'tipe_produk', 
                'harga_price_list', 
                'kategori_id',
                'unit_id'  // Penting: ambil unit_id untuk relasi
            )
            ->get();
        
        \Log::info('Found ' . $products->count() . ' products');
        
        if ($products->isEmpty()) {
            \Log::warning('No products found for accessory IDs');
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => 'Produk aksesoris tidak ditemukan'
            ]);
        }
        
        // Format data untuk response
        $formattedAccessories = [];
        foreach ($products as $product) {
            // Gunakan harga_price_list jika ada dan tidak 0, fallback ke harga
            $harga = 0;
            if (!empty($product->harga_price_list) && $product->harga_price_list > 0) {
                $harga = $product->harga_price_list;
            } elseif (!empty($product->harga) && $product->harga > 0) {
                $harga = $product->harga;
            }
            
            // Ambil unit_name dari relasi unitData
            $unitName = '-';
            if ($product->unitData) {
                $unitName = $product->unitData->unit_name;
            }

            // Ambil category_name dari relasi kategori
            $categoryName = '-';
            if ($product->category) {
                $categoryName = $product->category->category_name; // field category_name
            }
            
            \Log::info('Processing product: ' . $product->id . ' - ' . $product->nama_produk . 
                       ' - Harga: ' . $harga . ' - Unit: ' . $unitName . 
                       ' - Tipe: ' . $product->tipe_produk);
            
            $formattedAccessories[] = [
                'id' => $product->id,
                'kode_produk' => $product->kode_produk,
                'nama_produk' => $product->nama_produk,
                'tipe_produk' => $product->tipe_produk,
                'harga' => $harga,
                'kategori' => $categoryName, // SEKARANG BERISI NAMA KATEGORI
                'unit' => $unitName,
                'qty' => 1
            ];
        }
        
        \Log::info('Successfully formatted ' . count($formattedAccessories) . ' accessories');
        \Log::info('========== END GET PRODUCT ACCESSORIES ==========');
        
        return response()->json([
            'success' => true,
            'data' => $formattedAccessories,
            'message' => 'Data aksesoris berhasil diambil'
        ]);
        
    } catch (\Exception $e) {
        \Log::error('========== ERROR IN GET PRODUCT ACCESSORIES ==========');
        \Log::error('Error message: ' . $e->getMessage());
        \Log::error('Error file: ' . $e->getFile());
        \Log::error('Error line: ' . $e->getLine());
        \Log::error('Error trace: ' . $e->getTraceAsString());
        \Log::error('========== END ERROR ==========');
        
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data aksesoris: ' . $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ], 500);
    }
}


/**
 * API: Get single product details
 */
public function getProduct($productId)
{
    try {
        \Log::info('Getting product details for ID: ' . $productId);
        
        $product = \App\Models\Product::with(['unitData', 'category']) // Tambahkan relasi kategori
            ->select(
                'id', 
                'kode_produk', 
                'nama_produk', 
                'tipe_produk', 
                'harga_price_list', 
                'unit_id',
                'kategori_id'  // Penting: ambil kategori_id untuk relasi
            )
            ->find($productId);
        
        if (!$product) {
            \Log::warning('Product not found: ' . $productId);
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
        
        // Gunakan harga_price_list jika ada dan tidak 0, fallback ke harga
        $harga = 0;
        if (!empty($product->harga_price_list) && $product->harga_price_list > 0) {
            $harga = $product->harga_price_list;
        } elseif (!empty($product->harga) && $product->harga > 0) {
            $harga = $product->harga;
        }
        
        // Ambil unit_name dari relasi unitData
        $unitName = '-';
        if ($product->unitData) {
            $unitName = $product->unitData->unit_name;
        }
        
       // Ambil category_name dari relasi kategori
        $categoryName = '-';
        if ($product->category) {
            $categoryName = $product->category->category_name; // field category_name di tabel categories
        }
        
        \Log::info('Product found: ' . $product->nama_produk . ' - Kategori: ' . $categoryName);
        
        $productData = [
            'id' => $product->id,
            'kode_produk' => $product->kode_produk,
            'nama_produk' => $product->nama_produk,
            'tipe_produk' => $product->tipe_produk,
            'harga' => $harga,
            'kategori' => $categoryName, // SEKARANG BERISI NAMA KATEGORI
            'unit' => $unitName
        ];
        
        return response()->json([
            'success' => true,
            'data' => $productData
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error in getProduct: ' . $e->getMessage());
        \Log::error('Error trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data produk: ' . $e->getMessage()
        ], 500);
    }
}
    
    /**
     * API: Search products for modal
     */
    public function searchProducts(Request $request)
    {
        try {
            $search = $request->get('search', '');
            $type = $request->get('type', '');
            
            $query = Product::select('id', 'kode_produk', 'nama_produk', 'tipe_produk', 'unit', 'harga_price_list', 'kategori');
            
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('kode_produk', 'like', "%{$search}%")
                      ->orWhere('nama_produk', 'like', "%{$search}%");
                });
            }
            
            if ($type) {
                $query->where('tipe_produk', $type);
            }
            
            $products = $query->orderBy('kode_produk')->limit(50)->get();
            
            return response()->json([
                'success' => true,
                'data' => $products
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mencari produk: ' . $e->getMessage()
            ], 500);
        }
    }



    // CREATE FROM REGISTER
    /**
 * Show the form for creating a new pipeline from project register.
 */
public function createFromProject(Request $request)
{
    // Ambil data dari parameter
    $customerId = $request->customer_id;
    $projectId = $request->project_id;
    
    // Validasi akses: pastikan customer ini milik partner yang login
    $user = Auth::user();
    $partnerId = $user->partner_id;
    
    $customer = Customer::where('id', $customerId)
        ->where('partner_id', $partnerId)
        ->firstOrFail();
    
    // Ambil data project dengan semua field yang diperlukan
    $project = ProjectRegister::with(['wilayah', 'stakeholders', 'bci', 'documents',  'stakeholders.customer.customerType'])
        ->findOrFail($projectId);
    
    // AMBIL STAKEHOLDER DARI PROJECT
    $projectStakeholders = $project->stakeholders;
    
    // Generate pipeline code
    $pipeline_code = $this->generatePipelineCode();

     $visitTypes = VisitType::orderBy('id', 'asc')->get();
    
    // Data untuk dropdown
    $customers = Customer::where('partner_id', $partnerId)
        ->orderBy('company_name')
        ->get();
    
    $wilayah = WilayahIndo::whereRaw('LENGTH(id) = 5')
        ->orderBy('nama')
        ->get();
    
    $bciList = MstBci::orderBy('bci_stage', 'asc')->get();
    
    $documentTypes = MasterTypeDoc::orderBy('nama', 'asc')->get();

    $projectDocuments = $project->documents; // atau $project->projectDocuments

// Atau kalau gak pake relasi, bisa manual:
$projectDocuments = DB::table('mst_projectreg_doc')
    ->where('projectreg_id', $projectId)
    ->get();

    
   $products = Product::with(['unitData', 'category']) // Tambahkan relasi kategori
    ->orderBy('nama_produk')
    ->get()
    ->map(function($product) {
        $product->unit_name = $product->unitData ? $product->unitData->unit_name : '-';
        $product->category_name = $product->kategori ? $product->kategori->name : '-'; // Ambil nama kategori
        return $product;
    });
    
    // Kirim data ke view
    return view('pipeline.create-from-project', compact(
        'customers',
        'wilayah',
        'products',
        'pipeline_code',
        'bciList',
        'documentTypes',
        'customer',
        'project',
         'visitTypes', // Tambahkan ini
        'projectStakeholders' // <-- INI YANG DIKIRIM
    ));
}
public function storeGenerate(Request $request)
{
    // dd($request->all()); // Cara yang benar

    // Ambil user yang sedang login
    $user = Auth::user();
    $partnerId = $user->partner_id; // Ambil partner_id dari user
    
    // CEK ITEMS DARI JSON DULU
    if ($request->items_json) {
        $itemsFromJson = json_decode($request->items_json, true);
        Log::info('Items dari JSON:', ['count' => count($itemsFromJson)]);
        
        // Gabungkan ke request agar validasi bisa jalan
        $request->merge(['items' => $itemsFromJson]);
    }

      // ============ TAMBAHKAN INI: CEK ACTIVITIES DARI JSON ============
    if ($request->activities_json) {
        $activitiesFromJson = json_decode($request->activities_json, true);
        Log::info('Activities dari JSON:', ['count' => count($activitiesFromJson)]);
        
        // Gabungkan ke request agar validasi bisa jalan
        $request->merge(['activities' => $activitiesFromJson]);
    }

    Log::info('=== ALL REQUEST DATA ===');
    Log::info($request->all());
    
    Log::info('=== RAW POST DATA ===');
    Log::info(file_get_contents('php://input'));
    
    Log::info('=== ITEMS SPECIFIC ===');
    Log::info('Has items? ' . ($request->has('items') ? 'YES' : 'NO'));
    Log::info('Items count: ' . count($request->input('items', [])));
    
    // Tampilkan 2 item pertama kalo ada
    $items = $request->input('items', []);
    foreach(array_slice($items, 0, 2) as $key => $item) {
        Log::info("Item $key:", $item);
    }

       // ============ TAMBAHKAN LOG UNTUK ACTIVITIES ============
    Log::info('=== ACTIVITIES SPECIFIC ===');
    Log::info('Has activities? ' . ($request->has('activities') ? 'YES' : 'NO'));
    Log::info('Activities count: ' . count($request->input('activities', [])));
    
    // Tampilkan 2 activity pertama kalo ada
    $activities = $request->input('activities', []);
    foreach(array_slice($activities, 0, 2) as $key => $activity) {
        Log::info("Activity $key:", $activity);
    }
    
    // Log: awal proses
    Log::info('=== STORE GENERATE PIPELINE STARTED ===', [
        'user_id' => Auth::id(),
        'project_id' => $request->project_id,
        'customer_id' => $request->customer_id ?? 'tidak ada'
    ]);

    // Validasi data
    try {
        $validated = $request->validate([
            'pipeline_name' => 'required|string|max:255',
            'pipeline_code' => 'required|string|unique:mst_pipeline,pipeline_code',
            'status' => 'required|in:op,new',
            'projectreg_name' => 'nullable|string',
            'projectreg_number' => 'nullable|string',
            'projectreg_type' => 'nullable|string',
            'kode_wilayah_id' => 'nullable|exists:wilayah_indo,id',
            'collaboration' => 'nullable|in:Y,N',
            'bci_id' => 'nullable|exists:mst_bci,id',
            'bci_id_manual' => 'nullable|string',
            'estimate_value' => 'nullable|numeric',
            'suggested_product' => 'nullable|string',
            'estimate_const_start' => 'nullable|date',
            'estimate_const_end' => 'nullable|date|after_or_equal:estimate_const_start',
            'catatan' => 'nullable|string',
            'project_id' => 'required|exists:mst_projectreg,id',
            'diskon' => 'nullable|numeric|min:0',
            'items' => 'nullable|array',
            'items.*.product_id' => 'required_with:items|exists:products,id',
            'items.*.qty' => 'required_with:items|numeric|min:1',
            'items.*.harga' => 'required_with:items|numeric|min:0',
            'items.*.diskon_persen' => 'nullable|numeric|min:0|max:100',
            'items.*.diskon_nominal' => 'nullable|numeric|min:0',
            'items.*.jumlah' => 'nullable|numeric',
            'stakeholders' => 'nullable|array',
            'stakeholders.*.cust_id' => 'required_with:stakeholders|exists:customers,id',
            'project_documents' => 'nullable|array',
            'project_documents.*.id' => 'required_with:project_documents|exists:mst_projectreg_doc,id',
            'exclude_project_documents' => 'nullable|array',
            'exclude_project_documents.*' => 'exists:mst_projectreg_doc,id',
            // ============ TAMBAHKAN VALIDASI ACTIVITIES ============
            'activities' => 'nullable|array',
            'activities.*.tanggal' => 'required|date',
            'activities.*.type_visit_id' => 'required|exists:visit_type,id',
            'activities.*.subject' => 'required|string|max:50',
            'activities.*.result' => 'nullable|string',
            'activities.*.stage' => 'nullable|in:op,win,lose',
            'activities.*.pf' => 'nullable|numeric|min:0|max:100',
            'activities.*.user' => 'nullable|string|max:100',
        ]);
        
        Log::info('Validasi berhasil', ['data' => $validated]);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('Validasi gagal', [
            'errors' => $e->errors(),
            'input' => $request->all()
        ]);
        throw $e;
    }

    // Begin transaction
    DB::beginTransaction();
    
    try {
        // 1. Simpan data pipeline
        Log::info('Menyimpan pipeline...');
        
        $pipeline = new MstPipeline();
        $pipeline->pipeline_name = $request->pipeline_name;
        $pipeline->pipeline_code = $request->pipeline_code;
        $pipeline->slug = Str::slug($request->pipeline_name . '-' . Str::random(5));
        $pipeline->pipeline_status = $request->status;
        $pipeline->cust_id = $request->customer_id;
        $pipeline->projectreg_name = $request->projectreg_name;
        $pipeline->projectreg_type = $request->projectreg_type;
        $pipeline->kode_wilayah_id = $request->kode_wilayah_id;
        $pipeline->collaboration = $request->collaboration;
        $pipeline->bci_stage_id = $request->bci_id;
        $pipeline->bci_id = $request->bci_id_manual;
        $pipeline->estimate_value = $request->estimate_value ? str_replace(['Rp', ' ', '.'], '', $request->estimate_value) : null;
        $pipeline->suggested_product = $request->suggested_product;
        $pipeline->alamat_proyek = $request->alamat_proyek;
        $pipeline->estimate_const_start = $request->estimate_const_start;
        $pipeline->estimate_const_end = $request->estimate_const_end;
        $pipeline->catatan = $request->catatan;
        $pipeline->diskon = $request->diskon ?? 0;
        $pipeline->ppn_persen = 0; // akan diupdate nanti
        $pipeline->total_setelah_diskon = 0; // akan diupdate nanti
        $pipeline->projectreg_id = $request->project_id;
        $pipeline->user_create = Auth::id();
        $pipeline->partner_id = $partnerId;
        $pipeline->save();
        
        // ✅ AMBIL ID PAKAI getKey() (PALING AMAN)
        $pipelineId = $pipeline->getKey();
        Log::info('Pipeline tersimpan', ['pipeline_id' => $pipelineId]);

        // 2. Simpan items
        if ($request->has('items') && is_array($request->items)) {
            $itemCount = 0;
            foreach ($request->items as $index => $item) {
                try {
                    $pipelineItem = new MstPipelineItems();
                    $pipelineItem->pipeline_id = $pipelineId;
                    $pipelineItem->product_id = $item['product_id'];
                    $pipelineItem->kode_produk = $item['kode_produk'] ?? null;
                    $pipelineItem->nama_produk = $item['nama_produk'] ?? null;
                    $pipelineItem->unit = $item['unit_name'] ?? null;
                    $pipelineItem->kategori = $item['category_name'] ?? null;
                    $pipelineItem->qty = $item['qty'];
                    $pipelineItem->harga = $item['harga'];
                    $pipelineItem->diskon_persen = $item['diskon_persen'] ?? 0;
                    $pipelineItem->diskon_nominal = $item['diskon_nominal'] ?? 0;
                    $pipelineItem->jumlah = $item['jumlah'] ?? ($item['qty'] * $item['harga']);
                    $pipelineItem->save();
                    $itemCount++;
                } catch (\Exception $e) {
                    Log::error('Gagal simpan item ke-' . $index, [
                        'item' => $item,
                        'error' => $e->getMessage()
                    ]);
                    throw $e;
                }
            }
            Log::info("Berhasil simpan {$itemCount} items");
        } else {
            Log::info('Tidak ada items yang disimpan');
        }

        // 3. Simpan stakeholders
        if ($request->has('stakeholders') && is_array($request->stakeholders)) {
            $shCount = 0;
            foreach ($request->stakeholders as $index => $stakeholder) {
                try {
                    $pipelineStakeholder = new MstPipelineSh();
                    $pipelineStakeholder->pipeline_id = $pipelineId;
                    $pipelineStakeholder->cust_id = $stakeholder['cust_id'];
                    $pipelineStakeholder->save();
                    $shCount++;
                } catch (\Exception $e) {
                    Log::error('Gagal simpan stakeholder ke-' . $index, [
                        'stakeholder' => $stakeholder,
                        'error' => $e->getMessage()
                    ]);
                    throw $e;
                }
            }
            Log::info("Berhasil simpan {$shCount} stakeholders");
        } else {
            Log::info('Tidak ada stakeholders yang disimpan');
        }

        // 4. Copy dokumen dari project (kecuali yang di-exclude)
        $excludedDocs = $request->exclude_project_documents ?? [];
        Log::info('Excluded documents', ['count' => count($excludedDocs), 'ids' => $excludedDocs]);
        
        if ($request->has('project_documents') && is_array($request->project_documents)) {
            $docCount = 0;
            foreach ($request->project_documents as $index => $docData) {
                if (in_array($docData['id'], $excludedDocs)) {
                    Log::info('Dokumen di-exclude', ['doc_id' => $docData['id']]);
                    continue;
                }
                
                try {
                    $sourceDoc = ProjectRegisterDocument::find($docData['id']);
                    
                    if ($sourceDoc) {
                        $sourcePath = $sourceDoc->upload_document;
                        $pathInfo = pathinfo($sourcePath);
                        $newFileName = 'pipeline_' . $pipelineId . '_' . time() . '_' . $pathInfo['basename'];
                        $newPath = 'pipeline_documents/' . $newFileName;
                        
                        if (Storage::exists($sourcePath)) {
                            Storage::copy($sourcePath, $newPath);
                            Log::info('File berhasil dicopy', [
                                'from' => $sourcePath,
                                'to' => $newPath
                            ]);
                        } else {
                            Log::warning('File source tidak ditemukan', ['path' => $sourcePath]);
                        }
                        
                        $pipelineDoc = new MstPipelineDoc();
                        $pipelineDoc->pipeline_id = $pipelineId;
                        $pipelineDoc->type_doc_id = $docData['type_doc_id'];
                        $pipelineDoc->upload_document = $newPath;
                        $pipelineDoc->save();
                        
                        $docCount++;
                        Log::info('Dokumen project berhasil disalin', ['doc_id' => $docData['id']]);
                    } else {
                        Log::warning('Source document tidak ditemukan', ['doc_id' => $docData['id']]);
                    }
                } catch (\Exception $e) {
                    Log::error('Gagal copy dokumen ke-' . $index, [
                        'doc_data' => $docData,
                        'error' => $e->getMessage()
                    ]);
                    throw $e;
                }
            }
            Log::info("Berhasil copy {$docCount} dokumen dari project");
        }

        // 5. Upload dokumen baru jika ada
        if ($request->hasFile('documents')) {
            $uploadCount = 0;
            foreach ($request->file('documents') as $key => $file) {
                try {
                    $docTypeId = $request->input("documents.{$key}.type_doc_id");
                    
                    if ($file && $file->isValid()) {
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $filePath = $file->storeAs('pipeline_documents', $fileName, 'public');
                        
                        $pipelineDoc = new MstPipelineDoc();
                        $pipelineDoc->pipeline_id = $pipelineId;
                        $pipelineDoc->type_doc_id = $docTypeId;
                        $pipelineDoc->upload_document = $filePath;
                        $pipelineDoc->source = 'upload';
                        $pipelineDoc->save();
                        
                        $uploadCount++;
                        Log::info('File baru berhasil diupload', ['file' => $fileName]);
                    }
                } catch (\Exception $e) {
                    Log::error('Gagal upload file', [
                        'key' => $key,
                        'error' => $e->getMessage()
                    ]);
                    throw $e;
                }
            }
            Log::info("Berhasil upload {$uploadCount} file baru");
        }

        // ============ 6. TAMBAHKAN: SIMPAN ACTIVITIES ============
        if ($request->has('activities') && is_array($request->activities) && count($request->activities) > 0) {
            Log::info('Processing activities', ['count' => count($request->activities)]);
            
            $activityCount = 0;
            foreach ($request->activities as $index => $activityData) {
                try {
                    // Validasi data activity sebelum insert
                    Log::debug('Processing activity', [
                        'index' => $index,
                        'tanggal' => $activityData['tanggal'] ?? null,
                        'type_visit_id' => $activityData['type_visit_id'] ?? null,
                        'subject' => $activityData['subject'] ?? null,
                        'stage' => $activityData['stage'] ?? null,
                        'pf' => $activityData['pf'] ?? null,
                        'user' => $activityData['user'] ?? null
                    ]);
                    
                    // Pastikan data yang diperlukan ada
                    if (empty($activityData['tanggal'])) {
                        throw new \Exception("Tanggal activity tidak boleh kosong pada index {$index}");
                    }
                    
                    if (empty($activityData['type_visit_id'])) {
                        throw new \Exception("Type visit ID tidak boleh kosong pada index {$index}");
                    }
                    
                    if (empty($activityData['subject'])) {
                        throw new \Exception("Subject activity tidak boleh kosong pada index {$index}");
                    }
                    
                    // Create activity record
                    $activity = new MstPipelineAct();
                    $activity->partner_id = $partnerId;
                    $activity->pipeline_id = $pipelineId;
                    $activity->tanggal_activity = $activityData['tanggal'];
                    $activity->type_visit = $activityData['type_visit_id'];
                    $activity->subject = $activityData['subject'];
                    $activity->result = $activityData['result'] ?? null;
                    $activity->stage = $activityData['stage'] ?? null;
                    $activity->pf = isset($activityData['pf']) ? floatval($activityData['pf']) : null;
                    $activity->user_activity = !empty($activityData['user']) 
                        ? $activityData['user'] 
                        : Auth::user()->name;
                    $activity->save();

                      $updatePipeline = [];
        
        if (!empty($activityData['stage'])) {
            $updatePipeline['pipeline_stage'] = $activityData['stage'];
        }
        if (!empty($activityData['pf'])) {
            $updatePipeline['pipeline_pf'] = $activityData['pf'];
        }
        
        if (!empty($updatePipeline)) {
            MstPipeline::where('pipeline_id', $pipeline->pipeline_id)->update($updatePipeline);
            \Log::info('Pipeline updated from activity', [
                'pipeline_id' => $pipeline->pipeline_id,
                'pipeline_stage' => $updatePipeline['pipeline_stage'] ?? null,
                'pipeline_pf' => $updatePipeline['pipeline_pf'] ?? null,
            ]);
        }
                    
                    $activityCount++;
                    
                    Log::debug('Activity saved successfully', [
                        'index' => $index,
                        'activity_id' => $activity->id,
                        'pipeline_id' => $pipelineId,
                        'tanggal' => $activity->tanggal_activity,
                        'user_activity' => $activity->user_activity
                    ]);
                    
                } catch (\Exception $e) {
                    Log::error('Failed to save activity', [
                        'index' => $index,
                        'activity_data' => $activityData ?? null,
                        'error' => $e->getMessage(),
                        'error_file' => $e->getFile(),
                        'error_line' => $e->getLine()
                    ]);
                    throw $e;
                }
            }
            Log::info("Berhasil simpan {$activityCount} activities");
        } else {
            Log::info('Tidak ada activities yang disimpan');
        }

        // 7. Hitung total dan ppn
        try {
            $this->calculatePipelineTotals($pipeline);
            Log::info('Perhitungan total berhasil', [
                'subtotal' => $pipeline->items()->sum('jumlah'),
                'diskon' => $pipeline->diskon,
                'ppn' => $pipeline->ppn_persen,
                'total' => $pipeline->total_setelah_diskon
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal hitung total', ['error' => $e->getMessage()]);
            throw $e;
        }

        DB::commit();
        
        Log::info('=== STORE GENERATE PIPELINE SUCCESS ===', [
            'pipeline_id' => $pipelineId,
            'pipeline_code' => $pipeline->pipeline_code,
            'activities_count' => $activityCount ?? 0
        ]);

        return redirect()->route('partnership.pipeline.show', $pipeline->slug)
            ->with('success', 'Pipeline berhasil dibuat dari project!');

    } catch (\Exception $e) {
        DB::rollback();
        
        Log::error('=== STORE GENERATE PIPELINE FAILED ===', [
            'error_message' => $e->getMessage(),
            'error_file' => $e->getFile(),
            'error_line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
            'request_data' => $request->except(['_token'])
        ]);
        
        return back()->withErrors(['error' => 'Gagal menyimpan pipeline: ' . $e->getMessage()])->withInput();
    }
}
/**
 * Hitung total dan ppn pipeline
 */
private function calculatePipelineTotals($pipeline)
{
    // DEBUG 1: Cek pipeline_id
    $pid = $pipeline->pipeline_id;
    Log::info('CALCULATE TOTALS', ['pipeline_id' => $pid]);
    
    // DEBUG 2: Cek pake query builder
    $subtotal = DB::table('mst_pipeline_items')
                ->where('pipeline_id', $pid)
                ->sum('jumlah');
    
    Log::info('Subtotal dari DB:', ['subtotal' => $subtotal]);
    
    // DEBUG 3: Cek pake relasi
    $relasiSum = $pipeline->items()->sum('jumlah');
    Log::info('Subtotal dari relasi:', ['sum' => $relasiSum]);
    
    // DEBUG 4: Cek jumlah items
    $count = $pipeline->items()->count();
    Log::info('Jumlah items:', ['count' => $count]);
    
    // Hitung pake yang bener (DB::table)
    $diskon = $pipeline->diskon ?? 0;
    $afterDiscount = $subtotal - $diskon;
    $ppn = $afterDiscount * 0.11;
    $total = $afterDiscount + $ppn;
    
        $pipeline->subtotal = $subtotal;
    $pipeline->ppn_persen = $ppn;
    $pipeline->total_setelah_diskon = $afterDiscount;
    $pipeline->jumlah = $total;
    $pipeline->save();
    
    return $pipeline;
}
  public function getPartnersBySbu($sbuId)
    {
        $partners = Partner::where('sbu_koordinator_id', $sbuId)
            ->where('status_partner', 'aktif')
            ->orderBy('nama_perusahaan', 'asc')
            ->get(['id', 'nama_perusahaan', 'kode_partner']);
        
        return response()->json($partners);
    }

    public function getCustomersByPartner($partnerId)
{
    $customers = Customer::with('customerType')
        ->where('partner_id', $partnerId)
        ->orderBy('company_name')
        ->get(['id', 'company_name', 'customer_type_id']);
    
    return response()->json($customers);
}


    public function generatePipelineCodeAjax(Request $request)
{
    $user = Auth::user();
    $partnerId = $request->get('partner_id');
    
    if ($user->hasRole('admin_pusat') && $partnerId) {
        // Admin pusat: panggil fungsi khusus admin
        $pipelineCode = $this->generatePipelineCodeForAdmin($partnerId);
    } else {
        // Partner: panggil fungsi yang sudah ada
        $pipelineCode = $this->generatePipelineCode();
    }
    
    return response()->json(['pipeline_code' => $pipelineCode]);
}
public function checkPartnerByWilayah($kodeWilayah)
{
    try {
        // Cari partner yang memiliki kode_partner dengan prefix kode wilayah
        // Contoh: kode_wilayah = 11.01, maka cari partner dengan kode_partner LIKE '11.01%'
        $partners = Partner::where('kode_partner', 'LIKE', $kodeWilayah . '%')
            ->where('status_partner', 'aktif')
            ->orderBy('nama_perusahaan', 'asc')
            ->get(['id', 'nama_perusahaan', 'kode_partner']);
        
        if ($partners->count() > 0) {
            return response()->json([
                'exists' => true,
                'partners' => $partners
            ]);
        } else {
            return response()->json([
                'exists' => false,
                'partners' => []
            ]);
        }
        
    } catch (\Exception $e) {
        \Log::error('Error checking partner by wilayah: ' . $e->getMessage());
        return response()->json([
            'exists' => false,
            'error' => $e->getMessage()
        ], 500);
    }
}
public function getStakeholdersByPartner($partnerId)
{
    try {
        // Ambil customer berdasarkan partner_id
        $stakeholders = Customer::with(['customerType', 'partner'])
            ->where('partner_id', $partnerId)
            ->orderBy('company_name', 'asc')
            ->get()
            ->map(function($customer) {
                // Ambil 5 digit pertama dari kode_partner (kabupaten/kota)
                $kodeKabupaten = substr($customer->partner->kode_partner, 0, 5);
                
                // Ambil 2 digit pertama dari kode_partner (provinsi)
                $kodeProvinsi = substr($customer->partner->kode_partner, 0, 2);
                
                // Cari nama kabupaten/kota
                $kabupaten = WilayahIndo::where('id', $kodeKabupaten)->first();
                $namaKabupaten = $kabupaten ? $kabupaten->nama : $kodeKabupaten;
                
                // Cari nama provinsi
                $provinsi = WilayahIndo::where('id', $kodeProvinsi)
                    ->where('tipe', 'provinsi')
                    ->first();
                $namaProvinsi = $provinsi ? $provinsi->nama : $kodeProvinsi;
                
                return [
                    'id' => $customer->id,
                    'nama_perusahaan' => $customer->company_name ?? $customer->customer_name ?? '-',
                    'pic' => $customer->pic_name ?? $customer->customer_name ?? '-',
                    'type' => $customer->customerType->name ?? '-',
                    'kelompok' => $customer->customerType->kelompok ?? '-',
                    'partner' => $customer->partner->nama_perusahaan ?? '-',
                    'sbu' => $customer->partner->sbuKoordinator->nama_sbu ?? '-',
                    'wilayah' => $kodeKabupaten . ' - ' . $namaKabupaten . ', ' . $namaProvinsi
                    // Hasil: 61.71 - Kota Pontianak, Kalimantan Barat
                ];
            });
        
        return response()->json($stakeholders);
        
    } catch (\Exception $e) {
        \Log::error('Error loading stakeholders: ' . $e->getMessage());
        return response()->json([], 500);
    }
}

public function filter(Request $request)
{
    $user = auth()->user();
    $isAdminPusat = $user->hasRole('admin_pusat');
    $isSbu = $user->hasRole('sbu_koordinator');
    
    $query = MstPipeline::with(['customer','wilayah', 'projectRegister','items.product',  'customer.customerType']);
    
    // Filter berdasarkan role (sama seperti di index)
    if ($isAdminPusat) {
        // Admin pusat: lihat semua
    } elseif ($isSbu) {
        $sbuId = $user->sbu_id ?? $user->id;
        $partnerIds = Partner::where('sbu_koordinator_id', $sbuId)->pluck('id')->toArray();
        
        if (!empty($partnerIds)) {
            $query->whereIn('partner_id', $partnerIds);
        } else {
            $query->whereRaw('1 = 0');
        }
    } else {
        $partnerId = $user->partner_id ?? $user->id;
        $query->where('partner_id', $partnerId);
    }
if ($request->filled('so_status')) {
    $query->whereHas('salesOrders', function($q) use ($request) {
        $q->where('status', $request->so_status);
    });
}
    
    // Filter dari request
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('pipeline_code', 'iLIKE', "%{$search}%")
              ->orWhere('pipeline_name', 'iLIKE', "%{$search}%");
        });
    }
    
    if ($request->filled('status')) {
        $query->where('pipeline_status', $request->status);
    }
    
    if ($request->filled('collaboration')) {
        $query->where('collaboration', $request->collaboration);
    }
    
    if ($request->filled('wilayah')) {
        $query->where('kode_wilayah_id', $request->wilayah);
    }
    if ($request->filled('date_from')) {
    $query->whereDate('due_date_proyek', '>=', $request->date_from);
}
if ($request->filled('date_to')) {
    $query->whereDate('due_date_proyek', '<=', $request->date_to);
}
if ($request->filled('product_id')) {
    $query->whereHas('items.product', function($q) use ($request) {
        $q->where('id', $request->product_id)
          ->where('tipe_produk', 'main');
    });
}
if ($request->filled('product_name')) {
    $productName = strtolower($request->product_name); // Ubah ke lowercase
    $query->whereHas('items.product', function($q) use ($productName) {
        $q->where(function($sub) use ($productName) {
            // Gunakan LOWER() untuk case insensitive
            $sub->whereRaw('LOWER(nama_produk) iLIKE ?', ["%{$productName}%"])
                ->orWhereRaw('LOWER(kode_produk) iLIKE ?', ["%{$productName}%"]);
        })->where(function($type) {
            $type->where('tipe_produk', 'main')
                 ->orWhere('tipe_produk', 'Main');
        });
    });
}
if ($request->filled('stage_percent_from') || $request->filled('stage_percent_to')) {
    $query->whereHas('activities', function($q) use ($request) {
        // Hanya ambil activity TERAKHIR
        $q->whereRaw('mst_pipeline_act.id = (select id from mst_pipeline_act where pipeline_id = mst_pipeline.pipeline_id order by created_at desc limit 1)');
        
        // Join ke mst_pipeline_stage
        $q->join('mst_pipeline_stage', 'mst_pipeline_act.stage', '=', 'mst_pipeline_stage.id');
        
        if ($request->filled('stage_percent_from')) {
            $q->where('mst_pipeline_stage.stage_percent', '>=', $request->stage_percent_from);
        }
        if ($request->filled('stage_percent_to')) {
            $q->where('mst_pipeline_stage.stage_percent', '<=', $request->stage_percent_to);
        }
    });
}
        
        // ============ FILTER PF BERDASARKAN RANGE PERSENTASE ============
       if ($request->filled('pf_percent_from') || $request->filled('pf_percent_to')) {
    $query->whereHas('activities', function($q) use ($request) {
        // Hanya ambil activity TERAKHIR
        $q->whereRaw('mst_pipeline_act.id = (select id from mst_pipeline_act where pipeline_id = mst_pipeline.pipeline_id order by created_at desc limit 1)');
        
        // Join ke tabel PF
        $q->join('mst_pipeline_pf', 'mst_pipeline_act.pf', '=', 'mst_pipeline_pf.id');
        
        if ($request->filled('pf_percent_from')) {
            $q->where('mst_pipeline_pf.pf_percent', '>=', $request->pf_percent_from);
        }
        if ($request->filled('pf_percent_to')) {
            $q->where('mst_pipeline_pf.pf_percent', '<=', $request->pf_percent_to);
        }
    });
}
        if ($request->filled('multi_product_ids')) {
    $productIds = explode(',', $request->multi_product_ids);
    $query->whereHas('items.product', function($q) use ($productIds) {
        $q->whereIn('id', $productIds)
          ->where(function($type) {
              $type->where('tipe_produk', 'main')
                   ->orWhere('tipe_produk', 'Main');
          });
    });
}
if ($request->sumber_pipeline) {
    if ($request->sumber_pipeline == 'ATL') {
        $query->whereNotNull('projectreg_id');
    } elseif ($request->sumber_pipeline == 'Partner') {
        $query->whereNull('projectreg_id');
    }
}
    if ($request->partner_sbu) {
    $query->where('partner_id', $request->partner_sbu);
}
    // ========== PERBAIKAN DI SINI ==========
    if ($isAdminPusat && $request->filled('sbu_id')) {
        // Ambil semua partner yang memiliki sbu_koordinator_id tersebut
        $partnerIds = Partner::where('sbu_koordinator_id', $request->sbu_id)
            ->pluck('id')
            ->toArray();
        
        if (!empty($partnerIds)) {
            $query->whereIn('partner_id', $partnerIds);
        } else {
            $query->whereRaw('1 = 0');
        }
    }
    // =====================================
    
    if ($request->filled('partner_id')) {
        $query->where('partner_id', $request->partner_id);
    }

    // Filter Nama Customer / Perusahaan (dengan batasan role)
if ($request->filled('customer')) {
    $searchCustomer = $request->customer;
    
    $query->where(function($q) use ($searchCustomer, $isAdminPusat, $isSbu, $user) {
        // Cari di customer
        $q->whereHas('customer', function($sub) use ($searchCustomer) {
            $sub->where('customer_name', 'iLIKE', "%{$searchCustomer}%")
                ->orWhere('customer_name', 'iLIKE', "%{$searchCustomer}%")
                ->orWhere('company_name', 'iLIKE', "%{$searchCustomer}%");
        })->orWhere('pipeline_name', 'iLIKE', "%{$searchCustomer}%");
    });
}

        // Hitung TOTAL SUMMARY SEBELUM PAGINATION
    $totalPipeline = $query->count();
    $totalNilai = $query->sum('total_setelah_diskon');
    
    $query->orderBy('create_at', 'desc');
    
    $pipelines = $query->paginate(10);
    
    $pipelineCodes = $pipelines->getCollection()->pluck('pipeline_code')->toArray();

// Ambil semua SO yang terkait (kecuali yang status canceled)
$salesOrders = \App\Models\SalesOrder::whereIn('nomor_proyek', $pipelineCodes)
    ->where('status', '!=', 'canceled')
    ->get()
    ->keyBy('nomor_proyek'); // Index by nomor_proyek

// Ambil semua IR yang terkait
$itemRequests = \App\Models\ItemRequest::whereIn('nomor_proyek', $pipelineCodes)
  ->where('status', '!=', 'canceled')
    ->get()
    ->keyBy('nomor_proyek'); // Index by nomor_proyek

   // Transform data (sama seperti di index)
$pipelines->getCollection()->transform(function($pipeline) use ($salesOrders, $itemRequests) {
    $existingSO = $salesOrders->get($pipeline->pipeline_code);
    $existingIR = $itemRequests->get($pipeline->pipeline_code);
    
    // Debug: cek semua items
    \Log::info('Pipeline ID: ' . $pipeline->id);
    \Log::info('Total items: ' . $pipeline->items->count());
    
    foreach($pipeline->items as $item) {
        \Log::info('  Item: ' . $item->nama_produk);
        \Log::info('    product_id: ' . $item->product_id);
        \Log::info('    product relation exists: ' . ($item->product ? 'YES' : 'NO'));
        if($item->product) {
            \Log::info('    tipe_produk from product: ' . ($item->product->tipe_produk ?? 'NULL'));
        } else {
            // Coba cari manual
            $product = \DB::table('mst_product')->where('id', $item->product_id)->first();
            \Log::info('    Manual query product tipe: ' . ($product->tipe_produk ?? 'NULL'));
        }
    }
    
    // Sementara, tampilkan SEMUA produk (tanpa filter tipe)
    $products = $pipeline->items->map(function($item) {
        $satuanTerkecil = $item->product->satuan_terkecil ?? 0;
        $totalLuas = $item->qty * $satuanTerkecil;
        return [
            'id' => $item->id,
            'product_id' => $item->product_id,
            'nama_produk' => $item->nama_produk,
            'tipe_produk' => $item->product->tipe_produk ?? 'no-relation',
            'qty' => $item->qty,
            'satuan_terkecil' => $satuanTerkecil,
            'total_luas' => $totalLuas,
            'jumlah' => $item->jumlah,
            'jumlah_formatted' => 'Rp ' . number_format($item->jumlah, 0, ',', '.'),
        ];
    });
    
    // ============ AMBIL DATA ACTIVITIES TERBARU ============
$latestActivity = null;
$stageData = null;
$pfData = null;
$visitTypeData = null;

// ============ AMBIL DATA ACTIVITIES TERBARU ============
$latestActivity = null;
$stageData = null;
$pfData = null;
$visitTypeData = null;

// Ambil activity terbaru berdasarkan ID (paling akurat)
if ($pipeline->projectreg_id) {
    $latestActivity = MstPipelineAct::where('projectreg_id', $pipeline->projectreg_id)
        ->orderBy('id', 'desc')
        ->first();
} else {
    // PERBAIKAN: panggil ->get() dulu baru ->last()
    $latestActivity = $pipeline->activities()
        ->with('visitType')
        ->get()  // <== INI YANG KURANG
        ->last();
}

// Ambil data stage dari mst_pipeline_stage
if ($latestActivity && $latestActivity->stage) {
    $stageData = MstPipelineStage::find($latestActivity->stage);
}

// Ambil data PF dari mst_pipeline_pf
if ($latestActivity && $latestActivity->pf) {
    $pfData = MstPipelinePF::find($latestActivity->pf);
}

// Ambil data visit type
if ($latestActivity && $latestActivity->type_visit) {
    $visitTypeData = VisitType::find($latestActivity->type_visit);
}

    
    return [
        'id' => $pipeline->id,
        'projectreg_id' => $pipeline->projectreg_id,
        'projectreg_code' => $pipeline->projectRegister->projectreg_code ?? null,
        'pipeline_code' => $pipeline->pipeline_code,
        'pipeline_name' => $pipeline->pipeline_name,
        'estimate_value' => $pipeline->estimate_value,
        'estimate_const_end' => $pipeline->due_date_proyek,
        'customer_type' => (function() use ($pipeline) {
            if (!$pipeline->customer) return '-';
            
            $customerType = \DB::table('customer_types')
                ->where('id', $pipeline->customer->customer_type_id)
                ->first();
            
            return $customerType->name ?? $customerType->type_name ?? '-';
        })(),
        'customer' => $pipeline->customer->name ?? $pipeline->customer->customer_name ?? '-',
        'total_setelah_diskon' => $pipeline->total_setelah_diskon,
        'pipeline_status' => $pipeline->pipeline_status,
        'collaboration' => $pipeline->collaboration,
        'wilayah_nama' => $pipeline->wilayah->nama ?? '-',
        'pipeline_slug' => $pipeline->slug,
        'pipeline_id' => $pipeline->id,
        'products' => $products,
        
        // ============ TAMBAHKAN DATA STAGE DAN PF ============
        'latest_activity' => $latestActivity ? [
            'id' => $latestActivity->id,
            'tanggal_activity' => $latestActivity->tanggal_activity,
            'subject' => $latestActivity->subject,
            'stage_id' => $latestActivity->stage_id,
            'stage_name' => $stageData ? $stageData->stage_name : null,
            'stage_percent' => $stageData ? $stageData->stage_percent : null,
            'pf_id' => $latestActivity->pf_id,
            'pf_name' => $pfData ? $pfData->pf_name : null,
            'pf_percent' => $pfData ? $pfData->pf_percent : null,
             'type_visit_id' => $latestActivity->type_visit,
        'type_visit_name' => $visitTypeData ? $visitTypeData->nama_visit : null,
        ] : null,
        
        // Atau langsung data stage dan PF-nya saja
        'current_stage' => $stageData ? [
            'id' => $stageData->id,
            'name' => $stageData->stage_name,
            'percent' => $stageData->stage_percent
        ] : null,
        
        'current_pf' => $pfData ? [
            'id' => $pfData->id,
            'name' => $pfData->pf_name,
            'percent' => $pfData->pf_percent
        ] : null,

           // 🔥 DATA SO DAN IR
        'existing_so' => $existingSO ? [
            'id' => $existingSO->id,
            'nomor_so' => $existingSO->nomor_so,
            'slug' => $existingSO->slug,
            'status' => $existingSO->status,
        ] : null,
        'existing_ir' => $existingIR ? [
            'id' => $existingIR->id,
            'nomor_ir' => $existingIR->nomor_ir,
            'slug' => $existingIR->slug,
            'status' => $existingIR->status,
        ] : null,
        'has_so' => $existingSO ? true : false,
        'has_ir' => $existingIR ? true : false,
        
        // 🔥 NOMOR YANG AKAN DITAMPILKAN (prioritas IR dulu)
        'doc_number' => $existingIR ? $existingIR->nomor_ir : ($existingSO ? $existingSO->nomor_so : null),

           'last_activity_date' => $latestActivity ? $latestActivity->tanggal_activity : null,
    'last_activity_type' => $visitTypeData ? $visitTypeData->nama_visit : null,
    ];
});
    return response()->json([
        'data' => $pipelines->items(),
        'current_page' => $pipelines->currentPage(),
        'last_page' => $pipelines->lastPage(),
        'per_page' => $pipelines->perPage(),
        'total' => $totalPipeline,        // <-- Kirim total pipeline
        'total_nilai' => $totalNilai,      // <-- Kirim total nilai
        'from' => $pipelines->firstItem(),
        'to' => $pipelines->lastItem(),
    ]);
    return response()->json($pipelines);
}
public function updateCodeAndActivities(Request $request, $slug)
{
    try {
        DB::beginTransaction();
        
        $pipeline = MstPipeline::where('slug', $slug)->firstOrFail();
        
        // 1. UPDATE PIPELINE_CODE
        if ($request->has('pipeline_code') && !empty($request->pipeline_code)) {
            $pipeline->pipeline_code = $request->pipeline_code;
            $pipeline->save();
        }
        
        // 2. UPDATE ACTIVITIES
        // Hapus activities yang ditandai
        if ($request->has('deleted_activities')) {
            MstPipelineAct::whereIn('id', $request->deleted_activities)->delete();
        }
        
        // Update existing activities
        if ($request->has('activities')) {
            foreach ($request->activities as $activityData) {
                if (isset($activityData['id']) && $activityData['id']) {
                    $activity = MstPipelineAct::find($activityData['id']);
                    if ($activity) {
                        $activity->update([
                            'cust_id' => $activityData['cust_id'] ?? $activity->cust_id,
                            'tanggal_activity' => $activityData['tanggal'],
                            'type_visit' => $activityData['type_visit_id'],
                            'subject' => $activityData['subject'],
                            'result' => $activityData['result'] ?? null,
                            'stage' => $activityData['stage'] ?? null,
                            'pf' => $activityData['pf'] ?? null,
                            'user_activity' => $activityData['user'] ?? null,
                        ]);
                    }
                }
            }
        }
        
        // Create new activities
        if ($request->has('new_activities')) {
            foreach ($request->new_activities as $newActivity) {
                MstPipelineAct::create([
                    'pipeline_id' => $pipeline->pipeline_id,
                     'partner_id' => $pipeline->partner_id, // ✅ TAMBAHKAN INI
                    'customer_id' => $newActivity['cust_id'],
                    'tanggal_activity' => $newActivity['tanggal'],
                    'type_visit' => $newActivity['type_visit_id'],
                    'subject' => $newActivity['subject'],
                    'result' => $newActivity['result'] ?? null,
                    'stage' => $newActivity['stage'] ?? null,
                    'pf' => $newActivity['pf'] ?? null,
                    'user_activity' => $newActivity['user'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Pipeline code dan activities berhasil diupdate',
            'pipeline_code' => $pipeline->pipeline_code,
            'slug' => $pipeline->slug
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        
        return response()->json([
            'success' => false,
            'message' => 'Gagal update: ' . $e->getMessage()
        ], 500);
    }
}

// Di PipelineController.php
public function getStakeholdersByCurrentPartner(Request $request)
{
    $user = auth()->user();
    $partnerId = $user->partner_id; // Sesuaikan dengan relasi user ke partner
    
    $stakeholders = Customer::where('partner_id', $partnerId)
        ->select('id', 'nama_perusahaan', 'pic', 'type', 'partner', 'sbu', 'wilayah')
        ->get();
    
    return response()->json($stakeholders);
}
public function getStakeholdersByUser()
{
    try {
        $user = auth()->user();
        $partnerId = $user->partner_id;
        
        // Step 1: Ambil dulu data customers
        $stakeholders = Customer::where('partner_id', $partnerId)->get();
        
        // Step 2: Format manual tanpa relasi dulu
        $result = [];
        foreach ($stakeholders as $customer) {
            // Ambil partner
            $partner = \App\Models\Partner::find($customer->partner_id);
            
            $kodePartner = $partner->kode_partner ?? '';
            $kode2Digit = substr($kodePartner, 0, 2);
            $kode5Digit = substr($kodePartner, 0, 5);
            
            // Ambil wilayah (sesuaikan dengan model dan field Anda)
            $provinsi = \App\Models\WilayahIndo::where('id', $kode2Digit)->first();
            $kotaKabupaten = \App\Models\WilayahIndo::where('id', $kode5Digit)->first();
            
            // Ambil customer type
            $customerType = \App\Models\CustomerType::find($customer->customer_type_id);
            
            // Ambil SBU dari partner
            $sbu = $partner ? \App\Models\SbuKoordinator::find($partner->sbu_koordinator_id) : null;
            
            $result[] = [
                'id' => $customer->id,
                'company_name' => $customer->company_name,
                'customer_name' => $customer->customer_name,
                'type_name' => $customerType->name ?? '-',
                'partner_name' => $partner->nama_perusahaan ?? '-',
                'partner_kode' => $kodePartner,
                'sbu_name' => $sbu->nama_sbu ?? '-',
                'wilayah' => $kode5Digit . ' - ' . ($kotaKabupaten->nama ?? '-') . ', Provinsi ' . ($provinsi->nama ?? '-'),
            ];
        }
        
        return response()->json($result);
        
    } catch (\Exception $e) {
        // Log error
        \Log::error('Error getStakeholdersByUser: ' . $e->getMessage());
        \Log::error('Line: ' . $e->getLine());
        
        return response()->json([
            'error' => $e->getMessage(),
            'line' => $e->getLine()
        ], 500);
    }
}
public function getWilayahByPartner($partnerId)
{
    $partner = Partner::find($partnerId);
    
    if (!$partner || !$partner->kabupaten_id) {
        return response()->json(['wilayah' => null]);
    }
    
    $kodeWilayah = $partner->kabupaten_id;
    $kabupaten = WilayahIndo::where('id', $kodeWilayah)->first();
    
    if (!$kabupaten) {
        return response()->json(['wilayah' => null]);
    }
    
    $kodeProvinsi = explode('.', $kodeWilayah)[0] ?? substr($kodeWilayah, 0, 2);
    $provinsi = WilayahIndo::where('id', $kodeProvinsi)->where('tipe', 'provinsi')->first();
    
    $displayName = $kabupaten->id . ' - ' . $kabupaten->nama;
    if ($provinsi) {
        $displayName .= ', ' . $provinsi->nama;
    }
    
    return response()->json([
        'wilayah' => [
            'id' => $kodeWilayah,
            'display_name' => $displayName
        ]
    ]);
}
// Untuk admin pusat
public function getCustomersByPipelinePartner($slug)
{
    // Cari pipeline berdasarkan slug
    $pipeline = MstPipeline::where('slug', $slug)->firstOrFail();
    
    // Ambil customer_id dari stakeholders pipeline ini
    $customerIds = MstPipelineSh::where('pipeline_id', $pipeline->pipeline_id)
        ->pluck('cust_id');
    
    // Ambil customer berdasarkan customer_id yang ada di stakeholders
    $customers = Customer::whereIn('id', $customerIds)
        ->orderBy('company_name')
        ->get(['id', 'company_name', 'customer_name']);
    
    $result = $customers->map(function($customer) {
        return [
            'id' => $customer->id,
            'company_name' => $customer->company_name ?? $customer->customer_name,
        ];
    });
    
    return response()->json($result);
}

// Untuk partner
// Untuk partner
public function getCustomersByUser()
{
    $user = auth()->user();
    $partnerId = $user->partner_id;
    
    // Ambil pipeline milik partner ini
    $pipeline = MstPipeline::where('partner_id', $partnerId)
        ->orderBy('pipeline_id', 'desc')
        ->first();
    
    if (!$pipeline) {
        return response()->json([]);
    }
    
    // Ambil customer_id dari stakeholders pipeline ini
    $customerIds = MstPipelineSh::where('pipeline_id', $pipeline->pipeline_id)
        ->pluck('cust_id');
    
    $customers = Customer::whereIn('id', $customerIds)
        ->orderBy('company_name')
        ->get(['id', 'company_name', 'customer_name']);
    
    return response()->json($customers);
}
/**
 * Upload dokumen pipeline via AJAX
 */
public function uploadDocumentAjax(Request $request)
{
    try {
        $request->validate([
            'pipeline_id' => 'required|exists:mst_pipeline,pipeline_id',
            'document_type_id' => 'required|integer',
            'document_file' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',
            'catatan' => 'nullable|string|max:500'
        ]);
        
        $pipeline = MstPipeline::findOrFail($request->pipeline_id);
        $file = $request->file('document_file');
        
        // Simpan file
        $originalName = $file->getClientOriginalName();
        $path = $file->store('pipeline-documents/' . $pipeline->pipeline_id, 'public');
        
        // Data untuk disimpan
        $data = [
            'pipeline_id' => $pipeline->pipeline_id,
            'type_doc_id' => $request->document_type_id,
            'file_name' => $originalName,
            'upload_document' => $path,
            'catatan' => $request->catatan,
            'create_at' => now(),
        ];
        
        // Jika pipeline memiliki projectreg_id, kirim juga
        if ($pipeline->projectreg_id) {
            $data['projectreg_id'] = $pipeline->projectreg_id;
        }
        
        // Simpan ke database
        $document = MstPipelineDoc::create($data);
        
        // Ambil nama document type
        $documentTypeName = '-';
        if ($document->documentType) {
            $documentTypeName = $document->documentType->nama;
        } else {
            $docType = \DB::table('mst_document_type')->where('id', $request->document_type_id)->first();
            $documentTypeName = $docType->nama ?? '-';
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil diupload',
            'document' => [
                'id' => $document->id,
                'document_type_nama' => $documentTypeName,
                'file_name' => $document->file_name,
                'catatan' => $document->catatan ?? '-',
                'created_at_formatted' => $document->create_at ? \Carbon\Carbon::parse($document->create_at)->format('d/m/Y H:i') : '-',
                'file_url' => Storage::url($document->upload_document)
            ]
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Upload document error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal upload dokumen: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Delete dokumen pipeline via AJAX
 */

public function deleteDocumentSafe(Request $request)
{
    try {
        \Log::info('Delete document called', [
            'document_id' => $request->document_id,
            'all_input' => $request->all()
        ]);
        
        $request->validate([
            'document_id' => 'required|integer'
        ]);
        
        // Cek apakah dokumen ada
        $document = DB::table('mst_pipeline_doc')
            ->where('pipeline_doc_id', $request->document_id)
            ->first();
        
        \Log::info('Document found', ['document' => $document]);
        
        if (!$document) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen tidak ditemukan, ID: ' . $request->document_id
            ]);
        }
        
        // Hapus file dari storage
        if ($document->upload_document && Storage::disk('public')->exists($document->upload_document)) {
            Storage::disk('public')->delete($document->upload_document);
            \Log::info('File deleted', ['path' => $document->upload_document]);
        }
        
        // Hapus dokumen
        $deleted = DB::table('mst_pipeline_doc')
            ->where('pipeline_doc_id', $request->document_id)
            ->delete();
        
        \Log::info('Delete result', ['deleted_rows' => $deleted]);
        
        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil dihapus'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data yang dihapus'
            ]);
        }
        
    } catch (\Exception $e) {
        \Log::error('Delete error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
}
public function storeActivityAjax(Request $request)
{
    try {
        $validated = $request->validate([
            'pipeline_id' => 'required|exists:mst_pipeline,pipeline_id',
            'projectreg_id' => 'nullable|exists:mst_projectreg,id',
            'customer_id' => 'required|exists:customers,id',
            'tanggal_activity' => 'required|date',
            'type_visit' => 'required|integer',
            'subject' => 'required|string',
            'result' => 'nullable|string',
            'stage' => 'nullable|exists:mst_pipeline_stage,id',
            'pf' => 'nullable|exists:mst_pipeline_pf,id',
            'user_activity' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);
        
        // Ambil partner_id dari pipeline
        $pipeline = MstPipeline::find($request->pipeline_id);
        $validated['partner_id'] = $pipeline->partner_id ?? Auth::user()->partner_id;
        $validated['create_at'] = now();
        
        $activity = MstPipelineAct::create($validated);

        // ============ AMBIL NAMA STAGE DARI ID ============
        $stageName = null;
        if ($request->filled('stage')) {
            $stageData = MstPipelineStage::find($request->stage);
            $stageName = $stageData ? strtolower($stageData->stage_name) : null;
        }
        
        // ============ UPDATE PIPELINE STATUS, STAGE, DAN PF ============
        $updateData = [];
        
        // Update pipeline_status berdasarkan stage name (win/lose)
        if ($stageName === 'win') {
            $updateData['pipeline_status'] = 'win';
        } elseif ($stageName === 'lose') {
            $updateData['pipeline_status'] = 'lose';
        }
        
        // Update pipeline_stage (field baru)
        if ($request->filled('stage')) {
            $updateData['pipeline_stage'] = $request->stage;
        }
        
        // Update pipeline_pf (field baru)
        if ($request->filled('pf')) {
            $updateData['pipeline_pf'] = $request->pf;
        }
        
        if ($request->filled('due_date')) {
            $updateData['due_date_proyek'] = $request->due_date;
        }

        // ============ UPDATE USER_UPDATE ============
        $updateData['user_update'] = Auth::id();
        $updateData['update_at'] = now();
        
        // Jika ada data yang perlu diupdate
        if (!empty($updateData)) {
            // Update semua pipeline dengan projectreg_id yang sama (kolaborasi)
            if ($pipeline->projectreg_id) {
                // Update semua pipeline dalam proyek kolaborasi
                MstPipeline::where('projectreg_id', $pipeline->projectreg_id)
                    ->update($updateData);
                
                Log::info('Updated all pipelines in collaboration', [
                    'projectreg_id' => $pipeline->projectreg_id,
                    'updateData' => $updateData
                ]);
            } else {
                // Update hanya pipeline ini
                $pipeline->update($updateData);
            }
        }
        
        return response()->json(['success' => true, 'message' => 'Activity saved']);
        
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}
private function getPipelineStatusFromStage($stage)
{
    switch ($stage) {
        case 'win':
            return 'complete'; // atau 'win'
        case 'lose':
            return 'lose'; // atau 'lose'
        case 'op':
            return 'on_proses';
        case 'oh':
            return 'on_hold';
        default:
            return 'on_proses';
    }
}
public function deleteActivityAjax($id)
{
    try {
        $activity = MstPipelineAct::findOrFail($id);
        $activity->delete();
        
        return response()->json(['success' => true, 'message' => 'Activity deleted']);
        
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}
public function updatePipelineCode(Request $request)
{
    try {
        $request->validate([
            'pipeline_id' => 'required|exists:mst_pipeline,pipeline_id',
        ]);
        
        $pipeline = MstPipeline::findOrFail($request->pipeline_id);
        
        // Generate pipeline code otomatis
        $pipelineCode = $this->generatePipelineCode($pipeline->pipeline_id);
        
        // Cek duplikasi (pastikan tidak bentrok)
        $exists = MstPipeline::where('pipeline_code', $pipelineCode)
            ->where('pipeline_id', '!=', $pipeline->pipeline_id)
            ->exists();
            
        if ($exists) {
            // Generate ulang dengan nomor yang lebih tinggi
            $pipelineCode = $this->generatePipelineCode($pipeline->pipeline_id);
        }
        
        $pipeline->pipeline_code = $pipelineCode;
        $pipeline->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Pipeline Code berhasil digenerate',
            'pipeline_code' => $pipelineCode
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Update pipeline code error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
public function exportExcel(Request $request)
{
    // Ambil data dari MstPipeline dengan relasi yang benar
    $query = MstPipeline::with([
        'projectRegister', 
        'partner', 
        'customer.customerType', 
        'penawaranProyek.details',
        'activities.stageRel',
        'activities.pFRel', 
        'activities.visitType',
        'stakeholders',
        'salesOrders',     // 🔥 TAMBAHKAN RELASI SO
        'itemRequests'     // 🔥 TAMBAHKAN RELASI IR
    ]);
    
    // Apply filters
    if ($request->search) {
        $query->where('pipeline_name', 'ilike', '%' . $request->search . '%');
    }
    
    if ($request->status) {
        $query->where('pipeline_status', $request->status);
    }
    
    if ($request->collaboration) {
        $query->where('collaboration', $request->collaboration);
    }
    
    // Filter SINGLE produk (search)
    if ($request->product_main) {
        $productName = strtolower($request->product_main);
        $query->whereHas('penawaranProyek.details', function($q) use ($productName) {
            $q->where(function($sub) use ($productName) {
                $sub->whereRaw('LOWER(nama_produk) LIKE ?', ["%{$productName}%"])
                    ->orWhereRaw('LOWER(produk) LIKE ?', ["%{$productName}%"]);
            })->where(function($type) {
                $type->where('tipe_produk', 'main')
                     ->orWhere('tipe_produk', 'Main');
            });
        });
    }
    
    if ($request->filled('customer')) {
        $searchCustomer = $request->customer;
        $query->where(function($q) use ($searchCustomer) {
            $q->whereHas('customer', function($sub) use ($searchCustomer) {
                $sub->where('customer_name', 'iLIKE', "%{$searchCustomer}%")
                    ->orWhere('customer_name', 'iLIKE', "%{$searchCustomer}%")
                    ->orWhere('company_name', 'iLIKE', "%{$searchCustomer}%");
            })->orWhere('pipeline_name', 'iLIKE', "%{$searchCustomer}%");
        });
    }
    
    if ($request->multi_products) {
        $products = explode(',', $request->multi_products);
        $query->whereHas('penawaranProyek.details', function($q) use ($products) {
            $q->whereIn('produk_id', $products);
        });
    }
    
    if ($request->stage_from || $request->stage_to) {
        $query->whereHas('activities.stageRel', function($q) use ($request) {
            $q->whereRaw('mst_pipeline_act.id = (select id from mst_pipeline_act where pipeline_id = mst_pipeline.pipeline_id order by created_at desc limit 1)');
            
            if ($request->stage_from) {
                $q->where('stage_percent', '>=', (int)$request->stage_from);
            }
            if ($request->stage_to) {
                $q->where('stage_percent', '<=', (int)$request->stage_to);
            }
        });
    }
    
    // Filter PF
    if ($request->pf_from || $request->pf_to) {
        $query->whereHas('activities.pFRel', function($q) use ($request) {
            $q->whereRaw('mst_pipeline_act.id = (select id from mst_pipeline_act where pipeline_id = mst_pipeline.pipeline_id order by created_at desc limit 1)');
            
            if ($request->pf_from) {
                $q->where('pf_percent', '>=', (int)$request->pf_from);
            }
            if ($request->pf_to) {
                $q->where('pf_percent', '<=', (int)$request->pf_to);
            }
        });
    }
    
    // ========== FILTER STATUS SO ==========
    if ($request->filled('so_status')) {
        $query->whereHas('salesOrders', function($q) use ($request) {
            $q->where('status', $request->so_status);
        });
    }
    
    // Filter Sumber Pipeline
    if ($request->sumber_pipeline) {
        if ($request->sumber_pipeline == 'ATL') {
            $query->whereNotNull('projectreg_id');
        } elseif ($request->sumber_pipeline == 'Partner') {
            $query->whereNull('projectreg_id');
        }
    }
    
    if ($request->date_from) {
        $query->where('estimate_const_end', '>=', $request->date_from);
    }
    
    if ($request->date_to) {
        $query->where('estimate_const_end', '<=', $request->date_to);
    }
    
    // Filter SINGLE produk (search) - pakai product_name
    if ($request->product_name) {
        $productName = strtolower($request->product_name);
        $query->whereHas('penawaranProyek.details', function($q) use ($productName) {
            $q->where(function($sub) use ($productName) {
                $sub->whereRaw('LOWER(nama_produk) LIKE ?', ["%{$productName}%"]);
            })->where(function($type) {
                $type->where('tipe_produk', 'main')
                     ->orWhere('tipe_produk', 'Main');
            });
        });
    }
    
    // Filter Partner untuk user SBU
    if (auth()->user()->hasRole('sbu_koordinator')) {
        if ($request->partner_sbu) {
            $query->where('partner_id', $request->partner_sbu);
        }
    }
    
    // Filter khusus admin pusat
    if (auth()->user()->hasRole('admin_pusat')) {
        if ($request->sbu) {
            $query->whereHas('partner', function($q) use ($request) {
                $q->where('sbu_koordinator_id', $request->sbu);
            });
        }
        if ($request->partner) {
            $query->where('partner_id', $request->partner);
        }
        if ($request->kode_wilayah_id) {
            $query->where('kode_wilayah_id', $request->kode_wilayah_id);
        }
    }
    
    $pipelines = $query->get();
    
    // Buat spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // ==========================================
    // 1. INFORMASI TOTAL & FILTER
    // ==========================================
    
    $currentRow = 1;
    
    // Hitung total pipeline dan total penjualan
    $totalPipeline = $pipelines->count();
    $totalPenjualan = $pipelines->sum('total_setelah_diskon');
    $formattedTotalPenjualan = ($totalPenjualan > 0) ? 'Rp ' . number_format($totalPenjualan, 0, ',', '.') : 'Rp 0';
    
    // Tampilkan Total Pipeline dan Total Penjualan
    $sheet->setCellValue('A' . $currentRow, 'Total Pipeline:');
    $sheet->setCellValue('B' . $currentRow, $totalPipeline . ' Project');
    $sheet->getStyle('A' . $currentRow)->getFont()->setBold(true);
    
    $sheet->setCellValue('D' . $currentRow, 'Total Penjualan:');
    $sheet->setCellValue('E' . $currentRow, $formattedTotalPenjualan);
    $sheet->getStyle('D' . $currentRow)->getFont()->setBold(true);
    
    $currentRow++;
    
    // Kumpulkan filter yang aktif
    $filterTexts = [];
    
    if ($request->search) {
        $filterTexts[] = "Project: " . $request->search;
    }
    if ($request->filled('customer')) {
        $filterTexts[] = "Customer: " . $request->customer;
    }
    if ($request->status) {
        $statusMap = ['new' => 'New', 'on_proses' => 'On Proses', 'on_hold' => 'On Hold', 'complete' => 'Complete'];
        $filterTexts[] = "Status: " . ($statusMap[$request->status] ?? $request->status);
    }
    if ($request->collaboration) {
        $collabMap = ['C' => 'Kolaborasi', 'N' => 'Tidak', 'P' => 'Proses'];
        $filterTexts[] = "Kolaborasi: " . ($collabMap[$request->collaboration] ?? $request->collaboration);
    }
    if ($request->product_main) {
        $filterTexts[] = "Cari Produk: " . $request->product_main;
    }
    if ($request->filled('so_status')) {
        $soStatusLabels = [
            'down_payment' => 'Down Payment',
            'full_payment' => 'Full Payment',
            'packing' => 'Packing',
            'on_shipment' => 'On Shipment',
            'completed' => 'Complete/Delivery',
            'canceled' => 'Canceled',
        ];
        $filterTexts[] = "Status SO: " . ($soStatusLabels[$request->so_status] ?? $request->so_status);
    }
    if ($request->multi_products) {
        $kodeProduks = explode(',', $request->multi_products);
        $filterTexts[] = "Produk Yang Dicari:";
        
        foreach ($kodeProduks as $index => $kode) {
            $produk = \App\Models\DetailPenawaran::where('produk_id', trim($kode))->first();
            
            if ($produk) {
                $namaProduk = $produk->nama_produk ?? $produk->produk ?? trim($kode);
            } else {
                $namaProduk = trim($kode);
            }
            
            $filterTexts[] = "  " . ($index + 1) . ". " . $namaProduk;
        }
    }
    if ($request->stage_from && $request->stage_to) {
        $stageFromName = \App\Models\MstPipelineStage::where('stage_percent', $request->stage_from)->value('stage_name');
        $stageToName = \App\Models\MstPipelineStage::where('stage_percent', $request->stage_to)->value('stage_name');
        $filterTexts[] = "Stage: " . ($stageFromName ?? $request->stage_from . '%') . " - " . ($stageToName ?? $request->stage_to . '%');
    } elseif ($request->stage_from) {
        $stageFromName = \App\Models\MstPipelineStage::where('stage_percent', $request->stage_from)->value('stage_name');
        $filterTexts[] = "Stage ≥ " . ($stageFromName ?? $request->stage_from . '%');
    } elseif ($request->stage_to) {
        $stageToName = \App\Models\MstPipelineStage::where('stage_percent', $request->stage_to)->value('stage_name');
        $filterTexts[] = "Stage ≤ " . ($stageToName ?? $request->stage_to . '%');
    }
    if ($request->pf_from && $request->pf_to) {
        $filterTexts[] = "PF: " . $request->pf_from . "% - " . $request->pf_to . "%";
    } elseif ($request->pf_from) {
        $filterTexts[] = "PF ≥ " . $request->pf_from . "%";
    } elseif ($request->pf_to) {
        $filterTexts[] = "PF ≤ " . $request->pf_to . "%";
    }
    if ($request->date_from && $request->date_to) {
        $filterTexts[] = "Due Date: " . $request->date_from . " s/d " . $request->date_to;
    } elseif ($request->date_from) {
        $filterTexts[] = "Due Date ≥ " . $request->date_from;
    } elseif ($request->date_to) {
        $filterTexts[] = "Due Date ≤ " . $request->date_to;
    }
    
    if ($request->sumber_pipeline) {
        $filterTexts[] = "Sumber Pipeline: " . $request->sumber_pipeline;
    }
    if ($request->product_name) {
        $filterTexts[] = "Cari Produk: " . $request->product_name;
    }
    if (auth()->user()->hasRole('sbu_koordinator')) {
        if ($request->partner_sbu) {
            $partnerName = \App\Models\Partner::find($request->partner_sbu)->nama_perusahaan ?? $request->partner_sbu;
            $filterTexts[] = "Partner: " . $partnerName;
        }
    }
    
    // Filter admin pusat
    if (auth()->user()->hasRole('admin_pusat')) {
        if ($request->sbu) {
            $sbuName = \App\Models\SbuKoordinator::find($request->sbu)->nama_sbu ?? $request->sbu;
            $filterTexts[] = "SBU: " . $sbuName;
        }
        if ($request->partner) {
            $partnerName = \App\Models\Partner::find($request->partner)->nama_perusahaan ?? $request->partner;
            $filterTexts[] = "Partner: " . $partnerName;
        }
        if ($request->kode_wilayah_id) {
            $wilayahName = \App\Models\WilayahIndo::find($request->kode_wilayah_id)->nama ?? $request->kode_wilayah_id;
            $filterTexts[] = "Wilayah: " . $wilayahName;
        }
    }
    
    // Tampilkan filter jika ada
    if (!empty($filterTexts)) {
        $sheet->setCellValue('A' . $currentRow, 'Filter:');
        $sheet->getStyle('A' . $currentRow)->getFont()->setBold(true);
        $currentRow++;
        
        foreach ($filterTexts as $text) {
            $sheet->setCellValue('B' . $currentRow, $text);
            $sheet->mergeCells('B' . $currentRow . ':R' . $currentRow); // Ubah dari Q ke R
            $currentRow++;
        }
        
        $currentRow++;
    }
    
    $headerRow = $currentRow;
    
    // ==========================================
    // 2. HEADER TABEL
    // ==========================================
    
    // Set judul kolom (tambah kolom Nomor SO/IR)
    $headers = [
        'A' => 'No',
        'B' => 'Project Register Code',
        'C' => 'Pipeline Code',
        'D' => 'Nama Project',
        'E' => 'Stakeholder',
        'F' => 'Customer',
        'G' => 'Tipe Customer',
        'H' => 'Partner',
        'I' => 'Produk',
        'J' => 'Nilai Proyek',
        'K' => 'Due Date',
        'L' => 'Status Pipeline',
        'M' => 'Nomor SO/IR',     // 🔥 KOLOM BARU
        'N' => 'Pipeline Stage',
        'O' => 'PF (%)',
        'P' => 'Last Activity',
        'Q' => 'Collaboration',
        'R' => 'Wilayah Proyek'
    ];
    
    foreach ($headers as $col => $value) {
        $sheet->setCellValue($col . $headerRow, $value);
    }
    
    // Style header tabel
    $headerStyle = [
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4F46E5']
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER
        ]
    ];
    
    $sheet->getStyle('A' . $headerRow . ':R' . $headerRow)->applyFromArray($headerStyle);
    
    // ==========================================
    // 3. ISI DATA
    // ==========================================
    
    $row = $headerRow + 1;
    $no = 1;
    foreach ($pipelines as $pipeline) {
        $sheet->setCellValue('A' . $row, $no++);
        $sheet->setCellValue('B' . $row, $pipeline->projectRegister->projectreg_code ?? '-');
        $sheet->setCellValue('C' . $row, $pipeline->pipeline_code ?? '-');
        $sheet->setCellValue('D' . $row, $pipeline->pipeline_name ?? '-');
        
        // Stakeholder (kolom E)
        $customerNames = [];
        
        if ($pipeline->projectreg_id) {
            $pipelineShs = \App\Models\MstPipelineSh::where('projectreg_id', $pipeline->projectreg_id)->get();
        } else {
            $pipelineShs = $pipeline->stakeholders;
        }
        
        if ($pipelineShs && $pipelineShs->isNotEmpty()) {
            $counter = 1;
            foreach ($pipelineShs as $sh) {
                if ($sh->cust_id) {
                    $customer = \App\Models\Customer::find($sh->cust_id);
                    if ($customer) {
                        $customerType = $customer->customerType->name ?? '';
                        if ($customerType) {
                            $customerNames[] = $counter . ". " . $customer->customer_name . " (" . $customerType . ")";
                        } else {
                            $customerNames[] = $counter . ". " . $customer->customer_name;
                        }
                        $counter++;
                    }
                }
            }
        }
        
        $customerText = implode("\n", $customerNames);
        $sheet->setCellValue('E' . $row, $customerText ?: '-');
        $sheet->getStyle('E' . $row)->getAlignment()->setWrapText(true);
        $sheet->getStyle('A' . $row . ':R' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension($row)->setRowHeight(-1);
        
        if (empty($customerNames)) {
            $sheet->getStyle('E' . $row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFFFF00');
        }
        
        // Customer
        $customerName = $pipeline->customer->customer_name ?? '-';
        $sheet->setCellValue('F' . $row, $customerName);
        if ($customerName == '-') {
            $sheet->getStyle('F' . $row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFFFF00');
        }
        
        // Tipe Customer
        $customerType = $pipeline->customer->customerType->name ?? '-';
        $sheet->setCellValue('G' . $row, $customerType);
        if ($customerType == '-') {
            $sheet->getStyle('G' . $row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFFFF00');
        }
        
        $sheet->setCellValue('H' . $row, $pipeline->partner->nama_perusahaan ?? $pipeline->partner->nama_partner ?? '-');
        
        // Produk
        $produkList = [];
        if ($pipeline->penawaranProyek && $pipeline->penawaranProyek->details) {
            $counter = 1;
            foreach ($pipeline->penawaranProyek->details as $item) {
                if (isset($item->produk->tipe_produk) && $item->produk->tipe_produk == 'main') {
                    $namaProduk = $item->produk->nama_produk ?? 
                                  $item->produk->produk ?? 
                                  $item->nama_produk ?? 
                                  $item->produk ?? 
                                  '-';
                    
                    $qty = $item->qty ?? 0;
                    $satuanTerkecil = $item->produk->satuan_terkecil ?? 1;
                    $total = $qty * $satuanTerkecil;
                    $totalText = ($total > 0) ? " ({$total} m²)" : "";
                    
                    $produkList[] = $counter . '. ' . $namaProduk . $totalText;
                    $counter++;
                }
            }
        }
        
        $produk = implode("\n", $produkList);
        
        if (empty($produkList)) {
            $sheet->setCellValue('I' . $row, 'Belum ada penawaran');
            $sheet->getStyle('I' . $row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFFFF00');
        } else {
            $sheet->setCellValue('I' . $row, $produk);
            $sheet->getStyle('I' . $row)->getAlignment()->setWrapText(true);
        }
        
        $sheet->getStyle('A' . $row . ':R' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension($row)->setRowHeight(-1);
        
        // Nilai Proyek
        $total = $pipeline->total_setelah_diskon ?? 0;
        if ($total > 0) {
            $formattedTotal = 'Rp ' . number_format($total, 0, ',', '.');
            $sheet->setCellValue('J' . $row, $formattedTotal);
        } else {
            $sheet->setCellValue('J' . $row, 'Belum ada penawaran');
            $sheet->getStyle('J' . $row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFFFF00');
        }
        
        $sheet->setCellValue('K' . $row, $pipeline->estimate_const_end ? date('d-m-Y', strtotime($pipeline->estimate_const_end)) : '-');
        $sheet->setCellValue('L' . $row, $pipeline->pipeline_status ?? '-');
        
        // ==========================================
        // 🔥 NOMOR SO/IR (PRIORITAS IR DULU, BARU SO) 🔥
        // ==========================================
        $docNumber = '-';
        
        // Cek apakah pipeline sudah punya Item Request (IR)
        if ($pipeline->itemRequests && $pipeline->itemRequests->isNotEmpty()) {
            $docNumber = $pipeline->itemRequests->first()->nomor_ir ?? '-';
        } 
        // Jika belum ada IR, cek apakah sudah punya Sales Order (SO)
        elseif ($pipeline->salesOrders && $pipeline->salesOrders->isNotEmpty()) {
            $docNumber = $pipeline->salesOrders->first()->nomor_so ?? '-';
        }
        
        $sheet->setCellValue('M' . $row, $docNumber);
        if ($docNumber == '-') {
            $sheet->getStyle('M' . $row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFFFF00');
        }
        
        // Pipeline Stage
        $stageName = '-';
        if ($pipeline->activities && $pipeline->activities->isNotEmpty()) {
            $lastActivity = $pipeline->activities->sortByDesc('created_at')->first();
            if ($lastActivity && $lastActivity->stageRel) {
                $stageName = $lastActivity->stageRel->stage_name;
            }
        }
        $sheet->setCellValue('N' . $row, $stageName);
        
        // PF
        $pFPersen = '-';
        if ($pipeline->activities && $pipeline->activities->isNotEmpty()) {
            $lastActivity = $pipeline->activities->sortByDesc('created_at')->first();
            if ($lastActivity && $lastActivity->pFRel) {
                $pFPersen = $lastActivity->pFRel->pf_percent;
                if (is_numeric($pFPersen)) {
                    $pFPersen = $pFPersen . '%';
                }
            }
        }
        $sheet->setCellValue('O' . $row, $pFPersen);
        
        // Last Activity
        $lastActivityText = '-';
        if ($pipeline->activities && $pipeline->activities->isNotEmpty()) {
            $lastActivity = $pipeline->activities->sortByDesc('created_at')->first();
            $tanggal = isset($lastActivity->created_at) ? date('d-m-Y', strtotime($lastActivity->created_at)) : '';
            $typeVisit = $lastActivity->visitType->nama_visit ?? '';
            
            if ($tanggal && $typeVisit) {
                $lastActivityText = $tanggal . ' - ' . $typeVisit;
            } elseif ($tanggal) {
                $lastActivityText = $tanggal;
            } elseif ($typeVisit) {
                $lastActivityText = $typeVisit;
            }
        }
        
        if ($lastActivityText == '-') {
            $sheet->setCellValue('P' . $row, 'Belum ada aktivitas');
            $sheet->getStyle('P' . $row)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFFFF00');
        } else {
            $sheet->setCellValue('P' . $row, $lastActivityText);
        }
        
        // Collaboration
        $collaborationText = '-';
        if ($pipeline->collaboration) {
            switch ($pipeline->collaboration) {
                case 'C': $collaborationText = 'Kolaborasi'; break;
                case 'N': $collaborationText = 'Tidak'; break;
                case 'P': $collaborationText = 'Proses'; break;
                default: $collaborationText = $pipeline->collaboration;
            }
        }
        $sheet->setCellValue('Q' . $row, $collaborationText);
        
        // Wilayah Proyek
        $sheet->setCellValue('R' . $row, $pipeline->wilayah->nama ?? '-');
        
        $row++;
    }
    
    // ==========================================
    // 4. TANDA TANGAN (FOOTER)
    // ==========================================
    
    $rowFooter = $row + 2;
    
    $sheet->setCellValue('M' . $rowFooter, 'Mengetahui,');
    $sheet->setCellValue('Q' . $rowFooter, 'Yang Membuat,');
    $sheet->getStyle('M' . $rowFooter)->getFont()->setBold(true);
    $sheet->getStyle('Q' . $rowFooter)->getFont()->setBold(true);
    
    $rowFooter += 5;
    
    $sheet->setCellValue('M' . $rowFooter, '(_______________________)');
    $sheet->setCellValue('Q' . $rowFooter, '(_______________________)');
    
    $rowFooter += 1;
    $sheet->setCellValue('M' . $rowFooter, 'Direktur');
    $sheet->setCellValue('Q' . $rowFooter, auth()->user()->name);
    
    $rowFooter += 1;
    $sheet->setCellValue('Q' . $rowFooter, 'Tanggal: ' . date('d-m-Y'));
    
    $sheet->getStyle('M' . ($rowFooter-3) . ':Q' . $rowFooter)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    
    // ==========================================
    // 5. AUTO-SIZE COLUMNS & BORDER
    // ==========================================
    
    // Auto-size dari A sampai R
    foreach (range('A', 'R') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
    
    // Border dari A sampai R
    $sheet->getStyle('A' . $headerRow . ':R' . ($row-1))->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => '000000']
            ]
        ]
    ]);
    
    $user = auth()->user();
    $sbuName = $user->sbuKoordinator->nama_sbu ?? 'Semua_SBU';
    $sbuName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $sbuName);
    $filename = 'Pipeline_' . $sbuName . '_' . date('Y-m-d_His') . '.xlsx';
    
    $writer = new Xlsx($spreadsheet);
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    
    $writer->save('php://output');
    exit;
}

private function generatePipelineCodeForTemporaryPartner($pipeline)
{
    $prefix = 'PL';
    
    // VALIDASI: Pastikan pipeline memiliki partner_id
    if(!$pipeline->partner_id) {
        throw new \Exception('Pipeline tidak memiliki partner_id');
    }
    
    // Ambil kode wilayah dari partner yang terkait dengan pipeline
    $partner = \App\Models\Partner::find($pipeline->partner_id);
    
    // VALIDASI: Pastikan partner ditemukan
    if(!$partner) {
        throw new \Exception('Partner tidak ditemukan dengan ID: ' . $pipeline->partner_id);
    }
    
    // VALIDASI: Pastikan kabupaten_id tidak undefined/null
    $kodeWilayah = $partner->kabupaten_id ?? '00.00';
    
    // Jika kabupaten_id masih undefined atau null, gunakan default
    if($kodeWilayah == 'undefined' || $kodeWilayah === null || $kodeWilayah === '') {
        $kodeWilayah = '00.00';
        \Log::warning('Kabupaten_id undefined untuk partner', [
            'partner_id' => $pipeline->partner_id,
            'partner_name' => $partner->nama_partner ?? 'Unknown'
        ]);
    }
    
    $partnerId = (int) $pipeline->partner_id; // Cast ke integer untuk keamanan
    
    // Cari semua pipeline milik partner temporary ini
    $allPipelines = \App\Models\MstPipeline::where('pipeline_code', 'like', $prefix . '.%')
        ->where('partner_id', $partnerId)
        ->orderBy('pipeline_code', 'desc')
        ->get();
    
    $maxNumber = 0;
    
    foreach ($allPipelines as $existingPipeline) {
        if($existingPipeline->pipeline_code && $existingPipeline->pipeline_code != '-') {
            $parts = explode('.', $existingPipeline->pipeline_code);
            
            if (count($parts) >= 3) {
                $number = intval($parts[1] ?? 0);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
        }
    }
    
    $newNumber = str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT);
    $newCode = $prefix . '.' . $newNumber . '.' . $kodeWilayah;
    
    \Log::info('Generated pipeline code for temporary partner', [
        'prefix' => $prefix,
        'partner_id' => $partnerId,
        'partner_name' => $partner->nama_partner ?? 'Unknown',
        'kabupaten_id' => $kodeWilayah,
        'number' => $newNumber,
        'new_code' => $newCode,
        'last_max_number' => $maxNumber
    ]);
    
    return $newCode;
}
public function generateCode($id)
{
    try {
        $pipeline = MstPipeline::findOrFail($id);
        
        // Validasi: hanya admin_pusat dan sbu_koordinator yang bisa
        $userRole = Auth::user()->role;
        if(!in_array($userRole, ['admin_pusat', 'sbu_koordinator'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk generate pipeline code');
        }
        
        // Validasi: pipeline harus memiliki partner_id
        if(!$pipeline->partner_id) {
            return redirect()->back()->with('error', 'Pipeline tidak terhubung dengan partner');
        }
        
        // Validasi: hanya untuk partner_temporary == YES
        $partner = \App\Models\Partner::find($pipeline->partner_id);
        
        if(!$partner) {
            return redirect()->back()->with('error', 'Partner tidak ditemukan');
        }
        
        if($partner->partner_temporary !== 'YES') {
            return redirect()->back()->with('error', 'Pipeline code hanya bisa digenerate untuk partner dengan status Temporary');
        }
        
        // Validasi kabupaten_id
        if(!$partner->kabupaten_id || $partner->kabupaten_id == 'undefined') {
            return redirect()->back()->with('error', 'Partner tidak memiliki kode wilayah (kabupaten_id) yang valid. Harap lengkapi data partner terlebih dahulu.');
        }
        
        // Generate pipeline code
        $newCode = $this->generatePipelineCodeForTemporaryPartner($pipeline);
        
        // Simpan ke database
        $pipeline->pipeline_code = $newCode;
        $pipeline->save();
         \Log::info('Redirecting with success message', [
            'message' => 'Pipeline code berhasil digenerate: ' . $newCode,
            'session_id' => session()->getId()
        ]);
        // Log success
        \Log::info('Pipeline code generated successfully', [
            'pipeline_id' => $pipeline->pipeline_id,
            'new_code' => $newCode,
            'user_role' => $userRole
        ]);
        
        // Gunakan with() untuk flash message
       return response()->json([
            'success' => true,
            'message' => 'Pipeline code berhasil digenerate: ' . $newCode,
            'pipeline_code' => $newCode
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}


// PIPELINE UNTUK SBU 
public function createSbu()
{
    $user = Auth::user();
    
    // Cek role user
    if ($user->hasRole('sbu_koordinator')) {
        // ========== UNTUK ADMIN PUSAT ==========

           $currentUser = $user->name; // atau $user->username
        
        // Generate pipeline code untuk admin (akan diisi via AJAX)
        $pipeline_code = '';
        
        // Ambil data SBU
        $sbus = SbuKoordinator::orderBy('nama_sbu', 'asc')->get();
        
        // Ambil semua partner (bisa difilter berdasarkan SBU nanti via AJAX)
        $partners = Partner::orderBy('nama_perusahaan', 'asc')
            ->get();
        
        // Customer (untuk admin pusat, bisa ambil semua customer atau kosong)
        $customers = collect(); // Kosong, akan diisi via AJAX setelah pilih partner
        
        $customerTypes = CustomerType::orderBy('name')->get();
        
        // Wilayah (semua)
        $wilayah = WilayahIndo::whereRaw('LENGTH(id) = 5')
            ->orderBy('nama')
            ->get()
            ->map(function($kab) {
                // Ambil kode provinsi (2 digit pertama dari id kabupaten)
                $kodeProvinsi = substr($kab->id, 0, 2);
                
                // Cari provinsi berdasarkan kode
                $provinsi = WilayahIndo::where('id', $kodeProvinsi)
                    ->where('tipe', 'provinsi')
                    ->first();
                
                $namaProvinsi = $provinsi ? $provinsi->nama : '';
                
                // Format: kode - Nama Kab/Kota, Nama Provinsi
                $kab->display_name = $kab->id . ' - ' . $kab->nama . ', ' . $namaProvinsi;
                
                return $kab;
            });
        
        // BCI
        $bciList = MstBci::orderBy('bci_stage', 'asc')->get();
        
        // Document Types
        $documentTypes = MasterTypeDoc::orderBy('nama', 'asc')->get();
        
        // Products - HANYA YANG TIPE 'main'
        $products = Product::with(['unitData', 'category'])
            ->where('tipe_produk', 'main')  // <-- TAMBAHKAN FILTER INI
            ->orderBy('nama_produk')
            ->get()
            ->map(function($product) {
                $product->unit_name = $product->unitData ? $product->unitData->unit_name : '-';
                $product->category_name = $product->kategori ? $product->kategori->name : '-';
                return $product;
            });

             $stages = MstPipelineStage::active()
            ->orderByPercent()
            ->get();
        $pfs = MstPipelinePF::active()->orderByPercent()->get(['id', 'pf_percent', 'pf_name']);
        // Visit Types
        $visitTypes = VisitType::orderBy('id', 'asc')->get();
        
        return view('pipeline.sbu.create', compact(
            'sbus',
            'partners',
            'customers',
            'customerTypes',
            'wilayah',
            'products',
            'pipeline_code',
            'bciList',
            'documentTypes',
            'visitTypes',
            'stages',
            'pfs'
        ));
        
    }
}
public function storeSbu(Request $request)
{
    // dd($request->all()); // Cara yang benar

    // Start timing for performance log
    $startTime = microtime(true);
    
    // Log request data
    \Log::info('========== PIPELINE STORE REQUEST START ==========');
    \Log::info('User', [
        'id' => Auth::id(),
        'name' => Auth::user()->name ?? 'Unknown',
        'email' => Auth::user()->email ?? 'Unknown',
        'ip' => $request->ip()
    ]);
    
    // Bersihkan format Rupiah dari input sebelum validasi
    if ($request->has('estimate_value')) {
        $cleanEstimateValue = preg_replace('/[^0-9,-]/', '', $request->estimate_value);
        $cleanEstimateValue = str_replace(',', '.', $cleanEstimateValue);
        $request->merge(['estimate_value' => $cleanEstimateValue]);
    }
    
    if ($request->has('diskon')) {
        $cleanDiskon = preg_replace('/[^0-9,-]/', '', $request->diskon);
        $cleanDiskon = str_replace(',', '.', $cleanDiskon);
        $request->merge(['diskon' => $cleanDiskon]);
    }
    
    // Untuk kode wilayah - ambil hanya angka pertama jika kolom integer
    $kodeWilayahId = $request->kode_wilayah_id;
    if ($request->filled('kode_wilayah_id')) {
        preg_match('/^\d+/', $request->kode_wilayah_id, $matches);
        $kodeWilayahId = $matches[0] ?? null;
        
        \Log::info('Wilayah conversion', [
            'original' => $request->kode_wilayah_id,
            'converted' => $kodeWilayahId
        ]);
    }
    
    \Log::info('Request Data Summary', [
        'pipeline_name' => $request->pipeline_name,
        'pipeline_code' => $request->pipeline_code,
        'status' => $request->status,
        'bci_stage_id' => $request->bci_id,
        'estimate_value_clean' => $request->estimate_value,
        'diskon_clean' => $request->diskon,
        'items_count' => is_array($request->items) ? count($request->items) : 0,
        'stakeholders_count' => is_array($request->stakeholders) ? count($request->stakeholders) : 0,
        'documents_count' => is_array($request->documents) ? count($request->documents) : 0,
        'kode_wilayah_id_original' => $request->kode_wilayah_id,
        'kode_wilayah_id_converted' => $kodeWilayahId
    ]);

    try {

     $numericFields = ['estimate_value', 'diskon', 'subtotal', 'total_setelah_diskon', 'ppn_persen', 'jumlah'];
    
    foreach ($numericFields as $field) {
        if ($request->has($field) && $request->$field === '') {
            $request->merge([$field => null]);
        }
    }
        // Validate request
        \Log::debug('Starting validation...');
        
        $validated = $request->validate([
            'pipeline_name' => 'required|string|max:200',
            'pipeline_code' => 'required|string|max:20|unique:mst_pipeline,pipeline_code',
            'status' => 'required|in:new,op',
            'projectreg_name' => 'nullable|string|max:200',
            'projectreg_type' => 'nullable|in:B,O,L,W,S', // Ubah dari '1,2,3' menjadi 'B,O'
            'kode_wilayah_id' => 'nullable|string|max:50',
            'collaboration' => 'nullable|in:Y,N',
            'alamat_proyek' => 'nullable|string',
            'bci_stage_id' => 'nullable|exists:mst_bci,id', // Validasi ke tabel mst_bci
            'estimate_value' => 'nullable|numeric|min:0',
            'suggested_product' => 'nullable|array', // Ubah dari string ke array
            'suggested_product.*' => 'nullable|string|max:255',
            'estimate_const_start' => 'nullable|date',
            'estimate_const_end' => 'nullable|date|after_or_equal:estimate_const_start',
            'catatan' => 'nullable|string',
            'luas_proyek' => 'nullable|string',
            'diskon' => 'nullable|numeric|min:0',
            
            // Items validation
           'items' => 'nullable|array',
'items.*.product_id' => 'nullable|exists:products,id',
'items.*.qty' => 'nullable|numeric|min:1',
'items.*.harga' => 'nullable|numeric|min:0',
'items.*.diskon_persen' => 'nullable|numeric|min:0|max:100',
'items.*.diskon_nominal' => 'nullable|numeric|min:0',
'items.*.jumlah' => 'nullable|numeric|min:0',
            
            // Stakeholders validation
            'stakeholders' => 'nullable|array',
            'stakeholders.*.cust_id' => 'nullable|exists:customers,id',
            
            // Documents validation - SESUAIKAN dengan form baru
            'documents' => 'nullable|array',
            'documents.*.type_doc_id' => 'required|exists:master_type_docs,id',
            'documents.*.file' => 'required|file|max:2048|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',

            
// Tambahkan validasi untuk activities
'activities' => 'nullable|array',
'activities.*.tanggal' => 'required|date',
'activities.*.customer_id' => 'required|exists:customers,id', // <-- TAMBAHKAN INI
'activities.*.type_visit_id' => 'required|exists:visit_type,id',
'activities.*.subject' => 'required|string|max:50',
'activities.*.stage' => [
    'nullable',
    'exists:mst_pipeline_stage,id'  // validasi ID stage
],
'activities.*.result' => 'nullable|string',
'activities.*.pf' => 'nullable|exists:mst_pipeline_pf,id',
'activities.*.user' => 'nullable|string|max:100',
'activities.*.partner_id' => 'nullable|exists:partners,id', // Tambahkan ini
        ]);

        \Log::info('Validation passed successfully');

    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('VALIDATION FAILED', [
            'errors' => $e->errors(),
            'pipeline_code' => $request->pipeline_code,
            'user_id' => Auth::id()
        ]);
        
        throw $e;
    }

    try {
        DB::beginTransaction();
        \Log::debug('Database transaction started');

        // Generate slug dari pipeline_name
        $slug = Str::random(16);
        
        $count = MstPipeline::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
            \Log::debug('Slug modified', ['old' => Str::slug($request->pipeline_name), 'new' => $slug]);
        }

        // Hitung subtotal dari items
        $subtotal = 0;
        if ($request->has('items') && is_array($request->items)) {
            foreach ($request->items as $item) {
                $subtotal += floatval($item['jumlah'] ?? 0);
            }
        }

        // Hitung total setelah diskon
        $diskon = floatval($request->diskon ?? 0);
        $totalSetelahDiskon = $subtotal - $diskon;
        
        // Hitung PPN 11%
        $ppn = $totalSetelahDiskon * 0.11;
        $grandTotal = $totalSetelahDiskon + $ppn;
        
        \Log::debug('Financial calculations', [
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total_setelah_diskon' => $totalSetelahDiskon,
            'ppn' => $ppn,
            'grand_total' => $grandTotal
        ]);

        

        $suggestedProduct = $request->suggested_product;
if (is_array($suggestedProduct)) {
    // Gabungkan dengan koma
    $suggestedProduct = implode(', ', array_filter($suggestedProduct));
} elseif (is_string($suggestedProduct)) {
    $suggestedProduct = $suggestedProduct;
} else {
    $suggestedProduct = null;
}
$partnerId = $request->partner_id ?? Auth::user()->partner_id;
        // Create pipeline - HAPUS bci_stage_id dan bci_status_id
        $pipelineData = [
            'pipeline_name' => $request->pipeline_name,
            'pipeline_code' => $request->pipeline_code,
            'pipeline_status' => $request->status,
            'slug' => $slug,
            'projectreg_name' => $request->projectreg_name,
            'projectreg_type' => $request->projectreg_type,
            'kode_wilayah_id' =>  $request->kode_wilayah_id,
            'collaboration' => $request->collaboration ?? 'N',
            'alamat_proyek' => $request->alamat_proyek,
            'bci_stage_id' => $request->bci_id, // CUKUP INI SAJA
            'bci_id' => $request->bci_id_manual, // CUKUP INI SAJA
            'estimate_value' => $request->estimate_value,
            'suggested_product' => $suggestedProduct, // <-- PAKAI YANG SUDAH DIKONVERSI
            'estimate_const_start' => $request->estimate_const_start,
            'estimate_const_end' => $request->estimate_const_end,
            'catatan' => $request->catatan,
            'luas_proyek' => $request->luas_proyek,
            'due_date_proyek' => $request->due_date_proyek,
            
            // Nilai perhitungan
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total_setelah_diskon' => $totalSetelahDiskon,
            'ppn_persen' => $ppn,
            'jumlah' => $grandTotal,
             'partner_id' => $partnerId, // PASTIKAN INI ADA
            'user_create' => Auth::id(),
            'create_at' => now(),
        ];

        $pipeline = MstPipeline::create($pipelineData);
        
        \Log::info('Pipeline created', [
            'pipeline_id' => $pipeline->pipeline_id,
            'pipeline_code' => $pipeline->pipeline_code
        ]);

        // Create pipeline items
        if ($request->has('items') && is_array($request->items)) {
            \Log::info('Processing items', ['count' => count($request->items)]);
            
            foreach ($request->items as $index => $itemData) {
                try {
                    $jumlah = $itemData['jumlah'] ?? ($itemData['qty'] * $itemData['harga']);
                    
                   $item = new MstPipelineItems();
$item->pipeline_id = $pipeline->pipeline_id;
$item->product_id = $itemData['product_id'] ?? null;
$item->kode_produk = $itemData['kode_produk'] ?? null;
$item->nama_produk = $itemData['nama_produk'] ?? null;
$item->unit = $itemData['unit_name'] ?? null;
$item->kategori = $itemData['category_name'] ?? null;
$item->qty = $itemData['qty'] ?? null;
$item->harga = $itemData['harga'] ?? null;
$item->diskon_persen = $itemData['diskon_persen'] ?? null;
$item->diskon_nominal = $itemData['diskon_nominal'] ?? null;
$item->jumlah = $jumlah ?? null;
$item->user_create = Auth::id();
$item->create_at = now();

$item->save();
                    
                    \Log::debug('Item saved', [
                        'index' => $index,
                        'product_id' => $itemData['product_id'],
                        'item_id' => $item->pipeline_prod_id ?? 'N/A'
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Failed to save item', [
                        'index' => $index,
                        'product_id' => $itemData['product_id'],
                        'error' => $e->getMessage()
                    ]);
                    throw $e;
                }
            }
        }

        // Create pipeline stakeholders
       if ($request->has('stakeholders') && is_array($request->stakeholders)) {
    \Log::info('Processing stakeholders', ['data' => $request->stakeholders]);
    
    $stakeholdersSaved = 0;
    
    // Loop berdasarkan role (owner, arsitek, kontraktor)
    foreach ($request->stakeholders as $role => $stakeholdersByRole) {
        if (is_array($stakeholdersByRole)) {
            foreach ($stakeholdersByRole as $index => $stakeholderData) {
                // Pastikan stakeholderData adalah array dan memiliki key 'cust_id'
                if (is_array($stakeholderData) && isset($stakeholderData['cust_id'])) {
                    try {
                        $stakeholder = new MstPipelineSh();
                        $stakeholder->pipeline_id = $pipeline->pipeline_id;
                        $stakeholder->cust_id = $stakeholderData['cust_id'];
                        $stakeholder->user_create = Auth::id();
                        $stakeholder->create_at = now();
                        $stakeholder->save();
                        
                        $stakeholdersSaved++;
                        
                        \Log::debug('Stakeholder saved', [
                            'role' => $role,
                            'index' => $index,
                            'cust_id' => $stakeholderData['cust_id']
                        ]);
                    } catch (\Exception $e) {
                        \Log::error('Failed to save stakeholder', [
                            'role' => $role,
                            'index' => $index,
                            'cust_id' => $stakeholderData['cust_id'],
                            'error' => $e->getMessage()
                        ]);
                        // Jangan throw, biarkan proses lanjut ke stakeholder lain
                        // throw $e;
                    }
                } else {
                    \Log::warning('Invalid stakeholder data format', [
                        'role' => $role,
                        'data' => $stakeholderData
                    ]);
                }
            }
        }
    }
    
    \Log::info('Stakeholders saved', ['total' => $stakeholdersSaved]);
}

        // Create pipeline documents - SESUAIKAN dengan form baru
        if ($request->has('documents') && is_array($request->documents)) {
            \Log::info('Processing documents', ['count' => count($request->documents)]);
            
            foreach ($request->documents as $index => $documentData) {
                try {
                    if (isset($documentData['file']) && $documentData['file'] instanceof \Illuminate\Http\UploadedFile) {
                        $file = $documentData['file'];
                        
                        // Generate unique filename
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        
                        \Log::debug('Uploading document', [
                            'type_doc_id' => $documentData['type_doc_id'],
                            'original_name' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                            'mime' => $file->getMimeType()
                        ]);
                        
                        // Store file in storage
                        $path = $file->storeAs('pipeline-documents', $fileName, 'public');
                        
                        \Log::debug('Document uploaded', ['path' => $path]);
                        
                        // Ambil nama dokumen dari master_type_docs (opsional)
                        $typeDoc = \App\Models\MasterTypeDoc::find($documentData['type_doc_id']);
                        
                        $document = new MstPipelineDoc();
                        $document->pipeline_id = $pipeline->pipeline_id;
                        $document->type_doc_id = $documentData['type_doc_id']; // Simpan type_doc_id
                        $document->catatan = $documentData['note']; // Simpan type_doc_id
                        $document->upload_document = $path;
                        $document->user_create = Auth::id();
                        $document->create_at = now();
                        $document->save();
                        
                        \Log::debug('Document record saved', [
                            'index' => $index,
                            'type_doc_id' => $documentData['type_doc_id'],
                            'doc_id' => $document->pipeline_doc_id ?? 'N/A'
                        ]);
                    }
                } catch (\Exception $e) {
                    \Log::error('Failed to save document', [
                        'index' => $index,
                        'type_doc_id' => $documentData['type_doc_id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                    throw $e;
                }
            }
        }

        // ============ CREATE PIPELINE ACTIVITIES ============
if ($request->has('activities') && is_array($request->activities)) {
    \Log::info('Processing activities', ['count' => count($request->activities)]);
    
    foreach ($request->activities as $index => $activityData) {
        try {
            // Validasi data activity sebelum insert
            \Log::debug('Processing activity', [
                'index' => $index,
                'tanggal' => $activityData['tanggal'] ?? null,
                'type_visit_id' => $activityData['type_visit_id'] ?? null,
                'subject' => $activityData['subject'] ?? null,
                'stage' => $activityData['stage'] ?? null,
                'pf' => $activityData['pf'] ?? null,
                'user' => $activityData['user'] ?? null
            ]);
            
            // Pastikan data yang diperlukan ada
            if (empty($activityData['tanggal'])) {
                throw new \Exception("Tanggal activity tidak boleh kosong pada index {$index}");
            }
            
            if (empty($activityData['type_visit_id'])) {
                throw new \Exception("Type visit ID tidak boleh kosong pada index {$index}");
            }
            
            if (empty($activityData['subject'])) {
                throw new \Exception("Subject activity tidak boleh kosong pada index {$index}");
            }
            
            // Create activity record
            $activity = new MstPipelineAct();
            $activity->partner_id = $partnerId; // <-- INI KUNCINYA
             $activity->customer_id = $activityData['customer_id']; // <-- TAMBAHKAN INI
            $activity->pipeline_id = $pipeline->pipeline_id;
            $activity->tanggal_activity = $activityData['tanggal'];
            $activity->type_visit = $activityData['type_visit_id'];
            $activity->subject = $activityData['subject'];
            $activity->result = $activityData['result'] ?? null;
            $activity->stage = $activityData['stage'] ?? null;
            $activity->pf = isset($activityData['pf']) ? floatval($activityData['pf']) : null;
            
            // User diisi manual dari input form, jika kosong pakai user login
            $activity->user_activity = !empty($activityData['user']) 
                ? $activityData['user'] 
                : Auth::user()->name;
            $activity->save();
            
            \Log::debug('Activity saved successfully', [
                'index' => $index,
                'activity_id' => $activity->id,
                'pipeline_id' => $pipeline->pipeline_id,
                'tanggal' => $activity->tanggal_activity,
                'user' => $activity->user,
                'user_create' => $activity->user_create
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to save activity', [
                'index' => $index,
                'activity_data' => $activityData ?? null,
                'error' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine()
            ]);
            throw $e;
        }
    }
}

        DB::commit();
        
        $executionTime = microtime(true) - $startTime;
        
        \Log::info('PIPELINE STORE SUCCESS', [
            'pipeline_id' => $pipeline->pipeline_id,
            'pipeline_code' => $pipeline->pipeline_code,
            'execution_time' => round($executionTime, 2) . ' seconds',
            'items_count' => is_array($request->items) ? count($request->items) : 0,
            'stakeholders_count' => is_array($request->stakeholders) ? count($request->stakeholders) : 0,
            'documents_count' => is_array($request->documents) ? count($request->documents) : 0
        ]);
        
        \Log::info('========== PIPELINE STORE REQUEST END ==========');

        return redirect()->route('pipeline.show', $pipeline->slug)
                 ->with('success', 'Data berhasil disimpan');

    } catch (\Exception $e) {
        DB::rollBack();
        
        $executionTime = microtime(true) - $startTime;
        
        \Log::error('========== PIPELINE STORE FAILED ==========');
        \Log::error('Error Message: ' . $e->getMessage());
        \Log::error('Error Code: ' . $e->getCode());
        \Log::error('Error File: ' . $e->getFile() . ':' . $e->getLine());
        \Log::error('Error Trace: ' . $e->getTraceAsString());
        
        \Log::error('Request Data at failure:', [
            'pipeline_name' => $request->pipeline_name,
            'pipeline_code' => $request->pipeline_code,
            'pipeline_status' => $request->status,
            'bci_id' => $request->bci_id,
            'kode_wilayah_id_original' => $request->kode_wilayah_id,
            'kode_wilayah_id_converted' => $kodeWilayahId ?? null,
            'estimate_value' => $request->estimate_value,
            'diskon' => $request->diskon,
            'items_count' => is_array($request->items) ? count($request->items) : 0,
            'stakeholders_count' => is_array($request->stakeholders) ? count($request->stakeholders) : 0,
            'documents_count' => is_array($request->documents) ? count($request->documents) : 0,
            'execution_time' => round($executionTime, 2) . ' seconds',
            'user_id' => Auth::id(),
            'ip' => $request->ip()
        ]);
        
        \Log::error('========== PIPELINE STORE FAILED END ==========');

        $userMessage = 'Terjadi kesalahan saat menyimpan pipeline.';
        
        if (str_contains($e->getMessage(), 'Duplicate entry')) {
            $userMessage = 'Kode pipeline sudah digunakan. Silakan gunakan kode lain.';
        } elseif (str_contains($e->getMessage(), 'SQLSTATE[23000]') || str_contains($e->getMessage(), 'SQLSTATE[42P01]') || str_contains($e->getMessage(), 'SQLSTATE[42703]')) {
            $userMessage = 'Data yang dimasukkan tidak valid. ' . $e->getMessage();
        } elseif (str_contains($e->getMessage(), 'upload')) {
            $userMessage = 'Gagal mengupload file. Periksa kembali file anda.';
        } elseif (str_contains($e->getMessage(), 'Allowed memory')) {
            $userMessage = 'File terlalu besar. Maksimal 2MB.';
        } elseif (str_contains($e->getMessage(), 'column') && str_contains($e->getMessage(), 'does not exist')) {
            $userMessage = 'Error database: Kolom tidak ditemukan. Hubungi administrator.';
        }

        return back()->withInput()
            ->with('error', $userMessage);
    }
}

// Create Admin
public function createAdmin()
{
    $user = Auth::user();
    
    // Cek role user
    if ($user->hasRole('admin_pusat')) {
        // ========== UNTUK ADMIN PUSAT ==========

           $currentUser = $user->name; // atau $user->username
        
        // Generate pipeline code untuk admin (akan diisi via AJAX)
        $pipeline_code = '';
        
        // Ambil data SBU
        $sbus = SbuKoordinator::orderBy('nama_sbu', 'asc')->get();
        
        // Ambil semua partner (bisa difilter berdasarkan SBU nanti via AJAX)
        $partners = Partner::orderBy('nama_perusahaan', 'asc')
            ->get();
        
        // Customer (untuk admin pusat, bisa ambil semua customer atau kosong)
        $customers = collect(); // Kosong, akan diisi via AJAX setelah pilih partner
        
        $customerTypes = CustomerType::orderBy('name')->get();
        
        // Wilayah (semua)
        $wilayah = WilayahIndo::whereRaw('LENGTH(id) = 5')
            ->orderBy('nama')
            ->get()
            ->map(function($kab) {
                // Ambil kode provinsi (2 digit pertama dari id kabupaten)
                $kodeProvinsi = substr($kab->id, 0, 2);
                
                // Cari provinsi berdasarkan kode
                $provinsi = WilayahIndo::where('id', $kodeProvinsi)
                    ->where('tipe', 'provinsi')
                    ->first();
                
                $namaProvinsi = $provinsi ? $provinsi->nama : '';
                
                // Format: kode - Nama Kab/Kota, Nama Provinsi
                $kab->display_name = $kab->id . ' - ' . $kab->nama . ', ' . $namaProvinsi;
                
                return $kab;
            });
        
        // BCI
        $bciList = MstBci::orderBy('bci_stage', 'asc')->get();
        
        // Document Types
        $documentTypes = MasterTypeDoc::orderBy('nama', 'asc')->get();
        
        // Products - HANYA YANG TIPE 'main'
        $products = Product::with(['unitData', 'category'])
            ->where('tipe_produk', 'main')  // <-- TAMBAHKAN FILTER INI
            ->orderBy('nama_produk')
            ->get()
            ->map(function($product) {
                $product->unit_name = $product->unitData ? $product->unitData->unit_name : '-';
                $product->category_name = $product->kategori ? $product->kategori->name : '-';
                return $product;
            });

             $stages = MstPipelineStage::active()
            ->orderByPercent()
            ->get();
        $pfs = MstPipelinePF::active()->orderByPercent()->get(['id', 'pf_percent', 'pf_name']);
        // Visit Types
        $visitTypes = VisitType::orderBy('id', 'asc')->get();
        
        return view('pipeline.admin.create', compact(
            'sbus',
            'partners',
            'customers',
            'customerTypes',
            'wilayah',
            'products',
            'pipeline_code',
            'bciList',
            'documentTypes',
            'visitTypes',
            'stages',
            'pfs'
        ));
        
    }
}
public function storeAdmin(Request $request)
{
    // dd($request->all()); // Cara yang benar

    // Start timing for performance log
    $startTime = microtime(true);
    
    // Log request data
    \Log::info('========== PIPELINE STORE REQUEST START ==========');
    \Log::info('User', [
        'id' => Auth::id(),
        'name' => Auth::user()->name ?? 'Unknown',
        'email' => Auth::user()->email ?? 'Unknown',
        'ip' => $request->ip()
    ]);
    
    // Bersihkan format Rupiah dari input sebelum validasi
    if ($request->has('estimate_value')) {
        $cleanEstimateValue = preg_replace('/[^0-9,-]/', '', $request->estimate_value);
        $cleanEstimateValue = str_replace(',', '.', $cleanEstimateValue);
        $request->merge(['estimate_value' => $cleanEstimateValue]);
    }
    
    if ($request->has('diskon')) {
        $cleanDiskon = preg_replace('/[^0-9,-]/', '', $request->diskon);
        $cleanDiskon = str_replace(',', '.', $cleanDiskon);
        $request->merge(['diskon' => $cleanDiskon]);
    }
    
    // Untuk kode wilayah - ambil hanya angka pertama jika kolom integer
    $kodeWilayahId = $request->kode_wilayah_id;
    if ($request->filled('kode_wilayah_id')) {
        preg_match('/^\d+/', $request->kode_wilayah_id, $matches);
        $kodeWilayahId = $matches[0] ?? null;
        
        \Log::info('Wilayah conversion', [
            'original' => $request->kode_wilayah_id,
            'converted' => $kodeWilayahId
        ]);
    }
    
    \Log::info('Request Data Summary', [
        'pipeline_name' => $request->pipeline_name,
        'pipeline_code' => $request->pipeline_code,
        'status' => $request->status,
        'bci_stage_id' => $request->bci_id,
        'estimate_value_clean' => $request->estimate_value,
        'diskon_clean' => $request->diskon,
        'items_count' => is_array($request->items) ? count($request->items) : 0,
        'stakeholders_count' => is_array($request->stakeholders) ? count($request->stakeholders) : 0,
        'documents_count' => is_array($request->documents) ? count($request->documents) : 0,
        'kode_wilayah_id_original' => $request->kode_wilayah_id,
        'kode_wilayah_id_converted' => $kodeWilayahId
    ]);

    try {

     $numericFields = ['estimate_value', 'diskon', 'subtotal', 'total_setelah_diskon', 'ppn_persen', 'jumlah'];
    
    foreach ($numericFields as $field) {
        if ($request->has($field) && $request->$field === '') {
            $request->merge([$field => null]);
        }
    }
        // Validate request
        \Log::debug('Starting validation...');
        
        $validated = $request->validate([
            'pipeline_name' => 'required|string|max:200',
            'pipeline_code' => 'required|string|max:20|unique:mst_pipeline,pipeline_code',
            'status' => 'required|in:new,op',
            'projectreg_name' => 'nullable|string|max:200',
            'projectreg_type' => 'nullable|in:B,O,L,W,S', // Ubah dari '1,2,3' menjadi 'B,O'
            'kode_wilayah_id' => 'nullable|string|max:50',
            'collaboration' => 'nullable|in:Y,N',
            'alamat_proyek' => 'nullable|string',
            'bci_stage_id' => 'nullable|exists:mst_bci,id', // Validasi ke tabel mst_bci
            'estimate_value' => 'nullable|numeric|min:0',
            'suggested_product' => 'nullable|array', // Ubah dari string ke array
            'suggested_product.*' => 'nullable|string|max:255',
            'estimate_const_start' => 'nullable|date',
            'estimate_const_end' => 'nullable|date|after_or_equal:estimate_const_start',
            'catatan' => 'nullable|string',
            'luas_proyek' => 'nullable|string',
            'diskon' => 'nullable|numeric|min:0',
            
            // Items validation
           'items' => 'nullable|array',
'items.*.product_id' => 'nullable|exists:products,id',
'items.*.qty' => 'nullable|numeric|min:1',
'items.*.harga' => 'nullable|numeric|min:0',
'items.*.diskon_persen' => 'nullable|numeric|min:0|max:100',
'items.*.diskon_nominal' => 'nullable|numeric|min:0',
'items.*.jumlah' => 'nullable|numeric|min:0',
            
            // Stakeholders validation
             // 🔥 BUAT STAKEHOLDER TIDAK REQUIRED 🔥
    'stakeholders' => 'nullable|array',
    'stakeholders.owner' => 'nullable|array',
    'stakeholders.owner.*.cust_id' => 'nullable|exists:customers,id',
    'stakeholders.arsitek' => 'nullable|array',
    'stakeholders.arsitek.*.cust_id' => 'nullable|exists:customers,id',
    'stakeholders.kontraktor' => 'nullable|array',
    'stakeholders.kontraktor.*.cust_id' => 'nullable|exists:customers,id',
            
            // Documents validation - SESUAIKAN dengan form baru
            'documents' => 'nullable|array',
            'documents.*.type_doc_id' => 'required|exists:master_type_docs,id',
            'documents.*.file' => 'required|file|max:2048|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx',

            
// Tambahkan validasi untuk activities
'activities' => 'nullable|array',
'activities.*.tanggal' => 'required|date',
'activities.*.customer_id' => 'required|exists:customers,id', // <-- TAMBAHKAN INI
'activities.*.type_visit_id' => 'required|exists:visit_type,id',
'activities.*.subject' => 'required|string|max:50',
'activities.*.stage' => [
    'nullable',
    'exists:mst_pipeline_stage,id'  // validasi ID stage
],
'activities.*.result' => 'nullable|string',
'activities.*.pf' => 'nullable|exists:mst_pipeline_pf,id',
'activities.*.user' => 'nullable|string|max:100',
'activities.*.partner_id' => 'nullable|exists:partners,id', // Tambahkan ini
        ]);

        \Log::info('Validation passed successfully');

    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('VALIDATION FAILED', [
            'errors' => $e->errors(),
            'pipeline_code' => $request->pipeline_code,
            'user_id' => Auth::id()
        ]);
        
        throw $e;
    }

    \Log::info('Stakeholders REQUEST data:', $request->all());

    try {
        DB::beginTransaction();
        \Log::debug('Database transaction started');

        // Generate slug dari pipeline_name
        $slug = Str::random(16);
        
        $count = MstPipeline::where('slug', 'like', $slug . '%')->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
            \Log::debug('Slug modified', ['old' => Str::slug($request->pipeline_name), 'new' => $slug]);
        }

        // Hitung subtotal dari items
        $subtotal = 0;
        if ($request->has('items') && is_array($request->items)) {
            foreach ($request->items as $item) {
                $subtotal += floatval($item['jumlah'] ?? 0);
            }
        }

        // Hitung total setelah diskon
        $diskon = floatval($request->diskon ?? 0);
        $totalSetelahDiskon = $subtotal - $diskon;
        
        // Hitung PPN 11%
        $ppn = $totalSetelahDiskon * 0.11;
        $grandTotal = $totalSetelahDiskon + $ppn;
        
        \Log::debug('Financial calculations', [
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total_setelah_diskon' => $totalSetelahDiskon,
            'ppn' => $ppn,
            'grand_total' => $grandTotal
        ]);

        

        $suggestedProduct = $request->suggested_product;
if (is_array($suggestedProduct)) {
    // Gabungkan dengan koma
    $suggestedProduct = implode(', ', array_filter($suggestedProduct));
} elseif (is_string($suggestedProduct)) {
    $suggestedProduct = $suggestedProduct;
} else {
    $suggestedProduct = null;
}
$partnerId = $request->partner_id ?? Auth::user()->partner_id;
        // Create pipeline - HAPUS bci_stage_id dan bci_status_id
        $pipelineData = [
            'pipeline_name' => $request->pipeline_name,
            'pipeline_code' => $request->pipeline_code,
            'pipeline_status' => $request->status,
            'slug' => $slug,
            'projectreg_name' => $request->projectreg_name,
            'projectreg_type' => $request->projectreg_type,
            'kode_wilayah_id' =>  $request->kode_wilayah_id,
            'collaboration' => $request->collaboration ?? 'N',
            'alamat_proyek' => $request->alamat_proyek,
            'bci_stage_id' => $request->bci_id, // CUKUP INI SAJA
            'bci_id' => $request->bci_id_manual, // CUKUP INI SAJA
            'estimate_value' => $request->estimate_value,
            'suggested_product' => $suggestedProduct, // <-- PAKAI YANG SUDAH DIKONVERSI
            'estimate_const_start' => $request->estimate_const_start,
            'estimate_const_end' => $request->estimate_const_end,
            'catatan' => $request->catatan,
            'luas_proyek' => $request->luas_proyek,
            'due_date_proyek' => $request->due_date_proyek,
            
            // Nilai perhitungan
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total_setelah_diskon' => $totalSetelahDiskon,
            'ppn_persen' => $ppn,
            'jumlah' => $grandTotal,
             'partner_id' => $partnerId, // PASTIKAN INI ADA
            'user_create' => Auth::id(),
            'create_at' => now(),
        ];

        $pipeline = MstPipeline::create($pipelineData);
        
        \Log::info('Pipeline created', [
            'pipeline_id' => $pipeline->pipeline_id,
            'pipeline_code' => $pipeline->pipeline_code
        ]);

        // Create pipeline items
        if ($request->has('items') && is_array($request->items)) {
            \Log::info('Processing items', ['count' => count($request->items)]);
            
            foreach ($request->items as $index => $itemData) {
                try {
                    $jumlah = $itemData['jumlah'] ?? ($itemData['qty'] * $itemData['harga']);
                    
                   $item = new MstPipelineItems();
$item->pipeline_id = $pipeline->pipeline_id;
$item->product_id = $itemData['product_id'] ?? null;
$item->kode_produk = $itemData['kode_produk'] ?? null;
$item->nama_produk = $itemData['nama_produk'] ?? null;
$item->unit = $itemData['unit_name'] ?? null;
$item->kategori = $itemData['category_name'] ?? null;
$item->qty = $itemData['qty'] ?? null;
$item->harga = $itemData['harga'] ?? null;
$item->diskon_persen = $itemData['diskon_persen'] ?? null;
$item->diskon_nominal = $itemData['diskon_nominal'] ?? null;
$item->jumlah = $jumlah ?? null;
$item->user_create = Auth::id();
$item->create_at = now();

$item->save();
                    
                    \Log::debug('Item saved', [
                        'index' => $index,
                        'product_id' => $itemData['product_id'],
                        'item_id' => $item->pipeline_prod_id ?? 'N/A'
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Failed to save item', [
                        'index' => $index,
                        'product_id' => $itemData['product_id'],
                        'error' => $e->getMessage()
                    ]);
                    throw $e;
                }
            }
        }

        // Create pipeline stakeholders
        if ($request->has('stakeholders') && is_array($request->stakeholders)) {
    \Log::info('Processing stakeholders', ['data' => $request->stakeholders]);
    
    // Loop berdasarkan role (owner, arsitek, kontraktor)
    foreach ($request->stakeholders as $role => $stakeholdersByRole) {
        // Loop berdasarkan index (1, 2, 3, ...)
        if (is_array($stakeholdersByRole)) {
            foreach ($stakeholdersByRole as $index => $stakeholderData) {
                // Pastikan $stakeholderData adalah array dan memiliki key 'cust_id'
                if (is_array($stakeholderData) && isset($stakeholderData['cust_id'])) {
                    try {
                        $stakeholder = new MstPipelineSh();
                        $stakeholder->pipeline_id = $pipeline->pipeline_id;
                        $stakeholder->cust_id = $stakeholderData['cust_id'];
                        $stakeholder->user_create = Auth::id();
                        $stakeholder->create_at = now();
                        $stakeholder->save();
                        
                        \Log::info('Stakeholder saved', [
                            'role' => $role,
                            'index' => $index,
                            'cust_id' => $stakeholderData['cust_id']
                        ]);
                    } catch (\Exception $e) {
                        \Log::error('Failed to save stakeholder', [
                            'role' => $role,
                            'index' => $index,
                            'cust_id' => $stakeholderData['cust_id'],
                            'error' => $e->getMessage()
                        ]);
                        // Jangan throw, biarkan proses lanjut ke stakeholder lain
                        // throw $e;
                    }
                } else {
                    \Log::warning('Invalid stakeholder data format', [
                        'role' => $role,
                        'data' => $stakeholderData
                    ]);
                }
            }
        }
    }
    
    \Log::info('Stakeholders processing completed');
}
        // Create pipeline documents - SESUAIKAN dengan form baru
        if ($request->has('documents') && is_array($request->documents)) {
            \Log::info('Processing documents', ['count' => count($request->documents)]);
            
            foreach ($request->documents as $index => $documentData) {
                try {
                    if (isset($documentData['file']) && $documentData['file'] instanceof \Illuminate\Http\UploadedFile) {
                        $file = $documentData['file'];
                        
                        // Generate unique filename
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        
                        \Log::debug('Uploading document', [
                            'type_doc_id' => $documentData['type_doc_id'],
                            'original_name' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                            'mime' => $file->getMimeType()
                        ]);
                        
                        // Store file in storage
                        $path = $file->storeAs('pipeline-documents', $fileName, 'public');
                        
                        \Log::debug('Document uploaded', ['path' => $path]);
                        
                        // Ambil nama dokumen dari master_type_docs (opsional)
                        $typeDoc = \App\Models\MasterTypeDoc::find($documentData['type_doc_id']);
                        
                        $document = new MstPipelineDoc();
                        $document->pipeline_id = $pipeline->pipeline_id;
                        $document->type_doc_id = $documentData['type_doc_id']; // Simpan type_doc_id
                        $document->catatan = $documentData['note']; // Simpan type_doc_id
                        $document->upload_document = $path;
                        $document->user_create = Auth::id();
                        $document->create_at = now();
                        $document->save();
                        
                        \Log::debug('Document record saved', [
                            'index' => $index,
                            'type_doc_id' => $documentData['type_doc_id'],
                            'doc_id' => $document->pipeline_doc_id ?? 'N/A'
                        ]);
                    }
                } catch (\Exception $e) {
                    \Log::error('Failed to save document', [
                        'index' => $index,
                        'type_doc_id' => $documentData['type_doc_id'] ?? null,
                        'error' => $e->getMessage()
                    ]);
                    throw $e;
                }
            }
        }

        // ============ CREATE PIPELINE ACTIVITIES ============
if ($request->has('activities') && is_array($request->activities)) {
    \Log::info('Processing activities', ['count' => count($request->activities)]);
    
    foreach ($request->activities as $index => $activityData) {
        try {
            // Validasi data activity sebelum insert
            \Log::debug('Processing activity', [
                'index' => $index,
                'tanggal' => $activityData['tanggal'] ?? null,
                'type_visit_id' => $activityData['type_visit_id'] ?? null,
                'subject' => $activityData['subject'] ?? null,
                'stage' => $activityData['stage'] ?? null,
                'pf' => $activityData['pf'] ?? null,
                'user' => $activityData['user'] ?? null
            ]);
            
            // Pastikan data yang diperlukan ada
            if (empty($activityData['tanggal'])) {
                throw new \Exception("Tanggal activity tidak boleh kosong pada index {$index}");
            }
            
            if (empty($activityData['type_visit_id'])) {
                throw new \Exception("Type visit ID tidak boleh kosong pada index {$index}");
            }
            
            if (empty($activityData['subject'])) {
                throw new \Exception("Subject activity tidak boleh kosong pada index {$index}");
            }
            
            // Create activity record
            $activity = new MstPipelineAct();
            $activity->partner_id = $partnerId; // <-- INI KUNCINYA
             $activity->customer_id = $activityData['customer_id']; // <-- TAMBAHKAN INI
            $activity->pipeline_id = $pipeline->pipeline_id;
            $activity->tanggal_activity = $activityData['tanggal'];
            $activity->type_visit = $activityData['type_visit_id'];
            $activity->subject = $activityData['subject'];
            $activity->result = $activityData['result'] ?? null;
            $activity->stage = $activityData['stage'] ?? null;
            $activity->pf = isset($activityData['pf']) ? floatval($activityData['pf']) : null;
            
            // User diisi manual dari input form, jika kosong pakai user login
            $activity->user_activity = !empty($activityData['user']) 
                ? $activityData['user'] 
                : Auth::user()->name;
            $activity->save();
            
            \Log::debug('Activity saved successfully', [
                'index' => $index,
                'activity_id' => $activity->id,
                'pipeline_id' => $pipeline->pipeline_id,
                'tanggal' => $activity->tanggal_activity,
                'user' => $activity->user,
                'user_create' => $activity->user_create
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to save activity', [
                'index' => $index,
                'activity_data' => $activityData ?? null,
                'error' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine()
            ]);
            throw $e;
        }
    }
}

        DB::commit();
        
        $executionTime = microtime(true) - $startTime;
        
        \Log::info('PIPELINE STORE SUCCESS', [
            'pipeline_id' => $pipeline->pipeline_id,
            'pipeline_code' => $pipeline->pipeline_code,
            'execution_time' => round($executionTime, 2) . ' seconds',
            'items_count' => is_array($request->items) ? count($request->items) : 0,
            'stakeholders_count' => is_array($request->stakeholders) ? count($request->stakeholders) : 0,
            'documents_count' => is_array($request->documents) ? count($request->documents) : 0
        ]);
        
        \Log::info('========== PIPELINE STORE REQUEST END ==========');

        return redirect()->route('pipeline.show', $pipeline->slug)
                 ->with('success', 'Data berhasil disimpan');

    } catch (\Exception $e) {
        DB::rollBack();
        
        $executionTime = microtime(true) - $startTime;
        
        \Log::error('========== PIPELINE STORE FAILED ==========');
        \Log::error('Error Message: ' . $e->getMessage());
        \Log::error('Error Code: ' . $e->getCode());
        \Log::error('Error File: ' . $e->getFile() . ':' . $e->getLine());
        \Log::error('Error Trace: ' . $e->getTraceAsString());
        
        \Log::error('Request Data at failure:', [
            'pipeline_name' => $request->pipeline_name,
            'pipeline_code' => $request->pipeline_code,
            'pipeline_status' => $request->status,
            'bci_id' => $request->bci_id,
            'kode_wilayah_id_original' => $request->kode_wilayah_id,
            'kode_wilayah_id_converted' => $kodeWilayahId ?? null,
            'estimate_value' => $request->estimate_value,
            'diskon' => $request->diskon,
            'items_count' => is_array($request->items) ? count($request->items) : 0,
            'stakeholders_count' => is_array($request->stakeholders) ? count($request->stakeholders) : 0,
            'documents_count' => is_array($request->documents) ? count($request->documents) : 0,
            'execution_time' => round($executionTime, 2) . ' seconds',
            'user_id' => Auth::id(),
            'ip' => $request->ip()
        ]);
        
        \Log::error('========== PIPELINE STORE FAILED END ==========');

        $userMessage = 'Terjadi kesalahan saat menyimpan pipeline.';
        
        if (str_contains($e->getMessage(), 'Duplicate entry')) {
            $userMessage = 'Kode pipeline sudah digunakan. Silakan gunakan kode lain.';
        } elseif (str_contains($e->getMessage(), 'SQLSTATE[23000]') || str_contains($e->getMessage(), 'SQLSTATE[42P01]') || str_contains($e->getMessage(), 'SQLSTATE[42703]')) {
            $userMessage = 'Data yang dimasukkan tidak valid. ' . $e->getMessage();
        } elseif (str_contains($e->getMessage(), 'upload')) {
            $userMessage = 'Gagal mengupload file. Periksa kembali file anda.';
        } elseif (str_contains($e->getMessage(), 'Allowed memory')) {
            $userMessage = 'File terlalu besar. Maksimal 2MB.';
        } elseif (str_contains($e->getMessage(), 'column') && str_contains($e->getMessage(), 'does not exist')) {
            $userMessage = 'Error database: Kolom tidak ditemukan. Hubungi administrator.';
        }

        return back()->withInput()
            ->with('error', $userMessage);
    }
}
public function editActivity($id)
{
    try {
        $activity = MstPipelineAct::with(['visitType', 'customer'])->findOrFail($id);
        
        // Ambil due_date dari pipeline
        $pipeline = MstPipeline::find($activity->pipeline_id);
   $dueDate = $pipeline && $pipeline->due_date_proyek 
            ? \Carbon\Carbon::parse($pipeline->due_date_proyek)->format('Y-m-d') 
            : null;
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $activity->id,
                 'tanggal_activity' => $activity->tanggal_activity 
            ? \Carbon\Carbon::parse($activity->tanggal_activity)->format('Y-m-d') 
            : null,
                'type_visit' => $activity->type_visit,
                'subject' => $activity->subject,
                'result' => $activity->result,
                'stage' => $activity->stage,
                'pf' => $activity->pf,
                'due_date' => $dueDate,
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Activity tidak ditemukan'
        ], 404);
    }
}
public function updateActivity(Request $request, $id)
{
    try {
        $activity = MstPipelineAct::findOrFail($id);
        
        // Cek permission: hanya bisa edit jika activity milik pipeline sendiri atau admin
        $user = Auth::user();
        $isOwnPipeline = ($activity->pipeline_id == $request->pipeline_id);
        
        if (!$isOwnPipeline && !in_array($user->role, ['admin_pusat', 'super_admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengedit activity ini'
            ], 403);
        }
        
        $request->validate([
            'tanggal_activity' => 'required|date',
            'type_visit' => 'required|string',
            'subject' => 'required|string|max:255',
            'result' => 'nullable|string',
            'stage' => 'nullable|exists:mst_pipeline_stage,id',
            'pf' => 'nullable|string',
        ]);
        
        $activity->update([
            'tanggal_activity' => $request->tanggal_activity,
            'type_visit' => $request->type_visit,
            'subject' => $request->subject,
            'result' => $request->result,
            'stage' => $request->stage,
            'pf' => $request->pf,
            'user_activity' => Auth::user()->name . ' (edited)',
        ]);
        
        // Update pipeline jika ada
        $pipeline = MstPipeline::find($activity->pipeline_id);
        if ($pipeline) {
            $updateData = [];
            
            // Update due_date jika ada
            if ($request->has('due_date') && $request->due_date) {
                $updateData['due_date_proyek'] = $request->due_date;
            }
            
            // Update pf
            if ($request->has('pf')) {
                $updateData['pipeline_pf'] = $request->pf;
            }
            
            // Update stage dan cek apakah win/lose untuk update pipeline_status
            if ($request->has('stage') && $request->stage) {
                $updateData['pipeline_stage'] = $request->stage;
                
                // Ambil nama stage dari ID stage yang dipilih
                $stageModel = \App\Models\MstPipelineStage::find($request->stage);
                if ($stageModel) {
                    $stageName = strtolower(trim($stageModel->stage_name));
                    
                    // Jika stage_name = 'lose', update pipeline_status menjadi 'lose'
                    if ($stageName === 'lose') {
                        $updateData['pipeline_status'] = 'lose';
                    }
                    // Jika stage_name = 'win', update pipeline_status menjadi 'win'
                    elseif ($stageName === 'win') {
                        $updateData['pipeline_status'] = 'win';
                    }
                }
            }
            
            if (!empty($updateData)) {
                $pipeline->update($updateData);
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Activity berhasil diupdate',
            'data' => $activity
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengupdate activity: ' . $e->getMessage()
        ], 500);
    }
}
}