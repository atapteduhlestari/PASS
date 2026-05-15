<?php

namespace App\Http\Controllers;

use App\Models\MasterKeanggotaan;
use App\Models\Partner;
use App\Models\SbuKoordinator;
use App\Models\SbuKoordinatorWilayah;
use App\Models\WilayahIndo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PartnerController extends Controller
{
    /* =========================
     * INDEX with FILTERS
     * ========================= */
  public function index(Request $request)
{
    $query = Partner::with(['provinsi', 'kabupaten', 'sbuKoordinator', 'keanggotaan']);

    // 🔥 SBU hanya lihat partner miliknya
    if (auth()->user()->isSbu()) {
        $query->where('sbu_koordinator_id', auth()->user()->sbu_id);
    }

    // ========== FILTERS ==========
    // Filter Pencarian (Search)
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('kode_partner', 'LIKE', "%{$search}%")
                ->orWhere('nama_perusahaan', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")
                ->orWhere('no_hp', 'LIKE', "%{$search}%")
                ->orWhere('nama_pic', 'LIKE', "%{$search}%")
                ->orWhere('no_ktp', 'LIKE', "%{$search}%")
                ->orWhere('no_npwp', 'LIKE', "%{$search}%");
        });
    }

    // Filter Partner Temporary
    if ($request->partner_temporary == 'YES') {
        $query->where('partner_temporary', 'YES');
    }
    if ($request->partner_temporary == 'NO') {
        $query->where('partner_temporary', 'NO');
    }

    // Filter Status Partner
    if ($request->filled('status_partner')) {
        $query->where('status_partner', $request->status_partner);
    }

    // Filter Status Aktif/Nonaktif
    if ($request->filled('is_active')) {
        $query->where('is_active', $request->is_active === 'aktif' ? 1 : 0);
    }

    // Filter SBU (untuk Admin)
    if (auth()->user()->isAdmin() && $request->filled('sbu_koordinator_id')) {
        $query->where('sbu_koordinator_id', $request->sbu_koordinator_id);
    }

    // Filter Provinsi
    if ($request->filled('provinsi_id')) {
        $query->where('provinsi_id', $request->provinsi_id);
    }

    // Filter Kabupaten
    if ($request->filled('kabupaten_id')) {
        $query->where('kabupaten_id', $request->kabupaten_id);
    }

    // ========== TIDAK ADA FILTER KECAMATAN ==========
    // Partner Induk tidak punya kecamatan_id

    // Filter Tipe Partner
    if ($request->filled('tipe')) {
        $query->where('tipe', $request->tipe);
    }

    // Filter Keanggotaan
    if ($request->filled('keanggotaan_id')) {
        $query->where('keanggotaan_id', $request->keanggotaan_id);
    }

    // Filter Tanggal Mulai Bergabung
    if ($request->filled('mulai_bergabung_from')) {
        $query->whereDate('mulai_bergabung', '>=', $request->mulai_bergabung_from);
    }
    if ($request->filled('mulai_bergabung_to')) {
        $query->whereDate('mulai_bergabung', '<=', $request->mulai_bergabung_to);
    }

    // Filter Masa Berlaku Kontrak
    if ($request->filled('masa_berlaku_from')) {
        $query->whereDate('masa_berlaku_kontrak_sampai', '>=', $request->masa_berlaku_from);
    }
    if ($request->filled('masa_berlaku_to')) {
        $query->whereDate('masa_berlaku_kontrak_sampai', '<=', $request->masa_berlaku_to);
    }

    // Filter Kontrak Hampir Habis (30 hari)
    if ($request->filled('kontrak_hampir_habis') && $request->kontrak_hampir_habis == '1') {
        $query->where('status_partner', 'aktif')
            ->whereNotNull('masa_berlaku_kontrak_sampai')
            ->whereBetween('masa_berlaku_kontrak_sampai', [
                now()->startOfDay(),
                now()->addDays(30)->endOfDay()
            ]);
    }

    // Filter Kontrak Expired
    if ($request->filled('kontrak_expired') && $request->kontrak_expired == '1') {
        $query->where('status_partner', 'aktif')
            ->whereNotNull('masa_berlaku_kontrak_sampai')
            ->where('masa_berlaku_kontrak_sampai', '<', now()->startOfDay());
    }

    // ========== SORTING ==========
    $sortField = $request->get('sort_field', 'created_at');
    $sortDirection = $request->get('sort_direction', 'desc');

    $allowedSortFields = [
        'kode_partner',
        'nama_perusahaan',
        'status_partner',
        'is_active',
        'masa_berlaku_kontrak_dari',
        'masa_berlaku_kontrak_sampai',
        'created_at'
    ];

    if (in_array($sortField, $allowedSortFields)) {
        $query->orderBy($sortField, $sortDirection);
    } else {
        $query->latest();
    }

    // ========== PAGINATION ==========
    $perPage = $request->get('per_page', 10);
    $partners = $query->paginate($perPage)->withQueryString();

    // ========== DATA UNTUK FILTER DROPDOWN ==========
    $sbus = collect();
    if (auth()->user()->isAdmin()) {
        $sbus = SbuKoordinator::orderBy('nama_sbu')->get();
    }

    // ========== PROVINSI BERDASARKAN ROLE ==========
    if (auth()->user()->isSbu()) {
        $sbu = SbuKoordinator::with('provinsis')->find(auth()->user()->sbu_id);
        if ($sbu && $sbu->provinsis) {
            $provinsiIds = $sbu->provinsis->pluck('id')->toArray();
            $provinsis = WilayahIndo::whereIn('id', $provinsiIds)->orderBy('nama')->get();
        } else {
            $provinsis = collect();
        }
    } else {
        $provinsis = WilayahIndo::whereNull('parent_id')
            ->orWhere('parent_id', '0')
            ->orderBy('nama')
            ->get();
    }

    // SEMUA KABUPATEN (untuk dynamic dropdown)
    $allKabupatens = WilayahIndo::whereNotNull('parent_id')
        ->where('parent_id', '!=', '0')
        ->where('parent_id', '!=', '')
        ->orderBy('nama')
        ->get();

    // Kabupaten untuk filter (berdasarkan provinsi yang dipilih)
    $kabupatens = collect();
    if ($request->filled('provinsi_id')) {
        $kabupatens = $allKabupatens->where('parent_id', $request->provinsi_id);
    }

    $statusOptions = [
        'calon' => 'Calon',
        'aktif' => 'Aktif',
        'tidak aktif'=>'Tidak Aktif'
    ];

    $tipeOptions = [
        'personal' => 'Personal',
        'company' => 'Perusahaan'
    ];

    $keanggotaans = MasterKeanggotaan::where('is_active', true)
        ->orderBy('kode')
        ->get();

    return view('partners.index', compact(
        'partners',
        'sbus',
        'provinsis',
        'kabupatens',
        'allKabupatens',
        'statusOptions',
        'tipeOptions',
        'keanggotaans',
    ));
}
    /* =========================
     * CREATE
     * ========================= */
    public function create()
    {
        $user = auth()->user();

        $sbus = collect();

        if ($user->isAdmin()) {
            $sbus = SbuKoordinator::orderBy('nama_sbu')->get();
        }

        // 🔥 PERBAIKAN: Untuk SBU, gunakan sbu_id
        if ($user->isSbu()) {
            $sbus = SbuKoordinator::where('id', $user->sbu_id)->get();
        }

        $provinsis = collect();

        // Jika SBU, ambil provinsi yang menjadi wilayahnya
        if ($user->isSbu() && $user->sbu_id) {
            $provinsis = WilayahIndo::whereIn('id', function ($query) use ($user) {
                $query->select('provinsi_id')
                    ->from('sbu_koordinator_wilayah')
                    ->where('sbu_koordinator_id', $user->sbu_id);
            })->orderBy('nama')->get();
        }

        $keanggotaans = MasterKeanggotaan::where('is_active', true)
            ->orderBy('kode')
            ->get();

        return view('partners.create', compact(
            'sbus',
            'provinsis',
            'keanggotaans'
        ));
    }

    /* =========================
     * STORE
     * ========================= */
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'email' => 'required|email|unique:partners,email',
            'no_hp' => 'required',
            'alamat' => 'required',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'sbu_koordinator_id' => 'required|exists:sbu_koordinators,id',
            'provinsi_id' => 'required|exists:wilayah_indo,id',
            'kabupaten_id' => 'required|exists:wilayah_indo,id',
            // 'kabupaten_id' => [
            //     'required',
            //     'exists:wilayah_indo,id',
            //     function ($attribute, $value, $fail) use ($request) {
            //         $exists = Partner::where('sbu_koordinator_id', $request->sbu_koordinator_id)
            //             ->where('kabupaten_id', $value)
            //             ->where('status_partner', 'aktif')
            //             ->exists();

            //         if ($exists && $request->status_partner === 'aktif') {
            //             $fail('SBU ini sudah memiliki partner AKTIF di kabupaten/kota yang dipilih.');
            //         }
            //     },
            // ],
            'status_partner' => 'required|in:calon,aktif',
            'nomor_kontrak' => 'nullable|required_if:status_partner,aktif',
            'masa_berlaku_kontrak_dari' => 'nullable|required_if:status_partner,aktif|date',
            'masa_berlaku_kontrak_sampai' => 'nullable|required_if:status_partner,aktif|date|after_or_equal:masa_berlaku_kontrak_dari',
            'mulai_bergabung' => 'nullable|required_if:status_partner,aktif|date',
            'no_ktp' => 'required',
            'upload_foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'no_npwp' => 'required',
            'upload_foto_npwp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'keanggotaan_id' => 'required|exists:master_keanggotaan,id',
            'upload_foto_pribadi' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'upload_foto_kantor' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'upload_foto_pribadi.required' => 'Foto pribadi wajib diisi.',
            'upload_foto_pribadi.image'    => 'Foto pribadi harus berupa gambar.',
            'upload_foto_pribadi.mimes'    => 'Foto pribadi harus format jpg, jpeg, atau png.',
            'upload_foto_kantor.required'  => 'Foto kantor wajib diisi.',
            'upload_foto_kantor.image'     => 'Foto kantor harus berupa gambar.',
            'upload_foto_kantor.mimes'     => 'Foto kantor harus format jpg, jpeg, atau png.',
        ]);

        if ($user->isSbu()) {
            $request->merge([
                'sbu_koordinator_id' => $user->sbu_id  // PERBAIKAN: sbu_id
            ]);
        }

        $allowed = SbuKoordinatorWilayah::where(
            'sbu_koordinator_id',
            $request->sbu_koordinator_id
        )
            ->where('provinsi_id', str_pad($request->provinsi_id, 2, '0', STR_PAD_LEFT))
            ->exists();

        if (! $allowed) {
            return back()->withErrors([
                'provinsi_id' => 'Provinsi ini tidak termasuk teritori SBU Anda'
            ])->withInput();
        }

        $kabupatenValid = WilayahIndo::where('id', $request->kabupaten_id)
            ->where('parent_id', str_pad($request->provinsi_id, 2, '0', STR_PAD_LEFT))
            ->exists();

        if (! $kabupatenValid) {
            return back()->withErrors([
                'kabupaten_id' => 'Kabupaten tidak sesuai dengan provinsi'
            ])->withInput();
        }

        $ktpPath = $request->file('upload_foto_ktp')
            ? $request->file('upload_foto_ktp')->store('partners/ktp', 'public')
            : null;

        $npwpPath = $request->file('upload_foto_npwp')
            ? $request->file('upload_foto_npwp')->store('partners/npwp', 'public')
            : null;

        $fotoPribadiPath = $request->file('upload_foto_pribadi')
            ? $request->file('upload_foto_pribadi')->store('partners/pribadi', 'public')
            : null;

        $fotoKantorPath = $request->file('upload_foto_kantor')
            ? $request->file('upload_foto_kantor')->store('partners/kantor', 'public')
            : null;

        $kodePartner = Partner::generateKodePartner($request->kabupaten_id);

        Partner::create([
            'kode_partner' => $kodePartner,
            'nama_perusahaan' => $request->nama_perusahaan,
            'nama_pic' => $request->nama_pic,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'provinsi_id' => $request->provinsi_id,
            'kabupaten_id' => $request->kabupaten_id,
            'sbu_koordinator_id' => (int) $request->sbu_koordinator_id,
            'status_partner' => $request->status_partner,
            'tipe' => $request->tipe,
            'keanggotaan_id' => $request->keanggotaan_id,
            'no_ktp' => $request->no_ktp,
            'upload_foto_ktp' => $ktpPath,
            'no_npwp' => $request->no_npwp,
            'upload_foto_npwp' => $npwpPath,
            'upload_foto_pribadi' => $fotoPribadiPath,
            'upload_foto_kantor' => $fotoKantorPath,
            'nomor_kontrak' => $request->status_partner === 'aktif' ? $request->nomor_kontrak : null,
            'masa_berlaku_kontrak_dari' => $request->status_partner === 'aktif' ? $request->masa_berlaku_kontrak_dari : null,
            'masa_berlaku_kontrak_sampai' => $request->status_partner === 'aktif' ? $request->masa_berlaku_kontrak_sampai : null,
            'mulai_bergabung' => $request->status_partner === 'aktif' ? $request->mulai_bergabung : null,
            'is_active' => $request->status_partner === 'aktif',
        ]);

        return redirect()
            ->route('partners.index')
            ->with('success', 'Partner berhasil ditambahkan');
    }

    /* =========================
     * EDIT
     * ========================= */
    public function edit(Partner $partner)
    {
        // 🔥 PERBAIKAN: Guard akan menggunakan sbu_id
        $this->guardSbuPartner($partner);

        $user = auth()->user();
        $sbus = collect();

        if ($user->isAdmin()) {
            $sbus = SbuKoordinator::orderBy('nama_sbu')->get();
        }

        // 🔥 PERBAIKAN: Untuk SBU, gunakan sbu_id
        if ($user->isSbu()) {
            $sbus = SbuKoordinator::where('id', $user->sbu_id)->get();
        }

        $availableProvinsi = WilayahIndo::whereIn('id', function ($query) use ($partner) {
            $query->select('provinsi_id')
                ->from('sbu_koordinator_wilayah')
                ->where('sbu_koordinator_id', $partner->sbu_koordinator_id);
        })->orderBy('nama')->get();

        $availableKabupaten = collect();
        if ($partner->provinsi_id) {
            $availableKabupaten = WilayahIndo::where('parent_id', $partner->provinsi_id)
                ->orderBy('nama')
                ->get();
        }

        $keanggotaans = MasterKeanggotaan::where('is_active', true)
            ->orderBy('kode')
            ->get();

        return view('partners.edit', compact(
            'partner',
            'sbus',
            'availableProvinsi',
            'availableKabupaten',
            'keanggotaans'
        ));
    }

    /* =========================
     * UPDATE
     * ========================= */
    public function update(Request $request, Partner $partner)
    {
        $this->guardSbuPartner($partner);

        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('partners')->ignore($partner->id),
            ],
            'no_hp' => 'required',
            'alamat' => 'required',
            'sbu_koordinator_id' => 'required|exists:sbu_koordinators,id',
            'provinsi_id' => 'required|exists:wilayah_indo,id',
            'kabupaten_id' => [
                'required',
                'exists:wilayah_indo,id',
                function ($attribute, $value, $fail) use ($request, $partner) {
                    $exists = Partner::where('sbu_koordinator_id', $request->sbu_koordinator_id)
                        ->where('kabupaten_id', $value)
                        ->where('status_partner', 'aktif')
                        ->where('id', '!=', $partner->id)
                        ->exists();

                    if ($exists && $request->status_partner === 'aktif') {
                        $fail('SBU ini sudah memiliki partner AKTIF di kabupaten/kota yang dipilih.');
                    }
                },
            ],
            'status_partner' => 'required|in:calon,aktif',
            'nomor_kontrak' => 'nullable|required_if:status_partner,aktif',
            'masa_berlaku_kontrak_dari' => 'nullable|required_if:status_partner,aktif|date',
            'masa_berlaku_kontrak_sampai' => 'nullable|required_if:status_partner,aktif|date|after_or_equal:masa_berlaku_kontrak_dari',
            'mulai_bergabung' => 'nullable|required_if:status_partner,aktif|date',
            'upload_foto_ktp' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'upload_foto_npwp' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'upload_foto_pribadi' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'upload_foto_kantor' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if (auth()->user()->isSbu()) {
            $request->merge([
                'sbu_koordinator_id' => auth()->user()->sbu_id  // PERBAIKAN: sbu_id
            ]);
        }

        $allowed = SbuKoordinatorWilayah::where(
            'sbu_koordinator_id',
            $request->sbu_koordinator_id
        )
            ->where('provinsi_id', str_pad($request->provinsi_id, 2, '0', STR_PAD_LEFT))
            ->exists();

        $kabupatenValid = WilayahIndo::where('id', $request->kabupaten_id)
            ->where('parent_id', str_pad($request->provinsi_id, 2, '0', STR_PAD_LEFT))
            ->exists();

        if (! $kabupatenValid) {
            return back()->withErrors([
                'kabupaten_id' => 'Kabupaten tidak sesuai dengan provinsi'
            ])->withInput();
        }

        if (! $allowed) {
            return back()->withErrors([
                'provinsi_id' => 'Provinsi ini tidak termasuk teritori SBU Anda'
            ])->withInput();
        }

        if ($request->hasFile('upload_foto_ktp')) {
            $partner->upload_foto_ktp = $request->file('upload_foto_ktp')
                ->store('partners/ktp', 'public');
        }

        if ($request->hasFile('upload_foto_npwp')) {
            $partner->upload_foto_npwp = $request->file('upload_foto_npwp')
                ->store('partners/npwp', 'public');
        }

        if ($request->hasFile('upload_foto_pribadi')) {
            $partner->upload_foto_pribadi = $request->file('upload_foto_pribadi')
                ->store('partners/pribadi', 'public');
        }

        if ($request->hasFile('upload_foto_kantor')) {
            $partner->upload_foto_kantor = $request->file('upload_foto_kantor')
                ->store('partners/kantor', 'public');
        }

        $partner->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'nama_pic' => $request->nama_pic,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status_partner' => $request->status_partner,
            'tipe' => $request->tipe,
            'keanggotaan_id' => $request->keanggotaan_id,
            'no_ktp' => $request->no_ktp,
            'no_npwp' => $request->no_npwp,
            'nomor_kontrak' => $request->status_partner === 'aktif' ? $request->nomor_kontrak : null,
            'masa_berlaku_kontrak_dari' => $request->status_partner === 'aktif' ? $request->masa_berlaku_kontrak_dari : null,
            'masa_berlaku_kontrak_sampai' => $request->status_partner === 'aktif' ? $request->masa_berlaku_kontrak_sampai : null,
            'mulai_bergabung' => $request->status_partner === 'aktif' ? $request->mulai_bergabung : null,
            'is_active' => $request->status_partner === 'aktif',
        ]);

        return redirect()
            ->route('partners.index')
            ->with('success', 'Data partner berhasil diperbarui');
    }

    /* =========================
     * SHOW / DETAIL
     * ========================= */
    public function show(Partner $partner)
    {
        $this->guardSbuPartner($partner);
        $partner->load(['provinsi', 'kabupaten', 'sbuKoordinator', 'keanggotaan']);
        return view('partners.show', compact('partner'));
    }

    /* =========================
     * DELETE
     * ========================= */
    public function destroy(Partner $partner)
    {
        $this->guardSbuPartner($partner);
        $partner->delete();
        return redirect()
            ->route('partners.index')
            ->with('success', 'Partner berhasil dihapus');
    }

    /* =========================
     * GUARD KHUSUS SBU
     * ========================= */
    private function guardSbuPartner(Partner $partner)
    {
        // 🔥 PERBAIKAN: Gunakan sbu_id, bukan sbu_koordinator_id
        if (
            auth()->user()->isSbu() &&
            $partner->sbu_koordinator_id !== auth()->user()->sbu_id  // PERBAIKAN: sbu_id
        ) {
            // Log untuk debugging
            \Illuminate\Support\Facades\Log::warning('Guard SBU Partner - Access Denied:', [
                'user_id' => auth()->id(),
                'user_sbu_id' => auth()->user()->sbu_id,
                'partner_sbu_id' => $partner->sbu_koordinator_id,
                'partner_id' => $partner->id,
                'partner_name' => $partner->nama_perusahaan
            ]);

            abort(403, 'ANDA TIDAK PUNYA AKSES');
        }
    }
     public function getPartnersBySbu($sbuId)
    {
        try {
            $partners = Partner::where('sbu_koordinator_id', $sbuId)
                ->select('id', 'kode_partner', 'nama_perusahaan')
                ->orderBy('nama_perusahaan')
                ->get();
            
            return response()->json($partners);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // app/Http/Controllers/PartnerController.php
public function getPartnersBySbuAndKabupaten($sbuId, $kabupatenId)
{
    try {
        $partners = Partner::where('sbu_koordinator_id', $sbuId)
            ->where('kabupaten_id', $kabupatenId)
            ->select('id', 'kode_partner', 'nama_perusahaan')
            ->orderBy('nama_perusahaan')
            ->get();
        
        return response()->json($partners);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
public function getAllPartners()
{
    $partners = Partner::orderBy('nama_perusahaan')
        ->select('id', 'kode_partner', 'nama_perusahaan')
        ->get();
    
    return response()->json($partners);
}
public function storeTemporary(Request $request)
{
    try {
        // $validated = $request->validate([
        //     'provinsi_id' => 'required|exists:wilayah_indo,id',
        //     'kabupaten_id' => 'required|exists:wilayah_indo,id',
        //     'sbu_koordinator_id' => 'required|exists:sbus,id',
        //     'nama_partner_temp' => 'required|string', // Terima dari frontend
        // ]);

        // Ambil data SBU
        $sbu = SbuKoordinator::find($request->sbu_koordinator_id);
        
        // Generate kode partner: Kabupaten ID - SBU ID
        $kodePartner = $request->kabupaten_id . '-' . $request->sbu_koordinator_id;
        
        $partner = Partner::create([
            'kode_partner' => $kodePartner,
            'nama_perusahaan' => $request->nama_partner_temp,
            'nama_pic' => $sbu->penanggung_jawab ?? null,
            'email' => $sbu->email ?? null,
            'no_hp' => $sbu->telp ?? null,
            'alamat' => $sbu->alamat ?? null,
            'provinsi_id' => $request->provinsi_id,
            'kabupaten_id' => $request->kabupaten_id,
            'sbu_koordinator_id' => $request->sbu_koordinator_id,
            'syarat_pembayaran' => 'CBD',
            'is_active' => true,
            'partner_temporary' => 'YES',
            'status_partner' => 'calon',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Partner temporary berhasil ditambahkan',
            'partner' => [
                'id' => $partner->id,
                'nama_perusahaan' => $partner->nama_perusahaan
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal menambahkan partner: ' . $e->getMessage()
        ], 500);
    }
}
}
