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
                        <div class="relative">
                            <input type="password" 
                                   name="password"
                                   id="password_input"
                                   class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500 pr-10"
                                   required>
                            <button type="button"
                                    onclick="togglePassword()"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <svg id="password_eye_icon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Ulangi Password
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   name="password_confirmation"
                                   id="password_confirmation_input"
                                   class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500 pr-10"
                                   required>
                            <button type="button"
                                    onclick="togglePasswordConfirmation()"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <svg id="eye_open_confirmation" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="eye_closed_confirmation" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.977 9.977 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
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
                        <option value="admin_proyek" {{ old('role') == 'admin_proyek' ? 'selected' : '' }}>Admin Proyek</option>
                        <option value="sbu_koordinator" {{ old('role') == 'sbu_koordinator' ? 'selected' : '' }}>SBU Koordinator</option>
                        <option value="partner" {{ old('role') == 'partner' ? 'selected' : '' }}>Partner</option>
                    </select>
                    @error('role')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- FIELD SBU (hanya untuk role sbu_koordinator) --}}
                <div id="sbuField" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Pilih SBU
                    </label>
                    <select name="sbu_id" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih SBU --</option>
                        @foreach($sbus as $sbu)
                            <option value="{{ $sbu->id }}" {{ old('sbu_id') == $sbu->id ? 'selected' : '' }}>
                                {{ $sbu->nama_sbu }}
                            </option>
                        @endforeach
                    </select>
                    @error('sbu_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- FIELD PARTNER (hanya untuk role partner) --}}
                <div id="partnerField" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Pilih Partner
                    </label>
                    <select name="partner_id" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">-- Pilih Partner --</option>
                        @foreach($partners as $partner)
                            <option value="{{ $partner->id }}" {{ old('partner_id') == $partner->id ? 'selected' : '' }}>
                                {{ $partner->kode_partner }} - {{ $partner->nama_perusahaan }}
                            </option>
                        @endforeach
                    </select>
                    @error('partner_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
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

    <script>
    // Toggle Password
    function togglePassword() {
        const passwordInput = document.getElementById('password_input');
        const eyeIcon = document.getElementById('password_eye_icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.977 9.977 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
            `;
        } else {
            passwordInput.type = 'password';
            eyeIcon.innerHTML = `
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            `;
        }
    }

    // Toggle Password Confirmation
    function togglePasswordConfirmation() {
        const confirmationInput = document.getElementById('password_confirmation_input');
        const eyeOpen = document.getElementById('eye_open_confirmation');
        const eyeClosed = document.getElementById('eye_closed_confirmation');
        
        if (confirmationInput.type === 'password') {
            confirmationInput.type = 'text';
            eyeOpen.style.display = 'none';
            eyeClosed.style.display = 'block';
        } else {
            confirmationInput.type = 'password';
            eyeOpen.style.display = 'block';
            eyeClosed.style.display = 'none';
        }
    }

    // Role change handler
    const roleSelect = document.getElementById('roleSelect');
    const sbuField = document.getElementById('sbuField');
    const partnerField = document.getElementById('partnerField');

    function toggleFields() {
        const role = roleSelect.value;
        
        // Sembunyikan semua
        sbuField.classList.add('hidden');
        partnerField.classList.add('hidden');
        
        // Tampilkan sesuai role
        if (role === 'sbu_koordinator') {
            sbuField.classList.remove('hidden');
        } else if (role === 'partner') {
            partnerField.classList.remove('hidden');
        }
    }

    roleSelect.addEventListener('change', toggleFields);
    
    // Jalankan saat load (untuk old value)
    toggleFields();
    </script>
</x-app-layout>