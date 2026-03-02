@csrf

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    
    {{-- =================== KOLOM KIRI =================== --}}
    <div class="space-y-4">
        
        {{-- Kode Produk --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Kode Produk</label>
            <input type="text"
                name="kode_produk"
                value="{{ old('kode_produk', $product->kode_produk ?? '') }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Masukkan kode produk"
                required>
        </div>

        {{-- Kategori --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Kategori</label>
            <select name="kategori_id" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white appearance-none" 
                style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27currentColor%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1.25rem; padding-right: 2.5rem;"
                required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ old('kategori_id', $product->kategori_id ?? '') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->category_name ?? $cat->name ?? $cat->id }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Jenis Barang --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Jenis Barang</label>
            <select name="tipe_produk" 
                id="tipe_produk"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white appearance-none" 
                style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27currentColor%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1.25rem; padding-right: 2.5rem;"
                required>
                <option value="">-- Pilih Jenis Barang --</option>
                <option value="main"
                    {{ old('tipe_produk', $product->tipe_produk ?? '') == 'main' ? 'selected' : '' }}>
                    Main
                </option>
                <option value="aksesoris"
                    {{ old('tipe_produk', $product->tipe_produk ?? '') == 'aksesoris' ? 'selected' : '' }}>
                    Aksesoris
                </option>
                <option value="services"
                    {{ old('tipe_produk', $product->tipe_produk ?? '') == 'services' ? 'selected' : '' }}>
                    Services
                </option>
            </select>
        </div>

        {{-- Nama Produk --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Nama Produk</label>
            <input type="text"
                name="nama_produk"
                value="{{ old('nama_produk', $product->nama_produk ?? '') }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Masukkan nama produk"
                required>
        </div>

        {{-- Satuan (Input) --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Satuan (Input)</label>
            <input type="text"
                name="input_satuan"
                value="{{ old('input_satuan', $product->input_satuan ?? '') }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Masukkan satuan">
        </div>

        {{-- Unit --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Unit</label>
            <select name="unit_id" 
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white appearance-none" 
                style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27currentColor%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1.25rem; padding-right: 2.5rem;"
                required>
                <option value="">-- Pilih Unit --</option>
                @foreach($units as $u)
                    <option value="{{ $u->unit_id }}"
                        {{ old('unit_id', $product->unit_id ?? '') == $u->unit_id ? 'selected' : '' }}>
                        {{ $u->unit_name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Harga Price List --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Harga Price List</label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">Rp.</span>
                <input type="number" 
                    step="0.01"
                    id="harga_price_list"
                    name="harga_price_list"
                    value="{{ old('harga_price_list', $product->harga_price_list ?? '') }}"
                    class="w-full border border-gray-300 rounded-lg pl-12 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="0">
            </div>
        </div>

        {{-- Harga Pokok Pembelian (HPP) --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Harga Pokok Pembelian (HPP)</label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">Rp.</span>
                <input type="number" 
                    id="harga_pokok_pembelian"
                    step="0.01"
                    name="harga_pokok_pembelian"
                    value="{{ old('harga_pokok_pembelian', $product->harga_pokok_pembelian ?? '') }}"
                    class="w-full border border-gray-300 rounded-lg pl-12 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="0">
            </div>
        </div>
        <p id="hpp-error" class="text-red-600 text-sm mt-1 hidden">
            HPP tidak boleh lebih besar dari Harga Price List
        </p>

    </div>

    {{-- =================== KOLOM KANAN =================== --}}
    <div class="space-y-6">
        
        {{-- Photo Produk (Main) --}}
        <div>
            <label class="block text-gray-700 font-medium mb-3">Photo Produk</label>
            <label class="cursor-pointer group block">
                <div class="w-full max-w-xs h-48 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50 hover:bg-gray-100 transition-colors relative overflow-hidden">
                    <img id="preview-main"
                        src="{{ isset($product) && $product->photo_produk ? asset('storage/'.$product->photo_produk) : '' }}"
                        class="w-full h-full object-cover {{ isset($product) && $product->photo_produk ? '' : 'hidden' }}">
                    
                    <div id="placeholder-main" class="text-center {{ isset($product) && $product->photo_produk ? 'hidden' : '' }}">
                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-sm text-gray-400 mt-2 block">Photo</span>
                    </div>

                    <input type="file"
                        name="photo_produk"
                        id="photo_produk"
                        class="hidden"
                        accept="image/*">
                </div>
            </label>
        </div>

        {{-- Photo Detail --}}
        <div>
            <label class="block text-gray-700 font-medium mb-3">Photo Detail</label>
            <div class="grid grid-cols-3 gap-3">
                @for($i = 0; $i < 4; $i++)
                    <label class="cursor-pointer group">
                        <div class="w-full aspect-square border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50 hover:bg-gray-100 transition-colors relative overflow-hidden">
                            <img id="preview-detail-{{ $i }}"
                                src="{{ isset($product) && isset($product->photos[$i]) ? asset('storage/'.$product->photos[$i]->photo_path) : '' }}"
                                class="w-full h-full object-cover {{ isset($product) && isset($product->photos[$i]) ? '' : 'hidden' }}">

                            <div id="placeholder-detail-{{ $i }}" class="text-center {{ isset($product) && isset($product->photos[$i]) ? 'hidden' : '' }}">
                                <svg class="w-8 h-8 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-xs text-gray-400 mt-1 block">Photo</span>
                            </div>

                            <input type="file"
                                name="photos[{{ $i }}]"
                                id="photo-detail-{{ $i }}"
                                class="hidden"
                                accept="image/*"
                                onchange="previewDetail(event, {{ $i }})">
                        </div>
                    </label>
                @endfor
            </div>
        </div>

        {{-- Spesifikasi Produk --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Spesifikasi Produk</label>
            <textarea name="spesifikasi_produk" 
                rows="4"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                placeholder="Masukkan spesifikasi produk...">{{ old('spesifikasi_produk', $product->spesifikasi_produk ?? '') }}</textarea>
        </div>

        {{-- Deskripsi Produk --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Deskripsi Produk</label>
            <textarea name="deskripsi_produk" 
                rows="4"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                placeholder="Masukkan deskripsi produk...">{{ old('deskripsi_produk', $product->deskripsi_produk ?? '') }}</textarea>
        </div>

    </div>
</div>

{{-- =================== SECTION ACCESSORIES & SERVICES (HANYA UNTUK MAIN) =================== --}}
<div id="accessory-section" class="mt-8"
     style="display: {{ old('tipe_produk', $product->tipe_produk ?? '') == 'main' ? 'block' : 'none' }}">

    {{-- ========== TABEL AKSESORIS ========== --}}
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800 text-lg">Aksesoris</h3>
            <button type="button"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition-colors flex items-center gap-2"
                onclick="addAccessoryRow()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Aksesoris
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Harga Price List</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">HPP</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Unit</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="accessory-table-body" class="bg-white divide-y divide-gray-200">
                    @if(isset($product) && $product->accessories)
                        @foreach($product->accessories as $acc)
                        @if($acc->tipe_produk === 'aksesoris')
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $acc->kode_produk }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $acc->nama_produk }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($acc->harga_price_list, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($acc->harga_pokok_pembelian, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $acc->unitData->unit_name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <button type="button"
                                    class="text-red-600 hover:text-red-800 font-medium transition-colors"
                                    onclick="removeRow(this, 'accessory')">
                                    Hapus
                                </button>
                                <input type="hidden" name="accessories[][accessory_id]" value="{{ $acc->id }}">
                            </td>
                        </tr>
                        @endif
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========== TABEL SERVICES ========== --}}
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800 text-lg">Services</h3>
            <button type="button"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg transition-colors flex items-center gap-2"
                onclick="addServiceRow()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Services
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Harga Price List</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">HPP</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Unit</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="service-table-body" class="bg-white divide-y divide-gray-200">
                    @if(isset($product) && $product->accessories)
                        @foreach($product->accessories as $srv)
                        @if($srv->tipe_produk === 'services')
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $srv->kode_produk }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $srv->nama_produk }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($srv->harga_price_list, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. {{ number_format($srv->harga_pokok_pembelian, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $srv->unitData->unit_name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <button type="button"
                                    class="text-red-600 hover:text-red-800 font-medium transition-colors"
                                    onclick="removeRow(this, 'service')">
                                    Hapus
                                </button>
                                <input type="hidden" name="services[][accessory_id]" value="{{ $srv->id }}">
                            </td>
                        </tr>
                        @endif
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- =================== TOMBOL AKSI =================== --}}
<div class="mt-8 flex justify-end gap-3">
    {{-- <a href="{{ route('products.index') }}"
       class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-colors">
        Brosur
    </a> --}}
    
    <a href="{{ route('admin.products.index') }}"
       class="px-6 py-2.5 bg-gray-700 hover:bg-gray-800 text-white font-medium rounded-lg transition-colors">
        Kembali
    </a>

    <button type="submit"
        class="px-6 py-2.5 bg-green-500 hover:bg-green-600 text-white font-medium rounded-lg transition-colors">
        Simpan
    </button>
</div>

{{-- =================== SCRIPT =================== --}}
<script>
// ================= UPDATE ACCESSORY OPTIONS =================
function updateAccessoryOptions() {

    // Ambil semua accessory_id yang sudah ada (select + hidden input)
    let selectedValues = [];

    // Dari select (row baru)
    document.querySelectorAll('.acc-select').forEach(select => {
        if (select.value) {
            selectedValues.push(select.value);
        }
    });

    // Dari hidden input (edit mode)
    document.querySelectorAll('input[name="accessories[][accessory_id]"]').forEach(input => {
        if (input.value) {
            selectedValues.push(input.value);
        }
    });

    // Disable option di semua select
    document.querySelectorAll('.acc-select').forEach(select => {

        const currentValue = select.value;

        select.querySelectorAll('option').forEach(option => {

            if (!option.value) return;

            if (selectedValues.includes(option.value) && option.value !== currentValue) {
                option.disabled = true;
            } else {
                option.disabled = false;
            }

        });
    });
}


// ================= UPDATE SERVICE OPTIONS =================
function updateServiceOptions() {

    let selectedValues = [];

    document.querySelectorAll('.srv-select').forEach(select => {
        if (select.value) {
            selectedValues.push(select.value);
        }
    });

    document.querySelectorAll('input[name="services[][accessory_id]"]').forEach(input => {
        if (input.value) {
            selectedValues.push(input.value);
        }
    });

    document.querySelectorAll('.srv-select').forEach(select => {

        const currentValue = select.value;

        select.querySelectorAll('option').forEach(option => {

            if (!option.value) return;

            if (selectedValues.includes(option.value) && option.value !== currentValue) {
                option.disabled = true;
            } else {
                option.disabled = false;
            }

        });
    });
}


// ================= REMOVE ROW =================
function removeRow(button, type) {
    button.closest('tr').remove();

    if (type === 'accessory') {
        updateAccessoryOptions();
    } else {
        updateServiceOptions();
    }
}

// ================= LOAD EDIT MODE =================
document.addEventListener('DOMContentLoaded', function() {
    updateAccessoryOptions();
    updateServiceOptions();
});

// Toggle accessory section based on tipe_produk
document.getElementById('tipe_produk').addEventListener('change', function() {
    document.getElementById('accessory-section').style.display =
        this.value === 'main' ? 'block' : 'none';
});

// Preview main photo
document.getElementById('photo_produk').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('preview-main').src = e.target.result;
        document.getElementById('preview-main').classList.remove('hidden');
        document.getElementById('placeholder-main').classList.add('hidden');
    };
    reader.readAsDataURL(file);
});

// Preview detail photos
function previewDetail(event, index) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('preview-detail-' + index).src = e.target.result;
        document.getElementById('preview-detail-' + index).classList.remove('hidden');
        document.getElementById('placeholder-detail-' + index).classList.add('hidden');
    };
    reader.readAsDataURL(file);
}

// Add accessory row
function addAccessoryRow() {
    const tbody = document.getElementById('accessory-table-body');
    
    const row = `
    <tr class="hover:bg-gray-50 transition-colors">
        <td class="px-6 py-4 whitespace-nowrap">
            <select name="accessories[][accessory_id]"
                    class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white appearance-none text-sm acc-select"
                    onchange="fillAccessoryRow(this); updateAccessoryOptions();">
                <option value="">-- Pilih Produk --</option>
                @foreach($accessories as $acc)
                    <option value="{{ $acc->id }}"
                        data-code="{{ $acc->kode_produk }}"
                        data-name="{{ $acc->nama_produk }}"
                        data-price="{{ $acc->harga_price_list }}"
                        data-hpp="{{ $acc->harga_pokok_pembelian }}"
                        data-unit="{{ $acc->unitData->unit_name ?? '-' }}">
                        {{ $acc->kode_produk }}
                    </option>
                @endforeach
            </select>
        </td>
        <td class="px-6 py-4 text-sm text-gray-900 acc-name">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 acc-price">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 acc-hpp">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 acc-unit">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-center">
            <button type="button"
                class="text-red-600 hover:text-red-800 font-medium transition-colors"
                onclick="removeRow(this, 'accessory')">Hapus</button>
        </td>
    </tr>
    `;

    tbody.insertAdjacentHTML('beforeend', row);

    // 🔥 PENTING: panggil setelah row benar-benar masuk
    updateAccessoryOptions();
}


// Add service row
function addServiceRow() {
    const tbody = document.getElementById('service-table-body');
    
    const row = `
    <tr class="hover:bg-gray-50 transition-colors">
        <td class="px-6 py-4 whitespace-nowrap">
            <select name="services[][accessory_id]"
                    class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white appearance-none text-sm srv-select"
                    onchange="fillServiceRow(this); updateServiceOptions();">
                <option value="">-- Pilih Produk --</option>
                @foreach($services as $srv)
                    <option value="{{ $srv->id }}"
                        data-code="{{ $srv->kode_produk }}"
                        data-name="{{ $srv->nama_produk }}"
                        data-price="{{ $srv->harga_price_list }}"
                        data-hpp="{{ $srv->harga_pokok_pembelian }}"
                        data-unit="{{ $srv->unitData->unit_name ?? '-' }}">
                        {{ $srv->kode_produk }}
                    </option>
                @endforeach
            </select>
        </td>
        <td class="px-6 py-4 text-sm text-gray-900 srv-name">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 srv-price">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 srv-hpp">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 srv-unit">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-center">
            <button type="button"
                class="text-red-600 hover:text-red-800 font-medium transition-colors"
                onclick="removeRow(this, 'service')">Hapus</button>
        </td>
    </tr>
    `;

    tbody.insertAdjacentHTML('beforeend', row);

    // 🔥 PENTING
    updateServiceOptions();
}


// Fill accessory row data
function fillAccessoryRow(select) {
    const tr = select.closest('tr');
    const option = select.options[select.selectedIndex];

    const name  = option.dataset.name;
    const price = option.dataset.price;
    const hpp   = option.dataset.hpp;
    const unit  = option.dataset.unit;

    tr.querySelector('.acc-name').innerText  = name ?? '-';
    tr.querySelector('.acc-price').innerText = price ? 'Rp. ' + new Intl.NumberFormat('id-ID').format(price) : '-';
    tr.querySelector('.acc-hpp').innerText   = hpp ? 'Rp. ' + new Intl.NumberFormat('id-ID').format(hpp) : '-';
    tr.querySelector('.acc-unit').innerText  = unit ?? '-';
}

// Fill service row data
function fillServiceRow(select) {
    const tr = select.closest('tr');
    const option = select.options[select.selectedIndex];

    const name  = option.dataset.name;
    const price = option.dataset.price;
    const hpp   = option.dataset.hpp;
    const unit  = option.dataset.unit;

    tr.querySelector('.srv-name').innerText  = name ?? '-';
    tr.querySelector('.srv-price').innerText = price ? 'Rp. ' + new Intl.NumberFormat('id-ID').format(price) : '-';
    tr.querySelector('.srv-hpp').innerText   = hpp ? 'Rp. ' + new Intl.NumberFormat('id-ID').format(hpp) : '-';
    tr.querySelector('.srv-unit').innerText  = unit ?? '-';
}

// ================= VALIDASI HPP VS PRICE LIST =================
const priceInput = document.getElementById('harga_price_list');
const hppInput   = document.getElementById('harga_pokok_pembelian');
const hppError   = document.getElementById('hpp-error');

function validateHarga() {

    const price = parseFloat(priceInput.value) || 0;
    const hpp   = parseFloat(hppInput.value) || 0;

    if (hpp > price && price !== 0) {

        hppInput.classList.add('border-red-500');
        hppError.classList.remove('hidden');

        return false;
    } else {
        hppInput.classList.remove('border-red-500');
        hppError.classList.add('hidden');

        return true;
    }
}

// Validasi saat input berubah
priceInput.addEventListener('input', validateHarga);
hppInput.addEventListener('input', validateHarga);

// Cegah submit jika salah
document.querySelector('form').addEventListener('submit', function(e) {
    if (!validateHarga()) {
        e.preventDefault();
        alert('Harga Pokok Pembelian tidak boleh lebih besar dari Harga Price List!');
    }
});

</script>