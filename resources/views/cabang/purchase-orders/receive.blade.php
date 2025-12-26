<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Penerimaan Barang</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6 space-y-6">

            <div class="bg-white shadow rounded-lg p-6">
                <span class="px-3 py-1 text-sm rounded bg-indigo-100 text-indigo-800">
                    Shipped
                </span>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <table class="w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2">Produk</th>
                            <th class="px-4 py-2 text-center">Qty Kirim</th>
                            <th class="px-4 py-2 text-center">Qty Terima</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-4 py-2">Genteng Beton</td>
                            <td class="px-4 py-2 text-center">500</td>
                            <td class="px-4 py-2 text-center">
                                <input type="number"
                                       value="500"
                                       class="w-24 text-center rounded border-gray-300">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <label class="text-sm font-medium">Catatan</label>
                <textarea rows="3"
                          class="w-full rounded border-gray-300"></textarea>
            </div>

            <div class="flex justify-end">
                <button class="px-6 py-2 bg-green-600 text-white rounded">
                    Konfirmasi Penerimaan
                </button>
            </div>

        </div>
    </div>
</x-app-layout>
