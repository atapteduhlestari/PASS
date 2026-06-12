<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.index') :
                    (Auth::user()->isSbu() ? route('sbu.sales-orders.index') : route('partnership.sales-orders.index')) }}"
                   class="w-8 h-8 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center shadow-sm transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Detail Sales Order</h2>
                    <p class="text-xs font-mono text-gray-400 mt-0.5">{{ $salesOrder->nomor_so }}</p>
                </div>
            </div>

           
        </div>
    </x-slot>

    <style>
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
        .items-table tbody tr:hover td { background: #f8fafc; }
        .items-table tfoot tr td {
            padding: 8px 12px;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            border-bottom: none;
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

     .action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 8px 18px;
    min-width: 110px;
    height: 38px;
    font-size: 13px;
    font-weight: 600;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    border: none;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.action-btn svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.action-btn:active {
    transform: translateY(0);
}
        .btn-back    { background:#f1f5f9; color:#475569; }
        .btn-back:hover { background:#e2e8f0; }
     /* Pipeline Button */
.btn-pipeline {
    background: linear-gradient(135deg, #6c5ce7 0%, #5b4bc4 100%);
    color: white;
}

.btn-pipeline:hover {
    background: linear-gradient(135deg, #5b4bc4 0%, #4a3ab3 100%);
    box-shadow: 0 4px 12px rgba(108, 92, 231, 0.3);
}

/* Laba Rugi Button */
.btn-laba-rugi-so {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
}

.btn-laba-rugi-so:hover {
    background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
}

/* Print Button */
.btn-print {
    background: #fef3c7;
    color: #92400e;
    border: 1.5px solid #fde68a;
}

.btn-print:hover {
    background: #fde68a;
    border-color: #fcd34d;
}

/* Item Request Button */
.btn-item-request {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    color: white;
}

.btn-item-request:hover {
    background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
}

/* Edit Button */
.btn-edit {
    background: #eff6ff;
    color: #1e40af;
    border: 1.5px solid #bfdbfe;
}

.btn-edit:hover {
    background: #dbeafe;
    border-color: #93c5fd;
}

/* Badge Temporary */
.badge-temporary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    height: 38px;
    background: #fef3c7;
    color: #92400e;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid #fde68a;
    letter-spacing: 0.3px;
}

/* Temp badge text */
.temp-badge {
    font-size: 10px;
    margin-left: 4px;
    opacity: 0.9;
}
        .btn-update-status { background:#2563eb; color:#fff; }
        .btn-update-status:hover { background:#1d4ed8; }
        .btn-upload { background:#2563eb; color:#fff; padding:6px 16px; border-radius:8px; font-size:12px; }
        .btn-upload:hover { background:#1d4ed8; }
    </style>

    
<div class="py-8 px-4 max-w-screen-xl mx-auto">
{{-- NOTES UNTUK STATUS PREPARATION --}}
@if($salesOrder->status === 'preparetion')
<div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-lg p-4 mb-6 shadow-sm">
    <div class="flex items-start gap-3">
        <div class="flex-shrink-0">
            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="flex-1">
            <h4 class="text-sm font-semibold text-yellow-800 mb-1">📋 Informasi Proses</h4>
            <p class="text-sm text-yellow-700">
                Customer baru melakukan <span class="font-semibold">Down Payment (DP)</span>. 
                Untuk melanjutkan proses ke tahap berikutnya, silahkan meminta 
                <span class="font-semibold">Full Payment</span> kepada customer.
            </p>
            
           {{-- Estimasi Tanggal Kirim --}}
@php
    $tracking = \App\Models\SalesOrderTracking::where('sales_order_id', $salesOrder->id)
                    ->whereNotNull('rencana_tanggal_kirim')
                    ->orderBy('created_at', 'desc')
                    ->first();
@endphp

@if($tracking && $tracking->rencana_tanggal_kirim)
<div class="mt-3 pt-2 border-t border-yellow-200">
    <div class="flex items-center gap-2">
        <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="text-xs font-semibold text-yellow-800">Estimasi Tanggal Kirim Barang:</span>
        <span class="text-sm font-bold text-yellow-800">
            {{ \Carbon\Carbon::parse($tracking->rencana_tanggal_kirim)->format('d F Y') }}
        </span>
    </div>
</div>
@endif
        </div>
    </div>
</div>
@endif
    {{-- ===== ACTION BAR ===== --}}

   <div class="flex flex-wrap items-center justify-between gap-3 mb-6 p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
        <div class="flex items-center gap-3 flex-wrap">
            @php
                $showStatusMap = [
                    'invoice'        => 'Invoice',
                    'down_payment'   => 'Down Payment',
                    'full_payment'   => 'Full Payment',
                    'preparetion'   => 'Preparetion',
                    'packing'        => 'Packing',
                    'on_shipment'    => 'On Shipment',
                    'completed'      => 'Completed/Delivered',
                   
                ];
            @endphp
            <span class="status-pill status-{{ $salesOrder->status }}">
                <span class="status-pill-dot"></span>
                {{ $showStatusMap[$salesOrder->status] ?? $salesOrder->status }}
            </span>
            <span class="text-xs text-gray-400">
                Dibuat {{ $salesOrder->tanggal_so->format('d M Y') }}
            </span>
        </div>

     <div class="flex items-center gap-2 flex-wrap">
    @php
        $user = Auth::user();
        
        // Cek partner_temporary dari user yang membuat SO
        $isPartnerTemporary = false;
        $penawaran = \App\Models\Penawaran::where('no_proyek', $salesOrder->nomor_proyek)
            ->orWhere('no_penawaran', $salesOrder->no_penawaran)
            ->first();
    
        // Cek partner_temporary dari penawaran
        $isPartnerTemporary = false;
        if($penawaran && $penawaran->partner_id) {
            $partner = \App\Models\Partner::find($penawaran->partner_id);
            if($partner && $partner->partner_temporary == 'YES') {
                $isPartnerTemporary = true;
            }
        }
        
        // Logika akses
        $hasAccess = false;
        $canCreateItemRequest = false;
        $isOwner = false;
        
        if ($user->isAdmin()) {
            // Admin: akses semua
            $hasAccess = true;
            $canCreateItemRequest = true;
        } 
        elseif ($user->isSbu()) {
            // SBU: bisa akses jika partner_temporary == YES
            $hasAccess = $isPartnerTemporary;
            $canCreateItemRequest = $isPartnerTemporary;
        } 
        elseif ($user->isPartner() || $user->role == 'partnership') {
            // Partner: akses jika pemilik SO
            $isOwner = $salesOrder->user_create == $user->id;
            $hasAccess = $isOwner;
            $canCreateItemRequest = $isOwner;
        }
        
        $hasIR = $salesOrder->itemRequests && $salesOrder->itemRequests->count() > 0;
        
        // Cari pipeline berdasarkan nomor_proyek
        $pipeline = \App\Models\MstPipeline::where('pipeline_code', $salesOrder->nomor_proyek)->first();
        $pipelineSlug = $pipeline->slug ?? null;
    @endphp

    {{-- Kembali ke Pipeline --}}
    @if($pipelineSlug)
        <a href="{{ $user->isAdmin() ? route('admin.pipeline.show', $pipelineSlug) :
                    ($user->isSbu() ? route('sbu.pipeline.show', $pipelineSlug) : 
                    route('partnership.pipeline.show', $pipelineSlug)) }}"
            class="action-btn btn-pipeline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Pipeline
        </a>
    @endif

    {{-- Laba/Rugi & Print (hanya yang punya akses) --}}
    @if($hasAccess)
        <a href="{{ $user->isAdmin() ? route('admin.sales-orders.profit-loss', $salesOrder->slug) :
                    ($user->isSbu() ? route('sbu.sales-orders.profit-loss', $salesOrder->slug) : 
                    route('partnership.sales-orders.profit-loss', $salesOrder->slug)) }}"
            class="action-btn btn-laba-rugi-so">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            Laba/Rugi
        </a>

        <a href="{{ $user->isAdmin() ? route('admin.sales-orders.print', $salesOrder->slug) :
                    ($user->isSbu() ? route('sbu.sales-orders.print', $salesOrder->slug) : 
                    route('partnership.sales-orders.print', $salesOrder->slug)) }}"
            target="_blank" class="action-btn btn-print">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Print
        </a>
    @endif

    {{-- Buat Item Request (jika bisa & BELUM ada IR) --}}
    @if(!$hasIR && $salesOrder->canGenerateItemRequest() && $canCreateItemRequest)
        @php
            $irRoute = $user->isAdmin() ? route('admin.item-requests.create-from-so', $salesOrder->id) :
                        ($user->isSbu() ? route('sbu.item-requests.create-from-so', $salesOrder->id) : 
                        route('partnership.item-requests.create-from-so', $salesOrder->id));
        @endphp
        <a href="{{ $irRoute }}" class="action-btn btn-item-request">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            Buat Item Request
          
        </a>
    @endif

    {{-- Edit (hanya yang punya akses & status belum completed/canceled & BELUM ada IR) --}}
    @if(!$hasIR && $hasAccess && !in_array($salesOrder->status, ['completed', 'canceled']))
        <a href="{{ $user->isAdmin() ? route('admin.sales-orders.edit', $salesOrder->slug) :
                    ($user->isSbu() ? route('sbu.sales-orders.edit', $salesOrder->slug) : 
                    route('partnership.sales-orders.edit', $salesOrder->slug)) }}"
            class="action-btn btn-edit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit
         
        </a>
    @endif
    
    {{-- Tampilkan badge temporary jika akses karena partner_temporary --}}
    @if($user->isSbu() && $isPartnerTemporary && $hasAccess)
        <span class="badge-temporary">
            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Akses via Partner Temporary
        </span>
    @endif
</div>
    </div>

{{-- ===== UPDATE STATUS ===== --}}
@php
    $user = Auth::user();
    
    // Cek apakah dari partner temporary
    $isPartnerTemporary = false;
    $penawaran = \App\Models\Penawaran::where('no_proyek', $salesOrder->nomor_proyek)->first();
    if($penawaran && $penawaran->partner_id) {
        $partner = \App\Models\Partner::find($penawaran->partner_id);
        if($partner && $partner->partner_temporary == 'YES') {
            $isPartnerTemporary = true;
        }
    }
    
    // ===== LOGIKA UPDATE STATUS =====
    $canUpdateStatus = false;
    $filteredStatusList = [];
    
    if ($user->isAdmin()) {
        // Admin: bisa semua status
        $canUpdateStatus = true;
        $filteredStatusList = $statusList;
    } 
    elseif ($user->isSbu() && $isPartnerTemporary) {
        // SBU + Partner Temporary: LANGSUNG muncul dari awal (semua status)
        $canUpdateStatus = true;
        $filteredStatusList = $statusList;
    }
   elseif ($user->isSbu() && !$isPartnerTemporary) {
    // SBU + Partner Biasa: bisa update dari status apapun (packing, on_shipment, dll)
    $canUpdateStatus = true;
    
    // Tentukan pilihan status berdasarkan status saat ini
    if ($salesOrder->status == 'full_payment') {
        // Dari full_payment, bisa ke packing
        $allowedStatuses = ['packing', 'completed', 'canceled'];
    } elseif ($salesOrder->status == 'packing') {
        // Dari packing, bisa ke on_shipment
        $allowedStatuses = ['on_shipment', 'completed', 'canceled'];
    } elseif ($salesOrder->status == 'on_shipment') {
        // Dari on_shipment, bisa ke completed
        $allowedStatuses = ['completed', 'canceled'];
    } else {
        $allowedStatuses = ['packing', 'on_shipment', 'completed', 'canceled'];
    }
    
    $filteredStatusList = array_intersect_key($statusList, array_flip($allowedStatuses));
}
    elseif ($user->isPartner() && $salesOrder->user_create == $user->id) {
        // Partner biasa: hanya bisa update ke down_payment dan full_payment
        $canUpdateStatus = true;
        $allowedStatuses = ['down_payment', 'full_payment'];
        $filteredStatusList = array_intersect_key($statusList, array_flip($allowedStatuses));
    }
    
    $canManageDocuments = \App\Helpers\SalesOrderHelper::canManageDocuments($user, $salesOrder);
    $allowedStatusForUpload = ['down_payment', 'full_payment', 'packing', 'on_shipment'];
    $canUploadDelete = $canManageDocuments && in_array($salesOrder->status, $allowedStatusForUpload);
@endphp

{{-- FORM UPDATE STATUS (Hanya yang punya akses update) --}}
@if($canUpdateStatus && !in_array($salesOrder->status, ['completed']))
<div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100 shadow-sm overflow-hidden mb-6">
    <div class="px-5 py-3 bg-white/50 border-b border-blue-100">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <h3 class="text-sm font-semibold text-blue-800">Update Status</h3>
        </div>
    </div>
    
    <div class="p-5">
        <form action="{{ $user->isAdmin() ? route('admin.sales-orders.update-status', $salesOrder->slug) : 
                        ($user->isSbu() ? route('sbu.sales-orders.update-status', $salesOrder->slug) : 
                        route('partnership.sales-orders.update-status', $salesOrder->slug)) }}" 
              method="POST" enctype="multipart/form-data" id="updateStatusForm">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Status --}}
                <div class="lg:col-span-1">
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                        Status
                    </label>
                    <select name="status" id="status_select" onchange="toggleFields(this.value)"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500">
                        @foreach($filteredStatusList as $value => $label)
                            <option value="{{ $value }}" {{ $salesOrder->status == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

       {{-- FIELDS UNTUK PACKING (hanya untuk SBU/Admin) --}}
@if($user->isAdmin() || $user->isSbu())
<div id="packing_fields" style="display: none;" class="mt-4 pt-4 border-t border-gray-200">
    <h4 class="text-sm font-semibold text-gray-700 mb-3">📦 Informasi Packing</h4>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                Tanggal Packing <span class="text-red-500">*</span>
            </label>
            <input type="date" name="tanggal_pengiriman" id="tanggal_packing" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                Upload Foto Packing <span class="text-blue-500">(bisa pilih banyak)</span>
            </label>
            <input type="file" name="foto_packing[]" id="foto_packing" multiple accept="image/*"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
            <small class="text-xs text-gray-500">Hold Ctrl (Windows) atau Cmd (Mac) untuk pilih banyak file</small>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                Keterangan Packing
            </label>
            <textarea name="keterangan_packing" id="keterangan_packing" rows="2" 
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white"
                      placeholder="Catatan proses packing..."></textarea>
        </div>
    </div>
</div>

{{-- FIELDS UNTUK ON SHIPMENT (hanya untuk SBU/Admin) --}}
<div id="shipment_fields" style="display: none;" class="mt-4 pt-4 border-t border-gray-200">
    <h4 class="text-sm font-semibold text-gray-700 mb-3">🚚 Informasi Pengiriman</h4>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                Tanggal Pengiriman <span class="text-red-500">*</span>
            </label>
            <input type="date" name="tanggal_pengiriman" id="tanggal_pengiriman" 
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                Nomor Pengiriman/Resi <span class="text-red-500">*</span>
            </label>
            <input type="text" name="nomor_resi" id="nomor_resi" 
                   value="{{ old('nomor_resi', $salesOrder->nomor_resi ?? '') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white"
                   placeholder="Masukkan nomor resi">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                Jasa Pengiriman <span class="text-red-500">*</span>
            </label>
            <input type="text" name="jasa_pengiriman" id="jasa_pengiriman"
                   value="{{ old('jasa_pengiriman', $salesOrder->jasa_pengiriman ?? '') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white"
                   placeholder="Contoh: JNE, TIKI, SiCepat">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                Nomor BPB
            </label>
            <input type="text" name="nomor_bpb" id="nomor_bpb"
                   value="{{ old('nomor_bpb', $salesOrder->nomor_bpb ?? '') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white"
                   placeholder="Masukkan nomor BPB">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                Upload Foto Pengiriman <span class="text-blue-500">(bisa pilih banyak)</span>
            </label>
            <input type="file" name="foto_pengiriman[]" id="foto_pengiriman" multiple accept="image/*"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white">
            <small class="text-xs text-gray-500">Hold Ctrl (Windows) atau Cmd (Mac) untuk pilih banyak file</small>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                Keterangan Pengiriman
            </label>
            <textarea name="keterangan_pengiriman" id="keterangan_pengiriman" rows="2" 
                      class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white"
                      placeholder="Catatan proses pengiriman..."></textarea>
        </div>
    </div>
</div>
@endif

            {{-- Tombol Submit --}}
            <div class="flex justify-end mt-4 pt-4 border-t border-gray-200">
                <button type="submit" 
                        class="px-5 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-sm font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
{{-- Jika status SUDAH COMPLETED --}}
@elseif($salesOrder->status === 'completed')
<div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-200 shadow-sm overflow-hidden mb-6">
    <div class="px-5 py-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-green-800">Sales Order Selesai</h3>
                <p class="text-xs text-green-600 mt-0.5">Sales Order ini sudah completed/delivered pada {{ $salesOrder->updated_at ? \Carbon\Carbon::parse($salesOrder->updated_at)->format('d F Y H:i') : '-' }}</p>
            </div>
        </div>
    </div>
</div>


@endif

<!-- {{-- Tampilkan pesan jika sudah canceled --}}
@if($salesOrder->status === 'canceled')
<div class="bg-gradient-to-r from-red-50 to-red-100 rounded-xl border border-red-200 shadow-sm overflow-hidden mb-6">
    <div class="px-5 py-4">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <h3 class="text-sm font-semibold text-red-800">Sales Order Dibatalkan</h3>
                @if($salesOrder->alasan)
                <p class="text-xs text-red-600 mt-1">Alasan: {{ $salesOrder->alasan }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endif -->

{{-- Informasi Item Request (jika ada) --}}
@if($salesOrder->itemRequests && $salesOrder->itemRequests->count() > 0)
@php
    $latestIR = $salesOrder->itemRequests->sortByDesc('created_at')->first();
@endphp
<div class="show-card">
    <div class="show-section-header" style="margin-bottom:14px; padding-bottom:12px">
        <div class="show-icon" style="background:#f3e8ff; color:#9333ea;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <div class="show-title">Item Request</div>
    </div>

    <div class="space-y-3">
        {{-- Nomor IR --}}
        <div class="flex items-start">
            <div class="w-32 text-xs text-gray-500 shrink-0">Nomor IR</div>
            <div class="text-sm font-mono text-purple-600 font-semibold">
                : {{ $latestIR->nomor_ir ?? '-' }}
            </div>
        </div>
        
        {{-- Tanggal IR --}}
        <div class="flex items-start">
            <div class="w-32 text-xs text-gray-500 shrink-0">Tanggal IR</div>
            <div class="text-sm text-gray-700">
                : {{ $latestIR->created_at ? \Carbon\Carbon::parse($latestIR->created_at)->format('d/m/Y H:i') : '-' }}
            </div>
        </div>
        
        {{-- Dibuat oleh --}}
        <div class="flex items-start">
            <div class="w-32 text-xs text-gray-500 shrink-0">Dibuat oleh</div>
            <div class="text-sm text-gray-700">
                : {{ $latestIR->creator->name ?? 'System' }}
            </div>
        </div>
        
        {{-- Link ke detail IR --}}
        <div class="mt-2 pt-2 border-t border-gray-100">
            <a href="{{ Auth::user()->isAdmin() ? route('admin.item-requests.show', $latestIR->slug) : 
            (Auth::user()->isSbu() ? route('sbu.item-requests.show', $latestIR->slug) : 
            route('partnership.item-requests.show', $latestIR->slug)) }}" 
   target="_blank"
   class="inline-flex items-center gap-1 text-xs text-purple-600 hover:text-purple-800">
    Lihat Detail Item Request
</a>
        </div>
    </div>
</div>
@endif

{{-- FORM RENCANA PENGIRIMAN (Muncul saat status down_payment) --}}
@if($salesOrder->status === 'down_payment')
<div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-200 shadow-sm overflow-hidden mb-6">
    <div class="px-5 py-3 bg-blue-100 border-b border-blue-200">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-sm font-semibold text-blue-800">Rencana Pengiriman</h3>
        </div>
    </div>
    
    <form action="{{ route('sales-order.update-rencana-pengiriman', $salesOrder) }}" method="POST" id="rencanaPengirimanForm">
        @csrf
        @method('PUT')
        
        <div class="p-5 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">
                        📅 Rencana Tanggal Kirim <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="rencana_tanggal_kirim" 
                           id="rencana_tanggal_kirim"
                           value="{{ old('rencana_tanggal_kirim', $salesOrder->rencana_tanggal_kirim ?? '') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                           required>
                    <small class="text-xs text-gray-500">Minimal H+1 dari hari ini</small>
                </div>
                
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">
                        📝 Catatan / Notes
                    </label>
                    <textarea name="notes_pengiriman" 
                              id="notes_pengiriman"
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                              placeholder="Contoh: Kirim via ekspedisi A, handling khusus, dll...">{{ old('notes_pengiriman', $salesOrder->notes_pengiriman ?? '') }}</textarea>
                </div>
            </div>
            
            <div class="flex justify-end gap-3 pt-3 border-t border-blue-200">
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan & Lanjut ke Preparation
                </button>
            </div>
        </div>
    </form>
</div>
@endif

{{-- INFO PENGIRIMAN (Readonly untuk Partner yang tidak punya akses update) --}}
@if(!$canUpdateStatus && ($salesOrder->nomor_resi || $salesOrder->jasa_pengiriman || $salesOrder->nomor_bpb))
<div class="bg-gray-50 rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-6">
    <div class="px-5 py-3 bg-gray-100 border-b border-gray-200">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="text-sm font-semibold text-gray-700">Informasi Pengiriman</h3>
        </div>
    </div>
    <div class="p-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nomor Resi</label>
                <div class="text-sm text-gray-800 bg-white px-3 py-2 rounded-lg border border-gray-200">
                    {{ $salesOrder->nomor_resi ?? '—' }}
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Jasa Pengiriman</label>
                <div class="text-sm text-gray-800 bg-white px-3 py-2 rounded-lg border border-gray-200">
                    {{ $salesOrder->jasa_pengiriman ?? '—' }}
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nomor BPB</label>
                <div class="text-sm text-gray-800 bg-white px-3 py-2 rounded-lg border border-gray-200">
                    {{ $salesOrder->nomor_bpb ?? '—' }}
                </div>
            </div>
        </div>
    </div>
</div>
@endif
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            {{-- LEFT COLUMN (Lebar 2/3) --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- Identitas SO --}}
                <div class="show-card">
                    <div class="show-section-header">
                        <div class="show-icon" style="background:#eff6ff">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <div class="show-title">Identitas Sales Order</div>
                            <div class="show-subtitle">Nomor dan referensi dokumen</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <div class="info-label">Nomor SO</div>
                            <div class="info-value font-mono text-blue-700 text-sm">{{ $salesOrder->nomor_so }}</div>
                        </div>
                        <div>
                            <div class="info-label">Kode Wilayah</div>
                            <div class="info-value">{{ $salesOrder->kode_wilayah ?? '—' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Tanggal SO</div>
                            <div class="info-value">{{ $salesOrder->tanggal_so->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="info-label">Syarat Pembayaran</div>
                            <div class="info-value">{{ $salesOrder->syarat_pembayaran ?: '—' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Nomor Ref Pelanggan</div>
                            <div class="info-value {{ !$salesOrder->nomor_ref_pelanggan ? 'muted' : '' }}">{{ $salesOrder->nomor_ref_pelanggan ?: '—' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Nomor Penawaran</div>
                            <div class="info-value {{ !$salesOrder->no_penawaran ? 'muted' : '' }}">{{ $salesOrder->no_penawaran ?: '—' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Nomor Kontrak</div>
                            <div class="info-value {{ !$salesOrder->nomor_kontrak ? 'muted' : '' }}">{{ $salesOrder->nomor_kontrak ?: '—' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Tanggal Kontrak</div>
                            <div class="info-value {{ !$salesOrder->tanggal_kontrak ? 'muted' : '' }}">
                                {{ $salesOrder->tanggal_kontrak ? $salesOrder->tanggal_kontrak->format('d M Y') : '—' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pemesan --}}
                <div class="show-card">
                    <div class="show-section-header">
                        <div class="show-icon" style="background:#f0fdf4">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <div class="show-title">Informasi Pemesan</div>
                            <div class="show-subtitle">Data pelanggan dan lokasi proyek</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <div class="info-label">Nama Pemesan</div>
                            <div class="info-value">{{ $salesOrder->customer->customer_name }}</div>
                        </div>
                        <div>
                            <div class="info-label">NPWP</div>
                            <div class="info-value {{ !$salesOrder->npwp ? 'muted' : '' }}">{{ $salesOrder->npwp ?: '—' }}</div>
                        </div>
                        
                        {{-- NOMOR PROYEK (DENGAN LINK KE PIPELINE JIKA ADA) --}}
                        <div>
                            <div class="info-label">Nomor Proyek</div>
                            <div class="info-value {{ !$salesOrder->nomor_proyek ? 'muted' : '' }}">
                                @if($salesOrder->nomor_proyek && $salesOrder->pipeline)
                                    <span class="font-mono text-blue-700 font-semibold">{{ $salesOrder->nomor_proyek }}</span>
                                    <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full ml-2 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        Pipeline
                                    </span>
                                @else
                                    {{ $salesOrder->nomor_proyek ?: '—' }}
                                @endif
                            </div>
                        </div>
                        
                        {{-- NAMA PROYEK (DENGAN SUMBER DARI PIPELINE) --}}
                        <div class="col-span-2">
                            <div class="info-label">Nama Proyek</div>
                            <div class="info-value {{ !$salesOrder->nama_proyek ? 'muted' : '' }}">
                                {{ $salesOrder->nama_proyek ?: '—' }}
                                @if($salesOrder->pipeline && $salesOrder->pipeline->pipeline_name != $salesOrder->nama_proyek)
                                    <span class="text-xs text-yellow-600 bg-yellow-50 px-2 py-0.5 rounded-full ml-2">
                                        ⚠️ Tidak sinkron
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        {{-- ALAMAT PROYEK (DENGAN SUMBER DARI PIPELINE) --}}
                        <div class="col-span-2 md:col-span-3">
                            <div class="info-label">Alamat Proyek</div>
                            <div class="info-value {{ !$salesOrder->alamat_proyek ? 'muted' : '' }}">
                                {{ $salesOrder->alamat_proyek ?: '—' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN (Lebar 1/3) --}}
            <div class="space-y-4">

                {{-- Summary --}}
                <div class="show-summary">
                    <div class="text-xs font-semibold uppercase tracking-wider opacity-70 mb-3">Ringkasan Harga</div>
                    <div class="sum-row">
                        <span class="sum-label">Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($salesOrder->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="sum-row">
                        <span class="sum-label">Diskon</span>
                        <span class="font-semibold text-yellow-200">— Rp {{ number_format($salesOrder->diskon, 0, ',', '.') }}</span>
                    </div>
                    <div class="sum-row">
                        <span class="sum-label">Setelah Diskon</span>
                        <span class="font-semibold">Rp {{ number_format($salesOrder->total_setelah_diskon, 0, ',', '.') }}</span>
                    </div>
                    <div class="sum-row">
                        <span class="sum-label">PPN ({{ $salesOrder->ppn_persen }}%)</span>
                        <span class="font-semibold">Rp {{ number_format($salesOrder->ppn, 0, ',', '.') }}</span>
                    </div>
                    <div class="sum-row total-row">
                        <span>TOTAL</span>
                        <span>Rp {{ number_format($salesOrder->total, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Audit Info --}}
                <div class="show-card">
                    <div class="show-section-header" style="margin-bottom:14px; padding-bottom:12px">
                        <div class="show-icon" style="background:#f8fafc">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="show-title">Informasi Audit</div>
                    </div>

                    <div class="space-y-3">
                        @if($salesOrder->creator)
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs flex-shrink-0">
                                {{ strtoupper(substr($salesOrder->creator->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Dibuat oleh</div>
                                <div class="text-sm font-semibold text-slate-700">{{ $salesOrder->creator->name }}</div>
                                <div class="text-xs text-slate-400">{{ $salesOrder->created_at_wib }}</div>
                            </div>
                        </div>
                        @endif

                        @if($salesOrder->updater)
                        <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold text-xs flex-shrink-0">
                                {{ strtoupper(substr($salesOrder->updater->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Diupdate oleh</div>
                                <div class="text-sm font-semibold text-slate-700">{{ $salesOrder->updater->name }}</div>
                                <div class="text-xs text-slate-400">{{ $salesOrder->updated_at_wib }}</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

            </div>{{-- end right column --}}
        </div>
               {{-- DOKUMEN PEMBAYARAN --}}
<div id="dokumen-pembayaran" class="show-card mt-3">
    <div class="show-section-header">
        <div class="show-icon" style="background:#fef3c7">
            <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        <div>
            <div class="show-title">Dokumen Pembayaran</div>
            <div class="show-subtitle">{{ $salesOrder->documents->count() }} dokumen terlampir</div>
        </div>
    </div>

   @php
    $user = Auth::user();
    $allowedStatusForUpload = ['down_payment', 'full_payment', 'packing', 'on_shipment'];
    
    // ===== LOGIKA CAN MANAGE DOCUMENTS =====
    $canManageDocs = false;
    
    if ($user->isAdmin()) {
        // Admin: bisa manage semua dokumen
        $canManageDocs = true;
    } 
    elseif ($user->isSbu()) {
        // SBU: BISA manage dokumen untuk SEMUA partner (baik temporary maupun tidak)
        $canManageDocs = true;
    }
    elseif ($user->isPartner() && $salesOrder->user_create == $user->id) {
        // Partner pemilik SO: BISA manage dokumen
        $canManageDocs = true;
    }
    
    $canUploadDelete = $canManageDocs && in_array($salesOrder->status, $allowedStatusForUpload);
@endphp

{{-- Form Upload Dokumen --}}
@if($canUploadDelete)
<div class="mb-4 p-4 bg-gray-50 rounded-lg">
    <form action="{{ $user->isAdmin() ? route('admin.sales-orders.upload-document', $salesOrder->slug) : 
                    ($user->isSbu() ? route('sbu.sales-orders.upload-document', $salesOrder->slug) : 
                    route('partnership.sales-orders.upload-document', $salesOrder->slug)) }}" 
        method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
        @csrf
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Tipe Dokumen</label>
            <select name="type_doc_id" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm" required>
                <option value="">Pilih Tipe Dokumen</option>
                @foreach($typeDocs as $typeDoc)
                    <option value="{{ $typeDoc->id }}">
                        {{ $typeDoc->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Upload File</label>
            <input type="file" name="upload_document" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm" accept="image/jpeg,image/png,image/jpg,application/pdf" required>
        </div>
        
        {{-- 🔥 FIELD CATATAN 🔥 --}}
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
            <input type="text" name="catatan" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
        </div>
        
        <div>
            <button type="submit" class="w-full btn-upload">
             
                    Upload Dokumen
             
            </button>
        </div>
    </form>
</div>
    @elseif($canManageDocs && !in_array($salesOrder->status, ['canceled']))
    <div class="mb-4 p-3 bg-yellow-50 rounded-lg text-xs text-yellow-700">
        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Upload dokumen hanya tersedia pada status: Down Payment, Full Payment, Packing, atau On Shipment.
    </div>
    @endif

   {{-- Tabel Dokumen --}}
@if($salesOrder->documents->count() > 0)
<div class="overflow-x-auto">
    <table class="documents-table">
        <thead>
            <tr>
                <th class="text-left">No</th>
                <th class="text-left">Tipe Dokumen</th>
                <th class="text-left">Catatan</th> {{-- 🔥 KOLOM CATATAN --}}
                <th class="text-left">Diupload Oleh</th>
                <th class="text-left">Tgl Upload</th>
                <th class="text-left">Diupdate Oleh</th>
                <th class="text-left">Tgl Update</th>
                @if($canUploadDelete)
                <th class="text-center">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($salesOrder->documents as $idx => $doc)
            <tr>
                <td class="text-xs text-gray-500">{{ $idx + 1 }}</td>
                <td class="text-xs font-medium text-gray-800">{{ $doc->typeDoc->nama ?? '-' }}</td>
                
                {{-- 🔥 TAMPILAN CATATAN 🔥 --}}
                <td class="text-xs text-gray-600 max-w-xs">
                    @if($doc->catatan)
                        <div class="bg-gray-100 rounded px-2 py-1 inline-block">
                            {{ $doc->catatan }}
                        </div>
                    @else
                        <span class="text-gray-400 italic">-</span>
                    @endif
                </td>
                <td class="text-xs text-gray-600">{{ $doc->creator->name ?? 'System' }}</td>
                <td class="text-xs text-gray-600">{{ $doc->created_at_wib }}</td>
                <td class="text-xs text-gray-600">{{ $doc->updater->name ?? '-' }}</td>
                <td class="text-xs text-gray-600">{{ $doc->updated_at_wib }}</td>
                @if($canUploadDelete)
                <td class="text-center">
                    <div class="flex items-center justify-center gap-2">
                        <button type="button" 
                                onclick="openEditDocumentModal({{ $doc->id }}, '{{ $salesOrder->slug }}', {{ $doc->type_doc_id }}, '{{ addslashes($doc->catatan) }}')"
                                class="text-blue-600 hover:text-blue-900" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>

                             <a href="{{ asset('storage/' . $doc->upload_document) }}" target="_blank" 
                       class="inline-flex items-center gap-1 px-2 py-1 bg-green-50 hover:bg-green-100 text-green-700 text-xs font-medium rounded border border-green-200">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </a>
                        
                        <form action="{{ $user->isAdmin() ? route('admin.sales-orders.delete-document', [$salesOrder->slug, $doc->id]) : 
                                        ($user->isSbu() ? route('sbu.sales-orders.delete-document', [$salesOrder->slug, $doc->id]) : 
                                        route('partnership.sales-orders.delete-document', [$salesOrder->slug, $doc->id])) }}" 
                            method="POST" class="inline" onsubmit="return confirm('Hapus dokumen ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
    @else
    <div class="text-center py-6 text-gray-400 bg-gray-50 rounded-lg">
        <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <p class="text-sm">Belum ada dokumen pembayaran</p>
    </div>
    @endif
</div>

         {{-- Items --}}
                <div class="show-card mt-3">
                    <div class="show-section-header">
                        <div class="show-icon" style="background:#fdf4ff">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div>
                            <div class="show-title">Detail Produk</div>
                            <div class="show-subtitle">{{ count($salesOrder->items) }} produk dipesan</div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th class="text-left">#</th>
                                    <th class="text-left">Kode</th>
                                    <th class="text-left">Nama Produk</th>
                                    <th class="text-left">Kategori</th>
                                    <th class="text-center">Unit</th>
                                    <th class="text-right">Qty</th>
                                    <th class="text-right">Harga</th>
                                    <th class="text-right">Diskon %</th>
                                    <th class="text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($salesOrder->items as $idx => $item)
                                <tr>
                                    <td class="text-gray-400 text-xs font-medium">{{ $idx + 1 }}</td>
                                    <td class="font-mono text-xs text-blue-700 font-semibold">{{ $item->kode_produk }}</td>
                                    <td class="font-medium">{{ $item->nama_produk }}</td>
                                    <td class="text-slate-400 text-xs">{{ $item->kategori }}</td>
                                    <td class="text-center text-xs">{{ $item->unit }}</td>
                                    <td class="text-right">{{ number_format($item->qty, 2) }}</td>
                                    <td class="text-right text-slate-600">{{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="text-right">
                                        @if($item->diskon_persen > 0)
                                        <span class="inline-block px-1.5 py-0.5 bg-orange-50 text-orange-600 rounded text-xs font-semibold">{{ $item->diskon_persen }}%</span>
                                        @else
                                        <span class="text-slate-300">—</span>
                                        @endif
                                    </td>
                                    <td class="text-right font-semibold text-slate-800">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="8" class="text-right text-slate-500 font-medium">Subtotal</td>
                                    <td class="text-right font-semibold">{{ number_format($salesOrder->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="text-right text-slate-500 font-medium">Diskon</td>
                                    <td class="text-right text-orange-600 font-semibold">{{ number_format($salesOrder->diskon, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="text-right text-slate-500 font-medium">PPN ({{ $salesOrder->ppn_persen }}%)</td>
                                    <td class="text-right font-semibold">{{ number_format($salesOrder->ppn, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="8" class="text-right">TOTAL</td>
                                    <td class="text-right">{{ number_format($salesOrder->total, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
    </div>
@if((Auth::user()->isAdmin() || Auth::user()->isSbu() || Auth::user()->isPartner()) && in_array($salesOrder->status, ['down_payment', 'full_payment', 'packing', 'on_shipment']))
    @include('sales-orders.partials.edit-document-modal')
@endif

<script>
function toggleFields(status) {
    var packingDiv = document.getElementById('packing_fields');
    var shipmentDiv = document.getElementById('shipment_fields');
    
    if (packingDiv) packingDiv.style.display = 'none';
    if (shipmentDiv) shipmentDiv.style.display = 'none';
    
    removeRequiredAttributes();
    
    if (status === 'packing' && packingDiv) {
        packingDiv.style.display = 'block';
        var tanggalPacking = document.getElementById('tanggal_packing');
        if (tanggalPacking) tanggalPacking.setAttribute('required', 'required');
    }
    else if (status === 'on_shipment' && shipmentDiv) {
        shipmentDiv.style.display = 'block';
        var tglKirim = document.getElementById('tanggal_pengiriman');
        var nomorResi = document.getElementById('nomor_resi');
        var jasaKirim = document.getElementById('jasa_pengiriman');
        if (tglKirim) tglKirim.setAttribute('required', 'required');
        if (nomorResi) nomorResi.setAttribute('required', 'required');
        if (jasaKirim) jasaKirim.setAttribute('required', 'required');
    }
}

function removeRequiredAttributes() {
    const fields = ['tanggal_packing', 'tanggal_pengiriman', 'nomor_resi', 'jasa_pengiriman'];
    fields.forEach(field => {
        const el = document.getElementById(field);
        if (el) el.removeAttribute('required');
    });
}

// Jalankan saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    var select = document.getElementById('status_select');
    if (select) {
        toggleFields(select.value);
        
        select.addEventListener('change', function() {
            toggleFields(this.value);
        });
    }
});
</script>
</x-app-layout>