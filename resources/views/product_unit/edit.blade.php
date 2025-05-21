<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Produk') }}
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

<div class="py-1 px-4 sm:px-6 lg:px-8">
    <div class="max-w-8xl mx-auto bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Edit Unit Produk</h2>
        </div>

        <form action="{{ route('product_unit.update', $productUnit) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Produk -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Produk</label>
                <select name="product_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 appearance-none">
                @foreach($products as $p)
                    <option value="{{ $p->product_id }}" {{ $p->product_id == old('product_id', $productUnit->product_id) ? 'selected' : '' }}>
                        {{ $p->product_name }}
                    </option>
                @endforeach
                </select>
            </div>

            <!-- Satuan Besar -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Satuan Besar</label>
                <select name="unit_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 appearance-none">
                @foreach($units as $u)
                    <option value="{{ $u->unit_id }}" {{ $u->unit_id == old('unit_id', $productUnit->unit_id) ? 'selected' : '' }}>
                        {{ $u->unit_name }}
                    </option>
                @endforeach
                </select>
            </div>

            <!-- Satuan Kecil -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Satuan Kecil</label>
                <select name="unit_id_small" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300 appearance-none">
                @foreach($units as $u)
                    <option value="{{ $u->unit_id }}" {{ $u->unit_id == old('unit_id_small', $productUnit->unit_id_small) ? 'selected' : '' }}>
                        {{ $u->unit_name }}
                    </option>
                @endforeach
                </select>
            </div>

            <!-- Nilai Konversi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Konversi</label>
                <input type="number" name="convertion_value" value="{{ old('convertion_value', $productUnit->convertion_value) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" min="1" required>
            </div>

            <!-- Harga Satuan Besar -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Satuan Besar</label>
                <input type="number" name="unit_price" value="{{ old('unit_price', $productUnit->unit_price) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" min="0" required>
            </div>

            <!-- Harga Satuan Kecil -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Satuan Kecil</label>
                <input type="number" name="unit_price_small" value="{{ old('unit_price_small', $productUnit->unit_price_small) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" min="0" required>
            </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('product_unit.index') }}"
                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition duration-300">
                Batal
            </a>
            <button type="submit"
                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Simpan
            </button>
            </div>
        </form>
        </div>
    </div>
</div>


</x-app-layout>