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
        <div class="p-6">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Edit Supplier</h2>
            
            <form action="{{ route('suplier.update', $suplier->supplier_id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label for="supplier_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Supplier</label>
                        <input type="text" name="supplier_name" id="supplier_name" 
                               class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               value="{{ old('supplier_name', $suplier->supplier_name) }}" required>
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                        <input type="text" name="phone" id="phone" 
                               class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                               value="{{ old('phone', $suplier->phone) }}" required>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="supplier_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea name="supplier_address" id="supplier_address" rows="3" 
                                  class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('supplier_address', $suplier->supplier_address) }}</textarea>
                    </div>
                    
                    <div>
                        <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="is_active" id="is_active" 
                                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="1" {{ $suplier->is_active ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$suplier->is_active ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Produk yang Disediakan</h3>
                        <button type="button" onclick="openProductModal()" 
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Tambah Produk
                        </button>
                    </div>
                    
                    <div id="selected-products-container" class="space-y-4">
                        <!-- Produk yang sudah ada -->
                        @foreach($suplier->supplierProducts as $index => $detail)
                        <div class="product-item border rounded-lg p-4 mb-4" data-product-id="{{ $detail->product_id }}">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="font-medium">{{ $detail->product->product_name }}</h4>
                                <button type="button" onclick="removeProduct(this)" class="text-red-500 hover:text-red-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Harga -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                                    <input type="number" name="products[{{ $index }}][unit_price]" 
                                           class="w-full px-3 py-2 border rounded-md" 
                                           value="{{ old('products.'.$index.'.unit_price', $detail->unit_price) }}" required>
                                </div>
                                
                                <!-- Qty -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                                    <input type="number" step="0.01" name="products[{{ $index }}][qty]" 
                                           class="w-full px-3 py-2 border rounded-md" 
                                           value="{{ old('products.'.$index.'.qty', $detail->qty) }}" required>
                                </div>
                                
                                <!-- Unit -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                                    <select name="products[{{ $index }}][unit_id]" 
                                            class="w-full px-3 py-2 border rounded-md unit-select" required
                                            onchange="updateConversion(this, {{ $index }})">
                                        <option value="">Pilih Unit</option>
                                        @foreach($units as $unit)
                                        <option value="{{ $unit->unit_id }}" 
                                            {{ old('products.'.$index.'.unit_id', $detail->unit_id) == $unit->unit_id ? 'selected' : '' }}>
                                            {{ $unit->unit_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <!-- Conversion Value -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Konversi</label>
                                    <input type="number" step="1" name="products[{{ $index }}][convertion_value]" 
                                           class="w-full px-3 py-2 border rounded-md conversion-input" 
                                           value="{{ old('products.'.$index.'.convertion_value', $detail->convertion_value) }}" required>
                                </div>
                                
                                <!-- Qty Small -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Qty Satuan Kecil (Otomatis)</label>
                                    <input type="number" step="0.01" name="products[{{ $index }}][qty_small]" 
                                           class="w-full px-3 py-2 border rounded-md bg-gray-100" 
                                           value="{{ old('products.'.$index.'.qty_small', $detail->qty_small) }}" readonly>
                                </div>
                            </div>
                            
                            <input type="hidden" name="products[{{ $index }}][product_id]" value="{{ $detail->product_id }}">
                            <input type="hidden" name="products[{{ $index }}][id]" value="{{ $detail->id }}">
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Tombol submit -->
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('suplier.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Pilih Produk -->
<div id="productModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] flex flex-col">
        <div class="p-6 border-b">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Pilih Produk</h3>
                <button onclick="closeProductModal()" class="text-gray-500 hover:text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="mt-4">
                <div class="relative">
                    <input type="text" id="productSearch" placeholder="Cari produk..." 
                           class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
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
                            @if(!$suplier->products->contains($product->product_id))
                            <input type="checkbox" value="{{ $product->product_id }}" 
                                   class="product-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $product->product_name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $product->product_type }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @foreach($product->productUnits as $unit)
                                {{ $unit->unit->unit_name }} (1 {{ $unit->unit->unit_name }} = {{ $unit->convertion_value }} {{ $unit->unitSmall->unit_name ?? '' }})<br>
                            @endforeach
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t flex justify-end space-x-3">
            <button onclick="closeProductModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                Batal
            </button>
            <button id="confirmAddProducts" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                Tambahkan Produk
            </button>
        </div>
    </div>
</div>

<!-- Script JavaScript -->
<script>
    // Data units dari Laravel
    const units = @json($units);
    
    // Fungsi modal
    function openProductModal() {
        document.getElementById('productModal').classList.remove('hidden');
        document.getElementById('productModal').classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeProductModal() {
        document.getElementById('productModal').classList.remove('flex');
        document.getElementById('productModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Fungsi tambah produk
    function addSelectedProducts() {
        const checkboxes = document.querySelectorAll('.product-checkbox:checked');
        if (checkboxes.length === 0) {
            alert('Pilih setidaknya satu produk');
            return;
        }

        const container = document.getElementById('selected-products-container');
        const existingItems = container.querySelectorAll('.product-item');
        let productIndex = existingItems.length;
        
        checkboxes.forEach((checkbox) => {
            const productId = checkbox.value;
            const productRow = checkbox.closest('tr');
            const productName = productRow.querySelector('td:nth-child(2)').textContent;
            
            // Cek jika produk sudah ditambahkan
            if (!document.querySelector(`[data-product-id="${productId}"]`)) {
                const productHtml = `
                <div class="product-item border rounded-lg p-4 mb-4" data-product-id="${productId}">
                    <div class="flex justify-between items-start mb-3">
                        <h4 class="font-medium">${productName}</h4>
                        <button type="button" onclick="removeProduct(this)" class="text-red-500 hover:text-red-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Harga -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                            <input type="number" name="products[${productIndex}][unit_price]" 
                                   class="w-full px-3 py-2 border rounded-md" required>
                        </div>
                        
                        <!-- Qty -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                            <input type="number" step="0.01" name="products[${productIndex}][qty]" 
                                   class="w-full px-3 py-2 border rounded-md" required>
                        </div>
                        
                        <!-- Unit -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                            <select name="products[${productIndex}][unit_id]" 
                                    class="w-full px-3 py-2 border rounded-md unit-select" required
                                    onchange="updateConversion(this, ${productIndex})">
                                <option value="">Pilih Unit</option>
                                @foreach($units as $unit)
                                <option value="{{ $unit->unit_id }}">{{ $unit->unit_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Conversion Value -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Konversi</label>
                            <input type="number" step="1" name="products[${productIndex}][convertion_value]" 
                                   class="w-full px-3 py-2 border rounded-md conversion-input" required>
                        </div>
                        
                        <!-- Qty Small -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Qty Satuan Kecil (Otomatis)</label>
                            <input type="number" step="0.01" name="products[${productIndex}][qty_small]" 
                                   class="w-full px-3 py-2 border rounded-md bg-gray-100" readonly>
                        </div>
                    </div>
                    
                    <input type="hidden" name="products[${productIndex}][product_id]" value="${productId}">
                </div>
                `;
                
                container.insertAdjacentHTML('beforeend', productHtml);
                productIndex++;
            }
        });
        
        // Reset checkbox dan tutup modal
        checkboxes.forEach(checkbox => checkbox.checked = false);
        closeProductModal();
    }

    // Fungsi update konversi dan qty kecil
    function updateConversion(selectElement, index) {
        const unitId = selectElement.value;
        const productItem = selectElement.closest('.product-item');
        const qtyInput = productItem.querySelector(`input[name="products[${index}][qty]"]`);
        const conversionInput = productItem.querySelector(`input[name="products[${index}][convertion_value]"]`);
        const qtySmallInput = productItem.querySelector(`input[name="products[${index}][qty_small]"]`);
        
        // Cari data unit
        const unit = units.find(u => u.unit_id == unitId);
        
        // Update conversion value (contoh: bisa diambil dari relasi produk-unit)
        // Di sini kita set default 1, bisa disesuaikan dengan kebutuhan
        if (conversionInput) {
            conversionInput.value = 1;
        }
        
        // Hitung ulang qty kecil saat qty atau conversion berubah
        if (qtyInput && conversionInput && qtySmallInput) {
            const calculateQtySmall = () => {
                const qty = parseFloat(qtyInput.value) || 0;
                const conversion = parseFloat(conversionInput.value) || 1;
                qtySmallInput.value = (qty * conversion).toFixed(2);
            };
            
            qtyInput.addEventListener('input', calculateQtySmall);
            conversionInput.addEventListener('input', calculateQtySmall);
            calculateQtySmall(); // Hitung awal
        }
    }

    // Fungsi hapus produk
    function removeProduct(button) {
        const productItem = button.closest('.product-item');
        productItem.remove();
        
        // Reindex produk yang tersisa
        document.querySelectorAll('.product-item').forEach((item, index) => {
            ['unit_price', 'qty', 'unit_id', 'convertion_value', 'qty_small', 'product_id', 'id'].forEach(field => {
                const input = item.querySelector(`[name^="products["][name$="][${field}]"]`);
                if (input) {
                    input.name = `products[${index}][${field}]`;
                }
            });
        });
    }

    // Event listeners
    document.addEventListener('DOMContentLoaded', function() {
        // Pencarian produk
        document.getElementById('productSearch').addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            document.querySelectorAll('#productModalBody tr').forEach(row => {
                const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                row.style.display = name.includes(term) ? '' : 'none';
            });
        });
        
        // Tombol tambah produk
        document.getElementById('confirmAddProducts').addEventListener('click', function(e) {
            e.preventDefault();
            addSelectedProducts();
        });
        
        // Tutup modal saat klik di luar
        document.getElementById('productModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeProductModal();
            }
        });
        
        // Inisialisasi perhitungan qty_small untuk produk yang sudah ada
        document.querySelectorAll('.unit-select').forEach((select, index) => {
            updateConversion(select, index);
        });
    });
</script>



</x-app-layout>
