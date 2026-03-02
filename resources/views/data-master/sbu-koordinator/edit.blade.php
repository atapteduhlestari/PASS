<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Edit SBU Koordinator
    </h2>
</x-slot>

<div class="py-3 px-4">
<div class="bg-white shadow rounded-lg p-6 w-full max-w-2xl mx-auto">

    {{-- GLOBAL ERROR --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="form-sbu"
          method="POST"
          action="{{ route('admin.sbu.update', $sbu->id) }}"
          class="space-y-4">
        @csrf
        @method('PUT')

        {{-- NAMA SBU --}}
        <div>
            <label class="font-medium">Nama SBU *</label>
            <input name="nama_sbu"
                   required
                   value="{{ old('nama_sbu', $sbu->nama_sbu) }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- PENANGGUNG JAWAB --}}
        <div>
            <label class="font-medium">Nama Penanggung Jawab *</label>
            <input name="penanggung_jawab"
                   required
                   value="{{ old('penanggung_jawab', $sbu->penanggung_jawab) }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- EMAIL --}}
        <div>
            <label class="font-medium">Email</label>
            <input name="email"
                   type="email"
                   value="{{ old('email', $sbu->email) }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- TELP --}}
        <div>
            <label class="font-medium">No. Telp</label>
            <input name="telp"
                   value="{{ old('telp', $sbu->telp) }}"
                   class="w-full border px-3 py-2 rounded">
        </div>

        {{-- ALAMAT --}}
        <div>
            <label class="font-medium">Alamat</label>
            <textarea name="alamat"
                      rows="3"
                      class="w-full border px-3 py-2 rounded">{{ old('alamat', $sbu->alamat) }}</textarea>
        </div>

        {{-- PROVINSI --}}
        <div>
            <label class="block font-medium mb-1">
                Provinsi <span class="text-red-500">*</span>
            </label>

            <div id="provinsi-wrapper" class="space-y-3">

                @foreach ($sbu->wilayah as $item)
                    <div class="provinsi-item">
                        <select name="provinsi_id[]"
                                class="provinsi-select w-full border rounded px-3 py-2">
                            <option value="">-- Pilih Provinsi --</option>
                            @foreach ($provinsi as $p)
                                <option value="{{ $p->id }}"
                                    @selected($p->id == $item->provinsi_id)>
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>

                        <p class="provinsi-info text-xs text-gray-600 mt-1">
                            ID Provinsi:
                            <span class="font-semibold">
                                {{ $item->provinsi_id }}
                            </span>
                        </p>
                    </div>
                @endforeach

            </div>

            <button type="button"
                    id="add-provinsi"
                    class="mt-2 text-sm text-blue-600 hover:underline">
                + Tambah Provinsi
            </button>
        </div>

        {{-- ACTION --}}
        <div class="pt-6 flex gap-2">
            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                Update
            </button>

            <a href="{{ route('admin.sbu.index') }}"
               class="bg-gray-300 px-4 py-2 rounded">
                Batal
            </a>
        </div>
    </form>
</div>
</div>

{{-- SCRIPT --}}
<script>
const wrapper = document.getElementById('provinsi-wrapper');
const addBtn  = document.getElementById('add-provinsi');
const form    = document.getElementById('form-sbu');

const template = `
<div class="provinsi-item">
    <select name="provinsi_id[]"
            class="provinsi-select w-full border rounded px-3 py-2">
        <option value="">-- Pilih Provinsi --</option>
        @foreach ($provinsi as $p)
            <option value="{{ $p->id }}">{{ $p->nama }}</option>
        @endforeach
    </select>
    <p class="provinsi-info text-xs text-gray-600 mt-1 hidden">
        ID Provinsi: <span class="font-semibold"></span>
    </p>
</div>
`;

function refreshOptions() {
    const selects = document.querySelectorAll('.provinsi-select');
    const selected = Array.from(selects)
        .map(el => el.value)
        .filter(Boolean);

    selects.forEach(select => {
        Array.from(select.options).forEach(opt => {
            if (!opt.value) return;
            opt.disabled = selected.includes(opt.value) &&
                           opt.value !== select.value;
        });
    });
}

function bind(select) {
    select.addEventListener('change', () => {
        const info = select.closest('.provinsi-item')
            .querySelector('.provinsi-info');
        const span = info.querySelector('span');

        if (select.value) {
            span.textContent = select.value;
            info.classList.remove('hidden');
        } else {
            info.classList.add('hidden');
        }
        refreshOptions();
    });
}

// bind awal
document.querySelectorAll('.provinsi-select').forEach(bind);

// tambah provinsi
addBtn.addEventListener('click', () => {
    wrapper.insertAdjacentHTML('beforeend', template);
    const select = wrapper.lastElementChild.querySelector('.provinsi-select');
    bind(select);
    refreshOptions();
});

// submit cleanup
form.addEventListener('submit', () => {
    document.querySelectorAll('.provinsi-select').forEach(el => {
        if (!el.value) {
            el.closest('.provinsi-item').remove();
        }
    });
});

refreshOptions();
</script>
</x-app-layout>
