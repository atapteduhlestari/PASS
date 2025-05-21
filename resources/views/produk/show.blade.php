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
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Detail Produk</h2>

            <div class="space-y-6">
                <div>
                    <label for="product_name" class="block text-sm font-medium text-gray-700">Nama Produk</label>
                    <p class="mt-1 block w-full text-gray-800">{{ $product->product_name }}</p>
                </div>

                <div>
                    <label for="product_type" class="block text-sm font-medium text-gray-700">Tipe Produk</label>
                    <p class="mt-1 block w-full text-gray-800">
                        @if($product->product_type == 'F') Finish Good
                        @elseif($product->product_type == 'W') Work In Process
                        @elseif($product->product_type == 'R') Raw Materials
                        @else Unknown
                        @endif
                    </p>
                </div>

                <div>
                    <label for="unit_besar" class="block text-sm font-medium text-gray-700">Unit Besar</label>
                    <p class="mt-1 block w-full text-gray-800">{{ $product->unit_besar }}</p>
                </div>

                <div>
                    <label for="unit_kecil" class="block text-sm font-medium text-gray-700">Unit Kecil</label>
                    <p class="mt-1 block w-full text-gray-800">{{ $product->unit_kecil }}</p>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6">
                <a href="{{ route('produk.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-md">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>


</x-app-layout>