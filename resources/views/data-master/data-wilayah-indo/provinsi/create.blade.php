<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Tambah Provinsi</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto px-6">
            <div class="bg-white shadow rounded p-6 space-y-6">

                <div>
                    <label class="text-sm font-medium">ID Provinsi</label>
                    <input type="text" value="31"
                           class="mt-1 w-full rounded border bg-gray-100" readonly>
                </div>

                <div>
                    <label class="text-sm font-medium">Nama Provinsi</label>
                    <input type="text" value="DKI Jakarta"
                           class="mt-1 w-full rounded border">
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <a href="{{ route('wilayah.provinsi.index') }}"
                       class="px-4 py-2 bg-gray-200 rounded">Kembali</a>
                    <button class="px-6 py-2 bg-blue-600 text-white rounded">
                        Simpan
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
