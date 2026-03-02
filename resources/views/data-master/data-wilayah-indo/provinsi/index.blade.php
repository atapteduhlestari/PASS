<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Provinsi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6">

                {{-- Toolbar tabel --}}
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-4">
                    <div class="text-sm text-gray-600">
                        Total Data: <strong>{{ $provinsi->count() }}</strong>
                    </div>

                    <div class="flex gap-2">
                        <form action="{{ route('admin.wilayah.import.process') }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="flex items-center gap-2">
                            @csrf
                            <input type="file"
                                   name="file"
                                   accept=".xlsx,.xls"
                                   required
                                   class="text-sm border rounded px-2 py-1">

                            <button type="submit"
                                    class="px-3 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                Import Excel
                            </button>
                        </form>

                        <a href="{{ route('admin.provinsi.create') }}"
                           class="px-3 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                            + Tambah Provinsi
                        </a>
                    </div>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-4 py-3 text-left w-16">ID</th>
                                <th class="px-4 py-3 text-left">Nama Provinsi</th>
                                <th class="px-4 py-3 text-center w-40">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse ($provinsi as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        {{ $item->id }}
                                    </td>

                                    <td class="px-4 py-3 font-medium">
                                        {{ $item->nama }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.provinsi.edit', $item->id) }}"
                                               class="px-3 py-1 text-xs bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.provinsi.delete', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin hapus provinsi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3"
                                        class="px-4 py-6 text-center text-gray-500">
                                        Data belum tersedia
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
