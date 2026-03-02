<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow rounded">

                {{-- FLASH MESSAGE --}}
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 border border-green-300 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- TOMBOL TAMBAH --}}
                <div class="mb-4 flex justify-between items-center">
                    <h3 class="text-lg font-semibold">Daftar Produk</h3>

                    <a href="{{ route('admin.products.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded">
                        + Tambah Produk
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">No</th>
                                <th class="border p-2">Foto</th>
                                <th class="border p-2">Kode</th>
                                <th class="border p-2">Nama Produk</th>
                                <th class="border p-2">Tipe</th>
                                <th class="border p-2">Kategori</th>
                                <th class="border p-2">Unit</th>
                                <th class="border p-2">Harga</th>
                                <th class="border p-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $index => $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="border p-2 text-center">
                                        {{ $products->firstItem() + $index }}
                                    </td>

                                    <td class="border p-2 text-center">
                                        @if($product->photo_produk)
                                            <img src="{{ asset('storage/'.$product->photo_produk) }}"
                                                 class="w-16 h-16 object-cover mx-auto border rounded">
                                        @else
                                            <span class="text-gray-400">No Image</span>
                                        @endif
                                    </td>

                                    <td class="border p-2">
                                        {{ $product->kode_produk }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $product->nama_produk }}
                                    </td>

                                    <td class="border p-2 capitalize">
                                        {{ $product->tipe_produk }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $product->category->category_name ?? '-' }}
                                    </td>

                                    <td class="border p-2">
                                        {{ $product->unitData->unit_name ?? '-' }}
                                    </td>

                                    <td class="border p-2">
                                        {{ number_format($product->harga_price_list, 2) }}
                                    </td>

                                    <td class="border p-2">
                                        <div class="flex gap-2 justify-center">

                                            {{-- SHOW --}}
                                            <a href="{{ route('admin.products.show', $product->id) }}"
                                               class="px-2 py-1 bg-gray-600 text-white text-sm rounded">
                                                Show
                                            </a>

                                            {{-- EDIT --}}
                                            <a href="{{ route('admin.products.edit', $product->id) }}"
                                               class="px-2 py-1 bg-yellow-500 text-white text-sm rounded">
                                                Edit
                                            </a>

                                            {{-- DELETE --}}
                                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-2 py-1 bg-red-600 text-white text-sm rounded">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="border p-4 text-center text-gray-500">
                                        Data produk belum tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="mt-4">
                    {{ $products->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
