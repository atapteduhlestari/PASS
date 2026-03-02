<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detail SBU Koordinator
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6 space-y-6">

                {{-- INFORMASI UTAMA --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl">

                    <div>
                        <p class="text-sm text-gray-500">Nama SBU Koordinator</p>
                        <p class="font-medium text-gray-900">
                            {{ $sbu['nama'] }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Direktur</p>
                        <p class="font-medium text-gray-900">
                            {{ $sbu['direktur'] }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium text-gray-900">
                            {{ $sbu['email'] }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500">Alamat</p>
                        <p class="font-medium text-gray-900">
                            {{ $sbu['alamat'] }}
                        </p>
                    </div>

                </div>

                {{-- DETAIL WILAYAH --}}
                <div>
                    <h3 class="font-semibold text-gray-800 mb-3">
                        Detail Provinsi & Kabupaten/Kota
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full border border-gray-300 rounded">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border p-2 text-left">No</th>
                                    <th class="border p-2 text-left">Provinsi</th>
                                    <th class="border p-2 text-left">Kabupaten / Kota</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sbu['wilayah'] as $provinsi => $kota)
                                    <tr>
                                        <td class="border p-2">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="border p-2 font-medium">
                                            {{ $provinsi }}
                                        </td>
                                        <td class="border p-2">
                                            {{ implode(', ', $kota) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ACTION --}}
                <div>
                    <a href="{{ route('sbu.index') }}"
                        class="inline-block bg-gray-300 px-4 py-2 rounded">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
