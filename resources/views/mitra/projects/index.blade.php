<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Master Proyek') }}
            </h2>

            <div class="flex items-center">
                <x-user-dropdown />
            </div>
        </div>
    </x-slot>

    <div class="py-3 px-2">
        <div class="bg-white shadow rounded-lg p-6 max-w-1xl mx-auto">

            {{-- Flash Message --}}
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Info Partner --}}
            {{-- <div class="mb-4 p-4 bg-gray-50 rounded-md border">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Nama Partner</p>
                        <p class="font-semibold">{{ $partner->nama_perusahaan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">SBU Koordinator</p>
                        <p class="font-semibold">{{ $partner->sbuKoordinator->nama_sbu }}</p>
                    </div>
                </div>
            </div> --}}

            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Daftar Proyek</h3>
                <a href="{{ route('mitra.projects.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-md">
                    + Tambah Proyek
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 rounded-lg">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">#</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Nama Proyek</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Klien</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Kategori</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Tipe</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Email</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">No. HP</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $key => $project)
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $key + 1 }}</td>
                                <td class="px-4 py-2">{{ $project->project_name }}</td>
                                <td class="px-4 py-2">{{ $project->client_name }}</td>
                                <td class="px-4 py-2">{{ $project->category }}</td>
                                <td class="px-4 py-2">{{ $project->type }}</td>
                                <td class="px-4 py-2">{{ $project->email }}</td>
                                <td class="px-4 py-2">{{ $project->phone }}</td>
                                <td class="px-4 py-2">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('mitra.projects.show', $project->id) }}"
                                           class="px-3 py-1 bg-green-600 text-white rounded-md text-sm">
                                            Detail
                                        </a>

                                        <a href="{{ route('mitra.projects.edit', $project->id) }}"
                                           class="px-3 py-1 bg-yellow-500 text-white rounded-md text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('mitra.projects.destroy', $project->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 bg-red-600 text-white rounded-md text-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-gray-500">
                                    Belum ada data proyek.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
