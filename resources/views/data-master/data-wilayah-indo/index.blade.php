@php
    $isAdminPusat = auth()->user()->hasRole('admin_pusat') || auth()->user()->isAdmin();
    $isAdminProyek = auth()->user()->hasRole('admin_proyek');
    $isSbu = auth()->user()->hasRole('sbu_koordinator');
    $isPartner = auth()->user()->hasRole('partner');
    
    $canModify = $isAdminPusat;
    
    if ($isPartner) {
        $viewMode = 'tree';
        $wilayahId = auth()->user()->partner->provinsi_id ?? null;
        $partnerWilayahIds = $wilayahId ? [$wilayahId] : [];
    } else {
        $partnerWilayahIds = [];
    }
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3 mt-3">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <h2 class="font-bold text-xl text-gray-800 tracking-tight">Data Wilayah Indonesia</h2>
        </div>
    </x-slot>

    {{-- INLINE STYLES --}}
    <style>
        /* Base styles */
        .wilayah-badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
        }
        .badge-provinsi  { background:#dbeafe; color:#1d4ed8; }
        .badge-kabkota   { background:#dcfce7; color:#15803d; }
        .badge-kecamatan { background:#fef9c3; color:#854d0e; }
        .badge-kabupaten { background:#f3e8ff; color:#7e22ce; }
        .badge-kota      { background:#ffe4e6; color:#be123c; }

        /* Stat Cards */
        .stat-card {
            background: linear-gradient(135deg,var(--from),var(--to));
            border-radius:14px;
            padding:20px 24px;
            color:#fff;
            box-shadow:0 4px 18px -4px rgba(0,0,0,.18);
            position:relative;
            overflow:hidden;
        }
        .stat-card::after {
            content:'';
            position:absolute;
            right:-20px; top:-20px;
            width:90px; height:90px;
            border-radius:50%;
            background:rgba(255,255,255,.12);
        }

        /* Tree View */
        .tree-prov {
            border-left: 4px solid #3b82f6;
            border-radius: 10px;
            background: #f8faff;
            transition: box-shadow .2s;
        }
        .tree-prov:hover { box-shadow: 0 4px 20px -4px rgba(59,130,246,.15); }
        .tree-kab  { border-left: 3px solid #22c55e; border-radius: 8px; background:#f0fdf4; }
        .tree-kec  { border-left: 2px solid #f59e0b; border-radius:6px; background:#fffbeb; }

        /* Buttons */
        .btn-edit   { color:#d97706; font-size:12px; padding:4px 10px; border:1px solid #fcd34d; border-radius:6px; background:#fefce8; transition:.2s; display:inline-flex; align-items:center; gap:4px; }
        .btn-edit:hover { background:#fef08a; }
        .btn-del    { color:#dc2626; font-size:12px; padding:4px 10px; border:1px solid #fca5a5; border-radius:6px; background:#fff1f1; transition:.2s; display:inline-flex; align-items:center; gap:4px; }
        .btn-del:hover  { background:#fee2e2; }

        /* Search & Filter */
        .search-box {
            border:1.5px solid #e2e8f0;
            border-radius:10px;
            padding:9px 14px 9px 40px;
            font-size:14px;
            width:100%;
            min-width:200px;
            transition: border-color .2s, box-shadow .2s;
            background:#fff;
        }
        .search-box:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1); }

        .tab-btn {
            padding:7px 18px;
            border-radius:8px;
            font-size:13px;
            font-weight:600;
            border:1.5px solid transparent;
            cursor:pointer;
            transition:.2s;
            display:inline-flex;
            align-items:center;
            gap:6px;
        }
        .tab-btn.active  { background:#3b82f6; color:#fff; border-color:#3b82f6; }
        .tab-btn.inactive { background:#f1f5f9; color:#64748b; border-color:#e2e8f0; }
        .tab-btn.inactive:hover { background:#e2e8f0; }

        .filter-select {
            border:1.5px solid #e2e8f0;
            border-radius:8px;
            padding:8px 12px;
            font-size:13px;
            background:#fff;
            transition:.2s;
        }
        .filter-select:focus { outline:none; border-color:#3b82f6; }

        /* Table */
        .wilayah-table { width:100%; border-collapse:collapse; }
        .wilayah-table th {
            background:#f8fafc;
            text-align:left;
            padding:11px 16px;
            font-size:12px;
            font-weight:700;
            color:#64748b;
            letter-spacing:.6px;
            text-transform:uppercase;
            border-bottom:2px solid #e2e8f0;
        }
        .wilayah-table td {
            padding:12px 16px;
            font-size:14px;
            border-bottom:1px solid #f1f5f9;
            color:#374151;
            vertical-align:middle;
        }
        .wilayah-table tr:hover td { background:#f8faff; }

        /* Responsive Table */
        @media (max-width: 768px) {
            .wilayah-table th, 
            .wilayah-table td {
                padding:10px 12px;
                font-size:12px;
            }
            .wilayah-table th:last-child,
            .wilayah-table td:last-child {
                min-width:100px;
            }
        }

        /* Pagination */
        .pagination-wrap nav > div:first-child { display:none; }
        .pagination-wrap nav .flex { gap:4px; flex-wrap:wrap; justify-content:center; }
        .pagination-wrap nav span[aria-current] > span,
        .pagination-wrap nav a {
            border-radius: 7px;
            font-size: 13px;
            padding: 5px 12px;
            display:inline-block;
        }

        /* Chevron */
        .chevron { transition: transform .3s; }
        .chevron.open { transform: rotate(180deg); }

        /* Empty State */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: #9ca3af;
        }
        .empty-state svg { margin: 0 auto 12px; opacity: .4; }

        /* Responsive Wrapper */
        @media (max-width: 768px) {
            .mobile-stack {
                flex-direction: column;
                align-items: stretch !important;
            }
            .mobile-stack > * {
                width: 100%;
            }
            .filter-group {
                flex-wrap: wrap;
            }
            .filter-group > * {
                flex: 1;
                min-width: 120px;
            }
            .stat-card {
                padding: 16px 20px;
            }
            .stat-card .text-3xl {
                font-size: 1.75rem;
            }
        }
    </style>

    <div class="py-4 md:py-6">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 space-y-4 md:space-y-5">

            {{-- STATS CARDS - Responsive Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-4">
                {{-- Provinsi --}}
                <div class="stat-card" style="--from:#2563eb;--to:#4f46e5">
                    <div class="text-xs font-semibold uppercase tracking-widest opacity-80 mb-1">Provinsi</div>
                    @if($isSbu)
                        <div class="text-2xl md:text-3xl font-black">{{ $stats['provinsi'] ?? 0 }}</div>
                        <div class="text-xs opacity-70 mt-1">provinsi dalam naungan</div>
                    @elseif($isPartner)
                        <div class="text-lg md:text-2xl font-black break-words">{{ $provinsi->first()->nama ?? 'Belum ada provinsi' }}</div>
                        <div class="text-xs opacity-70 mt-1">Kode: {{ $provinsi->first()->id ?? '-' }}</div>
                    @else
                        <div class="text-2xl md:text-3xl font-black">{{ $stats['provinsi'] ?? 0 }}</div>
                        <div class="text-xs opacity-70 mt-1">total provinsi terdaftar</div>
                    @endif
                </div>

                {{-- Kabupaten/Kota --}}
                <div class="stat-card" style="--from:#16a34a;--to:#0d9488">
                    <div class="text-xs font-semibold uppercase tracking-widest opacity-80 mb-1">Kabupaten / Kota</div>
                    @if($isPartner)
                        <div class="text-lg md:text-2xl font-black break-words">{{ $provinsi->first()->children->first()->nama ?? 'Belum ada kab/kota' }}</div>
                        <div class="text-xs opacity-70 mt-1">Kode: {{ $provinsi->first()->children->first()->id ?? '-' }}</div>
                    @else
                        <div class="text-2xl md:text-3xl font-black">{{ $stats['kabkota'] ?? 0 }}</div>
                        <div class="text-xs opacity-70 mt-1">total kab/kota terdaftar</div>
                    @endif
                </div>

                {{-- Kecamatan --}}
                <div class="stat-card" style="--from:#d97706;--to:#dc2626">
                    <div class="text-xs font-semibold uppercase tracking-widest opacity-80 mb-1">Kecamatan</div>
                    @if($isPartner)
                        <div class="text-2xl md:text-3xl font-black">{{ $provinsi->first()->children->first()->children->count() ?? 0 }}</div>
                        <div class="text-xs opacity-70 mt-1">total kecamatan milik anda</div>
                    @else
                        <div class="text-2xl md:text-3xl font-black">{{ $stats['kecamatan'] ?? 0 }}</div>
                        <div class="text-xs opacity-70 mt-1">total kecamatan terdaftar</div>
                    @endif
                </div>
            </div>

            {{-- MAIN CARD --}}
            <div class="bg-white shadow-sm rounded-2xl overflow-hidden border border-gray-100">

                {{-- TOP BAR - Responsive --}}
                <div class="px-4 md:px-6 py-4 border-b border-gray-100">
                    <div class="flex flex-col lg:flex-row gap-3 items-start lg:items-center justify-between">
                        {{-- View Toggle --}}
                        <div class="flex items-center gap-2 flex-wrap">
                            @if(!$isPartner and !$isSbu)
                                <a href="{{ request()->fullUrlWithQuery(['view' => 'tree']) }}"
                                   class="tab-btn {{ $viewMode === 'tree' ? 'active' : 'inactive' }}">
                                    🌳 Pohon
                                </a>
                                <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}"
                                   class="tab-btn {{ $viewMode === 'table' ? 'active' : 'inactive' }}">
                                    📋 Tabel
                                </a>
                            @endif
                        </div>

                        {{-- Filters & Actions --}}
                        <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                            {{-- SEARCH & FILTER FORM --}}
                            @if(!$isPartner)
                                <form method="GET" action="{{ route('wilayah.index') }}" id="filterForm"
                                      class="flex flex-wrap gap-2 items-center">
                                    <input type="hidden" name="view" value="{{ $viewMode }}">

                                    {{-- Search Input --}}
                                    <div class="relative flex-1 sm:flex-none">
                                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                                        </svg>
                                        <input type="text" name="search" value="{{ $search }}"
                                               class="search-box !pl-10"
                                               placeholder="Cari wilayah..."
                                               oninput="debounceSubmit(this)">
                                    </div>

                                    {{-- Sort Dropdown Responsive --}}
                                    @php
                                        $sortBy  = request('sort', 'nama');
                                        $sortDir = request('dir', 'asc');
                                        $nextDir = $sortDir === 'asc' ? 'desc' : 'asc';
                                    @endphp
                                    <div class="flex items-center gap-1 border border-gray-200 rounded-lg overflow-hidden bg-gray-50">
                                        <span class="text-[11px] text-gray-400 font-semibold px-2">Urut:</span>
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'nama', 'dir' => ($sortBy === 'nama' ? $nextDir : 'asc')]) }}"
                                           class="px-3 py-2 text-xs font-semibold transition flex items-center gap-1
                                           {{ $sortBy === 'nama' ? 'bg-blue-600 text-white' : 'text-gray-500 hover:bg-gray-100' }}">
                                            Nama
                                            @if($sortBy === 'nama')
                                                <span>{{ $sortDir === 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'id', 'dir' => ($sortBy === 'id' ? $nextDir : 'asc')]) }}"
                                           class="px-3 py-2 text-xs font-semibold transition flex items-center gap-1 border-l border-gray-200
                                           {{ $sortBy === 'id' ? 'bg-blue-600 text-white' : 'text-gray-500 hover:bg-gray-100' }}">
                                            Kode
                                            @if($sortBy === 'id')
                                                <span>{{ $sortDir === 'asc' ? '↑' : '↓' }}</span>
                                            @endif
                                        </a>
                                    </div>
                                </form>
                            @endif

                            {{-- Action Buttons --}}
                            @if($canModify)
                                <div class="flex gap-2">
                                    <button onclick="document.getElementById('importModal').classList.remove('hidden')"
                                            class="flex items-center gap-1.5 px-3 md:px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition border border-slate-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        <span class="hidden sm:inline">Import</span>
                                    </button>

                                    <button onclick="openCreateModal()"
                                            class="flex items-center gap-1.5 px-3 md:px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span class="hidden sm:inline">Tambah</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Additional Filters (di bawah untuk mobile) --}}
                    @if(!$isPartner && ($viewMode === 'tree' || $viewMode === 'table'))
                        <div class="mt-3 flex flex-wrap gap-2">
                            @if($viewMode === 'tree')
                                <form method="GET" action="{{ route('wilayah.index') }}" id="treeFilterForm" class="inline">
                                    <input type="hidden" name="view" value="tree">
                                    <input type="hidden" name="search" value="{{ $search }}">
                                    <input type="hidden" name="sort" value="{{ $sortBy }}">
                                    <input type="hidden" name="dir" value="{{ $sortDir }}">
                                    <select name="provinsi_id" class="filter-select text-sm" onchange="this.form.submit()">
                                        <option value="">Semua Provinsi</option>
                                        @foreach($provinsiList as $p)
                                            <option value="{{ $p->id }}" {{ $filterProv == $p->id ? 'selected' : '' }}>
                                                {{ $p->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif

                            @if($viewMode === 'table')
                                <form method="GET" action="{{ route('wilayah.index') }}" id="tableFilterForm" class="flex flex-wrap gap-2">
                                    <input type="hidden" name="view" value="table">
                                    <input type="hidden" name="search" value="{{ $search }}">
                                    <input type="hidden" name="sort" value="{{ $sortBy }}">
                                    <input type="hidden" name="dir" value="{{ $sortDir }}">
                                    
                                    <select name="tipe" class="filter-select text-sm" onchange="this.form.submit()">
                                        <option value="">Semua Tipe</option>
                                        <option value="provinsi"  {{ $filterTipe === 'provinsi'  ? 'selected' : '' }}>Provinsi</option>
                                        <option value="kabkota"   {{ $filterTipe === 'kabkota'   ? 'selected' : '' }}>Kab/Kota</option>
                                        <option value="kecamatan" {{ $filterTipe === 'kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                                    </select>

                                    <select name="provinsi_id" class="filter-select text-sm" onchange="this.form.submit()">
                                        <option value="">Semua Provinsi</option>
                                        @foreach($provinsiList as $p)
                                            <option value="{{ $p->id }}" {{ $filterProv == $p->id ? 'selected' : '' }}>
                                                {{ $p->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif

                            {{-- Reset Filter --}}
                            @if($search || $filterTipe || $filterProv)
                                <a href="{{ route('wilayah.index', ['view' => $viewMode]) }}"
                                   class="text-xs text-gray-400 hover:text-red-500 transition px-2 py-1.5 rounded-lg hover:bg-red-50 border border-dashed border-gray-200 inline-flex items-center gap-1">
                                    ✕ Reset
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- SUCCESS ALERT --}}
                @if(session('success'))
                    <div class="mx-4 md:mx-6 mt-4 px-4 py-3 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- ERROR ALERT --}}
                @if($errors->any())
                    <div class="mx-4 md:mx-6 mt-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        @foreach($errors->all() as $error)
                            <div>⚠ {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                {{-- MAIN CONTENT --}}
                <div class="p-4 md:p-6">

                    {{-- TREE VIEW --}}
                    @if($viewMode === 'tree')
                        @if($provinsi->isEmpty())
                            <div class="empty-state">
                                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6-3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                                <p class="font-semibold text-gray-500 mt-2">
                                    @if($isPartner) Anda belum memiliki wilayah yang terdaftar @else Tidak ada data ditemukan @endif
                                </p>
                                <p class="text-sm text-gray-400">
                                    @if($isPartner) Silakan hubungi administrator @else Coba ubah kata kunci pencarian @endif
                                </p>
                            </div>
                        @else
                            @foreach($provinsi as $prov)
                                <div class="tree-prov border mb-4 p-0 overflow-hidden">
                                    {{-- PROVINSI HEADER --}}
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between px-4 md:px-5 py-3 md:py-4 cursor-pointer select-none gap-2"
                                         onclick="toggleProv('prov-{{ $prov->id }}', this)">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <svg class="w-4 h-4 chevron text-blue-400 shrink-0 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                            <span class="font-bold text-blue-700 text-sm md:text-[15px]">{{ $prov->nama }}</span>
                                            <span class="font-mono text-[10px] md:text-[11px] font-semibold px-2 py-0.5 rounded-md bg-blue-100 text-blue-600">{{ $prov->id }}</span>
                                            <span class="text-xs text-gray-400">({{ $prov->children->count() }} kab/kota)</span>
                                        </div>
                                        
                                        @if($canModify)
                                            <div class="flex gap-2 ml-6 sm:ml-0" onclick="event.stopPropagation()">
                                                <button onclick="openEditModal('{{ $prov->id }}','{{ addslashes($prov->nama) }}','','provinsi','')"
                                                        class="btn-edit text-xs">✎ Edit</button>
                                                <form action="{{ route('admin.wilayah.destroy', $prov->id) }}" method="POST"
                                                      onsubmit="return confirmDelete('{{ $prov->nama }}')" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button class="btn-del text-xs">🗑 Hapus</button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- KABUPATEN LIST --}}
                                    <div id="prov-{{ $prov->id }}"
                                         class="{{ $search ? '' : 'hidden' }} px-4 md:px-5 pb-4 space-y-3 border-t border-blue-100 pt-4 bg-white">

                                        @if($prov->children->isEmpty())
                                            <p class="text-xs text-gray-400 italic">Belum ada kabupaten/kota</p>
                                        @endif

                                        @foreach($prov->children as $kab)
                                            <div class="tree-kab border p-0 overflow-hidden">
                                                {{-- KABUPATEN HEADER --}}
                                                <div class="flex flex-col sm:flex-row sm:items-center justify-between px-3 md:px-4 py-2 md:py-3 cursor-pointer select-none gap-2"
                                                     onclick="toggleKab('kab-{{ $kab->id }}', this)">
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <svg class="w-3.5 h-3.5 chevron text-green-500 shrink-0 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                        </svg>
                                                        <span class="font-semibold text-gray-800 text-sm">{{ $kab->nama_lengkap }}</span>
                                                        <span class="font-mono text-[10px] font-semibold px-2 py-0.5 rounded-md bg-green-100 text-green-700">{{ $kab->id }}</span>
                                                        <span class="text-xs text-gray-400">({{ $kab->children->count() }} kecamatan)</span>
                                                    </div>
                                                    
                                                    @if($canModify)
                                                        <div class="flex gap-2 ml-6 sm:ml-0" onclick="event.stopPropagation()">
                                                            <button onclick="openEditModal('{{ $kab->id }}','{{ addslashes($kab->nama) }}','{{ $kab->parent_id }}','kabkota','{{ $kab->jenis }}')"
                                                                    class="btn-edit text-xs">✎ Edit</button>
                                                            <form action="{{ route('admin.wilayah.destroy', $kab->id) }}" method="POST"
                                                                  onsubmit="return confirmDelete('{{ $kab->nama }}')" class="inline">
                                                                @csrf @method('DELETE')
                                                                <button class="btn-del text-xs">🗑 Hapus</button>
                                                            </form>
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- KECAMATAN LIST --}}
                                                <div id="kab-{{ $kab->id }}"
                                                     class="{{ $search ? '' : 'hidden' }} border-t border-green-100 bg-white px-3 md:px-4 py-3">
                                                    @if($kab->children->isEmpty())
                                                        <p class="text-xs text-gray-400 italic">Belum ada kecamatan</p>
                                                    @else
                                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                                                            @foreach($kab->children as $kec)
                                                                <div class="tree-kec px-3 py-2 flex items-center justify-between gap-2">
                                                                    <div class="flex items-center gap-1.5 min-w-0">
                                                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 shrink-0"></span>
                                                                        <span class="text-xs text-gray-700 truncate">{{ $kec->nama }}</span>
                                                                        <span class="font-mono text-[10px] text-gray-400 shrink-0">{{ $kec->id }}</span>
                                                                    </div>
                                                                    
                                                                    @if($canModify)
                                                                        <div class="flex gap-1 shrink-0">
                                                                            <button onclick="openEditModal('{{ $kec->id }}','{{ addslashes($kec->nama) }}','{{ $kec->parent_id }}','kecamatan','')"
                                                                                    class="btn-edit !px-2 !py-1 !text-[10px]">Edit</button>
                                                                            <form action="{{ route('admin.wilayah.destroy', $kec->id) }}" method="POST"
                                                                                  onsubmit="return confirmDelete('{{ $kec->nama }}')" class="inline">
                                                                                @csrf @method('DELETE')
                                                                                <button class="btn-del !px-2 !py-1 !text-[10px]">Hapus</button>
                                                                            </form>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach

                            {{-- PAGINATION --}}
                            @if(!$isPartner)
                                <div class="pagination-wrap mt-6">
                                    {{ $provinsi->links() }}
                                </div>
                            @endif
                        @endif

                    {{-- TABLE VIEW --}}
                    @else
                        @if($wilayahPaginated->isEmpty())
                            <div class="empty-state">
                                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M3 10h18M3 14h18M3 6h18M3 18h18"/>
                                </svg>
                                <p class="font-semibold text-gray-500 mt-2">Tidak ada data ditemukan</p>
                                <p class="text-sm text-gray-400">Coba ubah filter atau kata kunci pencarian</p>
                            </div>
                        @else
                            <div class="overflow-x-auto rounded-xl border border-gray-100">
                                <table class="wilayah-table">
                                    <thead>
                                        <tr>
                                            <th width="50">#</th>
                                            <th>Kode</th>
                                            <th>Nama Wilayah</th>
                                            <th>Tipe</th>
                                            <th>Jenis</th>
                                            <th>Parent</th>
                                            @if($canModify)<th width="130">Aksi</th>@endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($wilayahPaginated as $i => $w)
                                            <tr>
                                                <td class="text-gray-400 text-xs">{{ $wilayahPaginated->firstItem() + $i }}</td>
                                                <td><span class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded-md">{{ $w->id }}</span></td>
                                                <td class="font-medium break-words">{{ $w->tipe === 'kabkota' ? ($w->nama_lengkap ?? $w->nama) : $w->nama }}</td>
                                                <td><span class="wilayah-badge badge-{{ $w->tipe }}">{{ $w->tipe === 'kabkota' ? 'Kab/Kota' : ucfirst($w->tipe) }}</span></td>
                                                <td>@if($w->jenis)<span class="wilayah-badge badge-{{ $w->jenis }}">{{ ucfirst($w->jenis) }}</span>@else<span class="text-gray-300">—</span>@endif</td>
                                                <td class="text-sm text-gray-500">{{ $w->parent?->nama ?? '—' }}</td>
                                                @if($canModify)
                                                <td>
                                                    <div class="flex gap-1.5">
                                                        <button onclick="openEditModal('{{ $w->id }}','{{ addslashes($w->nama) }}','{{ $w->parent_id }}','{{ $w->tipe }}','{{ $w->jenis }}')"
                                                                class="btn-edit text-xs">Edit</button>
                                                        <form action="{{ route('admin.wilayah.destroy', $w->id) }}" method="POST"
                                                              onsubmit="return confirmDelete('{{ $w->nama }}')" class="inline">
                                                            @csrf @method('DELETE')
                                                            <button class="btn-del text-xs">Hapus</button>
                                                        </form>
                                                    </div>
                                                </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- PAGINATION INFO --}}
                            <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3">
                                <p class="text-sm text-gray-400 text-center sm:text-left">
                                    Menampilkan
                                    <span class="font-semibold text-gray-600">{{ $wilayahPaginated->firstItem() }}</span>–
                                    <span class="font-semibold text-gray-600">{{ $wilayahPaginated->lastItem() }}</span>
                                    dari <span class="font-semibold text-gray-600">{{ $wilayahPaginated->total() }}</span> data
                                </p>
                                <div class="pagination-wrap">
                                    {{ $wilayahPaginated->links() }}
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- IMPORT MODAL --}}
    <div id="importModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-auto overflow-hidden">
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="font-bold text-gray-800">Import Wilayah dari Excel</h3>
                <button onclick="document.getElementById('importModal').classList.add('hidden')"
                        class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form action="{{ route('admin.wilayah.import') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">File Excel (.xlsx / .xls)</label>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-blue-400 transition cursor-pointer"
                         onclick="document.getElementById('importFile').click()">
                        <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <p class="text-sm text-gray-400" id="importFileLabel">Klik untuk pilih file</p>
                        <input type="file" id="importFile" name="file" accept=".xlsx,.xls" required class="hidden"
                               onchange="document.getElementById('importFileLabel').textContent = this.files[0].name">
                    </div>
                </div>
                <div class="flex gap-3 justify-end">
                    <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')"
                            class="px-4 py-2 rounded-lg text-sm font-semibold bg-gray-100 text-gray-600 hover:bg-gray-200 transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg text-sm font-semibold bg-blue-600 text-white hover:bg-blue-700 transition shadow-sm">
                        Upload & Import
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- INCLUDE FORM MODAL --}}
    @include('data-master.data-wilayah-indo.form')

    <script>
        let debounceTimer;
        function debounceSubmit(input) {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                input.closest('form').submit();
            }, 500);
        }

        function toggleProv(id, headerEl) {
            const panel = document.getElementById(id);
            const chevron = headerEl.querySelector('.chevron');
            const isHidden = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !isHidden);
            if (chevron) chevron.classList.toggle('open', isHidden);
        }

        function toggleKab(id, headerEl) {
            const panel = document.getElementById(id);
            const chevron = headerEl.querySelector('.chevron');
            const isHidden = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !isHidden);
            if (chevron) chevron.classList.toggle('open', isHidden);
        }

        function confirmDelete(name) {
            return confirm(`Yakin ingin menghapus "${name}"?\n\nSemua data turunannya juga akan ikut terhapus.`);
        }

        function openEditModal(id, nama, parentId, tipe, jenis) {
            if (typeof window._openEditModal === 'function') {
                window._openEditModal(id, nama, parentId, tipe, jenis);
            } else {
                const modal = document.getElementById('editModal');
                if (!modal) return alert('Modal edit tidak ditemukan.');
                modal.classList.remove('hidden');
                modal.querySelector('[name="nama"]').value = nama;
                if (modal.querySelector('[name="parent_id"]')) modal.querySelector('[name="parent_id"]').value = parentId;
                if (modal.querySelector('[name="jenis"]')) modal.querySelector('[name="jenis"]').value = jenis;
                const form = modal.querySelector('form');
                if (form && form.dataset.baseAction) {
                    form.action = form.dataset.baseAction.replace('__ID__', id);
                }
            }
        }

        function openCreateModal() {
            if (typeof window._openCreateModal === 'function') {
                window._openCreateModal();
            } else {
                const modal = document.getElementById('createModal');
                if (modal) modal.classList.remove('hidden');
            }
        }

        @if($search && $viewMode === 'tree')
            document.querySelectorAll('[id^="prov-"]').forEach(el => {
                el.classList.remove('hidden');
                const header = el.previousElementSibling;
                if (header) {
                    const chevron = header.querySelector('.chevron');
                    if (chevron) chevron.classList.add('open');
                }
            });
        @endif

        @if($isPartner)
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('[id^="prov-"]').forEach(el => {
                    el.classList.remove('hidden');
                    const header = el.previousElementSibling;
                    if (header) {
                        const chevron = header.querySelector('.chevron');
                        if (chevron) chevron.classList.add('open');
                    }
                });
                document.querySelectorAll('[id^="kab-"]').forEach(el => {
                    el.classList.remove('hidden');
                    const header = el.previousElementSibling;
                    if (header) {
                        const chevron = header.querySelector('.chevron');
                        if (chevron) chevron.classList.add('open');
                    }
                });
            });
        @endif
    </script>
</x-app-layout>