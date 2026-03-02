<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Kabupaten / Kota
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                {{-- Toolbar tabel --}}
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-4">
                    <div class="text-sm text-gray-600">
                        Total Data: <strong>{{ $kabupaten->total() }}</strong>
                    </div>

                    <div class="flex items-center gap-3">
                        {{-- Per Page --}}
                        <form method="GET">
                            <select name="per_page"
                                    onchange="this.form.submit()"
                                    class="border rounded px-2 py-1 text-sm">
                                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </form>

                        <a href="{{ route('admin.kabupaten.create') }}"
                           class="px-3 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                            + Tambah Kabupaten
                        </a>
                    </div>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-4 py-3 text-left w-16">ID</th>
                                <th class="px-4 py-3 text-left">Provinsi</th>
                                <th class="px-4 py-3 text-left">Nama Kabupaten</th>
                                <th class="px-4 py-3 text-center w-40">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse ($kabupaten as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        {{ $item->id }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->parent?->nama ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3 font-medium">
                                        {{ $item->nama_lengkap }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.kabupaten.edit', $item->id) }}"
                                               class="px-3 py-1 text-xs bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.kabupaten.delete', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus data?')">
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
                                    <td colspan="4"
                                        class="px-4 py-6 text-center text-gray-500">
                                        Data kosong
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $kabupaten->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
