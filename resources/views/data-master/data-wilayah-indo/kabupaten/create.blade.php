<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Kabupaten / Kota
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('kabupaten.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block">ID Kabupaten</label>
                    <input type="number" name="id" class="w-full border rounded p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block">Provinsi</label>
                    <select name="parent_id" class="w-full border rounded p-2" required>
                        <option value="">-- Pilih Provinsi --</option>
                        @foreach ($provinsi as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block">Nama Kabupaten</label>
                    <input type="text" name="nama" class="w-full border rounded p-2" required>
                </div>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
