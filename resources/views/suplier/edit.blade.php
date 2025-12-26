<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Suppliers') }}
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

    <div class="py-1">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
    
            <div class="p-6">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6">Edit Supplier</h2>
    
                <form action="{{ route('suplier.update', $suplier->supplier_id) }}" method="POST">
                    @csrf
                    @method('PUT')
    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label for="supplier_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Supplier</label>
                            <input type="text" name="supplier_name" id="supplier_name"
                                   value="{{ old('supplier_name', $suplier->supplier_name) }}"
                                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
    
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                            <input type="text" name="phone" id="phone"
                                   value="{{ old('phone', $suplier->phone) }}"
                                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
    
                        <div class="md:col-span-2">
                            <label for="supplier_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                            <textarea name="supplier_address" id="supplier_address" rows="3"
                                      class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('supplier_address', $suplier->supplier_address) }}</textarea>
                        </div>
    
                        <div>
                            <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="is_active" id="is_active"
                                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="1" {{ old('is_active', $suplier->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('is_active', $suplier->is_active) == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>
    
                    <div class="mb-8">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Produk yang Disediakan</h3>
                            <button type="button" onclick="openProductModal()"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                          d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                                          clip-rule="evenodd"/>
                                </svg>
                                Tambah Produk
                            </button>
                        </div>
    
                        <div id="selected-products-container" class="space-y-4">
                            @foreach($suplier->products as $index => $product)
                                <div class="product-item border rounded-lg p-4" data-product-id="{{ $product->product_id }}">
                                    <div class="flex justify-between items-start mb-3">
                                        <h4 class="font-medium">{{ $product->product_name }}</h4>
                                        <button type="button" onclick="removeProduct(this)" class="text-red-500 hover:text-red-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                      d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                      clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>
    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                                            <input type="number" name="products[{{ $index }}][unit_price]" value="{{ $product->pivot->unit_price }}"
                                                   class="w-full px-3 py-2 border rounded-md" required>
                                        </div>
    
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                                            <input type="number" step="0.01" name="products[{{ $index }}][qty]" value="{{ $product->pivot->qty }}"
                                                   class="qty-input w-full px-3 py-2 border rounded-md" data-index="{{ $index }}" required>
                                        </div>
    
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                                            <select name="products[{{ $index }}][unit_id]" class="unit-select w-full px-3 py-2 border rounded-md" data-index="{{ $index }}" required>
                                                @foreach($product->productUnits as $unit)
                                                    <option value="{{ $unit->unit_id }}"
                                                            data-conversion="{{ $unit->convertion_value }}"
                                                            data-unit-small="{{ $unit->unit_small_id }}"
                                                            {{ $unit->unit_id == $product->pivot->unit_id ? 'selected' : '' }}>
                                                        {{ $unit->unit->unit_name }} (1 {{ $unit->unit->unit_name }} = {{ $unit->convertion_value }} {{ $unit->unitSmall->unit_name ?? '-' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
    
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Qty Small (Auto)</label>
                                            <input type="number" step="0.01" name="products[{{ $index }}][qty_small]" value="{{ $product->pivot->qty_small }}"
                                                   class="qty-small w-full px-3 py-2 border rounded-md" readonly>
                                        </div>
    
                                        <input type="hidden" name="products[{{ $index }}][product_id]" value="{{ $product->product_id }}">
                                        <input type="hidden" name="products[{{ $index }}][convertion_value]" value="{{ $product->pivot->convertion_value }}" class="convertion_value_input">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
    
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('suplier.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">Batal</a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md">Simpan Supplier</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Modal Pilih Produk -->
    <div id="productModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] flex flex-col">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Pilih Produk</h3>
                <button onclick="closeProductModal()" class="text-gray-500 hover:text-gray-700" aria-label="Close modal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
    
            <div class="p-4">
                <input type="text" id="productSearch" placeholder="Cari produk..." 
                       class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" autocomplete="off">
            </div>
    
            <div class="flex-1 overflow-y-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pilih</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Satuan Tersedia</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="productModalBody">
                        @foreach($products as $product)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" value="{{ $product->product_id }}" 
                                           class="product-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $product->product_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->product_type }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @foreach($product->productUnits as $unit)
                                        {{ $unit->unit->unit_name }} (1 {{ $unit->unit->unit_name }} = {{ $unit->convertion_value }} {{ $unit->unitSmall->unit_name ?? '-' }})<br>
                                    @endforeach
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
    
            <div class="p-4 border-t flex justify-end space-x-3">
                <button onclick="closeProductModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
                <button id="confirmAddProducts" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">Tambahkan Produk</button>
            </div>
        </div>
    </div>

    <script>
        // Modal open/close
        function openProductModal() {
            const modal = document.getElementById('productModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }
    
        function closeProductModal() {
            const modal = document.getElementById('productModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    
        // Search produk di modal
        document.getElementById('productSearch').addEventListener('input', function (e) {
            const term = e.target.value.toLowerCase();
            document.querySelectorAll('#productModalBody tr').forEach(row => {
                const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                row.style.display = name.includes(term) ? '' : 'none';
            });
        });
    
        // Remove produk dari list
        function removeProduct(button) {
            const productItem = button.closest('.product-item');
            productItem.remove();
            reindexProducts();
        }
    
        // Reindex input name attributes after add/remove product
        function reindexProducts() {
            const container = document.getElementById('selected-products-container');
            const productItems = container.querySelectorAll('.product-item');
    
            productItems.forEach((item, index) => {
                // Update all input/select names with new index
                item.querySelectorAll('input, select').forEach(input => {
                    let name = input.getAttribute('name');
                    if (!name) return;
    
                    // Replace old index with new index in name attribute
                    const newName = name.replace(/products\[\d+\]/, `products[${index}]`);
                    input.setAttribute('name', newName);
    
                    // Update data-index attribute for qty-input and unit-select
                    if (input.classList.contains('qty-input') || input.classList.contains('unit-select')) {
                        input.dataset.index = index;
                    }
                });
            });
        }
    
        // Event handler untuk update qty_small dan convertion_value saat qty atau unit berubah
        function handleQtyOrUnitChange(event) {
            const input = event.target;
            const productItem = input.closest('.product-item');
            if (!productItem) return;
    
            const index = input.dataset.index;
            if (index === undefined) return;
    
            const qtyInput = productItem.querySelector('.qty-input');
            const unitSelect = productItem.querySelector('.unit-select');
            const qtySmallInput = productItem.querySelector('.qty-small');
            const convValueInput = productItem.querySelector('.convertion_value_input');
    
            const qty = parseFloat(qtyInput.value) || 0;
    
            // Ambil conversion dari unit yang dipilih
            const selectedOption = unitSelect.options[unitSelect.selectedIndex];
            const conversion = parseFloat(selectedOption.getAttribute('data-conversion')) || 1;
    
            // Hitung qty small
            const qtySmall = qty * conversion;
    
            // Set value qty_small dan conversion value
            qtySmallInput.value = qtySmall.toFixed(2);
            convValueInput.value = conversion.toFixed(2);
        }
    
        // Event delegation untuk qty dan unit select
        document.getElementById('selected-products-container').addEventListener('input', function (e) {
            if (e.target.classList.contains('qty-input') || e.target.classList.contains('unit-select')) {
                handleQtyOrUnitChange(e);
            }
        });
    
        // Tambah produk dari modal ke form
        document.getElementById('confirmAddProducts').addEventListener('click', function () {
            const checkboxes = document.querySelectorAll('#productModalBody input.product-checkbox:checked');
            const container = document.getElementById('selected-products-container');
    
            // Mulai dari index berikutnya setelah produk yang sudah ada
            let nextIndex = container.querySelectorAll('.product-item').length;
    
            // Fungsi bantu fetch satuan produk dengan handling pesan error dari API
            function fetchProductUnits(productId) {
                return fetch(`/api/product_unit/${productId}`)
                    .then(res => {
                        if (!res.ok) throw new Error('Gagal mengambil data satuan produk.');
                        return res.json();
                    })
                    .then(data => {
                        // Jika data bukan array (misal objek pesan), tampilkan alert dan kembalikan null
                        if (!Array.isArray(data)) {
                            alert(data.message || 'Tidak ada satuan produk.');
                            return null;
                        }
                        return data;
                    })
                    .catch(err => {
                        alert('Gagal mengambil data satuan produk.');
                        console.error(err);
                        return null;
                    });
            }
    
            // Proses setiap checkbox yang dipilih secara berurutan untuk fetch data satuan
            (async () => {
                for (const checkbox of checkboxes) {
                    const productId = checkbox.value;
    
                    // Cek apakah produk sudah ada (hindari duplikat)
                    if (container.querySelector(`.product-item[data-product-id="${productId}"]`)) {
                        continue; // skip kalau sudah ada
                    }
    
                    // Ambil data produk dari baris di modal
                    const row = checkbox.closest('tr');
                    const productName = row.querySelector('td:nth-child(2)').textContent.trim();
    
                    // Ambil satuan produk lewat API dengan handling error
                    const units = await fetchProductUnits(productId);
    
                    if (!units || units.length === 0) {
                        // Jika gagal atau tidak ada unit, skip produk ini
                        continue;
                    }
    
                    // Buat elemen produk baru
                    const productDiv = document.createElement('div');
                    productDiv.classList.add('product-item', 'border', 'rounded-lg', 'p-4');
                    productDiv.dataset.productId = productId;
    
                    // Isi html produk baru
                    productDiv.innerHTML = `
                        <div class="flex justify-between items-start mb-3">
                            <h4 class="font-medium">${productName}</h4>
                            <button type="button" onclick="removeProduct(this)" class="text-red-500 hover:text-red-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </div>
    
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                                <input type="number" name="products[${nextIndex}][unit_price]" value="0"
                                       class="w-full px-3 py-2 border rounded-md" required>
                            </div>
    
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                                <input type="number" step="0.01" name="products[${nextIndex}][qty]" value="0"
                                       class="qty-input w-full px-3 py-2 border rounded-md" data-index="${nextIndex}" required>
                            </div>
    
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                                <select name="products[${nextIndex}][unit_id]" class="unit-select w-full px-3 py-2 border rounded-md" data-index="${nextIndex}" required>
                                    ${units.map(unit => `
                                        <option value="${unit.unit.unit_id}"
                                                data-conversion="${unit.convertion_value}"
                                                data-unit-small="${unit.unit_small ? unit.unit_small.unit_id : ''}">
                                            ${unit.unit.unit_name} (1 ${unit.unit.unit_name} = ${unit.convertion_value} ${unit.unit_small ? unit.unit_small.unit_name : '-'})
                                        </option>
                                    `).join('')}
                                </select>
                            </div>
    
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Qty Small (Auto)</label>
                                <input type="number" step="0.01" name="products[${nextIndex}][qty_small]" value="0"
                                       class="qty-small w-full px-3 py-2 border rounded-md" readonly>
                            </div>
    
                            <input type="hidden" name="products[${nextIndex}][product_id]" value="${productId}">
                            <input type="hidden" name="products[${nextIndex}][convertion_value]" value="1" class="convertion_value_input">
                        </div>
                    `;
    
                    container.appendChild(productDiv);
    
                    nextIndex++;
    
                    // Reset modal checkbox dan tutup modal
                    checkbox.checked = false;
                    closeProductModal();
                }
            })();
        });
    </script>
    
    
    
    
    





</x-app-layout>
