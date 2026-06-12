<x-app-layout>
   <x-slot name="header">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-fuchsia-500 to-purple-600 flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-gray-800 leading-tight">
                    Daftar Proyek
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">
                    Kelola dan pantau seluruh proyek
                </p>
            </div>
        </div>
    </div>
</x-slot>
    <style>
/* Modern Multi-Select Styles */
.custom-multiselect {
    position: relative;
    width: 100%;
}

.custom-multiselect .selected-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    padding: 8px 12px;
    min-height: 48px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    background: white;
    cursor: pointer;
    transition: all 0.2s;
}

.custom-multiselect .selected-tags:hover {
    border-color: #cbd5e1;
}

.custom-multiselect .selected-tags.active {
    border-color: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.custom-multiselect .tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.custom-multiselect .tag-remove {
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    opacity: 0.7;
    transition: opacity 0.2s;
}

.custom-multiselect .tag-remove:hover {
    opacity: 1;
}

.custom-multiselect .placeholder {
    color: #94a3b8;
    font-size: 13px;
}

.custom-multiselect .arrow {
    margin-left: auto;
    color: #94a3b8;
    transition: transform 0.2s;
}

.custom-multiselect .arrow.open {
    transform: rotate(180deg);
}

.custom-multiselect-dropdown {
    position: absolute;
    top: calc(100% + 5px);
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    z-index: 50;
    display: none;
    max-height: 300px;
    overflow: hidden;
}

.custom-multiselect-dropdown.show {
    display: block;
}

.custom-multiselect-search {
    padding: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.custom-multiselect-search input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13px;
    outline: none;
}

.custom-multiselect-search input:focus {
    border-color: #10b981;
    box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.1);
}

.custom-multiselect-options {
    max-height: 240px;
    overflow-y: auto;
}

.custom-multiselect-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    cursor: pointer;
    transition: background 0.15s;
    border-bottom: 1px solid #f1f5f9;
}

.custom-multiselect-option:hover {
    background: #f8fafc;
}

.custom-multiselect-option.selected {
    background: #ecfdf5;
}

.custom-multiselect-option input[type="checkbox"] {
    width: 16px;
    height: 16px;
    cursor: pointer;
    accent-color: #10b981;
}

.custom-multiselect-option .option-info {
    flex: 1;
}

.custom-multiselect-option .option-name {
    font-size: 13px;
    font-weight: 500;
    color: #1e293b;
}

.custom-multiselect-option .option-company {
    font-size: 11px;
    color: #64748b;
}

.custom-multiselect-option .badge {
    font-size: 10px;
    padding: 2px 6px;
    background: #d1fae5;
    color: #065f46;
    border-radius: 20px;
}
</style>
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
       class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-fuchsia-500 to-purple-600 hover:from-fuchsia-600 hover:to-purple-700 text-white text-sm font-medium rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Pipeline Baru
    </a>
       {{-- Tombol Request Project Register --}}
            <button type="button" 
                    onclick="openRequestModal()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-rose-500 to-pink-600 hover:from-rose-600 hover:to-pink-700 text-white text-sm font-medium rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Request Kollaborasi
            </button>
</div>
@endif
 <div class="flex items-center gap-2">
         
</div>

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
                         {{-- DROPDOWN PER_PAGE --}}
        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-600">Tampilkan</label>
            <select id="perPageSelect" class="so-input w-24">
                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
            </select>
        </div>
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

   {{-- Modal Request Project Register --}}
<div id="requestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-xl bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-4">
            <h3 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Request Kollaborasi
            </h3>
            <button onclick="closeRequestModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="requestForm" method="POST" action="{{ route('projectreg.request.store') }}">
            @csrf
            
            {{-- Data Proyek --}}
            <div class="border-b pb-3 mb-4">
                <h4 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Data Proyek
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Nama Proyek --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Proyek <span class="text-red-500">*</span></label>
                        <input type="text" name="projectreg_name" id="projectreg_name" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500"
                               placeholder="Masukkan nama proyek">
                    </div>

                    {{-- Wilayah --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Wilayah</label>
                        <select name="kode_wilayah_id" id="kode_wilayah_id" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">Pilih Wilayah</option>
                            @foreach($wilayah as $w)
                                <option value="{{ $w->id }}">{{ $w->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sumber Informasi Proyek --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Sumber Informasi Proyek</label>
                        <select name="projectreg_type" id="projectreg_type" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">Pilih Sumber</option>
                            <option value="BCI">BCI Asia</option>
                            <option value="LPSE">LPSE</option>
                            <option value="Website">Website</option>
                            <option value="Sosmed">Sosial Media</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    {{-- Alamat Proyek --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Proyek</label>
                        <textarea name="alamat_proyek" id="alamat_proyek" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500"
                                  placeholder="Masukkan alamat proyek"></textarea>
                    </div>

                    {{-- Luas Proyek --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Luas Proyek (m²)</label>
                        <input type="number" name="luas_proyek" id="luas_proyek" step="0.01"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500"
                               placeholder="0">
                    </div>

                    {{-- Estimasi Nilai --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Estimasi Nilai (Rp)</label>
                        <input type="text" name="estimate_value" id="estimate_value" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 currency"
                               placeholder="0">
                    </div>

                    {{-- Estimasi Mulai Konstruksi --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Estimasi Mulai Konstruksi</label>
                        <input type="date" name="estimate_const_start" id="estimate_const_start"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    {{-- Estimasi Selesai Konstruksi --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Estimasi Selesai Konstruksi</label>
                        <input type="date" name="estimate_const_end" id="estimate_const_end"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>
            </div>

          {{-- Stakeholder / SH --}}
<div class="border-b pb-3 mb-4">
    <h4 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        Data Stakeholder / SH
    </h4>
    
    {{-- Pilih dari Customer Partner (Multi-Select Modern) --}}
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        👥 Pilih Customer sebagai Stakeholder
    </label>
    
    <div class="custom-multiselect" id="customMultiselect">
        <div class="selected-tags" id="selectedTags">
            <span class="placeholder" id="placeholderText">Pilih customer...</span>
            <svg class="arrow w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
        
        <div class="custom-multiselect-dropdown" id="multiselectDropdown">
            <div class="custom-multiselect-search">
                <input type="text" id="searchCustomer" placeholder="Cari customer...">
            </div>
            <div class="custom-multiselect-options" id="multiselectOptions">
                @foreach($customers as $customer)
    @php
        $customerType = $customer->customerType->kelompok ?? 'other';
        $badgeColor = match(strtolower($customerType)) {
            'owner' => 'bg-blue-100 text-blue-700',
            'arsitek' => 'bg-purple-100 text-purple-700',
            'kontraktor' => 'bg-emerald-100 text-emerald-700',
            'supplier' => 'bg-amber-100 text-amber-700',
            'konsultan' => 'bg-indigo-100 text-indigo-700',
            default => 'bg-gray-100 text-gray-700'
        };
    @endphp
                    <div class="custom-multiselect-option" data-id="{{ $customer->id }}"
                         data-name="{{ $customer->customer_name }}"
                         data-company="{{ $customer->company_name }}"
                         data-email="{{ $customer->email }}"
                         data-alamat="{{ $customer->alamat }}">
                        <input type="checkbox" value="{{ $customer->id }}" class="customer-checkbox">
                        <div class="option-info">
                            <div class="option-name">{{ $customer->customer_name }}</div>
                            <div class="option-company">{{ $customer->company_name }}</div>
                        </div>
                         <span class="badge {{ $badgeColor }}">{{ ucfirst($customerType) }}</span> 
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    {{-- Hidden inputs untuk menyimpan customer yang dipilih --}}
    <div id="selectedCustomersContainer"></div>
    
    <p class="text-xs text-gray-400 mt-2 flex items-center gap-1">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Pilih satu atau lebih customer sebagai stakeholder proyek
    </p>
</div>
    
    {{-- Atau tambah manual stakeholder baru (opsional) --}}
    <details class="mt-3">
        <summary class="text-sm text-emerald-600 cursor-pointer hover:text-emerald-700">
            + Tambah Stakeholder Manual (jika tidak ada di daftar)
        </summary>
        <div class="mt-3 pt-3 border-t">
            <div id="stakeholders-container"></div>
            
            <div class="flex flex-wrap gap-2 mt-2">
                <button type="button" onclick="addStakeholder('owner')"
                        class="inline-flex items-center gap-1 px-3 py-1.5 text-sm bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg transition">
                    + Tambah Owner
                </button>
                <button type="button" onclick="addStakeholder('arsitek')"
                        class="inline-flex items-center gap-1 px-3 py-1.5 text-sm bg-purple-50 hover:bg-purple-100 text-purple-700 rounded-lg transition">
                    + Tambah Arsitek
                </button>
                <button type="button" onclick="addStakeholder('kontraktor')"
                        class="inline-flex items-center gap-1 px-3 py-1.5 text-sm bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg transition">
                    + Tambah Kontraktor
                </button>
            </div>
        </div>
    </details>
</div>
    
    {{-- Container untuk stakeholder dinamis --}}
    <div id="stakeholders-container">
        {{-- Template untuk stakeholder baru --}}
        <div id="stakeholder-template" class="hidden stakeholder-item mb-4 p-3 rounded-lg border">
            <div class="flex justify-between items-center mb-2">
                <div class="flex items-center gap-2">
                    <span class="stakeholder-icon w-5 h-5"></span>
                    <h5 class="stakeholder-title font-semibold"></h5>
                </div>
                <button type="button" onclick="removeStakeholder(this)" 
                        class="text-gray-400 hover:text-red-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nama Perusahaan</label>
                    <input type="text" name="stakeholders[__INDEX__][nama_perusahaan]" 
                           class="stakeholder-nama w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                           placeholder="Nama perusahaan">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                    <input type="email" name="stakeholders[__INDEX__][email]" 
                           class="stakeholder-email w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                           placeholder="email@perusahaan.com">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Alamat</label>
                    <textarea name="stakeholders[__INDEX__][alamat]" rows="1"
                              class="stakeholder-alamat w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                              placeholder="Alamat perusahaan"></textarea>
                </div>
            </div>
        </div>
    </div>
    
   

            {{-- Catatan --}}
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan (opsional)</label>
                <textarea name="notes" id="notes" rows="2"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500"
                          placeholder="Tambahkan catatan untuk admin..."></textarea>
            </div>

            <div class="border-t pt-4 mt-2 flex justify-end gap-3">
                <button type="button" onclick="closeRequestModal()"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white rounded-lg transition shadow-sm">
                    Kirim Request
                </button>
            </div>
        </form>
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
      const perPage = document.getElementById('perPageSelect')?.value || 10;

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

    const perPageSelect = document.getElementById('perPageSelect');
if (perPageSelect) {
    perPageSelect.addEventListener('change', function() {
        currentPage = 1;
        loadPipelines();
    });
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
<script>
// Modal Request
function openRequestModal() {
    document.getElementById('requestModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeRequestModal() {
    document.getElementById('requestModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Tutup modal dengan ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('requestModal');
        if (modal && !modal.classList.contains('hidden')) {
            closeRequestModal();
        }
    }
});

// Tutup modal klik di luar area
document.getElementById('requestModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeRequestModal();
});

// Format Rupiah otomatis
document.querySelectorAll('.currency').forEach(input => {
    input.addEventListener('input', function(e) {
        let value = this.value.replace(/[^0-9]/g, '');
        if (value) {
            this.value = new Intl.NumberFormat('id-ID').format(value);
        }
    });
    
    input.addEventListener('blur', function(e) {
        if (this.value === '') return;
        let value = this.value.replace(/[^0-9]/g, '');
        if (value) {
            this.value = new Intl.NumberFormat('id-ID').format(value);
        }
    });
});

// Submit form via AJAX (optional)
document.getElementById('requestForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Berhasil!', data.message, 'success');
            closeRequestModal();
            this.reset();
        } else {
            Swal.fire('Gagal!', data.message, 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error!', 'Terjadi kesalahan', 'error');
    });
});
let stakeholderCount = 0;

function addStakeholder(type) {
    const container = document.getElementById('stakeholders-container');
    const index = stakeholderCount++;
    
    let bgColorClass1, bgColorClass2, borderClass, icon, title;
    if (type === 'owner') {
        bgColorClass1 = 'bg-blue-50';
        bgColorClass2 = 'hover:bg-blue-100';
        borderClass = 'border-blue-200';
        icon = '👤';
        title = 'Owner';
    } else if (type === 'arsitek') {
        bgColorClass1 = 'bg-purple-50';
        bgColorClass2 = 'hover:bg-purple-100';
        borderClass = 'border-purple-200';
        icon = '📐';
        title = 'Arsitek';
    } else {
        bgColorClass1 = 'bg-emerald-50';
        bgColorClass2 = 'hover:bg-emerald-100';
        borderClass = 'border-emerald-200';
        icon = '🔨';
        title = 'Kontraktor';
    }
    
    const html = `
        <div class="stakeholder-item ${bgColorClass1} ${bgColorClass2} p-3 rounded-lg border ${borderClass} relative">
            <button type="button" onclick="this.parentElement.remove()" 
                    class="absolute top-2 right-2 text-gray-400 hover:text-red-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <div class="flex items-center gap-2 mb-2">
                <span class="text-lg">${icon}</span>
                <h5 class="font-semibold text-gray-800">${title}</h5>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <input type="hidden" name="stakeholders[${index}][type]" value="${type}">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nama Perusahaan</label>
                    <input type="text" name="stakeholders[${index}][nama_perusahaan]" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                           placeholder="Nama perusahaan">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                    <input type="email" name="stakeholders[${index}][email]" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                           placeholder="email@perusahaan.com">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Alamat</label>
                    <textarea name="stakeholders[${index}][alamat]" rows="1"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                              placeholder="Alamat perusahaan"></textarea>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
}

function removeStakeholder(button) {
    button.closest('.stakeholder-item').remove();
}
</script>
<script>
// Multi-Select Customer
const multiselect = document.getElementById('customMultiselect');
const selectedTags = document.getElementById('selectedTags');
const dropdown = document.getElementById('multiselectDropdown');
const searchInput = document.getElementById('searchCustomer');
const optionsContainer = document.getElementById('multiselectOptions');
const selectedContainer = document.getElementById('selectedCustomersContainer');
let selectedCustomers = [];

// Toggle dropdown
selectedTags.addEventListener('click', function(e) {
    e.stopPropagation();
    dropdown.classList.toggle('show');
    selectedTags.classList.toggle('active');
    document.querySelector('.arrow').classList.toggle('open');
    if (dropdown.classList.contains('show')) {
        searchInput.focus();
    }
});

// Update selected tags display
function updateSelectedTags() {
    const tagsContainer = selectedTags;
    const placeholder = document.getElementById('placeholderText');
    
    // Clear existing tags (keep placeholder and arrow)
    const existingTags = tagsContainer.querySelectorAll('.tag');
    existingTags.forEach(tag => tag.remove());
    
    if (selectedCustomers.length > 0) {
        placeholder.style.display = 'none';
        
        selectedCustomers.forEach(customer => {
            const tag = document.createElement('span');
            tag.className = 'tag';
             const typeLabel = customer.type ? ` (${customer.type})` : '';
        tag.innerHTML = `
            ${customer.name}${typeLabel}
            <span class="tag-remove" data-id="${customer.id}">&times;</span>
        `;
            tagsContainer.insertBefore(tag, tagsContainer.querySelector('.arrow'));
        });
    } else {
        placeholder.style.display = 'inline';
    }
    
    // Update hidden inputs
    selectedContainer.innerHTML = '';
    selectedCustomers.forEach(customer => {
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'stakeholder_customers[]';
        hidden.value = customer.id;
        selectedContainer.appendChild(hidden);
    });
}

// Add customer
function addCustomer(customerId, customerName, companyName, email, alamat) {
    if (!selectedCustomers.find(c => c.id === customerId)) {
        selectedCustomers.push({
            id: customerId,
            name: customerName,
            company: companyName,
            email: email,
            alamat: alamat,
              type: type 
        });
        updateSelectedTags();
    }
}

// Remove customer
function removeCustomer(customerId) {
    selectedCustomers = selectedCustomers.filter(c => c.id !== customerId);
    updateSelectedTags();
    
    // Uncheck checkbox
    const checkbox = document.querySelector(`.customer-checkbox[value="${customerId}"]`);
    if (checkbox) checkbox.checked = false;
}

// Event delegation for remove buttons
selectedTags.addEventListener('click', function(e) {
    if (e.target.classList.contains('tag-remove')) {
        e.stopPropagation();
        const id = parseInt(e.target.dataset.id);
        removeCustomer(id);
    }
});

// Handle option click
optionsContainer.addEventListener('click', function(e) {
    const option = e.target.closest('.custom-multiselect-option');
    if (option) {
        const checkbox = option.querySelector('.customer-checkbox');
        const id = parseInt(checkbox.value);
        const name = option.dataset.name;
        const company = option.dataset.company;
        const email = option.dataset.email;
        const alamat = option.dataset.alamat;
        const type = option.dataset.type;
        
        if (checkbox.checked) {
            checkbox.checked = false;
            removeCustomer(id);
        } else {
            checkbox.checked = true;
            addCustomer(id, name, company, email, alamat,type);
        }
        
        option.classList.toggle('selected', checkbox.checked);
    }
});

// Search filter
searchInput.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const options = optionsContainer.querySelectorAll('.custom-multiselect-option');
    
    options.forEach(option => {
        const name = option.dataset.name?.toLowerCase() || '';
        const company = option.dataset.company?.toLowerCase() || '';
        if (searchTerm === '' || name.includes(searchTerm) || company.includes(searchTerm)) {
            option.style.display = 'flex';
        } else {
            option.style.display = 'none';
        }
    });
});

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!multiselect.contains(e.target)) {
        dropdown.classList.remove('show');
        selectedTags.classList.remove('active');
        document.querySelector('.arrow').classList.remove('open');
    }
});

// Initial load: if there are selected customers from old form
@if(old('stakeholder_customers'))
    @foreach(old('stakeholder_customers') as $oldId)
        @php
            $oldCustomer = $customers->firstWhere('id', $oldId);
        @endphp
        @if($oldCustomer)
            addCustomer({{ $oldCustomer->id }}, '{{ $oldCustomer->customer_name }}', '{{ $oldCustomer->company_name }}', '{{ $oldCustomer->email }}', '{{ $oldCustomer->alamat }}');
            document.querySelector(`.customer-checkbox[value="{{ $oldCustomer->id }}"]`).checked = true;
        @endif
    @endforeach
@endif
</script>
    @endpush
</x-app-layout>