<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Purchase Order
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- Filter + Button --}}
                <div class="p-4 border-b bg-gray-50">
                    <div class="flex flex-wrap items-center justify-between gap-4">

                        {{-- Filter --}}
                        <div class="flex flex-wrap gap-4">
                            <input type="text"
                                   placeholder="Cari Nomor PO / Cabang"
                                   class="rounded-md border-gray-300 shadow-sm w-64">

                            <select class="rounded-md border-gray-300 shadow-sm w-40">
                                <option>Semua Status</option>
                                <option>Draft</option>
                                <option>Waiting Approval</option>
                                <option>Approved</option>
                                <option>Shipped</option>
                                <option>Completed</option>
                            </select>

                            <button class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                                Filter
                            </button>
                        </div>

                        {{-- Button Create --}}
                        <a href="{{ route('mitra.purchase-orders.create') }}"
                           class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            + Buat Purchase Order
                        </a>
                    </div>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm">Nomor PO</th>
                                <th class="px-4 py-3 text-left text-sm">Tanggal</th>
                                <th class="px-4 py-3 text-left text-sm">Cabang</th>
                                <th class="px-4 py-3 text-right text-sm">Total</th>
                                <th class="px-4 py-3 text-center text-sm">Status</th>
                                <th class="px-4 py-3 text-center text-sm">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">

                            {{-- Draft --}}
                            <tr>
                                <td class="px-4 py-3 font-medium">PO/HO1/000001</td>
                                <td class="px-4 py-3">22-12-2025</td>
                                <td class="px-4 py-3">SBU Kalimalang</td>
                                <td class="px-4 py-3 text-right">Rp 1.120.000</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">
                                        Waiting Approval
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="{{ route('mitra.purchase-orders.show') }}"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>

                            {{-- Waiting Approval --}}
                            {{-- <tr>
                                <td class="px-4 py-3 font-medium">PO-0002</td>
                                <td class="px-4 py-3">21-09-2025</td>
                                <td class="px-4 py-3">Cabang Bandung</td>
                                <td class="px-4 py-3 text-right">Rp 5.800.000</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">
                                        Waiting Approval
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="{{ route('mitra.purchase-orders.show') }}"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                    <a href="{{ route('mitra.purchase-orders.approval') }}"
                                       class="text-green-600 hover:underline">
                                        Approval
                                    </a>
                                </td>
                            </tr> --}}

                            {{-- Approved --}}
                            {{-- <tr>
                                <td class="px-4 py-3 font-medium">PO-0003</td>
                                <td class="px-4 py-3">22-09-2025</td>
                                <td class="px-4 py-3">Cabang Surabaya</td>
                                <td class="px-4 py-3 text-right">Rp 9.200.000</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">
                                        Approved
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('mitra.purchase-orders.show') }}"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr> --}}

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-4 border-t bg-gray-50 flex justify-end">
                    <div class="flex space-x-2">
                        <button class="px-3 py-1 border rounded">Prev</button>
                        <button class="px-3 py-1 border rounded bg-blue-600 text-white">1</button>
                        <button class="px-3 py-1 border rounded">Next</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
