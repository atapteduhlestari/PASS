<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Stok Produk Cabang
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- Filter --}}
                <div class="p-4 border-b bg-gray-50">
                    <div class="flex flex-wrap gap-4">
                        <input type="text"
                               placeholder="Cari Produk"
                               class="rounded-md border-gray-300 shadow-sm w-full md:w-1/3">

                        <select class="rounded-md border-gray-300 shadow-sm w-full md:w-1/4">
                            <option>Semua Kategori</option>
                            <option>Genteng</option>
                            <option>Semen</option>
                            <option>Baja Ringan</option>
                            <option>Pasir</option>
                        </select>

                        <button class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                            Filter
                        </button>
                    </div>
                </div>

                {{-- Table Stok --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">
                                    Produk
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">
                                    Kategori
                                </th>
                                <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">
                                    Satuan
                                </th>
                                <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">
                                    Stok
                                </th>
                                <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">
                                    Status
                                </th>
                                <th class="px-4 py-3 text-center text-sm font-medium text-gray-700">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            {{-- Produk 1 --}}
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    Genteng Beton Flat
                                </td>
                                <td class="px-4 py-3">
                                    Genteng
                                </td>
                                <td class="px-4 py-3 text-center">
                                    pcs
                                </td>
                                <td class="px-4 py-3 text-center">
                                    2.500
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                        Aman
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="#"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                            {{-- Produk 2 --}}
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    Genteng Keramik Glazur
                                </td>
                                <td class="px-4 py-3">
                                    Genteng
                                </td>
                                <td class="px-4 py-3 text-center">
                                    pcs
                                </td>
                                <td class="px-4 py-3 text-center">
                                    300
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">
                                        Menipis
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="#"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                            {{-- Produk 3 --}}
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    Genteng Metal Pasir
                                </td>
                                <td class="px-4 py-3">
                                    Genteng
                                </td>
                                <td class="px-4 py-3 text-center">
                                    m²
                                </td>
                                <td class="px-4 py-3 text-center">
                                    25
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">
                                        Habis
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="#"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                {{-- Pagination Dummy --}}
                <div class="p-4 border-t bg-gray-50 flex justify-end">
                    <div class="flex space-x-2">
                        <button class="px-3 py-1 border rounded hover:bg-gray-100">
                            Prev
                        </button>
                        <button class="px-3 py-1 border rounded bg-blue-600 text-white">
                            1
                        </button>
                        <button class="px-3 py-1 border rounded hover:bg-gray-100">
                            Next
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
