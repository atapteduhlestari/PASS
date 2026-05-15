<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit User - {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-2 px-3">
        <div class="bg-white shadow rounded-lg p-6 max-w-6xl mx-auto">

            <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- NAMA --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                           class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                           required>
                    @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- EMAIL --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                           required>
                    @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- PASSWORD --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password"
                               class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password</p>
                        @error('password')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ulangi Password</label>
                        <input type="password" name="password_confirmation"
                               class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>

                {{-- ROLE --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                    <select name="role" id="roleSelect"
                            class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin_proyek" {{ old('role', $user->role) == 'admin_proyek' ? 'selected' : '' }}>Admin Proyek</option>
                        <option value="admin_pusat" {{ old('role', $user->role) == 'admin_pusat' ? 'selected' : '' }}>Admin Pusat</option>
                        <option value="sbu_koordinator" {{ old('role', $user->role) == 'sbu_koordinator' ? 'selected' : '' }}>SBU Koordinator</option>
                        <option value="partner" {{ old('role', $user->role) == 'partner' ? 'selected' : '' }}>Partner</option>
                    </select>
                    @error('role')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>


                {{-- SBU / PARTNER (PAKAI FIELD sbu_id) --}}
                <div id="sbuDiv"
                    class="{{ !in_array(old('role', $user->role), ['sbu_koordinator','partner']) ? 'hidden' : '' }}">

                    <label class="block text-sm font-medium text-gray-700 mb-1" id="sbuLabel">
                        {{ old('role', $user->role) === 'partner' ? 'Pilih Partner' : 'Pilih SBU' }}
                    </label>

                    <select name="sbu_id" id="sbuSelect"
                            class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                        <option value="">-- Pilih --</option>

                        {{-- List SBU --}}
                        @foreach($sbus as $sbu)
                            <option value="{{ $sbu->id }}"
                                    data-type="sbu"
                                    {{ old('sbu_id', $user->sbu_id) == $sbu->id ? 'selected' : '' }}>
                                {{ $sbu->nama_sbu }}
                            </option>
                        @endforeach

                        {{-- List Partner --}}
                        @foreach($partners as $partner)
                            <option value="{{ $partner->id }}"
                                    data-type="partner"
                                    {{ old('sbu_id', $user->sbu_id) == $partner->id ? 'selected' : '' }}>
                                {{ $partner->nama_perusahaan }} - {{ $partner->nama_pic }}
                            </option>
                        @endforeach
                    </select>

                    @error('sbu_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>


                {{-- ACTION --}}
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.users.index') }}"
                       class="px-4 py-2 rounded border text-gray-700 hover:bg-gray-100">Batal</a>

                    <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                        Update
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- SCRIPT TOGGLE SBU --}}
<script>
const roleSelect = document.getElementById('roleSelect');
const sbuDiv = document.getElementById('sbuDiv');
const sbuLabel = document.getElementById('sbuLabel');
const sbuSelect = document.getElementById('sbuSelect');

function filterOptions(type, keepSelected = false) {
    const currentValue = sbuSelect.value; // simpan nilai yang sudah dipilih

    Array.from(sbuSelect.options).forEach(option => {
        if (!option.value) return;

        if (option.dataset.type === type) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });

    // JANGAN reset value kalau kita ingin mempertahankan pilihan lama
    if (!keepSelected) {
        sbuSelect.value = '';
    } else {
        sbuSelect.value = currentValue;
    }
}

roleSelect.addEventListener('change', function () {
    const role = this.value;

    if (role === 'sbu_koordinator' || role === 'partner') {
        sbuDiv.classList.remove('hidden');

        if (role === 'sbu_koordinator') {
            sbuLabel.textContent = "Pilih SBU";
            filterOptions('sbu', false);
        } else {
            sbuLabel.textContent = "Pilih Partner";
            filterOptions('partner', false);
        }

    } else {
        sbuDiv.classList.add('hidden');
        sbuSelect.value = '';
    }
});

// ✅ PENTING: SET FILTER SAAT HALAMAN DIMUAT TANPA MENGHILANGKAN PILIHAN LAMA
document.addEventListener('DOMContentLoaded', function () {
    const currentRole = roleSelect.value;

    if (currentRole === 'sbu_koordinator') {
        filterOptions('sbu', true);   // <-- JAGA nilai lama
    } else if (currentRole === 'partner') {
        filterOptions('partner', true); // <-- JAGA nilai lama
    }
});
</script>


</x-app-layout>
