<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Master Produk
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6 space-y-4">

                {{-- FILTER & ACTION --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    {{-- Filter --}}
                    <div class="flex gap-3">
                        <select class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Semua Kategori</option>
                            <option>Atap / Genteng</option>
                            <option>Waterproofing</option>
                            <option>Insulasi</option>
                            <option>Struktur</option>
                        </select>

                        <select class="rounded-md border-gray-300 shadow-sm">
                            <option value="">Semua Status</option>
                            <option>Aktif</option>
                            <option>Nonaktif</option>
                        </select>
                    </div>

                    {{-- Button Tambah --}}
                    <a href="{{ route('data-produk.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Tambah Produk
                    </a>
                </div>

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">ID Produk</th>
                                <th class="px-4 py-2 text-left">Nama Produk</th>
                                <th class="px-4 py-2 text-left">Kategori</th>
                                <th class="px-4 py-2 text-center">Satuan</th>
                                <th class="px-4 py-2 text-right">Harga Jual</th>
                                <th class="px-4 py-2 text-center">Status</th>
                                <th class="px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">

                            <tr>
                                <td class="px-4 py-2">1.02.3.04.05.06.07</td>
                                <td class="px-4 py-2 font-medium">Iko Cambridge</td>
                                <td class="px-4 py-2">Atap / Genteng</td>
                                <td class="px-4 py-2 text-center">Bundle</td>
                                <td class="px-4 py-2 text-right">Rp 1.120.000</td>
                                <td class="px-4 py-2 text-center">
                                    <span class="px-2 py-1 text-sm rounded bg-green-100 text-green-700">
                                        Aktif
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center space-x-2">
                                    <a href="{{ route('data-produk.show') }}"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                    <a href="{{ route('data-produk.edit') }}"
                                       class="text-yellow-600 hover:underline">
                                        Edit
                                    </a>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
