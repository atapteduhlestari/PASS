<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Sales Order
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- Filter (Dummy UI) --}}
                <div class="p-4 border-b bg-gray-50">
                    <div class="flex flex-wrap items-center justify-between gap-4">

                        {{-- Filter kiri --}}
                        <div class="flex flex-wrap gap-4 w-full md:w-auto">
                            <input type="text"
                                placeholder="Cari Nomor SO / Customer"
                                class="rounded-md border-gray-300 shadow-sm w-full md:w-64">

                            <select class="rounded-md border-gray-300 shadow-sm w-full md:w-40">
                                <option>Semua Status</option>
                                <option>Draft</option>
                                <option>Confirmed</option>
                                <option>Fulfilled</option>
                                <option>Completed</option>
                            </select>

                            <button class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                                Filter
                            </button>
                        </div>

                        {{-- Button kanan --}}
                        <a href="{{ route('mitra.sales-orders.create') }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 whitespace-nowrap">
                            + Buat Sales Order
                        </a>
                    </div>
                </div>


                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">
                                    Nomor SO
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">
                                    Tanggal
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">
                                    Customer
                                </th>
                                <th class="px-4 py-3 text-right text-sm font-medium text-gray-700">
                                    Total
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

                            {{-- Row 1 --}}
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    SO-0001
                                </td>
                                <td class="px-4 py-3">
                                    15-09-2025
                                </td>
                                <td class="px-4 py-3">
                                    PT Maju Jaya
                                </td>
                                <td class="px-4 py-3 text-right">
                                    Rp 1.120.000
                                </td>
                                {{-- <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-gray-200 text-gray-800">
                                        Draft
                                    </span>
                                </td> --}}
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">
                                        Confirmed
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="{{ route('mitra.sales-orders.show', 'SO-0001') }}"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                    
                                    <a href="{{ route('mitra.sales-orders.print', 'SO-0001') }}"
                                        target="_blank"
                                        class="text-gray-600 hover:underline">
                                            Cetak
                                    </a>
                                </td>
                            </tr>

                            {{-- Row 2 --}}
                            {{-- <tr>
                                <td class="px-4 py-3 font-medium">
                                    SO-0002
                                </td>
                                <td class="px-4 py-3">
                                    16-09-2025
                                </td>
                                <td class="px-4 py-3">
                                    CV Sukses Abadi
                                </td>
                                <td class="px-4 py-3 text-right">
                                    Rp 3.500.000
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-800">
                                        Confirmed
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="#"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                    <a href="#"
                                       class="text-green-600 hover:underline">
                                        Buat PO
                                    </a>
                                </td>
                            </tr> --}}

                            {{-- Row 3 --}}
                            {{-- <tr>
                                <td class="px-4 py-3 font-medium">
                                    SO-0003
                                </td>
                                <td class="px-4 py-3">
                                    18-09-2025
                                </td>
                                <td class="px-4 py-3">
                                    Toko Berkah
                                </td>
                                <td class="px-4 py-3 text-right">
                                    Rp 850.000
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                        Completed
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="#"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr> --}}

                        </tbody>
                    </table>
                </div>

                {{-- Pagination Dummy --}}
                <div class="p-4 border-t bg-gray-50 flex justify-end">
                    <div class="flex space-x-2">
                        <button class="px-3 py-1 border rounded text-gray-600 hover:bg-gray-100">
                            Prev
                        </button>
                        <button class="px-3 py-1 border rounded bg-blue-600 text-white">
                            1
                        </button>
                        <button class="px-3 py-1 border rounded text-gray-600 hover:bg-gray-100">
                            2
                        </button>
                        <button class="px-3 py-1 border rounded text-gray-600 hover:bg-gray-100">
                            Next
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
