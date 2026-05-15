@csrf

<div class="mb-4">
    <label class="block text-sm font-medium">Type Doc</label>

    <select name="type_doc" class="w-full border rounded p-2">
        <option value="">-- pilih --</option>

        @foreach($typeDoc as $item)
            <option value="{{ $item }}"
                {{ old('type_doc', $masterTypeDoc->type_doc ?? '') == $item ? 'selected' : '' }}>
                {{ $item }}
            </option>
        @endforeach

    </select>
</div>


<div class="mb-4">
    <label class="block text-sm font-medium">Type Transaksi</label>

    <select name="type_transaksi" class="w-full border rounded p-2">
        <option value="">-- pilih --</option>

        @foreach($typeTransaksi as $item)
            <option value="{{ $item }}"
                {{ old('type_transaksi', $masterTypeDoc->type_transaksi ?? '') == $item ? 'selected' : '' }}>
                {{ $item }}
            </option>
        @endforeach

    </select>
</div>


<div class="mb-4">
    <label class="block text-sm font-medium">Nama</label>

    <input type="text"
           name="nama"
           value="{{ old('nama', $masterTypeDoc->nama ?? '') }}"
           class="w-full border rounded p-2">
</div>


<div class="flex justify-end">
    <button class="bg-blue-500 text-white px-4 py-2 rounded">
        Simpan
    </button>
</div>