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
        <h2 class="text-2xl font-semibold mb-6">Edit Forecast Penjualan</h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('forecast-penjualan.update', $forecast->forecast_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="forecast_date" class="block font-medium mb-1">Tanggal Forecast</label>
                <input type="date" id="forecast_date" name="forecast_date" required
                    value="{{ old('forecast_date', $forecast->forecast_date->format('Y-m-d')) }}"
                    class="border rounded w-full py-2 px-3" />
            </div>

            <div class="mb-4 flex space-x-4">
                <div class="flex-1">
                    <label for="period_start" class="block font-medium mb-1">Periode Mulai</label>
                    <input type="date" id="period_start" name="period_start" required
                        value="{{ old('period_start', $forecast->period_start->format('Y-m-d')) }}"
                        class="border rounded w-full py-2 px-3" />
                </div>
                <div class="flex-1">
                    <label for="period_end" class="block font-medium mb-1">Periode Akhir</label>
                    <input type="date" id="period_end" name="period_end" required
                        value="{{ old('period_end', $forecast->period_end->format('Y-m-d')) }}"
                        class="border rounded w-full py-2 px-3" />
                </div>
            </div>

            <hr class="my-6" />

            <h3 class="text-xl font-semibold mb-4">Detail Produk</h3>

            <div id="product-details-wrapper">
                @foreach(old('products', $forecast->details->pluck('product_id')->toArray()) as $i => $oldProductId)
                    <div class="flex space-x-4 mb-4 product-detail-item">
                        <select name="products[]" required
                            class="border rounded w-1/3 py-2 px-3 product-select">
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->product_id }}"
                                    {{ (old('products.'.$i, $forecast->details[$i]->product_id ?? '') == $product->product_id) ? 'selected' : '' }}>
                                    {{ $product->product_name }}
                                </option>
                            @endforeach
                        </select>

                        <select name="units[]" required
                            class="border rounded w-1/6 py-2 px-3 unit-select">
                            <option value="">-- Pilih Unit --</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->unit_id }}"
                                    {{ (old('units.'.$i, $forecast->details[$i]->unit_id ?? '') == $unit->unit_id) ? 'selected' : '' }}>
                                    {{ $unit->unit_name }}
                                </option>
                            @endforeach
                        </select>

                        <input type="number" step="any" name="qtys[]" required min="0" placeholder="Qty"
                            value="{{ old('qtys.'.$i, $forecast->details[$i]->qty ?? '') }}"
                            class="border rounded w-1/6 py-2 px-3 qty-input" />

                        <input type="number" step="any" name="conversions[]" required min="0" placeholder="Konversi"
                            value="{{ old('conversions.'.$i, $forecast->details[$i]->convertion_value ?? '') }}"
                            class="border rounded w-1/6 py-2 px-3 conversion-input" />

                        <input type="number" step="any" name="qty_smalls[]" readonly placeholder="Qty Kecil"
                            value="{{ old('qty_smalls.'.$i, $forecast->details[$i]->qty_small ?? '') }}"
                            class="border rounded w-1/6 py-2 px-3 qty-small-input bg-gray-100" />

                        <button type="button" class="remove-detail-btn bg-red-500 text-white rounded px-3 py-1 hover:bg-red-600">Hapus</button>
                    </div>
                @endforeach
            </div>

            <button type="button" id="add-product-btn"
                class="mb-6 bg-blue-500 text-white rounded px-4 py-2 hover:bg-blue-600">Tambah Produk</button>

            <div class="flex space-x-6 mb-4">
                <div>
                    <label class="block font-medium mb-1">Total Qty</label>
                    <input type="text" readonly id="total-qty" value="0"
                        class="border rounded py-2 px-3 bg-gray-100" />
                </div>
                <div>
                    <label class="block font-medium mb-1">Total Harga</label>
                    <input type="text" readonly id="total-price" value="0"
                        class="border rounded py-2 px-3 bg-gray-100" />
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-4">
                <a href="{{ route('forecast-penjualan.index') }}" 
                class="bg-gray-500 text-white rounded px-6 py-2 hover:bg-gray-600 flex items-center justify-center">
                    Kembali
                </a>
                <button type="submit"
                    class="bg-green-600 text-white rounded px-6 py-2 hover:bg-green-700">
                    Update Forecast
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    function calculateQtySmall(qtyInput, convInput, qtySmallInput) {
        let qty = parseFloat(qtyInput.value) || 0;
        let conv = parseFloat(convInput.value) || 0;
        qtySmallInput.value = (qty * conv).toFixed(2);
        calculateTotals();
    }

    function calculateTotals() {
        let totalQty = 0;
        let totalPrice = 0;
        document.querySelectorAll('.product-detail-item').forEach(function (item) {
            let qty = parseFloat(item.querySelector('.qty-input').value) || 0;
            let conv = parseFloat(item.querySelector('.conversion-input').value) || 0;
            let unitPrice = 0; // harga belum ada tabel, default 0
            totalQty += qty;
            totalPrice += qty * unitPrice;
        });
        document.getElementById('total-qty').value = totalQty.toFixed(2);
        document.getElementById('total-price').value = totalPrice.toFixed(2);
    }

    function attachQtyConversionListeners() {
        document.querySelectorAll('.qty-input').forEach((qtyInput, i) => {
            let convInput = document.querySelectorAll('.conversion-input')[i];
            let qtySmallInput = document.querySelectorAll('.qty-small-input')[i];

            qtyInput.addEventListener('input', () => calculateQtySmall(qtyInput, convInput, qtySmallInput));
            convInput.addEventListener('input', () => calculateQtySmall(qtyInput, convInput, qtySmallInput));
        });
    }

    // Event remove button
    document.getElementById('product-details-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-detail-btn')) {
            e.target.closest('.product-detail-item').remove();
            calculateTotals();
        }
    });

    // Add product button
    document.getElementById('add-product-btn').addEventListener('click', function() {
        let wrapper = document.getElementById('product-details-wrapper');
        let index = wrapper.querySelectorAll('.product-detail-item').length;

        let newItem = document.createElement('div');
        newItem.classList.add('flex', 'space-x-4', 'mb-4', 'product-detail-item');

        newItem.innerHTML = `
            <select name="products[]" required class="border rounded w-1/3 py-2 px-3 product-select">
                <option value="">-- Pilih Produk --</option>
                @foreach ($products as $product)
                    <option value="{{ $product->product_id }}">{{ $product->product_name }}</option>
                @endforeach
            </select>

            <select name="units[]" required class="border rounded w-1/6 py-2 px-3 unit-select">
                <option value="">-- Pilih Unit --</option>
                @foreach ($units as $unit)
                    <option value="{{ $unit->unit_id }}">{{ $unit->unit_name }}</option>
                @endforeach
            </select>

            <input type="number" step="any" name="qtys[]" required min="0" placeholder="Qty" class="border rounded w-1/6 py-2 px-3 qty-input" />
            <input type="number" step="any" name="conversions[]" required min="0" placeholder="Konversi" class="border rounded w-1/6 py-2 px-3 conversion-input" />
            <input type="number" step="any" name="qty_smalls[]" readonly placeholder="Qty Kecil" class="border rounded w-1/6 py-2 px-3 qty-small-input bg-gray-100" />
            <button type="button" class="remove-detail-btn bg-red-500 text-white rounded px-3 py-1 hover:bg-red-600">Hapus</button>
        `;

        wrapper.appendChild(newItem);
        attachQtyConversionListeners();
    });

    attachQtyConversionListeners();
    calculateTotals();

});
</script>




</x-app-layout>