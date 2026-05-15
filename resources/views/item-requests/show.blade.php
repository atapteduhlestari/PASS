<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ Auth::user()->isAdmin() ? route('admin.item-requests.index') :
                    (Auth::user()->isSbu() ? route('sbu.item-requests.index') : route('partnership.item-requests.index')) }}"
                   class="w-8 h-8 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center shadow-sm transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Detail Item Request</h2>
                    <p class="text-xs font-mono text-gray-400 mt-0.5">{{ $itemRequest->nomor_ir }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <style>
        .detail-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 16px;
        }
        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .section-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .section-title { font-size: 15px; font-weight: 700; color: #1e293b; }
        .info-label {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .info-value { font-size: 14px; color: #1e293b; font-weight: 500; }
        .info-value.muted { color: #94a3b8; font-style: italic; }
        
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            border: 1.5px solid;
        }
        .status-pill-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
        .status-on_process   { background: #fef9c3; color: #854d0e; border-color: #fde68a; }
        .status-terkirim     { background: #dcfce7; color: #14532d; border-color: #bbf7d0; }
        .status-batal        { background: #fee2e2; color: #7f1d1f; border-color: #fecaca; }
        
        .items-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .items-table th {
            padding: 8px 12px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
        }
        .items-table td {
            padding: 11px 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .items-table tfoot td {
            padding: 8px 12px;
            border-top: 1px solid #e2e8f0;
            font-weight: 600;
        }
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s;
            cursor: pointer;
        }
        .btn-edit { background: #fffbeb; color: #d97706; border:1.5px solid #fde68a; }
        .btn-edit:hover { background: #fef3c7; }
        .btn-print { background: #f0fdf4; color: #15803d; border:1.5px solid #bbf7d0; }
        .btn-print:hover { background: #dcfce7; }
        .btn-back { background: #f1f5f9; color: #475569; }
        .btn-back:hover { background: #e2e8f0; }
        
        .summary-card {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border-radius: 14px;
            padding: 20px 24px;
            color: white;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .summary-row.total-row {
            font-size: 18px;
            font-weight: 700;
            padding-top: 12px;
            margin-top: 4px;
            border-top: 2px solid rgba(255,255,255,0.3);
            border-bottom: none;
        }
        
        .partner-info-card {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 16px;
        }
        .warning-box {
            background: #fef3c7;
            border: 1px solid #fde68a;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 12px;
            color: #92400e;
        }
        
        /* Style untuk summary di dalam card */
        .summary-inline-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
        }
        .summary-inline-label {
            font-size: 12px;
            color: #64748b;
        }
        .summary-inline-value {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
        }
        .summary-inline-total {
            font-size: 18px;
            font-weight: 800;
            color: #2563eb;
        }
    </style>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">
       {{-- Action Bar --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6 p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
    <div class="flex items-center gap-3 flex-wrap">
        <span class="status-pill status-{{ $itemRequest->status }}">
            <span class="status-pill-dot"></span>
            {{ $statusList[$itemRequest->status] ?? $itemRequest->status }}
        </span>
        <span class="text-xs text-gray-400">
            <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Dibuat {{ $itemRequest->tanggal_ir->format('d M Y') }}
        </span>
    </div>

    <div class="flex items-center gap-2 flex-wrap">
        {{-- Kembali ke Pipeline --}}
        @php
            // Cari pipeline berdasarkan nomor_proyek dari item request
            $pipeline = \DB::table('mst_pipeline')->where('pipeline_code', $itemRequest->nomor_proyek)->first();
            $pipelineSlug = $pipeline->slug ?? null;
        @endphp
        
        @if($pipelineSlug)
        <a href="{{ route(Auth::user()->isAdmin() ? 'admin.pipeline.show' : (Auth::user()->isSbu() ? 'sbu.pipeline.show' : 'partnership.pipeline.show'), $pipelineSlug) }}"
           class="action-btn" style="background:#8b5cf6; color:#fff; border:1.5px solid #c4b5fd;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
            Pipeline
        </a>
        @endif

        {{-- Kembali ke SO --}}
        @if($itemRequest->salesOrder)
        <a href="{{ route(Auth::user()->isAdmin() ? 'admin.sales-orders.show' : (Auth::user()->isSbu() ? 'sbu.sales-orders.show' : 'partnership.sales-orders.show'), $itemRequest->salesOrder->slug) }}"
           class="action-btn" style="background:#3b82f6; color:#fff; border:1.5px solid #93c5fd;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            Sales Order
        </a>
        @endif

        {{-- Print --}}
        <a href="{{ route(Auth::user()->isAdmin() ? 'admin.item-requests.print' : (Auth::user()->isSbu() ? 'sbu.item-requests.print' : 'partnership.item-requests.print'), $itemRequest->slug) }}"
           target="_blank" class="action-btn btn-print">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print
        </a>

        {{-- Edit (jika diperlukan) --}}
        <!-- @can('update', $itemRequest)
        <a href="{{ route(Auth::user()->isAdmin() ? 'admin.item-requests.edit' : 'partnership.item-requests.edit', $itemRequest->slug) }}"
           class="action-btn btn-edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Edit
        </a>
        @endcan -->
    </div>
</div>

        {{-- Update Status (admin & partner) --}}
        @can('updateStatus', $itemRequest)
        <div class="mb-6 p-4 bg-gray-50 border border-gray-200 rounded-lg">
            <form action="{{ 
    Auth::user()->isAdmin() ? route('admin.item-requests.update-status', $itemRequest->slug) : 
    (Auth::user()->isSbu() ? route('sbu.item-requests.update-status', $itemRequest->slug) : 
    route('partnership.item-requests.update-status', $itemRequest->slug)) 
}}" 
    method="POST" class="flex flex-wrap items-center gap-3">
                @csrf
                <span class="text-sm font-semibold text-gray-700">Update Status:</span>
                <select name="status" class="h-9 px-3 border border-gray-300 rounded-lg text-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                    @foreach($statusList as $value => $label)
                        <option value="{{ $value }}" {{ $itemRequest->status == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                    Simpan Status
                </button>
            </form>
        </div>
        @endcan

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            {{-- Left Column (2/3) --}}
            <div class="lg:col-span-2 space-y-4">
                {{-- Informasi IR --}}
                <div class="detail-card">
                    <div class="section-header">
                        <div class="section-icon" style="background:#eff6ff">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="section-title">Informasi Item Request</div>
                            <div class="text-xs text-gray-400">Referensi dari Sales Order</div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <div class="info-label">No. IR</div>
                            <div class="info-value font-mono text-blue-700">{{ $itemRequest->nomor_ir }}</div>
                        </div>
                        <div>
                            <div class="info-label">No. SO Referensi</div>
                            <div class="info-value">
                                @if($itemRequest->salesOrder)
                                    <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.show', $itemRequest->salesOrder->slug) : (Auth::user()->isPartner() ? route('partnership.sales-orders.show', $itemRequest->salesOrder->slug) : '#') }}"
                                       class="text-blue-600 hover:underline font-mono">
                                        {{ $itemRequest->nomor_ref_so }}
                                    </a>
                                @else
                                    <span class="font-mono">{{ $itemRequest->nomor_ref_so }}</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="info-label">Tanggal IR</div>
                            <div class="info-value">{{ $itemRequest->tanggal_ir->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="info-label">Tanggal Kirim</div>
                            <div class="info-value">{{ $itemRequest->tanggal_kirim_formatted }}</div>
                        </div>
                        <div>
                            <div class="info-label">Syarat Pembayaran</div>
                            <div class="info-value">{{ $itemRequest->syarat_pembayaran ?: '-' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Nomor Kwitansi</div>
                            <div class="info-value {{ !$itemRequest->nomor_kwitansi ? 'muted' : '' }}">
                                {{ $itemRequest->nomor_kwitansi_formatted }}
                            </div>
                        </div>
                    </div>
                    
                    @if($itemRequest->memo)
                    <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                        <div class="info-label mb-1">Memo / Catatan</div>
                        <div class="text-sm text-gray-700">{{ $itemRequest->memo }}</div>
                    </div>
                    @endif
                </div>

                {{-- Informasi Proyek --}}
                <div class="detail-card">
                    <div class="section-header">
                        <div class="section-icon" style="background:#f0fdf4">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="section-title">Informasi Proyek</div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 gap-3">
                        <div>
                            <div class="info-label">Nama Proyek</div>
                            <div class="info-value {{ !$itemRequest->nama_proyek ? 'muted' : '' }}">
                                {{ $itemRequest->nama_proyek ?: 'Tidak ada' }}
                            </div>
                        </div>
                        <div>
                            <div class="info-label">Kode Proyek</div>
                            <div class="info-value {{ !$itemRequest->nomor_proyek ? 'muted' : '' }}">
                                {{ $itemRequest->nomor_proyek ?: 'Tidak ada' }}
                            </div>
                        </div>
                        <div>
                            <div class="info-label">Alamat Proyek</div>
                            <div class="info-value {{ !$itemRequest->alamat_proyek ? 'muted' : '' }}">
                                {{ $itemRequest->alamat_proyek ?: 'Tidak ada' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RINGKASAN HARGA (SESUAI FORM CREATE) --}}
                <div class="detail-card">
                    <div class="section-header">
                        <div class="section-icon" style="background:#fef3c7">
                            <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 13h.01M13 13h.01M9 9h.01M13 9h6m-6 4h6"/>
                            </svg>
                        </div>
                        <div>
                            <div class="section-title">Ringkasan Harga</div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {{-- Subtotal --}}
                        <div class="summary-inline-card">
                            <div class="summary-inline-label">Subtotal (Sebelum PPN)</div>
                            <div class="summary-inline-value">Rp {{ number_format($itemRequest->total_sebelum_ppn, 0, ',', '.') }}</div>
                        </div>

                        {{-- PPN --}}
                        <div class="summary-inline-card">
                            <div class="summary-inline-label">PPN (11%)</div>
                            <div class="summary-inline-value">Rp {{ number_format($itemRequest->ppn_penjualan, 0, ',', '.') }}</div>
                        </div>

                        {{-- Total --}}
                        <div class="summary-inline-card" style="background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);">
                            <div class="summary-inline-label">Total Keseluruhan</div>
                            <div class="summary-inline-total">Rp {{ number_format($itemRequest->total, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    
                    <p class="text-xs text-gray-400 mt-3">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Nilai di atas diambil dari Sales Order saat Item Request dibuat.
                    </p>
                </div>
            </div>

            {{-- Right Column (1/3) --}}
{{-- Right Column (1/3) --}}
{{-- Right Column (1/3) --}}
<div class="space-y-4">
    {{-- Informasi Partner (SESUAI FORM CREATE) --}}
    <div class="detail-card">
        <div class="section-header">
            <div class="section-icon" style="background:#eff6ff">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <div class="section-title">Informasi Partner</div>
            </div>
        </div>

        {{-- TAMPILKAN DATA LANGSUNG DARI ITEM REQUEST --}}
        <div class="space-y-3">
            {{-- Kode Partner --}}
            <div>
                <div class="info-label">Kode Partner</div>
                <div class="info-value">
                    @if($itemRequest->kode_partner)
                        {{ $itemRequest->kode_partner }}
                        <span class="text-xs text-green-600 ml-1">(tersimpan)</span>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </div>
            </div>
            
            {{-- NPWP --}}
            <div>
                <div class="info-label">NPWP</div>
                <div class="info-value">
                    @if($itemRequest->npwp)
                        {{ $itemRequest->npwp }}
                        <span class="text-xs text-green-600 ml-1">(tersimpan)</span>
                    @else
                        <span class="text-gray-400">-</span>
                        <span class="text-xs text-orange-500 ml-1">(belum diisi)</span>
                    @endif
                </div>
            </div>
            
            {{-- Informasi status data partner --}}
            @if(!$itemRequest->kode_partner && !$itemRequest->npwp)
                <div class="warning-box mt-2">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Tidak ada data partner.
                </div>
            @elseif(!$itemRequest->partner && $itemRequest->kode_partner)
                <div class="warning-box mt-2">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Data partner dengan kode "{{ $itemRequest->kode_partner }}" tidak ditemukan di database master.
                </div>
            @endif
        </div>
    </div>

    {{-- Informasi SBU Koordinator (SESUAI FORM CREATE) --}}
    @if($itemRequest->sbuKoordinator)
    <div class="detail-card">
        <div class="section-header">
            <div class="section-icon" style="background:#f1f5f9">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div>
                <div class="section-title">SBU Koordinator</div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 gap-3">
            <div>
                <div class="info-label">Nama SBU</div>
                <div class="info-value">{{ $itemRequest->sbuKoordinator->nama_sbu ?? '-' }}</div>
            </div>
            <div>
                <div class="info-label">Penanggung Jawab</div>
                <div class="info-value">{{ $itemRequest->sbuKoordinator->penanggung_jawab ?? '-' }}</div>
            </div>
            @if($itemRequest->sbuKoordinator->email)
            <div>
                <div class="info-label">Email</div>
                <div class="info-value">{{ $itemRequest->sbuKoordinator->email }}</div>
            </div>
            @endif
            @if($itemRequest->sbuKoordinator->telp)
            <div>
                <div class="info-label">Telepon</div>
                <div class="info-value">{{ $itemRequest->sbuKoordinator->telp }}</div>
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Debug Info (Hapus setelah selesai debugging) --}}
    {{-- @if(config('app.debug'))
    <div class="detail-card" style="background: #f1f5f9;">
        <div class="section-header">
            <div class="section-icon" style="background:#94a3b8">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                </svg>
            </div>
            <div>
                <div class="section-title">Debug Info</div>
            </div>
        </div>
        <div class="space-y-1 text-xs">
            <div><span class="font-semibold">kode_partner di database:</span> {{ $itemRequest->kode_partner ?: 'NULL' }}</div>
            <div><span class="font-semibold">npwp di database:</span> {{ $itemRequest->npwp ?: 'NULL' }}</div>
            <div><span class="font-semibold">partner relation:</span> {{ $itemRequest->partner ? 'ADA' : 'TIDAK ADA' }}</div>
        </div>
    </div>
    @endif --}}

    {{-- Audit Info --}}
    <div class="detail-card">
        <div class="section-header" style="margin-bottom:12px; padding-bottom:8px;">
            <div class="section-icon" style="background:#f8fafc">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="section-title">Informasi System</div>
        </div>

        <div class="space-y-3">
            @if($itemRequest->creator)
            <div>
                <div class="info-label">Dibuat oleh</div>
                <div class="text-sm font-medium">{{ $itemRequest->creator->name }}</div>
                <div class="text-xs text-gray-400">{{ $itemRequest->created_at_wib }}</div>
            </div>
            @endif

            @if($itemRequest->updater)
            <div class="pt-3 border-t border-slate-100">
                <div class="info-label">Diupdate oleh</div>
                <div class="text-sm font-medium">{{ $itemRequest->updater->name }}</div>
                <div class="text-xs text-gray-400">{{ $itemRequest->updated_at_wib }}</div>
            </div>
            @endif
        </div>
    </div>
</div>
        </div>

        {{-- Items --}}
                <div class="detail-card mt-3">
                    <div class="section-header">
                        <div class="section-icon" style="background:#fdf4ff">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="section-title">Detail Item</div>
                            <div class="text-xs text-gray-400">{{ $itemRequest->items->count() }} item</div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th class="text-left">No</th>
                                    <th class="text-left">Kode Produk</th>
                                    <th class="text-left">Nama Produk</th>
                                    <th class="text-left">Kategori</th>
                                    <th class="text-left">Unit</th>
                                    <th class="text-right">Qty</th>
                                    <th class="text-right">Harga</th>
                                    <th class="text-right">Diskon</th>
                                    <th class="text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($itemRequest->items as $idx => $item)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="font-mono text-xs">{{ $item->kode_produk }}</td>
                                    <td class="font-medium">{{ $item->nama_produk }}</td>
                                    <td>{{ $item->kategori }}</td>
                                    <td>{{ $item->unit }}</td>
                                    <td class="text-right">{{ number_format($item->qty, 2) }}</td>
                                    <td class="text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="text-right">{{ $item->diskon_persen }}%</td>
                                    <td class="text-right font-semibold">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
    </div>
</x-app-layout>