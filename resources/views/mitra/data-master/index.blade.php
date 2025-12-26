<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Master Partner
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                {{-- Table Header --}}
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <p class="text-sm text-gray-600">
                            Daftar Partner Terdaftar
                        </p>
                    </div>

                    <a href="{{ route('mitra.data-master.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                        + Tambah Partner
                    </a>
                </div>

                {{-- Table --}}
                <table class="min-w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Nama Partner</th>
                            <th class="px-4 py-2 text-left">Jenis</th>
                            <th class="px-4 py-2 text-left">PIC</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t">
                            <td class="px-4 py-2">0221</td>
                            <td class="px-4 py-2 font-medium">PT. Partner A</td>
                            <td class="px-4 py-2">Distributor</td>
                            <td class="px-4 py-2">Pak Sammy</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 text-sm rounded bg-green-100 text-green-700">
                                    Aktif
                                </span>
                            </td>
                            <td class="px-4 py-2 text-center space-x-2">
                                <a href="{{ route('mitra.data-master.show') }}"
                                   class="text-blue-600 hover:underline">
                                    Detail
                                </a>
                                <a href="{{ route('mitra.data-master.edit') }}"
                                   class="text-indigo-600 hover:underline">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
