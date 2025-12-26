<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Pengiriman Barang</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6 space-y-6">

            <div class="bg-white shadow rounded-lg p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="text-sm">Tanggal Kirim</label>
                    <input type="date" class="w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="text-sm">Surat Jalan</label>
                    <input type="text" class="w-full rounded border-gray-300">
                </div>

                <div>
                    <label class="text-sm">Kurir</label>
                    <input type="text" class="w-full rounded border-gray-300">
                </div>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('cabang.purchase-orders.receive') }}"
                   class="px-6 py-2 bg-indigo-600 text-white rounded">
                    Kirim Barang
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
