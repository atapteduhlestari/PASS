<?php

namespace App\Http\Controllers;

use App\Helpers\ProjectRegHelper;

use Illuminate\Http\Request;
use App\Models\ProjectRegister;
use App\Models\WilayahIndo;
use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\MasterTypeDoc;
use App\Models\Partner;
use App\Models\MstBci;
use App\Models\Product;
use App\Models\MstPipeline;
use App\Models\MstPipelineSh;
use App\Models\MstPipelineDoc;
use App\Models\MstBciStatus;
use App\Models\SbuKoordinator;
use App\Models\ProjectRegisterStackholder;
use App\Models\ProjectRegisterShRequest;
use App\Models\ProjectRegisterRequest;
use App\Models\ProjectRegisterDocument;
use Illuminate\Support\Facades\Storage; // <-- TAMBAHKAN INI
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log; // TAMBAHKAN INI

class ProjectRegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    // Ambil semua kabupaten/kota
    $kabkotas = WilayahIndo::where('tipe', 'kabkota')->orderBy('nama')->get();
    
    // Ambil semua provinsi
    $provinces = WilayahIndo::where('tipe', 'provinsi')->get()->keyBy('id');
    
    // Kelompokkan kabupaten/kota berdasarkan provinsi
    $groupedWilayah = [];
    foreach ($kabkotas as $kabkota) {
        $provinceCode = substr($kabkota->id, 0, 2);
        $provinceName = $provinces[$provinceCode]->nama ?? $provinceCode;
        
        $groupedWilayah[] = [
            'id' => $kabkota->id,
            'display_name' => $kabkota->id . ' - ' . $kabkota->nama . ', ' . $provinceName
        ];
    }
  
    
    return view('project_register.index', compact('groupedWilayah'));
}
    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    // Ambil semua wilayah
    $wilayah = WilayahIndo::orderBy('id')->get();
    
    // Debug: cek data wilayah
    \Log::info('Wilayah data:', ['count' => $wilayah->count(), 'sample' => $wilayah->first()]);

    $customers = Customer::with(['customerType', 'partner.provinsi', 'partner.kabupaten', 'sbuKoordinator'])
                    ->get();

    $customerTypes = CustomerType::orderBy('name')->get();
    $sbuKoordinator = SbuKoordinator::all();
  $sbuKoordinatorWithWilayah = SbuKoordinator::with('provinsis')->get();
   $documentTypes = MasterTypeDoc::where('type_transaksi', 'PR')->orderBy('nama', 'asc')->get();

    // Ambil data BCI
    $bciStages = MstBci::orderBy('bci_stage', 'asc')->get();
    $bciStatuses = MstBciStatus::with('bciStage')->orderBy('order', 'asc')->get();

    $products = Product::orderBy('nama_produk')->get(['nama_produk', 'id']);

      // BUAT MAPPING PROVINSI KE SBU
    $provinsiToSbu = [];
    foreach ($sbuKoordinatorWithWilayah as $sbu) {
        foreach ($sbu->provinsis as $provinsi) {
            $provinsiToSbu[$provinsi->id] = [
                'sbu_id' => $sbu->id,
                'sbu_nama' => $sbu->nama_sbu
            ];
        }
    }
    
    try {
        $projectCode = \App\Helpers\ProjectRegHelper::generateProjectCode();
        \Log::info('Generated Project Code: ' . $projectCode);
    } catch (\Exception $e) {
        $projectCode = 'PR-TEMP-' . date('YmdHis');
        \Log::error('Error generating project code: ' . $e->getMessage());
    }

    $partners = Partner::with(['provinsi', 'kabupaten'])->orderBy('nama_perusahaan')->get();

    return view('project_register.create', compact(
        'wilayah',
        'customers',
        'customerTypes',
        'partners',
        'sbuKoordinatorWithWilayah',
        'sbuKoordinator',
        'projectCode',
        'documentTypes',
        'bciStages',
        'bciStatuses',
        'products',
         'provinsiToSbu' // TAMBAHKAN INI
    ));
}
public function getBciStatus($bciStageId)
{
    try {
        $statuses = MstBciStatus::where('bci_stage_id', $bciStageId)
                    ->where('is_active', true)
                    ->orderBy('order', 'asc')
                    ->get(['id', 'bci_status_name']);
        
        return response()->json([
            'success' => true,
            'statuses' => $statuses
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data status',
            'error' => $e->getMessage()
        ], 500);
    }
}
    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    // LOG SEMUA DATA YANG MASUK
    \Log::info('=== STORE PROJECT START ===');
    \Log::info('Request data:', $request->all());
    \Log::info('User ID: ' . Auth::id());
    
    // Log khusus untuk stakeholder
    if ($request->has('stakeholder_customer_id')) {
        \Log::info('Stakeholder data found:', [
            'stakeholder_customer_id' => $request->stakeholder_customer_id,
            'stakeholder_partner_id' => $request->stakeholder_partner_id,
        ]);
    } else {
        \Log::info('No stakeholder data');
    }
    
    // Log khusus untuk document
    if ($request->hasFile('doc_file')) {
        $files = [];
        foreach ($request->file('doc_file') as $key => $file) {
            if ($file && $file->isValid()) {
                $files[] = [
                    'key' => $key,
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType(),
                    'type_doc_id' => $request->doc_type_id[$key] ?? null,
                ];
            }
        }
        \Log::info('Document files:', $files);
    } else {
        \Log::info('No document files');
    }
    
    // Validasi
    $request->validate([
        'projectreg_name' => 'required|string|max:255',
        'projectreg_type' => 'required|in:B,O,L,W,S',
        'kode_wilayah_id' => 'required|string|max:10',
        'bci_id_code' => 'nullable|string', // BCI ID manual
        'bci_id' => 'nullable|exists:mst_bci,id', // BCI Stage dari dropdown
        'estimate_const_start' => 'required|date',
        'estimate_const_end' => 'required|date|after_or_equal:estimate_const_start',
        'collaboration' => 'required|in:C,N,P',
         'suggested_product' => 'nullable|array',
    'suggested_product.*' => 'nullable|string|max:255',
        
        // Validasi stakeholder
        'stakeholder_customer_id' => 'nullable|array',
        'stakeholder_customer_id.*' => 'nullable|integer|exists:customers,id',
        'stakeholder_partner_id' => 'nullable|array',
        'stakeholder_partner_id.*' => 'nullable|integer|exists:partners,id',
        
        // Validasi document
        'doc_type_id' => 'nullable|array',
        'doc_type_id.*' => 'nullable|integer|exists:master_type_docs,id',
        'doc_file' => 'nullable|array',
        'doc_file.*' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:5120',
    ], [
        'estimate_const_end.after_or_equal' => 'Tanggal berakhir harus setelah atau sama dengan tanggal mulai',
        'collaboration.required' => 'Status kolaborasi harus dipilih',
        'collaboration.in' => 'Status kolaborasi tidak valid',
    ]);

    try {
        DB::beginTransaction();
        
        // ============ HITUNG COLLABORATION SEBELUM SAVE ============
        $collaboration = 'P'; // Default Proses
        
        // Cek apakah ada stakeholder
        if ($request->has('stakeholder_customer_id') && is_array($request->stakeholder_customer_id)) {
            $stakeholderPartnerIds = [];
            
            // Kumpulkan semua partner_id dari stakeholder
            foreach ($request->stakeholder_customer_id as $key => $customerId) {
                if (!empty($customerId)) {
                    $partnerId = $request->stakeholder_partner_id[$key] ?? null;
                    if ($partnerId) {
                        $stakeholderPartnerIds[] = $partnerId;
                    }
                }
            }
            
            // Hapus nilai kosong
            $stakeholderPartnerIds = array_filter($stakeholderPartnerIds);
            
            if (count($stakeholderPartnerIds) > 0) {
                // Ambil partner_wilayah_id dari request
                $projectPartnerId = $request->partner_wilayah_id;
                
                // Cek apakah semua stakeholder partner sama dengan project partner
                $allSame = true;
                foreach ($stakeholderPartnerIds as $stakeholderPartnerId) {
                    if ($stakeholderPartnerId != $projectPartnerId) {
                        $allSame = false;
                        break;
                    }
                }
                
                if ($allSame) {
                    $collaboration = 'N'; // Tidak kolaborasi (partner sama semua)
                } else {
                    $collaboration = 'C'; // Kolaborasi (ada partner yang beda)
                }
            }
        }
        
        \Log::info('Calculated collaboration: ' . $collaboration);
        
        // GENERATE PROJECT CODE
        $projectCode = \App\Helpers\ProjectRegHelper::generateProjectCode();
        
        $suggestedProduct = $request->suggested_product;
        if (is_array($suggestedProduct)) {
            $suggestedProduct = implode(', ', array_filter($suggestedProduct));
        }
        // CEK DATA SEBELUM CREATE
        $data = [
            'projectreg_code' => $projectCode,
            'projectreg_name' => $request->projectreg_name,
            'projectreg_type' => $request->projectreg_type,
            'bci_stage_id' => $request->bci_id, // Ini adalah ID dari tabel mst_bci
            'bci_id' => $request->bci_id_code, // BCI ID manual
            // 'bci_stage' => null, // Tidak perlu, ambil dari relasi
            'bci_status_id' => $request->bci_status_id, // Tidak perlu, ambil dari relasi
            'catatan' => $request->catatan,
            'alamat_proyek' => $request->alamat_proyek,
            'kode_wilayah_id' => $request->kode_wilayah_id,
            'partner_wilayah_id' =>$request->partner_wilayah_id,
            'suggested_product' => $suggestedProduct, // <-- INI YANG DIUBAH
            'estimate_value' => $request->estimate_value,
            'estimate_const_start' => $request->estimate_const_start,
            'estimate_const_end' => $request->estimate_const_end,
            'luas_proyek' => $request->luas_proyek,
            'collaboration' => $request->collaboration, // <-- PAKAI HASIL HITUNG
             'user_date' => Auth::id(), // TAMBAHKAN INI
            'user_update' => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
        
        if ($request->filled('request_id')) {
        // Update status request menjadi approved
        $projectRequest = ProjectRegisterRequest::find($request->request_id);
        if ($projectRequest) {
            $projectRequest->update([
                'status' => 'approved',
                'updated_at' => now(),
            ]);
        }
        }

        \Log::info('Project data to save:', $data);

        // 1. Simpan project register
        $project = ProjectRegister::create($data);
        
        \Log::info('Project saved with ID: ' . ($project->id ?? 'null'));
        
        if (!$project || !$project->id) {
            throw new \Exception('Gagal menyimpan project - tidak mendapatkan ID');
        }

        // 2. Simpan stakeholder
        if ($request->has('stakeholder_customer_id') && is_array($request->stakeholder_customer_id)) {
            \Log::info('Processing stakeholders for project ID: ' . $project->id);
            
            foreach ($request->stakeholder_customer_id as $key => $customerId) {
                if (!empty($customerId)) {
                    // CEK customer
                    $customerExists = \DB::table('customers')->where('id', $customerId)->exists();
                    \Log::info('Customer ID: ' . $customerId . ' exists: ' . ($customerExists ? 'Yes' : 'No'));
                    
                    if (!$customerExists) {
                        throw new \Exception('Customer dengan ID ' . $customerId . ' tidak ditemukan');
                    }

                    $partnerId = isset($request->stakeholder_partner_id[$key]) ? $request->stakeholder_partner_id[$key] : null;
                    $sendStatus = 'N'; // Default Belum Kirim
                    $stakeholderData = [
                        'projectreg_id' => $project->id,
                        'customers_id' => $customerId,
                        'partner_id' => $partnerId, // Simpan partner_id
                        'send_status' => $sendStatus,
                        'user_date' => Auth::id(), // TAMBAHKAN INI
                        'user_update' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    
                    \Log::info('Saving stakeholder:', $stakeholderData);
                    
                    $stakeholder = ProjectRegisterStackholder::create($stakeholderData);
                    \Log::info('Stakeholder saved with ID: ' . ($stakeholder->id ?? 'null'));
                }
            }
        } else {
            \Log::info('No stakeholders to save');
        }

        // 3. Simpan dokumen
        if ($request->hasFile('doc_file')) {
            \Log::info('Processing documents for project ID: ' . $project->id);
            
            foreach ($request->file('doc_file') as $key => $file) {
                if ($file && $file->isValid()) {
                    \Log::info('Processing file ' . $key . ': ' . $file->getClientOriginalName());
                    
                    // Generate nama file unik
                    $fileName = time() . '_' . $key . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('project_documents', $fileName, 'public');
                    
                    \Log::info('File saved to: ' . $filePath);
                    
                    // Ambil type_doc_id dari request
                    $typeDocId = isset($request->doc_type_id[$key]) ? $request->doc_type_id[$key] : null;
                     $catatan = isset($request->doc_note[$key]) ? $request->doc_note[$key] : null;
                    $docData = [
                        'projectreg_id' => $project->id,
                        'type_doc_id' => $typeDocId,
                        'upload_document' => $filePath,
                        'catatan' => $catatan,  // <-- TAMBAHKAN INI
                         'user_date' => Auth::id(), // TAMBAHKAN INI
                        'user_update' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    
                    \Log::info('Saving document:', $docData);
                    
                    $document = ProjectRegisterDocument::create($docData);
                    \Log::info('Document saved with ID: ' . ($document->id ?? 'null'));
                }
            }
        } else {
            \Log::info('No documents to save');
        }

        DB::commit();
        \Log::info('Transaction committed successfully');

       return redirect()
    ->route('admin-proyek.projects.show', $project->slug)
    ->with('success', 'Project berhasil ditambahkan');

    } catch (\Illuminate\Database\QueryException $e) {
        DB::rollBack();
        \Log::error('=== DATABASE ERROR ===');
        \Log::error('Message: ' . $e->getMessage());
        \Log::error('SQL: ' . $e->getSql());
        \Log::error('Bindings: ' . json_encode($e->getBindings()));
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan database: ' . $e->getMessage());
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('=== GENERAL ERROR ===');
        \Log::error('Message: ' . $e->getMessage());
        \Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
        \Log::error('Trace: ' . $e->getTraceAsString());
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
    /**
     * Display the specified resource.
     */
 public function show(string $slug)
{
    $project = ProjectRegister::where('slug', $slug)
        ->with([
            'wilayah',
            'bci', // BCI Stage
            'bciStatus', // BCI Status (TAMBAHKAN INI)
            'stakeholders.customer.customerType',
            'stakeholders.customer.partner',
            'documents',
            'createdBy',
            'updatedBy',
            'documents.documentType',
        ])
        ->firstOrFail();
    
    return view('project_register.show', compact('project'));
}
    /**
     * Show the form for editing the specified resource.
     */
public function edit(string $slug)
{
    // Cari project berdasarkan slug dengan relasi yang diperlukan
    $project = ProjectRegister::with([
        'documents.documentType', 
        'stakeholders.customer.customerType',
        'stakeholders.customer.partner.provinsi',
        'stakeholders.customer.partner.kabupaten',
        'stakeholders.customer.sbuKoordinator',
        'bci',      // 🔥 TAMBAHKAN RELASI BCI STAGE
        'bciStatus'      // 🔥 TAMBAHKAN RELASI BCI STATUS
    ])->where('slug', $slug)->firstOrFail();
    
    // Ambil send_status dari stakeholder pertama
    $firstStakeholder = $project->stakeholders->first();
    $sendStatus = $firstStakeholder ? $firstStakeholder->send_status : null;
    $canDelete = ($sendStatus == 'N');
    
    // AMBIL SEMUA WILAYAH
    $wilayah = WilayahIndo::orderBy('id')->get();
    
    // 🔥 AMBIL BCI STAGE LIST (dari tabel mst_bci_stage)
    $bciStages = MstBci::orderBy('bci_stage', 'asc')->get(); // atau orderBy('id', 'asc')
    
    // 🔥 AMBIL BCI STATUS LIST (dari tabel mst_bci_status)
    $bciStatuses = MstBciStatus::orderBy('bci_status_name', 'asc')->get();
    
    // Ambil data jenis dokumen
    $documentTypes = MasterTypeDoc::where('type_transaksi', 'PR')
                    ->orderBy('nama', 'asc')
                    ->get();
    
    // GENERATE PROJECT CODE
    try {
        $projectCode = \App\Helpers\ProjectRegHelper::generateProjectCode();
    } catch (\Exception $e) {
        $projectCode = 'PR-TEMP-' . date('YmdHis');
    }
    
    // Data untuk modal customer
    $customers = Customer::with([
        'customerType', 
        'partner.provinsi', 
        'partner.kabupaten',
        'sbuKoordinator'
    ])->get();
    
    $customerTypes = CustomerType::orderBy('name')->get();
    $partners = Partner::with(['provinsi', 'kabupaten'])->orderBy('nama_perusahaan')->get();
    
    // SBU dengan wilayah
    $sbuKoordinatorWithWilayah = SbuKoordinator::with('provinsis')->get();
    $sbuKoordinator = SbuKoordinator::all();
    
    // Mapping provinsi ke SBU
    $provinsiToSbu = [];
    foreach ($sbuKoordinatorWithWilayah as $sbu) {
        foreach ($sbu->provinsis as $provinsi) {
            $provinsiToSbu[$provinsi->id] = [
                'sbu_id' => $sbu->id,
                'sbu_nama' => $sbu->nama_sbu,
                'sbu_pic' => $sbu->penanggung_jawab ?? '',
                'sbu_email' => $sbu->email ?? '',
                'sbu_phone' => $sbu->telp ?? '',
                'sbu_alamat' => $sbu->alamat ?? ''
            ];
        }
    }
    
    // Data products
    $products = Product::with(['unitData', 'category'])
        ->orderBy('nama_produk')
        ->get()
        ->map(function($product) {
            $product->unit_name = $product->unitData ? $product->unitData->unit_name : '-';
            $product->category_name = $product->category->category_name ?? '-';
            return $product;
        });
    
    $kabkota = WilayahIndo::where('tipe', 'kabkota')->orderBy('nama')->get();
    $provinces = WilayahIndo::where('tipe', 'provinsi')->orderBy('nama')->get();
    
    return view('project_register.edit', compact(
        'project', 
        'wilayah', 
        'customers',
        'customerTypes',
        'partners',
        'sbuKoordinatorWithWilayah',
        'sbuKoordinator',
        'projectCode',
        'bciStages',        // 🔥 KIRIM BCI STAGES
        'bciStatuses',      // 🔥 KIRIM BCI STATUSES
        'documentTypes',
        'products',
        'provinsiToSbu',
        'kabkota',
        'provinces'
    ));
}
    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $slug)
{
    // LOG AWAL - Pastikan ini muncul
    \Log::info('=== UPDATE PROJECT START ===');
    \Log::info('Slug: ' . $slug);
    \Log::info('Request method: ' . $request->method());
    \Log::info('Request data:', $request->all());
    \Log::info('User ID: ' . Auth::id());

    // Handle suggested_product dari array ke string
    if ($request->has('suggested_product')) {
        $suggestedProduct = $request->suggested_product;
        
        // Jika array, gabungkan dengan koma
        if (is_array($suggestedProduct)) {
            $suggestedProductString = implode(', ', $suggestedProduct);
        } else {
            $suggestedProductString = $suggestedProduct;
        }
        
        $request->merge(['suggested_product' => $suggestedProductString]);
    }
    
    try {
        // Cari project berdasarkan slug
        \Log::info('Mencari project dengan slug: ' . $slug);
        $project = ProjectRegister::where('slug', $slug)->first();
        
        if (!$project) {
            \Log::error('Project tidak ditemukan dengan slug: ' . $slug);
            return redirect()
                ->back()
                ->with('error', 'Project tidak ditemukan');
        }
        
        \Log::info('Project ditemukan:', [
            'id' => $project->id,
            'name' => $project->projectreg_name,
            'current_slug' => $project->slug
        ]);
        
        // Validasi data
        \Log::info('Memulai validasi data...');
        $request->validate([
            'projectreg_name' => 'required|string|max:255',
            'projectreg_type' => 'required|in:B,O,L,W,S',
            'bci_id' => 'nullable|string|max:50',
            'bci_stage' => 'nullable|string|max:100',
            'bci_status' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
            'alamat_proyek' => 'nullable|string',
            'kode_wilayah_id' => 'required|exists:wilayah_indo,id',
            'suggested_product' => 'nullable|string',
            'estimate_value' => 'nullable|numeric|min:0',
            'estimate_const_start' => 'nullable|date',
            'estimate_const_end' => 'nullable|date|after_or_equal:estimate_const_start',
            'collaboration' => 'nullable|in:C,N,P',
            
            'stakeholder_customer_id' => 'nullable|array',
            'stakeholder_customer_id.*' => 'exists:customers,id',
            'status_kirim' => 'nullable|array',
            'status_kirim.*' => 'in:Y,N',
        ]);
        \Log::info('Validasi berhasil');

        DB::beginTransaction();
        \Log::info('Transaction started');

        // Update slug jika nama berubah
        $newSlug = $project->slug;
        if ($project->projectreg_name != $request->projectreg_name) {
            \Log::info('Nama project berubah, mengupdate slug');
            $newSlug = Str::slug($request->projectreg_name);
            $count = ProjectRegister::where('slug', 'like', $newSlug . '%')
                                   ->where('id', '!=', $project->id)
                                   ->count();
            if ($count > 0) {
                $newSlug = $newSlug . '-' . ($count + 1);
            }
            \Log::info('Slug baru: ' . $newSlug);
        }

        // Data project untuk update
        $projectData = [
            'projectreg_name' => $request->projectreg_name,
            'projectreg_type' => $request->projectreg_type,
            'bci_id' => $request->bci_id,
            'bci_stage' => $request->bci_stage,
            'bci_status' => $request->bci_status,
            'catatan' => $request->catatan,
            'alamat_proyek' => $request->alamat_proyek,
            'kode_wilayah_id' => $request->kode_wilayah_id,
            'suggested_product' => $request->suggested_product,
            'estimate_value' => $request->estimate_value,
            'estimate_const_start' => $request->estimate_const_start,
            'estimate_const_end' => $request->estimate_const_end,
            'collaboration' => $request->collaboration ?? 'P',
            'luas_proyek' => $request->luas_proyek,
            'slug' => $newSlug,
            'user_date' => $project->user_date ?? Auth::id(),
            'user_update' => Auth::id(),
        ];
        
        \Log::info('Updating project dengan data:', $projectData);
        
        $updateResult = $project->update($projectData);
        \Log::info('Project update result: ' . ($updateResult ? 'success' : 'failed'));

        // ========== HANDLE STAKEHOLDER ==========
\Log::info('Processing stakeholders...');

// Ambil stakeholder lama beserta send_status-nya
$oldStakeholders = DB::table('mst_projectreg_sh')
    ->where('projectreg_id', $project->id)
    ->get()
    ->keyBy('customers_id');

// Ambil semua pipeline yang terkait dengan project ini
$existingPipelines = DB::table('mst_pipeline')
    ->where('projectreg_id', $project->id)
    ->get()
    ->keyBy('partner_id');

\Log::info('Existing pipelines untuk project ini:', $existingPipelines->toArray());
\Log::info('Old stakeholders:', $oldStakeholders->toArray());

if ($request->has('stakeholder_customer_id')) {
    \Log::info('Menghapus stakeholder lama untuk project_id: ' . $project->id);
    DB::table('mst_projectreg_sh')
        ->where('projectreg_id', $project->id)
        ->delete();
    
    foreach ($request->stakeholder_customer_id as $index => $customerId) {
        if (!empty($customerId)) {
            // Ambil partner_id dari customer
            $customer = DB::table('customers')->where('id', $customerId)->first();
            $partnerId = $customer ? $customer->partner_id : null;
            
            // Cek apakah stakeholder ini sudah ada sebelumnya
            $oldStakeholder = $oldStakeholders->get($customerId);
            
            // Tentukan send_status
            $sendStatus = null;
            
            if ($oldStakeholder && $oldStakeholder->send_status !== null) {
                // Jika stakeholder sudah ada dan sudah memiliki send_status, pertahankan
                $sendStatus = $oldStakeholder->send_status;
                \Log::info("Stakeholder {$customerId} sudah ada, mempertahankan send_status: {$sendStatus}");
            } elseif ($partnerId && $existingPipelines->has($partnerId)) {
                // Jika belum ada send_status tapi sudah ada pipeline, set ke 'S'
                $sendStatus = 'S';
                \Log::info("Partner ID {$partnerId} sudah memiliki pipeline, send_status = S");
            } else {
                // Stakeholder baru dan belum ada pipeline, biarkan NULL
                $sendStatus = null;
                \Log::info("Stakeholder baru untuk partner {$partnerId}, send_status = NULL");
            }
            
            $stakeholderData = [
                'projectreg_id' => $project->id,
                'customers_id' => $customerId,
                'send_status' => $sendStatus,
                'user_date' => Auth::id(),
                'user_update' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            \Log::info('Menambah stakeholder:', $stakeholderData);
            
            DB::table('mst_projectreg_sh')->insert($stakeholderData);
        }
    }
} else {
    \Log::info('Tidak ada stakeholder, menghapus semua untuk project_id: ' . $project->id);
    DB::table('mst_projectreg_sh')
        ->where('projectreg_id', $project->id)
        ->delete();
}

        // ========== HANDLE DOKUMEN ==========
        \Log::info('Processing documents...');
        
        // Cek struktur tabel dokumen
        $columns = \DB::getSchemaBuilder()->getColumnListing('mst_projectreg_doc');
        \Log::info('Kolom di tabel mst_projectreg_doc:', $columns);
        
        $namaKolom = in_array('nama_document', $columns) ? 'nama_document' : 
                    (in_array('nama_dokumen', $columns) ? 'nama_dokumen' : null);
        
        \Log::info('Menggunakan nama kolom: ' . ($namaKolom ?? 'tidak ditemukan'));

        // Handle dokumen yang akan dihapus
        if ($request->has('doc_delete')) {
            \Log::info('Menghapus dokumen dengan ID:', $request->doc_delete);
            
            foreach ($request->doc_delete as $docId) {
                $document = DB::table('mst_projectreg_doc')->where('id', $docId)->first();
                if ($document && $document->upload_document) {
                    if (Storage::disk('public')->exists($document->upload_document)) {
                        Storage::disk('public')->delete($document->upload_document);
                        \Log::info('File dihapus: ' . $document->upload_document);
                    }
                }
                DB::table('mst_projectreg_doc')->where('id', $docId)->delete();
                \Log::info('Record dokumen ID ' . $docId . ' dihapus');
            }
        }

        // Handle UPDATE untuk dokumen existing (dengan index angka)
        $docTypeIds = $request->input('doc_type_id', []);
        $docIds = $request->input('doc_id', []);
        $docNotes = $request->input('doc_note', []);

        foreach ($docTypeIds as $index => $typeId) {
            // Hanya proses index yang berupa angka (bukan new_)
            if (is_numeric($index) && isset($docIds[$index])) {
                $docId = $docIds[$index];
                
                if ($docId) {
                    \Log::info('Mengupdate dokumen existing ID: ' . $docId . ' dengan index: ' . $index);
                    
                    $document = DB::table('mst_projectreg_doc')->where('id', $docId)->first();
                    if ($document) {
                        $updateData = [
                            'user_update' => Auth::id(),
                            'updated_at' => now(),
                        ];
                        
                        // Update type_doc_id (jenis dokumen)
                        if ($typeId) {
                            $updateData['type_doc_id'] = $typeId;
                            
                            // Update nama dokumen jika perlu
                            $typeDoc = DB::table('master_type_docs')->where('id', $typeId)->first();
                            if ($typeDoc && $namaKolom) {
                                $updateData[$namaKolom] = $typeDoc->nama;
                            }
                        }
                        
                        // Update catatan (note)
                        $catatan = $docNotes[$index] ?? null;
                        $updateData['catatan'] = $catatan;
                        \Log::info('Update catatan untuk dokumen ID ' . $docId . ': ' . $catatan);
                        
                        // Handle file upload jika ada
                        if ($request->hasFile("doc_file.$index")) {
                            $file = $request->file("doc_file.$index");
                            
                            if ($file->isValid()) {
                                // Hapus file lama
                                if ($document->upload_document && Storage::disk('public')->exists($document->upload_document)) {
                                    Storage::disk('public')->delete($document->upload_document);
                                    \Log::info('File lama dihapus: ' . $document->upload_document);
                                }
                                
                                // Upload file baru
                                $fileName = time() . '_' . $file->getClientOriginalName();
                                $filePath = $file->storeAs('project-documents/' . $project->id, $fileName, 'public');
                                $updateData['upload_document'] = $filePath;
                                \Log::info('File baru diupload untuk dokumen ID ' . $docId . ': ' . $filePath);
                            }
                        }
                        
                        \Log::info('Mengupdate dokumen ID ' . $docId . ' dengan data:', $updateData);
                        
                        DB::table('mst_projectreg_doc')
                            ->where('id', $docId)
                            ->update($updateData);
                    }
                }
            }
        }

        // Handle INSERT untuk dokumen baru (dengan prefix new_)
        $docTypeIds = $request->input('doc_type_id', []);
        $docNotes = $request->input('doc_note', []);

        if (is_array($docTypeIds)) {
            foreach ($docTypeIds as $index => $typeId) {
                // Hanya proses yang indexnya mengandung 'new_'
                if (strpos($index, 'new_') === 0) {
                    \Log::info('=== DOKUMEN BARU DETECTED ===');
                    \Log::info('Index: ' . $index);
                    \Log::info('Type ID: ' . $typeId);
                    
                    // Ambil catatan dari request
                    $catatan = $docNotes[$index] ?? null;
                    \Log::info('Catatan: ' . $catatan);
                    
                    // Cek apakah ada file yang diupload
                    if ($request->hasFile("doc_file.$index")) {
                        $file = $request->file("doc_file.$index");
                        
                        \Log::info('File info:', [
                            'original_name' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                            'mime' => $file->getMimeType(),
                            'is_valid' => $file->isValid()
                        ]);
                        
                        if ($file->isValid()) {
                            // Buat direktori per project
                            $directory = 'project-documents/' . $project->id;
                            
                            // Upload file
                            $fileName = time() . '_' . $file->getClientOriginalName();
                            $filePath = $file->storeAs($directory, $fileName, 'public');
                            \Log::info('File tersimpan di: ' . $filePath);
                            
                            // Cari nama dokumen dari master_type_docs berdasarkan type_id
                            $typeDoc = DB::table('master_type_docs')->where('id', $typeId)->first();
                            $namaDokumen = $typeDoc ? $typeDoc->nama : null;
                            
                            // Data untuk insert
                            $insertData = [
                                'projectreg_id' => $project->id,
                                'type_doc_id' => $typeId,
                                'upload_document' => $filePath,
                                'catatan' => $catatan,
                                'user_date' => Auth::id(),
                                'user_update' => Auth::id(),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                            
                            // Set nama dokumen (jika kolom ada)
                            if ($namaKolom) {
                                $insertData[$namaKolom] = $namaDokumen;
                            }
                            
                            \Log::info('Data yang akan diinsert:', $insertData);
                            
                            // Insert ke database
                            $inserted = DB::table('mst_projectreg_doc')->insert($insertData);
                            
                            if ($inserted) {
                                $lastId = DB::getPdo()->lastInsertId();
                                \Log::info('Berhasil insert dokumen baru dengan ID: ' . $lastId);
                            } else {
                                \Log::error('Gagal insert dokumen baru');
                            }
                        } else {
                            \Log::error('File tidak valid untuk dokumen dengan index: ' . $index);
                            throw new \Exception('File untuk dokumen tidak valid');
                        }
                    } else {
                        \Log::error('Tidak ada file untuk dokumen baru dengan index: ' . $index);
                        \Log::error('All files:', $request->allFiles());
                        throw new \Exception('Dokumen baru wajib memiliki file!');
                    }
                }
            }
        }

        DB::commit();
        \Log::info('Transaction committed successfully');

  return redirect()
    ->route('admin-proyek.projects.show', $project->slug)
    ->with('success', 'Project berhasil diperbarui');
    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        \Log::error('=== VALIDATION ERROR ===');
        \Log::error('Errors: ' . json_encode($e->errors()));
        return redirect()
            ->back()
            ->withInput()
            ->withErrors($e->errors());
        
    } catch (\Illuminate\Database\QueryException $e) {
        DB::rollBack();
        \Log::error('=== DATABASE ERROR ===');
        \Log::error('Message: ' . $e->getMessage());
        \Log::error('SQL: ' . $e->getSql());
        \Log::error('Bindings: ' . json_encode($e->getBindings()));
        
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan database: ' . $e->getMessage());
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('=== GENERAL ERROR ===');
        \Log::error('Message: ' . $e->getMessage());
        \Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
        \Log::error('Trace: ' . $e->getTraceAsString());
        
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
            
            // Cari project berdasarkan slug
            $project = ProjectRegister::where('slug', $slug)->firstOrFail();
            
            // Hapus stakeholder terkait
            ProjectRegisterStackholder::where('projectreg_id', $project->id)->delete();
            
            // Hapus dokumen terkait dan file fisiknya
            $documents = ProjectRegisterDocument::where('projectreg_id', $project->id)->get();
            foreach ($documents as $doc) {
                if ($doc->upload_document && \Storage::disk('public')->exists($doc->upload_document)) {
                    \Storage::disk('public')->delete($doc->upload_document);
                }
                $doc->delete();
            }
            
            // Hapus project
            $project->delete();
            
            DB::commit();
            
            return redirect()
                ->route('admin-proyek.projects.index')
                ->with('success', 'Project berhasil dihapus');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error deleting project: ' . $e->getMessage());
            
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }}

public function sendToPipeline(Request $request)
{
    try {
        DB::beginTransaction();
        
        Log::info('=== SEND TO PIPELINE CONTROLLER ===');
        
        // Ambil data dari request
        $projectId = $request->input('project_id') ?? $request->json('project_id');
        $partnerId = $request->input('partner_id') ?? $request->json('partner_id');
        $partnerName = $request->input('partner_name') ?? $request->json('partner_name');
        $isPartnerWilayah = $request->input('is_partner_wilayah') ?? $request->json('is_partner_wilayah') ?? false;
        
        Log::info('Data diterima:', [
            'project_id' => $projectId,
            'partner_id' => $partnerId,
            'partner_name' => $partnerName,
            'is_partner_wilayah' => $isPartnerWilayah
        ]);
        
        // Validasi
        if (!$projectId) {
            throw new \Exception('Project ID tidak ditemukan');
        }
        
        // Ambil data project dengan relasi dokumen
        $project = ProjectRegister::with([
            'stakeholders.customer.partner', 
            'stakeholders.customer.customerType', 
            'stakeholders.customer.sbuKoordinator',
            'documents',
            'partnerWilayah' // Tambahkan relasi partner wilayah
        ])->find($projectId);
        
        if (!$project) {
            throw new \Exception('Project tidak ditemukan dengan ID: ' . $projectId);
        }
        
        Log::info('Project ditemukan:', [
            'id' => $project->id,
            'name' => $project->projectreg_name
        ]);
        
        // Kumpulkan semua stakeholder berdasarkan partner (jika bukan partner wilayah)
        $stakeholders = collect();
        
        if ($isPartnerWilayah) {
            // Jika ini adalah partner wilayah, tidak perlu ambil stakeholder
            Log::info('Ini adalah Partner Wilayah, tidak ada stakeholder');
        } else {
            // Ambil stakeholder berdasarkan partner biasa
            $stakeholders = $project->stakeholders->filter(function($stakeholder) use ($partnerId) {
                return $stakeholder->customer && $stakeholder->customer->partner_id == $partnerId;
            });
            
            Log::info('Stakeholder ditemukan:', ['count' => $stakeholders->count()]);
            
            if ($stakeholders->isEmpty()) {
                throw new \Exception('Tidak ada stakeholder untuk partner ID: ' . $partnerId);
            }
        }
        
       // ============ CEK APAKAH SUDAH ADA PIPELINE ============
Log::info('Mencari pipeline existing dengan:', [
    'projectreg_id' => (int)$project->id,
    'partner_id' => (int)$partnerId
]);

$existingPipeline = DB::table('mst_pipeline')
    ->where('projectreg_id', (int)$project->id)
    ->where('partner_id', (int)$partnerId)
    ->first();

if ($existingPipeline) {
    Log::info('Pipeline sudah DITEMUKAN! Gunakan yang lama:', [
        'pipeline_id' => $existingPipeline->pipeline_id
    ]);
    
    $pipelineId = $existingPipeline->pipeline_id;
    
    // Update send_status stakeholder
    if (!$isPartnerWilayah) {
        foreach ($stakeholders as $stakeholder) {
            $customer = $stakeholder->customer;
            if ($customer) {
                DB::table('mst_projectreg_sh')
                    ->where('id', $stakeholder->id)
                    ->update([
                        'send_status' => 'S',
                        'updated_at' => now()
                    ]);
            }
        }
    }
    
    DB::commit();
    
    return response()->json([
                'success' => true,
                'message' => 'Pipeline sudah ada, menggunakan pipeline yang sudah ada',
                'pipeline_id' => $pipelineId,
                'already_exists' => true
            ]);
}
        
        // ============ BUAT PIPELINE BARU ============
        $slug = Str::random(16);
        
        $pipelineData = [
            'slug' => $slug,
            'pipeline_status' => 'NEW',
            'pipeline_name' => $project->projectreg_name,
            'create_at' => now(),
            'projectreg_id' => $project->id,
            'projectreg_name' => $project->projectreg_name,
            'projectreg_type' => $project->projectreg_type,
            'alamat_proyek' => $project->alamat_proyek,
            'catatan' => $project->catatan,
            'kode_wilayah_id' => $project->kode_wilayah_id,
            'suggested_product' => $project->suggested_product,
            'estimate_value' => $project->estimate_value,
            'estimate_const_start' => $project->estimate_const_start,
            'estimate_const_end' => $project->estimate_const_end,
            'due_date_proyek' =>  $project->estimate_const_end,
            'collaboration' => $project->collaboration,
            'luas_proyek' => $project->luas_proyek,
            'bci_id' => $project->bci_id_manual,
            'bci_status_id' => $project->bci_status_id,
            'bci_stage_id' => $project->bci_stage_id,
            'partner_id' => $partnerId,
            'partner_name' => $partnerName,
            'partner_type' => $isPartnerWilayah ? 'WILAYAH' : 'STAKEHOLDER',
        ];
        
        // Filter kolom
        $tableColumns = DB::getSchemaBuilder()->getColumnListing('mst_pipeline');
        $filteredData = [];
        foreach ($pipelineData as $key => $value) {
            if (in_array($key, $tableColumns)) {
                $filteredData[$key] = $value;
            }
        }
        
        Log::info('Pipeline data to insert:', $filteredData);
        
        $pipelineId = DB::table('mst_pipeline')->insertGetId($filteredData, 'pipeline_id');
        
        Log::info('Pipeline created:', [
            'pipeline_id' => $pipelineId,
            'slug' => $slug
        ]);
        
        if (!$pipelineId) {
            throw new \Exception('Gagal membuat pipeline, pipeline_id null');
        }
        
      // ============ 2. INSERT STAKEHOLDER KE MST_PIPELINE_SH & UPDATE SEND_STATUS ============
$stakeholderCount = 0;
$skippedCount = 0;

// Cek kolom yang tersedia di mst_pipeline_sh
$shColumns = DB::getSchemaBuilder()->getColumnListing('mst_pipeline_sh');
Log::info('Kolom di mst_pipeline_sh:', $shColumns);

if (!$isPartnerWilayah) {
    foreach ($stakeholders as $stakeholder) {
        $customer = $stakeholder->customer;
        
        if (!$customer) {
            Log::warning('Customer not found for stakeholder', ['stakeholder_id' => $stakeholder->id]);
            continue;
        }
        
        // ============ CEK APAKAH SUDAH ADA ============
        $existingSh = DB::table('mst_pipeline_sh')
            ->where('cust_id', $customer->id)
            ->where('projectreg_id', $project->id)
            ->first();
        
        if ($existingSh) {
            Log::info('Stakeholder sudah ada, skip insert:', [
                'cust_id' => $customer->id,
                'projectreg_id' => $project->id,
                'existing_pipeline_id' => $existingSh->pipeline_id
            ]);
            $skippedCount++;
            continue; // SKIP, LANJUT KE STAKEHOLDER BERIKUTNYA
        }
        
        // Data untuk pipeline_sh
        $shData = [
            'pipeline_id' => $pipelineId,
            'cust_id' => $customer->id,
            'create_at' => now(),
            'update_at' => now()
        ];
        
        // Tambahkan projectreg_id jika kolomnya ada
        if (in_array('projectreg_id', $shColumns)) {
            $shData['projectreg_id'] = $project->id;
            Log::info('Set projectreg_id ke: ' . $project->id);
        }
        
        // Tambahkan kolom lain jika ada
        if (in_array('company_name', $shColumns)) {
            $shData['company_name'] = $customer->company_name ?? $customer->customer_name ?? '-';
        }
        if (in_array('pic_name', $shColumns)) {
            $shData['pic_name'] = $customer->customer_name ?? '-';
        }
        if (in_array('customer_type', $shColumns)) {
            $shData['customer_type'] = $customer->customerType->name ?? '-';
        }
        if (in_array('partner_id', $shColumns)) {
            $shData['partner_id'] = $partnerId;
        }
        if (in_array('partner_name', $shColumns)) {
            $shData['partner_name'] = $partnerName;
        }
        if (in_array('sbu_id', $shColumns)) {
            $shData['sbu_id'] = $customer->sbu_koordinator_id;
        }
        if (in_array('sbu_name', $shColumns)) {
            $shData['sbu_name'] = $customer->sbuKoordinator->nama_sbu ?? '-';
        }
        if (in_array('wilayah', $shColumns)) {
            $shData['wilayah'] = $this->getWilayahText($customer->partner);
        }
        
        Log::info('Inserting new stakeholder to mst_pipeline_sh:', $shData);
        
        // Insert ke pipeline_sh
        DB::table('mst_pipeline_sh')->insert($shData);
        
        // Update send_status stakeholder menjadi 'S' (Sudah dikirim)
        DB::table('mst_projectreg_sh')
            ->where('id', $stakeholder->id)
            ->update([
                'send_status' => 'S',
                'updated_at' => now()
            ]);
        
        Log::info('Updated stakeholder send_status to S:', [
            'stakeholder_id' => $stakeholder->id,
            'customer_id' => $customer->id
        ]);
        
        $stakeholderCount++;
    }
}

Log::info('Stakeholder processing summary:', [
    'new_inserted' => $stakeholderCount,
    'skipped' => $skippedCount,
    'total' => $stakeholders->count()
]);
        
        // 3. INSERT DOKUMEN KE MST_PIPELINE_DOC
        $documentCount = 0;
        $docColumns = DB::getSchemaBuilder()->getColumnListing('mst_pipeline_doc');
        
        foreach ($project->documents as $document) {
            // Data untuk pipeline_doc
            $docData = [
                'pipeline_id' => $pipelineId,
                'create_at' => now(),
                'update_at' => now()
            ];
            
            // Tambahkan kolom yang ada
            if (in_array('projectreg_id', $docColumns)) {
                $docData['projectreg_id'] = $project->id;
            }
            if (in_array('type_doc_id', $docColumns)) {
                $docData['type_doc_id'] = $document->type_doc_id;
            }
            if (in_array('document_type_id', $docColumns)) {
                $docData['document_type_id'] = $document->type_doc_id;
            }
            if (in_array('file_name', $docColumns)) {
                $docData['file_name'] = $document->file_name ?? basename($document->upload_document);
            }
            if (in_array('upload_document', $docColumns)) {
                $docData['upload_document'] = $document->upload_document;
            }
            if (in_array('catatan', $docColumns)) {
                $docData['catatan'] = $document->catatan;
            }
            if (in_array('file_path', $docColumns)) {
                $docData['file_path'] = $document->upload_document;
            }
            if (in_array('file_size', $docColumns)) {
                $docData['file_size'] = $document->file_size ?? null;
            }
            if (in_array('file_type', $docColumns)) {
                $docData['file_type'] = $document->file_type ?? null;
            }
            if (in_array('uploaded_by', $docColumns)) {
                $docData['uploaded_by'] = $document->uploaded_by ?? auth()->id();
            }
            if (in_array('upl_at', $docColumns)) {
                $docData['upl_at'] = $document->upl_at ?? now();
            }
            if (in_array('uploaded_at', $docColumns)) {
                $docData['uploaded_at'] = $document->uploaded_at ?? now();
            }
            
            Log::info('Inserting document:', [
                'pipeline_id' => $pipelineId,
                'file_name' => $docData['file_name'] ?? 'unknown'
            ]);
            
            // Insert ke pipeline_doc
            DB::table('mst_pipeline_doc')->insert($docData);
            $documentCount++;
        }
        
        DB::commit();
        
        Log::info('Pipeline completed successfully', [
            'pipeline_id' => $pipelineId,
            'partner_type' => $isPartnerWilayah ? 'WILAYAH' : 'STAKEHOLDER',
            'stakeholder_count' => $stakeholderCount,
            'document_count' => $documentCount
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dikirim ke pipeline',
            'pipeline_id' => $pipelineId,
            'partner_type' => $isPartnerWilayah ? 'WILAYAH' : 'STAKEHOLDER',
            'stakeholder_count' => $stakeholderCount,
            'document_count' => $documentCount
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('Error sending to pipeline: ' . $e->getMessage());
        Log::error($e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

private function getWilayahText($partner)
{
    if (!$partner) return '-';
    
    $provinsi = $partner->provinsi ? $partner->provinsi->nama : '';
    $kabupaten = $partner->kabupaten ? $partner->kabupaten->nama : '';
    
    if ($provinsi && $kabupaten) {
        return $kabupaten . ', ' . $provinsi;
    } elseif ($provinsi) {
        return $provinsi;
    } elseif ($kabupaten) {
        return $kabupaten;
    }
    
    return '-';
}

public function sendAllToPipeline(Request $request)
{
    try {
        DB::beginTransaction();
        
        $projectId = $request->project_id;
        $project = ProjectRegister::with([
            'stakeholders.customer.partner', 
            'partnerWilayah',
            'documents'
        ])->find($projectId);
        
        if (!$project) {
            return response()->json(['success' => false, 'message' => 'Project tidak ditemukan'], 404);
        }
        
        $totalPipeline = 0;
        $totalStakeholder = 0;
        $totalDocument = 0;
        
        // ==========================================
        // KUMPULKAN SEMUA PARTNER DARI STAKEHOLDER (UNIQUE)
        // ==========================================
        $partnerIdsFromStakeholder = [];
        
        foreach ($project->stakeholders as $stakeholder) {
            $partnerId = $stakeholder->customer->partner_id ?? null;
            if ($partnerId && !in_array($partnerId, $partnerIdsFromStakeholder)) {
                $partnerIdsFromStakeholder[] = $partnerId;
            }
        }
        
        // ==========================================
        // 1. KIRIM UNTUK PARTNER WILAYAH (JIKA BELUM ADA DI STAKEHOLDER)
        // ==========================================
        if ($project->partner_wilayah_id && $project->partnerWilayah) {
            $partnerWilayahId = $project->partner_wilayah_id;
            
            // Cek apakah partner wilayah sudah ada di stakeholder
            if (!in_array($partnerWilayahId, $partnerIdsFromStakeholder)) {
                // Belum ada di stakeholder, buat pipeline dari partner wilayah
                Log::info('Partner Wilayah tidak ada di stakeholder, buat pipeline:', [
                    'partner_id' => $partnerWilayahId,
                    'partner_name' => $project->partnerWilayah->nama_perusahaan
                ]);
                
                $partnerRequest = new \Illuminate\Http\Request();
                $partnerRequest->merge([
                    'project_id' => $project->id,
                    'partner_id' => $partnerWilayahId,
                    'partner_name' => $project->partnerWilayah->nama_perusahaan,
                    'is_partner_wilayah' => true
                ]);
                
                $result = $this->sendToPipeline($partnerRequest);
                $resultData = $result->getData();
                
                if ($resultData->success) {
                    $totalPipeline++;
                    $totalDocument += $resultData->document_count ?? 0;
                }
            } else {
                Log::info('Partner Wilayah sudah ada di stakeholder, skip buat pipeline dari partner wilayah');
            }
        }
        
        // ==========================================
        // 2. KIRIM UNTUK PARTNER STAKEHOLDER (SEMUA)
        // ==========================================
        foreach ($partnerIdsFromStakeholder as $partnerId) {
            // Cari nama partner dari stakeholder pertama yang memiliki partner ini
            $partnerName = '-';
            foreach ($project->stakeholders as $stakeholder) {
                if ($stakeholder->customer && $stakeholder->customer->partner_id == $partnerId) {
                    $partnerName = $stakeholder->customer->partner->nama_perusahaan ?? '-';
                    break;
                }
            }
            
            Log::info('Mengirim pipeline untuk Partner Stakeholder:', [
                'partner_id' => $partnerId,
                'partner_name' => $partnerName
            ]);
            
            $partnerRequest = new \Illuminate\Http\Request();
            $partnerRequest->merge([
                'project_id' => $project->id,
                'partner_id' => $partnerId,
                'partner_name' => $partnerName,
                'is_partner_wilayah' => false
            ]);
            
            $result = $this->sendToPipeline($partnerRequest);
            $resultData = $result->getData();
            
            if ($resultData->success) {
                $totalPipeline++;
                $totalStakeholder += $resultData->stakeholder_count ?? 0;
                $totalDocument += $resultData->document_count ?? 0;
            }
        }
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'total_pipeline' => $totalPipeline,
            'total_stakeholder' => $totalStakeholder,
            'total_document' => $totalDocument,
            'message' => "Berhasil membuat {$totalPipeline} pipeline"
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('Error sendAllToPipeline: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
public function checkPartnerByWilayah($kodeWilayah)
{
    try {
        // Kode wilayah bisa dalam format seperti '11.02' atau '11'
        // Ambil 2 digit pertama untuk provinsi, atau 5 digit untuk kab/kota
        $kodeWilayahClean = preg_replace('/[^0-9]/', '', $kodeWilayah);
        
        // Cari partner yang kode_partner-nya diawali dengan kode wilayah tersebut (5 digit pertama)
        // Misal: kode_partner = '11021' atau '11021001', dicari yang dimulai dengan '11021'
        $partners = Partner::where('kode_partner', 'LIKE', $kodeWilayahClean . '%')
                    ->select('id', 'kode_partner', 'nama_perusahaan')
                    ->get();
        
        Log::info('Checking partner by wilayah', [
            'kode_wilayah' => $kodeWilayah,
            'kode_wilayah_clean' => $kodeWilayahClean,
            'found_count' => $partners->count()
        ]);
        
        return response()->json([
            'success' => true,
            'exists' => $partners->count() > 0,
            'partners' => $partners
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error checking partner by wilayah', [
            'kode_wilayah' => $kodeWilayah,
            'error' => $e->getMessage()
        ]);
        
        return response()->json([
            'success' => false,
            'exists' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

public function filter(Request $request)
{
    $query = ProjectRegister::query();
    
    // Search by name or code
    if ($request->search) {
        $query->where(function($q) use ($request) {
            $q->where('projectreg_name', 'iLIKE', '%' . $request->search . '%')
              ->orWhere('projectreg_code', 'iLIKE', '%' . $request->search . '%');
        });
    }
    
    // Filter by wilayah
    if ($request->wilayah) {
        $query->where('kode_wilayah_id', $request->wilayah);
    }
    
    // Filter by tipe
    if ($request->tipe) {
        $query->where('projectreg_type', $request->tipe);
    }
    
    // Filter by collaboration
    if ($request->collaboration) {
        $query->where('collaboration', $request->collaboration);
    }
    
    // Order by latest
    $query->orderBy('created_at', 'desc');
    
    // Paginate
    $projects = $query->paginate(10);
    
    return response()->json($projects);
}
public function storeRequest(Request $request)
{
    try {
        $validated = $request->validate([
            'projectreg_name' => 'required|string|max:255',
            'kode_wilayah_id' => 'nullable|exists:wilayah_indo,id',
            'alamat_proyek' => 'nullable|string',
            'projectreg_type' => 'nullable|string|max:50',
            'luas_proyek' => 'nullable|numeric',
            'estimate_value' => 'nullable|string',
            'estimate_const_start' => 'nullable|date',
            'estimate_const_end' => 'nullable|date',
            'notes' => 'nullable|string',
            'stakeholder_customers' => 'nullable|array', // customer ids
            'stakeholder_customers.*' => 'exists:customers,id',
            'stakeholders' => 'nullable|array', // manual stakeholders
            'stakeholders.*.nama_perusahaan' => 'nullable|string|max:255',
            'stakeholders.*.type' => 'nullable|string|max:50',
            'stakeholders.*.email' => 'nullable|email|max:255',
            'stakeholders.*.alamat' => 'nullable|string',
        ]);
        
        // Clean estimate value (remove dots from currency)
        $estimateValue = $request->estimate_value ? str_replace('.', '', $request->estimate_value) : null;
        
        $user = auth()->user();
        $partner = $user->partner;
        
        // Cek partner
        if (!$partner) {
            return response()->json([
                'success' => false,
                'message' => 'Partner tidak ditemukan. Silakan hubungi admin.'
            ], 400);
        }
        
        // Simpan request ke tabel projectreg_request
        $projectRegRequest = ProjectRegisterRequest::create([
            'projectreg_name' => $validated['projectreg_name'],
            'kode_wilayah_id' => $validated['kode_wilayah_id'],
            'alamat_proyek' => $validated['alamat_proyek'],
            'projectreg_type' => $validated['projectreg_type'],
            'luas_proyek' => $validated['luas_proyek'],
            'estimate_value' => $estimateValue,
            'estimate_const_start' => $validated['estimate_const_start'],
            'estimate_const_end' => $validated['estimate_const_end'],
            'partner_id' => $partner->id,
            'sbu_id' => $partner->sbu_koordinator_id,
            'notes' => $validated['notes'],
            'status' => 'pending',
        ]);
        
       if ($request->has('stakeholder_customers') && !empty($request->stakeholder_customers)) {
    $customers = Customer::with('customerType')->whereIn('id', $request->stakeholder_customers)->get();
    
    foreach ($customers as $customer) {
        // Ambil type dari customer type (kelompok)
        $customerType = $customer->customerType->kelompok ?? 'other';
        
        ProjectRegisterShRequest::create([
            'projectreg_request_id' => $projectRegRequest->id,
            'nama_perusahaan' => $customer->company_name ?? $customer->customer_name,
            'type' => strtolower($customerType), // owner, kontraktor, arsitek, dll
            'email' => $customer->email,
            'alamat' => $customer->address,
        ]);
    }
}
        
        // 2. SIMPAN STAKEHOLDER MANUAL (owner, arsitek, kontraktor, dll)
        if ($request->has('stakeholders') && is_array($request->stakeholders)) {
            foreach ($request->stakeholders as $stakeholder) {
                // Hanya simpan jika ada nama_perusahaan
                if (!empty($stakeholder['nama_perusahaan'])) {
                    ProjectRegisterShRequest::create([
                        'projectreg_request_id' => $projectRegRequest->id,
                        'nama_perusahaan' => $stakeholder['nama_perusahaan'],
                        'type' => $stakeholder['type'] ?? 'other',
                        'email' => $stakeholder['email'] ?? null,
                        'alamat' => $stakeholder['alamat'] ?? null,
                    ]);
                }
            }
        }
        
        // Cek apakah minimal ada 1 stakeholder
        $stakeholderCount = ProjectRegisterShRequest::where('projectreg_request_id', $projectRegRequest->id)->count();
        
        if ($stakeholderCount == 0) {
            // Hapus request jika tidak ada stakeholder
            $projectRegRequest->delete();
            return response()->json([
                'success' => false,
                'message' => 'Minimal harus memilih 1 stakeholder (customer atau manual)'
            ], 400);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Request project register berhasil dikirim. Mohon tunggu persetujuan admin.'
        ]);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        \Log::error('Store request error: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengirim request: ' . $e->getMessage()
        ], 500);
    }
}
public function createFromRequest($requestId)
{
    // Ambil data request berdasarkan ID
    $requestData = ProjectRegisterRequest::with(['stakeholders', 'partner'])->findOrFail($requestId);
    
    // Ambil semua wilayah
    $wilayah = WilayahIndo::orderBy('id')->get();
    
    $customers = Customer::with(['customerType', 'partner.provinsi', 'partner.kabupaten', 'sbuKoordinator'])
                    ->get();

    $customerTypes = CustomerType::orderBy('name')->get();
    $sbuKoordinator = SbuKoordinator::all();
    $sbuKoordinatorWithWilayah = SbuKoordinator::with('provinsis')->get();
    $documentTypes = MasterTypeDoc::where('type_transaksi', 'PR')->orderBy('nama', 'asc')->get();

    // Ambil data BCI
    $bciStages = MstBci::orderBy('bci_stage', 'asc')->get();
    $bciStatuses = MstBciStatus::with('bciStage')->orderBy('order', 'asc')->get();

    $products = Product::orderBy('nama_produk')->get(['nama_produk', 'id']);

    // BUAT MAPPING PROVINSI KE SBU
    $provinsiToSbu = [];
    foreach ($sbuKoordinatorWithWilayah as $sbu) {
        foreach ($sbu->provinsis as $provinsi) {
            $provinsiToSbu[$provinsi->id] = [
                'sbu_id' => $sbu->id,
                'sbu_nama' => $sbu->nama_sbu
            ];
        }
    }
    
    try {
        $projectCode = \App\Helpers\ProjectRegHelper::generateProjectCode();
    } catch (\Exception $e) {
        $projectCode = 'PR-TEMP-' . date('YmdHis');
    }

    $partners = Partner::with(['provinsi', 'kabupaten'])->orderBy('nama_perusahaan')->get();

    return view('project_register.createFromRequest', compact(
        'requestData',  // 🔥 WAJIB DIKIRIM!
        'wilayah',
        'customers',
        'customerTypes',
        'partners',
        'sbuKoordinatorWithWilayah',
        'sbuKoordinator',
        'projectCode',
        'documentTypes',
        'bciStages',
        'bciStatuses',
        'products',
        'provinsiToSbu'
    ));
}
}