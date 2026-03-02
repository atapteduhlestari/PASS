<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data SBU Koordinator
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6 space-y-6">

                {{-- ACTION --}}
                <div class="flex justify-end">
                    <a href="{{ route('sbu.create') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                        + Tambah SBU
                    </a>
                </div>

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-300 rounded">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border p-2 text-center w-16">No</th>
                                <th class="border p-2 text-left">Nama SBU</th>
                                <th class="border p-2 text-center w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sbus as $index => $sbu)
                                <tr class="hover:bg-gray-50">
                                    <td class="border p-2 text-center">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="border p-2">
                                        {{ $sbu }}
                                    </td>
                                    <td class="border p-2 text-center">
                                        @if ($sbu === 'KALIMALANG')
                                            <a href="{{ route('sbu.show', 'kalimalang') }}"
                                                class="text-blue-600 hover:underline">
                                                Detail
                                            </a>
                                        @else
                                            <span class="text-gray-400 text-sm">
                                                Tidak tersedia
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
