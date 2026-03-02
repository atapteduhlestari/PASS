<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Wilayah
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('admin.wilayah.update', $wilayah->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- ID (READONLY) --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">ID</label>
                        <input type="text"
                               value="{{ $wilayah->id }}"
                               class="w-full border rounded px-3 py-2 text-sm bg-gray-100"
                               disabled>
                    </div>

                    {{-- NAMA --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Nama</label>
                        <input type="text"
                               name="nama"
                               value="{{ old('nama', $wilayah->nama) }}"
                               class="w-full border rounded px-3 py-2 text-sm"
                               required>
                    </div>

                    {{-- TIPE (READONLY) --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Tipe</label>
                        <input type="text"
                               value="{{ ucfirst($wilayah->tipe) }}"
                               class="w-full border rounded px-3 py-2 text-sm bg-gray-100"
                               disabled>
                    </div>

                    {{-- JENIS --}}
                    @if($wilayah->tipe === 'kabkota')
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">Jenis</label>
                            <select name="jenis"
                                    class="w-full border rounded px-3 py-2 text-sm">
                                <option value="kabupaten"
                                    {{ $wilayah->jenis === 'kabupaten' ? 'selected' : '' }}>
                                    Kabupaten
                                </option>
                                <option value="kota"
                                    {{ $wilayah->jenis === 'kota' ? 'selected' : '' }}>
                                    Kota
                                </option>
                            </select>
                        </div>
                    @endif

                    {{-- PARENT --}}
                    @if($wilayah->tipe !== 'provinsi')
                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-1">Parent</label>
                            <select name="parent_id"
                                    class="w-full border rounded px-3 py-2 text-sm">
                                @foreach($allWilayah as $w)
                                    <option value="{{ $w->id }}"
                                        {{ $wilayah->parent_id == $w->id ? 'selected' : '' }}>
                                        {{ $w->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.wilayah.index') }}"
                           class="px-4 py-2 text-sm border rounded">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-4 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                            Update
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>