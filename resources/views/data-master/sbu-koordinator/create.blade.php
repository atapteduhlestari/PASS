<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah SBU Koordinator
            </h2>
        </div>
    </x-slot>

    <div class="py-8 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            <h1 class="text-xl font-bold mb-6">
                SBU KOORDINATOR - FORM
            </h1>

            {{-- GLOBAL ERROR --}}
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="form-sbu"
                  method="POST"
                  action="{{ route('admin.sbu.store') }}"
                  novalidate>
                @csrf

                {{-- ================= DATA SBU ================= --}}
                <div class="grid grid-cols-2 gap-6">

                    {{-- KOLOM KIRI --}}
                    <div class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium mb-1">
                            ID (otomatis)
                        </label>

                        <input type="text"
                            value="{{ $previewId }}"
                            readonly
                            class="w-full border border-gray-300 px-3 py-2 rounded
                                    bg-gray-100 text-gray-700 cursor-not-allowed">
                        
                        <p class="text-xs text-gray-500 mt-1">
                            * ID final ditentukan setelah data disimpan
                        </p>
                    </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Nama SBU *</label>
                            <input name="nama_sbu"
                                   value="{{ old('nama_sbu') }}"
                                   required
                                   class="w-full border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Penanggung Jawab *</label>
                            <input name="penanggung_jawab"
                                   value="{{ old('penanggung_jawab') }}"
                                   required
                                   class="w-full border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    {{-- KOLOM KANAN --}}
                    <div class="space-y-4">

                        <div>
                            <label class="block text-sm font-medium mb-1">Email</label>
                            <input name="email"
                                   type="email"
                                   value="{{ old('email') }}"
                                   class="w-full border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Telp</label>
                            <input name="telp"
                                   value="{{ old('telp') }}"
                                   class="w-full border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Alamat</label>
                            <textarea name="alamat"
                                      rows="5"
                                      class="w-full border border-gray-300 px-3 py-2 rounded focus:ring-2 focus:ring-blue-500">{{ old('alamat') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- ================= PROVINSI SECTION ================= --}}
                <div class="mt-8 border-t pt-6">

                    <h3 class="text-lg font-semibold mb-4 text-gray-700">
                        Wilayah / Provinsi
                    </h3>

                    <div class="bg-gray-50 border rounded-lg p-4">

                        <div id="provinsi-wrapper" class="space-y-2">
                            <div class="provinsi-item">
                                <select name="provinsi_id[]"
                                        class="provinsi-select w-full border border-gray-300 rounded px-3 py-2 text-sm">
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach ($provinsi as $p)
                                        <option value="{{ $p->id }}">
                                            {{ $p->id }} - {{ $p->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="button"
                                id="add-provinsi"
                                class="mt-3 bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded text-sm">
                            + Tambah Provinsi
                        </button>
                    </div>
                </div>

                {{-- ACTION --}}
                <div class="flex justify-end gap-3 mt-8">
                    <a href="{{ route('admin.sbu.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white
                            px-6 py-2 rounded">
                        Kembali
                    </a>

                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white
                                px-6 py-2 rounded">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

<script>
const wrapper = document.getElementById('provinsi-wrapper');
const addBtn  = document.getElementById('add-provinsi');
const form    = document.getElementById('form-sbu');

const template = wrapper.querySelector('.provinsi-item').outerHTML;

function refreshOptions() {
    const selects = document.querySelectorAll('.provinsi-select');
    const selectedValues = Array.from(selects)
        .map(el => el.value)
        .filter(Boolean);

    selects.forEach(select => {
        Array.from(select.options).forEach(option => {
            if (!option.value) return;
            option.disabled =
                selectedValues.includes(option.value) &&
                option.value !== select.value;
        });
    });
}

addBtn.addEventListener('click', () => {
    wrapper.insertAdjacentHTML('beforeend', template);
    wrapper.lastElementChild
        .querySelector('.provinsi-select')
        .addEventListener('change', refreshOptions);
    refreshOptions();
});

wrapper.querySelectorAll('.provinsi-select')
    .forEach(el => el.addEventListener('change', refreshOptions));

form.addEventListener('submit', e => {
    const filled = [...form.querySelectorAll('.provinsi-select')]
        .filter(el => el.value);

    if (!filled.length) {
        e.preventDefault();
        alert('Wajib memilih minimal 1 provinsi');
    }
});
</script>

</x-app-layout>
