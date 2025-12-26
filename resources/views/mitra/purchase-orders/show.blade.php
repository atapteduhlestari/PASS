<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Purchase Order
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- 🔹 SATU FORM / SATU CONTAINER -->
            <form class="bg-white shadow rounded-lg p-6 space-y-8">

                {{-- STATUS & ACTION --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Status PO</p>
                        <span class="inline-block mt-1 px-3 py-1 text-sm rounded bg-blue-100 text-blue-800">
                            Submitted
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-2 justify-end">

                        <a href="{{ route('mitra.purchase-orders.print') }}"
                           target="_blank"
                           class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-900">
                            Print PO
                        </a>

                        <button type="button"
                                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Approve
                        </button>

                        <button type="button"
                                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Reject
                        </button>

                        <button type="button"
                                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            Terima Barang
                        </button>
                    </div>
                </div>

                <hr>

                {{-- INFORMASI PO --}}
                <div>
                    <h3 class="text-lg font-semibold mb-4">Informasi PO</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Nomor PO</p>
                            <p class="font-medium">PO/HO1/000001</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Tanggal</p>
                            <p class="font-medium">22-12-2025</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Referensi SO</p>
                            <p class="font-medium">SO-0001</p>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- MITRA & CABANG --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Partner</h3>
                        <p class="font-medium">PT Partner A</p>
                        <p class="text-sm text-gray-600">Jl. Jakarta Timur</p>
                        <p class="text-sm text-gray-600">Telp: 0812-3456-7890</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold mb-2">SBU Tujuan</h3>
                        <p class="font-medium">Cabang Kalimalang</p>
                        <p class="text-sm text-gray-600">Jl. Kalimalang Jakarta Timur</p>
                        <p class="text-sm text-gray-600">Telp: 022-123456</p>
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
                                    <th class="px-4 py-2 text-left text-sm font-medium">Produk</th>
                                    <th class="px-4 py-2 text-center text-sm font-medium">Qty</th>
                                    <th class="px-4 py-2 text-right text-sm font-medium">Harga</th>
                                    <th class="px-4 py-2 text-right text-sm font-medium">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr>
                                    <td class="px-4 py-2">Iko Cambridge</td>
                                    <td class="px-4 py-2 text-center">1 Bundle</td>
                                    <td class="px-4 py-2 text-right">Rp 1.120.000</td>
                                    <td class="px-4 py-2 text-right font-medium">Rp 1.120.000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <hr>

                {{-- CATATAN --}}
                <div>
                    <h3 class="text-lg font-semibold mb-2">Catatan</h3>
                    <p class="text-gray-700">
                        Kirim produk Iko Cambridge untuk proyek RT Jakarta Timur.
                    </p>
                </div>

                <hr>

                {{-- SUMMARY --}}
                <div class="flex justify-end">
                    <div class="w-full md:w-1/3">
                        <div class="flex justify-between text-lg font-semibold">
                            <span>Total PO</span>
                            <span>Rp 1.120.000</span>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- TIMELINE --}}
                <div>
                    <h3 class="text-lg font-semibold mb-4">Timeline Status</h3>

                    <ol class="relative border-l border-gray-200">
                        <li class="mb-6 ml-4">
                            <span class="absolute w-3 h-3 bg-blue-600 rounded-full -left-1.5 top-1.5"></span>
                            <p class="font-medium">PO Dikirim</p>
                            <p class="text-sm text-gray-500">19-09-2025 10:15</p>
                        </li>

                        <li class="ml-4">
                            <span class="absolute w-3 h-3 bg-gray-300 rounded-full -left-1.5 top-1.5"></span>
                            <p class="font-medium">Menunggu Persetujuan Cabang</p>
                        </li>
                    </ol>
                </div>
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('mitra.purchase-orders.index') }}"
                    class="px-6 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                        Kembali
                    </a>
                </div>
            </form>
            <!-- 🔹 END FORM -->

        </div>
    </div>
</x-app-layout>
