{{-- CREATE / EDIT MODAL --}}
<div id="wilayahModal"
     class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 p-6 relative">

        <div class="flex items-center justify-between mb-5">
            <h3 id="modalTitle" class="text-lg font-bold text-gray-800">
                Tambah Wilayah
            </h3>
            <button onclick="closeModal()"
                    class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="wilayahForm" method="POST">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="POST">

            {{-- ID --}}
            <div class="mb-4" id="idWrapper">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Kode ID <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="id"
                       id="wilayah_id"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                       placeholder="Contoh: 11, 1101, 1101010"
                       required>
                <p class="text-xs text-gray-400 mt-1">Kode BPS wilayah (tidak bisa diubah setelah disimpan)</p>
            </div>

            {{-- NAMA --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Nama Wilayah <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="nama"
                       id="wilayah_nama"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                       placeholder="Nama wilayah tanpa prefix Kab/Kota"
                       required>
            </div>

            {{-- TIPE --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Tipe <span class="text-red-500">*</span>
                </label>
                <select name="tipe"
                        id="wilayah_tipe"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        onchange="handleTipeChange()"
                        required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="provinsi">🏛 Provinsi</option>
                    <option value="kabkota">🏘 Kabupaten / Kota</option>
                    <option value="kecamatan">📍 Kecamatan</option>
                </select>
            </div>

            {{-- JENIS (hanya untuk Kab/Kota) --}}
            <div class="mb-4 hidden" id="jenisWrapper">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Jenis</label>
                <select name="jenis"
                        id="wilayah_jenis"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    <option value="">-- Pilih Jenis --</option>
                    <option value="Kabupaten">Kabupaten</option>
                    <option value="Kota">Kota</option>
                </select>
            </div>

            {{-- PARENT PROVINSI (untuk kabkota) --}}
            <div class="mb-4 hidden" id="parentProvinsiWrapper">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Provinsi <span class="text-red-500">*</span>
                </label>
                <select id="wilayah_parent_provinsi"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach($provinsiList as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- PARENT KAB/KOTA (untuk kecamatan) — 2 tahap --}}
            <div class="mb-4 hidden" id="parentKabWrapper">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Provinsi Induk <span class="text-red-500">*</span>
                </label>
                <select id="wilayah_prov_for_kec"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition mb-3"
                        onchange="loadKabkota(this.value)">
                    <option value="">-- Pilih Provinsi dulu --</option>
                    @foreach($provinsiList as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>

                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Kabupaten / Kota <span class="text-red-500">*</span>
                </label>
                <select id="wilayah_parent_kab"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        disabled>
                    <option value="">-- Pilih Provinsi dulu --</option>
                </select>
                <p class="text-xs text-gray-400 mt-1" id="kabLoadingText"></p>
            </div>

            {{-- BUTTON --}}
            <div class="flex justify-end gap-2 mt-6">
                <button type="button"
                        onclick="closeModal()"
                        class="px-5 py-2 text-sm rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-5 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition shadow-sm">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    const kabkotaCache = {};

    /* ========================================================
     * OPEN CREATE
     * ======================================================== */
    function openCreateModal() {
        document.getElementById('modalTitle').innerText = "Tambah Wilayah";

        const form = document.getElementById('wilayahForm');
        form.action = "{{ route('admin.wilayah.store') }}";
        document.getElementById('formMethod').value = "POST";

        // Reset
        form.reset();
        document.getElementById('wilayah_id').disabled = false;
        document.getElementById('idWrapper').classList.remove('hidden');
        resetParentFields();
        showModal();
    }

    window._openCreateModal = openCreateModal;

   /* ========================================================
 * OPEN EDIT
 * ======================================================== */
function openEditModal(id, nama, parentId, tipe, jenis) {
    document.getElementById('modalTitle').innerText = "Edit Wilayah";

    const form = document.getElementById('wilayahForm');
    form.action = `/admin/master/wilayah/${id}`;
    document.getElementById('formMethod').value = "PUT";

    // ID readonly saat edit
    document.getElementById('wilayah_id').value = id;
    document.getElementById('wilayah_id').disabled = true;

    document.getElementById('wilayah_nama').value = nama;
    document.getElementById('wilayah_tipe').value = tipe;
    
    // Set jenis dropdown sesuai value dari database (langsung, tanpa lowercase)
    const jenisSelect = document.getElementById('wilayah_jenis');
    if (jenisSelect && jenis) {
        jenisSelect.value = jenis;  // Langsung pakai value asli dari database
    }

    resetParentFields();
    handleTipeChange();

    // Set nilai parent setelah tipe ditampilkan
    if (tipe === 'kabkota') {
        document.getElementById('wilayah_parent_provinsi').value = parentId ?? '';
    } else if (tipe === 'kecamatan') {
        setKecamatanParent(parentId);
    }

    showModal();
}

    window._openEditModal = openEditModal;

    /* ========================================================
     * HANDLE TIPE CHANGE — tampilkan field yang relevan
     * ======================================================== */
    function handleTipeChange() {
        const tipe = document.getElementById('wilayah_tipe').value;

        // Sembunyikan semua parent wrapper
        document.getElementById('parentProvinsiWrapper').classList.add('hidden');
        document.getElementById('parentKabWrapper').classList.add('hidden');
        document.getElementById('jenisWrapper').classList.add('hidden');

        // Reset name attribute (agar hanya 1 yang submit parent_id)
        document.getElementById('wilayah_parent_provinsi').removeAttribute('name');
        document.getElementById('wilayah_parent_kab').removeAttribute('name');

        if (tipe === 'kabkota') {
            document.getElementById('parentProvinsiWrapper').classList.remove('hidden');
            document.getElementById('jenisWrapper').classList.remove('hidden');
            document.getElementById('wilayah_parent_provinsi').name = 'parent_id';
        }

        if (tipe === 'kecamatan') {
            document.getElementById('parentKabWrapper').classList.remove('hidden');
            document.getElementById('wilayah_parent_kab').name = 'parent_id';
        }
    }

    /* ========================================================
     * LOAD KABKOTA via Fetch (dengan cache)
     * ======================================================== */
    function loadKabkota(provinsiId, callback) {
        const kabSelect = document.getElementById('wilayah_parent_kab');
        const loadingText = document.getElementById('kabLoadingText');

        if (!provinsiId) {
            kabSelect.innerHTML = '<option value="">-- Pilih Provinsi dulu --</option>';
            kabSelect.disabled = true;
            return;
        }

        if (kabkotaCache[provinsiId]) {
            populateKabSelect(kabkotaCache[provinsiId]);
            if (callback) callback();
            return;
        }

        loadingText.textContent = 'Memuat data...';
        kabSelect.disabled = true;

        fetch(`/admin/master/wilayah/kabkota?provinsi_id=${provinsiId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            kabkotaCache[provinsiId] = data;
            populateKabSelect(data);
            loadingText.textContent = '';
            if (callback) callback();
        })
        .catch(() => {
            loadingText.textContent = 'Gagal memuat data kabupaten/kota.';
        });
    }

    function populateKabSelect(data) {
        const kabSelect = document.getElementById('wilayah_parent_kab');
        kabSelect.innerHTML = '<option value="">-- Pilih Kabupaten/Kota --</option>';
        data.forEach(item => {
            kabSelect.innerHTML += `<option value="${item.id}">${item.nama_lengkap ?? item.nama}</option>`;
        });
        kabSelect.disabled = false;
    }

    /* ========================================================
     * SET PARENT KECAMATAN saat Edit
     * ======================================================== */
    function setKecamatanParent(kabkotaId) {
        if (!kabkotaId) return;

        fetch(`/admin/master/wilayah/find?id=${kabkotaId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(item => {
            if (item && item.parent_id) {
                const provSelect = document.getElementById('wilayah_prov_for_kec');
                provSelect.value = item.parent_id;

                loadKabkota(item.parent_id, () => {
                    document.getElementById('wilayah_parent_kab').value = kabkotaId;
                });
            }
        })
        .catch(() => {});
    }

    /* ========================================================
     * HELPERS
     * ======================================================== */
    function resetParentFields() {
        document.getElementById('parentProvinsiWrapper').classList.add('hidden');
        document.getElementById('parentKabWrapper').classList.add('hidden');
        document.getElementById('jenisWrapper').classList.add('hidden');
        document.getElementById('wilayah_parent_provinsi').removeAttribute('name');
        document.getElementById('wilayah_parent_kab').removeAttribute('name');
    }

    function showModal() {
        const modal = document.getElementById('wilayahModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('wilayahModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    // Klik backdrop = tutup modal
    document.getElementById('wilayahModal').addEventListener('click', function (e) {
        if (e.target === this) closeModal();
    });
</script>