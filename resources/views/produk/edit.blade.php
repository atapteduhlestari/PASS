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

<div class="py-12">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-2">
        <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Produk</h2>

        <form action="{{ route('produk.update', $product->product_id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Produk -->
            <div>
            <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
            <input type="text" name="product_name" 
                value="{{ old('product_name', $product->product_name) }}"
                class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
            </div>

            <!-- Tipe Produk -->
            <div>
            <label class="block text-sm font-medium text-gray-700">Tipe Produk</label>
            <select name="product_type" 
                class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                <option value="R" {{ old('product_type', $product->product_type) == 'R' ? 'selected' : '' }}>Raw Material</option>
                <option value="F" {{ old('product_type', $product->product_type) == 'F' ? 'selected' : '' }}>Finish Good</option>
                <option value="W" {{ old('product_type', $product->product_type) == 'W' ? 'selected' : '' }}>Work In Process</option>
            </select>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-3">
            <a href="{{ route('produk.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md">
                Batal
            </a>
            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md">
                Simpan
            </button>
            </div>
        </form>
        </div>
    </div>
</div>



</x-app-layout>