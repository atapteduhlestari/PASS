<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            
            <div class="flex items-center"> 
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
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
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Tambah Supplier Baru</h2>
            
            <form action="{{ route('suplier.store') }}" method="POST" id="supplierForm">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label for="supplier_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Supplier</label>
                        <input type="text" name="supplier_name" id="supplier_name" 
                               class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                        <input type="text" name="phone" id="phone" 
                               class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="supplier_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea name="supplier_address" id="supplier_address" rows="3" 
                                  class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                    </div>
                    
                    <div>
                        <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="is_active" id="is_active" 
                                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="1" selected>Aktif</option>
                            <option value="0">Nonaktif</option>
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
                        <!-- Produk terpilih muncul di sini -->
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('suplier.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md">
                        Simpan Supplier
                    </button>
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
            <button onclick="closeProductModal()" class="text-gray-500 hover:text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <div class="p-4">
            <input type="text" id="productSearch" placeholder="Cari produk..." 
                   class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $product->product_name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $product->product_type }}
                        </td>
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
            <button onclick="closeProductModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                Batal
            </button>
            <button id="confirmAddProducts" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                Tambahkan Produk
            </button>
        </div>
    </div>
</div>

<script>
    // Simpan units dari Laravel (jika perlu, contoh: untuk referensi unit_id dan nama unit)
    const units = @json($units);

    // Modal control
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

    // Cari produk dalam modal
    document.getElementById('productSearch').addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        document.querySelectorAll('#productModalBody tr').forEach(row => {
            const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            row.style.display = name.includes(term) ? '' : 'none';
        });
    });

    // Tambahkan produk terpilih ke form utama
    document.getElementById('confirmAddProducts').addEventListener('click', function(e) {
        e.preventDefault();
        const checkboxes = document.querySelectorAll('.product-checkbox:checked');
        if (checkboxes.length === 0) {
            alert('Pilih setidaknya satu produk');
            return;
        }

        const container = document.getElementById('selected-products-container');
        
        checkboxes.forEach(checkbox => {
            const productId = checkbox.value;
            const productRow = checkbox.closest('tr');
            const productName = productRow.querySelector('td:nth-child(2)').textContent;

            // Cegah duplikat
            if (container.querySelector(`[data-product-id="${productId}"]`)) return;

            const productIndex = container.children.length;
            const productHtml = `
            <div class="product-item border rounded-lg p-4 mb-4" data-product-id="${productId}">
                <div class="flex justify-between items-start mb-3">
                    <h4 class="font-medium">${productName}</h4>
                    <button type="button" onclick="removeProduct(this)" class="text-red-500 hover:text-red-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="products[${productIndex}][unit_price]" class="w-full px-3 py-2 border rounded-md" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                        <input type="number" step="0.01" name="products[${productIndex}][qty]" class="w-full px-3 py-2 border rounded-md qty-input" data-index="${productIndex}" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                        <select name="products[${productIndex}][unit_id]" class="unit-select w-full px-3 py-2 border rounded-md" data-index="${productIndex}" required>
                            <option value="">Pilih Satuan</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Qty Small (Auto)</label>
                        <input type="number" step="0.01" name="products[${productIndex}][qty_small]" class="w-full px-3 py-2 border rounded-md qty-small" readonly>
                    </div>

                    <input type="hidden" name="products[${productIndex}][product_id]" value="${productId}">
                    <input type="hidden" name="products[${productIndex}][convertion_value]" class="convertion_value_input" value="">
                </div>
            </div>`;

            container.insertAdjacentHTML('beforeend', productHtml);

            // Fetch unit options dari API
            fetchUnitsForProduct(productId, productIndex);
        });

        // Reset modal dan uncheck
        document.querySelectorAll('.product-checkbox').forEach(chk => chk.checked = false);
        closeProductModal();
    });

    // Hapus produk dari list
    function removeProduct(button) {
        button.closest('.product-item').remove();
        // Re-index remaining products if needed
        reindexProducts();
    }

    // Re-index products to maintain proper array indexing
    function reindexProducts() {
        const container = document.getElementById('selected-products-container');
        const items = container.querySelectorAll('.product-item');
        
        items.forEach((item, newIndex) => {
            // Update all the names and data-index attributes
            const productId = item.getAttribute('data-product-id');
            
            // Update inputs
            const inputs = item.querySelectorAll('input, select');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    const newName = name.replace(/products\[\d+\]/, `products[${newIndex}]`);
                    input.setAttribute('name', newName);
                }
                
                if (input.classList.contains('qty-input') || input.classList.contains('unit-select')) {
                    input.setAttribute('data-index', newIndex);
                }
            });
        });
    }

    // Fetch satuan produk dari API dan set ke select
    async function fetchUnitsForProduct(productId, index) {
        try {
            const response = await fetch(`/api/product_unit/${productId}`);
            if (!response.ok) throw new Error('Gagal mengambil data satuan');
            const units = await response.json();
            const select = document.querySelector(`select.unit-select[data-index="${index}"]`);
            if (!select) return;

            select.innerHTML = '<option value="">Pilih Satuan</option>';
            units.forEach(unit => {
                select.insertAdjacentHTML('beforeend', 
                    `<option value="${unit.unit_id}" 
                            data-conversion="${unit.convertion_value}" 
                            data-unit-small="${unit.unit_small_id}">
                        ${unit.unit.unit_name}
                    </option>`);

            });

            // Ketika pilihan satuan berubah, hitung ulang qty small
            select.addEventListener('change', e => {
                const selectedOption = e.target.selectedOptions[0];
                const conversion = parseFloat(selectedOption?.dataset.conversion) || 0;

                // Update qty small
                const qtyInput = document.querySelector(`.qty-input[data-index="${index}"]`);
                const qtySmallInput = document.querySelector(`.qty-small[name="products[${index}][qty_small]"]`);
                const qty = parseFloat(qtyInput.value) || 0;
                qtySmallInput.value = (qty * conversion).toFixed(2);

                // Update hidden convertion_value input
                const convertionInput = document.querySelector(`input.convertion_value_input[name="products[${index}][convertion_value]"]`);
                if(convertionInput) {
                    convertionInput.value = conversion;
                }
            });

            // Juga update qty small saat qty diubah
            const qtyInput = document.querySelector(`.qty-input[data-index="${index}"]`);
            qtyInput.addEventListener('input', e => {
                const qty = parseFloat(e.target.value) || 0;
                const select = document.querySelector(`select.unit-select[data-index="${index}"]`);
                const conversion = parseFloat(select.selectedOptions[0]?.dataset.conversion) || 0;
                const qtySmallInput = document.querySelector(`.qty-small[name="products[${index}][qty_small]"]`);
                qtySmallInput.value = (qty * conversion).toFixed(2);
            });

        } catch (error) {
            alert('Gagal memuat data satuan produk: ' + error.message);
        }
    }
</script>





</x-app-layout>