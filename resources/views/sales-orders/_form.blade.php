@props(['salesOrder' => null, 'products', 'nomor_so' => null])

<div class="space-y-6">
    {{-- Informasi Header --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor SO</label>
            <input type="text" name="nomor_so" value="{{ old('nomor_so', $salesOrder?->nomor_so ?? $nomor_so) }}" 
                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-gray-100" 
                   readonly {{ isset($salesOrder) ? 'readonly' : '' }}>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal SO <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_so" value="{{ old('tanggal_so', $salesOrder?->tanggal_so?->format('Y-m-d') ?? date('Y-m-d')) }}" 
                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Ref Pelanggan</label>
            <input type="text" name="nomor_ref_pelanggan" value="{{ old('nomor_ref_pelanggan', $salesOrder?->nomor_ref_pelanggan ?? '') }}" 
                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Kontrak</label>
            <input type="text" name="nomor_kontrak" value="{{ old('nomor_kontrak', $salesOrder?->nomor_kontrak ?? '') }}" 
                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kontrak</label>
            <input type="date" name="tanggal_kontrak" value="{{ old('tanggal_kontrak', $salesOrder?->tanggal_kontrak?->format('Y-m-d') ?? '') }}" 
                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Syarat Pembayaran</label>
            <select name="syarat_pembayaran" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                <option value="">Pilih Syarat Pembayaran</option>
                <option value="Tunai" {{ old('syarat_pembayaran', $salesOrder?->syarat_pembayaran ?? '') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                <option value="Transfer" {{ old('syarat_pembayaran', $salesOrder?->syarat_pembayaran ?? '') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                <option value="Cek" {{ old('syarat_pembayaran', $salesOrder?->syarat_pembayaran ?? '') == 'Cek' ? 'selected' : '' }}>Cek</option>
                <option value="BG" {{ old('syarat_pembayaran', $salesOrder?->syarat_pembayaran ?? '') == 'BG' ? 'selected' : '' }}>Bank Garansi</option>
                <option value="Kredit 30 Hari" {{ old('syarat_pembayaran', $salesOrder?->syarat_pembayaran ?? '') == 'Kredit 30 Hari' ? 'selected' : '' }}>Kredit 30 Hari</option>
                <option value="Kredit 60 Hari" {{ old('syarat_pembayaran', $salesOrder?->syarat_pembayaran ?? '') == 'Kredit 60 Hari' ? 'selected' : '' }}>Kredit 60 Hari</option>
            </select>
        </div>
    </div>

    {{-- Informasi Pemesan --}}
    <div class="border-t pt-6">
        <h4 class="text-lg font-medium mb-4">Informasi Pemesan</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pemesan <span class="text-red-500">*</span></label>
                <input type="text" name="pemesan" value="{{ old('pemesan', $salesOrder?->pemesan ?? '') }}" 
                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">NPWP</label>
                <input type="text" name="npwp" value="{{ old('npwp', $salesOrder?->npwp ?? '') }}" 
                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Proyek</label>
                <input type="text" name="nomor_proyek" value="{{ old('nomor_proyek', $salesOrder?->nomor_proyek ?? '') }}" 
                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Proyek</label>
                <input type="text" name="nama_proyek" value="{{ old('nama_proyek', $salesOrder?->nama_proyek ?? '') }}" 
                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Proyek</label>
                <textarea name="alamat_proyek" rows="3" 
                          class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('alamat_proyek', $salesOrder?->alamat_proyek ?? '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Item Sales Order --}}
    <div class="border-t pt-6">
        <h4 class="text-lg font-medium mb-4">Detail Item</h4>
        
        <div id="items-container" class="space-y-4">
            @php
                $items = old('items', $salesOrder?->items ?? []);
                $itemCount = count($items) > 0 ? count($items) : 1;
            @endphp

            @for($i = 0; $i < $itemCount; $i++)
            <div class="item-row bg-gray-50 p-4 rounded-lg relative">
                <button type="button" class="remove-item absolute top-2 right-2 text-red-600 hover:text-red-900" 
                        {{ $i == 0 && $itemCount == 1 ? 'disabled' : '' }}>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Produk <span class="text-red-500">*</span></label>
                        <select name="items[{{ $i }}][product_id]" class="product-select w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                            <option value="">Pilih Produk</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" 
                                    data-harga="{{ $product->harga_jual ?? 0 }}"
                                    data-unit="{{ $product->unit ?? 'PCS' }}"
                                    data-kode="{{ $product->kode_produk }}"
                                    data-nama="{{ $product->nama_produk }}"
                                    data-kategori="{{ $product->category->name ?? '' }}"
                                    {{ isset($items[$i]) && $items[$i]['product_id'] == $product->id ? 'selected' : '' }}>
                                {{ $product->kode_produk }} - {{ $product->nama_produk }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unit</label>
                        <input type="text" name="items[{{ $i }}][unit]" value="{{ $items[$i]['unit'] ?? '' }}" 
                               class="unit-input w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-gray-100" readonly>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Qty <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="items[{{ $i }}][qty]" value="{{ $items[$i]['qty'] ?? '' }}" 
                               class="qty-input w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="items[{{ $i }}][harga]" value="{{ $items[$i]['harga'] ?? '' }}" 
                               class="harga-input w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Diskon %</label>
                        <input type="number" step="0.01" name="items[{{ $i }}][diskon_persen]" value="{{ $items[$i]['diskon_persen'] ?? 0 }}" 
                               class="diskon-persen-input w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                        <input type="text" class="jumlah-text w-full border-gray-300 rounded-md shadow-sm bg-gray-100" readonly>
                    </div>
                </div>
            </div>
            @endfor
        </div>

        <button type="button" id="add-item" class="mt-4 bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            + Tambah Item
        </button>
    </div>

    {{-- Footer --}}
    <div class="border-t pt-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Diskon Header</label>
                <input type="number" step="0.01" name="diskon" id="diskon-header" value="{{ old('diskon', $salesOrder?->diskon ?? 0) }}" 
                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">PPN %</label>
                <input type="number" step="0.01" name="ppn_persen" id="ppn-persen" value="{{ old('ppn_persen', $salesOrder?->ppn_persen ?? 11) }}" 
                       class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </div>
        </div>

        <div class="mt-4 text-right">
            <p class="text-lg">Subtotal: <span id="subtotal">Rp 0</span></p>
            <p class="text-lg">Total Setelah Diskon: <span id="total-setelah-diskon">Rp 0</span></p>
            <p class="text-lg">PPN: <span id="ppn">Rp 0</span></p>
            <p class="text-xl font-bold">Total: <span id="grand-total">Rp 0</span></p>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Template untuk item baru
    const itemTemplate = `
    <div class="item-row bg-gray-50 p-4 rounded-lg relative">
        <button type="button" class="remove-item absolute top-2 right-2 text-red-600 hover:text-red-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
        </button>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Produk <span class="text-red-500">*</span></label>
                <select name="items[__INDEX__][product_id]" class="product-select w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                    <option value="">Pilih Produk</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}" 
                            data-harga="{{ $product->harga_jual ?? 0 }}"
                            data-unit="{{ $product->unit ?? 'PCS' }}"
                            data-kode="{{ $product->kode_produk }}"
                            data-nama="{{ $product->nama_produk }}"
                            data-kategori="{{ $product->category->name ?? '' }}">
                        {{ $product->kode_produk }} - {{ $product->nama_produk }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Unit</label>
                <input type="text" name="items[__INDEX__][unit]" class="unit-input w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-gray-100" readonly>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Qty <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" name="items[__INDEX__][qty]" class="qty-input w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Harga <span class="text-red-500">*</span></label>
                <input type="number" step="0.01" name="items[__INDEX__][harga]" class="harga-input w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Diskon %</label>
                <input type="number" step="0.01" name="items[__INDEX__][diskon_persen]" class="diskon-persen-input w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" value="0">
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                <input type="text" class="jumlah-text w-full border-gray-300 rounded-md shadow-sm bg-gray-100" readonly>
            </div>
        </div>
    </div>
    `;

    let itemIndex = {{ $itemCount }};

    // Tambah item
    document.getElementById('add-item').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const newItem = itemTemplate.replace(/__INDEX__/g, itemIndex);
        container.insertAdjacentHTML('beforeend', newItem);
        itemIndex++;
        initItemEvents(container.lastElementChild);
        updateAllCalculations();
    });

    // Hapus item
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            const button = e.target.closest('.remove-item');
            const row = button.closest('.item-row');
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
                updateAllCalculations();
            }
        }
    });

    // Inisialisasi event untuk setiap item
    function initItemEvents(row) {
        const productSelect = row.querySelector('.product-select');
        const unitInput = row.querySelector('.unit-input');
        const hargaInput = row.querySelector('.harga-input');
        const qtyInput = row.querySelector('.qty-input');
        const diskonInput = row.querySelector('.diskon-persen-input');
        const jumlahText = row.querySelector('.jumlah-text');

        // Event ketika produk dipilih
        productSelect.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            unitInput.value = selected.dataset.unit || '';
            if (!hargaInput.value) {
                hargaInput.value = selected.dataset.harga || 0;
            }
            calculateRow(row);
        });

        // Event untuk input
        [hargaInput, qtyInput, diskonInput].forEach(input => {
            input.addEventListener('input', () => calculateRow(row));
        });
    }

    // Hitung per baris
    function calculateRow(row) {
        const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const diskonPersen = parseFloat(row.querySelector('.diskon-persen-input').value) || 0;
        const jumlahText = row.querySelector('.jumlah-text');

        const subtotal = harga * qty;
        const diskon = subtotal * (diskonPersen / 100);
        const jumlah = subtotal - diskon;

        jumlahText.value = 'Rp ' + jumlah.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        
        updateAllCalculations();
    }

    // Update semua perhitungan
    function updateAllCalculations() {
        let subtotal = 0;
        
        document.querySelectorAll('.item-row').forEach(row => {
            const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const diskonPersen = parseFloat(row.querySelector('.diskon-persen-input').value) || 0;
            
            const rowSubtotal = harga * qty;
            const rowDiskon = rowSubtotal * (diskonPersen / 100);
            subtotal += (rowSubtotal - rowDiskon);
        });

        const diskonHeader = parseFloat(document.getElementById('diskon-header').value) || 0;
        const ppnPersen = parseFloat(document.getElementById('ppn-persen').value) || 0;

        const totalSetelahDiskon = Math.max(0, subtotal - diskonHeader);
        const ppn = totalSetelahDiskon * (ppnPersen / 100);
        const grandTotal = totalSetelahDiskon + ppn;

        document.getElementById('subtotal').textContent = 'Rp ' + subtotal.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        document.getElementById('total-setelah-diskon').textContent = 'Rp ' + totalSetelahDiskon.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        document.getElementById('ppn').textContent = 'Rp ' + ppn.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        document.getElementById('grand-total').textContent = 'Rp ' + grandTotal.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    }

    // Inisialisasi semua item yang sudah ada
    document.querySelectorAll('.item-row').forEach(row => initItemEvents(row));
    
    // Event untuk diskon header dan PPN
    document.getElementById('diskon-header').addEventListener('input', updateAllCalculations);
    document.getElementById('ppn-persen').addEventListener('input', updateAllCalculations);
    
    // Hitung awal
    updateAllCalculations();
});
</script>
@endpush