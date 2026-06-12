<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-lg sm:text-xl text-gray-800 tracking-tight">Data Customer</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Kelola data customer partner</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6 px-3 sm:px-4 max-w-7xl mx-auto">
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl overflow-hidden">
            
            {{-- Header Card --}}
            <div class="bg-gradient-to-r from-gray-50 to-white px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="text-xs sm:text-sm font-semibold text-gray-600">Customer List</span>
                </div>
                
                {{-- TOMBOL TAMBAH CUSTOMER UNTUK SEMUA ROLE --}}
                @php
                    $userRole = Auth::user()->role;
                @endphp
                
                @if($userRole === 'admin_pusat')
                    <a href="{{ route('admin.customers.create') }}" 
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Customer
                    </a>
                @elseif($userRole === 'sbu_koordinator')
                    <a href="{{ route('sbu.customers.create') }}" 
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Customer
                    </a>
                @elseif($userRole === 'partner')
                    <a href="{{ route('partnership.customers.create') }}" 
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Customer
                    </a>
                @endif
            </div>

            <div class="p-3 sm:p-6">
                
                {{-- Filter Section dengan Gradient per Role --}}
                @php
                    $user = Auth::user();
                    $isAdmin = $user->role === 'admin_pusat';
                    $isSbu = $user->role === 'sbu_koordinator';
                    $isPartner = $user->role === 'partner';
                    
                    $filterGradient = $isAdmin ? 'from-blue-600 to-indigo-700' : ($isSbu ? 'from-emerald-600 to-teal-700' : 'from-purple-600 to-pink-700');
                @endphp

                <div class="mb-4 sm:mb-6 bg-gradient-to-r {{ $filterGradient }} rounded-lg sm:rounded-xl shadow-lg overflow-hidden">
                    <div class="px-4 sm:px-5 py-2.5 sm:py-3 bg-white/10 border-b border-white/20 flex justify-between items-center">
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            <span class="text-xs sm:text-sm font-semibold text-white">Filter Data Customer</span>
                        </div>
                        <button type="button" 
                                onclick="toggleFilter()" 
                                class="text-xs sm:text-sm text-white/80 hover:text-white flex items-center gap-1 transition-colors">
                            <svg id="filterIcon" class="w-3 h-3 sm:w-4 sm:h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                            <span id="filterText" class="hidden sm:inline">Sembunyikan Filter</span>
                            <span class="sm:hidden">Sembunyi</span>
                        </button>
                    </div>

                    <form method="GET" action="{{ route($isAdmin ? 'admin.customers.index' : ($isSbu ? 'sbu.customers.index' : 'partnership.customers.index')) }}" id="filterForm" class="p-3 sm:p-5 space-y-3 sm:space-y-4">
                        
                        {{-- Search dan Tanggal Lahir dalam satu baris untuk desktop --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1 sm:mb-1.5">
                                    🔍 Pencarian
                                </label>
                                <input type="text" 
                                       name="search" 
                                       value="{{ request('search') }}"
                                       placeholder="Cari nama customer, email, no telepon..."
                                       class="w-full px-3 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-white focus:border-white transition-all">
                            </div>
                            
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1 sm:mb-1.5">
                                    🎂 Tanggal Lahir
                                </label>
                                <input type="date" 
                                       name="tanggal_lahir" 
                                       value="{{ request('tanggal_lahir') }}"
                                       placeholder="Pilih tanggal lahir"
                                       class="w-full px-3 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white focus:border-white transition-all">
                            </div>
                        </div>

                        {{-- Filter untuk Admin Pusat --}}
                        @if($isAdmin)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1 sm:mb-1.5">
                                        🏢 SBU
                                    </label>
                                    <select name="sbu_id" id="sbu_filter" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                        <option value="">Semua SBU</option>
                                        @foreach($sbus as $sbu)
                                            <option value="{{ $sbu->id }}" {{ request('sbu_id') == $sbu->id ? 'selected' : '' }}>
                                                {{ $sbu->nama_sbu }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1 sm:mb-1.5">
                                        📍 Provinsi
                                    </label>
                                    <select name="provinsi_id" id="provinsi_filter" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                        <option value="">Semua Provinsi</option>
                                        @foreach($provinsis as $provinsi)
                                            <option value="{{ $provinsi->id }}" {{ request('provinsi_id') == $provinsi->id ? 'selected' : '' }}>
                                                {{ $provinsi->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1 sm:mb-1.5">
                                        🏙️ Kabupaten
                                    </label>
                                    <select name="kabupaten_id" id="kabupaten_filter" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                        <option value="">Semua Kabupaten</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1 sm:mb-1.5">
                                        🤝 Partner
                                    </label>
                                    <select name="partner_id" id="partner_filter" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                        <option value="">Semua Partner</option>
                                    </select>
                                </div>
                            </div>
                        @endif

                        {{-- Filter untuk SBU --}}
                        @if($isSbu)
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1 sm:mb-1.5">
                                        📍 Provinsi
                                    </label>
                                    <select name="provinsi_id" id="provinsi_filter" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                        <option value="">Semua Provinsi</option>
                                        @foreach($sbuProvinsis as $provinsi)
                                            <option value="{{ $provinsi->id }}" {{ request('provinsi_id') == $provinsi->id ? 'selected' : '' }}>
                                                {{ $provinsi->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1 sm:mb-1.5">
                                        🏙️ Kabupaten
                                    </label>
                                    <select name="kabupaten_id" id="kabupaten_filter" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                        <option value="">Semua Kabupaten</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1 sm:mb-1.5">
                                        🤝 Partner
                                    </label>
                                    <select name="partner_id" id="partner_filter" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                        <option value="">Semua Partner</option>
                                    </select>
                                </div>
                            </div>
                        @endif

                        {{-- Filter untuk Partner --}}
                        @if($isPartner)
                            <input type="hidden" name="partner_id" value="{{ $partner->id ?? '' }}">
                        @endif

                        {{-- Actions --}}
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                            <div class="flex items-center gap-2 w-full sm:w-auto justify-between sm:justify-start">
                                <label class="text-xs font-semibold text-white/80 uppercase tracking-wide">Tampilkan</label>
                                <select name="per_page" class="border border-white/30 bg-white/95 backdrop-blur rounded-lg px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                </select>
                                <span class="text-xs sm:text-sm text-white/70">per halaman</span>
                            </div>

                            <div class="flex items-center gap-2 w-full sm:w-auto">
                                <button type="submit" class="flex-1 sm:flex-none bg-white text-blue-700 hover:bg-gray-100 px-3 sm:px-5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-1">
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <span class="hidden sm:inline">Terapkan Filter</span>
                                    <span class="sm:hidden">Filter</span>
                                </button>
                                <a href="{{ route($isAdmin ? 'admin.customers.index' : ($isSbu ? 'sbu.customers.index' : 'partnership.customers.index')) }}" 
                                   class="flex-1 sm:flex-none bg-white/20 backdrop-blur hover:bg-white/30 text-white px-3 sm:px-5 py-1.5 sm:py-2 rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all flex items-center justify-center gap-1">
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Active Filters Badge --}}
                @php
                    $hasFilters = request()->anyFilled(['search', 'sbu_id', 'provinsi_id', 'kabupaten_id', 'partner_id', 'tanggal_lahir']);
                @endphp

                @if($hasFilters)
                    <div class="mb-4 sm:mb-5 p-2 sm:p-3 bg-blue-50 border border-blue-200 rounded-lg sm:rounded-xl flex flex-col sm:flex-row items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-blue-700">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Filter aktif diterapkan:</span>
                            @if(request('search'))
                                <span class="bg-blue-100 px-2 py-0.5 rounded">Pencarian: {{ request('search') }}</span>
                            @endif
                            @if(request('tanggal_lahir'))
                                <span class="bg-blue-100 px-2 py-0.5 rounded">
                                    Tanggal lahir: {{ \Carbon\Carbon::parse(request('tanggal_lahir'))->format('d/m/Y') }}
                                </span>
                            @endif
                        </div>
                        <a href="{{ route($isAdmin ? 'admin.customers.index' : ($isSbu ? 'sbu.customers.index' : 'partnership.customers.index')) }}" 
                           class="text-xs sm:text-sm text-blue-600 hover:text-blue-800 font-medium">
                            ✕ Hapus semua filter
                        </a>
                    </div>
                @endif

                {{-- Mobile Card View --}}
                <div class="block sm:hidden space-y-3 mb-4">
                    @forelse($customers as $customer)
                        <div class="bg-white rounded-lg border border-gray-200 p-3 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <span class="font-mono text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded">
                                        {{ $customer->kode_customer ?? 'CUST-'.$customer->id }}
                                    </span>
                                </div>
                                <div class="flex gap-1.5">
                                    <a href="{{ route($isAdmin ? 'admin.customers.show' : ($isSbu ? 'sbu.customers.show' : 'partnership.customers.show'), $customer) }}" 
                                       class="inline-flex items-center justify-center w-8 h-8 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg transition-all"
                                       title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    
                                    @if($isAdmin || $isSbu || $isPartner)
                                        <a href="{{ route($isAdmin ? 'admin.customers.edit' : ($isSbu ? 'sbu.customers.edit' : 'partnership.customers.edit'), $customer) }}" 
                                           class="inline-flex items-center justify-center w-8 h-8 bg-amber-50 hover:bg-amber-100 text-amber-600 rounded-lg transition-all"
                                           title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                                            </svg>
                                        </a>
                                    @endif

                                    @if($isAdmin || $isSbu || $isPartner)
                                        <form action="{{ route($isAdmin ? 'admin.customers.destroy' : ($isSbu ? 'sbu.customers.destroy' : 'partnership.customers.destroy'), $customer) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Yakin hapus customer ini?')" 
                                              class="inline">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-all" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7H5M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M10 11v6M14 11v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="mb-2">
                                <div class="font-semibold text-sm text-gray-800">{{ $customer->company_name }}</div>
                                <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    {{ $customer->customer_name ?? '-' }}
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-2 mb-2 text-xs">
                                <div>
                                    <span class="text-gray-500">Kategori:</span>
                                    <div class="font-medium text-gray-700">{{ $customer->customerType->category ?? '-' }}</div>
                                </div>
                                <div>
                                    <span class="text-gray-500">Tipe:</span>
                                    <div class="font-medium text-gray-700">{{ ucfirst($customer->customerType->name ?? '-') }}</div>
                                </div>
                            </div>
                            
                            @if($customer->tanggal_lahir)
                                <div class="text-xs text-gray-600 mb-1">
                                    <span class="text-gray-500">Tanggal Lahir:</span> {{ \Carbon\Carbon::parse($customer->tanggal_lahir)->format('d/m/Y') }}
                                </div>
                            @endif
                            
                            <div class="text-xs text-gray-600 mb-1">
                                <span class="text-gray-500">Email:</span> {{ $customer->email ?? '-' }}
                            </div>
                            <div class="text-xs text-gray-600 mb-2">
                                <span class="text-gray-500">No HP:</span> {{ $customer->phone ?? '-' }}
                            </div>
                            
                            <div class="flex justify-between items-center pt-2 border-t border-gray-100">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                    {{ $customer->partner->nama_perusahaan ?? '-' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-400">
                            <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <p class="mt-2 text-sm">Belum ada data customer</p>
                        </div>
                    @endforelse
                </div>

                {{-- Desktop Table View --}}
                <div class="hidden sm:block overflow-x-auto rounded-lg sm:rounded-xl border border-gray-100">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                                <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Perusahaan</th>
                                <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama PIC</th>
                                <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Lahir</th>
                                <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tipe</th>
                                <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No HP</th>
                                <th class="px-3 sm:px-4 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Partner</th>
                                <th class="px-3 sm:px-4 py-2 sm:py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($customers as $customer)
                                <tr class="hover:bg-blue-50/30 transition-colors duration-150">
                                    <td class="px-3 sm:px-4 py-2 sm:py-3">
                                        <span class="font-mono text-xs sm:text-sm font-semibold text-gray-800">{{ $customer->kode_customer ?? 'CUST-'.$customer->id }}</span>
                                    </td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3">
                                        <div class="font-semibold text-xs sm:text-sm text-gray-800">{{ $customer->company_name }}</div>
                                    </td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm text-gray-600">
                                        {{ $customer->customer_name ?? '-' }}
                                    </td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm text-gray-600">
                                        {{ $customer->tgl_lahir ? \Carbon\Carbon::parse($customer->tanggal_lahir)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3">
                                        <span class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-medium">
                                            {{ $customer->customerType->category ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3">
                                        <span class="inline-flex items-center px-2 py-1 bg-purple-100 text-purple-700 rounded-lg text-xs font-medium">
                                            {{ ucfirst($customer->customerType->name ?? '-') }}
                                        </span>
                                    </td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm text-gray-600">
                                        {{ $customer->email ?? '-' }}
                                    </td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm text-gray-600">
                                        {{ $customer->phone ?? '-' }}
                                    </td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3">
                                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium">
                                            {{ $customer->partner->nama_perusahaan ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-3 sm:px-4 py-2 sm:py-3">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <a href="{{ route($isAdmin ? 'admin.customers.show' : ($isSbu ? 'sbu.customers.show' : 'partnership.customers.show'), $customer) }}" 
                                               class="inline-flex items-center justify-center w-8 h-8 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg transition-all" 
                                               title="Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                           
                                            @if($isAdmin || $isSbu || $isPartner)
                                                <a href="{{ route($isAdmin ? 'admin.customers.edit' : ($isSbu ? 'sbu.customers.edit' : 'partnership.customers.edit'), $customer) }}" 
                                                   class="inline-flex items-center justify-center w-8 h-8 bg-amber-50 hover:bg-amber-100 text-amber-600 rounded-lg transition-all" 
                                                   title="Edit">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                                                    </svg>
                                                </a>
                                            @endif

                                            @if($isAdmin || $isSbu || $isPartner)
                                                <form action="{{ route($isAdmin ? 'admin.customers.destroy' : ($isSbu ? 'sbu.customers.destroy' : 'partnership.customers.destroy'), $customer) }}" 
                                                      method="POST" 
                                                      onsubmit="return confirm('Yakin hapus customer ini?')" 
                                                      class="inline">
                                                    @csrf 
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-all" title="Hapus">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7H5M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M10 11v6M14 11v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-3 sm:px-4 py-8 sm:py-12 text-center">
                                        <svg class="mx-auto h-10 w-10 sm:h-12 sm:w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <p class="mt-2 text-xs sm:text-sm text-gray-500 font-medium">Belum ada data customer</p>
                                        <p class="text-xs text-gray-400 mt-1">Belum ada customer yang terdaftar</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $customers->appends(request()->query())->onEachSide(1)->links() }}
                </div>

            </div>
        </div>
    </div>

    <style>
        /* Mobile optimizations */
        @media (max-width: 640px) {
            .pagination nav {
                justify-content: center;
            }
            .pagination .relative block {
                padding: 0.5rem 0.75rem;
                font-size: 0.75rem;
            }
            .break-words {
                word-break: break-word;
                overflow-wrap: break-word;
            }
        }
        
        /* Better touch targets */
        @media (max-width: 640px) {
            button, 
            a,
            [role="button"],
            select,
            input[type="submit"] {
                min-height: 40px;
            }
            
            select,
            input,
            textarea {
                font-size: 16px !important;
            }
        }
    </style>

    <script>
    function toggleFilter() {
        const form = document.getElementById('filterForm');
        const icon = document.getElementById('filterIcon');
        const text = document.getElementById('filterText');
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>';
            if (text) text.textContent = 'Sembunyikan Filter';
        } else {
            form.style.display = 'none';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>';
            if (text) text.textContent = 'Tampilkan Filter';
        }
    }

    @if(!$hasFilters)
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('filterForm');
        const icon = document.getElementById('filterIcon');
        const text = document.getElementById('filterText');
        if (form) {
            form.style.display = 'none';
            if (icon) icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>';
            if (text) text.textContent = 'Tampilkan Filter';
        }
    });
    @endif

    // Dynamic kabupaten berdasarkan provinsi
    document.addEventListener('DOMContentLoaded', function() {
        const provinsiFilter = document.getElementById('provinsi_filter');
        const kabupatenFilter = document.getElementById('kabupaten_filter');
        
        if (provinsiFilter && kabupatenFilter) {
            const allKabupatens = @json($allKabupatens ?? []);
            
            function loadKabupaten(provinsiId) {
                kabupatenFilter.innerHTML = '<option value="">Semua Kabupaten</option>';
                if (provinsiId && allKabupatens.length) {
                    const filtered = allKabupatens.filter(kab => kab.parent_id == provinsiId);
                    filtered.forEach(kab => {
                        const option = document.createElement('option');
                        option.value = kab.id;
                        option.textContent = kab.nama;
                        if (kab.id == '{{ request('kabupaten_id') }}') option.selected = true;
                        kabupatenFilter.appendChild(option);
                    });
                }
            }
            
            provinsiFilter.addEventListener('change', function() {
                loadKabupaten(this.value);
            });
            
            if (provinsiFilter.value) {
                loadKabupaten(provinsiFilter.value);
            }
        }
    });
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Data dari server
    const allKabupatens = @json($allKabupatens ?? []);
    const allPartners = @json($allPartners ?? []);
    const sbuKabupatens = @json($sbuKabupatens ?? []);
    const sbuPartners = @json($sbuPartners ?? []);
    
    const isAdmin = @json($isAdmin);
    const isSbu = @json($isSbu);
    
    const provinsiFilter = document.getElementById('provinsi_filter');
    const kabupatenFilter = document.getElementById('kabupaten_filter');
    const partnerFilter = document.getElementById('partner_filter');
    const sbuFilter = document.getElementById('sbu_filter');
    
    // =====================================================
    // FUNCTION LOAD KABUPATEN (berdasarkan provinsi)
    // =====================================================
    function loadKabupaten(provinsiId, selectedKabupatenId = null) {
        if (!kabupatenFilter) return;
        
        let kabupatenList = [];
        
        if (isAdmin) {
            kabupatenList = allKabupatens.filter(kab => kab.parent_id == provinsiId);
        } else if (isSbu) {
            kabupatenList = sbuKabupatens.filter(kab => kab.parent_id == provinsiId);
        }
        
        kabupatenFilter.innerHTML = '<option value="">Semua Kabupaten</option>';
        
        kabupatenList.forEach(kab => {
            const option = document.createElement('option');
            option.value = kab.id;
            option.textContent = kab.nama;
            if (selectedKabupatenId && kab.id == selectedKabupatenId) {
                option.selected = true;
            }
            kabupatenFilter.appendChild(option);
        });
        
        // Trigger load partner setelah kabupaten di-load
        if (provinsiId) {
            const kabupatenId = kabupatenFilter.value;
            loadPartner(provinsiId, kabupatenId, null);
        } else {
            loadPartner(null, null, null);
        }
    }
    
    // =====================================================
    // FUNCTION LOAD PARTNER (berdasarkan provinsi & kabupaten)
    // =====================================================
    function loadPartner(provinsiId, kabupatenId, selectedPartnerId = null) {
        if (!partnerFilter) return;
        
        let partnerList = [];
        
        if (isAdmin) {
            partnerList = allPartners.filter(partner => {
                if (provinsiId && partner.provinsi_id != provinsiId) return false;
                if (kabupatenId && partner.kabupaten_id != kabupatenId) return false;
                return true;
            });
        } else if (isSbu) {
            partnerList = sbuPartners.filter(partner => {
                if (provinsiId && partner.provinsi_id != provinsiId) return false;
                if (kabupatenId && partner.kabupaten_id != kabupatenId) return false;
                return true;
            });
        }
        
        partnerFilter.innerHTML = '<option value="">Semua Partner</option>';
        
        partnerList.forEach(partner => {
            const option = document.createElement('option');
            option.value = partner.id;
            option.textContent = partner.nama_perusahaan;
            if (selectedPartnerId && partner.id == selectedPartnerId) {
                option.selected = true;
            }
            partnerFilter.appendChild(option);
        });
    }
    
    // =====================================================
    // FUNCTION LOAD PARTNER BERDASARKAN SBU (untuk admin)
    // =====================================================
    function loadPartnerBySbu(sbuId, selectedPartnerId = null) {
        if (!partnerFilter) return;
        
        let partnerList = [];
        
        if (isAdmin && sbuId) {
            partnerList = allPartners.filter(partner => partner.sbu_koordinator_id == sbuId);
        }
        
        partnerFilter.innerHTML = '<option value="">Semua Partner</option>';
        
        partnerList.forEach(partner => {
            const option = document.createElement('option');
            option.value = partner.id;
            option.textContent = partner.nama_perusahaan;
            if (selectedPartnerId && partner.id == selectedPartnerId) {
                option.selected = true;
            }
            partnerFilter.appendChild(option);
        });
    }
    
    // =====================================================
    // EVENT LISTENERS
    // =====================================================
    
    // Event change provinsi
    if (provinsiFilter) {
        provinsiFilter.addEventListener('change', function() {
            const provinsiId = this.value;
            const currentKabupatenId = kabupatenFilter?.value;
            loadKabupaten(provinsiId, currentKabupatenId);
        });
    }
    
    // Event change kabupaten
    if (kabupatenFilter) {
        kabupatenFilter.addEventListener('change', function() {
            const provinsiId = provinsiFilter?.value;
            const kabupatenId = this.value;
            const currentPartnerId = partnerFilter?.value;
            loadPartner(provinsiId, kabupatenId, currentPartnerId);
        });
    }
    
    // Event change SBU (khusus admin)
    if (sbuFilter && isAdmin) {
        sbuFilter.addEventListener('change', function() {
            const sbuId = this.value;
            loadPartnerBySbu(sbuId, null);
        });
    }
    
    // =====================================================
    // INITIAL LOAD (saat halaman pertama kali dimuat)
    // =====================================================
    const selectedProvinsiId = provinsiFilter?.value;
    const selectedKabupatenId = '{{ request('kabupaten_id') }}';
    const selectedPartnerId = '{{ request('partner_id') }}';
    const selectedSbuId = sbuFilter?.value;
    
    // Load kabupaten awal
    if (selectedProvinsiId) {
        loadKabupaten(selectedProvinsiId, selectedKabupatenId);
    }
    
    // Load partner awal (setelah kabupaten di-load)
    if (selectedProvinsiId) {
        setTimeout(() => {
            loadPartner(selectedProvinsiId, selectedKabupatenId, selectedPartnerId);
        }, 100);
    }
    
    // Load partner berdasarkan SBU (admin)
    if (sbuFilter && isAdmin && selectedSbuId) {
        loadPartnerBySbu(selectedSbuId, selectedPartnerId);
    }
});
</script>
</x-app-layout>