<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 tracking-tight">Data Partner</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Kelola data partner perusahaan</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 px-4 max-w-7xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            
            {{-- Header Card with Gradient --}}
            <div class="bg-gradient-to-r from-gray-50 to-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="text-sm font-semibold text-gray-600">Partner List</span>
                </div>
                
                <a href="{{ route('partners.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-xl text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Partner
                </a>
            </div>

            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="mx-6 mt-4 px-4 py-3 rounded-xl bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-700 text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="p-6">
                
                {{-- Filter Section --}}
                <div class="mb-6 bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl shadow-lg overflow-hidden">
                    <div class="px-5 py-3 bg-white/10 border-b border-white/20 flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            <span class="font-semibold text-white">Filter Data</span>
                        </div>
                        <button type="button" 
                                onclick="toggleFilter()" 
                                class="text-sm text-white/80 hover:text-white flex items-center gap-1 transition-colors">
                            <svg id="filterIcon" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                            <span id="filterText">Sembunyikan Filter</span>
                        </button>
                    </div>

                    <form method="GET" action="{{ route('partners.index') }}" id="filterForm" class="p-5 space-y-4">
                        {{-- Row 1: Search & Status --}}
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    🔍 Pencarian
                                </label>
                                <input type="text" 
                                       name="search" 
                                       value="{{ request('search') }}"
                                       placeholder="Cari kode, nama, email..."
                                       class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 placeholder-gray-400 focus:ring-2 focus:ring-white focus:border-white transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    📊 Status Partner
                                </label>
                                <select name="status_partner" class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                    <option value="">Semua Status</option>
                                    @foreach($statusOptions as $value => $label)
                                        <option value="{{ $value }}" {{ request('status_partner') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    🔘 Status Aktif
                                </label>
                                <select name="is_active" class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                    <option value="">Semua</option>
                                    <option value="aktif" {{ request('is_active') == 'aktif' ? 'selected' : '' }}>✅ Aktif</option>
                                    <option value="nonaktif" {{ request('is_active') == 'nonaktif' ? 'selected' : '' }}>❌ Nonaktif</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    ⏳ Partner Temporary
                                </label>
                                <select name="partner_temporary" class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                    <option value="">Semua</option>
                                    <option value="YES" {{ request('partner_temporary') == 'YES' ? 'selected' : '' }}>Ya</option>
                                    <option value="NO" {{ request('partner_temporary') == 'NO' ? 'selected' : '' }}>Tidak</option>
                                </select>
                            </div>
                        </div>

                        {{-- Row 2: SBU & Wilayah --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @if(auth()->user()->isAdmin())
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    🏢 SBU
                                </label>
                                <select name="sbu_koordinator_id" class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                    <option value="">Semua SBU</option>
                                    @foreach($sbus as $sbu)
                                        <option value="{{ $sbu->id }}" {{ request('sbu_koordinator_id') == $sbu->id ? 'selected' : '' }}>{{ $sbu->nama_sbu }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    📍 Provinsi
                                </label>
                                <select name="provinsi_id" id="provinsi_filter" class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                    <option value="">Semua Provinsi</option>
                                    @foreach($provinsis as $provinsi)
                                        <option value="{{ $provinsi->id }}" {{ request('provinsi_id') == $provinsi->id ? 'selected' : '' }}>{{ $provinsi->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    🏙️ Kabupaten
                                </label>
                                <select name="kabupaten_id" id="kabupaten_filter" class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                    <option value="">Semua Kabupaten</option>
                                    @foreach($kabupatens as $kabupaten)
                                        <option value="{{ $kabupaten->id }}" {{ request('kabupaten_id') == $kabupaten->id ? 'selected' : '' }}>{{ $kabupaten->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Row 3: Tanggal --}}
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    📅 Bergabung Dari
                                </label>
                                <input type="date" name="mulai_bergabung_from" value="{{ request('mulai_bergabung_from') }}" class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 focus:ring-2 focus:ring-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    📅 Bergabung Sampai
                                </label>
                                <input type="date" name="mulai_bergabung_to" value="{{ request('mulai_bergabung_to') }}" class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 focus:ring-2 focus:ring-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    📅 Kontrak Berlaku
                                </label>
                                <input type="date" name="masa_berlaku_from" value="{{ request('masa_berlaku_from') }}" class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 focus:ring-2 focus:ring-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-white/80 uppercase tracking-wide mb-1.5">
                                    📅 Kontrak Hingga
                                </label>
                                <input type="date" name="masa_berlaku_to" value="{{ request('masa_berlaku_to') }}" class="w-full px-4 py-2.5 bg-white/95 backdrop-blur border border-white/30 rounded-xl text-sm text-gray-800 focus:ring-2 focus:ring-white">
                            </div>
                        </div>

                        {{-- Row 4: Quick Filters & Actions --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <div class="flex flex-wrap items-center gap-4">
                                <label class="inline-flex items-center gap-2 text-sm text-white/80">
                                    <input type="checkbox" name="kontrak_hampir_habis" value="1" {{ request('kontrak_hampir_habis') ? 'checked' : '' }} class="rounded border-white/30 bg-white/20 text-blue-600 focus:ring-white">
                                    <span>⚠️ Hampir Habis (30 hari)</span>
                                </label>
                                <label class="inline-flex items-center gap-2 text-sm text-white/80">
                                    <input type="checkbox" name="kontrak_expired" value="1" {{ request('kontrak_expired') ? 'checked' : '' }} class="rounded border-white/30 bg-white/20 text-blue-600 focus:ring-white">
                                    <span>❌ Expired</span>
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <select name="per_page" class="border border-white/30 bg-white/95 backdrop-blur rounded-lg px-3 py-2 text-sm text-gray-800 focus:ring-2 focus:ring-white">
                                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                </select>
                                <button type="submit" class="bg-white text-blue-700 hover:bg-gray-100 px-5 py-2 rounded-xl text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                                    Terapkan Filter
                                </button>
                                <a href="{{ route('partners.index') }}" class="bg-white/20 backdrop-blur hover:bg-white/30 text-white px-5 py-2 rounded-xl text-sm font-semibold transition-all">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- Active Filters Badge --}}
                @php
                    $hasFilters = request()->anyFilled([
                        'search', 'status_partner', 'is_active', 'sbu_koordinator_id', 
                        'provinsi_id', 'kabupaten_id', 'keanggotaan_id', 
                        'mulai_bergabung_from', 'mulai_bergabung_to', 
                        'masa_berlaku_from', 'masa_berlaku_to', 
                        'kontrak_hampir_habis', 'kontrak_expired',
                        'partner_temporary'
                    ]);
                @endphp

                @if($hasFilters)
                    <div class="mb-5 p-3 bg-blue-50 border border-blue-200 rounded-xl flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm text-blue-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Filter aktif diterapkan</span>
                        </div>
                        <a href="{{ route('partners.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            ✕ Hapus semua filter
                        </a>
                    </div>
                @endif

                {{-- Table --}}
                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Partner</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Wilayah</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">SBU</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Kontrak</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Masa Berlaku</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($partners as $partner)
                                @php
                                    $today = \Carbon\Carbon::today();
                                    $endDate = $partner->masa_berlaku_kontrak_sampai ? \Carbon\Carbon::parse($partner->masa_berlaku_kontrak_sampai) : null;
                                    $sisaHari = $endDate ? $today->diffInDays($endDate, false) : null;
                                    
                                    if ($endDate) {
                                        if ($today > $endDate) {
                                            $warnaSisa = 'bg-red-100 text-red-700';
                                            $sisaText = abs($sisaHari) . ' hari (Expired)';
                                        } elseif ($sisaHari <= 30) {
                                            $warnaSisa = 'bg-yellow-100 text-yellow-700';
                                            $sisaText = $sisaHari . ' hari';
                                        } else {
                                            $warnaSisa = 'bg-green-100 text-green-700';
                                            $sisaText = $sisaHari . ' hari';
                                        }
                                    }
                                @endphp
                                <tr class="hover:bg-blue-50/30 transition-colors duration-150">
                                    <td class="px-4 py-3">
                                        <span class="font-mono text-sm font-semibold text-gray-800">{{ $partner->kode_partner }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-gray-800">{{ $partner->nama_perusahaan }}</div>
                                        <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $partner->email }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col text-xs text-gray-600">
                                            <span class="font-medium">{{ $partner->kabupaten->nama ?? '-' }}</span>
                                            <span class="text-gray-400">{{ $partner->provinsi->nama ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-purple-100 text-purple-700 rounded-lg text-xs font-medium">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            {{ $partner->sbuKoordinator->nama_sbu ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col text-xs">
                                            <span class="text-gray-600">{{ $partner->masa_berlaku_kontrak_dari ? \Carbon\Carbon::parse($partner->masa_berlaku_kontrak_dari)->format('d M Y') : '-' }}</span>
                                            <span class="text-gray-400">→</span>
                                            <span class="text-gray-600">{{ $endDate ? $endDate->format('d M Y') : '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($endDate)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ $warnaSisa ?? '' }}">
                                                📅 {{ $sisaText ?? '-' }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col gap-1.5">
                                            @if($partner->is_active)
                                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-semibold w-fit">
                                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-semibold w-fit">
                                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                                    Nonaktif
                                                </span>
                                            @endif
                                            <span class="text-xs text-gray-500">{{ ucfirst($partner->status_partner) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('partners.show', $partner) }}" 
                                               class="p-2 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg transition-all" title="Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('partners.edit', $partner) }}" 
                                               class="p-2 bg-amber-50 hover:bg-amber-100 text-amber-600 rounded-lg transition-all" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Yakin hapus partner ini?')" class="inline">
                                                @csrf 
                                                @method('DELETE')
                                                <button type="submit" class="p-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-all" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7H5M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M10 11v6M14 11v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <p class="mt-2 text-gray-500 font-medium">Belum ada data partner</p>
                                        <p class="text-sm text-gray-400 mt-1">Klik tombol "Tambah Partner" untuk menambahkan</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $partners->links() }}
                </div>

            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const provinsiFilter = document.getElementById('provinsi_filter');
        const kabupatenFilter = document.getElementById('kabupaten_filter');
        
        if (!provinsiFilter || !kabupatenFilter) return;
        
        const allKabupatens = @json($allKabupatens ?? collect());
        const selectedKabupatenId = "{{ request('kabupaten_id', '') }}";
        
        function loadKabupaten(provinsiId) {
            kabupatenFilter.innerHTML = '<option value="">Semua Kabupaten</option>';
            
            if (provinsiId && allKabupatens.length > 0) {
                const filtered = allKabupatens.filter(kab => kab.parent_id == provinsiId);
                filtered.forEach(kab => {
                    const option = document.createElement('option');
                    option.value = kab.id;
                    option.textContent = kab.nama;
                    if (kab.id == selectedKabupatenId) {
                        option.selected = true;
                    }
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
    });
    
    function toggleFilter() {
        const form = document.getElementById('filterForm');
        const icon = document.getElementById('filterIcon');
        const text = document.getElementById('filterText');
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>';
            text.textContent = 'Sembunyikan Filter';
        } else {
            form.style.display = 'none';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>';
            text.textContent = 'Tampilkan Filter';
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
    </script>
</x-app-layout>