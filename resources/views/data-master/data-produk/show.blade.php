<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detail Produk
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6 space-y-6">

                {{-- IDENTITAS PRODUK --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">
                        Identitas Produk
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div>
                            <span class="text-gray-500">ID Produk</span>
                            <div class="font-medium">1.02.3.04.05.06.07</div>
                        </div>

                        <div>
                            <span class="text-gray-500">Nama Produk</span>
                            <div class="font-medium">Iko Cambridge</div>
                        </div>

                        <div>
                            <span class="text-gray-500">Kategori</span>
                            <div class="font-medium">Atap / Genteng</div>
                        </div>

                        <div>
                            <span class="text-gray-500">Status Produk</span>
                            <div>
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700">
                                    Aktif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- SATUAN --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">
                        Informasi Satuan
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                        <div>
                            <span class="text-gray-500">Satuan Dasar</span>
                            <div class="font-medium">PCS</div>
                        </div>

                        <div>
                            <span class="text-gray-500">Satuan Penjualan</span>
                            <div class="font-medium">Bundle</div>
                        </div>

                        <div>
                            <span class="text-gray-500">Konversi Satuan</span>
                            <div class="font-medium">1 Bundle = 21 PCS</div>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- HARGA --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">
                        Informasi Harga
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                        <div>
                            <span class="text-gray-500">Harga HPP</span>
                            <div class="font-medium">Rp 900.000</div>
                        </div>

                        <div>
                            <span class="text-gray-500">Harga Pricelist</span>
                            <div class="font-medium">Rp 1.200.000</div>
                        </div>

                        <div>
                            <span class="text-gray-500">Harga Jual</span>
                            <div class="font-medium">Rp 1.120.000</div>
                        </div>
                    </div>
                </div>

                {{-- ACTION --}}
                <div class="flex justify-end pt-4 border-t">
                    <a href="{{ route('data-produk.index') }}"
                       class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
