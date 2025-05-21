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

    <div class="py-1">
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-6">
                <h2 class="text-2xl font-semibold text-gray-800 mb-6">Tambah Resep Baru</h2>
                
                <form action="{{ route('resep.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label for="product_id" class="block text-sm font-medium text-gray-700 mb-1">Nama Resep (Produk)</label>
                            <select name="product_id" id="product_id" 
                                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($finishGoods as $product)
                                    <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                            <input type="file" name="gambar" id="gambar" 
                                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div class="mb-8">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Bahan Baku</h3>
                            <button type="button" onclick="openBahanModal()" 
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                Tambah Bahan
                            </button>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full border">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="border px-4 py-2 text-left text-sm font-medium text-gray-700">Nama Bahan</th>
                                            <th class="border px-4 py-2 text-left text-sm font-medium text-gray-700">Satuan</th>
                                            <th class="border px-4 py-2 text-left text-sm font-medium text-gray-700">Qty</th>
                                            <th class="border px-4 py-2 text-left text-sm font-medium text-gray-700">Konversi</th>
                                            <th class="border px-4 py-2 text-left text-sm font-medium text-gray-700">Qty Small</th>
                                            <th class="border px-4 py-2 text-left text-sm font-medium text-gray-700">Aksi</th>
                                        </tr>
                                    </thead>
                                <tbody id="bahan-baku-body" class="bg-white divide-y divide-gray-200">
                                    <!-- Bahan baku yang dipilih akan muncul di sini -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Tombol submit -->
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('resep.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md">
                            Batal
                        </a>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                            Simpan Resep
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Pilih Bahan Baku -->
    <div id="bahanModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col">
            <div class="p-6 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-800">Pilih Bahan Baku</h3>
                    <button onclick="closeBahanModal()" class="text-gray-500 hover:text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <div class="mt-4">
                    <div class="relative">
                        <input type="text" id="bahanSearch" placeholder="Cari bahan baku..." 
                            class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
            
            <div class="flex-1 overflow-y-auto">
                <div class="space-y-2 p-4" id="bahanModalBody">
                    @foreach ($rawMaterials as $product)
                    <div class="flex items-center border px-4 py-3 rounded-md hover:bg-gray-50">
                        <input type="checkbox" value="{{ $product->id }}" 
                            data-name="{{ $product->product_name }}"
                            class="bahan-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded mr-3">
                        <span class="text-sm text-gray-800">{{ $product->product_name }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="p-4 border-t flex justify-end space-x-3">
                <button onclick="closeBahanModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                    Batal
                </button>
                <button id="confirmAddBahan" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    Tambahkan Bahan
                </button>
            </div>
        </div>
    </div>

    <script>
        // Variabel untuk mengetahui total bahan yang sudah ditambahkan
        let bahanCounter = 0;

        // Fungsi modal
        function openBahanModal() {
            document.getElementById('bahanModal').classList.remove('hidden');
            document.getElementById('bahanModal').classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeBahanModal() {
            document.getElementById('bahanModal').classList.remove('flex');
            document.getElementById('bahanModal').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        
    function addSelectedBahan() {
        const checkboxes = document.querySelectorAll('.bahan-checkbox:checked');
        if (checkboxes.length === 0) {
            alert('Pilih setidaknya satu bahan baku');
            return;
        }

        const tbody = document.getElementById('bahan-baku-body');

        checkboxes.forEach((checkbox) => {
            const productId = checkbox.value;
            const productName = checkbox.dataset.name;
            const uniqueId = Date.now() + Math.floor(Math.random() * 1000);

            const row = document.createElement('tr');
            row.id = 'row_' + uniqueId;
            row.className = 'border';
            row.innerHTML = `
                <td class="px-4 py-2 border">
                    ${productName}
                    <input type="hidden" name="bahan[${uniqueId}][product_id]" value="${productId}">
                </td>
                <td class="px-4 py-2 border">
                    <select name="bahan[${uniqueId}][unit_id]" 
                            class="w-full px-2 py-1 border rounded unit-select" 
                            data-id="${uniqueId}" required>
                        <option value="">Pilih Satuan</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" data-conv="{{ $unit->convertion_value ?? 1 }}">
                                {{ $unit->unit_name }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td class="px-4 py-2 border">
                    <input type="number" name="bahan[${uniqueId}][qty]" 
                        class="w-full px-2 py-1 border rounded calculate" 
                        data-id="${uniqueId}" step="any" min="0" required disabled>
                </td>
                <td class="px-4 py-2 border">
                    <input type="number" name="bahan[${uniqueId}][convertion_value]" 
                        class="w-full px-2 py-1 border rounded calculate" 
                        data-id="${uniqueId}" step="any" min="0" required disabled>
                </td>
                <td class="px-4 py-2 border">
                    <input type="number" name="bahan[${uniqueId}][qty_small]" 
                        class="w-full px-2 py-1 border rounded bg-gray-100" readonly>
                </td>
                <td class="px-4 py-2 border text-center">
                    <button type="button" onclick="removeRow('${uniqueId}')" class="text-red-500 hover:text-red-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </td>
            `;

            tbody.appendChild(row);

            // Tambahkan event listener untuk select satuan
            const unitSelect = row.querySelector('.unit-select');
            const qtyInput = row.querySelector(`input[name="bahan[${uniqueId}][qty]"]`);
            const convInput = row.querySelector(`input[name="bahan[${uniqueId}][convertion_value]"]`);
            const qtySmallInput = row.querySelector(`input[name="bahan[${uniqueId}][qty_small]"]`);

            unitSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const convValue = selectedOption.dataset.conv || 1;
                
                // Aktifkan input qty dan konversi
                qtyInput.disabled = false;
                convInput.disabled = false;
                
                // Set nilai konversi default
                convInput.value = convValue;
                
                // Hitung qty small jika qty sudah diisi
                if (qtyInput.value) {
                    calculateQty(uniqueId);
                }
            });

            // Event listener untuk kalkulasi
            qtyInput.addEventListener('input', () => calculateQty(uniqueId));
            convInput.addEventListener('input', () => calculateQty(uniqueId));
        });

        // Reset checkbox dan tutup modal
        checkboxes.forEach(checkbox => checkbox.checked = false);
        closeBahanModal();
    }

    function calculateQty(id) {
        const row = document.getElementById('row_' + id);
        if (!row) return;
        
        const qtyInput = row.querySelector(`input[name="bahan[${id}][qty]"]`);
        const convInput = row.querySelector(`input[name="bahan[${id}][convertion_value]"]`);
        const qtySmallInput = row.querySelector(`input[name="bahan[${id}][qty_small]"]`);
        
        const qty = parseFloat(qtyInput.value) || 0;
        const conv = parseFloat(convInput.value) || 0;
        
        if (qtySmallInput) {
            qtySmallInput.value = (qty * conv).toFixed(2);
        }
    }
        
        function removeRow(id) {
            const row = document.getElementById('row_' + id);
            if (row) {
                row.remove();
            }
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Pencarian bahan baku
            document.getElementById('bahanSearch').addEventListener('input', function(e) {
                const term = e.target.value.toLowerCase();
                document.querySelectorAll('#bahanModalBody > div').forEach(item => {
                    const name = item.querySelector('span').textContent.toLowerCase();
                    item.style.display = name.includes(term) ? '' : 'none';
                });
            });
            
            // Tombol tambah bahan
            document.getElementById('confirmAddBahan').addEventListener('click', function(e) {
                e.preventDefault();
                addSelectedBahan();
            });
            
            // Tutup modal saat klik di luar
            document.getElementById('bahanModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeBahanModal();
                }
            });
        });
    </script>

    
</x-app-layout>
