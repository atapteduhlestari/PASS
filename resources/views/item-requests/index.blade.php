<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Item Request') }}
            </h2>
        </div>
    </x-slot>

    <style>
        .ir-card {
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
        .badge-terkirim     { background: #dcfce7; color: #14532d; }
        .badge-terkirim .badge-dot { background: #16a34a; }
        .badge-batal        { background: #fee2e2; color: #7f1d1d; }
        .badge-batal .badge-dot { background: #dc2626; }
        .badge-default      { background: #f1f5f9; color: #475569; }
        .badge-default .badge-dot { background: #94a3b8; }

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
        .filter-chip a { color: #93c5fd; text-decoration: none; font-size: 14px; }
        .filter-chip a:hover { color: #1d4ed8; }
    </style>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">
        <div class="ir-card p-6">
            {{-- Top Bar --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Manajemen Item Request</h3>
                    <p class="text-sm text-gray-400 mt-0.5">
                        Menampilkan {{ $itemRequests->firstItem() ?? 0 }}–{{ $itemRequests->lastItem() ?? 0 }}
                        dari {{ $itemRequests->total() }} data
                    </p>
                </div>
            </div>

            {{-- Filter Section --}}
            <div class="filter-card mb-5">
                <form method="GET" id="filterForm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-3">
                        {{-- Search --}}
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Cari</label>
                            <div class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input type="text" name="search" class="form-input-sm pl-9" placeholder="No. IR, No. SO, proyek..." value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Status</label>
                            <select name="status" class="form-input-sm">
                                <option value="">Semua Status</option>
                                @foreach($statusList as $key => $label)
                                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tanggal Awal --}}
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Dari tanggal</label>
                            <input type="date" name="tanggal_awal" class="form-input-sm" value="{{ request('tanggal_awal') }}">
                        </div>

                        {{-- Tanggal Akhir --}}
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Sampai tanggal</label>
                            <input type="date" name="tanggal_akhir" class="form-input-sm" value="{{ request('tanggal_akhir') }}">
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route(Auth::user()->isAdmin() ? 'admin.item-requests.index' : (Auth::user()->isSbu() ? 'sbu.item-requests.index' : 'partnership.item-requests.index')) }}" class="btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Reset
                        </a>
                    </div>

                    {{-- Active Filter Chips --}}
                    @if(request('search') || request('status') || request('tanggal_awal') || request('tanggal_akhir'))
                    <div class="flex flex-wrap gap-2 mt-3 pt-3 border-t border-gray-200">
                        <span class="text-xs text-gray-400 font-medium mr-1">Filter aktif:</span>
                        @if(request('search'))
                        <span class="filter-chip">"{{ request('search') }}" <a href="{{ request()->fullUrlWithoutQuery(['search', 'page']) }}">✕</a></span>
                        @endif
                        @if(request('status'))
                        <span class="filter-chip">Status: {{ $statusList[request('status')] ?? request('status') }} <a href="{{ request()->fullUrlWithoutQuery(['status', 'page']) }}">✕</a></span>
                        @endif
                        @if(request('tanggal_awal'))
                        <span class="filter-chip">Dari: {{ \Carbon\Carbon::parse(request('tanggal_awal'))->format('d/m/Y') }} <a href="{{ request()->fullUrlWithoutQuery(['tanggal_awal', 'page']) }}">✕</a></span>
                        @endif
                        @if(request('tanggal_akhir'))
                        <span class="filter-chip">s/d: {{ \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d/m/Y') }} <a href="{{ request()->fullUrlWithoutQuery(['tanggal_akhir', 'page']) }}">✕</a></span>
                        @endif
                    </div>
                    @endif
                </form>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto rounded-xl border border-gray-100">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. IR</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. SO</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Dibuat Oleh</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-50">
                        @forelse($itemRequests as $ir)
                        <tr class="table-row-hover transition-colors">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="font-mono text-xs font-semibold text-purple-700 bg-purple-50 px-2 py-1 rounded-md">
                                    {{ $ir->nomor_ir }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-gray-600 text-xs">
                                <div class="font-medium text-gray-800">{{ $ir->tanggal_ir->format('d M Y') }}</div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="font-mono text-xs text-blue-600">{{ $ir->nomor_ref_so }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="text-sm text-gray-800">{{ $ir->nama_proyek ?: '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <span class="text-sm font-semibold text-gray-800">Rp {{ number_format($ir->total, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @php
                                    $badgeClass = match($ir->status) {
                                        'on_process' => 'badge-on_process',
                                        'terkirim' => 'badge-terkirim',
                                        'batal' => 'badge-batal',
                                        default => 'badge-default'
                                    };
                                    $statusLabel = $statusList[$ir->status] ?? $ir->status;
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    <span class="badge-dot"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs text-gray-500">
                                {{ $ir->creator->name ?? '—' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1 flex-wrap">
                                    {{-- Lihat Detail --}}
                                    <a href="{{ route(Auth::user()->isAdmin() ? 'admin.item-requests.show' : (Auth::user()->isSbu() ? 'sbu.item-requests.show' : 'partnership.item-requests.show'), $ir->slug) }}"
                                       class="table-action-btn btn-view" title="Lihat detail">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Lihat
                                    </a>

                                    {{-- Print --}}
                                    <a href="{{ route(Auth::user()->isAdmin() ? 'admin.item-requests.print' : (Auth::user()->isSbu() ? 'sbu.item-requests.print' : 'partnership.item-requests.print'), $ir->slug) }}"
                                       target="_blank" class="table-action-btn btn-print" title="Print">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        Print
                                    </a>

                                    {{-- Tombol Edit --}}
                                    @can('update', $ir)
                                    <a href="{{ route(Auth::user()->isAdmin() ? 'admin.item-requests.edit' : 'partnership.item-requests.edit', $ir->slug) }}"
                                    class="table-action-btn btn-edit">
                                        Edit
                                    </a>
                                    @endcan

                                    {{-- Tombol Hapus --}}
                                    @can('delete', $ir)
                                    <form action="{{ route('admin.item-requests.destroy', $ir->slug) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="table-action-btn btn-delete" onclick="return confirm('Hapus?')">Hapus</button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <svg class="h-14 w-14 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-base font-semibold text-gray-400">Tidak ada data ditemukan</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($itemRequests->hasPages())
            <div class="mt-5 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-gray-400">
                    Halaman {{ $itemRequests->currentPage() }} dari {{ $itemRequests->lastPage() }}
                    &nbsp;·&nbsp; Total {{ $itemRequests->total() }} data
                </p>
                <div>{{ $itemRequests->withQueryString()->links() }}</div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>