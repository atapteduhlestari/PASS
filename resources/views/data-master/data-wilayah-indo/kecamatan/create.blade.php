<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Kecamatan</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6 space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium">Provinsi</label>
                        <select class="mt-1 w-full rounded border-gray-300">
                            <option>DKI Jakarta</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Kabupaten</label>
                        <select class="mt-1 w-full rounded border-gray-300">
                            <option>Jakarta Timur</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">ID Kecamatan</label>
                        <input type="text" value="317102"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Nama Kecamatan</label>
                        <input type="text" value="Duren Sawit"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>
                </div>

                <div class="flex justify-end gap-3 border-t pt-4">
                    <a href="{{ route('wilayah.kecamatan.index') }}"
                       class="px-4 py-2 bg-gray-200 rounded">
                        Kembali
                    </a>
                    <button class="px-6 py-2 bg-blue-600 text-white rounded">
                        Simpan
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
