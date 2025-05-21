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
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Edit Forecast Penjualan</h2>

        @if (session('error'))
            <div class="text-red-500 mb-4">{{ session('error') }}</div>
        @endif

        <form action="{{ route('forecast-penjualan.update', $forecast->forecast_id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Tanggal Forecast -->
            <div class="mb-6">
                <label for="forecast_date" class="block text-lg font-semibold text-gray-700">Tanggal Forecast</label>
                <input type="date" name="forecast_date" id="forecast_date" value="{{ old('forecast_date', $forecast->forecast_date) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md" required>
            </div>

            <!-- Periode Mulai -->
            <div class="mb-6">
                <label for="period_start" class="block text-lg font-semibold text-gray-700">Periode Mulai</label>
                <input type="date" name="period_start" id="period_start" value="{{ old('period_start', $forecast->period_start) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md" required>
            </div>

            <!-- Periode Selesai -->
            <div class="mb-6">
                <label for="period_end" class="block text-lg font-semibold text-gray-700">Periode Selesai</label>
                <input type="date" name="period_end" id="period_end" value="{{ old('period_end', $forecast->period_end) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md" required>
            </div>

            <hr class="border-t border-gray-300 my-6">

            <h4 class="text-lg font-semibold text-gray-700">Produk dan Target Penjualan</h4>

            <div id="products-container">
                @foreach ($forecast->details as $index => $detail)
                    <div class="product-group mb-4 flex items-center justify-between border-b pb-4">
                        <div class="w-full flex space-x-4">
                            <select name="products[{{ $index }}][product_id]" class="w-full px-4 py-2 border border-gray-300 rounded-md" required>
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->product_id }}" {{ $product->product_id == $detail->product_id ? 'selected' : '' }}>
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" name="products[{{ $index }}][qty]" value="{{ old('products.' . $index . '.qty', $detail->qty) }}" placeholder="Qty" min="1" class="w-24 px-4 py-2 border border-gray-300 rounded-md" required>
                        </div>
                        <button type="button" class="remove-product text-red-600 hover:text-red-800 p-2" onclick="removeProduct(this)">
                            Hapus
                        </button>
                    </div>
                @endforeach
            </div>

            <button type="button" onclick="addProduct()" class="mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Tambah Produk</button>

            <br><br>

            <div class="flex justify-end items-center space-x-2">
                <a href="{{ route('forecast-penjualan.index') }}" class="text-white bg-gray-600 hover:bg-gray-700 px-6 py-2 rounded-md">
                    Kembali
                </a>
                <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-md">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    let productIndex = {{ count($forecast->details) }};

    function addProduct() {
        const container = document.getElementById('products-container');

        const newGroup = document.createElement('div');
        newGroup.classList.add('product-group', 'mb-4', 'flex', 'items-center', 'justify-between', 'border-b', 'pb-4');

        newGroup.innerHTML = `
            <div class="w-full flex space-x-4">
                <select name="products[${productIndex}][product_id]" class="w-full px-4 py-2 border border-gray-300 rounded-md" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->product_id }}">{{ $product->product_name }}</option>
                    @endforeach
                </select>
                <input type="number" name="products[${productIndex}][qty]" placeholder="Qty" min="1" class="w-24 px-4 py-2 border border-gray-300 rounded-md" required>
            </div>
            <button type="button" class="remove-product text-red-600 hover:text-red-800 p-2" onclick="removeProduct(this)">
                Hapus
            </button>
        `;

        container.appendChild(newGroup);
        productIndex++;
    }

    function removeProduct(button) {
        const group = button.parentElement;
        group.remove();
    }
</script>





</x-app-layout>