<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-gray-800 leading-tight">
                    Edit User
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                    Edit data user dan perbarui aksesnya
                </p>
            </div>
        </div>
    </x-slot>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.3s ease-out;
        }
        
        /* Custom scrollbar */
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
        .selected-option {
            background-color: #dbeafe;
            color: #1e40af;
        }
    </style>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                
                {{-- Header Card --}}
                <div class="bg-gradient-to-r from-amber-500 to-orange-600 px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-white font-semibold text-lg">Form Edit User</h3>
                            <p class="text-amber-100 text-sm">Edit data user dan tentukan aksesnya</p>
                        </div>
                    </div>
                </div>

                {{-- Form Body --}}
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                         {{-- ROLE --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    Role / Hak Akses
                                </span>
                            </label>
                            <select name="role" id="roleSelect"
                                    class="w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500 transition duration-200"
                                    required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin_proyek" {{ old('role', $user->role) == 'admin_proyek' ? 'selected' : '' }}>📋 Admin Proyek</option>
                                <option value="admin_pusat" {{ old('role', $user->role) == 'admin_pusat' ? 'selected' : '' }}>👑 Admin Pusat</option>
                                <option value="sbu_koordinator" {{ old('role', $user->role) == 'sbu_koordinator' ? 'selected' : '' }}>🏢 SBU Koordinator</option>
                                <option value="partner" {{ old('role', $user->role) == 'partner' ? 'selected' : '' }}>🤝 Partner</option>
                            </select>
                            @error('role')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- SBU / PARTNER FIELD --}}
                        <div id="sbuDiv" class="hidden fade-in">
                            <label class="block text-sm font-semibold text-gray-700 mb-2" id="sbuLabel">
                                Pilih SBU
                            </label>
                            
                            {{-- Dropdown SBU (untuk role sbu_koordinator) --}}
                            <select id="sbuSelect" class="w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500 transition duration-200">
                                <option value="">-- Pilih SBU --</option>
                                @foreach($sbus as $sbu)
                                    <option value="{{ $sbu->id }}" {{ old('sbu_id', $user->sbu_id) == $sbu->id ? 'selected' : '' }}>
                                        {{ $sbu->nama_sbu }}
                                    </option>
                                @endforeach
                            </select>
                            
                            {{-- Searchable Dropdown untuk Partner (untuk role partner) --}}
                            <div id="partnerDropdownContainer" style="display: none;">
                                <div id="partnerDropdown" style="position: relative;">
                                    <input type="text" id="partnerSearchInput" 
                                           placeholder="Cari partner (kode atau nama)..."
                                           class="w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500 pr-8 cursor-pointer transition duration-200"
                                           autocomplete="off">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </div>
                                    
                                    <div id="partnerOptions" 
                                         style="display: none; position: absolute; z-index: 9999; width: 100%; background: white; border: 1px solid #e2e8f0; border-radius: 12px; margin-top: 4px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); max-height: 250px; overflow-y: auto;">
                                        <div style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
                                            <input type="text" id="partnerSearchInput2" 
                                                   placeholder="Cari partner..."
                                                   class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-amber-500"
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
                                <input type="hidden" name="partner_id" id="selectedPartnerId" value="{{ old('sbu_id', $user->sbu_id) }}">
                                <input type="hidden" name="sbu_id" id="selectedPartnerId" value="{{ old('sbu_id', $user->sbu_id) }}">
                            </div>
                            
                            @error('sbu_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- NAMA --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Nama Lengkap
                                </span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500 transition duration-200"
                                   placeholder="Masukkan nama lengkap" required>
                            @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- EMAIL --}}
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    Email
                                </span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500 transition duration-200"
                                   placeholder="email@example.com" required>
                            @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                        Password (Baru)
                                    </span>
                                </label>
                                <input type="password" name="password"
                                       class="w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500 transition duration-200"
                                       placeholder="Kosongkan jika tidak ingin mengubah">
                                <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah password</p>
                                @error('password')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Konfirmasi Password
                                </label>
                                <input type="password" name="password_confirmation"
                                       class="w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500 transition duration-200"
                                       placeholder="Ulangi password baru">
                            </div>
                        </div>

                       

                        {{-- ACTION BUTTONS --}}
                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 mt-6">
                            <a href="{{ route('admin.users.index') }}"
                               class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50 transition duration-200 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-6 py-2.5 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white rounded-xl transition duration-200 shadow-sm hover:shadow-md flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Update User
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    // DOM Elements
    const roleSelect = document.getElementById('roleSelect');
    const sbuDiv = document.getElementById('sbuDiv');
    const sbuLabel = document.getElementById('sbuLabel');
    const sbuSelect = document.getElementById('sbuSelect');
    const partnerDropdownContainer = document.getElementById('partnerDropdownContainer');
    const partnerSearchInput = document.getElementById('partnerSearchInput');
    const partnerSearchInput2 = document.getElementById('partnerSearchInput2');
    const partnerOptions = document.getElementById('partnerOptions');
    const partnerOptionsList = document.getElementById('partnerOptionsList');
    const selectedPartnerId = document.getElementById('selectedPartnerId');
    
    let allOptions = [];

    // Initialize options for searchable dropdown
    function initOptions() {
        if (!partnerOptionsList) return;
        const options = partnerOptionsList.querySelectorAll('[data-value]');
        allOptions = Array.from(options).map(opt => ({
            element: opt,
            value: opt.getAttribute('data-value'),
            text: opt.getAttribute('data-text') || opt.textContent.trim()
        }));
    }

    // Filter options based on search term
    function filterOptions(searchTerm) {
        const term = searchTerm.toLowerCase().trim();
        allOptions.forEach(opt => {
            const text = opt.text.toLowerCase();
            opt.element.style.display = (term === '' || text.includes(term)) ? '' : 'none';
        });
    }

    // Set selected value
    function setSelected(value, text) {
        if (partnerSearchInput) partnerSearchInput.value = text;
        if (selectedPartnerId) selectedPartnerId.value = value;
        
        // Update hidden sbuSelect
        if (sbuSelect) {
            for(let i = 0; i < sbuSelect.options.length; i++) {
                if (sbuSelect.options[i].value == value) {
                    sbuSelect.options[i].selected = true;
                    break;
                }
            }
        }
        
        // Update selected class
        allOptions.forEach(opt => {
            if (opt.value == value) {
                opt.element.classList.add('selected-option');
            } else {
                opt.element.classList.remove('selected-option');
            }
        });
        
        if (partnerOptions) partnerOptions.style.display = 'none';
    }

    // Toggle dropdown visibility
    function toggleDropdown(show) {
        if (!partnerOptions) return;
        if (show) {
            partnerOptions.style.display = 'block';
            if (partnerSearchInput2) {
                partnerSearchInput2.value = '';
                filterOptions('');
                partnerSearchInput2.focus();
            }
        } else {
            partnerOptions.style.display = 'none';
        }
    }

    // Setup searchable dropdown event listeners
    if (partnerSearchInput) {
        partnerSearchInput.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleDropdown(true);
        });
    }
    
    if (partnerSearchInput2) {
        partnerSearchInput2.addEventListener('input', () => filterOptions(partnerSearchInput2.value));
    }
    
    if (partnerOptionsList) {
        partnerOptionsList.addEventListener('click', (e) => {
            const option = e.target.closest('[data-value]');
            if (option) {
                const value = option.getAttribute('data-value');
                const text = option.getAttribute('data-text') || option.textContent.trim();
                setSelected(value, text);
            }
        });
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        const container = document.getElementById('partnerDropdown');
        if (container && !container.contains(e.target)) {
            toggleDropdown(false);
        }
    });
    
    if (partnerOptions) {
        partnerOptions.addEventListener('click', (e) => e.stopPropagation());
    }

    // Role change handler
    function updateFieldsBasedOnRole() {
        const role = roleSelect.value;

        if (role === 'sbu_koordinator') {
            sbuDiv.classList.remove('hidden');
            sbuLabel.textContent = "Pilih SBU";
            sbuSelect.style.display = 'block';
            if (partnerDropdownContainer) partnerDropdownContainer.style.display = 'none';
            if (partnerSearchInput) partnerSearchInput.disabled = true;
        } 
        else if (role === 'partner') {
            sbuDiv.classList.remove('hidden');
            sbuLabel.textContent = "Pilih Partner";
            sbuSelect.style.display = 'none';
            if (partnerDropdownContainer) partnerDropdownContainer.style.display = 'block';
            if (partnerSearchInput) {
                partnerSearchInput.disabled = false;
                partnerSearchInput.placeholder = "Cari partner (kode atau nama)...";
            }
            
            // Load existing selected value
            if (selectedPartnerId && selectedPartnerId.value) {
                const selectedOpt = allOptions.find(opt => opt.value == selectedPartnerId.value);
                if (selectedOpt && partnerSearchInput) {
                    partnerSearchInput.value = selectedOpt.text;
                    selectedOpt.element.classList.add('selected-option');
                }
            }
        } 
        else {
            sbuDiv.classList.add('hidden');
            if (sbuSelect) sbuSelect.value = '';
        }
    }

    // Event listener for role change
    if (roleSelect) {
        roleSelect.addEventListener('change', updateFieldsBasedOnRole);
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function () {
        initOptions();
        updateFieldsBasedOnRole();
    });
    </script>
</x-app-layout>