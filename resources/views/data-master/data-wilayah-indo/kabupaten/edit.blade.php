<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Kabupaten / Kota
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form method="POST"
                  action="{{ route('kabupaten.update', $kabupaten->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block">Provinsi</label>
                    <select name="parent_id" class="w-full border rounded p-2">
                        @foreach ($provinsi as $p)
                            <option value="{{ $p->id }}"
                                {{ $kabupaten->parent_id == $p->id ? 'selected' : '' }}>
                                {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block">Nama Kabupaten</label>
                    <input type="text" name="nama"
                           value="{{ $kabupaten->nama }}"
                           class="w-full border rounded p-2">
                </div>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Update
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
