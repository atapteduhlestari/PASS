<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Kode --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Kode</label>
        <input type="text"
               name="kode"
               value="{{ old('kode', $masterKeanggotaan->kode ?? '') }}"
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">

        @error('kode')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Nama --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Nama</label>
        <input type="text"
               name="nama"
               value="{{ old('nama', $masterKeanggotaan->nama ?? '') }}"
               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">

        @error('nama')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Deskripsi --}}
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea name="deskripsi"
                  rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('deskripsi', $masterKeanggotaan->deskripsi ?? '') }}</textarea>
    </div>

    {{-- Status --}}
    <div>
        <label class="block text-sm font-medium text-gray-700">Status</label>
        <select name="is_active"
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <option value="1"
                {{ old('is_active', $masterKeanggotaan->is_active ?? 1) == 1 ? 'selected' : '' }}>
                Aktif
            </option>
            <option value="0"
                {{ old('is_active', $masterKeanggotaan->is_active ?? 1) == 0 ? 'selected' : '' }}>
                Nonaktif
            </option>
        </select>
    </div>

</div>