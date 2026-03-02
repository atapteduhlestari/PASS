<?php

namespace App\Http\Controllers;

use App\Models\PartnerKecamatan;
use App\Models\WilayahIndo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\MasterKeanggotaan;

class PartnerKecamatanController extends Controller
{
    /* =========================
     * INDEX with FILTERS
     * ========================= */
    public function index(Request $request)
    {
        $partnerIndukId = auth()->id();

        $query = PartnerKecamatan::where('partner_induk_id', $partnerIndukId)
            ->with(['provinsi', 'kabupaten', 'kecamatan', 'keanggotaan']);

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

        // Filter Status Partner
        if ($request->filled('status_partner')) {
            $query->where('status_partner', $request->status_partner);
        }

        // Filter Status Aktif/Nonaktif
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === 'aktif' ? 1 : 0);
        }

        // Filter Provinsi
        if ($request->filled('provinsi_id')) {
            $query->where('provinsi_id', $request->provinsi_id);
        }

        // Filter Kabupaten
        if ($request->filled('kabupaten_id')) {
            $query->where('kabupaten_id', $request->kabupaten_id);
        }

        // Filter Kecamatan
        if ($request->filled('kecamatan_id')) {
            $query->where('kecamatan_id', $request->kecamatan_id);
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

        // ========== DATA UNTUK FILTER ==========
        // Ambil provinsi (parent_id null atau 0)
        $provinsis = WilayahIndo::where(function ($q) {
            $q->whereNull('parent_id')
                ->orWhere('parent_id', '0')
                ->orWhere('parent_id', '');
        })
            ->orderBy('nama')
            ->get();

        $kabupatens = collect();
        $kecamatans = collect();

        if ($request->filled('provinsi_id')) {
            $kabupatens = WilayahIndo::where('parent_id', $request->provinsi_id)
                ->orderBy('nama')
                ->get();
        }

        if ($request->filled('kabupaten_id')) {
            $kecamatans = WilayahIndo::where('parent_id', $request->kabupaten_id)
                ->orderBy('nama')
                ->get();
        }

        $statusOptions = [
            'calon' => 'Calon',
            'aktif' => 'Aktif'
        ];

        $tipeOptions = [
            'individu' => 'Individu',
            'perusahaan' => 'Perusahaan'
        ];

        // $keanggotaanOptions = [
        //     'basic' => 'Basic',
        //     'premium' => 'Premium'
        // ];

        $keanggotaans = MasterKeanggotaan::where('is_active', true)
            ->orderBy('kode')
            ->get();

        return view('partner_kecamatan.index', compact(
            'partnerKecamatans',
            'provinsis',
            'kabupatens',
            'kecamatans',
            'statusOptions',
            'tipeOptions',
            'keanggotaans'
        ));
    }

    /* =========================
     * CREATE
     * ========================= */
    public function create()
    {
        $provinsis = WilayahIndo::where(function ($q) {
            $q->whereNull('parent_id')
                ->orWhere('parent_id', '0')
                ->orWhere('parent_id', '');
        })
            ->orderBy('nama')
            ->get();
        $keanggotaans = MasterKeanggotaan::where('is_active', true)
            ->orderBy('kode')
            ->get();

        return view('partner_kecamatan.create', compact('provinsis', 'keanggotaans'));
    }

    /* =========================
     * STORE
     * ========================= */
    public function store(Request $request)
    {
        $partnerInduk = auth()->user();

        $request->validate([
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

            'status_partner' => 'required|in:calon,aktif',
            'tipe'           => 'required|in:individu,perusahaan',
            'keanggotaan_id' => 'required|exists:master_keanggotaan,id',

            'no_ktp' => 'required|string|max:50',
            'upload_foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'no_npwp' => 'required|string|max:50',
            'upload_foto_npwp' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'upload_foto_pribadi' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'upload_foto_kantor'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'upload_foto_ktp.required' => 'Foto KTP wajib diisi.',
            'upload_foto_ktp.image'    => 'Foto KTP harus berupa gambar.',
            'upload_foto_npwp.required' => 'Foto NPWP wajib diisi.',
            'upload_foto_pribadi.required' => 'Foto pribadi wajib diisi.',
            'upload_foto_kantor.required' => 'Foto kantor wajib diisi.',
        ]);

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

        PartnerKecamatan::create([
            'partner_induk_id' => $partnerInduk->id,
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

            'status_partner' => $request->status_partner,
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
            ->route('admin.partner-kecamatan.index')
            ->with('success', 'Partner Kecamatan berhasil ditambahkan');
    }

    /* =========================
     * EDIT
     * ========================= */
    public function edit(PartnerKecamatan $partnerKecamatan)
    {
        $this->guardPartner($partnerKecamatan);

        $provinsis = WilayahIndo::where(function ($q) {
            $q->whereNull('parent_id')
                ->orWhere('parent_id', '0')
                ->orWhere('parent_id', '');
        })->orderBy('nama')->get();

        $keanggotaans = MasterKeanggotaan::where('is_active', true)
            ->orderBy('kode')
            ->get();

        return view('partner_kecamatan.edit', compact(
            'partnerKecamatan',
            'provinsis',
            'keanggotaans'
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

            'status_partner' => 'required|in:calon,aktif',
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

        $data['is_active'] = $request->status_partner === 'aktif';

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
            ->route('admin.partner-kecamatan.index')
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
            ->route('admin.partner-kecamatan.index')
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

    private function guardPartner(PartnerKecamatan $data)
    {
        if ($data->partner_induk_id !== auth()->id()) {
            abort(403, 'ANDA TIDAK PUNYA AKSES');
        }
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
