<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center shadow">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <h2 class="font-bold text-xl text-gray-800 tracking-tight">Master Wilayah Indonesia</h2>
        </div>
    </x-slot>

    {{-- INLINE STYLES --}}
    <style>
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

        .tree-prov {
            border-left: 4px solid #3b82f6;
            border-radius: 10px;
            background: #f8faff;
            transition: box-shadow .2s;
        }
        .tree-prov:hover { box-shadow: 0 4px 20px -4px rgba(59,130,246,.15); }
        .tree-kab  { border-left: 3px solid #22c55e; border-radius: 8px; background:#f0fdf4; }
        .tree-kec  { border-left: 2px solid #f59e0b; border-radius:6px; background:#fffbeb; }

        .btn-edit   { color:#d97706; font-size:12px; padding:3px 10px; border:1px solid #fcd34d; border-radius:6px; background:#fefce8; transition:.2s; }
        .btn-edit:hover { background:#fef08a; }
        .btn-del    { color:#dc2626; font-size:12px; padding:3px 10px; border:1px solid #fca5a5; border-radius:6px; background:#fff1f1; transition:.2s; }
        .btn-del:hover  { background:#fee2e2; }

        .search-box {
            border:1.5px solid #e2e8f0;
            border-radius:10px;
            padding:9px 14px 9px 40px;
            font-size:14px;
            width:260px;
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

        /* Pagination override */
        .pagination-wrap nav > div:first-child { display:none; }
        .pagination-wrap nav .flex { gap:4px; }
        .pagination-wrap nav span[aria-current] > span,
        .pagination-wrap nav a {
            border-radius: 7px;
            font-size: 13px;
            padding: 5px 12px;
        }

        /* Expand chevron */
        .chevron { transition: transform .3s; }
        .chevron.open { transform: rotate(180deg); }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: #9ca3af;
        }
        .empty-state svg { margin: 0 auto 12px; opacity: .4; }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-5">

            {{-- ============================================================
                 STATS CARDS
            ============================================================ --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                <div class="stat-card" style="--from:#2563eb;--to:#4f46e5">
                    <div class="text-xs font-semibold uppercase tracking-widest opacity-80 mb-1">Provinsi</div>
                    <div class="text-3xl font-black">{{ $stats['provinsi'] ?? 0 }}</div>
                    <div class="text-xs opacity-70 mt-1">total provinsi terdaftar</div>
                </div>

                <div class="stat-card" style="--from:#16a34a;--to:#0d9488">
                    <div class="text-xs font-semibold uppercase tracking-widest opacity-80 mb-1">Kabupaten / Kota</div>
                    <div class="text-3xl font-black">{{ $stats['kabkota'] ?? 0 }}</div>
                    <div class="text-xs opacity-70 mt-1">total kab/kota terdaftar</div>
                </div>

                <div class="stat-card" style="--from:#d97706;--to:#dc2626">
                    <div class="text-xs font-semibold uppercase tracking-widest opacity-80 mb-1">Kecamatan</div>
                    <div class="text-3xl font-black">{{ $stats['kecamatan'] ?? 0 }}</div>
                    <div class="text-xs opacity-70 mt-1">total kecamatan terdaftar</div>
                </div>

            </div>

            {{-- ============================================================
                 MAIN CARD
            ============================================================ --}}
            <div class="bg-white shadow-sm rounded-2xl overflow-hidden border border-gray-100">

                {{-- ---- TOP BAR ---- --}}
                <div class="px-6 py-4 border-b border-gray-100 flex flex-wrap gap-3 items-center justify-between">

                    <div class="flex items-center gap-2">
                        {{-- View Toggle --}}
                        <a href="{{ request()->fullUrlWithQuery(['view' => 'tree']) }}"
                           class="tab-btn {{ $viewMode === 'tree' ? 'active' : 'inactive' }}">
                            🌳 Pohon
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}"
                           class="tab-btn {{ $viewMode === 'table' ? 'active' : 'inactive' }}">
                            📋 Tabel
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">

                        {{-- SEARCH --}}
                        <form method="GET" action="{{ route('admin.wilayah.index') }}" id="filterForm"
                              class="flex flex-wrap gap-2 items-center">
                            <input type="hidden" name="view" value="{{ $viewMode }}">

                            {{-- Search --}}
                            <div class="relative">
                                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                                </svg>
                                <input type="text" name="search" value="{{ $search }}"
                                       class="search-box"
                                       placeholder="Cari nama atau kode wilayah…"
                                       oninput="debounceSubmit(this)">
                            </div>

                            {{-- Sort --}}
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

                            {{-- Filter Tipe (table only) --}}
                            @if($viewMode === 'table')
                            <select name="tipe" class="filter-select" onchange="this.form.submit()">
                                <option value="">Semua Tipe</option>
                                <option value="provinsi"  {{ $filterTipe === 'provinsi'  ? 'selected' : '' }}>Provinsi</option>
                                <option value="kabkota"   {{ $filterTipe === 'kabkota'   ? 'selected' : '' }}>Kab/Kota</option>
                                <option value="kecamatan" {{ $filterTipe === 'kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                            </select>

                            <select name="provinsi_id" class="filter-select" onchange="this.form.submit()">
                                <option value="">Semua Provinsi</option>
                                @foreach($provinsiList as $p)
                                    <option value="{{ $p->id }}" {{ $filterProv == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @endif

                            {{-- Reset --}}
                            @if($search || $filterTipe || $filterProv)
                            <a href="{{ route('admin.wilayah.index', ['view' => $viewMode]) }}"
                               class="text-xs text-gray-400 hover:text-red-500 transition px-2 py-1 rounded-lg hover:bg-red-50 border border-dashed border-gray-200">
                                ✕ Reset
                            </a>
                            @endif

                        </form>

                        {{-- IMPORT --}}
                        <button onclick="document.getElementById('importModal').classList.remove('hidden')"
                                class="flex items-center gap-1.5 px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition border border-slate-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Import
                        </button>

                        {{-- TAMBAH --}}
                        <button onclick="openCreateModal()"
                                class="flex items-center gap-1.5 px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Wilayah
                        </button>

                    </div>
                </div>

                {{-- SUCCESS ALERT --}}
                @if(session('success'))
                    <div class="mx-6 mt-4 px-4 py-3 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mx-6 mt-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        @foreach($errors->all() as $error)
                            <div>⚠ {{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="p-6">

                    {{-- ============================================================
                         TREE VIEW
                    ============================================================ --}}
                    @if($viewMode === 'tree')

                        @if($provinsi->isEmpty())
                            <div class="empty-state">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6-3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                                <p class="font-semibold text-gray-500 mt-2">Tidak ada data ditemukan</p>
                                <p class="text-sm text-gray-400">Coba ubah kata kunci pencarian</p>
                            </div>
                        @else

                            @foreach($provinsi as $prov)
                                <div class="tree-prov border mb-4 p-0 overflow-hidden">

                                    {{-- PROVINSI HEADER --}}
                                    <div class="flex items-center justify-between px-5 py-4 cursor-pointer select-none"
                                         onclick="toggleProv('prov-{{ $prov->id }}', this)">
                                        <div class="flex items-center gap-3">
                                            <svg class="w-4 h-4 chevron text-blue-400 shrink-0 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                            <span class="font-bold text-blue-700 text-[15px]">{{ $prov->nama }}</span>
                                            <span class="font-mono text-[11px] font-semibold px-2 py-0.5 rounded-md bg-blue-100 text-blue-600 tracking-wide">{{ $prov->id }}</span>
                                            <span class="text-xs text-gray-400">({{ $prov->children->count() }} kab/kota)</span>
                                        </div>
                                        <div class="flex gap-2" onclick="event.stopPropagation()">
                                            <button onclick="openEditModal('{{ $prov->id }}','{{ addslashes($prov->nama) }}','','provinsi','')"
                                                    class="btn-edit">Edit</button>
                                            <form action="{{ route('admin.wilayah.destroy', $prov->id) }}" method="POST"
                                                  onsubmit="return confirmDelete('{{ $prov->nama }}')">
                                                @csrf @method('DELETE')
                                                <button class="btn-del">Hapus</button>
                                            </form>
                                        </div>
                                    </div>

                                    {{-- KABUPATEN LIST --}}
                                    <div id="prov-{{ $prov->id }}"
                                         class="{{ $search ? '' : 'hidden' }} px-5 pb-4 space-y-3 border-t border-blue-100 pt-4 bg-white">

                                        @if($prov->children->isEmpty())
                                            <p class="text-xs text-gray-400 italic">Belum ada kabupaten/kota</p>
                                        @endif

                                        @foreach($prov->children as $kab)
                                            <div class="tree-kab border p-0 overflow-hidden">

                                                {{-- KABUPATEN HEADER --}}
                                                <div class="flex items-center justify-between px-4 py-3 cursor-pointer select-none"
                                                     onclick="toggleKab('kab-{{ $kab->id }}', this)">
                                                    <div class="flex items-center gap-2">
                                                        <svg class="w-3.5 h-3.5 chevron text-green-500 shrink-0 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                        </svg>
                                                        <span class="font-semibold text-gray-800 text-sm">{{ $kab->nama_lengkap }}</span>

                                                        <span class="font-mono text-[11px] font-semibold px-2 py-0.5 rounded-md bg-green-100 text-green-700 tracking-wide">{{ $kab->id }}</span>
                                                        @if($kab->jenis)
                                                            <span class="wilayah-badge badge-{{ $kab->jenis }}">{{ ucfirst($kab->jenis) }}</span>
                                                        @endif
                                                        <span class="text-xs text-gray-400">({{ $kab->children->count() }} kecamatan)</span>
                                                    </div>
                                                    <div class="flex gap-2" onclick="event.stopPropagation()">
                                                        <button onclick="openEditModal('{{ $kab->id }}','{{ addslashes($kab->nama) }}','{{ $kab->parent_id }}','kabkota','{{ $kab->jenis }}')"
                                                                class="btn-edit">Edit</button>
                                                        <form action="{{ route('admin.wilayah.destroy', $kab->id) }}" method="POST"
                                                              onsubmit="return confirmDelete('{{ $kab->nama }}')">
                                                            @csrf @method('DELETE')
                                                            <button class="btn-del">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>

                                                {{-- KECAMATAN LIST --}}
                                                <div id="kab-{{ $kab->id }}"
                                                     class="{{ $search ? '' : 'hidden' }} border-t border-green-100 bg-white px-4 py-3">

                                                    @if($kab->children->isEmpty())
                                                        <p class="text-xs text-gray-400 italic">Belum ada kecamatan</p>
                                                    @else
                                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-1.5">
                                                            @foreach($kab->children as $kec)
                                                                <div class="tree-kec px-3 py-2 flex items-center justify-between gap-2">
                                                                    <div class="flex items-center gap-1.5 min-w-0">
                                                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 shrink-0"></span>
                                                                        <span class="text-xs text-gray-700 truncate">{{ $kec->nama }}</span>
                                                                    </div>
                                                                    <div class="flex gap-1 shrink-0">
                                                                        <button onclick="openEditModal('{{ $kec->id }}','{{ addslashes($kec->nama) }}','{{ $kec->parent_id }}','kecamatan','')"
                                                                                class="btn-edit !px-2 !py-0.5 !text-[11px]">Edit</button>
                                                                        <form action="{{ route('admin.wilayah.destroy', $kec->id) }}" method="POST"
                                                                              onsubmit="return confirmDelete('{{ $kec->nama }}')">
                                                                            @csrf @method('DELETE')
                                                                            <button class="btn-del !px-2 !py-0.5 !text-[11px]">Hapus</button>
                                                                        </form>
                                                                    </div>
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
                            <div class="pagination-wrap mt-6">
                                {{ $provinsi->links() }}
                            </div>

                        @endif

                    {{-- ============================================================
                         TABLE VIEW
                    ============================================================ --}}
                    @else

                        @if($wilayahPaginated->isEmpty())
                            <div class="empty-state">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                            <th style="width:50px">#</th>
                                            <th>
                                                @php $sDir = (request('sort','nama') === 'id' && request('dir','asc') === 'asc') ? 'desc' : 'asc'; @endphp
                                                <a href="{{ request()->fullUrlWithQuery(['sort'=>'id','dir'=>$sDir]) }}"
                                                   class="inline-flex items-center gap-1 hover:text-blue-600 transition
                                                   {{ request('sort','nama') === 'id' ? 'text-blue-600' : '' }}">
                                                    Kode
                                                    <span class="text-[10px]">
                                                        @if(request('sort','nama') === 'id')
                                                            {{ request('dir','asc') === 'asc' ? '↑' : '↓' }}
                                                        @else
                                                            <span class="opacity-30">↕</span>
                                                        @endif
                                                    </span>
                                                </a>
                                            </th>
                                            <th>
                                                @php $sDir2 = (request('sort','nama') === 'nama' && request('dir','asc') === 'asc') ? 'desc' : 'asc'; @endphp
                                                <a href="{{ request()->fullUrlWithQuery(['sort'=>'nama','dir'=>$sDir2]) }}"
                                                   class="inline-flex items-center gap-1 hover:text-blue-600 transition
                                                   {{ request('sort','nama') === 'nama' ? 'text-blue-600' : '' }}">
                                                    Nama Wilayah
                                                    <span class="text-[10px]">
                                                        @if(request('sort','nama') === 'nama')
                                                            {{ request('dir','asc') === 'asc' ? '↑' : '↓' }}
                                                        @else
                                                            <span class="opacity-30">↕</span>
                                                        @endif
                                                    </span>
                                                </a>
                                            </th>
                                            <th>Tipe</th>
                                            <th>Jenis</th>
                                            <th>Parent</th>
                                            <th style="width:130px">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($wilayahPaginated as $i => $w)
                                            <tr>
                                                <td class="text-gray-400 text-xs">
                                                    {{ $wilayahPaginated->firstItem() + $i }}
                                                </td>
                                                <td>
                                                    <span class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded-md text-gray-600">
                                                        {{ $w->id }}
                                                    </span>
                                                </td>
                                                <td class="font-medium">
                                                    {{ $w->tipe === 'kabkota' ? ($w->nama_lengkap ?? $w->nama) : $w->nama }}
                                                </td>
                                                <td>
                                                    <span class="wilayah-badge badge-{{ $w->tipe }}">
                                                        {{ $w->tipe === 'kabkota' ? 'Kab/Kota' : ucfirst($w->tipe) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($w->jenis)
                                                        <span class="wilayah-badge badge-{{ $w->jenis }}">
                                                            {{ ucfirst($w->jenis) }}
                                                        </span>
                                                    @else
                                                        <span class="text-gray-300">—</span>
                                                    @endif
                                                </td>
                                                <td class="text-sm text-gray-500">
                                                    {{ $w->parent?->nama ?? '—' }}
                                                </td>
                                                <td>
                                                    <div class="flex gap-1.5">
                                                        <button onclick="openEditModal('{{ $w->id }}','{{ addslashes($w->nama) }}','{{ $w->parent_id }}','{{ $w->tipe }}','{{ $w->jenis }}')"
                                                                class="btn-edit">Edit</button>
                                                        <form action="{{ route('admin.wilayah.destroy', $w->id) }}" method="POST"
                                                              onsubmit="return confirmDelete('{{ $w->nama }}')">
                                                            @csrf @method('DELETE')
                                                            <button class="btn-del">Hapus</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- INFO + PAGINATION --}}
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                <p class="text-sm text-gray-400">
                                    Menampilkan
                                    <span class="font-semibold text-gray-600">{{ $wilayahPaginated->firstItem() }}</span>–<span class="font-semibold text-gray-600">{{ $wilayahPaginated->lastItem() }}</span>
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

    {{-- ============================================================
         IMPORT MODAL
    ============================================================ --}}
    <div id="importModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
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

    {{-- INCLUDE FORM MODAL (Create / Edit) --}}
    @include('data-master.data-wilayah-indo.form')

    {{-- ============================================================
         JAVASCRIPT
    ============================================================ --}}
    <script>
        /* --- Search debounce --- */
        let debounceTimer;
        function debounceSubmit(input) {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                document.getElementById('filterForm').submit();
            }, 500);
        }

        /* --- Tree toggles --- */
        function toggleProv(id, headerEl) {
            const panel = document.getElementById(id);
            const chevron = headerEl.querySelector('.chevron');
            const isHidden = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !isHidden);
            chevron.classList.toggle('open', isHidden);
        }

        function toggleKab(id, headerEl) {
            const panel = document.getElementById(id);
            const chevron = headerEl.querySelector('.chevron');
            const isHidden = panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !isHidden);
            chevron.classList.toggle('open', isHidden);
        }

        /* --- Delete confirm --- */
        function confirmDelete(name) {
            return confirm(`Yakin ingin menghapus "${name}"?\n\nSemua data turunannya juga akan ikut terhapus.`);
        }

        /* --- Edit Modal --- */
        function openEditModal(id, nama, parentId, tipe, jenis) {
            // Sesuaikan dengan modal yang ada di form.blade.php Anda
            if (typeof window._openEditModal === 'function') {
                window._openEditModal(id, nama, parentId, tipe, jenis);
            } else {
                // Fallback: isi field form edit secara manual
                const modal = document.getElementById('editModal');
                if (!modal) return alert('Modal edit tidak ditemukan.');
                modal.classList.remove('hidden');
                modal.querySelector('[name="nama"]').value = nama;
                if (modal.querySelector('[name="parent_id"]')) modal.querySelector('[name="parent_id"]').value = parentId;
                if (modal.querySelector('[name="jenis"]')) modal.querySelector('[name="jenis"]').value = jenis;
                // Update form action
                const form = modal.querySelector('form');
                if (form) {
                    const action = form.dataset.baseAction.replace('__ID__', id);
                    form.action = action;
                }
            }
        }

        /* --- Create Modal --- */
        function openCreateModal() {
            if (typeof window._openCreateModal === 'function') {
                window._openCreateModal();
            } else {
                const modal = document.getElementById('createModal');
                if (modal) modal.classList.remove('hidden');
            }
        }

        /* --- Auto-expand tree jika ada hasil pencarian --- */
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
    </script>

</x-app-layout>