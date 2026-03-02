<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow rounded">

                <div class="flex justify-between mb-6">
                    <h3 class="text-lg font-semibold">Detail Produk</h3>
                </div>

                <div class="grid grid-cols-2 gap-6">

                    {{-- ========== KOLOM KIRI ========== --}}
                    <div>
                        <div class="mb-4">
                            <label class="block font-medium">Kode Produk</label>
                            <div class="p-2 border rounded bg-gray-50">
                                {{ $product->kode_produk }}
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium">Nama Produk</label>
                            <div class="p-2 border rounded bg-gray-50">
                                {{ $product->nama_produk }}
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium">Tipe Produk</label>
                            <div class="p-2 border rounded bg-gray-50 capitalize">
                                {{ $product->tipe_produk }}
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium">Kategori</label>
                            <div class="p-2 border rounded bg-gray-50">
                                {{ $product->category->category_name ?? '-' }}
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium">Satuan (Input)</label>
                            <div class="p-2 border rounded bg-gray-50">
                                {{ $product->input_satuan }}
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium">Unit</label>
                            <div class="p-2 border rounded bg-gray-50">
                                {{ $product->unitData->unit_name ?? '-' }}
                            </div>
                        </div>
                    </div>

                    {{-- ========== KOLOM KANAN ========== --}}
                    <div>
                        <div class="mb-4">
                            <label class="block font-medium">Harga Price List</label>
                            <div class="p-2 border rounded bg-gray-50">
                                {{ number_format($product->harga_price_list, 2) }}
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium">Harga Pokok Pembelian</label>
                            <div class="p-2 border rounded bg-gray-50">
                                {{ number_format($product->harga_pokok_pembelian, 2) }}
                            </div>
                        </div>

                        {{-- FOTO MAIN --}}
                        <div class="mb-6">
                            <label class="block font-medium mb-2">Foto Utama</label>

                            @if($product->photo_produk)
                                <img src="{{ asset('storage/'.$product->photo_produk) }}"
                                    class="w-40 h-40 object-cover border rounded">
                            @else
                                <div class="w-40 h-40 flex items-center justify-center bg-gray-100 border rounded text-gray-400">
                                    No Image
                                </div>
                            @endif
                        </div>

                        {{-- FOTO DETAIL --}}
                        <div>
                            <label class="block font-medium mb-2">Foto Detail</label>

                            <div class="flex gap-4">
                                @for($i = 0; $i < 4; $i++)
                                    <div class="w-32 h-32 border rounded flex items-center justify-center bg-gray-100">
                                        @if(isset($product->photos[$i]))
                                            <img src="{{ asset('storage/'.$product->photos[$i]->photo_path) }}"
                                                class="w-full h-full object-cover rounded">
                                        @else
                                            <span class="text-gray-400">Photo</span>
                                        @endif
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>

                {{-- =================== SPESIFIKASI & DESKRIPSI =================== --}}
                <div class="mt-6">
                    <label class="block font-medium">Spesifikasi Produk</label>
                    <div class="p-2 border rounded bg-gray-50">
                        {{ $product->spesifikasi_produk ?? '-' }}
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block font-medium">Deskripsi Produk</label>
                    <div class="p-2 border rounded bg-gray-50">
                        {{ $product->deskripsi_produk ?? '-' }}
                    </div>
                </div>

                {{-- =================== ACCESSORIES & SERVICES (HANYA UNTUK MAIN) =================== --}}
                @if($product->tipe_produk === 'main')
                <div class="mt-6 space-y-6">

                    {{-- TABEL AKSESORIS --}}
                    <div class="bg-white p-4 border rounded shadow-sm">
                        <h3 class="font-semibold mb-3">Aksesoris</h3>

                        <table class="w-full border text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border p-2">Kode</th>
                                    <th class="border p-2">Nama Produk</th>
                                    <th class="border p-2">Harga</th>
                                    <th class="border p-2">HPP</th>
                                    <th class="border p-2">Unit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($accessories as $acc)
                                <tr>
                                    <td class="border p-2">{{ $acc->kode_produk }}</td>
                                    <td class="border p-2">{{ $acc->nama_produk }}</td>
                                    <td class="border p-2">
                                        {{ number_format($acc->harga_price_list, 2) }}
                                    </td>
                                    <td class="border p-2">
                                        {{ number_format($acc->harga_pokok_pembelian, 2) }}
                                    </td>
                                    <td class="border p-2">
                                        {{ $acc->unitData->unit_name ?? '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="border p-2 text-center text-gray-500">
                                        Tidak ada aksesoris
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- TABEL SERVICES --}}
                    <div class="bg-white p-4 border rounded shadow-sm">
                        <h3 class="font-semibold mb-3">Services</h3>

                        <table class="w-full border text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border p-2">Kode</th>
                                    <th class="border p-2">Nama Produk</th>
                                    <th class="border p-2">Harga</th>
                                    <th class="border p-2">HPP</th>
                                    <th class="border p-2">Unit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($services as $srv)
                                <tr>
                                    <td class="border p-2">{{ $srv->kode_produk }}</td>
                                    <td class="border p-2">{{ $srv->nama_produk }}</td>
                                    <td class="border p-2">
                                        {{ number_format($srv->harga_price_list, 2) }}
                                    </td>
                                    <td class="border p-2">
                                        {{ number_format($srv->harga_pokok_pembelian, 2) }}
                                    </td>
                                    <td class="border p-2">
                                        {{ $srv->unitData->unit_name ?? '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="border p-2 text-center text-gray-500">
                                        Tidak ada services
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
                @endif
    <div class="mt-8 flex justify-end">
    <a href="{{ route('admin.products.index') }}"
        class="px-5 py-2 bg-gray-600 text-white rounded shadow hover:bg-gray-700">
        Kembali
    </a>
</div>
            </div>
        </div>
    </div>
</x-app-layout>
