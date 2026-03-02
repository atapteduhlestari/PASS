<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Aksesoris Produk
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                {{-- INFO PRODUK UTAMA --}}
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        {{ $product->nama_produk }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        Kode: {{ $product->kode_produk }}
                    </p>
                </div>

                {{-- FORM --}}
                <form action="{{ route('products.accessories.store', $product->id) }}" method="POST">
                    @csrf

                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- LIST AKSESORIS --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        @forelse ($accessories as $acc)
                            <label class="flex items-start gap-3 p-3 border rounded hover:bg-gray-50">
                                <input type="checkbox"
                                       name="accessories[]"
                                       value="{{ $acc->id }}"
                                       class="mt-1"
                                       {{ in_array($acc->id, $selectedAccessories) ? 'checked' : '' }}>

                                <div>
                                    <p class="font-medium text-gray-800">
                                        {{ $acc->nama_produk }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        Kode: {{ $acc->kode_produk }}
                                    </p>
                                    <p class="text-sm text-indigo-600">
                                        Harga: Rp {{ number_format($acc->harga_price_list, 0, ',', '.') }}
                                    </p>
                                </div>
                            </label>
                        @empty
                            <p class="text-gray-500 col-span-2">
                                Belum ada produk aksesoris.
                            </p>
                        @endforelse

                    </div>

                    {{-- ACTION --}}
                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('products.index') }}"
                           class="px-4 py-2 bg-gray-500 text-white rounded">
                            Kembali
                        </a>
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded">
                            Simpan Aksesoris
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
