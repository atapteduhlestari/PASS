@csrf
<style>
/* Biarkan container tabel overflow terlihat */
.overflow-x-auto {
    overflow: visible !important;
}

table, tbody, tr, td {
    overflow: visible !important;
}

/* Styling dropdown */
.custom-dropdown {
    position: relative;
    width: 100%;
}

.dropdown-options {
    position: fixed;
    z-index: 99999;
    background: white;
    border: 1px solid #d1d5db;
    border-radius: 0.5rem;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
    max-height: 300px;
    overflow-y: auto;
    min-width: 300px;
}

/* Scrollbar styling */
.dropdown-options::-webkit-scrollbar {
    width: 8px;
}

.dropdown-options::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.dropdown-options::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.dropdown-options::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Hover effect untuk option */
.dropdown-option:hover {
    background-color: #f3f4f6;
}
</style>
<style>
    .category-checkbox-group {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 8px;
        max-height: 200px;
        overflow-y: auto;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background-color: #f8fafc;
    }
    
    .category-checkbox {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 10px;
        background-color: white;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }
    
    .category-checkbox:hover {
        border-color: #3b82f6;
        background-color: #eff6ff;
    }
    
    .category-checkbox input[type="checkbox"] {
        width: 16px;
        height: 16px;
        cursor: pointer;
        accent-color: #3b82f6;
    }
    
    .category-checkbox label {
        cursor: pointer;
        font-size: 13px;
        color: #1e293b;
        font-weight: normal;
    }
</style>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    {{-- =================== KOLOM KIRI =================== --}}
    <div class="space-y-4">

      {{-- Kode Produk (Hidden) --}}
<input type="hidden" name="kode_produk" value="{{ old('kode_produk', $product->kode_produk ?? '') }}">

{{-- Preview Kode Produk --}}
<div class="mb-4">
    <label class="block text-gray-700 font-medium mb-2">Kode Produk</label>
    <div class="bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5">
        <div id="kode_produk_preview">
            @if(isset($product) && $product->kode_produk)
                <span class="font-mono text-blue-600 font-semibold">{{ $product->kode_produk }}</span>
            @else
                <span class="text-gray-400">Akan otomatis terisi</span>
            @endif
        </div>
    </div>
</div>

     <div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        Kategori (bisa pilih lebih dari satu)
    </label>
    <div class="category-checkbox-group">
        @foreach($categories as $category)
            <div class="category-checkbox">
                <input type="checkbox" 
                       name="category_ids[]" 
                       value="{{ $category->id }}"
                       id="cat_{{ $category->id }}"
                       {{ isset($product) && $product->categories->contains($category->id) ? 'checked' : '' }}>
                <label for="cat_{{ $category->id }}">{{ $category->category_name }}</label>
            </div>
        @endforeach
    </div>
</div>

        {{-- Jenis Barang --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Jenis Barang</label>
            <select name="tipe_produk" id="tipe_produk"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white appearance-none"
                style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27currentColor%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1.25rem; padding-right: 2.5rem;"
                required>
                <option value="">-- Pilih Jenis Barang --</option>
                @foreach ($parameterProduk as $param)
                    <option value="{{ $param->jenis_produk }}" data-hpp="{{ $param->hpp_paramater }}"
                        data-label="{{ $param->jenis_produk_label }}"
                        {{ old('tipe_produk', $product->tipe_produk ?? '') == $param->jenis_produk ? 'selected' : '' }}>
                        {{ $param->jenis_produk_label }} ({{ $param->hpp_persen }})
                    </option>
                @endforeach
            </select>
            <p class="text-sm text-gray-500 mt-1">Pilih jenis barang untuk kalkulasi otomatis HPP</p>
        </div>

        {{-- Nama Produk --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Nama Produk</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk ?? '') }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Masukkan nama produk" required>
        </div>

        {{-- Satuan (Input) --}}
        <!-- <div>
            <label class="block text-gray-700 font-medium mb-2">Satuan (Input)</label>
            <input type="text" name="input_satuan" value="{{ old('input_satuan', $product->input_satuan ?? '') }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Masukkan satuan">
        </div> -->

        {{-- Unit --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Unit</label>
            <select name="unit_id"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white appearance-none"
                style="background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27currentColor%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1.25rem; padding-right: 2.5rem;"
                required>
                <option value="">-- Pilih Unit --</option>
                @foreach ($units as $u)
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
        <input type="text" id="harga_price_list" name="harga_price_list"
            value="{{ old('harga_price_list', isset($product) ? $product->harga_price_list : '') }}"
            class="w-full border border-gray-300 rounded-lg pl-12 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-right"
            placeholder="0"
            onkeyup="formatRupiah(this)"
            onkeypress="return onlyNumber(event)">
    </div>
</div>

{{-- Harga Pokok Pembelian (HPP) --}}
<div>
    <label class="block text-gray-700 font-medium mb-2">Harga Pokok Pembelian (HPP)</label>
    <div class="relative">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">Rp.</span>
        <input type="text" id="harga_pokok_pembelian" name="harga_pokok_pembelian"
            value="{{ old('harga_pokok_pembelian', isset($product) && $product->harga_pokok_pembelian ? $product->harga_pokok_pembelian : '') }}"
            class="w-full border border-gray-300 rounded-lg pl-12 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-right"
            placeholder="0"
            onkeyup="formatRupiah(this)"
            onkeypress="return onlyNumber(event)">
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
                <div
                    class="w-full max-w-xs h-48 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50 hover:bg-gray-100 transition-colors relative overflow-hidden">
                    <img id="preview-main"
                        src="{{ isset($product) && $product->photo_produk ? asset('storage/' . $product->photo_produk) : '' }}"
                        class="w-full h-full object-cover {{ isset($product) && $product->photo_produk ? '' : 'hidden' }}">

                    <div id="placeholder-main"
                        class="text-center {{ isset($product) && $product->photo_produk ? 'hidden' : '' }}">
                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span class="text-sm text-gray-400 mt-2 block">Photo</span>
                    </div>

                    <input type="file" name="photo_produk" id="photo_produk" class="hidden" accept="image/*">
                </div>
            </label>
        </div>

        {{-- Photo Detail --}}
        <div>
            <label class="block text-gray-700 font-medium mb-3">Photo Detail</label>
            <div class="grid grid-cols-3 gap-3">
                @for ($i = 0; $i < 4; $i++)
                    <label class="cursor-pointer group">
                        <div
                            class="w-full aspect-square border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50 hover:bg-gray-100 transition-colors relative overflow-hidden">
                            <img id="preview-detail-{{ $i }}"
                                src="{{ isset($product) && isset($product->photos[$i]) ? asset('storage/' . $product->photos[$i]->photo_path) : '' }}"
                                class="w-full h-full object-cover {{ isset($product) && isset($product->photos[$i]) ? '' : 'hidden' }}">

                            <div id="placeholder-detail-{{ $i }}"
                                class="text-center {{ isset($product) && isset($product->photos[$i]) ? 'hidden' : '' }}">
                                <svg class="w-8 h-8 mx-auto text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span class="text-xs text-gray-400 mt-1 block">Photo</span>
                            </div>

                            <input type="file" name="photos[{{ $i }}]"
                                id="photo-detail-{{ $i }}" class="hidden" accept="image/*"
                                onchange="previewDetail(event, {{ $i }})">
                        </div>
                    </label>
                @endfor
            </div>
        </div>

        {{-- Spesifikasi Produk --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Spesifikasi Produk</label>
            <textarea name="spesifikasi_produk" rows="4"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                placeholder="Masukkan spesifikasi produk...">{{ old('spesifikasi_produk', $product->spesifikasi_produk ?? '') }}</textarea>
        </div>

        {{-- Deskripsi Produk --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Deskripsi Produk</label>
            <textarea name="deskripsi_produk" rows="4"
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
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Price List</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">HPP</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Unit</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody id="accessory-table-body" class="bg-white divide-y divide-gray-200">
                @if (isset($product) && $product->accessories)
                    @foreach ($product->accessories as $acc)
                        @if ($acc->tipe_produk === 'aksesoris')
                            <tr class="hover:bg-gray-50 transition-colors">
                               <td class="px-6 py-4 relative min-w-[430px] w-1/3">
    <input type="hidden" name="accessories[][accessory_id]" value="{{ $acc->id }}">
    <div class="custom-dropdown relative">
        <input type="text"
            class="dropdown-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
            value="{{ $acc->kode_produk }} - {{ $acc->nama_produk }}"
            placeholder="Ketik kode atau nama produk..."
            autocomplete="off"
            onclick="toggleDropdown(this)">
        <div class="dropdown-options hidden absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
        </div>
    </div>
</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    Rp. <span class="price-list-value">{{ number_format($acc->harga_price_list, 0, ',', '.') }}</span>
                                 </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    Rp. <span class="hpp-value">{{ number_format($acc->harga_pokok_pembelian, 0, ',', '.') }}</span>
                                 </td>
                              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
    <span class="unit-value">
        @if(isset($acc->unitData->unit_name) && $acc->unitData->unit_name == 'Meter Persegi')
            m²
        @else
            {{ $acc->unitData->unit_name ?? '-' }}
        @endif
    </span>
</td>
                               <td class="px-6 py-4 whitespace-nowrap text-center">
    <button type="button"
        class="p-1.5 rounded-lg text-gray-400 hover:text-white hover:bg-red-500 focus:ring-2 focus:ring-red-300 transition-all duration-200"
        onclick="removeAccessoryRow(this)"
        title="Hapus">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
    </button>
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Harga Price List</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            HPP</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Unit</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody id="service-table-body" class="bg-white divide-y divide-gray-200">
                    @if (isset($product) && $product->accessories)
                        @foreach ($product->accessories as $srv)
                            @if ($srv->tipe_produk === 'services')
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $srv->kode_produk }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $srv->nama_produk }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp.
                                        {{ number_format($srv->harga_price_list, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp.
                                        {{ number_format($srv->harga_pokok_pembelian, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $srv->unitData->unit_name ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <button type="button"
                                            class="text-red-600 hover:text-red-800 font-medium transition-colors"
                                            onclick="removeRow(this, 'service')">
                                            Hapus
                                        </button>
                                        <input type="hidden" name="services[][accessory_id]"
                                            value="{{ $srv->id }}">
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
    {{-- Tombol Brosur --}}
   
        <a href="" 
           target="_blank"
           class="px-6 py-2.5 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors inline-flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Lihat Brosur
        </a>
   

    <a href="{{ route('admin.products.index') }}"
        class="px-6 py-2.5 bg-gray-700 hover:bg-gray-800 text-white font-medium rounded-lg transition-colors">
        Kembali
    </a>

    <button type="submit"
        class="px-6 py-2.5 bg-green-500 hover:bg-green-600 text-white font-medium rounded-lg transition-colors">
        Simpan
    </button>
</div>


<!-- ================ DATA & INISIALISASI ================= -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let accessoryData = [];
let activeDropdown = null;

// Load data dari PHP
document.addEventListener('DOMContentLoaded', function() {
    // Ambil data aksesoris
    accessoryData = {!! json_encode($allAccessories->map(function($item) {
        return [
            'id' => $item->id,
            'kode' => $item->kode_produk,
            'nama' => $item->nama_produk,
            'price' => (int) $item->harga_price_list,
            'hpp' => (int) $item->harga_pokok_pembelian,
            'unit' => ($item->unitData->unit_name == 'Meter Persegi' ? 'm²' : ($item->unitData->unit_name == 'Meter Kubik' ? 'm³' : ($item->unitData->unit_name ?? '-'))),
        ];
    })->values()) !!};
    
    // Inisialisasi dropdown
    initAllDropdowns();
    
    // HPP Calculation
    const hargaPriceList = document.getElementById('harga_price_list');
    const tipeProdukSelect = document.getElementById('tipe_produk');
    const hppPokokField = document.getElementById('harga_pokok_pembelian');
    
    // Format nilai awal (untuk edit)
    if (hargaPriceList && hargaPriceList.value) {
        let number = parseInt(hargaPriceList.value) || 0;
        hargaPriceList.value = new Intl.NumberFormat('id-ID').format(number);
    }
    
    if (hppPokokField && hppPokokField.value) {
        let number = parseInt(hppPokokField.value) || 0;
        hppPokokField.value = new Intl.NumberFormat('id-ID').format(number);
    }
    
    let typingTimer;
    const doneTypingInterval = 500;
    
    function hitungHPPViaAjax() {
        let harga = convertToNumber(hargaPriceList.value);
        const tipe = tipeProdukSelect.value;
        
        if (!tipe || !harga || harga <= 0) {
            hppPokokField.value = '';
            hppPokokField.readOnly = false;
            hppPokokField.classList.remove('bg-gray-100');
            hapusInfoParameter();
            return;
        }
        
        hppPokokField.value = 'Menghitung...';
        hppPokokField.classList.add('bg-gray-100');
        
        fetch('{{ route("admin.products.calculate-hpp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                tipe_produk: tipe,
                harga_price_list: harga
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                hppPokokField.value = new Intl.NumberFormat('id-ID').format(data.hpp);
                hppPokokField.readOnly = true;
                hppPokokField.classList.add('bg-gray-100');
                tampilkanInfoParameter(data.parameter);
            } else {
                hppPokokField.value = '';
                hppPokokField.readOnly = false;
                hppPokokField.classList.remove('bg-gray-100');
                hapusInfoParameter();
            }
            validateHarga();
        })
        .catch(error => {
            console.error('Error:', error);
            hppPokokField.value = '';
            hppPokokField.readOnly = false;
            hppPokokField.classList.remove('bg-gray-100');
            hapusInfoParameter();
        });
    }
    
    function tampilkanInfoParameter(parameter) {
        const hppParent = hppPokokField.closest('div');
        const existingInfo = document.getElementById('hpp-info');
        if (!existingInfo) {
            const infoDiv = document.createElement('p');
            infoDiv.className = 'text-xs text-green-600 mt-1';
            infoDiv.id = 'hpp-info';
            infoDiv.innerHTML = `✓ HPP dihitung otomatis berdasarkan ${parameter.label} (${parameter.hpp_persen})`;
            hppParent.appendChild(infoDiv);
        } else {
            existingInfo.innerHTML = `✓ HPP dihitung otomatis berdasarkan ${parameter.label} (${parameter.hpp_persen})`;
        }
    }
    
    function hapusInfoParameter() {
        const existingInfo = document.getElementById('hpp-info');
        if (existingInfo) existingInfo.remove();
    }
    
    if (hargaPriceList) {
        hargaPriceList.addEventListener('input', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(hitungHPPViaAjax, doneTypingInterval);
        });
    }
    
    if (tipeProdukSelect) {
        tipeProdukSelect.addEventListener('change', function() {
            clearTimeout(typingTimer);
            hitungHPPViaAjax();
            const isMain = this.value === 'main';
            const section = document.getElementById('accessory-section');
            if (section) section.style.display = isMain ? 'block' : 'none';
        });
    }
    
    if (tipeProdukSelect && tipeProdukSelect.value && hargaPriceList && hargaPriceList.value) {
        setTimeout(hitungHPPViaAjax, 500);
    }
});

// ================= FUNGSI CONVERT & FORMAT =================
function convertToNumber(rupiahString) {
    if (!rupiahString) return 0;
    let cleanString = String(rupiahString).replace(/\./g, '').replace(/[^\d]/g, '');
    return parseInt(cleanString) || 0;
}

function formatRupiah(input) {
    let value = input.value.replace(/[^\d]/g, '');
    if (value === '' || value === '0') {
        input.value = '';
        return;
    }
    let number = parseInt(value);
    input.value = new Intl.NumberFormat('id-ID').format(number);
}

function onlyNumber(event) {
    const charCode = event.which ? event.which : event.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        event.preventDefault();
        return false;
    }
    return true;
}

function formatNumber(number) {
    if (!number || number === 0) return '-';
    return new Intl.NumberFormat('id-ID').format(number);
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// ================= VALIDASI HARGA =================
function validateHarga() {
    const priceInput = document.getElementById('harga_price_list');
    const hppInput = document.getElementById('harga_pokok_pembelian');
    const hppError = document.getElementById('hpp-error');
    
    let price = convertToNumber(priceInput?.value);
    let hpp = convertToNumber(hppInput?.value);
    
    if (hpp > price && price !== 0) {
        hppInput?.classList.add('border-red-500');
        if (hppError) hppError.classList.remove('hidden');
        return false;
    } else {
        hppInput?.classList.remove('border-red-500');
        if (hppError) hppError.classList.add('hidden');
        return true;
    }
}

// ================= DROPDOWN FUNCTIONS =================
function initAllDropdowns() {
    document.querySelectorAll('.custom-dropdown').forEach(container => {
        const input = container.querySelector('.dropdown-input');
        const optionsDiv = container.querySelector('.dropdown-options');
        
        if (input && optionsDiv && !input.hasAttribute('data-initialized')) {
            input.setAttribute('data-initialized', 'true');
            input.addEventListener('input', function() { filterDropdownOptions(this); });
            document.addEventListener('click', function(e) {
                if (!container.contains(e.target)) optionsDiv.classList.add('hidden');
            });
        }
    });
}

function toggleDropdown(input) {
    const container = input.closest('.custom-dropdown');
    const optionsDiv = container.querySelector('.dropdown-options');
    
    document.querySelectorAll('.dropdown-options').forEach(opt => {
        if (opt !== optionsDiv) opt.classList.add('hidden');
    });
    
    const isHidden = optionsDiv.classList.contains('hidden');
    if (isHidden) {
        activeDropdown = container;
        filterDropdownOptions(input);
        const rect = input.getBoundingClientRect();
        optionsDiv.style.position = 'fixed';
        optionsDiv.style.top = (rect.bottom + 5) + 'px';
        optionsDiv.style.left = rect.left + 'px';
        optionsDiv.style.width = rect.width + 'px';
        optionsDiv.style.maxWidth = '400px';
        optionsDiv.classList.remove('hidden');
        optionsDiv.scrollTop = 0;
    } else {
        activeDropdown = null;
        optionsDiv.classList.add('hidden');
    }
}

function filterDropdownOptions(input) {
    const container = input.closest('.custom-dropdown');
    const optionsDiv = container.querySelector('.dropdown-options');
    const searchTerm = input.value.toLowerCase();
    
    const filtered = accessoryData.filter(item => 
        item.kode.toLowerCase().includes(searchTerm) || 
        item.nama.toLowerCase().includes(searchTerm)
    );
    
    if (filtered.length === 0) {
        optionsDiv.innerHTML = '<div class="px-4 py-3 text-gray-500 text-sm text-center">Tidak ada produk ditemukan</div>';
        return;
    }
    
    optionsDiv.innerHTML = filtered.map(item => `
        <div class="dropdown-option px-4 py-2 cursor-pointer border-b border-gray-100 last:border-0 hover:bg-gray-100"
            data-id="${item.id}"
            data-kode="${escapeHtml(item.kode)}"
            data-nama="${escapeHtml(item.nama)}"
            data-price="${item.price}"
            data-hpp="${item.hpp}"
            data-unit="${escapeHtml(item.unit)}"
            onclick="selectAccessory(this)">
            <div class="font-medium text-gray-900">${escapeHtml(item.kode)} - ${escapeHtml(item.nama)}</div>
            <div class="text-xs text-gray-500 mt-0.5">💰 Harga: Rp ${formatNumber(item.price)} | 📦 Unit: ${escapeHtml(item.unit)}</div>
        </div>
    `).join('');
    
    const rect = input.getBoundingClientRect();
    optionsDiv.style.top = (rect.bottom + 5) + 'px';
    optionsDiv.style.left = rect.left + 'px';
    optionsDiv.style.width = rect.width + 'px';
}

function selectAccessory(optionDiv) {
    const container = optionDiv.closest('.custom-dropdown');
    const input = container.querySelector('.dropdown-input');
    const optionsDiv = container.querySelector('.dropdown-options');
    const row = container.closest('tr');
    
    const id = optionDiv.dataset.id;
    const kode = optionDiv.dataset.kode;
    const nama = optionDiv.dataset.nama;
    const price = optionDiv.dataset.price;
    const hpp = optionDiv.dataset.hpp;
    const unit = optionDiv.dataset.unit;
    
    input.value = `${kode} - ${nama}`;
    
    const hiddenInput = row.querySelector('input[name="accessories[][accessory_id]"]');
    if (hiddenInput) hiddenInput.value = id;
    
    const priceSpan = row.querySelector('.price-list-value');
    const hppSpan = row.querySelector('.hpp-value');
    const unitSpan = row.querySelector('.unit-value');
    
    if (priceSpan) priceSpan.textContent = formatNumber(price);
    if (hppSpan) hppSpan.textContent = formatNumber(hpp);
    if (unitSpan) unitSpan.textContent = unit;
    
    optionsDiv.classList.add('hidden');
}

function updateDropdownPosition() {
    if (activeDropdown) {
        const input = activeDropdown.querySelector('.dropdown-input');
        const optionsDiv = activeDropdown.querySelector('.dropdown-options');
        if (input && optionsDiv && !optionsDiv.classList.contains('hidden')) {
            const rect = input.getBoundingClientRect();
            optionsDiv.style.top = (rect.bottom + 5) + 'px';
            optionsDiv.style.left = rect.left + 'px';
        }
    }
}

window.addEventListener('scroll', updateDropdownPosition);
window.addEventListener('resize', updateDropdownPosition);

// ================= CRUD ROWS =================
function addAccessoryRow() {
    const tbody = document.getElementById('accessory-table-body');
    if (!tbody) return;
    
    const newRow = document.createElement('tr');
    newRow.className = 'hover:bg-gray-50 transition-colors';
    newRow.innerHTML = `
        <td class="px-6 py-4 relative min-w-[430px] w-1/3">
            <input type="hidden" name="accessories[][accessory_id]" value="">
            <div class="custom-dropdown relative">
                <input type="text"
                    class="dropdown-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                    placeholder="Ketik kode atau nama produk..."
                    autocomplete="off"
                    onclick="toggleDropdown(this)">
                <div class="dropdown-options hidden absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto"></div>
            </div>
          </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. <span class="price-list-value">-</span></td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp. <span class="hpp-value">-</span></td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><span class="unit-value">-</span></td>
       <td class="px-6 py-4 whitespace-nowrap text-center">
    <button type="button"
        class="p-1.5 rounded-lg text-gray-400 hover:text-white hover:bg-red-500 focus:ring-2 focus:ring-red-300 transition-all duration-200"
        onclick="removeAccessoryRow(this)"
        title="Hapus">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
    </button>
</td>
    `;
    tbody.appendChild(newRow);
    
    const container = newRow.querySelector('.custom-dropdown');
    const input = container.querySelector('.dropdown-input');
    const optionsDiv = container.querySelector('.dropdown-options');
    
    input.addEventListener('input', function() { filterDropdownOptions(this); });
    document.addEventListener('click', function(e) {
        if (!container.contains(e.target)) optionsDiv.classList.add('hidden');
    });
}

function removeAccessoryRow(button) {
    if (confirm('Apakah Anda yakin ingin menghapus aksesoris ini?')) {
        button.closest('tr').remove();
    }
}

function addServiceRow() {
    const tbody = document.getElementById('service-table-body');
    if (!tbody) return;
    
    const services = @json($services ?? []);
    let options = '<option value="">-- Pilih Produk --</option>';
    services.forEach(srv => {
        let unitName = srv.unitData?.unit_name || '-';
        options += `<option value="${srv.id}" data-name="${srv.nama_produk}" data-price="${srv.harga_price_list}" data-hpp="${srv.harga_pokok_pembelian}" data-unit="${unitName}">${srv.kode_produk} - ${srv.nama_produk}</option>`;
    });
    
    const row = `
    <tr class="hover:bg-gray-50 transition-colors">
        <td class="px-6 py-4 whitespace-nowrap">
            <select name="services[][accessory_id]" class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white appearance-none text-sm" onchange="fillServiceRow(this)">${options}</select>
        </td>
        <td class="px-6 py-4 text-sm text-gray-900 service-name">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 service-price">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 service-hpp">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 service-unit">-</td>
        <td class="px-6 py-4 whitespace-nowrap text-center">
            <button type="button" class="text-red-600 hover:text-red-800 font-medium transition-colors" onclick="removeRow(this, 'service')">Hapus</button>
        </td>
    </tr>`;
    tbody.insertAdjacentHTML('beforeend', row);
}

function fillServiceRow(select) {
    const tr = select.closest('tr');
    const option = select.options[select.selectedIndex];
    tr.querySelector('.service-name').innerText = option.dataset.name || '-';
    tr.querySelector('.service-price').innerText = option.dataset.price ? 'Rp. ' + formatNumber(option.dataset.price) : '-';
    tr.querySelector('.service-hpp').innerText = option.dataset.hpp ? 'Rp. ' + formatNumber(option.dataset.hpp) : '-';
    tr.querySelector('.service-unit').innerText = option.dataset.unit || '-';
}

function removeRow(button, type) {
    if (confirm('Apakah Anda yakin ingin menghapus item ini?')) {
        button.closest('tr').remove();
    }
}

// ================= PREVIEW PHOTO =================
document.getElementById('photo_produk')?.addEventListener('change', function(event) {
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

// ================= SUBMIT FORM =================
document.querySelector('form')?.addEventListener('submit', function(e) {
    const hargaPriceList = document.getElementById('harga_price_list');
    const hppPokok = document.getElementById('harga_pokok_pembelian');
    
    // Bersihkan input dari format titik sebelum submit
    if (hargaPriceList) {
        let cleanValue = hargaPriceList.value.replace(/\./g, '');
        hargaPriceList.value = parseInt(cleanValue) || 0;
    }
    
    if (hppPokok) {
        let cleanValue = hppPokok.value.replace(/\./g, '');
        hppPokok.value = parseInt(cleanValue) || 0;
    }
    
    // Validasi
    let priceVal = parseInt(hargaPriceList?.value) || 0;
    let hppVal = parseInt(hppPokok?.value) || 0;
    
    if (hppVal > priceVal && priceVal !== 0) {
        e.preventDefault();
        alert('Harga Pokok Pembelian tidak boleh lebih besar dari Harga Price List!');
        return false;
    }
});
$(document).ready(function() {
    // Cek apakah ini halaman create (tidak ada $product atau $product->exists)
    const isEdit = @json(isset($product) && $product->exists);
    
    if (!isEdit) {
        $.ajax({
            url: '{{ route("api.generate.kode") }}',
            method: 'GET',
            success: function(response) {
                $('#kode_produk_preview').html(`
                    <span class="font-mono text-blue-600 font-semibold">${response.kode_produk}</span>
                `);
                $('input[name="kode_produk"]').val(response.kode_produk);
            }
        });
    }
});
</script>
