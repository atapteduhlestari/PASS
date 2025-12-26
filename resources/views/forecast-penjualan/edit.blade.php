<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Forecast Penjualan') }}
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

    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4">Edit Forecast Penjualan</h2>
    
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
    
            <form action="{{ route('forecast-penjualan.update', $forecast->forecast_id) }}" method="POST">
                @csrf
                @method('PUT')
    
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium">Tanggal Forecast</label>
                        <input type="date" name="forecast_date" value="{{ $forecast->forecast_date }}" required class="w-full border rounded px-3 py-2 mt-1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Periode Mulai</label>
                        <input type="date" name="period_start" value="{{ $forecast->period_start }}" required class="w-full border rounded px-3 py-2 mt-1">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Periode Selesai</label>
                        <input type="date" name="period_end" value="{{ $forecast->period_end }}" required class="w-full border rounded px-3 py-2 mt-1">
                    </div>
                </div>
    
                <h3 class="text-lg font-semibold mb-2">Detail Produk</h3>
    
                <div id="products-container" class="space-y-4 mb-6">
                    @foreach ($forecast->details as $detail)
                    <div class="product-row grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                        <div>
                            <label class="text-sm font-medium">Produk</label>
                            <select name="menus[]" required class="w-full border rounded px-3 py-2 mt-1">
                                <option value="">Pilih Menu</option>
                                @foreach($menus as $menu)
                                    <option value="{{ $menu->menu_id }}"
                                        @if($menu->menu_id == $detail->menu_id) selected @endif
                                        @if(!$menu->product || $menu->product->productUnits->isEmpty()) disabled @endif>
                                        {{ $menu->menu_name }}
                                        @if(!$menu->product || $menu->product->productUnits->isEmpty()) - (Belum ada satuan) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-sm font-medium">Qty</label>
                            <input type="number" step="0.01" name="qtys[]" value="{{ $detail->qty }}" required class="qty-input w-full border rounded px-3 py-2 mt-1">
                        </div>
                        <div>
                            <label class="text-sm font-medium">Satuan</label>
                            <input type="text" name="unit_names[]" value="{{ $detail->unit->unit_name ?? '' }}" class="unit-name-input w-full border rounded px-3 py-2 mt-1 bg-gray-100" readonly>
                            <input type="hidden" name="units[]" value="{{ $detail->unit_id }}" class="unit-id-input">
                        </div>
                        <div class="hidden">
                            <label class="text-sm font-medium">Konversi</label>
                            <input type="number" step="0.01" name="conversions[]" value="{{ $detail->convertion_value }}" class="conversion-input w-full border rounded px-3 py-2 mt-1">
                        </div>
                        <div class="hidden">
                            <label class="text-sm font-medium">Qty Kecil</label>
                            <input type="number" step="0.01" name="qty_smalls[]" value="{{ $detail->qty_small }}" class="qty-small-input w-full border rounded px-3 py-2 mt-1 bg-gray-100" readonly>
                        </div>                    
                        <div>
                            <label class="text-sm font-medium">Harga</label>
                            <input type="number" name="unit_prices[]" value="{{ $detail->unit_price }}" class="unit-price-input w-full border rounded px-3 py-2 mt-1 bg-gray-100" readonly>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-white">Hapus</label>
                            <button type="button" class="remove-product text-red-600 hover:underline text-sm block mt-2">
                                Hapus
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
    
                <button type="button" id="add-product" class="text-sm text-blue-600 mt-2">+ Tambah Produk</button>
    
                <div class="flex justify-between items-center mt-6">
                    <div class="text-lg font-semibold">
                        Total Qty Kecil: <span id="total-qty-small">0</span>
                    </div>
                    <div class="text-lg font-semibold">
                        Total Harga: Rp <span id="total-price">0</span>
                    </div>
                </div>
    
                <div class="flex justify-end space-x-4 mt-6">
                    <a href="{{ route('forecast-penjualan.index') }}" 
                    class="bg-gray-500 text-white rounded px-6 py-2 hover:bg-gray-600">
                    Kembali
                    </a>
                    <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
    

    <script>
        document.getElementById('products-container').addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-product')) {
            const rows = document.querySelectorAll('.product-row');
            if (rows.length > 1) {
                e.target.closest('.product-row').remove();
                updateTotals();
            } else {
                alert("Minimal satu produk harus ada.");
            }
        }
    });
    
        document.addEventListener('DOMContentLoaded', function () {
            function updateTotals() {
                let totalQtySmall = 0;
                let totalPrice = 0;
    
                document.querySelectorAll('.product-row').forEach(row => {
                    const qty = parseFloat(row.querySelector('.qty-input')?.value) || 0;
                    const conv = parseFloat(row.querySelector('.conversion-input')?.value) || 0;
                    const price = parseFloat(row.querySelector('.unit-price-input')?.value) || 0;
    
                    const qtySmall = qty * conv;
                    row.querySelector('.qty-small-input').value = qtySmall;
    
                    totalQtySmall += qtySmall;
                    totalPrice += qty * price;
                });
    
                document.getElementById('total-qty-small').innerText = totalQtySmall.toFixed(2);
                document.getElementById('total-price').innerText = totalPrice.toFixed(2);
            }
    
            document.getElementById('add-product').addEventListener('click', function () {
                const container = document.getElementById('products-container');
                const row = container.querySelector('.product-row').cloneNode(true);
    
                // Kosongkan input baru
                row.querySelectorAll('input, select').forEach(input => {
                    input.value = input.name.includes('unit_prices') ? '0' : '';
                });
    
                container.appendChild(row);
            });
    
            document.getElementById('products-container').addEventListener('input', function (e) {
                if (e.target.classList.contains('qty-input') || e.target.classList.contains('conversion-input')) {
                    updateTotals();
                }
            });
        });
    
        document.getElementById('products-container').addEventListener('change', function (e) {
        if (e.target.name === 'menus[]') {
            const menuId = e.target.value;
            const row = e.target.closest('.product-row');
            const unitSelect = row.querySelector('select[name="units[]"]');
            const conversionInput = row.querySelector('input[name="conversions[]"]');
    
            console.log('Memilih menu ID:', menuId); // Tambahkan ini
            console.log('Memanggil API:', `/api/forecast-penjualan/get-product-units/${menuId}`);
    
            fetch(`/api/forecast-penjualan/get-product-units/${menuId}`)
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Data diterima:', data); // Tambahkan ini juga
                    if (!data.units || data.units.length === 0) {
                        console.warn('Tidak ada unit ditemukan.');
                        return;
                    }
    
                    const unitNameInput = row.querySelector('.unit-name-input');
                    const unitIdInput = row.querySelector('.unit-id-input');
    
                    if (data.units.length > 0) {
                        const unit = data.units[0]; // ambil satuan pertama
                        unitNameInput.value = unit.unit_name;
                        unitIdInput.value = unit.unit_id;
                        conversionInput.value = unit.convertion_value;
                    }
                })
                .catch(error => {
                    console.error('Gagal memuat unit:', error);
                });
        }
    });
    
    
    
    </script>
    




</x-app-layout>