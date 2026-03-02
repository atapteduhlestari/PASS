<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Kecamatan
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow sm:rounded-lg p-6">

                <form method="POST" action="{{ route('admin.kecamatan.store') }}">
                    @csrf

                    {{-- KODE --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Kode Kecamatan</label>
                        <input type="text" name="id"
                               class="w-full border rounded px-3 py-2"
                               required>
                    </div>

                    {{-- KABUPATEN --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">
                            Kabupaten / Kota
                        </label>
                        <select name="parent_id"
                                class="w-full border rounded px-3 py-2"
                                required>
                            <option value="">-- Pilih --</option>
                            @foreach($kabupaten as $item)
                                <option value="{{ $item->id }}">
                                    {{ ucfirst($item->jenis).' '.$item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- NAMA --}}
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">
                            Nama Kecamatan
                        </label>
                        <input type="text" name="nama"
                               class="w-full border rounded px-3 py-2"
                               required>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('admin.kecamatan.index') }}"
                           class="mr-3 px-4 py-2 bg-gray-400 text-white rounded">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
