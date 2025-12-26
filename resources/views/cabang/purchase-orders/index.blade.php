<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">PO Masuk Cabang</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg overflow-hidden">

                <table class="w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left">Nomor PO</th>
                            <th class="px-4 py-3 text-left">Partner</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        {{-- SUBMITTED --}}
                        <tr class="border-t bg-yellow-50">
                            <td class="px-4 py-3 font-medium">PO-MTR-0002</td>
                            <td class="px-4 py-3">PT Partner A</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">
                                    Submitted
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('cabang.purchase-orders.approval') }}"
                                   class="text-blue-600 hover:underline">
                                    Proses
                                </a>
                            </td>
                        </tr>

                        {{-- SHIPPED --}}
                        <tr class="border-t">
                            <td class="px-4 py-3 font-medium">PO-MTR-0003</td>
                            <td class="px-4 py-3">PT Sinar Konstruksi</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 text-xs rounded bg-indigo-100 text-indigo-800">
                                    Shipped
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('cabang.purchase-orders.receive') }}"
                                   class="text-green-600 hover:underline">
                                    Terima Barang
                                </a>
                            </td>
                        </tr>

                        {{-- REJECTED --}}
                        <tr class="border-t">
                            <td class="px-4 py-3 font-medium">PO-MTR-0004</td>
                            <td class="px-4 py-3">CV Partner A</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">
                                    Rejected
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="text-gray-400 text-sm">Tidak ada aksi</span>
                            </td>
                        </tr>

                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
