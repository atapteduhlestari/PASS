<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Data Kecamatan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow sm:rounded-lg p-6">

                <div class="flex justify-between mb-4">
                    <a href="{{ route('admin.kecamatan.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Tambah Kecamatan
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border">Kode</th>
                                <th class="px-4 py-2 border">Nama</th>
                                <th class="px-4 py-2 border">Kabupaten / Kota</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kecamatan as $item)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $item->id }}</td>
                                    <td class="px-4 py-2 border">{{ $item->nama }}</td>
                                    <td class="px-4 py-2 border">
                                        {{ optional($item->parent)->jenis 
                                            ? ucfirst($item->parent->jenis).' '.$item->parent->nama 
                                            : optional($item->parent)->nama }}
                                    </td>
                                    <td class="px-4 py-2 border text-center">
                                        <a href="{{ route('admin.kecamatan.edit',$item->id) }}"
                                           class="text-blue-600 hover:underline">Edit</a>

                                        <form action="{{ route('admin.kecamatan.delete',$item->id) }}"
                                              method="POST"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Yakin hapus?')"
                                                    class="text-red-600 hover:underline ml-2">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $kecamatan->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
