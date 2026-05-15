@php
    $isAdmin = $isAdmin ?? false;
    $isPartner = $isPartner ?? false;
    $isSbu = $isSbu ?? false;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-lg sm:text-2xl text-gray-800 tracking-tight">Data Partner Kecamatan</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Kelola data partner berdasarkan kecamatan</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6 px-3 sm:px-4 max-w-7xl mx-auto">
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl overflow-hidden">
            
            {{-- Header Card with Gradient --}}
            <div class="bg-gradient-to-r from-gray-50 to-white px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="text-xs sm:text-sm font-semibold text-gray-600">Daftar Partner Kecamatan</span>
                </div>
                
                <a href="{{ route('partner-kecamatan.create') }}"
                   class="inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-md hover:shadow-lg w-full sm:w-auto justify-center">
                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Partner
                </a>
            </div>

            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="mx-3 sm:mx-6 mt-3 sm:mt-4 px-3 sm:px-4 py-2 sm:py-3 rounded-lg sm:rounded-xl bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-700 text-xs sm:text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mx-3 sm:mx-6 mt-3 sm:mt-4 px-3 sm:px-4 py-2 sm:py-3 rounded-lg sm:rounded-xl bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 text-red-700 text-xs sm:text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <div class="p-3 sm:p-6">
                
                {{-- Filter Section --}}
                <div class="mb-4 sm:mb-6 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg sm:rounded-xl shadow-lg overflow-hidden">
                    <div class="px-4 sm:px-5 py-2.5 sm:py-3 bg-white/10 border-b border-white/20 flex justify-between items-center">
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            <span class="text-xs sm:text-sm font-semibold text-white">Filter Data</span>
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

                    <form method="GET" action="{{ route('partner-kecamatan.index') }}" id="filterForm" class="p-3 sm:p-5 space-y-3 sm:space-y-5">
                        {{-- Row 1: Search & Status --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1">
                                    🔍 Pencarian
                                </label>
                                <div class="relative">
                                    <input type="text" 
                                           name="search" 
                                           value="{{ request('search') }}"
                                           placeholder="Cari kode, nama, email..."
                                           class="w-full pl-8 sm:pl-10 pr-3 sm:pr-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-white focus:border-white transition-all">
                                    <svg class="absolute left-2 sm:left-3 top-1.5 sm:top-3 w-3 h-3 sm:w-4 sm:h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1">
                                    📊 Status Partner
                                </label>
                                <select name="status_partner" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white focus:border-white transition-all">
                                    <option value="">Semua Status</option>
                                    @foreach($statusOptions as $value => $label)
                                        <option value="{{ $value }}" {{ request('status_partner') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1">
                                    🔘 Status Aktif
                                </label>
                                <select name="is_active" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white focus:border-white transition-all">
                                    <option value="">Semua</option>
                                    <option value="aktif" {{ request('is_active') == 'aktif' ? 'selected' : '' }}>✅ Aktif</option>
                                    <option value="nonaktif" {{ request('is_active') == 'nonaktif' ? 'selected' : '' }}>❌ Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        {{-- Row 2: Wilayah --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                            @php
                                $user = auth()->user();
                                $isAdmin = $user->hasRole('admin');
                                $isPartner = $user->hasRole('partner');
                                $isSbu = $user->hasRole('sbu');
                                
                                $partnerProvinsiId = $user->partner->provinsi_id ?? null;
                                $partnerKabupatenId = $user->partner->kabupaten_id ?? null;
                                $sbuProvinsiIds = $isSbu ? ($user->sbu->provinsis->pluck('id')->toArray() ?? []) : [];
                            @endphp

                            {{-- Provinsi --}}
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1">
                                    📍 Provinsi
                                </label>
                                @if($isPartner)
                                    <input type="hidden" name="provinsi_id" value="{{ $partnerProvinsiId }}">
                                    <div class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800">
                                        {{ $provinsis->where('id', $partnerProvinsiId)->first()->nama ?? '-' }}
                                    </div>
                                @else
                                    <select name="provinsi_id" id="provinsi_filter" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white focus:border-white transition-all">
                                        <option value="">Semua Provinsi</option>
                                        @foreach($provinsis as $provinsi)
                                            <option value="{{ $provinsi->id }}" {{ request('provinsi_id') == $provinsi->id ? 'selected' : '' }}>
                                                {{ $provinsi->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>

                            {{-- Kabupaten --}}
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1">
                                    🏙️ Kabupaten/Kota
                                </label>
                                @if($isPartner)
                                    <input type="hidden" name="kabupaten_id" value="{{ $partnerKabupatenId }}">
                                    <div class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800">
                                        {{ $kabupatens->where('id', $partnerKabupatenId)->first()->nama ?? '-' }}
                                    </div>
                                @else
                                    <select name="kabupaten_id" id="kabupaten_filter" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white focus:border-white transition-all">
                                        <option value="">Semua Kabupaten/Kota</option>
                                        @foreach($kabupatens as $kabupaten)
                                            <option value="{{ $kabupaten->id }}" {{ request('kabupaten_id') == $kabupaten->id ? 'selected' : '' }}>
                                                {{ $kabupaten->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>

                            {{-- Kecamatan --}}
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1">
                                    🏘️ Kecamatan
                                </label>
                                <select name="kecamatan_id" id="kecamatan_filter" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white focus:border-white transition-all">
                                    <option value="">Semua Kecamatan</option>
                                    @foreach($kecamatans as $kecamatan)
                                        <option value="{{ $kecamatan->id }}" {{ request('kecamatan_id') == $kecamatan->id ? 'selected' : '' }}>
                                            {{ $kecamatan->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Row 3: Tipe & Keanggotaan --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1">
                                    🏷️ Tipe Partner
                                </label>
                                <select name="tipe" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white focus:border-white transition-all">
                                    <option value="">Semua Tipe</option>
                                    @foreach($tipeOptions as $value => $label)
                                        <option value="{{ $value }}" {{ request('tipe') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1">
                                    🤝 Keanggotaan
                                </label>
                                <select name="keanggotaan_id" class="w-full px-2 sm:px-4 py-1.5 sm:py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-lg sm:rounded-xl text-xs sm:text-sm text-gray-800 focus:ring-2 focus:ring-white focus:border-white transition-all">
                                    <option value="">Semua Keanggotaan</option>
                                    @foreach($keanggotaans as $item)
                                        <option value="{{ $item->id }}" {{ request('keanggotaan_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->kode }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Row 4: Actions --}}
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
                                <button type="submit" 
                                        class="flex-1 sm:flex-none bg-white text-blue-700 hover:bg-gray-100 px-3 sm:px-5 py-1.5 sm:py-2.5 rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold flex items-center justify-center gap-1 sm:gap-2 transition-all shadow-md hover:shadow-lg">
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <span class="hidden sm:inline">Terapkan Filter</span>
                                    <span class="sm:hidden">Filter</span>
                                </button>

                                <a href="{{ route('partner-kecamatan.index') }}" 
                                   class="flex-1 sm:flex-none bg-white/20 backdrop-blur hover:bg-white/30 text-white px-3 sm:px-5 py-1.5 sm:py-2.5 rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold flex items-center justify-center gap-1 sm:gap-2 transition-all">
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
                    $hasFilters = request()->filled('search') || 
                                  request()->filled('status_partner') || 
                                  request()->filled('is_active') || 
                                  request()->filled('provinsi_id') || 
                                  request()->filled('kabupaten_id') || 
                                  request()->filled('kecamatan_id') || 
                                  request()->filled('tipe') || 
                                  request()->filled('keanggotaan_id');
                @endphp

                @if($hasFilters)
                    <div class="mb-4 sm:mb-5 p-2 sm:p-3 bg-blue-50 border border-blue-200 rounded-lg sm:rounded-xl flex flex-col sm:flex-row items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-xs sm:text-sm text-blue-700">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Filter aktif diterapkan</span>
                        </div>
                        <a href="{{ route('partner-kecamatan.index') }}" class="text-xs sm:text-sm text-blue-600 hover:text-blue-800 font-medium">
                            ✕ Hapus semua filter
                        </a>
                    </div>
                @endif

                {{-- Mobile Card View (for small screens) --}}
<div class="block sm:hidden space-y-3 mb-4">
    @forelse($partnerKecamatans as $partner)
        <div class="bg-white rounded-lg border border-gray-200 p-3 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <span class="font-mono text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded">{{ $partner->kode_partner }}</span>
                </div>
                <div class="flex gap-1.5">
                    <a href="{{ route('partner-kecamatan.show', $partner) }}" 
                       class="inline-flex items-center justify-center w-8 h-8 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg transition-all" 
                       title="Detail">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </a>
                    <a href="{{ route('partner-kecamatan.edit', $partner) }}" 
                       class="inline-flex items-center justify-center w-8 h-8 bg-amber-50 hover:bg-amber-100 text-amber-600 rounded-lg transition-all" 
                       title="Edit">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                        </svg>
                    </a>
                    <form action="{{ route('partner-kecamatan.destroy', $partner) }}" method="POST" onsubmit="return confirm('Yakin hapus?')" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" 
                                class="inline-flex items-center justify-center w-8 h-8 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-all" 
                                title="Hapus">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7H5M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M10 11v6M14 11v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="mb-2">
                <div class="font-semibold text-sm text-gray-800">{{ $partner->nama_perusahaan }}</div>
                <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    {{ $partner->nama_pic }}
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-2 mb-2 text-xs">
                <div>
                    <span class="text-gray-500">Kecamatan:</span>
                    <div class="font-medium text-gray-700">{{ $partner->kecamatan->nama ?? '-' }}</div>
                </div>
                <div>
                    <span class="text-gray-500">Kabupaten:</span>
                    <div class="font-medium text-gray-700">{{ $partner->kabupaten->nama ?? '-' }}</div>
                </div>
            </div>
            
            <div class="flex justify-between items-center pt-2 border-t border-gray-100">
                <div class="flex gap-1.5">
                    @if($partner->status_partner === 'aktif')
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                            Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                            <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></span>
                            Calon
                        </span>
                    @endif
                    <span class="inline-flex items-center px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                        {{ ucfirst($partner->tipe) }}
                    </span>
                </div>
                <div class="text-xs text-gray-500">{{ $partner->keanggotaan->kode ?? '-' }}</div>
            </div>
        </div>
    @empty
        <div class="text-center py-8 text-gray-400">
            <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <p class="mt-2 text-sm">Belum ada data partner</p>
        </div>
    @endforelse
</div>

                {{-- Desktop Table View --}}
                <div class="hidden sm:block overflow-x-auto rounded-lg sm:rounded-xl border border-gray-100">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 sm:px-5 py-2 sm:py-3 text-left">
                                    <a href="{{ request()->fullUrlWithQuery(['sort_field' => 'kode_partner', 'sort_direction' => request('sort_direction') == 'asc' ? 'desc' : 'asc']) }}" 
                                       class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wider hover:text-blue-600">
                                        Kode
                                        @if(request('sort_field') == 'kode_partner')
                                            <span class="text-blue-600">{{ request('sort_direction') == 'asc' ? '↑' : '↓' }}</span>
                                        @endif
                                    </a>
                                </th>
                                <th class="px-3 sm:px-5 py-2 sm:py-3 text-left">
                                    <a href="{{ request()->fullUrlWithQuery(['sort_field' => 'nama_perusahaan', 'sort_direction' => request('sort_direction') == 'asc' ? 'desc' : 'asc']) }}"
                                       class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wider hover:text-blue-600">
                                        Nama Perusahaan
                                        @if(request('sort_field') == 'nama_perusahaan')
                                            <span class="text-blue-600">{{ request('sort_direction') == 'asc' ? '↑' : '↓' }}</span>
                                        @endif
                                    </a>
                                </th>
                                <th class="px-3 sm:px-5 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kecamatan</th>
                                <th class="px-3 sm:px-5 py-2 sm:py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Wilayah</th>
                                <th class="px-3 sm:px-5 py-2 sm:py-3 text-left">
                                    <a href="{{ request()->fullUrlWithQuery(['sort_field' => 'status_partner', 'sort_direction' => request('sort_direction') == 'asc' ? 'desc' : 'asc']) }}"
                                       class="flex items-center gap-1 text-xs font-semibold text-gray-500 uppercase tracking-wider hover:text-blue-600">
                                        Status
                                        @if(request('sort_field') == 'status_partner')
                                            <span class="text-blue-600">{{ request('sort_direction') == 'asc' ? '↑' : '↓' }}</span>
                                        @endif
                                    </a>
                                </th>
                                <th class="px-3 sm:px-5 py-2 sm:py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($partnerKecamatans as $partner)
                                <tr class="hover:bg-blue-50/30 transition-colors duration-150">
                                    <td class="px-3 sm:px-5 py-2 sm:py-3">
                                        <span class="font-mono text-xs sm:text-sm font-semibold text-gray-800">{{ $partner->kode_partner }}</span>
                                    </td>

                                    <td class="px-3 sm:px-5 py-2 sm:py-3">
                                        <div class="font-semibold text-xs sm:text-sm text-gray-800">{{ $partner->nama_perusahaan }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            {{ $partner->nama_pic }}
                                        </div>
                                    </td>

                                    <td class="px-3 sm:px-5 py-2 sm:py-3">
                                        <span class="inline-flex items-center gap-1 px-2 py-1 bg-purple-100 text-purple-700 rounded-lg text-xs font-medium">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            {{ $partner->kecamatan->nama ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="px-3 sm:px-5 py-2 sm:py-3">
                                        <div class="flex flex-col text-xs text-gray-600">
                                            <span>{{ $partner->kabupaten->nama ?? '-' }}</span>
                                            <span class="text-gray-400 text-xs">{{ $partner->provinsi->nama ?? '-' }}</span>
                                        </div>
                                    </td>

                                    <td class="px-3 sm:px-5 py-2 sm:py-3">
                                        <div class="flex flex-col gap-1">
                                            @if($partner->status_partner === 'aktif')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:py-1 bg-green-100 text-green-700 rounded-lg text-xs font-semibold w-fit">
                                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 sm:py-1 bg-yellow-100 text-yellow-700 rounded-lg text-xs font-semibold w-fit">
                                                    <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></span>
                                                    Calon
                                                </span>
                                            @endif
                                            <div class="text-xs text-gray-500">
                                                {{ ucfirst($partner->tipe) }} | {{ $partner->keanggotaan->kode ?? '-' }}
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-3 sm:px-5 py-2 sm:py-3">
                                        <div class="flex justify-center gap-1.5 sm:gap-2">
                                            <a href="{{ route('partner-kecamatan.show', $partner) }}"
                                               class="p-1.5 sm:p-2 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg transition-all" title="Detail">
                                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>

                                            <a href="{{ route('partner-kecamatan.edit', $partner) }}"
                                               class="p-1.5 sm:p-2 bg-amber-50 hover:bg-amber-100 text-amber-600 rounded-lg transition-all" title="Edit">
                                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                                                </svg>
                                            </a>

                                            <form action="{{ route('partner-kecamatan.destroy', $partner) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin hapus partner kecamatan ini?')"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="p-1.5 sm:p-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-all" title="Hapus">
                                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7H5M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M10 11v6M14 11v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 sm:px-5 py-8 sm:py-12 text-center">
                                        <svg class="mx-auto h-10 w-10 sm:h-12 sm:w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                        </svg>
                                        <p class="mt-2 text-xs sm:text-sm text-gray-500 font-medium">Belum ada data partner kecamatan</p>
                                        @if($hasFilters)
                                            <p class="text-xs text-gray-400 mt-1">Coba hapus filter atau reset semua filter</p>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Summary & Stats --}}
                <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="text-xs sm:text-sm text-gray-500 text-center sm:text-left">
                        Menampilkan <span class="font-semibold text-gray-700">{{ $partnerKecamatans->firstItem() ?? 0 }}</span> - 
                        <span class="font-semibold text-gray-700">{{ $partnerKecamatans->lastItem() ?? 0 }}</span> 
                        dari <span class="font-semibold text-gray-700">{{ $partnerKecamatans->total() }}</span> data
                    </div>
                    
                    @if($partnerKecamatans->total() > 0)
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 px-2 sm:px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                Aktif: {{ $partnerKecamatans->where('status_partner', 'aktif')->count() }}
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 sm:px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">
                                <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></span>
                                Calon: {{ $partnerKecamatans->where('status_partner', 'calon')->count() }}
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $partnerKecamatans->onEachSide(1)->links() }}
                </div>

            </div>
        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        function toggleFilter() {
            const filterForm = document.getElementById('filterForm');
            const filterIcon = document.getElementById('filterIcon');
            const filterText = document.getElementById('filterText');
            
            if (filterForm.style.display === 'none') {
                filterForm.style.display = 'block';
                filterIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>';
                if (filterText) filterText.textContent = 'Sembunyikan Filter';
            } else {
                filterForm.style.display = 'none';
                filterIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>';
                if (filterText) filterText.textContent = 'Tampilkan Filter';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // ========== CEK APAKAH ADA FILTER AKTIF ==========
            const urlParams = new URLSearchParams(window.location.search);
            const hasFilters = urlParams.has('search') || urlParams.has('status_partner') || 
                              urlParams.has('is_active') || urlParams.has('provinsi_id') || 
                              urlParams.has('kabupaten_id') || urlParams.has('kecamatan_id') ||
                              urlParams.has('tipe') || urlParams.has('keanggotaan_id');
            
            // Sembunyikan form filter jika tidak ada filter aktif
            if (!hasFilters) {
                const filterForm = document.getElementById('filterForm');
                const filterIcon = document.getElementById('filterIcon');
                const filterText = document.getElementById('filterText');
                if (filterForm) {
                    filterForm.style.display = 'none';
                    if (filterIcon) filterIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>';
                    if (filterText) filterText.textContent = 'Tampilkan Filter';
                }
            }

            // ========== DATA WILAYAH DARI CONTROLLER ==========
            const allKabupatens = @json($allKabupatens);
            const allKecamatans = @json($allKecamatans);
            
            const provinsiSelect = document.getElementById('provinsi_filter');
            const kabupatenSelect = document.getElementById('kabupaten_filter');
            const kecamatanSelect = document.getElementById('kecamatan_filter');
            
            const selectedProvinsiId = urlParams.get('provinsi_id');
            const selectedKabupatenId = urlParams.get('kabupaten_id');
            const selectedKecamatanId = urlParams.get('kecamatan_id');
            
            function loadKabupaten(provinsiId) {
                if (!kabupatenSelect) return;
                
                kabupatenSelect.innerHTML = '<option value="">Semua Kabupaten/Kota</option>';
                
                if (provinsiId && allKabupatens) {
                    const filteredKabupatens = allKabupatens.filter(function(kab) {
                        return kab.parent_id == provinsiId;
                    });
                    
                    filteredKabupatens.forEach(function(kab) {
                        const option = document.createElement('option');
                        option.value = kab.id;
                        option.textContent = kab.nama;
                        if (selectedKabupatenId && kab.id == selectedKabupatenId) {
                            option.selected = true;
                        }
                        kabupatenSelect.appendChild(option);
                    });
                }
                
                if (kecamatanSelect) {
                    kecamatanSelect.innerHTML = '<option value="">Semua Kecamatan</option>';
                }
            }
            
            function loadKecamatan(kabupatenId) {
                if (!kecamatanSelect) return;
                
                kecamatanSelect.innerHTML = '<option value="">Semua Kecamatan</option>';
                
                if (kabupatenId && allKecamatans) {
                    const filteredKecamatans = allKecamatans.filter(function(kec) {
                        return kec.parent_id == kabupatenId;
                    });
                    
                    filteredKecamatans.forEach(function(kec) {
                        const option = document.createElement('option');
                        option.value = kec.id;
                        option.textContent = kec.nama;
                        if (selectedKecamatanId && kec.id == selectedKecamatanId) {
                            option.selected = true;
                        }
                        kecamatanSelect.appendChild(option);
                    });
                }
            }
            
            if (provinsiSelect && provinsiSelect.tagName === 'SELECT') {
                provinsiSelect.addEventListener('change', function() {
                    const provinsiId = this.value;
                    loadKabupaten(provinsiId);
                    loadKecamatan('');
                });
            }
            
            if (kabupatenSelect && kabupatenSelect.tagName === 'SELECT') {
                kabupatenSelect.addEventListener('change', function() {
                    const kabupatenId = this.value;
                    loadKecamatan(kabupatenId);
                });
            }
            
            if (provinsiSelect) {
                const initialProvinsiId = selectedProvinsiId || provinsiSelect.value;
                if (initialProvinsiId) {
                    loadKabupaten(initialProvinsiId);
                }
            }
            
            if (kabupatenSelect && selectedKabupatenId) {
                loadKecamatan(selectedKabupatenId);
            }
        });
    </script>
    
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
</x-app-layout>