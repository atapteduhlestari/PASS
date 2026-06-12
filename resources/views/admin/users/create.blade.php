<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-gray-800 leading-tight">
                    Tambah User
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                    Tambah user baru dan tentukan aksesnya
                </p>
            </div>
        </div>
    </x-slot>

    <style>
        #partnerOptions::-webkit-scrollbar {
            width: 6px;
        }
        #partnerOptions::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }
        #partnerOptions::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        #partnerOptions .selected {
            background-color: #dbeafe;
            color: #1e40af;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.3s ease-out;
        }
    </style>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold text-lg">Form Tambah User</h3>
                            <p class="text-blue-100 text-sm">Lengkapi data user baru di bawah ini</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
                        @csrf
 <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Role / Hak Akses
                            </label>
                            <select name="role" id="roleSelect"
                                    class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin_pusat" {{ old('role') == 'admin_pusat' ? 'selected' : '' }}>👑 Admin Pusat</option>
                                <option value="admin_proyek" {{ old('role') == 'admin_proyek' ? 'selected' : '' }}>📋 Admin Proyek</option>
                                <option value="sbu_koordinator" {{ old('role') == 'sbu_koordinator' ? 'selected' : '' }}>🏢 SBU Koordinator</option>
                                <option value="partner" {{ old('role') == 'partner' ? 'selected' : '' }}>🤝 Partner</option>
                            </select>
                        </div>

                        <div id="sbuField" class="hidden fade-in">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih SBU</label>
                            <select name="sbu_id" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- Pilih SBU --</option>
                                @foreach($sbus as $sbu)
                                    <option value="{{ $sbu->id }}" {{ old('sbu_id') == $sbu->id ? 'selected' : '' }}>{{ $sbu->nama_sbu }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- FIELD PARTNER --}}
                        <div id="partnerField" class="hidden fade-in">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Partner</label>
                            <div id="partnerDropdown" style="position: relative;">
                                <input type="text" id="partnerSearchInput" placeholder="Cari partner (kode atau nama)..."
                                       class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 pr-8 cursor-pointer"
                                       autocomplete="off">
                                <div id="partnerOptions" 
                                     style="display: none; position: absolute; z-index: 9999; width: 100%; background: white; border: 1px solid #e2e8f0; border-radius: 12px; margin-top: 4px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); max-height: 250px; overflow-y: auto;">
                                    <div style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                                        <input type="text" id="partnerSearchInput2" placeholder="Cari partner..."
                                               class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg"
                                               autocomplete="off">
                                    </div>
                                    <div id="partnerOptionsList">
                                        <div class="px-3 py-2 text-sm text-gray-500 hover:bg-gray-50 cursor-pointer" data-value="" data-text="-- Pilih Partner --">-- Pilih Partner --</div>
                                        @foreach($partners as $partner)
                                            <div class="px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer" 
                                                 data-value="{{ $partner->id }}"
                                                 data-text="{{ $partner->kode_partner }} - {{ $partner->nama_perusahaan }}">
                                                {{ $partner->kode_partner }} - {{ $partner->nama_perusahaan }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="partner_id" id="selectedPartnerId" value="{{ old('partner_id') }}">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Nama Lengkap
                                </span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 transition duration-200"
                                   placeholder="Masukkan nama lengkap" required>
                            @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    Email
                                </span>
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 transition duration-200"
                                   placeholder="email@example.com" required>
                            @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Password
                                </label>
                                <div class="relative">
                                    <input type="password" name="password" id="password_input"
                                           class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 pr-10" required>
                                    <button type="button" onclick="togglePassword()"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
                                        <svg id="password_eye_icon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Konfirmasi Password
                                </label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" id="password_confirmation_input"
                                           class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 pr-10" required>
                                    <button type="button" onclick="togglePasswordConfirmation()"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400">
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

                       

                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-6">
                            <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50 transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl transition shadow-sm flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Simpan User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    function togglePassword() {
        const input = document.getElementById('password_input');
        const icon = document.getElementById('password_eye_icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.977 9.977 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>`;
        } else {
            input.type = 'password';
            icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
        }
    }

    function togglePasswordConfirmation() {
        const input = document.getElementById('password_confirmation_input');
        const eyeOpen = document.getElementById('eye_open_confirmation');
        const eyeClosed = document.getElementById('eye_closed_confirmation');
        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.style.display = 'none';
            eyeClosed.style.display = 'block';
        } else {
            input.type = 'password';
            eyeOpen.style.display = 'block';
            eyeClosed.style.display = 'none';
        }
    }

    const roleSelect = document.getElementById('roleSelect');
    const sbuField = document.getElementById('sbuField');
    const partnerField = document.getElementById('partnerField');

    function toggleFields() {
        const role = roleSelect.value;
        sbuField.classList.add('hidden');
        partnerField.classList.add('hidden');
        if (role === 'sbu_koordinator') sbuField.classList.remove('hidden');
        else if (role === 'partner') partnerField.classList.remove('hidden');
    }

    roleSelect.addEventListener('change', toggleFields);
    toggleFields();

    // Searchable Dropdown
    (function() {
        const input = document.getElementById('partnerSearchInput');
        const input2 = document.getElementById('partnerSearchInput2');
        const options = document.getElementById('partnerOptions');
        const list = document.getElementById('partnerOptionsList');
        const hidden = document.getElementById('selectedPartnerId');
        
        let allOptions = [];
        
        function init() {
            const opts = list.querySelectorAll('[data-value]');
            allOptions = Array.from(opts).map(opt => ({
                el: opt,
                val: opt.getAttribute('data-value'),
                txt: opt.getAttribute('data-text') || opt.textContent.trim()
            }));
        }
        
        function filter(term) {
            const t = term.toLowerCase().trim();
            allOptions.forEach(opt => {
                opt.el.style.display = (t === '' || opt.txt.toLowerCase().includes(t)) ? '' : 'none';
            });
        }
        
        function select(value, text) {
            input.value = text;
            hidden.value = value;
            allOptions.forEach(opt => {
                if (opt.val == value) opt.el.classList.add('selected');
                else opt.el.classList.remove('selected');
            });
            options.style.display = 'none';
        }
        
        input.addEventListener('click', (e) => {
            e.stopPropagation();
            options.style.display = 'block';
            input2.value = '';
            filter('');
            input2.focus();
        });
        
        input2.addEventListener('input', () => filter(input2.value));
        
        list.addEventListener('click', (e) => {
            const opt = e.target.closest('[data-value]');
            if (opt) {
                select(opt.getAttribute('data-value'), opt.getAttribute('data-text') || opt.textContent.trim());
            }
        });
        
        document.addEventListener('click', (e) => {
            const container = document.getElementById('partnerDropdown');
            if (container && !container.contains(e.target)) {
                options.style.display = 'none';
            }
        });
        
        options.addEventListener('click', (e) => e.stopPropagation());
        
        init();
        
        const old = hidden.value;
        if (old) {
            const selected = allOptions.find(o => o.val == old);
            if (selected) {
                input.value = selected.txt;
                selected.el.classList.add('selected');
            }
        }
    })();
    </script>
</x-app-layout>