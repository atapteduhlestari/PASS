<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Kabupaten</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6 space-y-6">

                <div>
                    <label class="text-sm font-medium">Provinsi</label>
                    <select class="mt-1 w-full rounded border-gray-300">
                        <option>DKI Jakarta</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium">ID Kabupaten</label>
                        <input type="text" value="3171"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Nama Kabupaten</label>
                        <input type="text" value="Jakarta Timur"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>
                </div>

                <div class="flex justify-end gap-3 border-t pt-4">
                    <a href="{{ route('wilayah.kabupaten.index') }}"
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
