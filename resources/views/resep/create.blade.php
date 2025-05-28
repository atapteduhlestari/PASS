<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Buat Forcest Penjualan') }}
            </h2>

            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </x-slot>

<div class="container mx-auto px-4">
    <div class="py-1">
        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold mb-4">Tambah Resep Baru</h1>

            <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Pilih Produk (Finish Good) --}}
                <div class="mb-4">
                    <label for="product_id" class="block font-semibold mb-1">Pilih Produk (Finish Good)</label>
                    <select name="product_id" id="product_id" class="w-full border rounded px-3 py-2">
                        <option value="">-- Pilih Produk --</option>
                        @foreach($finishGoods as $product)
                            <option value="{{ $product->product_id }}" {{ old('product_id') == $product->product_id ? 'selected' : '' }}>
                                {{ $product->product_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Upload Gambar --}}
                <div class="mb-4">
                    <label for="gambar" class="block font-semibold mb-1">Upload Gambar</label>
                    <input type="file" name="gambar" id="gambar" class="w-full" accept="image/*" />
                    @error('gambar')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bahan Baku --}}
                <div class="mb-4">
                    <label class="block font-semibold mb-1">Bahan Baku</label>
                    <button type="button" id="btnAddBahanBaku" 
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition mb-3">
                        Tambah Bahan Baku
                    </button>

                    <table class="w-full border-collapse border border-gray-300" id="tblBahanBaku">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-2 py-1">Nama Bahan</th>
                                <th class="border border-gray-300 px-2 py-1">Qty</th>
                                <th class="border border-gray-300 px-2 py-1">Satuan</th>
                                <th class="border border-gray-300 px-2 py-1">Konversi</th>
                                <th class="border border-gray-300 px-2 py-1">Qty Kecil</th>
                                <th class="border border-gray-300 px-2 py-1">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Baris bahan baku akan muncul di sini --}}
                        </tbody>
                    </table>

                    @error('bahan_baku')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" 
                    class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700 transition">
                    Simpan Resep
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Modal Pilih Bahan Baku --}}
<div id="modalBahanBaku" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg max-w-3xl w-full max-h-[80vh] overflow-auto p-6">
        <h2 class="text-xl font-bold mb-4">Pilih Bahan Baku (Raw Material)</h2>
        <input type="text" id="searchBahan" placeholder="Cari bahan baku..." 
               class="border rounded px-3 py-2 w-full mb-3" />

        <table class="w-full border-collapse border border-gray-300" id="tblModalBahan">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border border-gray-300 px-2 py-1">Pilih</th>
                    <th class="border border-gray-300 px-2 py-1">Nama Produk</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rawMaterials as $raw)
                    <tr>
                        <td class="border border-gray-300 text-center px-2 py-1">
                            <input type="checkbox" class="chkBahan" data-id="{{ $raw->product_id }}" data-name="{{ $raw->product_name }}" />
                        </td>
                        <td class="border border-gray-300 px-2 py-1">{{ $raw->product_name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 flex justify-end gap-3">
            <button id="btnCloseModal" class="px-4 py-2 rounded border border-gray-400 hover:bg-gray-100">Batal</button>
            <button id="btnAddSelected" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Tambah</button>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modalBahanBaku');
    const btnAddBahan = document.getElementById('btnAddBahanBaku');
    const btnCloseModal = document.getElementById('btnCloseModal');
    const btnAddSelected = document.getElementById('btnAddSelected');
    const tblBahanBakuBody = document.querySelector('#tblBahanBaku tbody');
    const searchBahan = document.getElementById('searchBahan');

    // Buka modal
    btnAddBahan.addEventListener('click', () => {
        modal.classList.remove('hidden');
        searchBahan.value = '';
        filterModalRows('');
    });

    // Tutup modal
    btnCloseModal.addEventListener('click', () => {
        modal.classList.add('hidden');
    });

    // Filter pencarian bahan baku di modal
    searchBahan.addEventListener('input', function () {
        filterModalRows(this.value.toLowerCase());
    });

    function filterModalRows(keyword) {
        const rows = document.querySelectorAll('#tblModalBahan tbody tr');
        rows.forEach(row => {
            const nama = row.cells[1].textContent.toLowerCase();
            row.style.display = nama.includes(keyword) ? '' : 'none';
        });
    }

    // Tambah bahan baku yg dipilih ke tabel bahan baku utama
    btnAddSelected.addEventListener('click', () => {
        const checkedBoxes = document.querySelectorAll('.chkBahan:checked');
        checkedBoxes.forEach(cb => {
            const id = cb.getAttribute('data-id');
            const name = cb.getAttribute('data-name');

            // Cek apakah sudah ada baris dengan produk ini
            if (tblBahanBakuBody.querySelector(`tr[data-product-id="${id}"]`)) {
                return; // sudah ada, skip
            }

            // Buat row baru
            const row = document.createElement('tr');
            row.setAttribute('data-product-id', id);

            row.innerHTML = `
                <td class="border border-gray-300 px-2 py-1">${name}</td>
                <td class="border border-gray-300 px-2 py-1">
                    <input type="number" name="bahan_baku[${id}][qty]" min="0.01" step="0.01" value="1" class="w-full qtyInput" required />
                </td>
                <td class="border border-gray-300 px-2 py-1">
                    <select name="bahan_baku[${id}][unit_id]" class="w-full unitSelect" required>
                        <option value="">-- Pilih Satuan --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->unit_id }}">{{ $unit->unit_name }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="border border-gray-300 px-2 py-1">
                    <input type="number" name="bahan_baku[${id}][convertion_value]" min="0.01" step="0.01" value="1" class="w-full convertionInput" required />
                </td>
                <td class="border border-gray-300 px-2 py-1 qtySmallCell">0</td>
                <td class="border border-gray-300 px-2 py-1 text-center">
                    <button type="button" class="btnRemove text-red-600 font-bold px-2">X</button>
                </td>
            `;

            tblBahanBakuBody.appendChild(row);
        });

        // Reset checkbox dan tutup modal
        document.querySelectorAll('.chkBahan').forEach(cb => cb.checked = false);
        modal.classList.add('hidden');
        updateQtySmallAll();
    });

    // Hapus baris bahan baku
    tblBahanBakuBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('btnRemove')) {
            e.target.closest('tr').remove();
        }
    });

    // Update qty_small otomatis saat qty atau konversi berubah
    tblBahanBakuBody.addEventListener('input', function(e) {
        if (e.target.classList.contains('qtyInput') || e.target.classList.contains('convertionInput')) {
            const row = e.target.closest('tr');
            updateQtySmall(row);
        }
    });

    function updateQtySmall(row) {
        const qty = parseFloat(row.querySelector('.qtyInput').value) || 0;
        const convertion = parseFloat(row.querySelector('.convertionInput').value) || 0;
        const qtySmallCell = row.querySelector('.qtySmallCell');

        const result = qty * convertion;
        qtySmallCell.textContent = result.toFixed(3);

        // Update hidden input untuk dikirim ke server
        // (optional jika ingin input terpisah, saat ini qty_small dikalkulasi di controller)
    }

    function updateQtySmallAll() {
        tblBahanBakuBody.querySelectorAll('tr').forEach(row => updateQtySmall(row));
    }
});
</script>
    
</x-app-layout>
