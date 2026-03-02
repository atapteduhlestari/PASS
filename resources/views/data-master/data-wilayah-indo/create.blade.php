<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Wilayah
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('admin.wilayah.store') }}" method="POST">
                    @csrf

                    {{-- ID --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">ID</label>
                        <input type="text"
                               name="id"
                               class="w-full border rounded px-3 py-2 text-sm"
                               value="{{ old('id') }}"
                               required>
                        @error('id')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NAMA --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Nama</label>
                        <input type="text"
                               name="nama"
                               class="w-full border rounded px-3 py-2 text-sm"
                               value="{{ old('nama') }}"
                               required>
                        @error('nama')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TIPE --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Tipe</label>
                        <select name="tipe"
                                id="tipe"
                                onchange="handleTipeChange()"
                                class="w-full border rounded px-3 py-2 text-sm"
                                required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="provinsi">Provinsi</option>
                            <option value="kabkota">Kabupaten/Kota</option>
                            <option value="kecamatan">Kecamatan</option>
                        </select>
                    </div>

                    {{-- JENIS --}}
                    <div class="mb-4 hidden" id="jenisWrapper">
                        <label class="block text-sm font-medium mb-1">Jenis</label>
                        <select name="jenis"
                                class="w-full border rounded px-3 py-2 text-sm">
                            <option value="">-- Pilih Jenis --</option>
                            <option value="kabupaten">Kabupaten</option>
                            <option value="kota">Kota</option>
                        </select>
                    </div>

                    {{-- PARENT --}}
                    <div class="mb-6 hidden" id="parentWrapper">
                        <label class="block text-sm font-medium mb-1">Parent</label>
                        <select name="parent_id"
                                class="w-full border rounded px-3 py-2 text-sm">
                            <option value="">-- Pilih Parent --</option>
                            @foreach($allWilayah as $w)
                                <option value="{{ $w->id }}">
                                    {{ $w->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('admin.wilayah.index') }}"
                           class="px-4 py-2 text-sm border rounded">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-4 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

<script>
function handleTipeChange() {
    const tipe = document.getElementById('tipe').value;

    document.getElementById('parentWrapper').classList.add('hidden');
    document.getElementById('jenisWrapper').classList.add('hidden');

    if (tipe === 'kabkota') {
        document.getElementById('parentWrapper').classList.remove('hidden');
        document.getElementById('jenisWrapper').classList.remove('hidden');
    }

    if (tipe === 'kecamatan') {
        document.getElementById('parentWrapper').classList.remove('hidden');
    }
}
</script>

</x-app-layout>