<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Pipeline') }}
            </h2>
           
        </div>
    </x-slot>
<style>
    .multi-select-wrapper {
    position: relative;
    width: 100%;
}

.multi-select-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    height: 38px;
    padding: 0 12px;
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13.5px;
    cursor: pointer;
}

.multi-select-trigger.active {
    border-color: #3b82f6;
}

.multi-select-placeholder {
    color: #94a3b8;
}

.multi-select-placeholder.has-value {
    color: #1e293b;
}

.multi-select-arrow {
    transition: transform 0.2s;
}

.multi-select-trigger.active .multi-select-arrow {
    transform: rotate(180deg);
}

.multi-select-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    z-index: 50;
    display: none;
    margin-top: 4px;
}

.multi-select-dropdown.show {
    display: block;
}

.multi-select-search {
    padding: 8px;
    border-bottom: 1px solid #e2e8f0;
}

.multi-select-search-input {
    width: 100%;
    padding: 8px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 13px;
    outline: none;
}

.multi-select-options {
    max-height: 250px;
    overflow-y: auto;
}

.multi-select-option {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    cursor: pointer;
}

.multi-select-option:hover {
    background: #f1f5f9;
}

.multi-select-option input {
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.multi-select-option label {
    flex: 1;
    cursor: pointer;
    font-size: 13px;
}

.selected-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 8px;
}

.selected-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 8px;
    background: #e0e7ff;
    color: #3730a3;
    border-radius: 999px;
    font-size: 11px;
}

.selected-tag .remove-tag {
    cursor: pointer;
    font-weight: bold;
}
    /* Tambahkan di bagian style */
/* Product Select Styles */
.product-select-wrapper {
    position: relative;
    width: 100%;
}

.product-select-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    height: 38px;
    padding: 0 12px;
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13.5px;
    color: #1e293b;
    cursor: pointer;
    transition: all 0.2s ease;
}

.product-select-trigger:hover {
    border-color: #cbd5e1;
}

.product-select-trigger.active {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.product-select-placeholder {
    color: #94a3b8;
}

.product-select-placeholder.has-value {
    color: #1e293b;
}

.product-select-arrow {
    color: #94a3b8;
    font-size: 10px;
    transition: transform 0.2s ease;
}

.product-select-trigger.active .product-select-arrow {
    transform: rotate(180deg);
}

.product-select-dropdown {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    z-index: 50;
    display: none;
    max-height: 320px;
    overflow: hidden;
}

.product-select-dropdown.show {
    display: block;
}

.product-select-search {
    padding: 8px;
    border-bottom: 1px solid #e2e8f0;
}

.product-select-search-input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 13px;
    outline: none;
}

.product-select-options {
    max-height: 260px;
    overflow-y: auto;
}

.product-select-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    cursor: pointer;
    transition: background 0.15s ease;
    border-bottom: 1px solid #f8fafc;
}

.product-select-option:hover {
    background: #f1f5f9;
}

.product-select-option.selected {
    background: #eff6ff;
    color: #1e40af;
}

/* Summary Cards */
.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 16px;
    margin-bottom: 20px;
}

.summary-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 20px;
    color: white;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.summary-card h3 {
    font-size: 14px;
    font-weight: 500;
    opacity: 0.9;
    margin-bottom: 8px;
}

.summary-card .value {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 4px;
}

.summary-card .sub {
    font-size: 12px;
    opacity: 0.8;
}

.summary-card.total-pipeline {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}

.summary-card.total-value {
    background: linear-gradient(135deg, #10b981, #059669);
}

.summary-card.date-range {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}
/* Custom Select Styles */
.custom-select-wrapper {
    position: relative;
    width: 100%;
}

.custom-select-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    height: 38px;
    padding: 0 12px;
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13.5px;
    color: #1e293b;
    cursor: pointer;
    transition: all 0.2s ease;
}

.custom-select-trigger:hover {
    border-color: #cbd5e1;
}

.custom-select-trigger.active {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.custom-select-placeholder {
    color: #94a3b8;
}

.custom-select-placeholder.has-value {
    color: #1e293b;
}

.custom-select-arrow {
    color: #94a3b8;
    font-size: 10px;
    transition: transform 0.2s ease;
}

.custom-select-trigger.active .custom-select-arrow {
    transform: rotate(180deg);
}

.custom-select-dropdown {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    z-index: 50;
    display: none;
    max-height: 320px;
    overflow: hidden;
}

.custom-select-dropdown.show {
    display: block;
}

.custom-select-search {
    padding: 8px;
    border-bottom: 1px solid #e2e8f0;
}

.custom-select-search-input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 13px;
    outline: none;
    transition: all 0.2s ease;
}

.custom-select-search-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
}

.custom-select-options {
    max-height: 260px;
    overflow-y: auto;
}

.custom-select-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    cursor: pointer;
    transition: background 0.15s ease;
    border-bottom: 1px solid #f8fafc;
}

.custom-select-option:hover {
    background: #f1f5f9;
}

.custom-select-option.selected {
    background: #eff6ff;
    color: #1e40af;
}

.custom-select-option .option-text {
    font-size: 13px;
    color: #1e293b;
}

.custom-select-option .option-kode {
    font-size: 11px;
    color: #94a3b8;
    font-family: monospace;
}

.custom-select-option.selected .option-text {
    color: #1e40af;
    font-weight: 500;
}

/* Scrollbar styling */
.custom-select-options::-webkit-scrollbar {
    width: 6px;
}

.custom-select-options::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.custom-select-options::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.custom-select-options::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
    <style>
        .btn-delete { 
            color: #dc2626; 
            background: #fef2f2; 
            border: none;
            cursor: pointer;
        }
        .btn-delete:hover { 
            background: #fee2e2; 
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
            outline: none;
        }
        
        .so-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }
        
        select.so-input {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");
            background-position: right 8px center;
            background-repeat: no-repeat;
            background-size: 16px;
            padding-right: 32px;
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
        
        .badge-collab-y {
            background: #dcfce7;
            color: #14532d;
        }
        .badge-collab-y .badge-dot {
            background: #16a34a;
        }
        
        .badge-collab-n {
            background: #fee2e2;
            color: #7f1d1d;
        }
        .badge-collab-n .badge-dot {
            background: #dc2626;
        }
        
        .badge-collab-p {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-collab-p .badge-dot {
            background: #f59e0b;
        }

        .badge-status {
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
        
        .badge-status-new {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-status-on-proses {
            background: #fef3c7;
            color: #92400e;
        }
        
        .badge-status-on-hold {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .badge-status-complete {
            background: #dcfce7;
            color: #166534;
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
        .btn-create { color: #059669; background: #f0fdf4; }
        .btn-create:hover { background: #dcfce7; }
        .btn-delete { color: #dc2626; background: #fef2f2; }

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

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #3b82f6;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .pagination-wrapper {
            padding: 20px 24px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
        }
        
        .pagination-wrapper nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        
        .pagination-info {
            font-size: 14px;
            color: #6b7280;
        }
        
        .pagination-links {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        
        .pagination-links a, 
        .pagination-links span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 8px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s;
        }
        
        .pagination-links a {
            background: white;
            color: #374151;
            border: 1px solid #e5e7eb;
        }
        
        .pagination-links a:hover {
            background: #f3f4f6;
            border-color: #d1d5db;
        }
        
        .pagination-links span.active {
            background: #2563eb;
            color: white;
            border: 1px solid #2563eb;
        }
        
        .pagination-links span.disabled {
            color: #9ca3af;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            cursor: not-allowed;
        }
    </style>
    <style>
.btn-success {
    background-color: #10b981;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    transition: background-color 0.2s;
    border: none;
    cursor: pointer;
}

.btn-success:hover {
    background-color: #059669;
}

.btn-success svg {
    margin-right: 0.25rem;
}
</style>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative">
                    {{ session('error') }}
                </div>
            @endif

         @php
    $userRole = Auth::user()->role;
    $canCreatePipeline = in_array($userRole, ['admin_pusat', 'partner', 'sbu_koordinator']);
@endphp

@if($canCreatePipeline)
<div class="mb-4 text-end">
    <a href="{{ 
    $userRole === 'admin_pusat' ? route('admin.pipeline.createAdmin') : 
    ($userRole === 'sbu_koordinator' ? route('sbu.pipeline.createSbu') : route('partnership.pipeline.create')) 
}}" 
       class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-150 inline-flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Pipeline Baru
    </a>
</div>
@endif

{{-- Summary Cards --}}
<div class="summary-cards" id="summary-cards">
    <div class="summary-card total-pipeline">
        <h3>Total Pipeline</h3>
        <div class="value" id="total-pipeline">0</div>
        <div class="sub">Pipeline</div>
    </div>
    <div class="summary-card total-value">
        <h3>Total Nilai Proyek</h3>
        <div class="value" id="total-value">Rp 0</div>
        <div class="sub">Keseluruhan</div>
    </div>
    <div class="summary-card date-range">
        <h3>Periode</h3>
        <div class="value" id="date-range-value">-</div>
        <div class="sub">Due Date</div>
    </div>
</div>

            <div class="so-card overflow-hidden">
                {{-- Filter Section --}}
                <div class="filter-card">
                 <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
        <input type="text" id="filter-search" class="so-input" 
               placeholder="Cari Nama Project..." autocomplete="off">
    </div>
    
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            Nama Customer / Perusahaan
        </label>
        <input type="text" 
               id="filter-customer" 
               class="so-input" 
               placeholder="Cari nama customer atau perusahaan..." 
               autocomplete="off">
    </div>
</div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Pipeline</label>
                            <select id="filter-status" class="so-input">
                                <option value="">Semua Status</option>
                                <option value="new">New</option>
                                <option value="on_proses">On Proses</option>
                                <option value="on_hold">On Hold</option>
                                <option value="complete">Complete</option>
                                <option value="win">Win</option>
                                <option value="lose">Lose</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Collaboration</label>
                            <select id="filter-collaboration" class="so-input">
                                <option value="">Semua</option>
                                <option value="C">Kolaborasi</option>
                                <option value="N">Tidak</option>
                                <option value="P">Proses</option>
                            </select>
                        </div>
                        <div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Sumber Pipeline</label>
    <select id="filter-sumber-pipeline" class="so-input">
        <option value="">Semua</option>
        <option value="ATL">ATL</option>
        <option value="Partner">Partner</option>
    </select>
</div>
 <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Status SO</label>
        <select id="filter-so-status" class="so-input">
            <option value="">Semua Status</option>
            <option value="down_payment">Down Payment</option>
            <option value="full_payment">Full Payment</option>
            <option value="packing">Packing</option>
            <option value="on_shipment">On Shipment</option>
            <option value="completed">Complete/Delivery</option>
            <option value="canceled">Canceled</option>
        </select>
    </div>

                        <!-- <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Wilayah</label>
                            <select id="filter-wilayah" class="so-input">
                                <option value="">Semua Wilayah</option>
                                @foreach($wilayah as $w)
                                    <option value="{{ $w->id }}">{{ $w->nama }}</option>
                                @endforeach
                            </select>
                        </div> -->
                    </div>
                  {{-- Filter Produk Main (2 kolom) --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
    {{-- Kolom 1: Search produk biasa --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Cari Produk Main</label>
        <input type="text" 
               id="filter-product" 
               class="so-input" 
               placeholder="Ketik nama produk..." 
               autocomplete="off">
        <input type="hidden" id="selectedProductValue" value="">
    </div>

    {{-- Kolom 2: Multi-select dropdown --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Produk Main (Multi)</label>
        <div class="multi-select-wrapper" id="productMultiWrapper">
            <div class="multi-select-trigger" id="productMultiTrigger">
                <span class="multi-select-placeholder" id="productMultiPlaceholder">Pilih Produk</span>
                <span class="multi-select-arrow">▼</span>
            </div>
            <div class="multi-select-dropdown" id="productMultiDropdown">
                <div class="multi-select-search">
                    <input type="text" id="productMultiSearch" placeholder="Cari produk..." class="multi-select-search-input">
                </div>
                <div class="multi-select-options" id="productMultiOptions">
                    {{-- Akan diisi dari AJAX --}}
                </div>
            </div>
        </div>
        <input type="hidden" id="selectedMultiProducts" value="">
        <div class="selected-tags" id="selectedProductTags"></div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
    {{-- Filter Stage Range --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Stage Pipeline (%)</label>
        <div class="flex gap-2 items-center">
            <select id="filter-stage-from" class="so-input w-1/2">
                <option value="">Dari</option>
                @foreach($stages as $stage)
                    <option value="{{ $stage->stage_percent }}">{{ $stage->stage_name }} ({{ $stage->stage_percent }}%)</option>
                @endforeach
            </select>
            <span class="text-gray-500">-</span>
            <select id="filter-stage-to" class="so-input w-1/2">
                <option value="">Sampai</option>
                @foreach($stages as $stage)
                    <option value="{{ $stage->stage_percent }}">{{ $stage->stage_name }} ({{ $stage->stage_percent }}%)</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Filter PF Range --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">PF (%)</label>
        <div class="flex gap-2 items-center">
            <select id="filter-pf-from" class="so-input w-1/2">
                <option value="">Dari</option>
                @foreach($pfs as $pf)
                    <option value="{{ $pf->pf_percent }}">{{ $pf->pf_name }} ({{ $pf->pf_percent }}%)</option>
                @endforeach
            </select>
            <span class="text-gray-500">-</span>
            <select id="filter-pf-to" class="so-input w-1/2">
                <option value="">Sampai</option>
                @foreach($pfs as $pf)
                    <option value="{{ $pf->pf_percent }}">{{ $pf->pf_name }} ({{ $pf->pf_percent }}%)</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
  

        {{-- Filter Tanggal --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Due Date Dari</label>
                <input type="date" id="filter-date-from" class="so-input">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Due Date Sampai</label>
                <input type="date" id="filter-date-to" class="so-input">
            </div>
        </div>

         

        {{-- Filter Partner untuk user SBU --}}
@if(auth()->user()->hasRole('sbu_koordinator'))
<div class="grid grid-cols-1 md:grid-cols-1 gap-4 mt-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Partner</label>
        <select id="filter-partner-sbu" class="so-input">
            <option value="">Semua Partner</option>
            @foreach($partners as $partner)
                <option value="{{ $partner->id }}">{{ $partner->nama_perusahaan }}</option>
            @endforeach
        </select>
    </div>
</div>
@endif

                    {{-- Filter Khusus Admin Pusat --}}
                  {{-- Filter Khusus Admin Pusat --}}
@if(auth()->user()->hasRole('admin_pusat'))
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">SBU</label>
        <select id="filter-sbu" class="so-input">
            <option value="">Semua SBU</option>
            @foreach($sbus as $sbu)
                <option value="{{ $sbu->id }}">{{ $sbu->nama_sbu }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Partner</label>
        <select id="filter-partner" class="so-input" disabled>
            <option value="">-- Pilih SBU Terlebih Dahulu --</option>
        </select>
    </div>

    {{-- FILTER WILAYAH - HANYA UNTUK ADMIN PUSAT --}}
   <div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Wilayah</label>
    
    {{-- Custom dropdown dengan search --}}
    <div class="custom-select-wrapper" id="wilayahSelectWrapper">
        <div class="custom-select-trigger" id="wilayahSelectTrigger">
            <span class="custom-select-placeholder" id="wilayahPlaceholder">Pilih Wilayah</span>
            <span class="custom-select-arrow">▼</span>
        </div>
        
        <div class="custom-select-dropdown" id="wilayahSelectDropdown">
            <div class="custom-select-search">
                <input type="text" 
                       id="wilayahSearchInput" 
                       placeholder="Cari kode, kabupaten, atau provinsi..." 
                       class="custom-select-search-input"
                       autocomplete="off">
            </div>
            <div class="custom-select-options" id="wilayahSelectOptions">
                <div class="custom-select-option" data-value="" data-kode="" data-nama="Semua Wilayah" data-provinsi="">
                    <span class="option-text">🌍 Semua Wilayah</span>
                </div>
                @foreach($wilayah as $w)
                    @php
                        // Ambil provinsi (2 digit pertama dari kode wilayah)
                        $kodeProvinsi = substr($w->id, 0, 2);
                        $provinsi = \App\Models\WilayahIndo::where('id', $kodeProvinsi)->where('tipe', 'provinsi')->first();
                        $provinsiNama = $provinsi ? $provinsi->nama : '';
                        $displayText = $w->id . ' - ' . $w->nama . ($provinsiNama ? ', ' . $provinsiNama : '');
                    @endphp
                    <div class="custom-select-option" 
                         data-value="{{ $w->id }}" 
                         data-kode="{{ $w->id }}" 
                         data-nama="{{ $w->nama }}"
                         data-provinsi="{{ $provinsiNama }}"
                         data-display="{{ $displayText }}">
                        <span class="option-text">{{ $displayText }}</span>
                        <!-- <span class="option-kode">{{ $w->id }}</span> -->
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    {{-- Hidden input untuk menyimpan nilai yang dipilih --}}
    <input type="hidden" name="kode_wilayah_id" id="selectedWilayahValue" value="{{ request('kode_wilayah_id') }}">
</div>
</div>
@endif

                    <div class="flex justify-between items-center mt-4">
                        <div class="flex gap-3">
                            <button id="btn-filter" class="btn-primary">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                                Filter
                            </button>
                            <button id="btn-reset" class="btn-secondary">Reset</button>
                            {{-- Tombol Export Excel - Hanya untuk Admin Pusat dan SBU Koordinator --}}
@if(auth()->user()->hasRole('admin_pusat') || auth()->user()->hasRole('sbu_koordinator'))
<button id="btn-export-excel" class="btn-success">
    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
    </svg>
    Export Excel
</button>
@endif
                        </div>
                        
                        <div id="data-count" class="text-sm text-gray-500">
                            Memuat data...
                        </div>
                    </div>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor SO/IR</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ATL Register Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Proyek</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai (Rp)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stage</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PF (%)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Collaboration</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Wilayah Proyek</th>
                                <!-- <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Activity</th> -->
                             </tr>
                        </thead>
                        <tbody id="pipeline-table-body" class="bg-white divide-y divide-gray-200">
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex justify-center items-center gap-2">
                                        <div class="loading-spinner"></div>
                                        <span>Memuat data...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div id="pagination-container" class="pagination-wrapper hidden">
                    {{-- Pagination akan diisi via AJAX --}}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
let currentPage = 1;
let isLoading = false;
let filterTimeout;

function formatProductsText(products) {
    if (!products || products.length === 0) return '-';
    return products.map(p => `${p.nama_produk} (${p.qty})`).join(', ');
}

function formatMainProductsText(products) {
    if (!products || products.length === 0) return '-';
    const mainProducts = products.filter(p => p.tipe_produk === 'main' || p.tipe_produk === 'Main');
    if (mainProducts.length === 0) return '-';
    
    let html = '<div class="space-y-1">';
    mainProducts.forEach((p, index) => {
        const totalLuas = p.total_luas || (p.qty * (p.satuan_terkecil || 0));
        html += `<div class="text-sm">
                    ${index + 1}. ${escapeHtml(p.nama_produk)} 
                    <span class="text-gray-500">(${totalLuas} m²)</span>
                 </div>`;
    });
    html += '</div>';
    return html;
}

function loadPipelines() {
    if (isLoading) return;
    isLoading = true;

    const search = document.getElementById('filter-search')?.value || '';
    const status = document.getElementById('filter-status')?.value || '';
    const collaboration = document.getElementById('filter-collaboration')?.value || '';
    const dateFrom = document.getElementById('filter-date-from')?.value || '';
    const dateTo = document.getElementById('filter-date-to')?.value || '';
    const stageFrom = document.getElementById('filter-stage-from')?.value || '';
    const stageTo = document.getElementById('filter-stage-to')?.value || '';
    const pfFrom = document.getElementById('filter-pf-from')?.value || '';
    const soStatus = document.getElementById('filter-so-status')?.value || ''; 
    const pfTo = document.getElementById('filter-pf-to')?.value || '';
    const productName = document.getElementById('filter-product')?.value || ''; // Ganti ini
        const customer = document.getElementById('filter-customer')?.value || '';
    const sbu = document.getElementById('filter-sbu')?.value || '';
    const partner = document.getElementById('filter-partner')?.value || '';
    const multiProducts = document.getElementById('selectedMultiProducts')?.value || '';
    const sumberPipeline = document.getElementById('filter-sumber-pipeline')?.value || '';
    const partnerSbu = document.getElementById('filter-partner-sbu')?.value || '';
    

    $.ajax({
        url: '{{ route("pipeline.filter") }}',
        type: 'GET',
        data: {
            search: search,
            status: status,
            collaboration: collaboration,
            date_from: dateFrom,
            date_to: dateTo,
             customer: customer,  // <-- TAMBAHKAN INI
               stage_percent_from: stageFrom,
            stage_percent_to: stageTo,
            pf_percent_from: pfFrom,
            pf_percent_to: pfTo,
             multi_product_ids: multiProducts,
            product_name: productName, // Kirim nama produk
            sbu_id: sbu,
            so_status: soStatus,
            partner_id: partner,
              sumber_pipeline: sumberPipeline,
              partner_sbu: partnerSbu, 
            page: currentPage
        },
        success: function(response) {
            renderTable(response.data);
            renderPagination(response);
            updateSummary(response);
            const from = response.from || 0;
            const to = response.to || 0;
            const total = response.total || 0;
            const dataCount = document.getElementById('data-count');
            if (dataCount) {
                dataCount.innerHTML = `Menampilkan ${from} - ${to} dari ${total} data`;
            }
            
            if (dateFrom || dateTo) {
                const dateRangeValue = document.getElementById('date-range-value');
                if (dateRangeValue) {
                    dateRangeValue.innerHTML = `${dateFrom || 'Awal'} s/d ${dateTo || 'Sekarang'}`;
                }
            } else {
                const dateRangeValue = document.getElementById('date-range-value');
                if (dateRangeValue) {
                    dateRangeValue.innerHTML = 'Semua Periode';
                }
            }
        },
        error: function(xhr) {
            console.error('Error:', xhr);
            const tbody = document.getElementById('pipeline-table-body');
            if (tbody) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="13" class="px-6 py-8 text-center text-red-500">
                            Terjadi kesalahan saat memuat data
                        </td>
                    </tr>
                `;
            }
        },
        complete: function() {
            isLoading = false;
        }
    });
}

function updateSummary(response) {
    const totalPipeline = document.getElementById('total-pipeline');
    const totalValue = document.getElementById('total-value');
    
    if (totalPipeline) totalPipeline.innerHTML = response.total || 0;
    if (totalValue) totalValue.innerHTML = 'Rp ' + Number(response.total_nilai || 0).toLocaleString('id-ID');
    
    // Update date range display
    const dateFrom = document.getElementById('filter-date-from')?.value || '';
    const dateTo = document.getElementById('filter-date-to')?.value || '';
    const dateRangeValue = document.getElementById('date-range-value');
    
    if (dateRangeValue) {
        if (dateFrom || dateTo) {
            dateRangeValue.innerHTML = `${dateFrom || 'Awal'} s/d ${dateTo || 'Sekarang'}`;
        } else {
            dateRangeValue.innerHTML = 'Semua Periode';
        }
    }
}

function loadPartnersBySbu(sbuId) {
    const partnerSelect = document.getElementById('filter-partner');
    if (!partnerSelect) return;
    
    if (!sbuId) {
        partnerSelect.innerHTML = '<option value="">-- Pilih SBU Terlebih Dahulu --</option>';
        partnerSelect.disabled = true;
        return;
    }
    
    partnerSelect.innerHTML = '<option value="">Loading...</option>';
    partnerSelect.disabled = true;
    
    $.ajax({
        url: `/admin/ajax/partners-by-sbu/${sbuId}`,
        type: 'GET',
        success: function(response) {
            partnerSelect.innerHTML = '<option value="">Semua Partner</option>';
            if (response && response.length > 0) {
                response.forEach(partner => {
                    partnerSelect.innerHTML += `<option value="${partner.id}">${partner.kode_partner?.substring(0, 5) || ''} - ${partner.nama_perusahaan}</option>`;
                });
                partnerSelect.disabled = false;
            } else {
                partnerSelect.innerHTML = '<option value="">Tidak ada partner</option>';
                partnerSelect.disabled = true;
            }
        },
        error: function() {
            partnerSelect.innerHTML = '<option value="">Gagal load partner</option>';
            partnerSelect.disabled = true;
        }
    });
}

function loadProductsForFilter() {
    const optionsContainer = document.getElementById('productSelectOptions');
    if (!optionsContainer) return;
    
    $.ajax({
           url: '/products/main-list',  // Langsung tanpa route()
        type: 'GET',
        success: function(response) {
            if (response && response.length > 0) {
                response.forEach(product => {
                    optionsContainer.innerHTML += `
                        <div class="product-select-option" data-value="${product.id}" data-name="${product.nama_produk}">
                            <span class="option-text">${escapeHtml(product.nama_produk)}</span>
                            <span class="option-kode">${product.kode_produk || ''}</span>
                        </div>
                    `;
                });
            }
            initProductDropdown();
        },
        error: function(xhr) {
            console.error('Failed to load products:', xhr);
        }
    });
}

function resetAllFilters() {
    // Filter teks dan select biasa
    const searchInput = document.getElementById('filter-search');
    const statusSelect = document.getElementById('filter-status');
    const collabSelect = document.getElementById('filter-collaboration');
    const dateFrom = document.getElementById('filter-date-from');
    const dateTo = document.getElementById('filter-date-to');
     const sumberPipelineSelect = document.getElementById('filter-sumber-pipeline');
    const productInput = document.getElementById('filter-product');
    const selectedProductValue = document.getElementById('selectedProductValue');
    const sbuSelect = document.getElementById('filter-sbu');
    const partnerSelect = document.getElementById('filter-partner');
    
    // Reset Stage Range (bukan filter-stage)
    const stageFrom = document.getElementById('filter-stage-from');
    const stageTo = document.getElementById('filter-stage-to');
    
    // Reset PF Range (bukan filter-pf)
    const pfFrom = document.getElementById('filter-pf-from');
    const pfTo = document.getElementById('filter-pf-to');
      const partnerSbuSelect = document.getElementById('filter-partner-sbu');
       const customerInput = document.getElementById('filter-customer');
        const soStatusSelect = document.getElementById('filter-so-status');
    if (soStatusSelect) soStatusSelect.value = '';
    if (customerInput) customerInput.value = '';
    
    
    // Reset nilai
    if (searchInput) searchInput.value = '';
    if (statusSelect) statusSelect.value = '';
    if (collabSelect) collabSelect.value = '';
    if (dateFrom) dateFrom.value = '';
    if (sumberPipelineSelect) sumberPipelineSelect.value = ''; 
    if (dateTo) dateTo.value = '';
    if (productInput) productInput.value = '';
    if (selectedProductValue) selectedProductValue.value = '';
    if (sbuSelect) sbuSelect.value = '';
      if (partnerSbuSelect) partnerSbuSelect.value = '';
    
    // Reset Stage Range
    if (stageFrom) stageFrom.value = '';
    if (stageTo) stageTo.value = '';
    
    // Reset PF Range
    if (pfFrom) pfFrom.value = '';
    if (pfTo) pfTo.value = '';
    
    // Reset partner select
    if (partnerSelect) {
        partnerSelect.innerHTML = '<option value="">-- Pilih SBU Terlebih Dahulu --</option>';
        partnerSelect.disabled = true;
    }
    
    // Reset wilayah custom dropdown (jika ada)
    const selectedWilayahValue = document.getElementById('selectedWilayahValue');
    const wilayahPlaceholder = document.getElementById('wilayahPlaceholder');
    if (selectedWilayahValue) selectedWilayahValue.value = '';
    if (wilayahPlaceholder) wilayahPlaceholder.innerHTML = 'Pilih Wilayah';
    
    // Hapus class selected pada option wilayah
    const wilayahOptions = document.querySelectorAll('#wilayahSelectOptions .custom-select-option');
    if (wilayahOptions) {
        wilayahOptions.forEach(opt => opt.classList.remove('selected'));
        // Tambahkan class selected ke option "Semua Wilayah"
        const firstOption = document.querySelector('#wilayahSelectOptions .custom-select-option[data-value=""]');
        if (firstOption) firstOption.classList.add('selected');
    }
    
    // Reset produk dropdown (jika pakai custom dropdown)
    const productPlaceholder = document.getElementById('productPlaceholder');
    if (productPlaceholder) productPlaceholder.innerHTML = 'Cari Produk Main...';
    
    const productOptions = document.querySelectorAll('.product-select-option');
    if (productOptions) {
        productOptions.forEach(opt => opt.classList.remove('selected'));
    }
    
    // ============ RESET MULTI-SELECT PRODUCTS ============
    // Reset array selectedProducts
    selectedProducts = [];
    
    // Uncheck semua checkbox di multi-select
    const multiCheckboxes = document.querySelectorAll('#productMultiOptions .option-checkbox');
    multiCheckboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    
    // Reset hidden input multi products
    const selectedMultiProducts = document.getElementById('selectedMultiProducts');
    if (selectedMultiProducts) selectedMultiProducts.value = '';
    
    // Reset tags container
    const tagsContainer = document.getElementById('selectedProductTags');
    if (tagsContainer) tagsContainer.innerHTML = '';
    
    // Reset placeholder multi-select
    const multiPlaceholder = document.getElementById('productMultiPlaceholder');
    if (multiPlaceholder) {
        multiPlaceholder.innerHTML = 'Pilih Produk';
        multiPlaceholder.classList.remove('has-value');
    }
    
    // Reset halaman ke 1
    currentPage = 1;
    
    // Load ulang data
    loadPipelines();
}

function renderTable(pipelines) {
    const tbody = document.getElementById('pipeline-table-body');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (!pipelines || pipelines.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="13" class="empty-state">
                    <div class="flex flex-col items-center">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="mt-2 text-sm">Tidak ada data pipeline</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    const isAdminPusat = {{ auth()->user()->hasRole('admin_pusat') ? 'true' : 'false' }};

    pipelines.forEach((item, index) => {
        const rowNumber = ((currentPage - 1) * 10) + index + 1;
        
        let statusClass = '';
        let statusLabel = '';
        switch(item.pipeline_status) {
            case 'new': statusClass = 'badge-status-new'; statusLabel = 'New'; break;
            case 'on_proses': statusClass = 'badge-status-on-proses'; statusLabel = 'On Proses'; break;
            case 'on_hold': statusClass = 'badge-status-on-hold'; statusLabel = 'On Hold'; break;
            case 'lose': statusClass = 'badge-status-on-hold'; statusLabel = 'Lose'; break;
            case 'complete': statusClass = 'badge-status-complete'; statusLabel = 'Complete'; break;
            default: statusClass = 'badge-status-new'; statusLabel = item.pipeline_status || 'New';
        }
        
        let collabClass = '';
        let collabLabel = '';
        switch(item.collaboration) {
            case 'C': collabClass = 'badge-collab-y'; collabLabel = 'Kolaborasi'; break;
            case 'N': collabClass = 'badge-collab-n'; collabLabel = 'Tidak'; break;
            case 'P': collabClass = 'badge-collab-p'; collabLabel = 'Proses'; break;
            default: collabClass = 'badge-collab-n'; collabLabel = item.collaboration || '-';
        }
        
        const hasProjectRegId = item.projectreg_id && item.projectreg_id !== null;
        const hasSlug = item.pipeline_slug && item.pipeline_slug !== null;
        
        let actionButtons = '';
        
        if (hasSlug) {
            actionButtons += `
                <a href="/pipeline/${item.pipeline_slug}" class="table-action-btn btn-view">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Show
                </a>
            `;
            
            // if (!hasProjectRegId || isAdminPusat) {
            //     actionButtons += `
            //         <a href="/pipeline/${item.pipeline_slug}/edit" class="table-action-btn btn-edit">
            //             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            //                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            //             </svg>
            //             Edit
            //         </a>
            //     `;
            // }
            
            // if (!hasProjectRegId || isAdminPusat) {
            //     actionButtons += `
            //         <form action="/pipeline/${item.pipeline_slug}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pipeline ini?')">
            //             <input type="hidden" name="_token" value="{{ csrf_token() }}">
            //             <input type="hidden" name="_method" value="DELETE">
            //             <button type="submit" class="table-action-btn btn-delete">
            //                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            //                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            //                 </svg>
            //                 Delete
            //             </button>
            //         </form>
            //     `;
            // }
        }
        
        if (actionButtons === '') {
            actionButtons = '<span class="text-gray-400 text-xs">-</span>';
        }
        
       const row = `
    <tr class="table-row-hover">
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${rowNumber}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><div class="flex space-x-2">${actionButtons}</div></td>
        <td class="px-6 py-4 whitespace-nowrap"><span class="badge-status ${statusClass}">${statusLabel}</span></td>
                <!-- 🔥 KOLOM NOMOR SO/IR 🔥 -->
<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
    ${item.doc_number ? escapeHtml(item.doc_number) : '-'}
</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(item.projectreg_code || '-')}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(item.pipeline_code || '-')}</td>
        <td class="px-6 py-4 text-sm text-gray-900">${escapeHtml(item.pipeline_name || '-')}</td>
        <td class="px-6 py-4 text-sm text-gray-900">${escapeHtml(item.customer)}</td>
        <td class="px-6 py-4 text-sm text-gray-900">${escapeHtml(item.customer_type)}</td>
        <td class="px-6 py-4 text-sm text-gray-900 whitespace-normal break-words" style="min-width: 300px; max-width: 400px;">${formatMainProductsText(item.products)}</td>
        <td class="px-6 py-4 text-sm text-gray-900">
  ${item.total_setelah_diskon ? Number(item.total_setelah_diskon).toLocaleString('id-ID') : '-'}
</td>
        <td class="px-6 py-4 text-sm text-gray-900">
  ${item.estimate_const_end ? new Date(item.estimate_const_end).toLocaleDateString('id-ID', { year: 'numeric', month: '2-digit', day: '2-digit' }).split('/').join('-') : '-'}
</td>
        
        <!-- TAMBAHKAN KOLOM STAGE -->
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
            ${item.current_stage ? 
                `<span class="badge badge-primary" style="background: ${getStageColor(item.current_stage.percent)}">
                    ${escapeHtml(item.current_stage.name)}
                </span>` : 
                '<span class="text-gray-400">-</span>'
            }
        </td>
        
        <!-- TAMBAHKAN KOLOM PF -->
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
            ${item.current_pf ? 
                `<span class="badge badge-info">
                   ${item.current_pf.percent}%
                </span>` : 
                '<span class="text-gray-400">-</span>'
            }
        </td>
        <td class="px-6 py-4 text-sm text-gray-900">
    ${item.last_activity_date ? 
        `<div>
            <div class="font-medium">${formatDateIndonesian(item.last_activity_date)}</div>
            <div class="text-xs text-gray-500">${escapeHtml(item.last_activity_type || '-')}</div>
        </div>` : 
        '<span class="text-gray-400">-</span>'
    }
</td>
        
        <td class="px-6 py-4 whitespace-nowrap"><span class="badge ${collabClass}"><span class="badge-dot"></span>${collabLabel}</span></td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(item.wilayah_nama || '-')}</td>
    </tr>
`;
        tbody.insertAdjacentHTML('beforeend', row);
    });
}

function renderPagination(response) {
    const container = document.getElementById('pagination-container');
    if (!container) return;
    
    if (!response.last_page || response.last_page <= 1) {
        container.classList.add('hidden');
        return;
    }
    
    container.classList.remove('hidden');
    
    const currentPageNum = response.current_page || 1;
    const lastPage = response.last_page || 1;
    const from = response.from || 0;
    const to = response.to || 0;
    const total = response.total || 0;
    
    let html = '<nav role="navigation" aria-label="Pagination Navigation">';
    html += '<div class="pagination-info">';
    html += `Menampilkan ${from} - ${to} dari ${total} data`;
    html += '</div>';
    html += '<div class="pagination-links">';
    
    if (currentPageNum > 1) {
        html += `<a href="javascript:void(0)" onclick="changePage(${currentPageNum - 1})">&laquo; Sebelumnya</a>`;
    } else {
        html += `<span class="disabled">&laquo; Sebelumnya</span>`;
    }
    
    for (let i = 1; i <= lastPage; i++) {
        if (i === currentPageNum) {
            html += `<span class="active">${i}</span>`;
        } else {
            html += `<a href="javascript:void(0)" onclick="changePage(${i})">${i}</a>`;
        }
    }
    
    if (currentPageNum < lastPage) {
        html += `<a href="javascript:void(0)" onclick="changePage(${currentPageNum + 1})">Selanjutnya &raquo;</a>`;
    } else {
        html += `<span class="disabled">Selanjutnya &raquo;</span>`;
    }
    
    html += '</div></nav>';
    container.innerHTML = html;
}

function changePage(page) {
    currentPage = page;
    loadPipelines();
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatDateIndonesian(dateString) {
    if (!dateString) return '-';
    let date = new Date(dateString);
    if (isNaN(date.getTime())) return '-';
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
}

// ========== MAIN DOCUMENT READY ==========
document.addEventListener('DOMContentLoaded', function() {

 loadProductsForMultiSelect();
    initMultiSelectDropdown();
    // Load data awal
    loadPipelines();
    
    // Load produk untuk filter (hanya jika elemennya ada)
    if (document.getElementById('productSelectWrapper')) {
        loadProductsForFilter();
    }
    
    // Filter buttons
    const btnFilter = document.getElementById('btn-filter');
    if (btnFilter) {
        btnFilter.addEventListener('click', function() {
            currentPage = 1;
            loadPipelines();
        });
    }
    
    const btnReset = document.getElementById('btn-reset');
    if (btnReset) {
        btnReset.addEventListener('click', resetAllFilters);
    }

    const soStatusSelect = document.getElementById('filter-so-status');
if (soStatusSelect) {
    soStatusSelect.addEventListener('change', function() {
        currentPage = 1;
        loadPipelines();
    });
}
    
    // Live filters
    const searchInput = document.getElementById('filter-search');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(function() {
                currentPage = 1;
                loadPipelines();
            }, 500);
        });
    }
    
    const statusSelect = document.getElementById('filter-status');
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            currentPage = 1;
            loadPipelines();
        });
    }
    
    const collabSelect = document.getElementById('filter-collaboration');
    if (collabSelect) {
        collabSelect.addEventListener('change', function() {
            currentPage = 1;
            loadPipelines();
        });
    }
    
    const dateFrom = document.getElementById('filter-date-from');
    const dateTo = document.getElementById('filter-date-to');
    if (dateFrom) {
        dateFrom.addEventListener('change', function() {
            currentPage = 1;
            loadPipelines();
        });
    }
    if (dateTo) {
        dateTo.addEventListener('change', function() {
            currentPage = 1;
            loadPipelines();
        });
    }

    // ============ TAMBAHKAN FILTER STAGE ============
const stageFromSelect = document.getElementById('filter-stage-from');
if (stageFromSelect) {
    stageFromSelect.addEventListener('change', function() {
        console.log('Stage from berubah ke:', this.value);
        currentPage = 1;
        loadPipelines();
    });
}

// Filter Stage Range - TO
const stageToSelect = document.getElementById('filter-stage-to');
if (stageToSelect) {
    stageToSelect.addEventListener('change', function() {
        console.log('Stage to berubah ke:', this.value);
        currentPage = 1;
        loadPipelines();
    });
}

// Filter PF Range - FROM
const pfFromSelect = document.getElementById('filter-pf-from');
if (pfFromSelect) {
    pfFromSelect.addEventListener('change', function() {
        console.log('PF from berubah ke:', this.value);
        currentPage = 1;
        loadPipelines();
    });
}

// Filter PF Range - TO
const pfToSelect = document.getElementById('filter-pf-to');
if (pfToSelect) {
    pfToSelect.addEventListener('change', function() {
        console.log('PF to berubah ke:', this.value);
        currentPage = 1;
        loadPipelines();
    });
}
    const sbuSelect = document.getElementById('filter-sbu');
    if (sbuSelect) {
        sbuSelect.addEventListener('change', function() {
            currentPage = 1;
            loadPartnersBySbu(this.value);
            loadPipelines();
        });
    }
    
    const partnerSelect = document.getElementById('filter-partner');
    if (partnerSelect) {
        partnerSelect.addEventListener('change', function() {
            currentPage = 1;
            loadPipelines();
        });
    }
    
    // Enter key on search
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                currentPage = 1;
                loadPipelines();
            }
        });
    }

      const sumberPipelineSelect = document.getElementById('filter-sumber-pipeline');
    if (sumberPipelineSelect) {
        sumberPipelineSelect.addEventListener('change', function() {
            currentPage = 1;
            loadPipelines();
        });
    }

    const partnerSbuSelect = document.getElementById('filter-partner-sbu');
if (partnerSbuSelect) {
    partnerSbuSelect.addEventListener('change', function() {
        currentPage = 1;
        loadPipelines();
    });
}
   // ========== FILTER CUSTOMER (TAMBAHKAN INI) ==========
    const customerInput = document.getElementById('filter-customer');
    if (customerInput) {
        customerInput.addEventListener('keyup', function() {
            clearTimeout(filterTimeout);
            filterTimeout = setTimeout(function() {
                currentPage = 1;
                loadPipelines();
            }, 500);
        });
    }
});

// Wilayah dropdown handler
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.getElementById('wilayahSelectWrapper');
    if (!wrapper) return;
    
    const trigger = document.getElementById('wilayahSelectTrigger');
    const dropdown = document.getElementById('wilayahSelectDropdown');
    const searchInput = document.getElementById('wilayahSearchInput');
    const optionsContainer = document.getElementById('wilayahSelectOptions');
    const placeholder = document.getElementById('wilayahPlaceholder');
    const hiddenInput = document.getElementById('selectedWilayahValue');
    
    let selectedValue = hiddenInput?.value || '';
    
    function loadSelectedValue() {
        if (selectedValue) {
            const selectedOption = document.querySelector(`.custom-select-option[data-value="${selectedValue}"]`);
            if (selectedOption && placeholder) {
                const displayText = selectedOption.querySelector('.option-text')?.textContent;
                placeholder.textContent = displayText;
                placeholder.classList.add('has-value');
                selectedOption.classList.add('selected');
            }
        }
    }
    
    function filterOptions() {
        const searchTerm = searchInput?.value.toLowerCase() || '';
        const options = document.querySelectorAll('.custom-select-option');
        options.forEach(option => {
            const text = option.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
            }
        });
    }
    
    function selectOption(option) {
        document.querySelectorAll('.custom-select-option').forEach(opt => {
            opt.classList.remove('selected');
        });
        
        const value = option.dataset.value;
        const displayText = option.querySelector('.option-text')?.textContent;
        
        if (placeholder) {
            placeholder.textContent = displayText;
            placeholder.classList.add('has-value');
        }
        if (hiddenInput) hiddenInput.value = value || '';
        option.classList.add('selected');
        
        if (dropdown) dropdown.classList.remove('show');
        if (trigger) trigger.classList.remove('active');
        
        const changeEvent = new Event('change', { bubbles: true });
        if (hiddenInput) hiddenInput.dispatchEvent(changeEvent);
        
        currentPage = 1;
        loadPipelines();
    }
    
    function toggleDropdown() {
        if (!dropdown || !trigger) return;
        dropdown.classList.toggle('show');
        trigger.classList.toggle('active');
        if (dropdown.classList.contains('show') && searchInput) {
            searchInput.value = '';
            filterOptions();
            searchInput.focus();
        }
    }
    
    if (trigger) {
        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleDropdown();
        });
    }
    
    if (optionsContainer) {
        optionsContainer.addEventListener('click', function(e) {
            const option = e.target.closest('.custom-select-option');
            if (option) {
                e.stopPropagation();
                selectOption(option);
            }
        });
    }
    
    if (searchInput) {
        searchInput.addEventListener('input', filterOptions);
    }
    
    document.addEventListener('click', function(e) {
        if (wrapper && !wrapper.contains(e.target)) {
            if (dropdown) dropdown.classList.remove('show');
            if (trigger) trigger.classList.remove('active');
        }
    });
    
    loadSelectedValue();
    
    if (hiddenInput) {
        hiddenInput.addEventListener('change', function() {
            // auto submit if needed
        });
    }
});
document.addEventListener('DOMContentLoaded', function() {
    const productSearchInput = document.getElementById('filter-product');
    if (productSearchInput) {
        productSearchInput.addEventListener('keyup', function() {
            clearTimeout(productTimeout);
            productTimeout = setTimeout(function() {
                currentPage = 1;
                loadPipelines();
            }, 500);
        });
    }
});

let productTimeout;

// Function untuk menentukan warna berdasarkan persentase stage
function getStageColor(percent) {
               // abu untuk low progress
}
let selectedProducts = [];

// Load produk untuk multi-select
function loadProductsForMultiSelect() {
    const optionsContainer = document.getElementById('productMultiOptions');
    if (!optionsContainer) return;
    
    fetch('/products/main-list')
        .then(response => response.json())
        .then(products => {
            optionsContainer.innerHTML = '';
            products.forEach(product => {
                optionsContainer.innerHTML += `
                    <div class="multi-select-option" data-value="${product.id}" data-name="${product.nama_produk}">
                        <input type="checkbox" class="option-checkbox" value="${product.id}" id="prod_${product.id}">
                        <label for="prod_${product.id}">${escapeHtml(product.nama_produk)}</label>
                    </div>
                `;
            });
            attachMultiSelectEvents();
        })
        .catch(error => console.error('Error:', error));
}

// Attach event untuk multi-select
function attachMultiSelectEvents() {
    document.querySelectorAll('#productMultiOptions .option-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function(e) {
            e.stopPropagation();
            const option = this.closest('.multi-select-option');
            const productId = this.value;
            const productName = option.querySelector('label').textContent;
            
            if (this.checked) {
                if (!selectedProducts.find(p => p.id == productId)) {
                    selectedProducts.push({ id: productId, name: productName });
                }
            } else {
                selectedProducts = selectedProducts.filter(p => p.id != productId);
            }
            updateMultiSelectDisplay();
            
            // ============ LANGSUNG FILTER REALTIME ============
            currentPage = 1;
            loadPipelines();
        });
    });
}

// Update tampilan multi-select
function updateMultiSelectDisplay() {
    const placeholder = document.getElementById('productMultiPlaceholder');
    const tagsContainer = document.getElementById('selectedProductTags');
    const hiddenInput = document.getElementById('selectedMultiProducts');
    
    if (selectedProducts.length === 0) {
        placeholder.innerHTML = 'Pilih Produk';
        placeholder.classList.remove('has-value');
        tagsContainer.innerHTML = '';
        hiddenInput.value = '';
    } else {
        placeholder.innerHTML = `${selectedProducts.length} produk dipilih`;
        placeholder.classList.add('has-value');
        hiddenInput.value = selectedProducts.map(p => p.id).join(',');
        
        tagsContainer.innerHTML = selectedProducts.map(p => `
            <span class="selected-tag">
                ${p.name}
                <span class="remove-tag" data-id="${p.id}">&times;</span>
            </span>
        `).join('');
        
        document.querySelectorAll('.remove-tag').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const id = this.dataset.id;
                selectedProducts = selectedProducts.filter(p => p.id != id);
                const checkbox = document.querySelector(`#productMultiOptions input[value="${id}"]`);
                if (checkbox) checkbox.checked = false;
                updateMultiSelectDisplay();
            });
        });
    }
}

// Inisialisasi dropdown multi-select
function initMultiSelectDropdown() {
    const trigger = document.getElementById('productMultiTrigger');
    const dropdown = document.getElementById('productMultiDropdown');
    const searchInput = document.getElementById('productMultiSearch');
    
    if (!trigger) return;
    
    trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdown.classList.toggle('show');
        trigger.classList.toggle('active');
        if (dropdown.classList.contains('show')) {
            setTimeout(() => searchInput?.focus(), 100);
        }
    });
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const term = this.value.toLowerCase();
            document.querySelectorAll('#productMultiOptions .multi-select-option').forEach(opt => {
                const text = opt.textContent.toLowerCase();
                opt.style.display = text.includes(term) ? '' : 'none';
            });
        });
    }
    
    document.addEventListener('click', function(e) {
        if (!document.getElementById('productMultiWrapper')?.contains(e.target)) {
            dropdown.classList.remove('show');
            trigger.classList.remove('active');
        }
    });
}
</script>
<script>
// Event handler untuk tombol export
document.getElementById('btn-export-excel').addEventListener('click', function() {
    // Kumpulkan semua filter yang sedang aktif
    const filters = {
        search: document.getElementById('filter-search')?.value || '',
        status: document.getElementById('filter-status')?.value || '',
        collaboration: document.getElementById('filter-collaboration')?.value || '',
        product_name: document.getElementById('filter-product')?.value || '',
        product_main: document.getElementById('selectedProductValue')?.value || '',
        multi_products: document.getElementById('selectedMultiProducts')?.value || '',
        stage_from: document.getElementById('filter-stage-from')?.value || '',
         customer: document.getElementById('filter-customer')?.value || '',
        stage_to: document.getElementById('filter-stage-to')?.value || '',
        pf_from: document.getElementById('filter-pf-from')?.value || '',
        pf_to: document.getElementById('filter-pf-to')?.value || '',
        date_from: document.getElementById('filter-date-from')?.value || '',
        date_to: document.getElementById('filter-date-to')?.value || '',
         sumber_pipeline: document.getElementById('filter-sumber-pipeline')?.value || '',
         so_status: document.getElementById('filter-so-status')?.value || '', 
    };
     // Filter untuk user SBU
    @if(auth()->user()->hasRole('sbu_koordinator'))
        filters.partner_sbu = document.getElementById('filter-partner-sbu')?.value || '';
    @endif
    // Filter khusus admin pusat
    @if(auth()->user()->hasRole('admin_pusat'))
        filters.sbu = document.getElementById('filter-sbu')?.value || '';
        filters.partner = document.getElementById('filter-partner')?.value || '';
        filters.kode_wilayah_id = document.getElementById('selectedWilayahValue')?.value || '';
    @endif
    
    // Buat query string dari filters
    const queryParams = new URLSearchParams(filters).toString();
    
    // Redirect ke route export dengan membawa parameter filter
    window.location.href = "{{ route('pipeline.export-excel') }}?" + queryParams;
});
</script>
    @endpush
</x-app-layout>