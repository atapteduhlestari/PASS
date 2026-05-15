<?php

namespace App\Http\Controllers;

use App\Models\PartnerKecamatan;
use App\Models\WilayahIndo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\MasterKeanggotaan;
use App\Models\Partner;
use App\Models\SbuKoordinator;

class PartnerKecamatanController extends Controller
{
    /* =========================
     * INDEX with FILTERS
     * ========================= */
public function index(Request $request)
{
    $user = auth()->user();
    
    // Tentukan role user
    $isAdmin = $user->hasRole('admin_pusat');
    $isPartner = $user->hasRole('partner');
    $isSbu = $user->hasRole('sbu_koordinator');
    
    // Inisialisasi variabel untuk view
    $userProvinsiId = null;
    $userKabupatenId = null;
    $userProvinsiNama = '-';
    $userKabupatenNama = '-';
    $selectedProvinsiId = $request->provinsi_id;
    $selectedKabupatenId = $request->kabupaten_id;
    $selectedKecamatanId = $request->kecamatan_id;
    
    // ========== BASE QUERY ==========
    $query = PartnerKecamatan::query();
    
    // Filter berdasarkan role
    if ($isPartner) {
        // Partner: hanya lihat partner kecamatan miliknya sendiri
        $partnerIndukId = $user->partner_id ?? $user->id;
        $query->where('partner_induk_id', $partnerIndukId);
        
        // Ambil provinsi & kabupaten dari partner yang login
        $partnerData = Partner::with(['provinsi', 'kabupaten'])->find($user->partner_id);
        if ($partnerData) {
            $userProvinsiId = $partnerData->provinsi_id;
            $userKabupatenId = $partnerData->kabupaten_id;
            $userProvinsiNama = $partnerData->provinsi->nama ?? '-';
            $userKabupatenNama = $partnerData->kabupaten->nama ?? '-';
            
            // Set selected untuk partner
            $selectedProvinsiId = $userProvinsiId;
            $selectedKabupatenId = $userKabupatenId;
        }
        
        // Otomatis filter berdasarkan provinsi & kabupaten partner
        if ($userProvinsiId) {
            $query->where('provinsi_id', $userProvinsiId);
        }
        if ($userKabupatenId) {
            $query->where('kabupaten_id', $userKabupatenId);
        }
    } 
    elseif ($isSbu) {
        // SBU: lihat partner kecamatan dalam provinsi naungan SBU
        $sbu = SbuKoordinator::with('provinsis')->find($user->sbu_id);
        if ($sbu) {
            $sbuProvinsiIds = $sbu->provinsis->pluck('id')->toArray();
            if (!empty($sbuProvinsiIds)) {
                $query->whereIn('provinsi_id', $sbuProvinsiIds);
            }
        }
    }
    // Admin: lihat semua, tanpa filter tambahan
    
    // ========== FILTERS ==========
    // Filter Pencarian (Search)
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('kode_partner', 'LIKE', "%{$search}%")
                ->orWhere('nama_perusahaan', 'LIKE', "%{$search}%")
                ->orWhere('nama_pic', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")
                ->orWhere('no_hp', 'LIKE', "%{$search}%")
                ->orWhere('no_ktp', 'LIKE', "%{$search}%")
                ->orWhere('no_npwp', 'LIKE', "%{$search}%");
        });
    }

    // Filter Status Partner (hanya untuk admin & sbu, partner sudah terfilter otomatis)
    if ($request->filled('status_partner') && !$isPartner) {
        $query->where('status_partner', $request->status_partner);
    }

    // Filter Status Aktif/Nonaktif
    if ($request->filled('is_active')) {
        $query->where('is_active', $request->is_active === 'aktif' ? 1 : 0);
    }

    // Filter Provinsi
    if ($selectedProvinsiId) {
        $query->where('provinsi_id', $selectedProvinsiId);
    }

    // Filter Kabupaten
    if ($selectedKabupatenId) {
        $query->where('kabupaten_id', $selectedKabupatenId);
    }

    // Filter Kecamatan
    if ($selectedKecamatanId) {
        $query->where('kecamatan_id', $selectedKecamatanId);
    }

    // Filter Tipe Partner
    if ($request->filled('tipe')) {
        $query->where('tipe', $request->tipe);
    }

    // Filter Keanggotaan
    if ($request->filled('keanggotaan_id')) {
        $query->where('keanggotaan_id', $request->keanggotaan_id);
    }

    // ========== SORTING ==========
    $sortField = $request->get('sort_field', 'created_at');
    $sortDirection = $request->get('sort_direction', 'desc');

    $allowedSortFields = [
        'kode_partner',
        'nama_perusahaan',
        'status_partner',
        'is_active',
        'created_at'
    ];

    if (in_array($sortField, $allowedSortFields)) {
        $query->orderBy($sortField, $sortDirection);
    } else {
        $query->latest();
    }

    // ========== PAGINATION ==========
    $perPage = $request->get('per_page', 10);
    $partnerKecamatans = $query->paginate($perPage)->withQueryString();

    // ========== DATA UNTUK FILTER DROPDOWN ==========
    
    // 1. Ambil semua provinsi (untuk dropdown filter)
    if ($isSbu) {
        // SBU: hanya provinsi dalam naungan
        $sbu = SbuKoordinator::with('provinsis')->find($user->sbu_id);
        if ($sbu) {
            $provinsiIds = $sbu->provinsis->pluck('id')->toArray();
            $provinsis = WilayahIndo::whereIn('id', $provinsiIds)->orderBy('nama')->get();
        } else {
            $provinsis = collect();
        }
    } else {
        // Admin & Partner
        $provinsis = WilayahIndo::where(function ($q) {
            $q->whereNull('parent_id')
                ->orWhere('parent_id', '0')
                ->orWhere('parent_id', '');
        })->orderBy('nama')->get();
    }
    
    // 2. Ambil semua kabupaten (untuk dynamic dropdown)
    $allKabupatens = WilayahIndo::whereNotNull('parent_id')
        ->where('parent_id', '!=', '0')
        ->where('parent_id', '!=', '')
        ->orderBy('nama')
        ->get();
    
    // 3. Ambil semua kecamatan (untuk dynamic dropdown)
    $allKecamatans = WilayahIndo::whereNotNull('parent_id')
        ->where('parent_id', '!=', '0')
        ->where('parent_id', '!=', '')
        ->orderBy('nama')
        ->get();
    
    // 4. Kabupaten yang ditampilkan (berdasarkan provinsi yang dipilih)
    $kabupatens = collect();
    if ($selectedProvinsiId) {
        $kabupatens = $allKabupatens->where('parent_id', $selectedProvinsiId);
    }
    
    // 5. Kecamatan yang ditampilkan (berdasarkan kabupaten yang dipilih)
    $kecamatans = collect();
    if ($selectedKabupatenId) {
        $kecamatans = $allKecamatans->where('parent_id', $selectedKabupatenId);
    }

    $statusOptions = [
        'calon' => 'Calon',
        'aktif' => 'Aktif'
    ];

    $tipeOptions = [
        'individu' => 'Individu',
        'perusahaan' => 'Perusahaan'
    ];

    $keanggotaans = MasterKeanggotaan::where('is_active', true)
        ->orderBy('kode')
        ->get();

    return view('partner_kecamatan.index', compact(
        'partnerKecamatans',
        'provinsis',
        'kabupatens',
        'kecamatans',
        'allKabupatens',
        'allKecamatans',
        'statusOptions',
        'tipeOptions',
        'keanggotaans',
        'isAdmin',
        'isPartner',
        'isSbu',
        'userProvinsiId',
        'userKabupatenId',
        'userProvinsiNama',
        'userKabupatenNama',
        'selectedProvinsiId',
        'selectedKabupatenId',
        'selectedKecamatanId'
    ));
}
    /* =========================
     * CREATE
     * ========================= */
public function create()
{
    $user = auth()->user();
    $isAdmin = $user->hasRole('admin_pusat');
    $isPartner = $user->hasRole('partner');
    $isSbu = $user->hasRole('sbu_koordinator');
    
    // Data untuk partner (terkunci)
    $partnerProvinsiId = null;
    $partnerKabupatenId = null;
    $partnerProvinsiNama = '-';
    $partnerKabupatenNama = '-';
    $partnerData = null;
    
    // ========== PARTNER BERDASARKAN ROLE ==========
    $partners = collect();
    $partnersByKabupaten = [];
    
    if ($isAdmin) {
        // ADMIN: semua partner
        $partners = Partner::select('id', 'kode_partner', 'nama_perusahaan', 'kabupaten_id')
            ->orderBy('nama_perusahaan')
            ->get();
        $partnersByKabupaten = $partners->groupBy('kabupaten_id');
        
        // ========== UNTUK ADMIN: ambil semua SBU beserta provinsinya ==========
        $allSbus = SbuKoordinator::with('provinsis')->orderBy('nama_sbu')->get();
        
        // Buat map SBU ke provinsi IDs
        $sbuProvinsiMap = [];
        foreach ($allSbus as $sbu) {
            $sbuProvinsiMap[$sbu->id] = $sbu->provinsis->pluck('id')->toArray();
        }
        
    } elseif ($isSbu) {
        // SBU: hanya partner yang sbu_koordinator_id = user->sbu_id
        $partners = Partner::select('id', 'kode_partner', 'nama_perusahaan', 'kabupaten_id')
            ->where('sbu_koordinator_id', $user->sbu_id)
            ->orderBy('nama_perusahaan')
            ->get();
        $partnersByKabupaten = $partners->groupBy('kabupaten_id');
        
        $allSbus = collect();
        $sbuProvinsiMap = [];
        
    } else {
        $allSbus = collect();
        $sbuProvinsiMap = [];
    }
    
    // ========== AMBIL SEMUA DATA WILAYAH UNTUK DROPDOWN DINAMIS ==========
    $allProvinsis = WilayahIndo::where(function ($q) {
        $q->whereNull('parent_id')
            ->orWhere('parent_id', '0')
            ->orWhere('parent_id', '');
    })->orderBy('nama')->get();
    
    $allKabupatens = WilayahIndo::whereNotNull('parent_id')
        ->where('parent_id', '!=', '0')
        ->where('parent_id', '!=', '')
        ->orderBy('nama')
        ->get();
    
    $allKecamatans = WilayahIndo::whereNotNull('parent_id')
        ->where('parent_id', '!=', '0')
        ->where('parent_id', '!=', '')
        ->orderBy('nama')
        ->get();
    
    // Data provinsi berdasarkan role
    $selectedSbuId = old('sbu_filter');
    
    if ($isPartner) {
        $partnerData = Partner::with(['provinsi', 'kabupaten'])->find($user->partner_id);
        if ($partnerData) {
            $partnerProvinsiId = $partnerData->provinsi_id;
            $partnerKabupatenId = $partnerData->kabupaten_id;
            $partnerProvinsiNama = $partnerData->provinsi->nama ?? '-';
            $partnerKabupatenNama = $partnerData->kabupaten->nama ?? '-';
        }
        $provinsis = collect();
        
    } elseif ($isSbu) {
        $sbu = SbuKoordinator::with('provinsis')->find($user->sbu_id);
        if ($sbu) {
            $provinsiIds = $sbu->provinsis->pluck('id')->toArray();
            $provinsis = WilayahIndo::whereIn('id', $provinsiIds)->orderBy('nama')->get();
        } else {
            $provinsis = $allProvinsis;
        }
        
    } elseif ($isAdmin && $selectedSbuId) {
        // ADMIN dengan SBU dipilih: provinsi sesuai SBU
        $sbu = SbuKoordinator::with('provinsis')->find($selectedSbuId);
        if ($sbu) {
            $provinsiIds = $sbu->provinsis->pluck('id')->toArray();
            $provinsis = WilayahIndo::whereIn('id', $provinsiIds)->orderBy('nama')->get();
        } else {
            $provinsis = $allProvinsis;
        }
        
    } else {
        // ADMIN tanpa SBU dipilih: semua provinsi
        $provinsis = $allProvinsis;
    }
    
    // ========== DATA UNTUK OLD VALUE ==========
    $selectedProvinsiId = old('provinsi_id', $partnerProvinsiId);
    $selectedKabupatenId = old('kabupaten_id', $partnerKabupatenId);
    $selectedKecamatanId = old('kecamatan_id');
    
    $kabupatens = collect();
    if ($selectedProvinsiId) {
        $kabupatens = $allKabupatens->where('parent_id', $selectedProvinsiId);
    }
    
    $kecamatans = collect();
    if ($selectedKabupatenId) {
        $kecamatans = $allKecamatans->where('parent_id', $selectedKabupatenId);
    }
    
    $keanggotaans = MasterKeanggotaan::where('is_active', true)
        ->orderBy('kode')
        ->get();
    
    return view('partner_kecamatan.create', compact(
        'provinsis',
        'keanggotaans',
        'kabupatens',
        'kecamatans',
        'allProvinsis',
        'allKabupatens',
        'allKecamatans',
        'isAdmin',
        'isPartner',
        'isSbu',
        'partnerProvinsiId',
        'partnerKabupatenId',
        'partnerProvinsiNama',
        'partnerKabupatenNama',
        'selectedProvinsiId',
        'selectedKabupatenId',
        'selectedKecamatanId',
        'partners',
        'partnersByKabupaten',
        'allSbus',
        'sbuProvinsiMap',
        'selectedSbuId'
    ));
}
    /* =========================
     * STORE
     * ========================= */
  public function store(Request $request)
{
    $user = auth()->user();
    $isPartner = $user->hasRole('partner');
    $isAdmin = $user->hasRole('admin_pusat');
    
    // ========== VALIDASI BERDASARKAN ROLE ==========
    $rules = [
        'provinsi_id'   => 'required|exists:wilayah_indo,id',
        'kabupaten_id'  => 'required|exists:wilayah_indo,id',
        'kecamatan_id'  => 'required|exists:wilayah_indo,id',

        'nama_perusahaan' => 'required|string|max:255',
        'nama_pic'        => 'required|string|max:255',
        'email'           => 'nullable|email|unique:partner_kecamatan,email',
        'no_hp'           => 'required|string|max:20',

        'alamat'    => 'required|string',
        'latitude'  => 'nullable|string',
        'longitude' => 'nullable|string',

        'tipe'           => 'required|in:individu,perusahaan',
        'keanggotaan_id' => 'required|exists:master_keanggotaan,id',

        'no_ktp' => 'required|string|max:50',
        'upload_foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',

        'no_npwp' => 'required|string|max:50',
        'upload_foto_npwp' => 'required|image|mimes:jpg,jpeg,png|max:2048',

        'upload_foto_pribadi' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'upload_foto_kantor'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ];
    
    // Jika admin, wajib pilih partner induk
    if ($isAdmin) {
        $rules['partner_induk_id'] = 'required|exists:partners,id';
    }
    
    $validator = validator($request->all(), $rules, [
        'upload_foto_ktp.required' => 'Foto KTP wajib diisi.',
        'upload_foto_ktp.image'    => 'Foto KTP harus berupa gambar.',
        'upload_foto_npwp.required' => 'Foto NPWP wajib diisi.',
        'upload_foto_pribadi.required' => 'Foto pribadi wajib diisi.',
        'upload_foto_kantor.required' => 'Foto kantor wajib diisi.',
        'partner_induk_id.required' => 'Partner induk wajib dipilih.',
    ]);
    
    // Jika validasi gagal, simpan file temporary
    if ($validator->fails()) {
        // Simpan file yang sudah diupload ke temporary session
        $tempFiles = [];
        
        if ($request->hasFile('upload_foto_ktp')) {
            $tempFiles['temp_ktp'] = $request->file('upload_foto_ktp')->store('temp/ktp', 'public');
        }
        if ($request->hasFile('upload_foto_npwp')) {
            $tempFiles['temp_npwp'] = $request->file('upload_foto_npwp')->store('temp/npwp', 'public');
        }
        if ($request->hasFile('upload_foto_pribadi')) {
            $tempFiles['temp_pribadi'] = $request->file('upload_foto_pribadi')->store('temp/pribadi', 'public');
        }
        if ($request->hasFile('upload_foto_kantor')) {
            $tempFiles['temp_kantor'] = $request->file('upload_foto_kantor')->store('temp/kantor', 'public');
        }
        
        return redirect()->back()
            ->withInput()
            ->with('temp_files', $tempFiles)
            ->withErrors($validator);
    }
    
    // Validasi hirarki wilayah
    $this->validateWilayahHierarchy(
        $request->provinsi_id,
        $request->kabupaten_id,
        $request->kecamatan_id
    );

    // Generate kode partner
    $kode = $this->generateKodePartner($request->kecamatan_id);

    // Upload file
    $ktpPath         = $request->file('upload_foto_ktp')->store('partner_kecamatan/ktp', 'public');
    $npwpPath        = $request->file('upload_foto_npwp')->store('partner_kecamatan/npwp', 'public');
    $fotoPribadiPath = $request->file('upload_foto_pribadi')->store('partner_kecamatan/pribadi', 'public');
    $fotoKantorPath  = $request->file('upload_foto_kantor')->store('partner_kecamatan/kantor', 'public');

    // ========== TENTUKAN PARTNER_INDUK_ID ==========
    if ($isPartner) {
        $partnerIndukId = $user->partner_id;
    } else {
        $partnerIndukId = $request->partner_induk_id;
    }

    PartnerKecamatan::create([
        'partner_induk_id' => $partnerIndukId,
        'kode_partner'     => $kode,

        'provinsi_id'  => $request->provinsi_id,
        'kabupaten_id' => $request->kabupaten_id,
        'kecamatan_id' => $request->kecamatan_id,

        'nama_perusahaan' => $request->nama_perusahaan,
        'nama_pic'        => $request->nama_pic,
        'email'           => $request->email,
        'no_hp'           => $request->no_hp,

        'alamat'    => $request->alamat,
        'latitude'  => $request->latitude,
        'longitude' => $request->longitude,

        'tipe'           => $request->tipe,
        'keanggotaan_id' => $request->keanggotaan_id,

        'no_ktp' => $request->no_ktp,
        'upload_foto_ktp' => $ktpPath,

        'no_npwp' => $request->no_npwp,
        'upload_foto_npwp' => $npwpPath,

        'upload_foto_pribadi' => $fotoPribadiPath,
        'upload_foto_kantor'  => $fotoKantorPath,

        'is_active' => $request->status_partner === 'aktif',
    ]);

    return redirect()
        ->route('partner-kecamatan.index')
        ->with('success', 'Partner Kecamatan berhasil ditambahkan');
}
    /* =========================
     * EDIT
     * ========================= */
   public function edit(PartnerKecamatan $partnerKecamatan)
{
    $user = auth()->user();
    $isAdmin = $user->hasRole('admin_pusat');
    $isPartner = $user->hasRole('partner');
    $isSbu = $user->hasRole('sbu_koordinator');
    
    $this->guardPartner($partnerKecamatan);

    // Ambil data provinsi
    if ($isSbu) {
        // SBU: hanya provinsi dalam naungan
        $sbu = SbuKoordinator::with('provinsis')->find($user->sbu_id);
        if ($sbu) {
            $provinsiIds = $sbu->provinsis->pluck('id')->toArray();
            $provinsis = WilayahIndo::whereIn('id', $provinsiIds)->orderBy('nama')->get();
        } else {
            $provinsis = WilayahIndo::where(function ($q) {
                $q->whereNull('parent_id')
                    ->orWhere('parent_id', '0')
                    ->orWhere('parent_id', '');
            })->orderBy('nama')->get();
        }
    } else {
        $provinsis = WilayahIndo::where(function ($q) {
            $q->whereNull('parent_id')
                ->orWhere('parent_id', '0')
                ->orWhere('parent_id', '');
        })->orderBy('nama')->get();
    }

    // Ambil kabupaten berdasarkan provinsi yang dipilih
    $kabupatens = collect();
    if ($partnerKecamatan->provinsi_id) {
        $kabupatens = WilayahIndo::where('parent_id', $partnerKecamatan->provinsi_id)
            ->orderBy('nama')
            ->get();
    }

    // Ambil kecamatan berdasarkan kabupaten yang dipilih
    $kecamatans = collect();
    if ($partnerKecamatan->kabupaten_id) {
        $kecamatans = WilayahIndo::where('parent_id', $partnerKecamatan->kabupaten_id)
            ->orderBy('nama')
            ->get();
    }

    $keanggotaans = MasterKeanggotaan::where('is_active', true)
        ->orderBy('kode')
        ->get();

    return view('partner_kecamatan.edit', compact(
        'partnerKecamatan',
        'provinsis',
        'kabupatens',
        'kecamatans',
        'keanggotaans',
        'isAdmin',
        'isPartner',
        'isSbu'
    ));
}
    /* =========================
     * UPDATE
     * ========================= */
   public function update(Request $request, PartnerKecamatan $partnerKecamatan)
{
    $this->guardPartner($partnerKecamatan);

    $request->validate([
        'provinsi_id'  => 'required|exists:wilayah_indo,id',
        'kabupaten_id' => 'required|exists:wilayah_indo,id',
        'kecamatan_id' => 'required|exists:wilayah_indo,id',

        'nama_perusahaan' => 'required|string|max:255',
        'nama_pic'        => 'required|string|max:255',
        'email' => [
            'nullable',
            'email',
            Rule::unique('partner_kecamatan')->ignore($partnerKecamatan->id),
        ],
        'no_hp' => 'required|string|max:20',

        'alamat' => 'required|string',

        // 'status_partner' => 'required|in:calon,aktif',
        'tipe'           => 'required|in:individu,perusahaan',
        'keanggotaan_id' => 'required|exists:master_keanggotaan,id',

        'upload_foto_ktp'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'upload_foto_npwp'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'upload_foto_pribadi'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'upload_foto_kantor'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $this->validateWilayahHierarchy(
        $request->provinsi_id,
        $request->kabupaten_id,
        $request->kecamatan_id
    );

    $data = $request->only([
        'provinsi_id',
        'kabupaten_id',
        'kecamatan_id',
        'nama_perusahaan',
        'nama_pic',
        'email',
        'no_hp',
        'alamat',
        'latitude',
        'longitude',
        'status_partner',
        'tipe',
        'keanggotaan_id',
    ]);

    // HAPUS is_active dari sini
    // $data['is_active'] = $request->status_partner === 'aktif';

    // Handle file uploads
    $data['upload_foto_ktp'] = $this->handleFileUpload(
        $request,
        'upload_foto_ktp',
        $partnerKecamatan->upload_foto_ktp,
        'ktp'
    );

    $data['upload_foto_npwp'] = $this->handleFileUpload(
        $request,
        'upload_foto_npwp',
        $partnerKecamatan->upload_foto_npwp,
        'npwp'
    );

    $data['upload_foto_pribadi'] = $this->handleFileUpload(
        $request,
        'upload_foto_pribadi',
        $partnerKecamatan->upload_foto_pribadi,
        'pribadi'
    );

    $data['upload_foto_kantor'] = $this->handleFileUpload(
        $request,
        'upload_foto_kantor',
        $partnerKecamatan->upload_foto_kantor,
        'kantor'
    );

    // Regenerate kode jika kecamatan berubah
    if ($partnerKecamatan->kecamatan_id != $request->kecamatan_id) {
        $data['kode_partner'] = $this->generateKodePartner(
            $request->kecamatan_id,
            $partnerKecamatan->id
        );
    }

    $partnerKecamatan->update($data);

    return redirect()
        ->route('partner-kecamatan.index')
        ->with('success', 'Data berhasil diperbarui');
}

    /* =========================
     * DETAIL / SHOW
     * ========================= */
    public function show(PartnerKecamatan $partnerKecamatan)
    {
        $this->guardPartner($partnerKecamatan);

        $partnerKecamatan->load([
            'provinsi',
            'kabupaten',
            'kecamatan',
            'keanggotaan' 
        ]);

        return view('partner_kecamatan.detail', compact('partnerKecamatan'));
    }

    /* =========================
     * DELETE
     * ========================= */
    public function destroy(PartnerKecamatan $partnerKecamatan)
    {
        $this->guardPartner($partnerKecamatan);

        // Hapus file-file terkait
        if ($partnerKecamatan->upload_foto_ktp) {
            Storage::disk('public')->delete($partnerKecamatan->upload_foto_ktp);
        }
        if ($partnerKecamatan->upload_foto_npwp) {
            Storage::disk('public')->delete($partnerKecamatan->upload_foto_npwp);
        }
        if ($partnerKecamatan->upload_foto_pribadi) {
            Storage::disk('public')->delete($partnerKecamatan->upload_foto_pribadi);
        }
        if ($partnerKecamatan->upload_foto_kantor) {
            Storage::disk('public')->delete($partnerKecamatan->upload_foto_kantor);
        }

        $partnerKecamatan->delete();

        return redirect()
            ->route('partner-kecamatan.index')
            ->with('success', 'Data berhasil dihapus');
    }

    /* =========================
     * AJAX untuk Wilayah (Sesuai dengan form create)
     * ========================= */
    public function getKabupaten($provinsiId)
    {
        try {
            $kabupatens = WilayahIndo::where('parent_id', $provinsiId)
                ->orderBy('nama')
                ->get();
            return response()->json($kabupatens);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal memuat data'], 500);
        }
    }

    public function getKecamatan($kabupatenId)
    {
        try {
            $kecamatans = WilayahIndo::where('parent_id', $kabupatenId)
                ->orderBy('nama')
                ->get();
            return response()->json($kecamatans);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal memuat data'], 500);
        }
    }

    /* =========================
     * PRIVATE HELPERS
     * ========================= */

    protected function guardPartner($partnerKecamatan)
{
    $user = auth()->user();
    
    // Admin pusat bisa lihat semua
    if ($user->hasRole('admin_pusat')) {
        return true;
    }
    
    // Partner hanya bisa lihat miliknya sendiri
    if ($user->hasRole('partner')) {
        $partnerIndukId = $user->partner_id;
        if ($partnerKecamatan->partner_induk_id != $partnerIndukId) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }
        return true;
    }
    
    // SBU koordinator (tambahkan jika perlu)
    if ($user->hasRole('sbu_koordinator')) {
        // Logika untuk SBU
        return true;
    }
    
    abort(403, 'Anda tidak memiliki akses.');
}

    private function validateWilayahHierarchy($provinsiId, $kabupatenId, $kecamatanId)
    {
        $kabupatenValid = WilayahIndo::where('id', $kabupatenId)
            ->where('parent_id', $provinsiId)
            ->exists();

        $kecamatanValid = WilayahIndo::where('id', $kecamatanId)
            ->where('parent_id', $kabupatenId)
            ->exists();

        if (!$kabupatenValid || !$kecamatanValid) {
            abort(422, 'Struktur wilayah tidak valid.');
        }
    }

    private function generateKodePartner($kecamatanId, $ignoreId = null)
    {
        $kecamatan = WilayahIndo::findOrFail($kecamatanId);

        // Hapus semua titik dulu
        $cleanId = str_replace('.', '', $kecamatan->id);

        // Pastikan panjang 6 digit
        $kodeFull = str_pad($cleanId, 6, '0', STR_PAD_LEFT);

        // Format jadi xx.xx.xx
        $kodeWilayah =
            substr($kodeFull, 0, 2) . '.' .
            substr($kodeFull, 2, 2) . '.' .
            substr($kodeFull, 4, 2);

        // Hitung urutan
        $query = PartnerKecamatan::where('kecamatan_id', $kecamatanId);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        $jumlah = $query->count() + 1;
        $nomorUrut = str_pad($jumlah, 3, '0', STR_PAD_LEFT);

        return $kodeWilayah . '.' . $nomorUrut;
    }

    private function handleFileUpload(Request $request, $field, $oldFile = null, $subFolder = '')
    {
        if ($request->hasFile($field)) {
            // Hapus file lama jika ada
            if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                Storage::disk('public')->delete($oldFile);
            }

            // Upload file baru
            $folder = 'partner_kecamatan/' . ($subFolder ?: $field);
            return $request->file($field)->store($folder, 'public');
        }

        return $oldFile;
    }
}
