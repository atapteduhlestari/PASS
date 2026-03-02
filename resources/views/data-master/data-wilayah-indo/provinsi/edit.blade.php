<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Provinsi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('provinsi.update', $provinsi->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">
                            ID Provinsi
                        </label>
                        <input type="text"
                               value="{{ $provinsi->id }}"
                               class="w-full rounded border-gray-300 bg-gray-100"
                               disabled>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">
                            Nama Provinsi
                        </label>
                        <input type="text"
                               name="nama"
                               value="{{ $provinsi->nama }}"
                               class="w-full rounded border-gray-300"
                               required>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('provinsi.index') }}"
                           class="px-4 py-2 bg-gray-300 rounded">
                            Batal
                        </a>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded">
                            Update
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
