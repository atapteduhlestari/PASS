{{-- resources/views/penawaran/index.blade.php --}}
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
 <style>
    /* Tambahkan ini di dalam style Anda */
input[type="date"].so-input {
    height: 38px;
    padding: 0 12px;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13.5px;
    color: #1e293b;
    background: #fff;
    width: 100%;
    font-family: inherit;
    line-height: normal;
}

/* Perbaiki tampilan calendar picker */
input[type="date"].so-input::-webkit-calendar-picker-indicator {
    padding: 4px;
    cursor: pointer;
    opacity: 0.6;
    margin: 0;
}

input[type="date"].so-input::-webkit-calendar-picker-indicator:hover {
    opacity: 1;
}

/* Untuk Firefox */
input[type="date"].so-input {
    min-height: 38px;
}

/* Untuk IE/Edge */
input[type="date"].so-input::-ms-clear {
    display: none;
}
        .so-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.06);
        }

        .filter-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .badge-on_process   { background: #fef9c3; color: #854d0e; }
        .badge-on_process .badge-dot { background: #ca8a04; }
        .badge-pembayaran   { background: #dbeafe; color: #1e40af; }
        .badge-pembayaran .badge-dot { background: #3b82f6; }
        .badge-barang_terkirim { background: #ede9fe; color: #5b21b6; }
        .badge-barang_terkirim .badge-dot { background: #7c3aed; }
        .badge-selesai      { background: #dcfce7; color: #14532d; }
        .badge-selesai .badge-dot { background: #16a34a; }
        .badge-batal        { background: #fee2e2; color: #7f1d1d; }
        .badge-batal .badge-dot { background: #dc2626; }
        .badge-default      { background: #f1f5f9; color: #475569; }
        .badge-default .badge-dot { background: #94a3b8; }

        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 6px;
        }

        .table-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.15s;
            text-decoration: none;
        }
        .btn-view   { color: #2563eb; background: #eff6ff; }
        .btn-view:hover { background: #dbeafe; }
        .btn-edit   { color: #d97706; background: #fffbeb; }
        .btn-edit:hover { background: #fef3c7; }
        .btn-print  { color: #059669; background: #f0fdf4; }
        .btn-print:hover { background: #dcfce7; }
        .btn-delete { color: #dc2626; background: #fef2f2; border: none; cursor: pointer; }
        .btn-delete:hover { background: #fee2e2; }

        .form-input-sm {
            height: 36px;
            font-size: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 0 10px;
            background: #fff;
            color: #1e293b;
            width: 100%;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input-sm:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }

        .btn-primary {
            height: 36px;
            padding: 0 16px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
            white-space: nowrap;
        }
        .btn-primary:hover { background: #1d4ed8; }

        .btn-secondary {
            height: 36px;
            padding: 0 14px;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s;
            white-space: nowrap;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .btn-secondary:hover { background: #e2e8f0; }

        .table-row-hover:hover { background: #f8fafc; }

        .empty-state {
            padding: 64px 20px;
            text-align: center;
            color: #94a3b8;
        }
        .empty-state svg { margin: 0 auto 12px; }

        .active-filters-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }
        .filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
        }
        .filter-chip a {
            color: #93c5fd;
            text-decoration: none;
            font-size: 14px;
            line-height: 1;
        }
         .so-input {
        width: 100%;
        height: 38px;
        padding: 0 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1e293b;
        background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
        outline: none;
    }
        .filter-chip a:hover { color: #1d4ed8; }
        .badge-invoice       { background: #dbeafe; color: #1e40af; }
        .badge-invoice .badge-dot { background: #3b82f6; }
        .badge-down_payment  { background: #fef9c3; color: #854d0e; }
        .badge-down_payment .badge-dot { background: #ca8a04; }
        .badge-full_payment  { background: #dcfce7; color: #14532d; }
        .badge-full_payment .badge-dot { background: #16a34a; }
        .badge-packing       { background: #ede9fe; color: #5b21b6; }
        .badge-packing .badge-dot { background: #7c3aed; }
        .badge-on_shipment   { background: #ffe4e6; color: #9f1239; }
        .badge-on_shipment .badge-dot { background: #e11d48; }
        .badge-completed     { background: #22c55e; color: #ffffff; }
        .badge-completed .badge-dot { background: #ffffff; }
        .badge-canceled      { background: #fee2e2; color: #7f1d1f; }
        .badge-canceled .badge-dot { background: #dc2626; }
        .badge-default       { background: #f1f5f9; color: #475569; }
        .badge-default .badge-dot { background: #94a3b8; }
    </style>
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Daftar Penawaran</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Kelola data penawaran</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">
        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-5 p-4 bg-green-50 border border-green-200 rounded-xl flex gap-3">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-green-700">Berhasil!</p>
                    <p class="text-sm text-green-600">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl flex gap-3">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-red-700">Error!</p>
                    <p class="text-sm text-red-600">{{ session('error') }}</p>
                </div>
            </div>
        @endif

       {{-- Filter Card --}}
        <div class="filter-card mb-6">
            <form action="{{ route('penawaran.index') }}" method="GET" class="space-y-4">
                {{-- Search Bar dan Add Button --}}
<div class="flex flex-col md:flex-row justify-between items-center gap-4">
    <div class="w-full md:w-96 relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        <input type="text" 
               name="search" 
               value="{{ request('search') }}"
               placeholder="Cari No. Penawaran, Perihal, Nama Proyek..." 
               class="text-xs w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-gray-50 hover:bg-white">
        <button type="submit" 
                class="absolute right-1 top-1/2 -translate-y-1/2 px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm">
            Cari
        </button>
    </div>

    <div class="flex gap-2 w-full md:w-auto">
        <!-- <a href="{{ route('penawaran.create') }}" 
           class="btn-primary flex items-center gap-2 px-5 py-2.5 bg-green-600 hover:bg-green-700 shadow-sm transition-all duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Penawaran
        </a> -->
    </div>
</div>

                {{-- Filter Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    {{-- Filter Partner (Hanya untuk Admin) --}}
                    @if(auth()->user()->role === 'admin_pusat')
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Partner</label>
                        <select name="partner_id" class="form-input-sm">
                            <option value="">Semua Partner</option>
                            @foreach($partners as $partner)
                                <option value="{{ $partner->id }}" {{ request('partner_id') == $partner->id ? 'selected' : '' }}>
                                    {{ $partner->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    {{-- Filter Tipe Penawaran --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tipe Penawaran</label>
                        <select name="tipe_penawaran" class="form-input-sm">
                            <option value="">Semua Tipe</option>
                            <option value="Q1" {{ request('tipe_penawaran') == 'Q1' ? 'selected' : '' }}>Q1</option>
                            <option value="Q2" {{ request('tipe_penawaran') == 'Q2' ? 'selected' : '' }}>Q2</option>
                            <option value="Q3" {{ request('tipe_penawaran') == 'Q3' ? 'selected' : '' }}>Q3</option>
                        </select>
                    </div>

                    {{-- Filter Wilayah (Hanya Admin) --}}
                    @if(auth()->user()->role === 'admin_pusat')
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Wilayah (Kabupaten/Kota)</label>
                        <select name="kode_wilayah_id" id="wilayah_select" class="form-input-sm">
                            <option value="">Semua Wilayah</option>
                            @foreach($wilayah as $w)
                                <option value="{{ $w->id }}" {{ request('kode_wilayah_id') == $w->id ? 'selected' : '' }}>
                                    {{ $w->id }} - {{ $w->nama }} ({{ $w->tipe }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    {{-- Filter Tanggal Update --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Update</label>
                        <input type="date" 
                               name="tanggal_update" 
                               value="{{ request('tanggal_update') }}"
                               class="so-input">
                    </div>
                </div>

                {{-- Filter Actions --}}
                <div class="flex justify-between items-center pt-2">
                    <div class="active-filters-bar">
                        @if(request()->hasAny(['search', 'partner_id', 'tipe_penawaran', 'kode_wilayah_id', 'tanggal_update']))
                            <span class="text-xs text-gray-500 mr-2">Filter aktif:</span>
                            
                            @if(request('search'))
                                <span class="filter-chip">
                                    <span>Pencarian: "{{ request('search') }}"</span>
                                    <a href="{{ route('penawaran.index', request()->except(['search', 'page'])) }}" 
                                       class="ml-1 text-gray-400 hover:text-gray-600">×</a>
                                </span>
                            @endif
                            
                            @if(request('partner_id') && $selectedPartner)
                                <span class="filter-chip">
                                    <span>Partner: {{ $selectedPartner->nama_perusahaan }}</span>
                                    <a href="{{ route('penawaran.index', request()->except(['partner_id', 'page'])) }}" 
                                       class="ml-1 text-gray-400 hover:text-gray-600">×</a>
                                </span>
                            @endif
                            
                            @if(request('tipe_penawaran'))
                                <span class="filter-chip">
                                    <span>Tipe: {{ request('tipe_penawaran') }}</span>
                                    <a href="{{ route('penawaran.index', request()->except(['tipe_penawaran', 'page'])) }}" 
                                       class="ml-1 text-gray-400 hover:text-gray-600">×</a>
                                </span>
                            @endif
                            
                            @if(request('kode_wilayah_id') && $selectedWilayah)
                                <span class="filter-chip">
                                    <span>Wilayah: {{ $selectedWilayah->nama }} ({{ $selectedWilayah->tipe }})</span>
                                    <a href="{{ route('penawaran.index', request()->except(['kode_wilayah_id', 'page'])) }}" 
                                       class="ml-1 text-gray-400 hover:text-gray-600">×</a>
                                </span>
                            @endif
                            
                            @if(request('tanggal_update'))
                                <span class="filter-chip">
                                    <span>Update: {{ \Carbon\Carbon::parse(request('tanggal_update'))->format('d/m/Y') }}</span>
                                    <a href="{{ route('penawaran.index', request()->except(['tanggal_update', 'page'])) }}" 
                                       class="ml-1 text-gray-400 hover:text-gray-600">×</a>
                                </span>
                            @endif
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('penawaran.index') }}" 
                           class="btn-secondary text-sm">
                            Reset Filter
                        </a>
                        <button type="submit" 
                                class="btn-primary text-sm">
                            Terapkan Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Table Card --}}
        <div class="so-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No. Penawaran</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Revisi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipe</th>
                            <!-- <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No. Proyek</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Proyek</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kepada</th> -->
                            <!-- <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Harga</th> -->
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Wilayah</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($penawarans as $index => $penawaran)
                        <tr class="table-row-hover">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $penawarans->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $penawaran->no_penawaran }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $penawaran->revisi_penawaran }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($penawaran->tipe_penawaran == 'Q1')
                                    <span class="badge badge-on_process">Q1</span>
                                @elseif($penawaran->tipe_penawaran == 'Q2')
                                    <span class="badge badge-pembayaran">Q2</span>
                                @elseif($penawaran->tipe_penawaran == 'Q3')
                                    <span class="badge badge-barang_terkirim">Q3</span>
                                @else
                                    <span class="badge badge-default">-</span>
                                @endif
                            </td>
                            <!-- <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $penawaran->no_proyek }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700 max-w-xs truncate">
                                {{ $penawaran->nama_proyek }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                @if($penawaran->customer)
                                    {{ $penawaran->customer->company_name ?? $penawaran->customer->customer_name }}
                                @else
                                    {{ $penawaran->penawaran_kepada ?? '-' }}
                                @endif
                            </td> -->
                            <!-- <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                Rp {{ number_format($penawaran->total_harga, 0, ',', '.') }}
                            </td> -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $penawaran->wilayah->nama ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex space-x-2">
                                    {{-- View Button --}}
                                    <a href="{{ route('penawaran.show', $penawaran->slug) }}" 
                                       class="table-action-btn btn-view"
                                       title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    
                                    {{-- Edit Button --}}
                                    <!-- <a href="{{ route('penawaran.edit', $penawaran->slug) }}" 
                                       class="table-action-btn btn-edit"
                                       title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    
                                    {{-- Print/PDF Button --}}
                                    <a href="{{ route('penawaran.invoice', $penawaran->slug) }}" 
                                       class="table-action-btn btn-print"
                                       title="Download PDF" target="_blank">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                        </svg>
                                    </a>
                                    
                                    {{-- Tombol Revisi --}}
                                    @php
                                        $isRevisiTerakhir = isset($revisiTerakhir[$penawaran->no_penawaran]) && 
                                                            $revisiTerakhir[$penawaran->no_penawaran]['id'] == $penawaran->id;
                                    @endphp
                                    @if($isRevisiTerakhir && (auth()->user()->role === 'admin_pusat' || auth()->user()->partner_id == $penawaran->partner_id))
                                        <a href="{{ route('penawaran.revisi', $penawaran->slug) }}" 
                                           class="table-action-btn btn-view"
                                           title="Buat Revisi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                        </a>
                                    @endif
                                    
                                    {{-- Delete Button with separate form --}}
<form action="{{ route('penawaran.destroy', $penawaran->slug) }}" 
      method="POST" 
      id="delete-form-{{ $penawaran->id }}"
      class="inline">
    @csrf
    @method('DELETE')
</form>
<a href="#"
   onclick="event.preventDefault(); if(confirm('Apakah Anda yakin ingin menghapus penawaran ini?')) { document.getElementById('delete-form-{{ $penawaran->id }}').submit(); }"
   class="table-action-btn btn-delete"
   title="Hapus">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
    </svg>
</a> -->
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="empty-state">
                                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="mt-2 text-sm">Belum ada data penawaran</p>
                                <a href="{{ route('penawaran.create') }}" class="mt-2 text-indigo-600 hover:text-indigo-800 font-medium">
                                    + Tambah Penawaran Baru
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if(isset($penawarans) && $penawarans->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $penawarans->links() }}
            </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi Tom Select untuk dropdown wilayah
        const wilayahSelect = document.getElementById('wilayah_select');
        if (wilayahSelect) {
            new TomSelect(wilayahSelect, {
                placeholder: 'Cari wilayah...',
                allowEmptyOption: true,
                create: false,
                sortField: {
                    field: 'text',
                    direction: 'asc'
                }
            });
        }
    });
    </script>
    @endpush
</x-app-layout>