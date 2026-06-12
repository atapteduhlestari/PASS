<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Sales Order') }}
            </h2>
            <!-- <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div> -->
        </div>
    </x-slot>

    {{-- Inline Styles --}}
    <style>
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

    <div class="py-8 px-4 max-w-screen-xl mx-auto">

        {{-- ===== SUMMARY STATS ===== --}}
        @php
            $totalAll     = $salesOrders->total();
            $statusLabels = [
                'invoice'        => 'Invoice',
                'down_payment'   => 'Down Payment',
                'full_payment'   => 'Full Payment',
                'packing'        => 'Packing',
                'on_shipment'    => 'On Shipment',
                'completed'      => 'Completed/Delivered',
                'canceled'       => 'Canceled',
            ];

            $statusColors = [
                'invoice'        => ['bg' => '#dbeafe', 'icon' => '#3b82f6', 'class' => 'badge-invoice'],
                'down_payment'   => ['bg' => '#fef9c3', 'icon' => '#ca8a04', 'class' => 'badge-down_payment'],
                'full_payment'   => ['bg' => '#dcfce7', 'icon' => '#16a34a', 'class' => 'badge-full_payment'],
                'packing'        => ['bg' => '#ede9fe', 'icon' => '#7c3aed', 'class' => 'badge-packing'],
                'on_shipment'    => ['bg' => '#ffe4e6', 'icon' => '#e11d48', 'class' => 'badge-on_shipment'],
                'completed'      => ['bg' => '#22c55e', 'icon' => '#ffffff', 'class' => 'badge-completed'],
                'canceled'       => ['bg' => '#fee2e2', 'icon' => '#dc2626', 'class' => 'badge-canceled'],
            ];
        @endphp

        {{-- ===== MAIN CARD ===== --}}
        <div class="so-card p-6">

            {{-- Top Bar --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Manajemen Sales Order</h3>
                    <p class="text-sm text-gray-400 mt-0.5">
                        Menampilkan {{ $salesOrders->firstItem() ?? 0 }}–{{ $salesOrders->lastItem() ?? 0 }}
                        dari {{ $salesOrders->total() }} data
                    </p>
                </div>

                <!-- @if(Auth::user()->isAdmin() || Auth::user()->isPartner())
                <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.create') : route('partnership.sales-orders.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Sales Order Baru
                </a>
                @endif -->
            </div>

            {{-- ===== FILTER SECTION ===== --}}
            <div class="filter-card mb-5">
                <form method="GET" id="filterForm">
                    {{-- Row 1: Inputs --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-3">

                        {{-- Search --}}
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Cari</label>
                            <div class="relative">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input type="text" name="search"
                                       class="form-input-sm pl-9"
                                       placeholder="No. SO, pemesan, proyek..."
                                       value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- ✅ PERBAIKAN: Status Filter (seharusnya div, bukan td) --}}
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
                            <input type="date" name="tanggal_awal"
                                   class="form-input-sm"
                                   value="{{ request('tanggal_awal') }}">
                        </div>

                        {{-- Tanggal Akhir --}}
                        <div>
                            <label class="block text-xs text-gray-400 mb-1">Sampai tanggal</label>
                            <input type="date" name="tanggal_akhir"
                                   class="form-input-sm"
                                   value="{{ request('tanggal_akhir') }}">
                        </div>
                    </div>

                    {{-- Row 2: Buttons --}}
                    <div class="flex gap-2">
                         {{-- 🔥 DROPDOWN PER_PAGE --}}
    <div class="flex items-center gap-2">
        <label class="text-xs text-gray-500">Tampilkan</label>
        <select id="perPageSelect" name="per_page" class="form-input-sm w-20" onchange="this.form.submit()">
            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span class="text-xs text-gray-500">per halaman</span>
    </div>
                        <button type="submit" class="btn-primary flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                            </svg>
                            Filter
                        </button>
                        
                        <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.index') :
                            (Auth::user()->isSbu() ? route('sbu.sales-orders.index') : route('partnership.sales-orders.index')) }}"
                           class="btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Reset
                        </a>
                    </div>

                    {{-- Active Filter Chips --}}
                    @if(request('search') || request('status') || request('tanggal_awal') || request('tanggal_akhir'))
                    <div class="active-filters-bar mt-3 pt-3 border-t border-gray-200">
                        <span class="text-xs text-gray-400 font-medium mr-1">Filter aktif:</span>

                        @if(request('search'))
                        <span class="filter-chip">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            "{{ request('search') }}"
                            <a href="{{ request()->fullUrlWithoutQuery(['search', 'page']) }}">✕</a>
                        </span>
                        @endif

                        @if(request('status'))
                        <span class="filter-chip">
                            Status: {{ $statusList[request('status')] ?? request('status') }}
                            <a href="{{ request()->fullUrlWithoutQuery(['status', 'page']) }}">✕</a>
                        </span>
                        @endif

                        @if(request('tanggal_awal'))
                        <span class="filter-chip">
                            Dari: {{ \Carbon\Carbon::parse(request('tanggal_awal'))->format('d/m/Y') }}
                            <a href="{{ request()->fullUrlWithoutQuery(['tanggal_awal', 'page']) }}">✕</a>
                        </span>
                        @endif

                        @if(request('tanggal_akhir'))
                        <span class="filter-chip">
                            s/d: {{ \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d/m/Y') }}
                            <a href="{{ request()->fullUrlWithoutQuery(['tanggal_akhir', 'page']) }}">✕</a>
                        </span>
                        @endif
                    </div>
                    @endif
                </form>
            </div>

            {{-- ===== TABLE ===== --}}
            <div class="overflow-x-auto rounded-xl border border-gray-100">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">No. SO</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Pemesan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Nama Proyek</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Dibuat Oleh</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-50">
                        @forelse($salesOrders as $so)
                        <tr class="table-row-hover transition-colors">
                            {{-- No SO --}}
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="font-mono text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded-md">
                                    {{ $so->nomor_so }}
                                </span>
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-4 py-3.5 whitespace-nowrap text-gray-600 text-xs">
                                <div class="font-medium text-gray-800">{{ $so->tanggal_so->format('d M Y') }}</div>
                                <div class="text-gray-400">{{ $so->tanggal_so->diffForHumans() }}</div>
                            </td>

                            {{-- Pemesan --}}
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                        {{ strtoupper(substr($so->customer->customer_name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-800">{{ $so->customer->customer_name }}</span>
                                </div>
                            </td>

                            {{-- Nama Proyek --}}
                            <td class="px-4 py-3.5">
                                @if($so->nama_proyek)
                                    <div class="max-w-xs">
                                        <div class="text-sm text-gray-800 truncate font-medium">{{ $so->nama_proyek }}</div>
                                        @if($so->nomor_proyek)
                                        <div class="text-xs text-gray-400">{{ $so->nomor_proyek }}</div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-300 text-xs">—</span>
                                @endif
                            </td>

                            {{-- Total --}}
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <span class="text-sm font-semibold text-gray-800">
                                    Rp {{ number_format($so->total, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- ✅ PERBAIKAN: Status Badge dengan status baru --}}
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @php
                                    $statusKey = $so->status ?? 'default';
                                    $badgeClass = 'badge-' . (in_array($statusKey, array_keys($statusLabels)) ? $statusKey : 'default');
                                    $statusLabel = $statusLabels[$statusKey] ?? $statusKey;
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    <span class="badge-dot"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            {{-- Dibuat Oleh --}}
                            <td class="px-4 py-3.5 whitespace-nowrap text-xs text-gray-500">
                                {{ $so->creator->name ?? '—' }}
                            </td>

                            {{-- Aksi --}}
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1 flex-wrap">
                                    {{-- Lihat --}}
                                    <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.show', $so->slug) :
                                        (Auth::user()->isSbu() ? route('sbu.sales-orders.show', $so->slug) : route('partnership.sales-orders.show', $so->slug)) }}"
                                        class="table-action-btn btn-view" title="Lihat detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Lihat
                                    </a>

                                    {{-- Print --}}
                                    <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.print', $so->slug) :
                                        (Auth::user()->isSbu() ? route('sbu.sales-orders.print', $so->slug) : route('partnership.sales-orders.print', $so->slug)) }}"
                                        target="_blank" class="table-action-btn btn-print" title="Print">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        Print
                                    </a>

                                    {{-- Edit: hanya admin & partner, bukan status completed/canceled --}}
                                    @if((Auth::user()->isAdmin() || Auth::user()->isPartner()) && !in_array($so->status, ['completed', 'canceled']))
                                    <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.edit', $so->slug) : route('partnership.sales-orders.edit', $so->slug) }}"
                                        class="table-action-btn btn-edit" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Edit
                                    </a>
                                    @endif

                                    {{-- Hapus: hanya admin, bukan status completed/canceled --}}
                                    @if(Auth::user()->isAdmin() && !in_array($so->status, ['completed', 'canceled']))
                                    <form action="{{ route('admin.sales-orders.destroy', $so->slug) }}"
                                        method="POST" class="inline" id="delete-form-{{ $so->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="table-action-btn btn-delete"
                                                onclick="confirmDelete('{{ $so->slug }}', '{{ addslashes($so->nomor_so) }}')"
                                                title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-base font-semibold text-gray-400">Tidak ada data ditemukan</p>
                                    <p class="text-sm text-gray-300 mt-1">Coba ubah filter atau buat Sales Order baru.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($salesOrders->hasPages())
            <div class="mt-5 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-gray-400">
                    Halaman {{ $salesOrders->currentPage() }} dari {{ $salesOrders->lastPage() }}
                    &nbsp;·&nbsp; Total {{ $salesOrders->total() }} data
                </p>
                <div>
                    {{ $salesOrders->withQueryString()->links() }}
                </div>
            </div>
            @endif

        </div>{{-- end so-card --}}
    </div>

    {{-- Delete Confirmation Modal --}}
    <div id="deleteModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden items-center justify-center">
        <div class="bg-white rounded-2xl shadow-xl p-6 mx-4 max-w-sm w-full">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800">Hapus Sales Order?</h4>
                    <p class="text-xs text-gray-500 mt-0.5">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-5">
                Anda yakin ingin menghapus SO <strong id="deleteSONumber" class="font-mono text-blue-700"></strong>?
            </p>
            <div class="flex gap-2 justify-end">
                <button onclick="closeDeleteModal()" class="btn-secondary">Batal</button>
                <button id="confirmDeleteBtn" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl transition-colors">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentDeleteSlug = null;

        function confirmDelete(slug, nomor) {
            currentDeleteSlug = slug;
            document.getElementById('deleteSONumber').textContent = nomor;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            currentDeleteSlug = null;
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (currentDeleteSlug) {
                // Cari form berdasarkan action yang mengandung slug
                const forms = document.querySelectorAll('form[id^="delete-form-"]');
                for (let form of forms) {
                    if (form.action.includes(currentDeleteSlug)) {
                        form.submit();
                        break;
                    }
                }
            }
        });

        // Close modal on backdrop click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    </script>
</x-app-layout>