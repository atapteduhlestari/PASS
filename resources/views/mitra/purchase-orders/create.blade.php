<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Purchase Order ke Cabang
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- 🔹 SATU DIV UTAMA -->
            <div class="bg-white shadow rounded-lg p-6 space-y-8">

                {{-- INFORMASI PO --}}
                <div>
                    <h3 class="text-lg font-semibold mb-4">Informasi Purchase Order</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Nomor PO
                            </label>
                            <input type="text"
                                   value="PO/HO1/000001"
                                   disabled
                                   class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Tanggal PO
                            </label>
                            <input type="date"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Sales Order Referensi
                            </label>
                            <input type="text"
                                   value="SO-0001"
                                   disabled
                                   class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                        </div>
                    </div>
                </div>

                <hr>

                {{-- INFORMASI CABANG --}}
                <div>
                    <h3 class="text-lg font-semibold mb-4">Cabang Tujuan</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Pilih SBU
                            </label>
                            <input type="text"
                                value="Kalimalang"
                                readonly
                                class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm cursor-not-allowed">

                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Alamat SBU
                            </label>
                            <textarea rows="2"
                                      disabled
                                      class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
Jl. Kalimalang Jakarta Timur
                            </textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Estimasi Pengiriman
                            </label>
                            <input type="text"
                                   value="14 hari"
                                   disabled
                                   class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                        </div>
                    </div>
                </div>

                <hr>

                {{-- DETAIL PRODUK --}}
                <div>
                    <h3 class="text-lg font-semibold mb-4">Detail Produk</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200 rounded-lg">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">
                                        Produk
                                    </th>
                                    <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">
                                        Stok Cabang
                                    </th>
                                    <th class="px-4 py-2 text-center text-sm font-medium text-gray-700">
                                        Qty Pesan
                                    </th>
                                    <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">
                                        Harga
                                    </th>
                                    <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">
                                        Subtotal
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-2 font-medium">
                                        Iko Cambridge
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        1 Bundle
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                    <input type="number"
                                        value="1"
                                        readonly
                                        class="w-24 text-center rounded-md border-gray-300 bg-gray-100 shadow-sm cursor-not-allowed">
                                    </td>
                                    <td class="px-4 py-2 text-right">
                                        Rp 1.120.000
                                    </td>
                                    <td class="px-4 py-2 text-right font-medium">
                                        Rp 1.120.000
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr>

                {{-- CATATAN --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Catatan untuk SBU
                    </label>
                    <textarea rows="3"
                              placeholder="Kirim produk Iko Cambridge untuk proyek RT Jakarta Timur"
                              class="w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>

                <hr>

                {{-- SUMMARY --}}
                <div class="flex justify-end">
                    <div class="w-full md:w-1/3 space-y-2">
                        <div class="flex justify-between text-lg font-semibold">
                            <span>Total PO</span>
                            <span>Rp 1.120.000</span>
                        </div>
                    </div>
                </div>

                {{-- ACTION --}}
                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <button class="px-6 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                        Simpan Draft
                    </button>

                    <button class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Kirim PO ke Cabang
                    </button>
                    <a href="{{ route('mitra.purchase-orders.index') }}"
                    class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                        Kembali
                    </a>
                </div>


            </div>
            <!-- 🔹 END SATU DIV -->

        </div>
    </div>
</x-app-layout>
