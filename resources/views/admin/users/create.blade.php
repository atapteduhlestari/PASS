<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah User
        </h2>
    </x-slot>

    <div class="py-2 px-3">
        <div class="bg-white shadow rounded-lg p-6 max-w-6xl mx-auto">

            {{-- FORM HEADER --}}
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-700">
                    Form Tambah User
                </h3>
                <p class="text-sm text-gray-500">
                    Lengkapi data user baru di bawah ini
                </p>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                @csrf

                {{-- NAMA --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nama
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                           placeholder="Nama lengkap" required>
                    @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- EMAIL --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                           placeholder="email@example.com" required>
                    @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- PASSWORD --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Password
                        </label>
                        <input type="password" name="password"
                               class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                               required>
                        @error('password')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Ulangi Password
                        </label>
                        <input type="password" name="password_confirmation"
                               class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                               required>
                    </div>
                </div>

                {{-- ROLE --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Role
                    </label>
                    <select name="role" id="roleSelect"
                            class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                            required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin_pusat" {{ old('role') == 'admin_pusat' ? 'selected' : '' }}>Admin Pusat</option>
                        <option value="sbu_koordinator" {{ old('role') == 'sbu_koordinator' ? 'selected' : '' }}>SBU Koordinator</option>
                        <option value="partner" {{ old('role') == 'partner' ? 'selected' : '' }}>Partner</option>
                    </select>
                    @error('role')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>


                {{-- SBU / PARTNER (PAKAI FIELD sbu_id) --}}
                <div id="sbuDiv" class="{{ !in_array(old('role'), ['sbu_koordinator','partner']) ? 'hidden' : '' }}">

                    <label class="block text-sm font-medium text-gray-700 mb-1" id="sbuLabel">
                        Pilih SBU
                    </label>

                    <select name="sbu_id" id="sbuSelect"
                            class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih --</option>

                        {{-- List SBU --}}
                        @foreach($sbus as $sbu)
                            <option value="{{ $sbu->id }}" 
                                    data-type="sbu"
                                    {{ old('sbu_id') == $sbu->id ? 'selected' : '' }}>
                                {{ $sbu->nama_sbu }}
                            </option>
                        @endforeach

                        {{-- List Partner --}}
                        @foreach($partners as $partner)
                            <option value="{{ $partner->id }}"
                                    data-type="partner"
                                    {{ old('sbu_id') == $partner->id ? 'selected' : '' }}>
                                {{ $partner->nama_perusahaan }} - {{ $partner->nama_pic }}
                            </option>
                        @endforeach
                    </select>

                    @error('sbu_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>


                {{-- ACTION --}}
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.users.index') }}"
                       class="px-4 py-2 rounded border text-gray-700 hover:bg-gray-100">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                        Simpan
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

    roleSelect.addEventListener('change', function () {
        const role = this.value;

        if (role === 'sbu_koordinator' || role === 'partner') {
            sbuDiv.classList.remove('hidden');

            if (role === 'sbu_koordinator') {
                sbuLabel.textContent = "Pilih SBU";
                filterOptions('sbu');
            } else {
                sbuLabel.textContent = "Pilih Partner";
                filterOptions('partner');
            }

        } else {
            sbuDiv.classList.add('hidden');
            sbuSelect.value = '';
        }
    });

    function filterOptions(type) {
        Array.from(sbuSelect.options).forEach(option => {
            if (!option.value) return;

            if (option.dataset.type === type) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });

        sbuSelect.value = '';
    }
    </script>

</x-app-layout>
