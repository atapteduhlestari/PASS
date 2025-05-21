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
    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Forecast Penjualan</h2>
            @if (session('error'))
                <div class="text-red-600 bg-red-100 p-2 rounded-md">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('forecast-penjualan.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-medium text-gray-700">Tanggal Forecast</label>
                        <input type="date" name="forecast_date" value="{{ old('forecast_date') }}"
                            class="w-full mt-1 px-3 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700">Periode Mulai</label>
                        <input type="date" name="period_start" value="{{ old('period_start') }}"
                            class="w-full mt-1 px-3 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700">Periode Selesai</label>
                        <input type="date" name="period_end" value="{{ old('period_end') }}"
                            class="w-full mt-1 px-3 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                    </div>
                </div>

                <div class="pt-4 border-t">
                    <h4 class="text-lg font-semibold text-gray-800 mb-2">Produk dan Target Penjualan</h4>
                    <div id="products-container" class="space-y-3">
                        <div class="product-group flex flex-wrap items-center gap-3">
                            <select name="products[0][product_id]" required
                                class="flex-1 px-3 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">-- Pilih Produk --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->product_id }}">{{ $product->product_name }}</option>
                                @endforeach
                            </select>
                            <input type="number" name="products[0][qty]" placeholder="Qty" min="1" required
                                class="w-32 px-3 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="button" class="remove-product text-red-600 hover:text-red-800"
                                onclick="removeProduct(this)">Hapus</button>
                        </div>
                    </div>

                    <button type="button" onclick="addProduct()"
                        class="mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">+ Tambah Produk</button>
                </div>

                <div class="pt-4 border-t">
                    <button type="submit"
                        class="w-full md:w-auto px-6 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700">Simpan Forecast</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let productIndex = 1;

        function addProduct() {
            const container = document.getElementById('products-container');
            const newGroup = document.createElement('div');
            newGroup.classList.add('product-group', 'flex', 'flex-wrap', 'items-center', 'gap-3');

            newGroup.innerHTML = `
                <select name="products[${productIndex}][product_id]" required
                    class="flex-1 px-3 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->product_id }}">{{ $product->product_name }}</option>
                    @endforeach
                </select>
                <input type="number" name="products[${productIndex}][qty]" placeholder="Qty" min="1" required
                    class="w-32 px-3 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="button" class="remove-product text-red-600 hover:text-red-800"
                    onclick="removeProduct(this)">Hapus</button>
            `;

            container.appendChild(newGroup);
            productIndex++;
        }

        function removeProduct(button) {
            button.parentElement.remove();
        }
    </script>


</x-app-layout>