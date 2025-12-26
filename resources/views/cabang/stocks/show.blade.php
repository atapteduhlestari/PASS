<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Stok Produk Cabang
            </h2>

            <a href="#"
               class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Informasi Produk --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Informasi Produk</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Nama Produk</p>
                        <p class="font-medium text-gray-900">
                            Genteng Beton Flat
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Kategori</p>
                        <p class="font-medium text-gray-900">
                            Genteng
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Satuan</p>
                        <p class="font-medium text-gray-900">
                            pcs
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Kode Produk</p>
                        <p class="font-medium text-gray-900">
                            GT-BTN-001
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Harga Jual</p>
                        <p class="font-medium text-gray-900">
                            Rp 7.500 / pcs
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Lokasi Gudang</p>
                        <p class="font-medium text-gray-900">
                            Gudang Cabang Jakarta
                        </p>
                    </div>
                </div>
            </div>

            {{-- Informasi Stok --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Informasi Stok</h3>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="p-4 rounded bg-gray-50">
                        <p class="text-sm text-gray-500">Stok Tersedia</p>
                        <p class="text-2xl font-bold text-gray-800">
                            2.500
                        </p>
                    </div>

                    <div class="p-4 rounded bg-gray-50">
                        <p class="text-sm text-gray-500">Minimum Stok</p>
                        <p class="text-2xl font-bold text-gray-800">
                            500
                        </p>
                    </div>

                    <div class="p-4 rounded bg-gray-50">
                        <p class="text-sm text-gray-500">Status Stok</p>
                        <span class="inline-block mt-2 px-3 py-1 text-sm rounded bg-green-100 text-green-800">
                            Aman
                        </span>
                    </div>

                    <div class="p-4 rounded bg-gray-50">
                        <p class="text-sm text-gray-500">Estimasi Cukup</p>
                        <p class="text-2xl font-bold text-gray-800">
                            ± 30 hari
                        </p>
                    </div>
                </div>
            </div>

            {{-- Riwayat Stok (Dummy) --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Riwayat Pergerakan Stok</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                                    Tanggal
                                </th>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                                    Keterangan
                                </th>
                                <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">
                                    Masuk
                                </th>
                                <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">
                                    Keluar
                                </th>
                                <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">
                                    Sisa
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            <tr>
                                <td class="px-4 py-2">
                                    01-09-2025
                                </td>
                                <td class="px-4 py-2">
                                    Stok Awal
                                </td>
                                <td class="px-4 py-2 text-center">
                                    2.800
                                </td>
                                <td class="px-4 py-2 text-center">
                                    -
                                </td>
                                <td class="px-4 py-2 text-center">
                                    2.800
                                </td>
                            </tr>

                            <tr>
                                <td class="px-4 py-2">
                                    10-09-2025
                                </td>
                                <td class="px-4 py-2">
                                    Penjualan ke Mitra
                                </td>
                                <td class="px-4 py-2 text-center">
                                    -
                                </td>
                                <td class="px-4 py-2 text-center">
                                    300
                                </td>
                                <td class="px-4 py-2 text-center">
                                    2.500
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Action --}}
            <div class="flex justify-end space-x-3">
                <button class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Update Stok
                </button>
            </div>

        </div>
    </div>
</x-app-layout>
