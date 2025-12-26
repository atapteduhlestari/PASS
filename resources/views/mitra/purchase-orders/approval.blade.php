<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Approval Purchase Order
            </h2>

            <a href="#"
               class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Status --}}
            <div class="bg-white shadow rounded-lg p-6 flex justify-between items-center">
                <div>
                    <p class="text-sm text-gray-500">Status PO</p>
                    <span class="inline-block mt-1 px-3 py-1 text-sm rounded bg-blue-100 text-blue-800">
                        Submitted
                    </span>
                </div>

                <div class="space-x-2">
                    <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Approve PO
                    </button>

                    <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        Reject PO
                    </button>
                </div>
            </div>

            {{-- Info PO --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Informasi PO</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Nomor PO</p>
                        <p class="font-medium">PO-MTR-0002</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Tanggal</p>
                        <p class="font-medium">19-09-2025</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Referensi SO</p>
                        <p class="font-medium">SO-0002</p>
                    </div>
                </div>
            </div>

            {{-- Mitra --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-2">Partner Pemesan</h3>

                <p class="font-medium">CV Bangun Jaya</p>
                <p class="text-sm text-gray-600">Jl. Raya Industri No. 12</p>
                <p class="text-sm text-gray-600">Telp: 0812-3456-7890</p>
            </div>

            {{-- Detail Produk --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Detail Produk</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                                    Produk
                                </th>
                                <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">
                                    Stok Cabang
                                </th>
                                <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">
                                    Qty Diminta
                                </th>
                                <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">
                                    Status
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            <tr>
                                <td class="px-4 py-2">
                                    Genteng Beton Flat
                                </td>
                                <td class="px-4 py-2 text-center">
                                    2.500 pcs
                                </td>
                                <td class="px-4 py-2 text-center">
                                    500 pcs
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                        Cukup
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Catatan Cabang --}}
            <div class="bg-white shadow rounded-lg p-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan Cabang
                </label>
                <textarea rows="3"
                          placeholder="Catatan jika ada (opsional)"
                          class="w-full rounded-md border-gray-300 shadow-sm"></textarea>
            </div>

        </div>
    </div>
</x-app-layout>
