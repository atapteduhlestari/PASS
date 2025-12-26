<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Kelurahan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6 space-y-4"
                 x-data="{ openDetail:false }">

                {{-- TOOLBAR TABLE --}}
                <div class="flex justify-end">
                    <a href="{{ route('wilayah.kelurahan.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Tambah Kelurahan
                    </a>
                </div>

                {{-- TABLE --}}
                <table class="w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Provinsi</th>
                            <th class="px-4 py-2">Kabupaten</th>
                            <th class="px-4 py-2">Kecamatan</th>
                            <th class="px-4 py-2">Kelurahan</th>
                            <th class="px-4 py-2">Kode Pos</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t">
                            <td class="px-4 py-2">31.01.01.2001</td>
                            <td class="px-4 py-2">DKI Jakarta</td>
                            <td class="px-4 py-2">Jakarta Timur</td>
                            <td class="px-4 py-2">Duren Sawit</td>
                            <td class="px-4 py-2 font-medium">Pondok Kelapa</td>
                            <td class="px-4 py-2">13450</td>
                            <td class="px-4 py-2 text-center space-x-3">
                                <button @click="openDetail=true"
                                        class="text-blue-600 hover:underline">
                                    Detail
                                </button>
                                <a href="{{ route('wilayah.kelurahan.edit') }}"
                                   class="text-yellow-600 hover:underline">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>

                {{-- MODAL DETAIL --}}
                <div x-show="openDetail"
                     x-transition
                     class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">

                    <div class="bg-white w-full max-w-md rounded-lg p-6">
                        <h3 class="font-semibold text-lg mb-4">
                            Detail Kelurahan
                        </h3>

                        <div class="space-y-2 text-sm">
                            <p><strong>ID:</strong> 31.01.01.2001</p>
                            <p><strong>Provinsi:</strong> DKI Jakarta</p>
                            <p><strong>Kabupaten:</strong> Jakarta Timur</p>
                            <p><strong>Kecamatan:</strong> Duren Sawit</p>
                            <p><strong>Kelurahan:</strong> Pondok Kelapa</p>
                            <p><strong>Kode Pos:</strong> 13450</p>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button @click="openDetail=false"
                                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
