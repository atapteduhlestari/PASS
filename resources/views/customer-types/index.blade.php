<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Customer Types
            </h2>
        </div>
    </x-slot>

    <div class="py-8 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            @if (session('success'))
                <div class="mb-4 text-green-600 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- TOOLBAR ATAS TABEL --}}
            <div class="mb-4 flex justify-end">
                <a href="{{ route('admin.customer-types.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white
                          px-4 py-2 rounded-lg text-sm font-medium">
                    + Tambah Customer Type
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-600 uppercase">
                                ID
                            </th>

                            <th class="px-4 py-3 text-left font-medium text-gray-600 uppercase">
                                Kategori
                            </th>

                            <th class="px-4 py-3 text-left font-medium text-gray-600 uppercase">
                                Nama
                            </th>

                            <th class="px-4 py-3 text-left font-medium text-gray-600 uppercase">
                                Deskripsi
                            </th>

                            <th class="px-4 py-3 text-left font-medium text-gray-600 uppercase">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse ($customerTypes as $type)
                            <tr>
                                <td class="px-4 py-2 text-gray-500 font-mono">
                                    {{ $type->id }}
                                </td>

                                <td class="px-4 py-2 font-medium">
                                    {{ $type->category }}
                                </td>

                                <td class="px-4 py-2">
                                    {{ $type->name }}
                                </td>

                                <td class="px-4 py-2 text-gray-600">
                                    {{ $type->description ?? '-' }}
                                </td>

                                {{-- AKSI --}}
                                <td class="px-4 py-2">
                                    <div class="flex items-center gap-3">
                                        <!-- Detail -->
                                        <a href="{{ route('admin.customer-types.show', $type) }}"
                                           class="text-blue-600 hover:text-blue-800"
                                           title="Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M2.458 12C3.732 7.943 7.523 5 12 5
                                                         c4.478 0 8.268 2.943 9.542 7
                                                         -1.274 4.057-5.064 7-9.542 7
                                                         -4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('admin.customer-types.edit', $type) }}"
                                           class="text-yellow-600 hover:text-yellow-800"
                                           title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11
                                                         a2 2 0 002 2h11
                                                         a2 2 0 002-2v-5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M18.586 2.586a2 2 0 112.828 2.828L11 15
                                                         l-4 1 1-4 10.586-10.414z"/>
                                            </svg>
                                        </a>

                                        <!-- Hapus -->
                                        <form action="{{ route('admin.customer-types.destroy', $type) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus data?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-800"
                                                    title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M19 7l-.867 12.142
                                                             A2 2 0 0116.138 21H7.862
                                                             a2 2 0 01-1.995-1.858L5 7"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M10 11v6M14 11v6M9 7h6
                                                             m2 0h-10l1-2h8l1 2z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="px-4 py-4 text-center text-gray-500">
                                    Belum ada data Customer Type.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $customerTypes->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
