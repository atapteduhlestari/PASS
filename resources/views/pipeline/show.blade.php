{{-- resources/views/pipeline/show.blade.php --}}
<x-app-layout>
     @php
        // Helper functions untuk badges
        if (!function_exists('getVisitTypeBadgeClass')) {
            function getVisitTypeBadgeClass($typeId) {
                // Sesuaikan dengan ID dan nama type visit dari database Anda
                $badges = [
                    1 => 'status-invoice',      // Site Visit
                    2 => 'status-down_payment', // Meeting
                    3 => 'status-packing',      // Presentation
                    4 => 'status-on_shipment',  // Negotiation
                    5 => 'status-completed',    // Follow Up
                    6 => 'status-canceled',     // Survey
                ];
                return $badges[$typeId] ?? 'status-invoice';
            }
        }
        
        if (!function_exists('getStageBadgeClass')) {
            function getStageBadgeClass($stage) {
                switch($stage) {
                    case 'op':
                        return 'status-op';
                    case 'win':
                        return 'status-win';
                    case 'lose':
                        return 'status-lose';
                    default:
                        return 'status-invoice';
                }
            }
        }
    @endphp
    <style>
        @keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.animate-slide-in {
    animation: slideIn 0.3s ease-out;
}

.custom-toast {
    transition: opacity 0.3s ease;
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

.btn-view { 
    color: #2563eb; 
    background: #eff6ff; 
}
.btn-view:hover { 
    background: #dbeafe; 
}
/* Lock Overlay Styles */
.lock-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.lock-content {
    background: white;
    border-radius: 24px;
    padding: 40px;
    text-align: center;
    max-width: 450px;
    animation: slideUp 0.3s ease;
}

@keyframes slideUp {
    from {
        transform: translateY(30px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.lock-icon {
    background: #fef3c7;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: #d97706;
}

.lock-title {
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 12px;
}

.lock-message {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 24px;
    line-height: 1.6;
}

.lock-button {
    background: #f59e0b;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}

.lock-button:hover {
    background: #d97706;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.lock-button:active {
    transform: translateY(0);
}

/* Disable scroll on body when locked */
body.locked {
    overflow: hidden;
}
</style>
    <style>
        /* Badge styles untuk stage */
.status-op { 
    background: #dbeafe; 
    color: #1e40af; 
    border-color: #bfdbfe; 
}
.status-win { 
    background: #dcfce7; 
    color: #14532d; 
    border-color: #bbf7d0; 
}
.status-lose { 
    background: #fee2e2; 
    color: #7f1d1f; 
    border-color: #fecaca; 
}
        .show-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
            margin-bottom: 16px;
        }
        .show-section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .show-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .show-title { font-size: 15px; font-weight: 700; color: #1e293b; }
        .show-subtitle { font-size: 12px; color: #94a3b8; margin-top: 1px; }

        .info-label {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }
        .info-value {
            font-size: 14px;
            color: #1e293b;
            font-weight: 500;
        }
        .info-value.muted { color: #94a3b8; font-style: italic; font-weight: 400; }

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

        .status-invoice      { background:#dbeafe; color:#1e40af; border-color:#bfdbfe; }
        .status-down_payment { background:#fef9c3; color:#854d0e; border-color:#fde68a; }
        .status-full_payment { background:#dcfce7; color:#14532d; border-color:#bbf7d0; }
        .status-packing      { background:#ede9fe; color:#5b21b6; border-color:#ddd6fe; }
        .status-on_shipment  { background:#ffe4e6; color:#9f1239; border-color:#fecdd3; }
        .status-completed    { background:#22c55e; color:#ffffff; border-color:#16a34a; }
        .status-canceled     { background:#fee2e2; color:#7f1d1f; border-color:#fecaca; }

        /* Items table */
        .items-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .items-table th {
            padding: 8px 12px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
            border-bottom: 1px solid #e2e8f0;
        }
        .items-table td {
            padding: 11px 12px;
            color: #1e293b;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .items-table tbody tr:last-child td { border-bottom: none; }
        /* .items-table tbody tr:hover td { background: #f8fafc; } */
        .items-table tfoot tr td {
            padding: 8px 12px;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            border-bottom: none;
        }
        #stakeholders-table tbody tr:hover td {
    background: transparent !important;
}
        .items-table tfoot tr:last-child td {
            font-size: 15px;
            font-weight: 800;
            color: #1e40af;
            padding-top: 12px;
            border-top: 2px solid #bfdbfe;
        }

        /* Documents table */
        .documents-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .documents-table th {
            padding: 8px 10px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid #e2e8f0;
        }
        .documents-table td {
            padding: 10px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        /* Summary panel */
        .show-summary {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border-radius: 14px;
            padding: 20px 24px;
            color: white;
        }
        .sum-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            font-size: 13px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sum-row:last-child { border: none; }
        .sum-row.total-row {
            font-size: 17px;
            font-weight: 800;
            padding-top: 12px;
            margin-top: 4px;
            border-top: 1.5px solid rgba(255,255,255,0.3);
        }
        .sum-label { opacity: 0.8; }

        /* Action buttons */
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
            border: none;
            cursor: pointer;
        }
        .btn-back    { background:#f1f5f9; color:#475569; }
        .btn-back:hover { background:#e2e8f0; }
        .btn-edit    { background:#fffbeb; color:#d97706; border:1.5px solid #fde68a; }
        .btn-edit:hover { background:#fef3c7; }
        .btn-print   { background:#f0fdf4; color:#15803d; border:1.5px solid #bbf7d0; }
        .btn-print:hover { background:#dcfce7; }
        .btn-update-status { background:#2563eb; color:#fff; }
        .btn-update-status:hover { background:#1d4ed8; }
        .btn-upload { background:#2563eb; color:#fff; padding:6px 16px; border-radius:8px; font-size:12px; }
        .btn-upload:hover { background:#1d4ed8; }
    </style>

    <div class="container mx-auto px-4 py-6">
      {{-- Header with Actions --}}
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Detail Pipeline</h1>
    <div class="flex gap-2">
        <a href="{{ route('pipeline.index') }}" class="action-btn btn-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
        
        {{-- Tombol Edit (hanya jika projectreg_id == null) --}}
        @if(is_null($pipeline->projectreg_id))
        <a href="{{ route('pipeline.edit', $pipeline->slug) }}" class="action-btn btn-edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit
        </a>
        @endif
        @php
    // Cek apakah sudah ada penawaran (quotation) dengan no_proyek = pipeline_code
    $hasPenawaran = \App\Models\Penawaran::where('no_proyek', $pipeline->pipeline_code)->exists();
@endphp
       {{-- Tombol Delete (hanya jika projectreg_id == null DAN BELUM ada penawaran) --}}
@if(is_null($pipeline->projectreg_id) && !$hasPenawaran)
<form action="{{ route('pipeline.destroy', $pipeline->slug) }}" 
      method="POST" 
      class="inline" 
      onsubmit="return confirm('Apakah Anda yakin ingin menghapus pipeline ini? Data yang dihapus tidak dapat dikembalikan.');">
    @csrf
    @method('DELETE')
    <button type="submit" class="action-btn" style="background:#fee2e2; color:#991b1b; border:1.5px solid #fecaca;">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
        </svg>
        Hapus
    </button>
</form>
@endif
    </div>
</div>

{{-- Informasi Audit --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6 pt-4 border-t border-gray-200">
    <div class="flex items-center gap-2">
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        <span class="text-xs text-gray-400">Dibuat:</span>
        <span class="text-xs text-gray-700">{{ $pipeline->creator->name ?? 'System' }}</span>
        <span class="text-xs text-gray-400">|</span>
        <span class="text-xs text-gray-400">{{ $pipeline->create_at ? \Carbon\Carbon::parse($pipeline->create_at)->format('d/m/Y H:i') : '-' }}</span>
    </div>
    <div class="flex items-center gap-2">
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        <span class="text-xs text-gray-400">Update:</span>
        <span class="text-xs text-gray-700">{{ $pipeline->updater->name ?? '-' }}</span>
        <span class="text-xs text-gray-400">|</span>
        <span class="text-xs text-gray-400">{{ $pipeline->update_at ? \Carbon\Carbon::parse($pipeline->update_at)->format('d/m/Y H:i') : '-' }}</span>
    </div>
</div>

{{-- LOCKED OVERLAY (jika pipeline code belum ada) --}}
@php
    $userRole = Auth::user()->role;
    $isPartner = ($userRole === 'partner' || $userRole === 'partnership');
    $isAdminOrSbu = in_array($userRole, ['admin_pusat', 'sbu_koordinator']);
    
    // Lock hanya untuk Partner yang belum punya pipeline_code
    $showLock = $isPartner && (!$pipeline->pipeline_code || $pipeline->pipeline_code === '-' || $pipeline->pipeline_code === null);
@endphp

@if($showLock)
<div id="lockOverlay" class="lock-overlay">
    <div class="lock-content">
        <div class="lock-icon">
            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h3 class="lock-title">Pipeline Code Belum Digenerate</h3>
        <p class="lock-message">Anda perlu generate Pipeline Code terlebih dahulu untuk dapat:<br>
            • Membuat Penawaran<br>
            • Menambah Activity<br>
            • Upload Dokumen
        </p>
        <button onclick="updatePipelineCode({{ $pipeline->pipeline_id }})" class="lock-button">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Generate Pipeline Code Sekarang
        </button>
    </div>
</div>
@endif
        </div>

      <div id="mainContent" class="main-content" 
     style="{{ $showLock ? 'pointer-events: none; opacity: 0.5;' : '' }}">
   {{-- List Sales Order --}}
@php
    // Cek apakah pipeline ini bagian dari project register (kolaborasi)
    $isCollaboration = !empty($pipeline->projectreg_id);
    
    if ($isCollaboration) {
        // Ambil semua pipeline_code dari projectreg_id yang sama
        $pipelineCodes = \App\Models\MstPipeline::where('projectreg_id', $pipeline->projectreg_id)
            ->whereNotNull('pipeline_code')
            ->where('pipeline_code', '!=', '-')
            ->pluck('pipeline_code')
            ->toArray();
        
        // Ambil SO berdasarkan semua pipeline_code yang ditemukan
        $salesOrders = \App\Models\SalesOrder::whereIn('nomor_proyek', $pipelineCodes)
         ->where('status', '!=', 'canceled')  // 🔥 TAMBAHKAN INI
            ->with(['customer', 'itemRequests'])
            ->orderBy('created_at', 'desc')
            ->get();
    } else {
        // Jika tidak ada projectreg_id, ambil SO berdasarkan pipeline_code sendiri
        $salesOrders = \App\Models\SalesOrder::where('nomor_proyek', $pipeline->pipeline_code)
          ->where('status', '!=', 'canceled')  // 🔥 TAMBAHKAN INI
            ->with(['customer', 'itemRequests'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    // Hitung total dari semua SO
    $totalSalesOrders = $salesOrders->sum(function($so) {
        return $so->total_penjualan ?? $so->grand_total ?? 0;
    });
@endphp

@if($salesOrders->isNotEmpty())
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #dcfce7; color: #166534;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">Sales Order</h3>
            <p class="show-subtitle">
                @if($isCollaboration)
                    Sales Order untuk proyek kolaborasi ini
                @else
                    Sales Order untuk pipeline ini
                @endif
            </p>
        </div>
    </div>

    {{-- Tampilkan SO yang ada --}}
    <div class="overflow-x-auto">
        <table class="items-table">
            <thead>
                <tr>
                    <th width="25%">No SO</th>
                    <th width="25%">Nomor IR</th>
                    <th width="15%">Tanggal Kontrak</th>
                    <th width="20%">Customer</th>
                    <th width="10%">Status SO</th>
                    <th width="15%">Total Penjualan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salesOrders as $index => $so)
                @php
                    $sourcePipeline = \App\Models\MstPipeline::where('pipeline_code', $so->nomor_proyek)->first();
                    $partnerName = $sourcePipeline && $sourcePipeline->partner ? $sourcePipeline->partner->nama_perusahaan : '-';
                    
                    $latestItemRequest = $so->itemRequests->sortByDesc('created_at')->first();
                    $irNumber = $latestItemRequest ? $latestItemRequest->nomor_ir : '-';
                    $irId = $latestItemRequest ? $latestItemRequest->id : null;
                    
                    $statusColor = match($so->status) {
                        'invoice' => 'bg-yellow-100 text-gray-700',
                        'down_payment' => 'bg-yellow-300 text-black',
                        'full_payment' => 'bg-green-400 text-white',
                        'packing' => 'bg-blue-100 text-black',
                        'on_shipment' => 'bg-blue-400 text-white',
                        'completed' => 'bg-green-100 text-black',
                        default => 'bg-gray-500 text-gray-600'
                    };
                    
                    $statusLabel = match($so->status) {
                        'invoice' => 'Invoice',
                        'down_payment' => 'Down Payment',
                        'full_payment' => 'Full Payment',
                        'packing' => 'Packing',
                        'on_shipment' => 'On Shipment',
                        'complete' => 'Complete',
                        default => ucfirst($so->status ?? '-')
                    };
                @endphp
                 @php
                            $userRole = Auth::user()->role;
                            $routePrefix = match($userRole) {
                                'admin_pusat' => 'admin.sales-orders.show',
                                'sbu_koordinator' => 'sbu.sales-orders.show',
                                default => 'partnership.sales-orders.show'
                            };
                        @endphp

                        @php
    $userRole = Auth::user()->role;
    $routePrefixIR = match($userRole) {
        'admin_pusat' => 'admin.item-requests.show',
        'sbu_koordinator' => 'sbu.item-requests.show',
        default => 'partnership.item-requests.show'
    };
     @endphp

                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                    <td class="font-mono text-sm font-medium">
    <div class="flex items-center gap-2">
        <span class="text-blue-600">{{ $so->nomor_so ?? $so->sales_order_number ?? '-' }}</span>
        <a href="{{ route($routePrefix, $so->slug ?? $so->id) }}" 
           class="text-blue-500 hover:text-blue-700"
           target="_blank"
           title="Lihat Sales Order">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
        </a>
    </div>
</td><td class="text-sm">
    @if($irNumber != '-')
        <div class="flex items-center gap-2">
            <span class="text-purple-600 font-mono">{{ $irNumber }}</span>
           <a href="{{ route($routePrefixIR, $latestItemRequest->slug) }}" 
   target="_blank" 
   class="text-purple-500 hover:text-purple-700" 
   title="Lihat Item Request">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
    </svg>
</a>
        </div>
    @else
        <span class="text-gray-400">-</span>
    @endif
</td>
                    <td class="text-sm">
                        {{ $so->tanggal_kontrak ? \Carbon\Carbon::parse($so->tanggal_kontrak)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="text-sm">
                        {{ $so->customer->company_name ?? $so->customer->customer_name ?? '-' }}
                    </td>
                    <td>
                        <span class="inline-flex px-2 py-1 rounded-lg text-xs font-medium {{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                    <td class="text-right font-semibold">
                        @php
                            $totalSetelahDiskon = $so->total_setelah_diskon ?? $so->grand_total ?? 0;
                            $ppnRate = ($so->ppn);
                            $grandTotal = $totalSetelahDiskon + $ppnRate;
                        @endphp
                        Rp {{ number_format($grandTotal, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    {{-- Informasi pembuat SO (jika kolaborasi) --}}
    @if($isCollaboration && isset($partnerName) && $partnerName != '-')
        <div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
            <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Sales Order ini dibuat oleh partner: <strong>{{ $partnerName }}</strong></span>
            </div>
        </div>
    @endif
</div>
@endif
  {{-- ============================================ --}}
{{-- INFORMASI PIPELINE & PROYEK (DIGABUNG) --}}
{{-- ============================================ --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-semibold text-gray-800">Informasi Proyek</h3>
                <p class="text-xs text-gray-500">Data lengkap proyek</p>
            </div>
        </div>
    </div>

    <div class="p-6">
        {{-- Project Register Code (jika ada) --}}
        @if($pipeline->projectreg_id)
        <div class="mb-6 pb-3 border-b border-gray-100">
            <div class="text-xs font-semibold text-blue-600 uppercase tracking-wider">
                ATL Register Code : {{ $pipeline->projectRegister->projectreg_code ?? '-' }}
            </div>
        </div>
        @endif

        {{-- BARIS 1: Pipeline Code, Pipeline Name, Status (3 kolom) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 pb-4 border-b border-gray-200">
            <div>
    <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode Proyek</div>
    <div class="text-sm text-gray-800 font-mono mt-1">
        @if($pipeline->pipeline_code && $pipeline->pipeline_code !== '-')
            <span class="text-blue-600 font-semibold">{{ $pipeline->pipeline_code }}</span>
        @else
            {{-- CEK APAKAH BOLEH GENERATE PIPELINE CODE --}}
            @php
                $userRole = Auth::user()->role;
                
                // Cek apakah partner_temporary == YES dari pipeline ini
                $isPartnerTemporary = false;
                if(isset($pipeline) && $pipeline->partner_id) {
                    $partner = \App\Models\Partner::find($pipeline->partner_id);
                    if($partner && $partner->partner_temporary == 'YES') {
                        $isPartnerTemporary = true;
                    }
                }
                
                // Hanya admin_pusat dan sbu (sbu_koordinator) yang bisa generate, dan hanya jika partner_temporary == YES
                $canGeneratePipelineCode = in_array($userRole, ['admin_pusat', 'sbu_koordinator']) && $isPartnerTemporary;
            @endphp
            
            @if($canGeneratePipelineCode)
                <button onclick="generatePipelineCode({{ $pipeline->pipeline_id }})" 
                        class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded bg-blue-100 text-blue-700 hover:bg-blue-200 transition-colors">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Generate Pipeline Code
                    @if($isPartnerTemporary)
                        <span class="text-[10px] ml-1">(Temporary Partner)</span>
                    @endif
                </button>
            @else
                <span class="text-gray-400">Belum digenerate</span>
                @if($isPartnerTemporary)
                    <div class="text-xs text-yellow-600 mt-1">
                        *Hubungi admin untuk generate code
                    </div>
                @endif
            @endif
        @endif
    </div>
</div>
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Proyek</div>
                <div class="text-sm text-gray-800 font-medium mt-1">{{ $pipeline->pipeline_name ?? '-' }}</div>
            </div>
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Status Pipeline</div>
                <div class="mt-1">
                    @php
                        $statusMap = [
                            'new' => ['color' => 'bg-blue-100 text-blue-700', 'text' => 'New'],
                            'on_proses' => ['color' => 'bg-yellow-100 text-yellow-700', 'text' => 'On Proses'],
                            'on_hold' => ['color' => 'bg-red-100 text-red-700', 'text' => 'On Hold'],
                            'complete' => ['color' => 'bg-green-100 text-green-700', 'text' => 'Complete'],
                            'win' => ['color' => 'bg-green-100 text-green-700', 'text' => 'WIN'],
                            'lose' => ['color' => 'bg-red-100 text-red-700', 'text' => 'LOSE'],
                        ];
                        $status = $pipeline->pipeline_status ?? 'new';
                        $statusColor = $statusMap[$status]['color'] ?? 'bg-gray-100 text-gray-700';
                        $statusText = $statusMap[$status]['text'] ?? ucfirst($status);
                    @endphp
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        {{ $statusText }}
                    </span>
                </div>
            </div>
        </div>

        {{-- BARIS 2: Pipeline Stage & PF (2 kolom) --}}
        @php
            $latestActivity = null;
            $stageData = null;
            $pfData = null;
            
            if ($pipeline->projectreg_id) {
                $latestActivity = \App\Models\MstPipelineAct::where('projectreg_id', $pipeline->projectreg_id)->orderBy('id', 'desc')->first();
            } else {
                $latestActivity = $pipeline->activities()->with('visitType')->get()->last();
            }
            
            if ($latestActivity && $latestActivity->stage) $stageData = \App\Models\MstPipelineStage::find($latestActivity->stage);
            if ($latestActivity && $latestActivity->pf) $pfData = \App\Models\MstPipelinePF::find($latestActivity->pf);
        @endphp

       <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 pb-4 border-b border-gray-200">
    <div>
        <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Stage</div>
        <div class="mt-1">
            @if($pipeline->pipelineStage)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                    {{ $pipeline->pipelineStage->stage_name }} ({{ $pipeline->pipelineStage->stage_percent }}%)
                </span>
            @else
                <span class="text-sm text-gray-400 italic">-</span>
            @endif
        </div>
    </div>
    <div>
        <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">PF (Probability Factor)</div>
        <div class="mt-1">
            @if($pipeline->pipelinePf)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                    {{ $pipeline->pipelinePf->pf_name }} ({{ $pipeline->pipelinePf->pf_percent }}%)
                </span>
            @else
                <span class="text-sm text-gray-400 italic">-</span>
            @endif
        </div>
    </div>
</div>

        {{-- BARIS 3: Wilayah Proyek, Alamat Proyek, Info Proyek (3 kolom) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 pb-4 border-b border-gray-200">
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Wilayah Proyek</div>
                <div class="text-sm text-gray-800 mt-1">
                    @php
                        $kodeWilayah = $pipeline->kode_wilayah_id ?? $pipeline->wilayah->id ?? '';
                        $display = '-';
                        if ($kodeWilayah) {
                            $kabupaten = \App\Models\WilayahIndo::where('id', $kodeWilayah)->first();
                            if ($kabupaten) {
                                $kodeProvinsi = substr($kodeWilayah, 0, 2);
                                $provinsi = \App\Models\WilayahIndo::where('id', $kodeProvinsi)->where('tipe', 'provinsi')->first();
                                $display = $kodeWilayah . ' - ' . $kabupaten->nama;
                                if ($provinsi) $display .= ', ' . $provinsi->nama;
                            }
                        }
                    @endphp
                    {{ $display }}
                </div>
            </div>
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Alamat Proyek</div>
                <div class="text-sm text-gray-800 mt-1">{{ $pipeline->alamat_proyek ?? '-' }}</div>
            </div>
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Sumber Informasi Proyek</div>
                <div class="mt-1">
                    @if($pipeline->projectreg_type)
                        @php
                            $typeMap = ['O' => 'Other', 'B' => 'BCI - Asia', 'L' => 'LPSE', 'S' => 'Sosial Media', 'W' => 'Website'];
                            $typeText = $typeMap[$pipeline->projectreg_type] ?? ucfirst($pipeline->projectreg_type);
                            $typeColor = match($pipeline->projectreg_type) {
                                'B' => 'bg-indigo-100 text-indigo-700', 'L' => 'bg-green-100 text-green-700',
                                'S' => 'bg-pink-100 text-pink-700', 'W' => 'bg-purple-100 text-purple-700',
                                default => 'bg-gray-100 text-gray-700'
                            };
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $typeColor }}">
                            {{ $typeText }}
                        </span>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- BARIS 4: Estimate Project Value, Luas Proyek (2 kolom) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 pb-4 border-b border-gray-200">
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Estimasi Nilai Proyek</div>
                <div class="text-sm text-gray-800 font-semibold mt-1">
                    {{ $pipeline->estimate_value ? 'Rp ' . number_format($pipeline->estimate_value, 0, ',', '.') : '-' }}
                </div>
            </div>
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Luas Proyek</div>
                <div class="text-sm text-gray-800 mt-1">{{ $pipeline->luas_proyek ? $pipeline->luas_proyek . ' m²' : '-' }}</div>
            </div>
        </div>

        {{-- BARIS 5: Estimate Start, Estimate End, Estimasi Kirim Barang (3 kolom) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 pb-4 border-b border-gray-200">
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Estimasi Tanggal Mulai Konstruksi</div>
                <div class="text-sm text-gray-800 mt-1">{{ $pipeline->estimate_const_start ? \Carbon\Carbon::parse($pipeline->estimate_const_start)->format('d/m/Y') : '-' }}</div>
            </div>
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Estimasi Tanggal Berakhir Konstruksi</div>
                <div class="text-sm text-gray-800 mt-1">{{ $pipeline->estimate_const_end ? \Carbon\Carbon::parse($pipeline->estimate_const_end)->format('d/m/Y') : '-' }}</div>
            </div>
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Estimasi Kirim Barang (Due Date)</div>
                <div class="text-sm text-gray-800 mt-1">{{ $pipeline->due_date_proyek ? \Carbon\Carbon::parse($pipeline->due_date_proyek)->format('d/m/Y') : '-' }}</div>
            </div>
        </div>

        {{-- BARIS 6: Suggested Product & Catatan (2 kolom) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 pb-4 border-b border-gray-200">
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Produk Disarankan</div>
                <div class="mt-1">
                    @if($pipeline->suggested_product)
                        @php $products = explode(', ', $pipeline->suggested_product); @endphp
                        <div class="flex flex-wrap gap-2">
                            @foreach($products as $product)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                    {{ $product }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <span class="text-sm text-gray-400">-</span>
                    @endif
                </div>
            </div>
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Catatan</div>
                <div class="text-sm text-gray-800 mt-1">{{ $pipeline->catatan ?? '-' }}</div>
            </div>
        </div>

        {{-- BARIS 7: Collaboration (1 kolom) --}}
        <div class="grid grid-cols-1 gap-4">
            <div>
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kolaborasi</div>
                <div class="mt-1">
                    @if($pipeline->collaboration == 'C')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Kolaborasi</span>
                    @elseif($pipeline->collaboration == 'N')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Tidak Kolaborasi</span>
                    @elseif($pipeline->collaboration == 'P')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Proses</span>
                    @else
                        <span class="text-sm text-gray-400">-</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Informasi Customer (jika ada) --}}
@if($pipeline->cust_id)
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #fef9c3; color: #854d0e;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">Informasi Customer</h3>
            <p class="show-subtitle">Data customer terkait pipeline</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <div class="info-label">Nama Customer</div>
            <div class="info-value">{{ $pipeline->customer->customer_name ?? '-' }}</div>
        </div>
        <div>
            <div class="info-label">Perusahaan</div>
            <div class="info-value">{{ $pipeline->customer->company_name ?? '-' }}</div>
        </div>
        <div>
            <div class="info-label">Tipe Customer</div>
            <div class="info-value">
                <span class="status-pill" style="background: #f1f5f9; color: #475569; border-color: #e2e8f0; padding: 2px 8px;">
                    {{ $pipeline->customer->customerType->name ?? '-' }}
                </span>
            </div>
        </div>
        <div>
            <div class="info-label">Alamat</div>
            <div class="info-value">{{ $pipeline->customer->address ?? '-' }}</div>
        </div>
        <div>
            <div class="info-label">Email</div>
            <div class="info-value">{{ $pipeline->customer->email ?? '-' }}</div>
        </div>
        <div>
            <div class="info-label">Telepon</div>
            <div class="info-value">{{ $pipeline->customer->phone ?? '-' }}</div>
        </div>
    </div>
</div>
@endif

        {{-- BCI Information --}}
@if(isset($pipeline) && $pipeline->projectreg_type == 'B')
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #dcfce7; color: #166534;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">BCI Information</h3>
            <p class="show-subtitle">Business Cycle Information</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <div class="info-label">BCI ID (Manual)</div>
            <div class="info-value">{{ $pipeline->bci_id ?: '-' }}</div>
        </div>
        
        <div>
            <div class="info-label">BCI Stage</div>
            <div class="info-value">
                @if($dataBci)
                    <span class="status-pill" style="background: {{ $dataBci->warna }}20; color: {{ $dataBci->warna }}; border-color: {{ $dataBci->warna }}40;">
                        <span class="status-pill-dot"></span>
                        {{ $dataBci->bci_stage }}% - {{ $dataBci->bci_status }}
                    </span>
                @else
                    <span class="text-gray-400">-</span>
                @endif
            </div>
        </div>
        
        <div>
            <div class="info-label">BCI Status</div>
            <div class="info-value">{{ $dataBci->bci_status ?? '-' }}</div>
        </div>
    </div>
</div>
@endif

        {{-- Pipeline Items --}}
{{-- Cek apakah sudah ada Sales Order --}}
@php
     $hasSalesOrder = \App\Models\SalesOrder::where('nomor_proyek', $pipeline->pipeline_code)
    ->where('status', '!=', 'canceled')  // 🔥 TAMBAHKAN INI
    ->exists();

    $pipelineCodes = [$pipeline->pipeline_code];

    // Jika kolaborasi, cek semua pipeline dalam project register
    if (!empty($pipeline->projectreg_id)) {
        $pipelineCodes = \App\Models\MstPipeline::where('projectreg_id', $pipeline->projectreg_id)
            ->pluck('pipeline_code')
            ->toArray();
          $hasSalesOrder = \App\Models\SalesOrder::where('nomor_proyek', $pipeline->pipeline_code)
    ->where('status', '!=', 'canceled')  // 🔥 TAMBAHKAN INI
    ->exists();
    }
    
    // Jika ada SO, ambil data dari SO
    $soData = null;
    $soItems = collect();
    if ($hasSalesOrder) {
       $soData = \App\Models\SalesOrder::whereIn('nomor_proyek', $pipelineCodes)
    ->where('status', '!=', 'canceled')  // 🔥 TAMBAHKAN INI
    ->first();
        
        // Jika kolaborasi, ambil SO pertama (karena hanya boleh 1)
        if (empty($soData) && !empty($pipeline->projectreg_id)) {
            $soData = \App\Models\SalesOrder::whereIn('nomor_proyek', $pipelineCodes)
    ->where('status', '!=', 'canceled')  // 🔥 TAMBAHKAN INI
    ->first();
        }
        
        if ($soData) {
            $soItems = $soData->items ?? collect();
        }
    }
@endphp

{{-- Pipeline / Sales Order Items --}}
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #f1f5f9; color: #334155;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">
                @if($hasSalesOrder)
                    Sales Order Items
                @else
                    Pipeline Items
                @endif
            </h3>
            <p class="show-subtitle">
                @if($hasSalesOrder)
                    Produk-produk dalam Sales Order (sudah final)
                @else
                    Produk-produk dalam pipeline (masih draft)
                @endif
            </p>
        </div>
        @if($hasSalesOrder && $soData)
            <div class="ml-auto">
                <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-100 text-green-700 rounded-lg text-xs font-semibold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Berdasarkan Sales Order: {{ $soData->nomor_so ?? $soData->no_so ?? '-' }}
                </span>
            </div>
        @endif
    </div>
    
    <div class="overflow-x-auto">
        <table class="items-table">
            <thead>
                <tr>
                    <th width="3%">No</th>
                    <th width="12%">Kode Produk</th>
                    <th width="15%">Nama Produk</th>
                    <th width="8%">Kategori</th>
                    <th width="10%">Harga Pricelist</th>
                    <th width="8%">HPP</th>
                    <th width="6%">Diskon %</th>
                    <th width="8%">Diskon Rp</th>
                    <th width="6%">Qty</th>
                    <th width="6%">Unit</th>
                    <th width="10%">Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $items = $hasSalesOrder ? $soItems : $pipeline->items;
                @endphp
                
                @forelse($items as $index => $item)
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-mono text-xs">{{ $item->kode_produk ?? '-' }}</td>
                    <td>
                        <div class="font-medium text-sm">{{ $item->nama_produk }}</div>
                        @if(!empty($item->spesifikasi))
                            <div class="text-xs text-gray-400">{{ Str::limit($item->spesifikasi, 40) }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="inline-flex px-2 py-0.5 rounded-md text-xs bg-gray-100 text-gray-600">
                            {{ $item->kategori ?? '-' }}
                        </span>
                    </td>
                    <td class="text-right">Rp {{ number_format($item->harga_pricelist ?? $item->harga ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->hpp_produk ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">
                        @if(($item->diskon_persen ?? 0) > 0)
                            <span class="text-orange-600 font-semibold">{{ number_format($item->diskon_persen, 0) }}%</span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">
                        @if(($item->diskon_nominal ?? 0) > 0)
                            Rp {{ number_format($item->diskon_nominal, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right font-semibold">{{ number_format($item->qty, 2) }}</td>
                    <td>{{ $item->unit ?? '-' }}</td>
                    <td class="text-right font-semibold text-blue-600">{{ number_format($item->jumlah, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <p>
                            @if($hasSalesOrder)
                                Tidak ada item dalam Sales Order
                            @else
                                Tidak ada item dalam pipeline
                            @endif
                        </p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Summary --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="md:col-start-3">
        <div class="show-summary">
            @if($hasSalesOrder && $soData)
                {{-- Summary dari Sales Order --}}
                <div class="sum-row">
                    <span class="sum-label">Subtotal</span>
                    <span>Rp {{ number_format($soData->subtotal ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="sum-row">
                    <span class="sum-label">Diskon</span>
                    <span>Rp {{ number_format($soData->diskon ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="sum-row">
                    <span class="sum-label">Total Setelah Diskon</span>
                    <span>Rp {{ number_format($soData->total_setelah_diskon ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="sum-row">
    <span class="sum-label">PPN ({{ $soData->ppn_persen ?? 11 }}%)</span>
    <span>Rp {{ number_format($soData->ppn ?? 0, 0, ',', '.') }}</span>
</div>
              <div class="sum-row total-row">
    <span class="sum-label">Grand Total</span>
    <span>Rp {{ number_format(($soData->total_setelah_diskon ?? 0) + ($soData->ppn ?? 0), 0, ',', '.') }}</span>
</div>
            @else
                {{-- Summary dari Pipeline --}}
                <div class="sum-row">
                    <span class="sum-label">Subtotal</span>
                    <span>Rp {{ number_format($pipeline->subtotal ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="sum-row">
                    <span class="sum-label">Diskon</span>
                    <span>Rp {{ number_format($pipeline->diskon ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="sum-row">
                    <span class="sum-label">Total Setelah Diskon</span>
                    <span>Rp {{ number_format($pipeline->subtotal - $pipeline->diskon ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="sum-row">
                    <span class="sum-label">PPN (11%)</span>
                    <span>Rp {{ number_format(($pipeline->subtotal - $pipeline->diskon) * 11/ 100 ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="sum-row total-row">
                    <span class="sum-label">Grand Total</span>
                    <span>Rp {{ number_format(($pipeline->subtotal - $pipeline->diskon)*11/100 + ($pipeline->subtotal - $pipeline->diskon) ?? 0, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Pipeline Stakeholders --}}
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #fef9c3; color: #854d0e;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">Pipeline Stakeholders</h3>
            <p class="show-subtitle">Para pemangku kepentingan dalam proyek ini (Owner, Arsitek, Kontraktor)</p>
        </div>
    </div>

    @php
        // Kelompokkan stakeholder berdasarkan kelompok customer type
        $ownerStakeholders = [];
        $arsitekStakeholders = [];
        $kontraktorStakeholders = [];
        
        foreach($allPipelineStakeholders ?? [] as $stakeholder) {
            $customer = $stakeholder->customer ?? null;
            $kelompok = $customer && $customer->customerType ? $customer->customerType->kelompok : '';
            
            if($kelompok == 'owner') {
                $ownerStakeholders[] = $stakeholder;
            } elseif($kelompok == 'arsitek') {
                $arsitekStakeholders[] = $stakeholder;
            } elseif($kelompok == 'contractor') {
                $kontraktorStakeholders[] = $stakeholder;
            }
        }
        
        $userRole = Auth::user()->role;
        $currentUser = Auth::user();
    @endphp

    {{-- ========== 1. OWNER ========== --}}
    @if(count($ownerStakeholders) > 0)
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-indigo-50 px-4 py-2 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <h4 class="font-semibold text-gray-800">Owner / Pemilik Proyek</h4>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="items-table w-full">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama Perusahaan</th>
                        <th width="10%">PIC</th>
                        <th width="8%">Tipe</th>
                        <th width="15%">Partner</th>
                        <th width="8%">SBU</th>
                        <th width="15%">Wilayah</th>
                        <th width="10%">Penawaran</th>
                     </thead>
                <tbody>
                    @foreach($ownerStakeholders as $index => $sh)
                        @php
                            $customer = $sh->customer ?? null;
                            $partner = $customer->partner ?? null;
                            $sbu = $partner->sbuKoordinator ?? null;
                            
                            $isOwnCustomer = false;
                            if ($customer && $mainPartnerId && $customer->partner_id == $mainPartnerId) {
                                $isOwnCustomer = true;
                            }
                            
                            $kodeWilayah = '-';
                            $displayWilayah = '-';
                            
                            if ($partner && !empty($partner->kode_partner)) {
                                $kodeWilayah = substr($partner->kode_partner, 0, 5);
                                static $wilayahCache = [];
                                if (!isset($wilayahCache[$kodeWilayah])) {
                                    $wilayahCache[$kodeWilayah] = \App\Models\WilayahIndo::find($kodeWilayah);
                                }
                                $wilayah = $wilayahCache[$kodeWilayah];
                                $displayWilayah = $kodeWilayah . ' - ' . ($wilayah ? $wilayah->nama : $kodeWilayah);
                            } elseif ($customer && !empty($customer->kode_wilayah)) {
                                $kodeWilayah = $customer->kode_wilayah;
                                static $customerWilayahCache = [];
                                if (!isset($customerWilayahCache[$kodeWilayah])) {
                                    $customerWilayahCache[$kodeWilayah] = \App\Models\WilayahIndo::find($kodeWilayah);
                                }
                                $wilayah = $customerWilayahCache[$kodeWilayah];
                                $displayWilayah = $kodeWilayah . ' - ' . ($wilayah ? $wilayah->nama : $kodeWilayah);
                            }
                            
                            $hasPartner = $partner && !empty($partner->id);
                            
                            $penawaranCount = 0;
                            if ($customer) {
                                if ($pipeline->projectreg_id) {
                                    $pipelineCodes = \App\Models\MstPipeline::where('projectreg_id', $pipeline->projectreg_id)->pluck('pipeline_code')->toArray();
                                    $penawaranCount = \App\Models\Penawaran::where('customer_id', $customer->id)->whereIn('no_proyek', $pipelineCodes)->count();
                                } else {
                                    $penawaranCount = \App\Models\Penawaran::where('customer_id', $customer->id)->where('no_proyek', $pipeline->pipeline_code)->count();
                                }
                            }
                            
                            $hasSalesOrder = false;
                            $hasPipelineCode = !empty($pipeline->pipeline_code);
                            
                            if ($hasPipelineCode) {
                                $hasSalesOrder = \App\Models\SalesOrder::where('nomor_proyek', $pipeline->pipeline_code)->where('status', '!=', 'canceled')->exists();
                                if (!$hasSalesOrder && !empty($pipeline->projectreg_id)) {
                                    $pipelineCodes = \App\Models\MstPipeline::where('projectreg_id', $pipeline->projectreg_id)->pluck('pipeline_code')->toArray();
                                    $hasSalesOrder = \App\Models\SalesOrder::whereIn('nomor_proyek', $pipelineCodes)->where('status', '!=', 'canceled')->exists();
                                }
                            }
                            
                            $pipelinePartnerId = $pipeline->partner_id ?? null;
                            $isPartnerTemporary = false;
                            $customerPartnerId = null;
                            if(isset($customer) && $customer->partner_id) {
                                $customerPartnerId = $customer->partner_id;
                                $partnerTemp = \App\Models\Partner::find($customer->partner_id);
                                if($partnerTemp && $partnerTemp->partner_temporary == 'YES') $isPartnerTemporary = true;
                            }
                            
                            $isCustomerFromPipelinePartner = ($pipelinePartnerId && $customerPartnerId && $pipelinePartnerId == $customerPartnerId);
                            
                            $isUnderSbu = false;
                            if($userRole == 'sbu_koordinator' && $customerPartnerId) {
                                $sbuId = $currentUser->sbu_id ?? null;
                                if($sbuId) {
                                    $partnerTemp = \App\Models\Partner::find($customerPartnerId);
                                    if($partnerTemp && $partnerTemp->sbu_koordinator_id == $sbuId) $isUnderSbu = true;
                                }
                            }
                            
                            $canCreatePenawaran = false;
                            if (!$hasSalesOrder && $hasPipelineCode) {
                                if($userRole == 'admin_pusat') {
                                    $canCreatePenawaran = $isCustomerFromPipelinePartner;
                                } elseif($userRole == 'partner') {
                                    $canCreatePenawaran = $isOwnCustomer && !$isPartnerTemporary && $isCustomerFromPipelinePartner;
                                } elseif($userRole == 'partnership') {
                                    $canCreatePenawaran = $isOwnCustomer && $isCustomerFromPipelinePartner;
                                } elseif($userRole == 'sbu_koordinator') {
                                    $canCreatePenawaran = $isUnderSbu && $isCustomerFromPipelinePartner;
                                }
                            }
                        @endphp
                        <tr class="{{ $isOwnCustomer ? 'bg-green-600' : '' }}">
                            <td class="text-center {{ $isOwnCustomer ? 'text-white' : 'text-gray-700' }}">{{ $index + 1 }}</td>
                            <td><div class="font-medium {{ $isOwnCustomer ? 'text-white' : 'text-gray-800' }}">{{ $customer->company_name ?? $customer->customer_name ?? '-' }}</div></td>
                            <td class="{{ $isOwnCustomer ? 'text-white' : 'text-gray-700' }}">{{ $customer->pic_name ?? $customer->customer_name ?? '-' }}</td>
                            <td><span class="inline-flex px-2 py-1 rounded-lg text-xs font-medium {{ $isOwnCustomer ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-700' }}">{{ $customer->customerType->name ?? '-' }}</span></td>
                            <td>@if($hasPartner)<div><div class="{{ $isOwnCustomer ? 'text-white' : 'text-gray-800' }}">{{ $partner->nama_perusahaan ?? '-' }}</div><div class="text-xs {{ $isOwnCustomer ? 'text-green-200' : 'text-gray-500' }}">{{ $sbu->nama_sbu ?? '-' }}</div></div>@else<span class="{{ $isOwnCustomer ? 'text-green-200' : 'text-gray-400' }} text-sm">-</span>@endif</td>
                            <td class="{{ $isOwnCustomer ? 'text-white' : 'text-gray-700' }}">{{ $sbu->nama_sbu ?? '-' }}</td>
                            <td>@if($displayWilayah != '-')<span class="inline-block px-2 py-1 rounded-lg text-xs {{ $isOwnCustomer ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">{{ $displayWilayah }}</span>@else<span class="{{ $isOwnCustomer ? 'text-green-200' : 'text-gray-400' }}">-</span>@endif</td>
                            <td>
                                <div class="text-center">
                                    <div class="font-semibold text-xs">Jumlah Penawaran : {{ $penawaranCount }}</div>
                                    @if(!$hasPipelineCode)
                                        <div class="mt-1"><span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded bg-gray-100 text-gray-500 cursor-not-allowed"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Pipeline Code Kosong</span></div>
                                    @elseif($hasSalesOrder)
                                        <div class="mt-1"><span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded bg-red-100 text-red-700 cursor-not-allowed"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>Sudah Ada SO</span></div>
                                    @elseif($canCreatePenawaran && $customer)
                                        <div class="mt-1"><a href="{{ route('penawaran.create-from-pipeline', ['customer_id' => $customer->id, 'pipeline_slug' => $pipeline->slug]) }}" class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded {{ $isOwnCustomer && $userRole != 'sbu_koordinator' ? 'bg-white/20 text-white hover:bg-white/30' : 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' }} transition-colors"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Buat Penawaran</a></div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ========== 2. ARSITEK / CONSULTANT ========== --}}
    @if(count($arsitekStakeholders) > 0)
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-emerald-50 px-4 py-2 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <h4 class="font-semibold text-gray-800">Arsitek / Consultant</h4>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="items-table w-full">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama Perusahaan</th>
                        <th width="10%">PIC</th>
                        <th width="8%">Tipe</th>
                        <th width="15%">Partner</th>
                        <th width="8%">SBU</th>
                        <th width="15%">Wilayah</th>
                        <th width="10%">Penawaran</th>
                     </thead>
                <tbody>
                    @foreach($arsitekStakeholders as $index => $sh)
                        @php
                            $customer = $sh->customer ?? null;
                            $partner = $customer->partner ?? null;
                            $sbu = $partner->sbuKoordinator ?? null;
                            
                            $isOwnCustomer = false;
                            if ($customer && $mainPartnerId && $customer->partner_id == $mainPartnerId) {
                                $isOwnCustomer = true;
                            }
                            
                            $kodeWilayah = '-';
                            $displayWilayah = '-';
                            
                            if ($partner && !empty($partner->kode_partner)) {
                                $kodeWilayah = substr($partner->kode_partner, 0, 5);
                                static $wilayahCache2 = [];
                                if (!isset($wilayahCache2[$kodeWilayah])) {
                                    $wilayahCache2[$kodeWilayah] = \App\Models\WilayahIndo::find($kodeWilayah);
                                }
                                $wilayah = $wilayahCache2[$kodeWilayah];
                                $displayWilayah = $kodeWilayah . ' - ' . ($wilayah ? $wilayah->nama : $kodeWilayah);
                            } elseif ($customer && !empty($customer->kode_wilayah)) {
                                $kodeWilayah = $customer->kode_wilayah;
                                static $customerWilayahCache2 = [];
                                if (!isset($customerWilayahCache2[$kodeWilayah])) {
                                    $customerWilayahCache2[$kodeWilayah] = \App\Models\WilayahIndo::find($kodeWilayah);
                                }
                                $wilayah = $customerWilayahCache2[$kodeWilayah];
                                $displayWilayah = $kodeWilayah . ' - ' . ($wilayah ? $wilayah->nama : $kodeWilayah);
                            }
                            
                            $hasPartner = $partner && !empty($partner->id);
                            
                            $penawaranCount = 0;
                            if ($customer) {
                                if ($pipeline->projectreg_id) {
                                    $pipelineCodes = \App\Models\MstPipeline::where('projectreg_id', $pipeline->projectreg_id)->pluck('pipeline_code')->toArray();
                                    $penawaranCount = \App\Models\Penawaran::where('customer_id', $customer->id)->whereIn('no_proyek', $pipelineCodes)->count();
                                } else {
                                    $penawaranCount = \App\Models\Penawaran::where('customer_id', $customer->id)->where('no_proyek', $pipeline->pipeline_code)->count();
                                }
                            }
                            
                            $hasSalesOrder = false;
                            $hasPipelineCode = !empty($pipeline->pipeline_code);
                            
                            if ($hasPipelineCode) {
                                $hasSalesOrder = \App\Models\SalesOrder::where('nomor_proyek', $pipeline->pipeline_code)->where('status', '!=', 'canceled')->exists();
                                if (!$hasSalesOrder && !empty($pipeline->projectreg_id)) {
                                    $pipelineCodes = \App\Models\MstPipeline::where('projectreg_id', $pipeline->projectreg_id)->pluck('pipeline_code')->toArray();
                                    $hasSalesOrder = \App\Models\SalesOrder::whereIn('nomor_proyek', $pipelineCodes)->where('status', '!=', 'canceled')->exists();
                                }
                            }
                            
                            $pipelinePartnerId = $pipeline->partner_id ?? null;
                            $isPartnerTemporary = false;
                            $customerPartnerId = null;
                            if(isset($customer) && $customer->partner_id) {
                                $customerPartnerId = $customer->partner_id;
                                $partnerTemp = \App\Models\Partner::find($customer->partner_id);
                                if($partnerTemp && $partnerTemp->partner_temporary == 'YES') $isPartnerTemporary = true;
                            }
                            
                            $isCustomerFromPipelinePartner = ($pipelinePartnerId && $customerPartnerId && $pipelinePartnerId == $customerPartnerId);
                            
                            $isUnderSbu = false;
                            if($userRole == 'sbu_koordinator' && $customerPartnerId) {
                                $sbuId = $currentUser->sbu_id ?? null;
                                if($sbuId) {
                                    $partnerTemp = \App\Models\Partner::find($customerPartnerId);
                                    if($partnerTemp && $partnerTemp->sbu_koordinator_id == $sbuId) $isUnderSbu = true;
                                }
                            }
                            
                            $canCreatePenawaran = false;
                            if (!$hasSalesOrder && $hasPipelineCode) {
                                if($userRole == 'admin_pusat') {
                                    $canCreatePenawaran = $isCustomerFromPipelinePartner;
                                } elseif($userRole == 'partner') {
                                    $canCreatePenawaran = $isOwnCustomer && !$isPartnerTemporary && $isCustomerFromPipelinePartner;
                                } elseif($userRole == 'partnership') {
                                    $canCreatePenawaran = $isOwnCustomer && $isCustomerFromPipelinePartner;
                                } elseif($userRole == 'sbu_koordinator') {
                                    $canCreatePenawaran = $isUnderSbu && $isCustomerFromPipelinePartner;
                                }
                            }
                        @endphp
                        <tr class="{{ $isOwnCustomer ? 'bg-green-600' : '' }}">
                            <td><div class="text-center {{ $isOwnCustomer ? 'text-white' : 'text-gray-700' }}">{{ $index + 1 }}</div></td>
                            <td><div class="font-medium {{ $isOwnCustomer ? 'text-white' : 'text-gray-800' }}">{{ $customer->company_name ?? $customer->customer_name ?? '-' }}</div></td>
                            <td><div class="{{ $isOwnCustomer ? 'text-white' : 'text-gray-700' }}">{{ $customer->pic_name ?? $customer->customer_name ?? '-' }}</div></td>
                            <td><span class="inline-flex px-2 py-1 rounded-lg text-xs font-medium {{ $isOwnCustomer ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-700' }}">{{ $customer->customerType->name ?? '-' }}</span></td>
                            <td>@if($hasPartner)<div><div class="{{ $isOwnCustomer ? 'text-white' : 'text-gray-800' }}">{{ $partner->nama_perusahaan ?? '-' }}</div><div class="text-xs {{ $isOwnCustomer ? 'text-green-200' : 'text-gray-500' }}">{{ $sbu->nama_sbu ?? '-' }}</div></div>@else<span class="{{ $isOwnCustomer ? 'text-green-200' : 'text-gray-400' }} text-sm">-</span>@endif</td>
                            <td><div class="{{ $isOwnCustomer ? 'text-white' : 'text-gray-700' }}">{{ $sbu->nama_sbu ?? '-' }}</div></td>
                            <td>@if($displayWilayah != '-')<span class="inline-block px-2 py-1 rounded-lg text-xs {{ $isOwnCustomer ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">{{ $displayWilayah }}</span>@else<span class="{{ $isOwnCustomer ? 'text-green-200' : 'text-gray-400' }}">-</span>@endif</td>
                            <td>
                                <div class="text-center">
                                   <div class="{{ $isOwnCustomer ? 'text-white' : 'text-gray-700' }}">Jumlah Penawaran : {{ $penawaranCount }}</div>
                                    @if(!$hasPipelineCode)
                                        <div class="mt-1"><span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded bg-gray-100 text-gray-500 cursor-not-allowed"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Pipeline Code Kosong</span></div>
                                    @elseif($hasSalesOrder)
                                        <div class="mt-1"><span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded bg-red-100 text-red-700 cursor-not-allowed"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>Sudah Ada SO</span></div>
                                    @elseif($canCreatePenawaran && $customer)
                                        <div class="mt-1"><a href="{{ route('penawaran.create-from-pipeline', ['customer_id' => $customer->id, 'pipeline_slug' => $pipeline->slug]) }}" class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded {{ $isOwnCustomer && $userRole != 'sbu_koordinator' ? 'bg-white/20 text-white hover:bg-white/30' : 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' }} transition-colors"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Buat Penawaran</a></div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ========== 3. KONTRAKTOR ========== --}}
    @if(count($kontraktorStakeholders) > 0)
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-amber-50 px-4 py-2 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <h4 class="font-semibold text-gray-800">Kontraktor</h4>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="items-table w-full">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama Perusahaan</th>
                        <th width="10%">PIC</th>
                        <th width="8%">Tipe</th>
                        <th width="15%">Partner</th>
                        <th width="8%">SBU</th>
                        <th width="15%">Wilayah</th>
                        <th width="10%">Penawaran</th>
                     </thead>
                <tbody>
                    @foreach($kontraktorStakeholders as $index => $sh)
                        @php
                            $customer = $sh->customer ?? null;
                            $partner = $customer->partner ?? null;
                            $sbu = $partner->sbuKoordinator ?? null;
                            
                            $isOwnCustomer = false;
                            if ($customer && $mainPartnerId && $customer->partner_id == $mainPartnerId) {
                                $isOwnCustomer = true;
                            }
                            
                            $kodeWilayah = '-';
                            $displayWilayah = '-';
                            
                            if ($partner && !empty($partner->kode_partner)) {
                                $kodeWilayah = substr($partner->kode_partner, 0, 5);
                                static $wilayahCache3 = [];
                                if (!isset($wilayahCache3[$kodeWilayah])) {
                                    $wilayahCache3[$kodeWilayah] = \App\Models\WilayahIndo::find($kodeWilayah);
                                }
                                $wilayah = $wilayahCache3[$kodeWilayah];
                                $displayWilayah = $kodeWilayah . ' - ' . ($wilayah ? $wilayah->nama : $kodeWilayah);
                            } elseif ($customer && !empty($customer->kode_wilayah)) {
                                $kodeWilayah = $customer->kode_wilayah;
                                static $customerWilayahCache3 = [];
                                if (!isset($customerWilayahCache3[$kodeWilayah])) {
                                    $customerWilayahCache3[$kodeWilayah] = \App\Models\WilayahIndo::find($kodeWilayah);
                                }
                                $wilayah = $customerWilayahCache3[$kodeWilayah];
                                $displayWilayah = $kodeWilayah . ' - ' . ($wilayah ? $wilayah->nama : $kodeWilayah);
                            }
                            
                            $hasPartner = $partner && !empty($partner->id);
                            
                            $penawaranCount = 0;
                            if ($customer) {
                                if ($pipeline->projectreg_id) {
                                    $pipelineCodes = \App\Models\MstPipeline::where('projectreg_id', $pipeline->projectreg_id)->pluck('pipeline_code')->toArray();
                                    $penawaranCount = \App\Models\Penawaran::where('customer_id', $customer->id)->whereIn('no_proyek', $pipelineCodes)->count();
                                } else {
                                    $penawaranCount = \App\Models\Penawaran::where('customer_id', $customer->id)->where('no_proyek', $pipeline->pipeline_code)->count();
                                }
                            }
                            
                            $hasSalesOrder = false;
                            $hasPipelineCode = !empty($pipeline->pipeline_code);
                            
                            if ($hasPipelineCode) {
                                $hasSalesOrder = \App\Models\SalesOrder::where('nomor_proyek', $pipeline->pipeline_code)->where('status', '!=', 'canceled')->exists();
                                if (!$hasSalesOrder && !empty($pipeline->projectreg_id)) {
                                    $pipelineCodes = \App\Models\MstPipeline::where('projectreg_id', $pipeline->projectreg_id)->pluck('pipeline_code')->toArray();
                                    $hasSalesOrder = \App\Models\SalesOrder::whereIn('nomor_proyek', $pipelineCodes)->where('status', '!=', 'canceled')->exists();
                                }
                            }
                            
                            $pipelinePartnerId = $pipeline->partner_id ?? null;
                            $isPartnerTemporary = false;
                            $customerPartnerId = null;
                            if(isset($customer) && $customer->partner_id) {
                                $customerPartnerId = $customer->partner_id;
                                $partnerTemp = \App\Models\Partner::find($customer->partner_id);
                                if($partnerTemp && $partnerTemp->partner_temporary == 'YES') $isPartnerTemporary = true;
                            }
                            
                            $isCustomerFromPipelinePartner = ($pipelinePartnerId && $customerPartnerId && $pipelinePartnerId == $customerPartnerId);
                            
                            $isUnderSbu = false;
                            if($userRole == 'sbu_koordinator' && $customerPartnerId) {
                                $sbuId = $currentUser->sbu_id ?? null;
                                if($sbuId) {
                                    $partnerTemp = \App\Models\Partner::find($customerPartnerId);
                                    if($partnerTemp && $partnerTemp->sbu_koordinator_id == $sbuId) $isUnderSbu = true;
                                }
                            }
                            
                            $canCreatePenawaran = false;
                            if (!$hasSalesOrder && $hasPipelineCode) {
                                if($userRole == 'admin_pusat') {
                                    $canCreatePenawaran = $isCustomerFromPipelinePartner;
                                } elseif($userRole == 'partner') {
                                    $canCreatePenawaran = $isOwnCustomer && !$isPartnerTemporary && $isCustomerFromPipelinePartner;
                                } elseif($userRole == 'partnership') {
                                    $canCreatePenawaran = $isOwnCustomer && $isCustomerFromPipelinePartner;
                                } elseif($userRole == 'sbu_koordinator') {
                                    $canCreatePenawaran = $isUnderSbu && $isCustomerFromPipelinePartner;
                                }
                            }
                        @endphp
                        <tr class="{{ $isOwnCustomer ? 'bg-green-600' : '' }}">
                            <td class="text-center {{ $isOwnCustomer ? 'text-white' : 'text-gray-700' }}">{{ $index + 1 }}</td>
                            <td><div class="font-medium {{ $isOwnCustomer ? 'text-white' : 'text-gray-800' }}">{{ $customer->company_name ?? $customer->customer_name ?? '-' }}</div></td>
                            <td class="{{ $isOwnCustomer ? 'text-white' : 'text-gray-700' }}">{{ $customer->pic_name ?? $customer->customer_name ?? '-' }}</td>
                            <td><span class="inline-flex px-2 py-1 rounded-lg text-xs font-medium {{ $isOwnCustomer ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-700' }}">{{ $customer->customerType->name ?? '-' }}</span></td>
                            <td>@if($hasPartner)<div><div class="{{ $isOwnCustomer ? 'text-white' : 'text-gray-800' }}">{{ $partner->nama_perusahaan ?? '-' }}</div><div class="text-xs {{ $isOwnCustomer ? 'text-green-200' : 'text-gray-500' }}">{{ $sbu->nama_sbu ?? '-' }}</div></div>@else<span class="{{ $isOwnCustomer ? 'text-green-200' : 'text-gray-400' }} text-sm">-</span>@endif</td>
                            <td class="{{ $isOwnCustomer ? 'text-white' : 'text-gray-700' }}">{{ $sbu->nama_sbu ?? '-' }}</td>
                            <td>@if($displayWilayah != '-')<span class="inline-block px-2 py-1 rounded-lg text-xs {{ $isOwnCustomer ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">{{ $displayWilayah }}</span>@else<span class="{{ $isOwnCustomer ? 'text-green-200' : 'text-gray-400' }}">-</span>@endif</td>
                            <td>
                                <div class="text-center">
                                    <div class="font-semibold text-xs">Jumlah Penawaran : {{ $penawaranCount }}</div>
                                    @if(!$hasPipelineCode)
                                        <div class="mt-1"><span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded bg-gray-100 text-gray-500 cursor-not-allowed"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Pipeline Code Kosong</span></div>
                                    @elseif($hasSalesOrder)
                                        <div class="mt-1"><span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded bg-red-100 text-red-700 cursor-not-allowed"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>Sudah Ada SO</span></div>
                                    @elseif($canCreatePenawaran && $customer)
                                        <div class="mt-1"><a href="{{ route('penawaran.create-from-pipeline', ['customer_id' => $customer->id, 'pipeline_slug' => $pipeline->slug]) }}" class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded {{ $isOwnCustomer && $userRole != 'sbu_koordinator' ? 'bg-white/20 text-white hover:bg-white/30' : 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' }} transition-colors"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Buat Penawaran</a></div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if(count($allPipelineStakeholders ?? []) == 0)
        <p class="text-gray-500 text-sm">Tidak ada stakeholder yang terdaftar di pipeline ini</p>
    @endif
</div>
{{-- List Penawaran --}}
@php
    // Jika pipeline punya projectreg_id, ambil semua penawaran dari projectreg_id yang sama
    if ($pipeline->projectreg_id) {
        $penawarans = \App\Models\Penawaran::where('projectreg_id', $pipeline->projectreg_id)
            ->with(['customer', 'pipeline'])
            ->orderBy('created_at', 'desc')
            ->get();
    } else {
        $penawarans = \App\Models\Penawaran::where('no_proyek', $pipeline->pipeline_code)
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->get();
    }
@endphp

@if($penawarans->isNotEmpty())
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #dbeafe; color: #1e40af;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">List Penawaran</h3>
            <p class="show-subtitle">
                Daftar penawaran yang telah dibuat 
                @if($pipeline->projectreg_id)
                    dalam proyek kolaborasi ini (semua partner)
                @else
                    untuk pipeline ini
                @endif
            </p>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="items-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Penawaran</th>
                    <th>Customer</th>
                    <th>Tipe</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penawarans as $index => $penawaran)
                @php
                    // Cek apakah penawaran ini dari pipeline yang sedang dilihat atau dari partner lain
                    $isOwnPipeline = ($penawaran->no_proyek == $pipeline->pipeline_code);
                    
                    // Ambil nama pipeline asal
                    $sourcePipeline = $penawaran->pipeline ?? \App\Models\MstPipeline::where('pipeline_code', $penawaran->no_proyek)->first();
                    $partnerName = $sourcePipeline && $sourcePipeline->partner ? $sourcePipeline->partner->nama_perusahaan : '-';
                    
                    // Format nomor penawaran dengan revisi
                    $displayNoPenawaran = $penawaran->no_penawaran;
                    $isRevisi = false;
                    
                    if ($penawaran->revisi_penawaran && $penawaran->revisi_penawaran !== '-' && $penawaran->revisi_penawaran != '0') {
                        $displayNoPenawaran = $penawaran->no_penawaran . ' - REV ' . $penawaran->revisi_penawaran;
                        $isRevisi = true;
                    }
                @endphp
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition {{ !$isOwnPipeline && $pipeline->projectreg_id ? 'bg-purple-50' : '' }} {{ $isRevisi ? 'bg-yellow-50/30' : '' }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-mono text-sm font-medium">
                        <div class="flex flex-col">
                            <span class="{{ !$isOwnPipeline ? 'text-purple-600' : 'text-blue-600' }}">
                                {{ $displayNoPenawaran }}
                            </span>
                            @if($isRevisi)
                                <span class="text-xs text-yellow-600 mt-0.5">
                                    Revisi dari: {{ $penawaran->no_penawaran }}
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="text-sm">
                        <div class="flex flex-col">
                            <span class="font-medium text-gray-800">
                                {{ $penawaran->customer->company_name ?? $penawaran->customer->customer_name ?? '-' }}
                            </span>
                            <span class="text-xs text-gray-400 mt-0.5">
                                {{ $partnerName }}
                            </span>
                        </div>
                    </td>
                    <td>
                        <span class="px-2 py-1 rounded-lg text-xs font-medium {{ $penawaran->tipe_penawaran == 'QUOTATION' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $penawaran->tipe_penawaran ?? '-' }}
                        </span>
                    </td>
                    <td class="text-right font-semibold">Rp {{ number_format($penawaran->total_harga ?? 0, 0, ',', '.') }}</td>
                    
                    <td class="text-center">
                        <div class="flex items-center justify-center gap-2">
                            {{-- Tombol Lihat dengan icon --}}
                            <a href="{{ route('penawaran.show', $penawaran->slug) }}" 
                               class="table-action-btn btn-view"
                               target="_blank"
                               title="Lihat detail penawaran">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Lihat
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
        {{-- Pipeline Documents --}}
        <div class="show-card">
            <div class="show-section-header">
                <div class="show-icon" style="background: #ede9fe; color: #5b21b6;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="show-title">Pipeline Documents</h3>
                    <p class="show-subtitle">Dokumen-dokumen terkait pipeline</p>
                </div>
            </div>

@php
    $userRole = Auth::user()->role;
    $canUploadDocument = in_array($userRole, ['admin_pusat', 'partner', 'sbu_koordinator']);
@endphp

@if($canUploadDocument)
{{-- Form Upload Dokumen Baru --}}
<div class="mb-6 p-5 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200 shadow-sm">
    <div class="flex items-center gap-2 mb-4 pb-2 border-b border-gray-200">
        <div class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
        </div>
        <h4 class="text-sm font-semibold text-gray-800">Tambah Dokumen Baru</h4>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Dokumen <span class="text-red-500">*</span></label>
            <select id="doc_type_select" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">-- Pilih Jenis Dokumen --</option>
                @foreach($documentTypes as $type)
                    <option value="{{ $type->id }}" data-nama="{{ $type->nama }}">
                        {{ $type->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Upload File <span class="text-red-500">*</span></label>
            <input type="file" 
                   id="document_upload"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 file:border-0 hover:file:bg-blue-100"
                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
            <p class="text-xs text-gray-400 mt-1">Max 10MB (PDF, JPG, PNG, DOC, XLS)</p>
        </div>
        
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan</label>
            <input type="text" 
                   id="doc_catatan" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                   placeholder="Tambahkan catatan...">
        </div>
        
        <button type="button" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg transition duration-200 flex items-center justify-center gap-2 shadow-sm hover:shadow"
                onclick="uploadDocument()">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
            Upload Dokumen
        </button>
    </div>
</div>

{{-- Loading Indicator --}}
<div id="upload-loading" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-5 rounded-xl flex items-center gap-3 shadow-xl">
        <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span class="text-gray-700 font-medium">Mengupload dokumen...</span>
    </div>
</div>
@endif
{{-- Tabel Dokumen --}}
<div class="overflow-x-auto rounded-xl border border-gray-200">
    <table class="documents-table w-full">
        <thead>
            <tr class="bg-gradient-to-r from-gray-100 to-gray-50">
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-12">No</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tipe Dokumen</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama File</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Catatan</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-32">Tanggal Upload</th>
                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider w-24">Aksi</th>
            </tr>
        </thead>
        <tbody id="documents-tbody">
            @forelse($documents ?? $pipeline->documents as $index => $doc)
            @php
                // Cek apakah dokumen ini dari pipeline yang sedang dilihat atau dari partner lain
                $isOwnPipeline = ($doc->pipeline_id == $pipeline->pipeline_id);
                $canDelete = $isOwnPipeline || (Auth::user()->role == 'admin_pusat' || Auth::user()->role == 'super_admin');
                
                // Ambil nama pipeline asal
                $sourcePipeline = \App\Models\MstPipeline::find($doc->pipeline_id);
                $pipelineName = $sourcePipeline ? $sourcePipeline->pipeline_name : '-';
            @endphp
            <tr id="document-row-{{ $doc->pipeline_doc_id }}" class="border-b border-gray-100 hover:bg-gray-50 transition {{ !$isOwnPipeline ? 'bg-purple-50' : '' }}">
                <td class="px-4 py-3 text-sm text-gray-500 text-center">{{ $index + 1 }}</td>
                <td class="px-4 py-3">
                    <span class="inline-flex px-2 py-1 rounded-md text-xs font-medium bg-blue-50 text-blue-700">
                        {{ $doc->documentType->nama ?? '-' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ basename($doc->upload_document) }}</td>
                <td class="px-4 py-3 text-sm text-gray-500 max-w-xs truncate">{{ $doc->catatan ?? '-' }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $doc->create_at ? \Carbon\Carbon::parse($doc->create_at)->format('d/m/Y H:i') : '-' }}</td>
                <!-- <td class="px-4 py-3 text-xs">
                    @if(!$isOwnPipeline)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-purple-100 text-purple-700">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ Str::limit($pipelineName, 30) }}
                        </span>
                    @else
                        <span class="text-gray-400 text-xs">Pipeline ini</span>
                    @endif
                </td> -->
                <td class="px-4 py-3 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ Storage::url($doc->upload_document) }}" 
                           target="_blank" 
                           class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-100 transition" 
                           title="Lihat Dokumen">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </a>
                        @if($canDelete)
                        <button type="button" 
                                onclick="deleteDocument({{ $doc->pipeline_doc_id }})" 
                                class="p-1.5 rounded-lg text-red-600 hover:bg-red-100 transition" 
                                title="Hapus Dokumen">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr id="empty-documents-row">
                <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p>Belum ada dokumen</p>
                    <p class="text-xs mt-1">Upload dokumen menggunakan form di atas</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
  </div>

     
     {{-- Pipeline Activity Management --}}
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #e0e7ff; color: #4338ca;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">Activity Management</h3>
            <p class="show-subtitle">Catatan aktivitas dan kunjungan pipeline</p>
        </div>
       @php
    $userRole = Auth::user()->role;
    $canAddActivity = in_array($userRole, ['admin_pusat', 'partner', 'partnership', 'sbu_koordinator']);
@endphp

@if($canAddActivity)
<div class="ml-auto">
    <button type="button" onclick="openActivityModal()" class="action-btn" style="background: #3b82f6; color: white; border: none;">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Activity
    </button>
</div>
@endif
    </div>
    
    <div class="overflow-x-auto">
        <table class="documents-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Customer</th>
                    <th width="10%">Tanggal</th>
                    <th width="12%">Type Visit</th>
                    <th width="15%">Subject</th>
                    <th width="18%">Result</th>
                    <th width="8%">Stage</th>
                    <th width="7%">PF%</th>
                    <th width="10%">User</th>
                    <th width="5%">Aksi</th>
                </tr>
            </thead>
           <tbody id="activities-tbody">
    @forelse($activities as $index => $activity)
    @php
        // Cek apakah activity ini dari pipeline yang sedang dilihat atau dari partner lain
        $isOwnPipeline = ($activity->pipeline_id == $pipeline->pipeline_id);
        $canDelete = $isOwnPipeline || (Auth::user()->role == 'admin_pusat' || Auth::user()->role == 'super_admin');
        
        // Ambil nama pipeline asal
        $sourcePipeline = \App\Models\MstPipeline::find($activity->pipeline_id);
        $pipelineName = $sourcePipeline ? $sourcePipeline->pipeline_name : '-';
    @endphp
    <tr id="activity-row-{{ $activity->id }}" class="border-b border-gray-100 hover:bg-gray-50 transition {{ !$isOwnPipeline ? 'bg-blue-50' : '' }}">
        <td class="text-center">{{ $index + 1 }}</td>
        <td class="text-sm">{{ $activity->customer->company_name ?? $activity->customer->customer_name ?? '-' }}</td>
        <td class="text-center">{{ \Carbon\Carbon::parse($activity->tanggal_activity)->format('d/m/Y') }}</td>
        <td class="text-center">
            <span class="status-pill {{ getVisitTypeBadgeClass($activity->type_visit) }}" style="padding: 4px 10px;">
                {{ $activity->visitType->nama_visit ?? '-' }}
            </span>
        </td>
        <td class="text-sm">{{ $activity->subject }}</td>
        <td class="text-sm text-gray-600">{{ $activity->result ?: '-' }}</td>
       <td class="text-center">
    @php
        $stageData = \App\Models\MstPipelineStage::find($activity->stage);
    @endphp
    @if($stageData)
        <span class="" style="padding: 4px 10px;">
            {{ $stageData->stage_name }}
        </span>
    @else
        -
    @endif
</td>
       <td class="text-center">
            @if($activity->pf)
                @php
                    $pfData = $pfs->firstWhere('id', $activity->pf);
                @endphp
                @if($pfData)
                    <span class="badge badge-info">
                        {{ $pfData->pf_name }} ({{ $pfData->pf_percent }}%)
                    </span>
                @else
                    {{ $activity->pf ?? '-' }}%
                @endif
            @else
                -
            @endif
        </td>
        <td class="text-sm">{{ $activity->user_activity ?? '-' }}</td>
        <td class="text-center">
    <div class="flex items-center justify-center gap-2">
        @if($canDelete)
            {{-- Tombol Edit --}}
            <button type="button" 
                    onclick="openEditActivityModal({{ $activity->id }})" 
                    class="text-blue-600 hover:text-blue-800 transition p-1 rounded hover:bg-blue-50" 
                    title="Edit Activity">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </button>
            
            {{-- Tombol Hapus --}}
            <button type="button" onclick="deleteActivity({{ $activity->id }})" class="text-red-600 hover:text-red-800 transition p-1 rounded hover:bg-red-50" title="Hapus Activity">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        @else
            <span class="text-gray-300">—</span>
        @endif
    </div>
</td>
    </tr>
    @empty
    <tr id="empty-activities-row">
        <td colspan="11" class="text-center py-8 text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p>Belum ada aktivitas yang tercatat</p>
        </td>
    </tr>
    @endforelse
</tbody>
        </table>
    </div>
</div>
   <!-- {{-- Catatan --}}
        @if($pipeline->catatan)
        <div class="show-card">
            <div class="show-section-header">
                <div class="show-icon" style="background: #f1f5f9; color: #475569;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="show-title">Catatan</h3>
                    <p class="show-subtitle">Informasi tambahan</p>
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-gray-700 whitespace-pre-line">{{ $pipeline->catatan }}</p>
            </div>
        </div>
        @endif -->

        <!-- {{-- Footer Actions --}}
        <div class="flex justify-end gap-2 mt-6">
            <a href="{{ route('pipeline.index') }}" class="action-btn btn-back">
                Kembali
            </a>
            <a href="{{ route('pipeline.edit', $pipeline->pipeline_id) }}" class="action-btn btn-edit">
                Edit Pipeline
            </a>
            <button onclick="window.print()" class="action-btn btn-print">
                Print
            </button>
        </div> -->

{{-- MODAL EDIT ACTIVITY --}}
<div id="editActivityModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden overflow-y-auto h-full w-full z-50 transition-all duration-300" style="display: none;">
    <div class="relative top-10 mx-auto p-0 w-full max-w-3xl shadow-2xl rounded-xl bg-white animate-modal">
        {{-- Header --}}
        <div class="flex justify-between items-center p-5 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-white rounded-t-xl">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Edit Activity</h3>
                    <p class="text-xs text-gray-500">Ubah data aktivitas pipeline</p>
                </div>
            </div>
            <button type="button" onclick="closeEditActivityModal()" class="text-gray-400 hover:text-gray-600 transition-all hover:bg-gray-100 rounded-lg p-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        {{-- Form --}}
        <form id="editActivityForm" class="p-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="activity_id" id="edit_activity_id">
            <input type="hidden" name="pipeline_id" value="{{ $pipeline->pipeline_id }}">
            <input type="hidden" name="projectreg_id" value="{{ $pipeline->projectreg_id }}">
            
            {{-- Row 1 --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Activity <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_activity" id="edit_tanggal_activity" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Type Visit <span class="text-red-500">*</span>
                    </label>
                    <select name="type_visit" id="edit_type_visit" 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">
                        <option value="">Pilih Type Visit</option>
                        @foreach($visitTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->nama_visit }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Due Date (Estimasi Kirim Barang)
                    </label>
                    <input type="date" name="due_date" id="edit_due_date" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">
                </div>
            </div>
            
            {{-- Row 2 --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Subject <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="subject" id="edit_subject" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50"
                           placeholder="Contoh: Kunjungan ke customer" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Stage</label>
                    <select name="stage" id="edit_stage" 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">
                        <option value="">-- Pilih Stage --</option>
                        @foreach($stages as $stage)
                            <option value="{{ $stage->id }}">{{ $stage->stage_name }} ({{ $stage->stage_percent }}%)</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            {{-- Row 3 --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Result</label>
                <textarea name="result" id="edit_result" rows="3" 
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50 resize-none"
                          placeholder="Hasil dari aktivitas ini..."></textarea>
            </div>
            
            {{-- Row 4 --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">PF (%)</label>
                    <select name="pf" id="edit_pf" 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">
                        <option value="">Pilih PF</option>
                        @foreach($pfs as $pf)
                            <option value="{{ $pf->id }}">{{ $pf->pf_name }} ({{ $pf->pf_percent }}%)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">User</label>
                    <input type="text" name="user_activity" id="edit_user_activity" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 cursor-not-allowed"
                           value="{{ Auth::user()->name }}" readonly>
                </div>
            </div>
            
            {{-- Footer Buttons --}}
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <button type="button" onclick="closeEditActivityModal()" 
                        class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition duration-200">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200 shadow-md hover:shadow-lg flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>     
{{-- Modal Activity --}}
<div id="activityModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden overflow-y-auto h-full w-full z-50 transition-all duration-300" style="display: none;">
    <div class="relative top-10 mx-auto p-0 w-full max-w-3xl shadow-2xl rounded-xl bg-white animate-modal">
        {{-- Header --}}
        <div class="flex justify-between items-center p-5 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-white rounded-t-xl">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Tambah Activity</h3>
                    <p class="text-xs text-gray-500">Isi form aktivitas pipeline dibawah ini</p>
                </div>
            </div>
            <button type="button" onclick="closeActivityModal()" class="text-gray-400 hover:text-gray-600 transition-all hover:bg-gray-100 rounded-lg p-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        {{-- Form --}}
        <form id="activity-form" class="p-6">
            @csrf
            <input type="hidden" name="pipeline_id" value="{{ $pipeline->pipeline_id }}">
            <input type="hidden" name="projectreg_id" value="{{ $pipeline->projectreg_id }}">
            
            {{-- Row 1 --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Customer <span class="text-red-500">*</span>
                    </label>
                    <select name="customer_id" id="customer_id" 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50 hover:bg-white">
                        <option value="">Pilih Customer</option>
                        @foreach($pipeline->stakeholders as $stakeholder)
                            @php $customer = $stakeholder->customer; @endphp
                            @if($customer)
                            <option value="{{ $customer->id }}">{{ $customer->company_name ?? $customer->customer_name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tanggal Activity <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_activity" id="tanggal_activity" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50"
                           value="{{ date('Y-m-d') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-1">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Estimasi Pengiriman Barang
                    </label>
                  <input type="date" name="due_date" id="due_date" 
       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50"
       value="{{ $dueDateProyek ?? '' }}">
                </div>
            </div>
            
            {{-- Row 2 --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Type Visit <span class="text-red-500">*</span>
                    </label>
                    <select name="type_visit" id="type_visit" 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">
                        <option value="">Pilih Type Visit</option>
                        @foreach($visitTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->nama_visit }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Stage</label>
                    <select id="stage" name="stage" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">
                        <option value="">-- Pilih Stage --</option>
                        @foreach($stages as $stage)
                            <option value="{{ $stage->id }}" data-percent="{{ $stage->stage_percent }}">
                                {{ $stage->stage_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            {{-- Row 3 --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Subject <span class="text-red-500">*</span>
                </label>
                <input type="text" name="subject" id="subject" 
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50"
                       placeholder="Contoh: Kunjungan ke customer untuk presentasi produk"
                       required>
            </div>
            
            {{-- Row 4 --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Result</label>
                <textarea name="result" id="result" rows="3" 
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50 resize-none"
                          placeholder="Hasil dari aktivitas ini..."></textarea>
            </div>
            
            {{-- Row 5 --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">PF (%)</label>
                    <select name="pf" id="pf" 
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-gray-50">
                        <option value="">Pilih PF</option>
                        @foreach($pfs as $pf)
                            <option value="{{ $pf->id }}" data-percent="{{ $pf->pf_percent }}">
                                {{ $pf->pf_name }} ({{ $pf->pf_percent }}%)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">User</label>
                    <input type="text" name="user_activity" id="user_activity" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 cursor-not-allowed"
                           value="{{ Auth::user()->name }}" readonly>
                </div>
            </div>
            
            {{-- Footer Buttons --}}
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <button type="button" onclick="closeActivityModal()" 
                        class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition duration-200">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200 shadow-md hover:shadow-lg flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Activity
                </button>
            </div>
        </form>
    </div>
</div>
{{-- Loading Indicator --}}
<div id="activity-loading" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm hidden items-center justify-center z-[60]">
    <div class="bg-white p-6 rounded-xl flex items-center gap-4 shadow-2xl">
        <svg class="animate-spin h-7 w-7 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <div>
            <p class="font-semibold text-gray-800">Menyimpan Activity...</p>
            <p class="text-xs text-gray-500">Mohon tunggu sebentar</p>
        </div>
    </div>
</div>
{{-- Loading Indicator untuk Edit Activity --}}
<div id="edit-activity-loading" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm hidden items-center justify-center z-[60]">
    <div class="bg-white p-6 rounded-xl flex items-center gap-4 shadow-2xl">
        <svg class="animate-spin h-7 w-7 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <div>
            <p class="font-semibold text-gray-800">Mebuka Form Edit Activity...</p>
            <p class="text-xs text-gray-500">Mohon tunggu sebentar</p>
        </div>
    </div>
</div>

    <script>
function uploadDocument() {
    const documentTypeId = document.getElementById('doc_type_select').value;
    const fileInput = document.getElementById('document_upload');
    const file = fileInput.files[0];
    const catatan = document.getElementById('doc_catatan')?.value || '';
    
    // Validasi
    if (!documentTypeId) {
        showToast('Pilih jenis dokumen terlebih dahulu!', 'error');
        return;
    }
    
    if (!file) {
        showToast('Pilih file yang akan diupload!', 'error');
        return;
    }
    
    // Validasi ukuran file (max 10MB)
    if (file.size > 10 * 1024 * 1024) {
        showToast('Ukuran file maksimal 10MB!', 'error');
        return;
    }
    
    // Tampilkan loading
    const loading = document.getElementById('upload-loading');
    if (loading) loading.style.display = 'flex';
    
    // Buat FormData
    const formData = new FormData();
    formData.append('pipeline_id', '{{ $pipeline->pipeline_id }}');
    formData.append('document_type_id', documentTypeId);
    formData.append('document_file', file);
    formData.append('catatan', catatan);
    formData.append('_token', '{{ csrf_token() }}');
    
    // Kirim AJAX
    fetch('{{ route("pipeline.upload-document") }}', {
        method: 'POST',
        headers: {
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => {
        // Cek status HTTP
        if (!response.ok) {
            return response.json().then(err => {
                throw new Error(err.message || `HTTP ${response.status}`);
            });
        }
        return response.json();
    })
    .then(data => {
        // Sembunyikan loading
        if (loading) loading.style.display = 'none';
        
        console.log('Response data:', data); // Debug
        
        if (data.success) {
            // Reset form
            document.getElementById('doc_type_select').value = '';
            document.getElementById('document_upload').value = '';
            const catatanInput = document.getElementById('doc_catatan');
            if (catatanInput) catatanInput.value = '';
            
            // Tambahkan baris baru ke tabel
            if (data.document && data.document.id) {
                addDocumentRow(data.document);
                showToast(data.message || 'Dokumen berhasil diupload!', 'success');
            } else {
                // Fallback: reload halaman
                showToast('Dokumen tersimpan, refresh halaman...', 'info');
                setTimeout(() => location.reload(), 1000);
            }
        } else {
            showToast(data.message || 'Gagal upload dokumen!', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (loading) loading.style.display = 'none';
        
        // Jika error tapi data mungkin tetap masuk, cek dengan reload
        showToast('Terjadi kesalahan, refresh halaman untuk melihat perubahan', 'warning');
        setTimeout(() => location.reload(), 2000);
    });
}

function addDocumentRow(doc) {
    const tbody = document.querySelector('#documents-table tbody');
    if (!tbody) {
        console.error('Table body not found');
        return;
    }
    
    // Hapus empty state jika ada
    const emptyRow = tbody.querySelector('#empty-documents-row');
    if (emptyRow) {
        emptyRow.remove();
    }
    
    const rowCount = tbody.querySelectorAll('tr').length;
    
    const newRow = document.createElement('tr');
    newRow.id = `document-row-${doc.id}`;
    newRow.className = 'border-b border-gray-100 hover:bg-gray-50 transition';
    newRow.innerHTML = `
        <td class="px-4 py-3 text-sm text-gray-500 text-center">${rowCount + 1}</td>
        <td class="px-4 py-3">
            <span class="inline-flex px-2 py-1 rounded-md text-xs font-medium bg-blue-50 text-blue-700">
                ${doc.document_type_nama || '-'}
            </span>
        </td>
        <td class="px-4 py-3 text-sm text-gray-700">${doc.file_name || '-'}</td>
        <td class="px-4 py-3 text-sm text-gray-500 max-w-xs truncate">${doc.catatan || '-'}</td>
        <td class="px-4 py-3 text-sm text-gray-500">${doc.created_at_formatted || '-'}</td>
        <td class="px-4 py-3 text-center">
            <div class="flex items-center justify-center gap-2">
                <a href="${doc.file_url}" target="_blank" class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-100 transition" title="Lihat Dokumen">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </a>
                <button type="button" onclick="deleteDocument(${doc.id})" class="p-1.5 rounded-lg text-red-600 hover:bg-red-100 transition" title="Hapus Dokumen">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </td>
    `;
    
    tbody.appendChild(newRow);
}

function showToast(message, type = 'success') {
    // Hapus toast lama
    const oldToast = document.querySelector('.toast-notification');
    if (oldToast) oldToast.remove();
    
    const toast = document.createElement('div');
    toast.className = `toast-notification fixed bottom-4 right-4 px-4 py-3 rounded-lg text-white text-sm z-50 shadow-lg transition-all duration-300 ${
        type === 'success' ? 'bg-green-500' : type === 'warning' ? 'bg-yellow-500' : type === 'info' ? 'bg-blue-500' : 'bg-red-500'
    }`;
    toast.innerHTML = `
        <div class="flex items-center gap-2">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-white opacity-75 hover:opacity-100">✕</button>
        </div>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

function updateRowNumbers() {
    const rows = document.querySelectorAll('#documents-table tbody tr');
    rows.forEach((row, index) => {
        row.cells[0].textContent = index + 1;
    });
}

function deleteDocument(documentId) {
    console.log('Deleting document ID:', documentId); // Debug
    
    if (!confirm('Apakah Anda yakin ingin menghapus dokumen ini?')) return;
    
    const loading = document.getElementById('upload-loading');
    if (loading) loading.style.display = 'flex';
    
    // Log data yang dikirim
    const postData = { document_id: documentId };
    console.log('Sending data:', postData);
    
    fetch('{{ route("pipeline.delete-document-safe") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(postData)
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (loading) loading.style.display = 'none';
        
        if (data.success) {
            const row = document.getElementById(`document-row-${documentId}`);
            if (row) row.remove();
            showToast('Dokumen berhasil dihapus!', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.message || 'Gagal menghapus dokumen!', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (loading) loading.style.display = 'none';
        showToast('Terjadi kesalahan: ' + error.message, 'error');
    });
}
function openActivityModal() {
    let activityList = @json($activities); // Data dari Laravel
    const modal = document.getElementById('activityModal');
    if (modal) {
        modal.style.display = 'block';
    }
    
    const form = document.getElementById('activity-form');
    if (form) {
        form.reset();
    }
    
    const tanggalInput = document.getElementById('tanggal_activity');
    if (tanggalInput) {
        tanggalInput.value = new Date().toISOString().split('T')[0];
    }
    
    // ============ AMBIL DATA DARI ACTIVITY TERAKHIR ============
   // ============ AMBIL DATA DARI ACTIVITY TERAKHIR ============
    if (typeof activityList !== 'undefined' && activityList && activityList.length > 0) {
        const lastActivity = activityList[activityList.length - 1];
        
        console.log('Loaded last activity data:', {
            stage_id: lastActivity.stage_id,
            pf_id: lastActivity.pf_id
        });
        
        // Set Stage - gunakan ID "stage" (bukan "activity_stage")
        const stageSelect = document.getElementById('stage');
        if (stageSelect && lastActivity.stage) {
            stageSelect.value = lastActivity.stage;
            console.log('Stage set to:', stageSelect.value);
        }
        
        // Set PF - pastikan ID PF juga sesuai
        const pfSelect = document.getElementById('pf'); // atau 'activity_pf'?
        if (pfSelect && lastActivity.pf) {
            pfSelect.value = lastActivity.pf;
            console.log('PF set to:', pfSelect.value);
        }
    
        console.log('Loaded last activity data:', {
            stage_id: lastActivity.stage,
            pf_id: lastActivity.pf,
        });
    }

    // ============ SET DUE DATE DARI PIPELINE ============
    const dueDateInput = document.getElementById('due_date');
    // Ambil dari variable Blade yang sudah dikirim
    const pipelineDueDate = "{{ $dueDateProyek ?? '' }}";  // <-- TAMBAHKAN INI
    
    if (dueDateInput && pipelineDueDate) {
        dueDateInput.value = pipelineDueDate;
    } else if (dueDateInput) {
        dueDateInput.value = '';
    }
    // ===================================================
    console.log('dueDateProyek dari Blade:', "{{ $dueDateProyek ?? 'NULL' }}");
}

function closeActivityModal() {
    const modal = document.getElementById('activityModal');
    if (modal) {
        modal.style.display = 'none';
    }
}



document.getElementById('activity-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const loading = document.getElementById('activity-loading');
    loading.style.display = 'flex';
    
    const formData = new FormData(this);
    
    fetch('{{ route("pipeline.store-activity") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        loading.style.display = 'none';
        
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Gagal menyimpan activity');
        }
    })
    .catch(error => {
        loading.style.display = 'none';
        alert('Terjadi kesalahan!');
    });
});

function deleteActivity(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus activity ini?')) return;
    
    const loading = document.getElementById('activity-loading');
    loading.style.display = 'flex';
    
    fetch('{{ url("/pipeline/delete-activity") }}/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        loading.style.display = 'none';
        
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Gagal menghapus activity');
        }
    })
    .catch(error => {
        loading.style.display = 'none';
        alert('Terjadi kesalahan!');
    });
}
function updatePipelineCode(pipelineId, slug) {
    if (!confirm('Pipeline Code akan digenerate secara otomatis sesuai format yang telah ditentukan. Lanjutkan?')) {
        return;
    }
    
    // Loading
    const loading = document.createElement('div');
    loading.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    loading.innerHTML = `
        <div class="bg-white p-4 rounded-lg flex items-center gap-3">
            <div class="loading-spinner"></div>
            <span>Mengenerate Pipeline Code...</span>
        </div>
    `;
    document.body.appendChild(loading);
    
    fetch('{{ route("pipeline.update-code") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            pipeline_id: pipelineId
        })
    })
    .then(response => response.json())
    .then(data => {
        loading.remove();
        if (data.success) {
            alert(`Pipeline Code berhasil digenerate: ${data.pipeline_code}`);
            location.reload();
        } else {
            alert('Gagal: ' + data.message);
        }
    })
    .catch(error => {
        loading.remove();
        alert('Terjadi kesalahan: ' + error.message);
    });
}
</script>
<script>
    // Data last activity dari controller
    const lastStageId = {{ $lastStageId ?? 'null' }};
    const lastPfId = {{ $lastPfId ?? 'null' }};
    
    // Saat modal dibuka, set value-nya
    document.getElementById('activity_stage').value = lastStageId || '';
    document.getElementById('activity_pf').value = lastPfId || '';
</script>
<script>
function generatePipelineCode(pipelineId) {
    if (!confirm('⚠️ Apakah Anda yakin ingin generate pipeline code?\n\nPipeline code akan digenerate otomatis sesuai format. Data yang sudah ada tidak akan hilang.')) {
        return;
    }
    
    // Tampilkan loading
    const loading = document.createElement('div');
    loading.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[9999]';
    loading.innerHTML = `
        <div class="bg-white p-5 rounded-xl flex items-center gap-4 shadow-2xl">
            <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <div>
                <p class="font-semibold text-gray-800">Mengenerate Pipeline Code...</p>
                <p class="text-xs text-gray-500">Mohon tunggu sebentar</p>
            </div>
        </div>
    `;
    document.body.appendChild(loading);
    
    // Kirim request ke server
    fetch(`/pipeline/${pipelineId}/generate-code`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ pipeline_id: pipelineId })
    })
    .then(response => response.json())
    .then(data => {
        // Hapus loading
        loading.remove();
        
        if (data.success) {
            // Gunakan SweetAlert atau Toast
            showSuccessToast(data.message || 'Pipeline code berhasil digenerate!');
            
            // Reload halaman setelah 1.5 detik
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showErrorToast(data.message || 'Gagal generate pipeline code');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        loading.remove();
        showErrorToast('Terjadi kesalahan: ' + error.message);
    });
}

// Fungsi untuk menampilkan toast notifikasi (tanpa alert)
function showSuccessToast(message) {
    // Hapus toast lama
    const oldToast = document.querySelector('.custom-toast');
    if (oldToast) oldToast.remove();
    
    const toast = document.createElement('div');
    toast.className = 'custom-toast fixed bottom-5 right-5 bg-green-500 text-white px-5 py-3 rounded-lg shadow-lg z-[10000] flex items-center gap-3 animate-slide-in';
    toast.innerHTML = `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span class="text-sm font-medium">${message}</span>
    `;
    document.body.appendChild(toast);
    
    // Auto hilang setelah 3 detik
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

function showErrorToast(message) {
    const oldToast = document.querySelector('.custom-toast');
    if (oldToast) oldToast.remove();
    
    const toast = document.createElement('div');
    toast.className = 'custom-toast fixed bottom-5 right-5 bg-red-500 text-white px-5 py-3 rounded-lg shadow-lg z-[10000] flex items-center gap-3 animate-slide-in';
    toast.innerHTML = `
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
        <span class="text-sm font-medium">${message}</span>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
function openEditActivityModal(activityId) {
    console.log('Opening edit modal for activity ID:', activityId);
    
    // Tampilkan loading
    const loading = document.getElementById('edit-activity-loading');
    if (loading) loading.style.display = 'flex';
    
    // Fetch data activity dari server
    fetch(`/pipeline/activity/${activityId}/edit`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (loading) loading.style.display = 'none';
        
        if (data.success) {
            const activity = data.data;
            
            // Set nilai ke form
            const editId = document.getElementById('edit_activity_id');
            const editTanggal = document.getElementById('edit_tanggal_activity');
            const editTypeVisit = document.getElementById('edit_type_visit');
            const editSubject = document.getElementById('edit_subject');
            const editResult = document.getElementById('edit_result');
            const editStage = document.getElementById('edit_stage');
            const editPf = document.getElementById('edit_pf');
            const editDueDate = document.getElementById('edit_due_date'); // TAMBAHKAN INI
            
            if (editId) editId.value = activity.id;
            if (editTanggal) editTanggal.value = activity.tanggal_activity;
            if (editTypeVisit) editTypeVisit.value = activity.type_visit;
            if (editSubject) editSubject.value = activity.subject;
            if (editResult) editResult.value = activity.result || '';
            if (editStage) editStage.value = activity.stage;
            if (editPf) editPf.value = activity.pf || '';
            if (editDueDate) editDueDate.value = activity.due_date || ''; // TAMBAHKAN INI
            
            // Tampilkan modal
            const modal = document.getElementById('editActivityModal');
            if (modal) {
                modal.style.display = 'block';
                modal.classList.add('is-open');
            } else {
                console.error('Modal editActivityModal tidak ditemukan');
            }
        } else {
            alert(data.message || 'Gagal mengambil data activity');
        }
    })
    .catch(error => {
        if (loading) loading.style.display = 'none';
        console.error('Error:', error);
        alert('Terjadi kesalahan: ' + error.message);
    });
}

function closeEditActivityModal() {
    const modal = document.getElementById('editActivityModal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('is-open');
    }
    
    // Reset form
    const form = document.getElementById('editActivityForm');
    if (form) form.reset();
}

// Submit edit activity - PAKAI JAVASCRIPT MURNI (tanpa jQuery)
document.addEventListener('DOMContentLoaded', function() {
    const editForm = document.getElementById('editActivityForm');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const activityId = document.getElementById('edit_activity_id').value;
            const loading = document.getElementById('activity-loading');
            if (loading) loading.style.display = 'flex';
            
            const formData = new FormData(this);
            formData.append('_method', 'PUT');
            
            fetch(`/pipeline/activity/${activityId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (loading) loading.style.display = 'none';
                
                if (data.success) {
                    alert('Activity berhasil diupdate!');
                    closeEditActivityModal();
                    location.reload();
                } else {
                    alert(data.message || 'Gagal mengupdate activity');
                }
            })
            .catch(error => {
                if (loading) loading.style.display = 'none';
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            });
        });
    }
});
</script>
</x-app-layout>