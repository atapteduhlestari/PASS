<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Produk
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6 space-y-6">

                {{-- IDENTITAS PRODUK --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium">ID Produk</label>
                        <input type="text"
                               value="1.02.3.04.05.06.07"
                               readonly
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100 cursor-not-allowed">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Nama Produk</label>
                        <input type="text"
                               value="Iko Cambridge"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Kategori</label>
                        <select class="mt-1 w-full rounded border-gray-300">
                            <option selected>Atap / Genteng</option>
                            <option>Waterproofing</option>
                            <option>Insulasi</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Status Produk</label>
                        <select class="mt-1 w-full rounded border-gray-300">
                            <option selected>Aktif</option>
                            <option>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <hr>

                {{-- SATUAN --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="text-sm font-medium">Satuan Dasar</label>
                        <input type="text"
                               value="PCS"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Satuan Penjualan</label>
                        <input type="text"
                               value="Bundle"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Konversi Satuan</label>
                        <input type="number"
                               value="21"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>
                </div>

                <hr>

                {{-- HARGA --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="text-sm font-medium">Harga HPP</label>
                        <input type="text"
                               value="850000"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Harga Pricelist</label>
                        <input type="text"
                               value="1200000"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Harga Jual</label>
                        <input type="text"
                               value="1120000"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>
                </div>

                {{-- ACTION --}}
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('data-produk.index') }}"
                       class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                        Kembali
                    </a>
                    <button class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Simpan
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
