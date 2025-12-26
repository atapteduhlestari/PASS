<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Sales Order
            </h2>

            <a href="{{ route('mitra.sales-orders.index') }}"
               class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Informasi SO --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Informasi Sales Order</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Nomor SO</span>
                        <div class="font-medium">SO-0002</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Tanggal</span>
                        <div class="font-medium">16-09-2025</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Customer</span>
                        <div class="font-medium">CV Sukses Abadi</div>
                    </div>
                </div>
            </div>

            {{-- Detail Produk --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Detail Produk</h3>

                <table class="min-w-full divide-y divide-gray-200 border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm">Produk</th>
                            <th class="px-4 py-2 text-center text-sm">Qty</th>
                            <th class="px-4 py-2 text-center text-sm">Satuan</th>
                            <th class="px-4 py-2 text-right text-sm">Harga</th>
                            <th class="px-4 py-2 text-right text-sm">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr>
                            <td class="px-4 py-2">Iko Cambridge</td>
                            <td class="px-4 py-2 text-center">1</td>
                            <td class="px-4 py-2 text-center">Bundle</td>
                            <td class="px-4 py-2 text-right">Rp 1.120.000</td>
                            <td class="px-4 py-2 text-right font-medium">Rp 1.120.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Summary --}}
            <div class="bg-white shadow rounded-lg p-6 flex justify-end">
                <div class="text-lg font-semibold">
                    Total: Rp 1.120.000
                </div>
            </div>

            {{-- Action --}}
            <div class="flex justify-end space-x-3">
                <a href="{{ route('mitra.purchase-orders.create') }}"
                   class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    Buat PO
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
