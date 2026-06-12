<x-app-layout>
<x-slot name="header">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-md">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h2 class="font-bold text-xl text-gray-800">
                {{ isset($project) ? 'Edit Project Register' : 'Tambah Project Register' }}
            </h2>
            <p class="text-sm text-gray-500">Lengkapi data project register dengan benar</p>
        </div>
    </div>
</x-slot>
    <style>
        #addCustomerForm .form-control.error,
#addCustomerForm .form-select.error {
    border-color: #ef4444 !important;
    background-color: #fef2f2 !important;
}

#addCustomerForm .form-control.error:focus,
#addCustomerForm .form-select.error:focus {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
}

/* Styling untuk pesan error inline (opsional) */
.field-error-message {
    font-size: 11px;
    color: #ef4444;
    margin-top: 4px;
    display: block;
}
    /* Custom Multi Select Styles */
    .custom-multi-select-wrapper {
        position: relative;
        user-select: none;
        width: 100%;
    }
    
    .custom-multi-select-trigger {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-height: 40px;
        padding: 0.375rem 0.75rem;
        background-color: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
        font-size: 13.5px;
    }
    
    .custom-multi-select-trigger:hover {
        border-color: #9ca3af;
    }
    
    .custom-multi-select-trigger.active {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
    
    .selected-items-container {
        flex: 1;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    
    .placeholder-text {
        color: #94a3b8;
        font-size: 13.5px;
    }
    
    .selected-item-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 8px;
        background-color: #e0f2fe;
        color: #0369a1;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .selected-item-badge .remove-item {
        cursor: pointer;
        font-size: 14px;
        font-weight: bold;
        margin-left: 4px;
        color: #0369a1;
    }
    
    .selected-item-badge .remove-item:hover {
        color: #dc2626;
    }
    
    .multi-arrow {
        transition: transform 0.2s ease;
        font-size: 12px;
        color: #6b7280;
        margin-left: 8px;
    }
    
    .custom-multi-select-trigger.active .multi-arrow {
        transform: rotate(180deg);
    }
    
    /* Options Panel */
    .custom-multi-options {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background-color: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        max-height: 300px;
        overflow: hidden;
        display: none;
        z-index: 50;
    }
    
    .custom-multi-options.open {
        display: block;
    }
    
    /* Search Input */
    .multi-options-search {
        padding: 0.5rem;
        border-bottom: 1px solid #e2e8f0;
        position: sticky;
        top: 0;
        background-color: #fff;
    }
    
    /* Options List */
    .multi-options-list {
        max-height: 240px;
        overflow-y: auto;
    }
    
    .multi-option-item {
        padding: 0.5rem 0.75rem;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: background-color 0.15s ease;
        font-size: 13.5px;
        color: #1e293b;
    }
    
    .multi-option-item:hover {
        background-color: #f8fafc;
    }
    
    .multi-option-item input[type="checkbox"] {
        width: 16px;
        height: 16px;
        cursor: pointer;
        margin: 0;
    }
    
    .multi-option-item label {
        flex: 1;
        cursor: pointer;
        margin: 0;
        font-weight: normal;
        color: #1e293b;
    }
    
    .multi-option-item.hidden {
        display: none;
    }
</style>
    <style>
    /* Reset dan styling */
    .wilayah-container {
        margin-bottom: 1rem;
    }
    
    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #374151;
    }
    
    .text-red-500 {
        color: #ef4444;
    }
    
    /* Custom Select Styles */
    .custom-select-wrapper {
        position: relative;
        user-select: none;
        width: 100%;
    }
    
    .custom-select-trigger {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0.75rem;
        background-color: #fff;
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: all 0.15s ease;
        font-size: 0.875rem;
        min-height: 38px;
    }
    
    .custom-select-trigger:hover {
        border-color: #9ca3af;
    }
    
    .custom-select-trigger.active {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .selected-text {
        color: #111827;
    }
    
    .arrow {
        transition: transform 0.2s ease;
        font-size: 12px;
        color: #6b7280;
    }
    
    .custom-select-trigger.active .arrow {
        transform: rotate(180deg);
    }
    
    /* Options Panel */
    .custom-options {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background-color: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        max-height: 300px;
        overflow: hidden;
        display: none;
        z-index: 50;
    }
    
    .custom-options.open {
        display: block;
    }
    
    /* Search Input */
    .options-search {
        padding: 0.5rem;
        border-bottom: 1px solid #e5e7eb;
        position: sticky;
        top: 0;
        background-color: #fff;
    }
    
    .search-input {
        width: 100%;
        padding: 0.375rem 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.25rem;
        font-size: 0.875rem;
        outline: none;
        transition: border-color 0.15s ease;
    }
    
    .search-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
    }
    
    /* Options List */
    .options-list {
        max-height: 240px;
        overflow-y: auto;
    }
    
    .option-group {
        border-bottom: 1px solid #f3f4f6;
    }
    
  .option-group-label {
    padding: 8px 12px;
    background-color: #f8fafc;
    font-weight: 600;
    font-size: 12px;
    color: #475569;
    border-bottom: 1px solid #e2e8f0;
    margin-top: 4px;
    cursor: default;
    pointer-events: none;
}
    
    .option-item {
        padding: 0.5rem 0.75rem 0.5rem 1.5rem;
        cursor: pointer;
        transition: background-color 0.15s ease;
        font-size: 0.875rem;
        color: #374151;
    }
    
    /* Opsi provinsi diberi gaya sedikit berbeda */
    /* .option-item[data-type="provinsi"] {
        font-weight: 600;
        background-color: #fefce8;
        border-left: 3px solid #eab308;
    }
    
    .option-item[data-type="provinsi"]:hover {
        background-color: #fef9c3;
    } */
    
    .option-item:hover {
        background-color: #f3f4f6;
    }
    
    .option-item.selected {
        background-color: #eff6ff;
        color: #1d4ed8;
        font-weight: 500;
    }
    
    .option-item.hidden {
        display: none;
    }
    
    /* Error State */
    .error-border {
        border-color: #ef4444 !important;
    }
    
    .invalid-feedback {
        margin-top: 0.25rem;
        font-size: 0.75rem;
        color: #ef4444;
    }
</style>
<style>
    .stakeholder-text {
    display: inline-block;
    padding: 0.25rem 0;
    font-size: 0.7rem;
    color: #1e293b;
    line-height: 1.5;
}

.btn-remove-item {
    background: none;
    border: none;
    color: #ef4444;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 0.25rem;
    transition: all 0.2s;
}

.btn-remove-item:hover {
    background-color: #fef2f2;
    color: #dc2626;
}

.btn-remove-item svg {
    width: 1rem;
    height: 1rem;
}

/* Table styling */
.items-table {
    width: 100%;
    border-collapse: collapse;
}

.items-table th {
    background-color: #f8fafc;
    padding: 0.75rem;
    text-align: left;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    color: #475569;
    border-bottom: 2px solid #e2e8f0;
}

.items-table td {
    padding: 0.75rem;
    border-bottom: 1px solid #e2e8f0;
    vertical-align: middle;
}

.items-table tbody tr:hover {
    background-color: #f8fafc;
}

.text-center {
    text-align: center;
}
    #kode-wilayah-select optgroup {
        font-weight: 600;
        background-color: #f8fafc;
        padding: 8px 0;
        font-size: 14px;
        color: #1e40af;
    }
    
    #kode-wilayah-select option {
        padding: 8px 12px 8px 24px;
        font-size: 13px;
    }
    
    #kode-wilayah-select option:hover {
        background-color: #e0f2fe;
    }
    
    #kode-wilayah-select option:checked {
        background-color: #3b82f6;
        color: white;
    }
</style>
                   

    <style>
        
        .form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
        }
        
        .form-section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .form-section-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .form-section-title {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .form-section-subtitle {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 1px;
        }
        
        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 4px;
            display: block;
        }
        
        .form-control {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13.5px;
            color: #1e293b;
            background: #fff;
            transition: all 0.15s;
            outline: none;
        }
        
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }
        
        .form-control.error {
            border-color: #dc2626;
        }
        
        .form-textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13.5px;
            color: #1e293b;
            background: #fff;
            transition: all 0.15s;
            outline: none;
            min-height: 80px;
        }
        
        .form-textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }
        
        .form-select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13.5px;
            color: #1e293b;
            background: #fff;
            transition: all 0.15s;
            outline: none;
            cursor: pointer;
        }
        
        .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        .items-table th {
            padding: 10px 12px;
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
            padding: 8px 12px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        
        .items-table tfoot td {
            padding: 12px;
            border-top: 2px solid #e2e8f0;
            font-weight: 600;
        }
        
        .btn-add-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: #f8fafc;
            border: 1.5px dashed #cbd5e1;
            border-radius: 8px;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }
        
        .btn-add-item:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }
        
        .btn-remove-item {
            color: #dc2626;
            background: #fef2f2;
            border: none;
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.15s;
        }
        
        .btn-remove-item:hover {
            background: #fee2e2;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        
        .info-row {
            display: flex;
            flex-direction: column;
        }
        
        .text-right {
            text-align: right;
        }

        /* ===== MODAL STYLES ===== */
        .so-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }
        
        .so-modal-overlay.is-open {
            display: flex;
        }
        
        .so-modal-box {
            background: white;
            border-radius: 16px;
            width: 100%;
            max-width: 1000px;
            max-height: 85vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: modalSlideIn 0.3s ease;
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .so-modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
            border-radius: 16px 16px 0 0;
        }
        
        .so-modal-header h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }
        
        .so-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid #e2e8f0;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .so-modal-close:hover {
            background: #f1f5f9;
            color: #1e293b;
        }
        
        .so-modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 0;
        }
        
        .so-modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 0 0 16px 16px;
            display: flex;
            justify-content: flex-end;
        }
        
        /* Search and Filter Section */
        .modal-search-section {
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            background: white;
        }
        
        .modal-search-wrapper {
            position: relative;
            flex: 2;
        }
        
        .modal-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }
        
        .modal-search-input {
            width: 100%;
            height: 42px;
            padding: 0 16px 0 42px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            color: #1e293b;
            background: #fff;
            transition: all 0.2s;
            outline: none;
        }
        
        .modal-search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .modal-filter-select {
            width: 180px;
            height: 42px;
            padding: 0 32px 0 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            color: #1e293b;
            background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 12px center / 16px 16px;
            appearance: none;
            -webkit-appearance: none;
            cursor: pointer;
            outline: none;
        }
        
        .modal-filter-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        /* Table Styles */
        .modal-table-container {
            overflow-x: auto;
            max-height: 400px;
            overflow-y: auto;
        }
        
        .modal-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        .modal-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .modal-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
        }
        
        .modal-table tbody tr {
            cursor: pointer;
            transition: background 0.15s;
        }
        
        .modal-table tbody tr:hover {
            background: #f0f9ff;
        }
        
        .modal-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        /* Badge Styles */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        
        .badge-primary {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-success {
            background: #dcfce7;
            color: #14532d;
        }
        
        .badge-warning {
            background: #fef9c3;
            color: #854d0e;
        }
        
        .badge-default {
            background: #f1f5f9;
            color: #475569;
        }
        
        /* Button Styles */
        .modal-select-btn {
            padding: 6px 12px;
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s;
        }
        
        .modal-select-btn:hover {
            background: #dbeafe;
            border-color: #3b82f6;
        }
        
        .modal-footer-btn {
            padding: 8px 20px;
            background: white;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            transition: all 0.15s;
        }
        
        .modal-footer-btn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }
        
        /* Empty State */
        .modal-empty {
            padding: 48px 24px;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
        }
        
        .modal-empty svg {
            margin: 0 auto 12px;
            width: 48px;
            height: 48px;
            color: #cbd5e1;
        }
        
        /* Error input highlight */
        .form-control.error, .form-select.error {
            border-color: #ef4444;
        }
        
        .invalid-feedback {
            font-size: 11px;
            color: #ef4444;
            margin-top: 3px;
        }
    </style>
    {{-- Custom scrollbar styling --}}
<style>
.custom-scroll::-webkit-scrollbar {
    width: 4px;
}
.custom-scroll::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}
.custom-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
</style>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin-proyek.projects.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="request_id" value="{{ $requestData->id }}">
                {{-- SECTION 1: INFORMASI DASAR PROJECT --}}
                <div class="form-card">
                    <div class="form-section-header">
                        <div class="form-section-icon" style="background: #e0f2fe; color: #0369a1;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="form-section-title">Informasi Dasar Project</h3>
                            <p class="form-section-subtitle">Data utama project register</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Left Column --}}
                        <div class="space-y-4">
                            {{-- Project Register ID--}}
                            <div>
                                <label class="form-label">
                                    Project Register ID <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       value="{{ $projectCode ?? 'Akan digenerate otomatis' }}"
                                       class="form-control bg-gray-100"
                                       placeholder="Project Register ID"
                                       readonly>
                                @error('projectreg_id')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                            
                           {{-- Nama Project --}}
<div>
    <label class="form-label">
        Nama Project <span class="text-red-500">*</span>
    </label>
    <input type="text" 
           name="projectreg_name" 
           value="{{ old('projectreg_name', $requestData->projectreg_name) }}"
           class="form-control @error('projectreg_name') error @enderror"
           placeholder="Masukkan nama project"
           required>
    @error('projectreg_name')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>
                        {{-- Tipe Project --}}
<div>
    <label class="form-label">
        Info Proyek <span class="text-red-500">*</span>
    </label>
    <select name="projectreg_type" 
            id="projectreg_type"
            class="form-select @error('projectreg_type') error @enderror"
            required>
        <option value="">-- Pilih Info Proyek --</option>
        <option value="B" {{ old('projectreg_type', $requestData->projectreg_type ?? '') == 'B' ? 'selected' : '' }}>BCI Asia</option>
        <option value="L" {{ old('projectreg_type', $requestData->projectreg_type ?? '') == 'LPSE' ? 'selected' : '' }}>LPSE</option>
        <option value="W" {{ old('projectreg_type', $requestData->projectreg_type ?? '') == 'W' ? 'selected' : '' }}>Website</option>
        <option value="S" {{ old('projectreg_type', $requestData->projectreg_type ?? '') == 'S' ? 'selected' : '' }}>Sosial Media</option>
        <option value="O" {{ old('projectreg_type', $requestData->projectreg_type ?? '') == 'O' ? 'selected' : '' }}>Other</option>
    </select>
    @error('projectreg_type')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>
 {{-- Luas Proyek --}}
                            <div>
    <label class="form-label">
        Luas Proyek (m²) <span class="text-red-500">*</span>
    </label>
    <input type="text" 
           name="luas_proyek" 
           value="{{ old('luas_proyek', $requestData->luas_proyek ?? '') }}"
           class="form-control @error('luas_proyek') error @enderror"
           placeholder="Masukkan Luas Proyek">
    @error('luas_proyek')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>
                          
                        </div>

                        {{-- Right Column --}}
                        <div class="space-y-4">
                          {{-- Kode Wilayah --}}
<div class="wilayah-container">
    <label class="form-label">
        Wilayah Proyek <span class="text-red-500">*</span>
    </label>
    
    <div class="custom-select-wrapper" id="custom-select-wrapper">
        <div class="custom-select-trigger" id="custom-select-trigger">
            <span class="selected-text">-- Pilih Wilayah --</span>
            <span class="arrow">▼</span>
        </div>
        
        <div class="custom-options" id="custom-options">
            <div class="options-search">
                <input type="text" 
                       id="search-options" 
                       placeholder="Cari wilayah..." 
                       class="search-input">
            </div>
            <div class="options-list" id="options-list">
                @php
                    // Kelompokkan data berdasarkan provinsi
                    $provinces = [];
                    $regencies = [];
                    
                    foreach($wilayah as $item) {
                        if ($item->tipe == 'provinsi') {
                            $provinces[$item->id] = $item;
                        } elseif ($item->tipe == 'kabkota') {
                            $provinceCode = substr($item->id, 0, 2);
                            $regencies[$provinceCode][] = $item;
                        }
                    }
                @endphp
                
                @foreach($provinces as $provinceCode => $province)
                    <div class="option-group" data-province="{{ $province->nama }}">
                        {{-- Provinsi HANYA sebagai label, TIDAK BISA DIPILIH --}}
                        <div class="option-group-label">{{ $province->nama }}</div>
                        
                        {{-- HANYA Opsi Kabupaten/Kota (yang bisa dipilih) --}}
                        @foreach($regencies[$provinceCode] ?? [] as $regency)
                            <div class="option-item" 
                                 data-value="{{ $regency->id }}"
                                 data-type="kabkota"
                                 data-province="{{ $province->nama }}"
                                 data-name="{{ $regency->nama }}">
                                {{ $regency->id }} - {{ $regency->nama }}, {{ $province->nama }}
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <input type="hidden" name="kode_wilayah_id" id="selected-wilayah-input" value="{{ old('kode_wilayah_id', $requestData->kode_wilayah_id ?? '') }}">
    
    @error('kode_wilayah_id')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>
{{-- Partner Wilayah --}}
<div id="partner-wilayah-container">
    <div class="mt-4">
        <label class="form-label">
            Partner Wilayah <span class="text-red-500">*</span>
        </label>
        <select name="partner_wilayah_id" 
                id="partner_wilayah_id" 
                class="form-select @error('partner_wilayah_id') error @enderror"
                disabled>
            <option value="">-- Pilih Wilayah Terlebih Dahulu --</option>
        </select>
        <div id="partner-wilayah-loading" class="hidden text-sm text-gray-500 mt-1">
            <svg class="inline w-4 h-4 animate-spin mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Memeriksa partner...
        </div>
        <div id="partner-wilayah-info" class="text-sm mt-1"></div>
    </div>
</div>
                          
                            {{-- Alamat Proyek --}}
                           <div>
    <label class="form-label">
        Alamat Proyek <span class="text-red-500">*</span>
    </label> 
    <textarea name="alamat_proyek" 
              rows="3"
              class="form-textarea @error('alamat_proyek') error @enderror"
              placeholder="Masukkan alamat lengkap proyek">{{ old('alamat_proyek', $requestData->alamat_proyek ?? '') }}</textarea>
    @error('alamat_proyek')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>
                              {{-- Catatan --}}
                            <div>
                                <label class="form-label">
                                    Catatan
                                </label>
                                <textarea name="catatan" 
                                          rows="2"
                                          class="form-textarea @error('catatan') error @enderror"
                                          placeholder="Catatan tambahan">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>  


                    </div>
                </div>

            {{-- BCI Information --}}
<div id="bci-information-section" style="display: {{ old('projectreg_type') == 'B' ? 'block' : 'none' }};">
    <div class="form-card">
        <div class="form-section-header">
            <div class="form-section-icon" style="background: #dcfce7; color: #166534;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h3 class="form-section-title">BCI Information</h3>
                <p class="form-section-subtitle">Business Cycle Information</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- BCI ID Manual (opsional) --}}
            <div>
                <label class="form-label">BCI ID (Manual)</label>
                <input type="text" 
                       name="bci_id_manual" 
                       id="bci_id_manual"
                       value="{{ old('bci_id_manual') }}"
                       class="form-control @error('bci_id_manual') error @enderror"
                       placeholder="Isi jika ada">
                @error('bci_id_manual')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- BCI Stage --}}
            <div>
                <label class="form-label">Project Stage <span class="text-red-500">*</span></label>
               {{-- BCI Stage --}}
<select name="bci_id" id="bci_id" class="form-select @error('bci_id') error @enderror" required>
    <option value="">-- Pilih BCI Stage --</option>
    @foreach($bciStages as $bci)
        <option value="{{ $bci->id }}" 
                data-stage="{{ $bci->bci_stage }}"
                data-status="{{ $bci->bci_status }}"
                {{ old('bci_id') == $bci->id ? 'selected' : '' }}>
            {{ $bci->bci_stage }}% - {{ $bci->bci_status }}
        </option>
    @endforeach
</select>
                @error('bci_id')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- BCI Status --}}
           <div>
    <label class="form-label">Project Status <span class="text-red-500">*</span></label>
    <select name="bci_status_id" 
        id="bci_status_id" 
        class="form-select @error('bci_status_id') error @enderror"
        required>
    <option value="">-- Pilih BCI Stage Terlebih Dahulu --</option>
    @if(old('bci_id') && old('bci_status_id'))
        @foreach($bciStatuses->where('bci_stage_id', old('bci_id')) as $status)
            <option value="{{ $status->id }}" {{ old('bci_status_id') == $status->id ? 'selected' : '' }}>
                {{ $status->bci_status_name }}
            </option>
        @endforeach
    @endif
</select>
    @error('bci_status_id')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>
        </div>
    </div>
</div>

                {{-- SECTION 3: ESTIMASI NILAI PROYEK --}}
                <div class="form-card">
                    <div class="form-section-header">
                        <div class="form-section-icon" style="background: #fef9c3; color: #854d0e;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="form-section-title">Estimasi Proyek</h3>
                            <p class="form-section-subtitle">Perkiraan nilai dan timeline</p>
                        </div>
                    </div>
                    
                   <div>
    <label class="form-label">Produk Di Sarankan</label>
    
    {{-- Custom Multiple Select --}}
    <div class="custom-multi-select-wrapper" id="custom-multi-select-wrapper">
        <div class="custom-multi-select-trigger" id="custom-multi-select-trigger">
            <div class="selected-items-container" id="selected-items-container">
                <span class="placeholder-text">Pilih produk yang disarankan...</span>
            </div>
            <span class="multi-arrow">▼</span>
        </div>
        
        <div class="custom-multi-options" id="custom-multi-options">
            <div class="multi-options-search">
                <input type="text" 
                       id="multi-search-options" 
                       placeholder="Cari produk..." 
                       class="search-input">
            </div>
            <div class="multi-options-list" id="multi-options-list">
                @foreach($products as $product)
                    <div class="multi-option-item" 
                         data-value="{{ $product->nama_produk }}"
                         data-name="{{ $product->nama_produk }}">
                        <input type="checkbox" 
                               class="option-checkbox"
                               value="{{ $product->nama_produk }}"
                               id="product_{{ $loop->index }}"
                               {{ in_array($product->nama_produk, old('suggested_product', [])) ? 'checked' : '' }}>
                        <label for="product_{{ $loop->index }}">{{ $product->nama_produk }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    {{-- Hidden inputs untuk menyimpan nilai yang dipilih --}}
    <div id="selected-values-container"></div>
    
    @error('suggested_product')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>

                      <div>
    <label class="form-label mt-3">Estimasi Nilai Proyek (RP)</label>
    <input type="text" 
           name="estimate_value_display" 
           id="estimate_value_display"
           value="{{ old('estimate_value', $requestData->estimate_value) ? 'Rp ' . number_format(old('estimate_value', $requestData->estimate_value), 0, ',', '.') : '' }}"
           class="form-control"
           placeholder="Rp 0"
           oninput="formatRupiah(this)"
           onkeyup="formatRupiah(this)">
    <input type="hidden" name="estimate_value" id="estimate_value" value="{{ old('estimate_value', $requestData->estimate_value) }}">
    @error('estimate_value')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>

                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                       <div>
    <label class="form-label">Estimasi Mulai Konstruksi</label>
    <input type="date" 
           name="estimate_const_start" 
           id="estimate_const_start"
           value="{{ old('estimate_const_start', $requestData->estimate_const_start ? \Carbon\Carbon::parse($requestData->estimate_const_start)->format('Y-m-d') : '') }}"
           class="form-control @error('estimate_const_start') error @enderror">
    @error('estimate_const_start')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>

                        
                    <div>
    <label class="form-label">Estimasi Konstruksi Berakhir</label>
    <input type="date" 
           name="estimate_const_end" 
           id="estimate_const_end"
           value="{{ old('estimate_const_end', $requestData->estimate_const_end ? \Carbon\Carbon::parse($requestData->estimate_const_end)->format('Y-m-d') : '') }}"
           class="form-control @error('estimate_const_end') error @enderror">
    @error('estimate_const_end')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>
                    </div>
                    
                    <div id="date-error" class="invalid-feedback hidden mt-2">
                        Tanggal berakhir tidak boleh lebih kecil dari tanggal mulai
                    </div>
                </div>

                {{-- SECTION 4: COLLABORATION --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #f1f5f9; color: #334155;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Collaboration</h3>
            <p class="form-section-subtitle">Status kolaborasi project</p>
        </div>
    </div>
    
    <div class="flex flex-wrap gap-6">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" 
                   name="collaboration" 
                   value="C" 
                   class="w-4 h-4 text-emerald-600 focus:ring-emerald-500"
                   {{ old('collaboration', $requestData->collaboration ?? '') == 'C' ? 'checked' : '' }}>
            <span class="text-sm text-gray-700">Kolaborasi</span>
        </label>
        
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="radio" 
                   name="collaboration" 
                   value="N" 
                   class="w-4 h-4 text-gray-600 focus:ring-gray-500"
                   {{ old('collaboration', $requestData->collaboration ?? '') == 'N' ? 'checked' : '' }}>
            <span class="text-sm text-gray-700">Tidak Kolaborasi</span>
        </label>
    </div>
    
    @error('collaboration')
        <p class="invalid-feedback mt-2">{{ $message }}</p>
    @enderror
</div>

              {{-- SECTION 5: PROJECT STAKEHOLDERS --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #fef9c3; color: #854d0e;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Project Stakeholders</h3>
            <p class="form-section-subtitle">Para pemangku kepentingan dalam project (Owner, Arsitek, Kontraktor)</p>
        </div>
    </div>

    {{-- Catatan kecil stakeholder --}}
<div class="mb-3 text-xs text-gray-400 flex items-center gap-1">
    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <span>Data stakeholder dari Request Partner ( Silahkan Di Masukkan Stakeholder Kedalam Table )</span>
</div>

{{-- Tampilkan stakeholder dari $requestData->stakeholders --}}
@if($requestData->stakeholders && $requestData->stakeholders->count() > 0)
    <div class="max-h-32 overflow-y-auto space-y-3 pr-1 custom-scroll">
        @php
            $grouped = $requestData->stakeholders->groupBy('type');
        @endphp
        
        @foreach($grouped as $type => $stakeholders)
            <div>
                <div class="text-xs font-semibold text-gray-500 mb-1.5">{{ ucfirst($type) }}</div>
                <div class="space-y-2 text-xs text-gray-500">
                    @foreach($stakeholders as $index => $stakeholder)
                        <div class="pl-2 border-l-2 border-gray-200">
                            <div class="font-medium text-gray-600">{{ $index + 1 }}.</div>
                            <div class="ml-3 space-y-0.5">
                                <div><span class="text-gray-400">Perusahaan:</span> {{ $stakeholder->nama_perusahaan }}</div>
                                <div><span class="text-gray-400">Email:</span> {{ $stakeholder->email ?? '-' }}</div>
                                <div><span class="text-gray-400">Alamat:</span> {{ $stakeholder->alamat ?? '-' }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif

    {{-- ========== 1. OWNER ========== --}}
    <div class="mb-6 border rounded-lg overflow-hidden mt-3">
        <div class="bg-indigo-50 px-4 py-2 border-b flex justify-between items-center">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <h4 class="font-semibold text-gray-800">Owner / Pemilik Proyek</h4>
            </div>
            <button type="button" class="btn-add-item py-1 px-3 text-xs" onclick="openStakeholderModalByType('owner')">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Owner
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="items-table w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama Perusahaan</th>
                        <th width="15%">PIC</th>
                        <th width="10%">Partner</th>
                        <th width="10%">SBU</th>
                        <th width="20%">Wilayah</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody id="stakeholder-owner-table">
                    {{-- Stakeholder Owner akan ditambahkan via JavaScript --}}
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========== 2. ARSITEK / CONSULTANT ========== --}}
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-emerald-50 px-4 py-2 border-b flex justify-between items-center">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <h4 class="font-semibold text-gray-800">Arsitek / Consultant</h4>
            </div>
            <button type="button" class="btn-add-item py-1 px-3 text-xs" onclick="openStakeholderModalByType('arsitek')">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Arsitek/Consultant
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="items-table w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama Perusahaan</th>
                        <th width="15%">PIC</th>
                        <th width="10%">Partner</th>
                        <th width="10%">SBU</th>
                        <th width="20%">Wilayah</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody id="stakeholder-arsitek-table">
                    {{-- Stakeholder Arsitek akan ditambahkan via JavaScript --}}
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========== 3. KONTRAKTOR ========== --}}
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-amber-50 px-4 py-2 border-b flex justify-between items-center">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <h4 class="font-semibold text-gray-800">Kontraktor</h4>
            </div>
            <button type="button" class="btn-add-item py-1 px-3 text-xs" onclick="openStakeholderModalByType('kontraktor')">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kontraktor
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="items-table w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama Perusahaan</th>
                        <th width="15%">PIC</th>
                        <th width="10%">Partner</th>
                        <th width="10%">SBU</th>
                        <th width="20%">Wilayah</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody id="stakeholder-kontraktor-table">
                    {{-- Stakeholder Kontraktor akan ditambahkan via JavaScript --}}
                </tbody>
            </table>
        </div>
    </div>
</div>

                {{-- SECTION 6: PROJECT DOCUMENTS --}}
                <div class="form-card">
                    <div class="form-section-header">
                        <div class="form-section-icon" style="background: #ede9fe; color: #5b21b6;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="form-section-title">Project Documents</h3>
                            <p class="form-section-subtitle">Dokumen-dokumen terkait project</p>
                            <p class="text-xs text-gray-500 mt-1">Format: PDF, JPG, PNG, DOC, DOCX, XLS, XLSX (Max: 2MB)</p>
                        </div>
                    </div>

                    <div class="mb-4">
    <div class="flex gap-2 items-end">
        <div class="flex-1">
            <label class="form-label">Jenis Dokumen <span class="text-red-500">*</span></label>
            <select id="doc_type_select" class="form-select">
                <option value="">-- Pilih Jenis Dokumen --</option>
                @foreach($documentTypes as $type)
                    @if($type->type_transaksi == 'PR')
                        <option value="{{ $type->id }}" data-nama="{{ $type->nama }}">
                            {{ $type->nama }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>
        <div class="flex-1">
            <label class="form-label">Upload File <span class="text-red-500">*</span></label>
            <input type="file" 
                   id="document_upload"
                   class="form-control" 
                   style="padding-top: 6px; padding-bottom: 6px; height: auto;"
                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
        </div>
        <div class="flex-1">
            <label class="form-label">Catatan</label>
            <input type="text" 
                   id="document_note"
                   class="form-control"
                   placeholder="Catatan (opsional)">
        </div>
        <button type="button" class="btn-add-item mb-1" onclick="addDocumentRow()">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah
        </button>
    </div>
</div>

                    <div class="overflow-x-auto">
    <table class="items-table" id="documents-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Tipe Dokumen</th>
                <th width="30%">Nama File</th>
                <th width="25%">Catatan</th>
                <th width="10%">Aksi</th>
            </tr>
        </thead>
        <tbody id="document-table">
            {{-- Dokumen akan ditambahkan via JavaScript --}}
        </tbody>
    </table>
</div>
                </div>

                {{-- SECTION 7: ACTION BUTTONS --}}
                <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('admin-proyek.projects.index') }}" 
                       class="px-6 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg font-medium">
                        Kembali
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium">
                        Simpan
                    </button>
                </div>
                 </form>

       {{-- MODAL PILIH CUSTOMER --}}
<div id="customerModal" class="so-modal-overlay" onclick="closeModalOnOutsideClick(event)">
    <div class="so-modal-box" onclick="event.stopPropagation()" style="width: 90%; max-width: 1400px; height: 90vh;">
        <div class="so-modal-header">
            <h3>Pilih Customer</h3>
            <button onclick="closeCustomerModal()" class="so-modal-close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="so-modal-body">
            <div class="modal-search-section">
                <div style="display: flex; gap: 16px; align-items: center;">
                    <div class="modal-search-wrapper">
                        <span class="modal-search-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" 
                               id="searchCustomer"
                               class="modal-search-input" 
                               placeholder="Cari customer..."
                               onkeyup="filterCustomers()">
                    </div>
                    <button type="button"
                            onclick="openAddCustomerModal(currentStakeholderType)"
                            class="modal-select-btn" style="background: #10b981; color: white; border-color: #059669;">
                        + Add Customer
                    </button>
                </div>
            </div>

 
                <table class="modal-table">
                    <thead>
                        <tr>
                            <th style="width: 20%;">Nama Perusahaan</th>
                            <th style="width: 10%;">PIC</th>
                            <th style="width: 12%;">Type</th>
                            <th style="width: 18%;">Partner</th>
                            <th style="width: 12%;">SBU</th>
                            <th style="width: 20%;">Wilayah</th>
                            <th style="width: 10%; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="customerTableBody">
                        @forelse($customers as $customer)
                        @php
                            $partnerName = $customer->partner ? $customer->partner->nama_perusahaan : '-';
                            $partnerId = $customer->partner_id ?? '';
                            // Ambil wilayah dari partner
                            $partnerWilayah = '-';
                            if ($customer->partner) {
                                $provinsi = $customer->partner->provinsi ? $customer->partner->provinsi->nama : '';
                                $kabupaten = $customer->partner->kabupaten ? $customer->partner->kabupaten->nama : '';
                                if ($provinsi && $kabupaten) {
                                    $partnerWilayah = $kabupaten . ', ' . $provinsi;
                                } elseif ($provinsi) {
                                    $partnerWilayah = $provinsi;
                                } elseif ($kabupaten) {
                                    $partnerWilayah = $kabupaten;
                                }
                            }
                            $sbuName = $customer->sbuKoordinator ? $customer->sbuKoordinator->nama_sbu : '-';
                            $sbuId = $customer->sbu_koordinator_id ?? '';

                             $kelompok = $customer->customerType->kelompok ?? '';
                        @endphp
                        <tr class="customer-row" 
    data-id="{{ $customer->id }}"
    data-nama="{{ strtolower($customer->company_name) }}"
    data-pic="{{ strtolower($customer->customer_name) }}"
    data-type="{{ strtolower($customer->customerType->name ?? '') }}"
    data-type-id="{{ $customer->customer_type_id ?? '' }}"    {{-- TAMBAHKAN INI --}}
    data-partner="{{ strtolower($partnerName) }}"
       data-kelompok="{{ strtolower($kelompok) }}"
    data-partner-id="{{ $partnerId }}"
    data-sbu="{{ strtolower($sbuName) }}"
    data-sbu-id="{{ $sbuId }}"
    data-wilayah="{{ strtolower($partnerWilayah) }}"
    data-kode-wilayah="{{ $customer->partner ? substr($customer->partner->kode_partner, 0, 5) : '' }}">
                            <td style="padding: 12px 16px;">
                                <strong>{{ $customer->company_name }}</strong>
                                <input type="hidden" class="customer-company-name" value="{{ $customer->company_name }}">
                            </td>
                            <td style="padding: 12px 16px;">{{ $customer->customer_name }}</td>
                            <td style="padding: 12px 16px;">
                                <span class="badge badge-default">{{ $customer->customerType->name ?? '-' }}</span>
                            </td>
                            <td style="padding: 12px 16px;">{{ $partnerName }}</td>
                            <td style="padding: 12px 16px;">{{ $sbuName }}</td>
                            <td style="padding: 12px 16px;">  @php
        $kodeWilayahDisplay = $customer->partner ? substr($customer->partner->kode_partner, 0, 5) : '';
    @endphp
    @if($kodeWilayahDisplay)
        {{ $kodeWilayahDisplay }} - {{ $partnerWilayah }}
    @else
        {{ $partnerWilayah }}
    @endif</td>
                            <td style="text-align: center;">
                                <button type="button" 
                                        class="modal-select-btn"
                                        onclick="selectCustomer(
        '{{ $customer->id }}',
        '{{ addslashes($customer->company_name) }}',
        '{{ addslashes($customer->customer_name ?? '-') }}',
        '{{ addslashes($customer->customerType->name ?? '-') }}',
        '{{ addslashes($partnerName) }}',
         '{{ $partnerId }}',
       '{{ $sbuId }}',
       '{{ addslashes($sbuName) }}',
         '{{ addslashes($partnerWilayah) }}',
         '{{ $customer->partner ? substr($customer->partner->kode_partner, 0, 5) : '' }}'
    )">
                                    Pilih
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="modal-empty">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; margin: 0 auto 12px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <p>Tidak ada data customer</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            
        </div>

        <div class="so-modal-footer">
            <button type="button" class="modal-footer-btn" onclick="closeCustomerModal()">Tutup</button>
        </div>
    </div>
</div>
        </div>
    </div>
 {{-- MODAL ADD CUSTOMER --}}
<div id="addCustomerModal" class="so-modal-overlay" onclick="closeAddCustomerModalOnOutsideClick(event)">
    <div class="so-modal-box" style="max-width: 900px;" onclick="event.stopPropagation()">
        <div class="so-modal-header">
            <h3>Tambah Customer Baru</h3>
            <button onclick="closeAddCustomerModal()" class="so-modal-close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="so-modal-body">
            <div class="modal-content-scrollable" style="padding: 24px;">
                <form id="addCustomerForm" onsubmit="submitCustomerForm(event)">
                    @csrf
                    <input type="hidden" name="kelompok" id="kelompok_value">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="form-label">Nama Perusahaan <span class="text-red-500">*</span></label>
                            <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Masukkan nama perusahaan">
                        </div>

                        <div>
                            <label class="form-label">Nama Customer <span class="text-red-500">*</span></label>
                            <input type="text" name="customer_name" id="customer_name" class="form-control" placeholder="Masukkan nama customer">
                        </div>
                        <div>
                            <label class="form-label">Tanggal Lahir </label>
                            <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control">
                        </div>

                        <div>
                            <label class="form-label">Tipe Customer <span class="text-red-500">*</span></label>
                            <select name="customer_type_id" id="customer_type_id" class="form-select">
                                <option value="">-- Pilih Tipe --</option>
                                @foreach($customerTypes ?? [] as $type)
                                    <option value="{{ $type->id }}"  data-kelompok="{{ $type->kelompok ?? '' }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="form-label">Alamat <span class="text-red-500">*</span></label>
                            <textarea name="address" id="address" rows="2" class="form-textarea" placeholder="Masukkan alamat"></textarea>
                        </div>

                        {{-- STEP 1: Pilih Provinsi --}}
                        <div>
                            <label class="form-label">Provinsi <span class="text-red-500">*</span></label>
                            <select id="provinsi_select" class="form-select">
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach($wilayah->where('tipe', 'provinsi') as $provinsi)
                                    <option value="{{ $provinsi->id }}" data-sbu-id="{{ $provinsi->sbu_id ?? '' }}">
                                        {{ $provinsi->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- STEP 2: Pilih Kabupaten/Kota --}}
                        <div>
                            <label class="form-label">Kabupaten/Kota <span class="text-red-500">*</span></label>
                            <select id="kabupaten_select" class="form-select" disabled>
                                <option value="">-- Pilih Provinsi Terlebih Dahulu --</option>
                            </select>
                        </div>

                        {{-- STEP 3: SBU (otomatis terisi berdasarkan provinsi) --}}
                        <div>
                            <label class="form-label">SBU <span class="text-red-500">*</span></label>
                            <input type="text" id="sbu_display" class="form-control bg-gray-100" placeholder="Akan terisi otomatis" readonly>
                            <input type="hidden" name="sbu_koordinator_id" id="sbu_koordinator_id">
                        </div>

                        {{-- STEP 4: Partner Section --}}
                        <div id="partner_section">
                            <label class="form-label">Partner <span class="text-red-500">*</span></label>
                            <div id="partner_content">
                                <select name="partner_id" id="partner_select" class="form-select" disabled>
                                    <option value="">-- Pilih Kabupaten/Kota Terlebih Dahulu --</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="form-label">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="email@example.com">
                        </div>

                        <div>
                            <label class="form-label">Telepon <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" id="phone" class="form-control" placeholder="08123456789">
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" onclick="closeAddCustomerModal()" class="modal-footer-btn">Batal</button>
                        <button type="submit" class="modal-select-btn" style="background: #10b981; color: white;">Simpan Customer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    @push('scripts')
    <!-- Tom Select untuk Kode Wilayah -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    
    // Cegah tombol di dalam modal memicu submit
    const modalButtons = document.querySelectorAll('#customerModal button, #addCustomerModal button');
    modalButtons.forEach(button => {
        if (button.getAttribute('type') !== 'submit') {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    });


        // Format Rupiah
        function formatRupiah(input) {
            let nilai = input.value.replace(/[^\d]/g, '');
            let angka = parseInt(nilai) || 0;
            
            document.getElementById('estimate_value').value = angka;
            
            if (angka > 0) {
                input.value = 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            } else {
                input.value = 'Rp 0';
            }
        }


// ================= STAKEHOLDER FUNCTIONS (VERSI KELOMPOK) =================

// Variabel untuk menyimpan tipe stakeholder yang sedang dipilih
let currentStakeholderType = 'owner';

// Mapping kelompok ke tipe stakeholder (berdasarkan nilai 'kelompok' dari database)
// Nilai 'kelompok' di customer_types: 'Owner', 'Arsitek', 'Contractor'
const kelompokMapping = {
    'owner': ['owner'],           // customer dengan kelompok 'Owner'
    'arsitek': ['arsitek'],       // customer dengan kelompok 'Arsitek'
    'kontraktor': ['contractor']  // customer dengan kelompok 'Contractor'
};

// Buka modal berdasarkan tipe
function openStakeholderModalByType(type) {
    currentStakeholderType = type;
    
    const modal = document.getElementById('customerModal');
    if (modal) {
        // Set judul modal
        const modalTitle = modal.querySelector('.so-modal-header h3');
        if (modalTitle) {
            let title = 'Pilih Customer';
            if (type === 'owner') title = 'Pilih Customer (Owner)';
            else if (type === 'arsitek') title = 'Pilih Customer (Arsitek/Consultant)';
            else if (type === 'kontraktor') title = 'Pilih Customer (Kontraktor)';
            modalTitle.textContent = title;
        }
        
        modal.classList.add('is-open');
        
        // Reset search
        const searchInput = document.getElementById('searchCustomer');
        if (searchInput) searchInput.value = '';
        
        // Apply filter berdasarkan kelompok
        filterCustomerTable();
    }
}

// Filter customer berdasarkan kelompok dan search
function filterCustomerTable() {
    const searchText = document.getElementById('searchCustomer')?.value.toLowerCase() || '';
    const allowedKelompok = kelompokMapping[currentStakeholderType] || [];
    const rows = document.querySelectorAll('#customerTableBody .customer-row');
    
    let visibleCount = 0;
    
    rows.forEach(row => {
        // Cek kelompok customer
        const customerKelompok = (row.getAttribute('data-kelompok') || '').toLowerCase();
        const isKelompokMatch = allowedKelompok.length === 0 || allowedKelompok.includes(customerKelompok);
        
        // Cek search text
        const nama = (row.getAttribute('data-nama') || '').toLowerCase();
        const pic = (row.getAttribute('data-pic') || '').toLowerCase();
        const partner = (row.getAttribute('data-partner') || '').toLowerCase();
        const sbu = (row.getAttribute('data-sbu') || '').toLowerCase();
        const wilayah = (row.getAttribute('data-wilayah') || '').toLowerCase();
        
        const isSearchMatch = searchText === '' || 
                              nama.includes(searchText) || 
                              pic.includes(searchText) ||
                              partner.includes(searchText) || 
                              sbu.includes(searchText) ||
                              wilayah.includes(searchText);
        
        if (isKelompokMatch && isSearchMatch) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Tampilkan pesan jika tidak ada data
    const tbody = document.getElementById('customerTableBody');
    const emptyRow = tbody.querySelector('.empty-message-row');
    
    if (visibleCount === 0) {
        if (!emptyRow) {
            const row = document.createElement('tr');
            row.className = 'empty-message-row';
            row.innerHTML = `<td colspan="7" class="modal-empty">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; margin: 0 auto 12px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <p>Tidak ada data customer untuk kategori ini</p>
            </td>`;
            tbody.appendChild(row);
        }
    } else if (emptyRow) {
        emptyRow.remove();
    }
}

// Fungsi filter untuk event onkeyup (dipanggil dari HTML)
function filterCustomers() {
    filterCustomerTable();
}

// Close modal functions
function closeCustomerModal() {
    const modal = document.getElementById('customerModal');
    if (modal) {
        modal.classList.remove('is-open');
    }
}

function closeModalOnOutsideClick(event) {
    if (event.target.id === 'customerModal') {
        closeCustomerModal();
    }
}

// Function untuk menambah stakeholder ke tabel yang sesuai
function selectCustomer(customerId, companyName, picName, type, partnerName, partnerId, sbuId, sbuName, wilayah, kodeWilayah) {
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    // Tentukan tabel tujuan berdasarkan tipe yang dipilih
    let targetTableId = 'stakeholder-owner-table';
    let stakeholderRole = 'owner';
    
    if (currentStakeholderType === 'owner') {
        targetTableId = 'stakeholder-owner-table';
        stakeholderRole = 'owner';
    } else if (currentStakeholderType === 'arsitek') {
        targetTableId = 'stakeholder-arsitek-table';
        stakeholderRole = 'arsitek';
    } else if (currentStakeholderType === 'kontraktor') {
        targetTableId = 'stakeholder-kontraktor-table';
        stakeholderRole = 'kontraktor';
    }
    
    const tbody = document.getElementById(targetTableId);
    if (!tbody) {
        console.error('Table not found:', targetTableId);
        closeCustomerModal();
        return;
    }
    
    // Cek duplikasi di tabel yang sama
    const existingRows = tbody.querySelectorAll('tr');
    let isDuplicate = false;
    existingRows.forEach(row => {
        const hiddenInput = row.querySelector('input[name="stakeholder_customer_id[]"]');
        if (hiddenInput && hiddenInput.value == customerId) {
            isDuplicate = true;
        }
    });
    
    if (isDuplicate) {
        alert('Customer ini sudah dipilih sebagai ' + stakeholderRole + '!');
        closeCustomerModal();
        return;
    }
    
    // Hitung nomor urut
    const rowCount = tbody.querySelectorAll('tr').length;
    const newNumber = rowCount + 1;
    
    // Escape HTML
    const safeCompanyName = (companyName || '').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safePicName = (picName || '-').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safePartnerName = (partnerName || '-').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safePartnerId = (partnerId || '').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safeSbuName = (sbuName || '-').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safeSbuId = (sbuId || '').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safeWilayah = (wilayah || '-').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safeKodeWilayah = (kodeWilayah || '').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const displayWilayah = safeKodeWilayah ? `${safeKodeWilayah} - ${safeWilayah}` : safeWilayah;
    
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td class="text-center">${newNumber}</td>
        <td>
            <span class="stakeholder-text">${safeCompanyName}</span>
            <input type="hidden" name="stakeholder_customer_id[]" value="${customerId}">
            <input type="hidden" name="stakeholder_role[]" value="${stakeholderRole}">
        </td>
        <td><span class="stakeholder-text">${safePicName}</span></td>
        <td><span class="stakeholder-text">${safePartnerName}</span></td>
        <td><span class="stakeholder-text">${safeSbuName}</span></td>
        <td><span class="stakeholder-text">${displayWilayah}</span></td>
        <td class="text-center">
            <button type="button" onclick="removeStakeholderRow(this, '${stakeholderRole}')" class="btn-remove-item" title="Hapus">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </td>
    `;
    
    tbody.appendChild(newRow);
    
    // Update collaboration status
    updateCollaborationStatus();
    
    closeCustomerModal();
}

// Hapus stakeholder
function removeStakeholderRow(button, role) {
    if (confirm('Apakah Anda yakin ingin menghapus stakeholder ini?')) {
        const row = button.closest('tr');
        if (row) {
            row.remove();
            renumberStakeholderTable(role);
            
            // Update collaboration status
            updateCollaborationStatus();
        }
    }
}

// Renumber ulang nomor urut
function renumberStakeholderTable(role) {
    let tableId = 'stakeholder-owner-table';
    if (role === 'owner') tableId = 'stakeholder-owner-table';
    else if (role === 'arsitek') tableId = 'stakeholder-arsitek-table';
    else if (role === 'kontraktor') tableId = 'stakeholder-kontraktor-table';
    
    const rows = document.querySelectorAll(`#${tableId} tr`);
    rows.forEach((row, index) => {
        const firstCell = row.querySelector('td:first-child');
        if (firstCell) firstCell.textContent = index + 1;
    });
}

// ============ COLLABORATION UPDATE ============
function updateCollaborationStatus() {
    console.log('=== COLLABORATION UPDATE CALLED ===');
    
    const collaborationSelect = document.querySelector('select[name="collaboration"]');
    if (!collaborationSelect) {
        console.error('Collaboration select not found!');
        return;
    }
    
    // Ambil partner_wilayah_id
    const partnerWilayahSelect = document.getElementById('partner_wilayah_id');
    const projectPartnerId = partnerWilayahSelect ? partnerWilayahSelect.value : null;
    console.log('Project Partner ID:', projectPartnerId);
    
    // Kumpulkan semua stakeholder partner IDs
    const stakeholderPartnerIds = [];
    
    // Cari semua input dengan name stakeholder_partner_id[] di semua tabel
    const allPartnerInputs = document.querySelectorAll('input[name="stakeholder_partner_id[]"]');
    console.log('Total partner inputs found:', allPartnerInputs.length);
    
    allPartnerInputs.forEach(input => {
        if (input.value && input.value !== '') {
            stakeholderPartnerIds.push(input.value);
            console.log('Found partner ID:', input.value);
        }
    });
    
    const totalStakeholders = document.querySelectorAll('#stakeholder-owner-table tr, #stakeholder-arsitek-table tr, #stakeholder-kontraktor-table tr').length;
    console.log('Total stakeholders:', totalStakeholders);
    console.log('Stakeholder Partner IDs:', stakeholderPartnerIds);
    
    // LOGIKA
    if (totalStakeholders === 0) {
        collaborationSelect.value = 'P';
        highlightCollaboration('P');
        console.log('Result: P (Proses) - no stakeholders');
        return;
    }
    
    if (stakeholderPartnerIds.length === 0) {
        collaborationSelect.value = 'N';
        highlightCollaboration('N');
        console.log('Result: N (Tidak) - no partners');
        return;
    }
    
    // Cek apakah ada partner yang berbeda
    const uniquePartners = [...new Set(stakeholderPartnerIds)];
    console.log('Unique partners:', uniquePartners);
    
    let isCollaboration = false;
    
    // Jika partner stakeholder lebih dari 1 (berbeda)
    if (uniquePartners.length > 1) {
        isCollaboration = true;
        console.log('Reason: Multiple different partners among stakeholders');
    }
    
    // Jika partner stakeholder berbeda dengan project partner
    if (!isCollaboration && projectPartnerId && projectPartnerId !== '') {
        if (!uniquePartners.includes(projectPartnerId)) {
            isCollaboration = true;
            console.log('Reason: Stakeholder partner differs from project partner');
        }
    }
    
    if (isCollaboration) {
        collaborationSelect.value = 'C';
        highlightCollaboration('C');
        console.log('Result: C (Kolaborasi)');
    } else {
        collaborationSelect.value = 'N';
        highlightCollaboration('N');
        console.log('Result: N (Tidak Kolaborasi)');
    }
}

function highlightCollaboration(value) {
    console.log('Highlighting:', value);
    const collaborationSelect = document.querySelector('select[name="collaboration"]');
    if (!collaborationSelect) return;
    
    const options = collaborationSelect.options;
    for (let i = 0; i < options.length; i++) {
        options[i].style.backgroundColor = '';
        options[i].style.fontWeight = '';
    }
    for (let i = 0; i < options.length; i++) {
        if (options[i].value === value) {
            options[i].style.backgroundColor = '#e6f7e6';
            options[i].style.fontWeight = 'bold';
            break;
        }
    }
}

// Panggil saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing collaboration');
    updateCollaborationStatus();
    
    // Event listener untuk perubahan partner wilayah
    const partnerWilayah = document.getElementById('partner_wilayah_id');
    if (partnerWilayah) {
        partnerWilayah.addEventListener('change', function() {
            console.log('Partner wilayah changed');
            updateCollaborationStatus();
        });
    }
});
        // ================= DOCUMENT FUNCTIONS =================
        let documentRowCounter = 0;

        function addDocumentRow() {
    const typeSelect = document.getElementById('doc_type_select');
    const fileInput = document.getElementById('document_upload');
    const noteInput = document.getElementById('document_note');
    
    if (!typeSelect.value) {
        alert('Pilih jenis dokumen terlebih dahulu!');
        typeSelect.focus();
        return;
    }
    
    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Pilih file terlebih dahulu!');
        fileInput.focus();
        return;
    }
    
    const selectedOption = typeSelect.options[typeSelect.selectedIndex];
    const typeNama = selectedOption.dataset.nama || selectedOption.text;
    const file = fileInput.files[0];
    const catatan = noteInput.value.trim();
    
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file maksimal 2MB!');
        return;
    }
    
    documentRowCounter++;
    
    const tbody = document.getElementById('document-table');
    const row = document.createElement('tr');
    row.id = `document-row-${documentRowCounter}`;
    row.innerHTML = `
        <td class="text-center">${documentRowCounter}</td>
        <td>
            ${typeNama}
            <input type="hidden" name="doc_type_id[]" value="${typeSelect.value}">
        </td>
        <td>${file.name}</td>
        <td>
            ${catatan ? escapeHtml(catatan) : '-'}
            <input type="hidden" name="doc_note[]" value="${escapeHtml(catatan)}">
        </td>
        <td class="text-center">
            <input type="file" 
                   name="doc_file[]" 
                   style="display: none;" 
                   id="doc-file-${documentRowCounter}">
            <button type="button" class="btn-remove-item" onclick="removeDocumentRow(this)">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </td>
    `;
    tbody.appendChild(row);
    
    const hiddenInput = document.getElementById(`doc-file-${documentRowCounter}`);
    if (hiddenInput) {
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        hiddenInput.files = dataTransfer.files;
    }
    
    // Reset input
    typeSelect.selectedIndex = 0;
    fileInput.value = '';
    noteInput.value = '';
}

        function removeDocumentRow(button) {
    if (confirm('Apakah Anda yakin ingin menghapus dokumen ini?')) {
        const row = button.closest('tr');
        row.remove();
        renumberDocuments();
    }
}

function renumberDocuments() {
    const rows = document.querySelectorAll('#document-table tr');
    rows.forEach((row, index) => {
        const cell = row.querySelector('td:first-child');
        if (cell) cell.textContent = index + 1;
    });
}
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

        // ================= MODAL ADD CUSTOMER =================
   function openAddCustomerModal(selectedKelompok = null) {
        console.log('openAddCustomerModal called with:', selectedKelompok);
    // Reset semua field error
    resetAddCustomerFormErrors();
    
    // Mapping dari tipe stakeholder ke nilai kelompok
    const kelompokMapping = {
        'owner': 'owner',
        'arsitek': 'arsitek',
        'kontraktor': 'contractor'
    };
    
    const kelompokValue = selectedKelompok ? kelompokMapping[selectedKelompok] : null;
    
    // Set hidden kelompok value
    const kelompokHidden = document.getElementById('kelompok_value');
    if (kelompokHidden) {
        kelompokHidden.value = kelompokValue || '';
    }
    
    // Filter tipe customer berdasarkan kelompok
    if (kelompokValue) {
        filterCustomerTypeByKelompok(kelompokValue);
        
        // Set judul modal
        const modalTitle = document.querySelector('#addCustomerModal .so-modal-header h3');
        if (modalTitle) {
            let title = 'Tambah Customer Baru';
            if (selectedKelompok === 'owner') title = 'Tambah Customer (Owner)';
            else if (selectedKelompok === 'arsitek') title = 'Tambah Customer (Arsitek/Consultant)';
            else if (selectedKelompok === 'kontraktor') title = 'Tambah Customer (Kontraktor)';
            modalTitle.textContent = title;
        }
    } else {
        // Reset filter (tampilkan semua tipe)
        resetCustomerTypeFilter();
        
        // Reset judul modal
        const modalTitle = document.querySelector('#addCustomerModal .so-modal-header h3');
        if (modalTitle) modalTitle.textContent = 'Tambah Customer Baru';
    }
    
    document.getElementById('addCustomerModal').classList.add('is-open');
    closeCustomerModal();
}

function resetAddCustomerFormErrors() {
    // Hapus class error dari semua field
    const errorFields = document.querySelectorAll('#addCustomerForm .form-control.error, #addCustomerForm .form-select.error');
    errorFields.forEach(field => {
        field.classList.remove('error');
    });
    
    // Reset nilai form
    document.getElementById('addCustomerForm').reset();
    document.getElementById('sbu_koordinator_id').value = '';
    
    // Reset kelompok hidden
    const kelompokHidden = document.getElementById('kelompok_value');
    if (kelompokHidden) kelompokHidden.value = '';
    
    // Reset dropdown kabupaten dan partner
    const kabupatenSelect = document.getElementById('kabupaten_select');
    if (kabupatenSelect) {
        kabupatenSelect.innerHTML = '<option value="">-- Pilih Provinsi Terlebih Dahulu --</option>';
        kabupatenSelect.disabled = true;
    }
    
    const partnerSelect = document.getElementById('partner_select');
    if (partnerSelect) {
        partnerSelect.innerHTML = '<option value="">-- Pilih Kabupaten/Kota Terlebih Dahulu --</option>';
        partnerSelect.disabled = true;
    }
    
    // Reset tipe customer ke default (tampilkan semua)
    resetCustomerTypeFilter();
    
    // Hapus tombol tambah partner jika ada
    const btnTambah = document.getElementById('btnTambahPartner');
    if (btnTambah) btnTambah.remove();
}

        function closeAddCustomerModal() {
            document.getElementById('addCustomerModal').classList.remove('is-open');
            document.getElementById('customer_name').required = false;
            document.getElementById('addCustomerForm').reset();
            // document.getElementById('sbu_koordinator_display').value = '';
            document.getElementById('sbu_koordinator_id').value = '';

              const stakeholderType = currentStakeholderType;
            openStakeholderModalByType(stakeholderType);
        }

        function closeAddCustomerModalOnOutsideClick(event) {
            if (event.target.id === 'addCustomerModal') {
                closeAddCustomerModal();

                  const stakeholderType = currentStakeholderType;
            openStakeholderModalByType(stakeholderType);
            }
        }
      function addCustomerToTable(customer) {
    const tbody = document.getElementById('customerTableBody');
    const emptyRow = tbody.querySelector('tr td[colspan="7"]');
    if (emptyRow) {
        emptyRow.closest('tr').remove();
    }
    
    // Format wilayah
    let wilayahFormatted = '-';
    let kodeWilayah = '';
    let partnerName = customer.partner?.nama_perusahaan || '-';
    let partnerId = customer.partner?.id || '';
    let sbuName = customer.sbu_koordinator?.nama_sbu || '-';
    let sbuId = customer.sbu_koordinator?.id || '';
    
    // Ambil kelompok dari customer type
    const customerKelompok = customer.kelompok || '';
    
    // Format kode wilayah dari partner
    if (customer.partner && customer.partner.kode_partner) {
        kodeWilayah = customer.partner.kode_partner.substring(0, 5);
        
        if (typeof wilayahData !== 'undefined' && wilayahData.length) {
            const kabupaten = wilayahData.find(w => w.id === kodeWilayah && w.tipe === 'kabkota');
            const provinsiCode = kodeWilayah.substring(0, 2);
            const provinsi = wilayahData.find(w => w.id === provinsiCode && w.tipe === 'provinsi');
            
            if (kabupaten && kabupaten.nama) {
                wilayahFormatted = `${kodeWilayah} - ${kabupaten.nama}`;
                if (provinsi && provinsi.nama) wilayahFormatted += `, ${provinsi.nama}`;
            } else if (provinsi && provinsi.nama) {
                wilayahFormatted = `${kodeWilayah} - ${provinsi.nama}`;
            } else {
                wilayahFormatted = `${kodeWilayah} - Wilayah tidak ditemukan`;
            }
        } else {
            wilayahFormatted = kodeWilayah;
        }
    }
    
    const newRow = document.createElement('tr');
    newRow.className = 'customer-row';
    newRow.setAttribute('data-id', customer.id);
    newRow.setAttribute('data-nama', (customer.company_name || customer.customer_name || '').toLowerCase());
    newRow.setAttribute('data-pic', (customer.customer_name || '').toLowerCase());
    newRow.setAttribute('data-type', (customer.customer_type?.name || '').toLowerCase());
    newRow.setAttribute('data-type-id', customer.customer_type_id || '');
    newRow.setAttribute('data-kelompok', customerKelompok.toLowerCase());  // <-- TAMBAHKAN INI
    newRow.setAttribute('data-partner', partnerName.toLowerCase());
    newRow.setAttribute('data-partner-id', partnerId);
    newRow.setAttribute('data-sbu', sbuName.toLowerCase());
    newRow.setAttribute('data-sbu-id', sbuId);
    newRow.setAttribute('data-wilayah', wilayahFormatted.toLowerCase());
    newRow.setAttribute('data-kode-wilayah', kodeWilayah);
    
    newRow.innerHTML = `
        <td style="padding: 12px 16px;">
            <strong>${escapeHtml(customer.company_name || customer.customer_name || '-')}</strong>
            <input type="hidden" class="customer-company-name" value="${escapeHtml(customer.company_name || customer.customer_name || '-')}">
        </td>
        <td style="padding: 12px 16px;">${escapeHtml(customer.customer_name || '-')}</td>
        <td style="padding: 12px 16px;">
            <span class="badge badge-default">${escapeHtml(customer.customer_type?.name || '-')}</span>
        </td>
        <td style="padding: 12px 16px;">${escapeHtml(partnerName)}</td>
        <td style="padding: 12px 16px;">${escapeHtml(sbuName)}</td>
        <td style="padding: 12px 16px;">
            <span class="text-xs">${escapeHtml(wilayahFormatted)}</span>
        </td>
        <td style="text-align: center;">
            <button type="button" 
                    class="modal-select-btn"
                    onclick="selectCustomer(
                        '${customer.id}',
                        '${escapeHtml(customer.company_name || customer.customer_name || '-')}',
                        '${escapeHtml(customer.customer_name || '-')}',
                        '${escapeHtml(customer.customer_type?.name || '-')}',
                        '${escapeHtml(partnerName)}',
                        '${partnerId}',
                        '${sbuId}',
                        '${escapeHtml(sbuName)}',
                        '${escapeHtml(wilayahFormatted)}',
                        '${kodeWilayah}'
                    )">
                Pilih
            </button>
        </td>
    `;
    
    tbody.appendChild(newRow);
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
        // Kirim dengan Ajax Customer Baru
      function submitCustomerForm(event) {
    event.preventDefault();
    
    // Ambil nilai dari setiap field
    const companyName = document.getElementById('company_name').value.trim();
    const customerName = document.getElementById('customer_name').value.trim();
    const tglLahir = document.getElementById('tgl_lahir').value.trim();
    const customerType = document.getElementById('customer_type_id').value;
    const address = document.getElementById('address').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const provinsi = document.getElementById('provinsi_select').value;
    const kabupaten = document.getElementById('kabupaten_select').value;
    const partnerSelect = document.getElementById('partner_select');
    const partnerId = partnerSelect ? partnerSelect.value : null;
    const sbuHidden = document.getElementById('sbu_koordinator_id');
    const sbuId = sbuHidden ? sbuHidden.value : null;
    
    // Array untuk menampung pesan error
    const errors = [];
    
    // Validasi (sama seperti sebelumnya)
    if (!companyName) {
        errors.push('❌ Nama Perusahaan harus diisi');
        document.getElementById('company_name').classList.add('error');
    } else {
        document.getElementById('company_name').classList.remove('error');
    }
    
    if (!customerName) {
        errors.push('❌ Nama Customer harus diisi');
        document.getElementById('customer_name').classList.add('error');
    } else {
        document.getElementById('customer_name').classList.remove('error');
    }
    
    if (!customerType) {
        errors.push('❌ Tipe Customer harus dipilih');
        document.getElementById('customer_type_id').classList.add('error');
    } else {
        document.getElementById('customer_type_id').classList.remove('error');
    }
    
    if (!address) {
        errors.push('❌ Alamat harus diisi');
        document.getElementById('address').classList.add('error');
    } else {
        document.getElementById('address').classList.remove('error');
    }
    
    if (!provinsi) {
        errors.push('❌ Provinsi harus dipilih');
        document.getElementById('provinsi_select').classList.add('error');
    } else {
        document.getElementById('provinsi_select').classList.remove('error');
    }
    
    if (!kabupaten) {
        errors.push('❌ Kabupaten/Kota harus dipilih');
        document.getElementById('kabupaten_select').classList.add('error');
    } else {
        document.getElementById('kabupaten_select').classList.remove('error');
    }
    
    if (!sbuId || sbuId === '') {
        errors.push('❌ SBU tidak ditemukan, silakan pilih provinsi terlebih dahulu');
        document.getElementById('sbu_display').classList.add('error');
    } else {
        document.getElementById('sbu_display').classList.remove('error');
    }
    
    if (!partnerId || partnerId === '') {
        errors.push('❌ Partner harus dipilih');
        const partnerSelectEl = document.getElementById('partner_select');
        if (partnerSelectEl) partnerSelectEl.classList.add('error');
    } else {
        const partnerSelectEl = document.getElementById('partner_select');
        if (partnerSelectEl) partnerSelectEl.classList.remove('error');
    }
    
    if (!email) {
        errors.push('❌ Email harus diisi');
        document.getElementById('email').classList.add('error');
    } else if (!isValidEmail(email)) {
        errors.push('❌ Format Email tidak valid (contoh: nama@domain.com)');
        document.getElementById('email').classList.add('error');
    } else {
        document.getElementById('email').classList.remove('error');
    }
    
    if (!phone) {
        errors.push('❌ Telepon harus diisi');
        document.getElementById('phone').classList.add('error');
    } else if (!isValidPhone(phone)) {
        errors.push('❌ Nomor Telepon tidak valid (minimal 10 digit, maksimal 14 digit)');
        document.getElementById('phone').classList.add('error');
    } else {
        document.getElementById('phone').classList.remove('error');
    }
    
    if (errors.length > 0) {
        let errorMessage = '⚠️ Mohon lengkapi data berikut:\n\n';
        errorMessage += errors.join('\n');
        alert(errorMessage);
        return;
    }
    
    const formData = new FormData(document.getElementById('addCustomerForm'));
    const submitBtn = event.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = 'Menyimpan...';
    submitBtn.disabled = true;
    
    // Ambil kelompok yang dipilih (dari hidden input)
    const selectedKelompok = document.getElementById('kelompok_value').value;
    
    fetch('{{ route("admin-proyek.customers.ajax-store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // 1. Tambahkan customer ke tabel customer modal (daftar pilihan)
            addCustomerToTable(data.customer);
            
            // 2. TUTUP modal add customer
            closeAddCustomerModal();
            
            // 3. BUKA KEMBALI modal pilih customer dengan filter yang sama
            // Ambil stakeholder type dari variabel global
            const stakeholderType = currentStakeholderType;
            openStakeholderModalByType(stakeholderType);
            
            // 4. Tampilkan notifikasi sukses
            alert('✅ Customer berhasil ditambahkan!');
        } else {
            alert('❌ Gagal: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ Terjadi kesalahan: ' + error.message);
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/;
    return emailRegex.test(email);
}

// Helper function untuk validasi nomor telepon
function isValidPhone(phone) {
    // Hanya angka, minimal 10 digit, maksimal 14 digit
    const phoneRegex = /^[0-9]{10,14}$/;
    // Hapus spasi, strip, atau karakter lain sebelum cek
    const cleanPhone = phone.replace(/[\s\-\(\)\+]/g, '');
    return phoneRegex.test(cleanPhone);
}
        // ================= SBU KOORDINATOR AUTO FILL =================
const sbuData = @json($sbuKoordinator ?? []);

// function fillSbuKoordinator() {
//     console.log('fillSbuKoordinator dipanggil'); // Untuk debug
    
//     const partnerSelect = document.getElementById('partner_id');
//     if (!partnerSelect) {
//         console.error('Partner select element not found!');
//         return;
//     }
    
//     const selectedOption = partnerSelect.options[partnerSelect.selectedIndex];
//     const sbuDisplay = document.getElementById('sbu_koordinator_display');
//     const sbuHidden = document.getElementById('sbu_koordinator_id');
    
//     if (!sbuDisplay || !sbuHidden) {
//         console.error('SBU elements not found!');
//         return;
//     }
    
//     // Ambil data-sbu dari option yang dipilih
//     const sbuId = selectedOption ? selectedOption.getAttribute('data-sbu') : null;
    
//     console.log('Selected partner:', selectedOption ? selectedOption.text : 'none');
//     console.log('SBU ID from data-sbu:', sbuId);
//     console.log('sbuData:', sbuData);
    
//     if (sbuId && sbuId !== '') {
//         // Cari SBU berdasarkan ID
//         const sbu = sbuData.find(s => s.id == sbuId);
        
//         if (sbu) {
//             console.log('Found SBU:', sbu);
//             // Gunakan field yang sesuai dengan struktur data SbuKoordinator
//             sbuDisplay.value = sbu.nama_sbu || sbu.name || 'SBU ' + sbuId;
//             sbuHidden.value = sbuId;
//         } else {
//             console.log('SBU not found in data, using ID only');
//             sbuDisplay.value = 'SBU ID: ' + sbuId;
//             sbuHidden.value = sbuId;
//         }
//     } else {
//         console.log('No SBU ID found');
//         sbuDisplay.value = '';
//         sbuHidden.value = '';
//     }
// }

// Event listener untuk partner select
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - setting up SBU listener');
    
    const partnerSelect = document.getElementById('partner_id');
    if (partnerSelect) {
        partnerSelect.addEventListener('change', fillSbuKoordinator);
        console.log('Event listener added to partner select');
        
        // Panggil sekali untuk mengisi jika ada nilai default
        if (partnerSelect.value) {
            fillSbuKoordinator();
        }
    } else {
        console.error('Partner select not found on DOM load');
    }
});

        // Validasi tanggal konstruksi
        const startDate = document.getElementById('estimate_const_start');
        const endDate = document.getElementById('estimate_const_end');
        const dateError = document.getElementById('date-error');

        function validateDates() {
            if (startDate.value && endDate.value) {
                if (endDate.value < startDate.value) {
                    endDate.classList.add('error');
                    dateError.classList.remove('hidden');
                    return false;
                } else {
                    endDate.classList.remove('error');
                    dateError.classList.add('hidden');
                    return true;
                }
            }
            return true;
        }

        if (startDate) startDate.addEventListener('change', validateDates);
        if (endDate) endDate.addEventListener('change', validateDates);

        document.querySelector('form').addEventListener('submit', function(e) {
            if (!validateDates()) {
                e.preventDefault();
                alert('Tanggal berakhir tidak boleh lebih kecil dari tanggal mulai!');
            }
        });

// BCI Functions
function updateBciStatus() {
    console.log('updateBciStatus dipanggil');
    
    const select = document.getElementById('bci_id');
    const statusSelect = document.getElementById('bci_status_id');
    
    console.log('select element:', select);
    console.log('statusSelect element:', statusSelect);
    
    if (!select || !statusSelect) {
        console.log('Element tidak ditemukan');
        return;
    }
    
    const selectedOption = select.options[select.selectedIndex];
    console.log('selectedOption:', selectedOption);
    console.log('selectedOption value:', selectedOption?.value);
    
    if (selectedOption && selectedOption.value) {
        const bciStageId = selectedOption.value;
        
        // Kosongkan dropdown status
        statusSelect.innerHTML = '<option value="">-- Pilih BCI Status --</option>';
        statusSelect.disabled = true;
        
        // Fetch data status dari server
        fetch(`/get-bci-status/${bciStageId}`)
            .then(response => response.json())
            .then(data => {
                console.log('Data status:', data);
                
                if (data.success && data.statuses && data.statuses.length > 0) {
                    statusSelect.disabled = false;
                    
                    data.statuses.forEach(status => {
                        const option = document.createElement('option');
                        option.value = status.id;
                        option.textContent = status.bci_status_name;
                        
                        // Set selected jika sesuai old value
                        const oldValue = '{{ old('bci_status_id') }}';
                        if (oldValue == status.id) {
                            option.selected = true;
                        }
                        
                        statusSelect.appendChild(option);
                    });
                    
                    console.log('Status options added:', data.statuses.length);
                } else {
                    statusSelect.innerHTML = '<option value="">-- Tidak ada status untuk stage ini --</option>';
                    statusSelect.disabled = true;
                }
            })
            .catch(error => {
                console.error('Error fetching BCI status:', error);
                statusSelect.innerHTML = '<option value="">-- Error loading status --</option>';
                statusSelect.disabled = true;
            });
    } else {
        statusSelect.innerHTML = '<option value="">-- Pilih BCI Stage Terlebih Dahulu --</option>';
        statusSelect.disabled = true;
        console.log('Tidak ada stage dipilih');
    }
}

// Event listener untuk BCI select
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded');
    const projectTypeSelect = document.getElementById('projectreg_type');
    const bciSection = document.getElementById('bci-information-section');
    
    // Setup BCI Status
    setTimeout(function() {
        const bciSelect = document.getElementById('bci_id');
        if (bciSelect) {
            console.log('bciSelect ditemukan, menambahkan event listener');
            
            bciSelect.addEventListener('change', function(e) {
                console.log('Event change triggered');
                updateBciStatus();
            });
            
            // Panggil sekali untuk mengisi jika ada old value
            if (bciSelect.value) {
                updateBciStatus();
            }
        } else {
            console.log('bciSelect tidak ditemukan');
        }
    }, 200);

    function toggleBCISection() {
        if (projectTypeSelect && bciSection) {
            if (projectTypeSelect.value === 'B') {
                bciSection.style.display = 'block';
                
                // Set required attribute untuk field BCI
                const bciId = document.getElementById('bci_id');
                const bciStatusId = document.getElementById('bci_status_id');
                
                if (bciId) bciId.setAttribute('required', 'required');
                if (bciStatusId) bciStatusId.setAttribute('required', 'required');
                
                // Trigger update status jika ada value
                if (bciId && bciId.value) {
                    updateBciStatus();
                }
            } else {
                bciSection.style.display = 'none';
                
                // Hapus required attribute untuk field BCI
                const bciId = document.getElementById('bci_id');
                const bciStatusId = document.getElementById('bci_status_id');
                
                if (bciId) {
                    bciId.removeAttribute('required');
                    bciId.value = '';
                }
                if (bciStatusId) {
                    bciStatusId.removeAttribute('required');
                    bciStatusId.innerHTML = '<option value="">-- Pilih BCI Stage Terlebih Dahulu --</option>';
                    bciStatusId.disabled = true;
                }
            }
        }
    }
    
    // Panggil saat halaman dimuat
    toggleBCISection();
    
    // Tambahkan event listener saat select berubah
    if (projectTypeSelect) {
        projectTypeSelect.addEventListener('change', toggleBCISection);
    }
});
// Data dari server
const wilayahData = @json($wilayah ?? []);
const partnersData = @json($partners ?? []);
const provinsiToSbu = @json($provinsiToSbu ?? []);

console.log('Wilayah Data:', wilayahData);
console.log('Partners Data:', partnersData);
console.log('SBU Data:', sbuData);

// ================= CASCADING DROPDOWN FUNCTIONS =================

// Step 1: Ketika Provinsi dipilih
function filterKabupatenByProvinsi(provinsiId) {
    const kabupatenSelect = document.getElementById('kabupaten_select');
    const sbuDisplay = document.getElementById('sbu_display');
    const sbuHidden = document.getElementById('sbu_koordinator_id');
    const partnerSelect = document.getElementById('partner_select');
    const partnerContent = document.getElementById('partner_content');
    
    // Reset
    kabupatenSelect.innerHTML = '<option value="">-- Pilih Kabupaten/Kota --</option>';
    partnerSelect.innerHTML = '<option value="">-- Pilih Kabupaten/Kota Terlebih Dahulu --</option>';
    partnerSelect.disabled = true;
    kabupatenSelect.disabled = true;
    
    // Hapus tombol tambah partner jika ada
    const existingBtn = document.getElementById('btnTambahPartner');
    if (existingBtn) existingBtn.remove();
    
    if (!provinsiId) {
        sbuDisplay.value = '';
        sbuHidden.value = '';
        return;
    }
    
    // Cari SBU berdasarkan provinsiId dari mapping provinsiToSbu
    const sbuData = provinsiToSbu[provinsiId];
    
    if (sbuData && sbuData.sbu_id) {
        sbuDisplay.value = sbuData.sbu_nama;
        sbuHidden.value = sbuData.sbu_id;
        console.log('SBU ditemukan:', sbuData.sbu_nama);
    } else {
        sbuDisplay.value = 'Provinsi tidak memiliki SBU';
        sbuHidden.value = '';
        console.log('Provinsi tidak memiliki SBU:', provinsiId);
    }
    
    // Ambil kabupaten/kota berdasarkan provinsi
    const provinsi = wilayahData.find(w => w.id == provinsiId);
    if (!provinsi) return;
    
    const provinsiCode = provinsi.id;
    const kabupatenList = wilayahData.filter(item => 
        (item.tipe === 'kabkota' || item.tipe === 'kota') && 
        item.id.startsWith(provinsiCode) && 
        item.id.length === 5
    );
    
    if (kabupatenList.length > 0) {
        kabupatenList.sort((a, b) => a.nama.localeCompare(b.nama));
        
        kabupatenList.forEach(kabupaten => {
            const option = document.createElement('option');
            option.value = kabupaten.id;
            option.textContent = kabupaten.nama;
            kabupatenSelect.appendChild(option);
        });
        
        kabupatenSelect.disabled = false;
    } else {
        kabupatenSelect.innerHTML = '<option value="">-- Tidak ada kabupaten/kota --</option>';
    }
}

// Step 2: Ketika Kabupaten/Kota dipilih, filter Partner
// Step 2: Ketika Kabupaten/Kota dipilih, filter Partner
function filterPartnerByKabupaten(kabupatenId) {
    const partnerSelect = document.getElementById('partner_select');
    const partnerContent = document.getElementById('partner_content');
    
    // Reset
    partnerSelect.innerHTML = '';
    partnerSelect.disabled = true;
    
    // Hapus tombol tambah partner jika ada
    const existingBtn = document.getElementById('btnTambahPartner');
    if (existingBtn) existingBtn.remove();
    
    if (!kabupatenId) return;
    
    // Gunakan partnersData dari global scope
    const partnerList = (typeof partnersData !== 'undefined' ? partnersData : [])
        .filter(partner => partner.kabupaten_id == kabupatenId);
    
    if (partnerList.length > 0) {
        // ADA PARTNER: tampilkan dropdown
        partnerList.forEach(partner => {
            const option = document.createElement('option');
            option.value = partner.id;
            option.textContent = partner.nama_perusahaan;
            partnerSelect.appendChild(option);
        });
        partnerSelect.disabled = false;
    } else {
        // TIDAK ADA PARTNER: tampilkan pesan dan tombol tambah
        const emptyOption = document.createElement('option');
        emptyOption.value = '';
        emptyOption.textContent = '-- Belum ada partner di wilayah ini --';
        partnerSelect.appendChild(emptyOption);
        partnerSelect.disabled = true;
        
        // Tambahkan tombol tambah partner
        const btnTambah = document.createElement('button');
        btnTambah.id = 'btnTambahPartner';
        btnTambah.type = 'button';
        btnTambah.className = 'mt-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm flex items-center gap-2 transition-colors';
        btnTambah.innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            + Tambah Partner Baru
        `;
        
        btnTambah.onclick = () => simpanPartnerTemporary(kabupatenId);
        partnerContent.appendChild(btnTambah);
    }
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    const provinsiSelect = document.getElementById('provinsi_select');
    const kabupatenSelect = document.getElementById('kabupaten_select');
    const partnerSelect = document.getElementById('partner_select');
    
    if (provinsiSelect) {
        provinsiSelect.addEventListener('change', function() {
            filterKabupatenByProvinsi(this.value);
        });
    }
    
    if (kabupatenSelect) {
        kabupatenSelect.addEventListener('change', function() {
            filterPartnerByKabupaten(this.value);
        });
    }
});

function simpanPartnerTemporary(kabupatenId) {
    const provinsiSelect = document.getElementById('provinsi_select');
    const kabupatenSelect = document.getElementById('kabupaten_select');
    const sbuHidden = document.getElementById('sbu_koordinator_id');
    const sbuDisplay = document.getElementById('sbu_display');
    
    if (!provinsiSelect.value) {
        alert('Pilih provinsi terlebih dahulu!');
        return;
    }
    
    if (!kabupatenId) {
        alert('Pilih kabupaten/kota terlebih dahulu!');
        return;
    }
    
    if (!sbuHidden.value) {
        alert('SBU tidak ditemukan!');
        return;
    }
    
    // Ambil nama kabupaten/kota yang dipilih
    const kabupatenSelectEl = document.getElementById('kabupaten_select');
    const kabupatenNama = kabupatenSelectEl.options[kabupatenSelectEl.selectedIndex]?.text || '';
    
    // Ambil nama SBU dari display
    const sbuNama = sbuDisplay.value || 'SBU ' + sbuHidden.value;
    
    // Format nama partner: Partner Temp (Nama Kabupaten/Kota) - Nama SBU
    const partnerNamaTemp = `Partner Temp (${kabupatenNama}) - ${sbuNama}`;
    
    const data = {
        provinsi_id: provinsiSelect.value,
        kabupaten_id: kabupatenId,
        sbu_koordinator_id: sbuHidden.value,
        nama_partner_temp: partnerNamaTemp,
        _token: '{{ csrf_token() }}'
    };
    
    const url = window.location.origin + '/partners/store-temporary';
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            const newPartner = result.partner;
            
            // ============ TAMBAHKAN KE partnersData ============
            // Cek apakah partnersData sudah ada
            if (typeof partnersData !== 'undefined') {
                // Hapus data lama yang mungkin duplikat
                const existingIndex = partnersData.findIndex(p => p.id === newPartner.id);
                if (existingIndex === -1) {
                    partnersData.push({
                        id: newPartner.id,
                        nama_perusahaan: newPartner.nama_perusahaan,
                        kabupaten_id: kabupatenId,
                        provinsi_id: provinsiSelect.value,
                        sbu_koordinator_id: sbuHidden.value
                    });
                }
            }
            
            // ============ UPDATE DROPDOWN PARTNER ============
            const partnerSelect = document.getElementById('partner_select');
            
            // Hapus option "Belum ada partner" jika ada
            if (partnerSelect.options.length === 1 && partnerSelect.options[0].value === '') {
                partnerSelect.innerHTML = '';
            }
            
            // Cek apakah option sudah ada
            let optionExists = false;
            for (let i = 0; i < partnerSelect.options.length; i++) {
                if (partnerSelect.options[i].value == newPartner.id) {
                    optionExists = true;
                    break;
                }
            }
            
            if (!optionExists) {
                const option = document.createElement('option');
                option.value = newPartner.id;
                option.textContent = newPartner.nama_perusahaan;
                partnerSelect.appendChild(option);
            }
            
            partnerSelect.value = newPartner.id;
            partnerSelect.disabled = false;
            
            // Hapus tombol tambah partner
            const btn = document.getElementById('btnTambahPartner');
            if (btn) btn.remove();
            
            alert('Partner temporary berhasil ditambahkan');
        } else {
            alert(result.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan: ' + error.message);
    });
}
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    const wilayahSelect = document.getElementById('kode-wilayah-select');
    const partnerSelect = document.getElementById('partner_wilayah_id');
    const loadingElement = document.getElementById('partner-wilayah-loading');
    const infoElement = document.getElementById('partner-wilayah-info');
    
    if (!wilayahSelect) return;
    
    
    // Event listener untuk perubahan wilayah
    wilayahSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const kodeWilayah = this.value;
        
        console.log('Selected wilayah:', kodeWilayah);
        checkPartnerByWilayah(kodeWilayah);
    });
    
    // Jika ada old value, cek langsung
    @if(old('kode_wilayah_id'))
        checkPartnerByWilayah('{{ old('kode_wilayah_id') }}');
    @endif
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('suggested_product')) {
        new TomSelect('#suggested_product', {
            maxItems: null,
            placeholder: 'Pilih produk yang disarankan...',
            closeAfterSelect: false,
            plugins: ['remove_button'],
            create: false,
            sortField: 'text',
            searchField: ['text'],
            searchDebounce: 300,
            maxOptions: null
        });
    }
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const wrapper = document.getElementById('custom-select-wrapper');
        const trigger = document.getElementById('custom-select-trigger');
        const optionsPanel = document.getElementById('custom-options');
        const searchInput = document.getElementById('search-options');
        const optionsList = document.getElementById('options-list');
        const hiddenInput = document.getElementById('selected-wilayah-input');
        const selectedText = trigger.querySelector('.selected-text');
        
        let currentSelected = hiddenInput.value;
        
        // Function to select an option
        function selectOption(optionElement) {
            // Remove selected class from all options
            document.querySelectorAll('.option-item').forEach(opt => {
                opt.classList.remove('selected');
            });
            
            // Add selected class to current option
            optionElement.classList.add('selected');
            
            // Update trigger text
            const optionText = optionElement.textContent;
            selectedText.textContent = optionText;
            
            // Update hidden input value
            const value = optionElement.getAttribute('data-value');
            hiddenInput.value = value;
            currentSelected = value;
            
            // Close dropdown
            optionsPanel.classList.remove('open');
            trigger.classList.remove('active');
            
            // Trigger change event if needed
            hiddenInput.dispatchEvent(new Event('change'));
        }
        
        // Toggle dropdown
        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            optionsPanel.classList.toggle('open');
            trigger.classList.toggle('active');
            
            if (optionsPanel.classList.contains('open')) {
                searchInput.focus();
                // Scroll to selected option
                const selectedOption = document.querySelector('.option-item.selected');
                if (selectedOption) {
                    selectedOption.scrollIntoView({ block: 'center' });
                }
            }
        });
        
        // Handle option selection
        document.querySelectorAll('.option-item').forEach(option => {
            option.addEventListener('click', function(e) {
                e.stopPropagation();
                selectOption(this);
            });
        });
        
        // Search functionality
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase().trim();
            const allOptions = document.querySelectorAll('.option-item');
            const groups = document.querySelectorAll('.option-group');
            
            let hasVisibleOptions = false;
            
            allOptions.forEach(option => {
                const optionText = option.textContent.toLowerCase();
                const province = option.getAttribute('data-province').toLowerCase();
                
                if (optionText.includes(searchTerm) || province.includes(searchTerm)) {
                    option.classList.remove('hidden');
                    hasVisibleOptions = true;
                } else {
                    option.classList.add('hidden');
                }
            });
            
            // Hide empty groups
            groups.forEach(group => {
                const visibleOptions = group.querySelectorAll('.option-item:not(.hidden)');
                if (visibleOptions.length === 0) {
                    group.style.display = 'none';
                } else {
                    group.style.display = 'block';
                }
            });
            
            // Show message if no results
            let noResultsMsg = document.getElementById('no-results-msg');
            if (!hasVisibleOptions) {
                if (!noResultsMsg) {
                    noResultsMsg = document.createElement('div');
                    noResultsMsg.id = 'no-results-msg';
                    noResultsMsg.className = 'no-results-message';
                    noResultsMsg.textContent = 'Tidak ada wilayah yang ditemukan';
                    noResultsMsg.style.padding = '1rem';
                    noResultsMsg.style.textAlign = 'center';
                    noResultsMsg.style.color = '#6b7280';
                    noResultsMsg.style.fontSize = '0.875rem';
                    optionsList.appendChild(noResultsMsg);
                }
                noResultsMsg.style.display = 'block';
            } else if (noResultsMsg) {
                noResultsMsg.style.display = 'none';
            }
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!wrapper.contains(e.target)) {
                optionsPanel.classList.remove('open');
                trigger.classList.remove('active');
            }
        });
        
        // Preselect if there's old value
        if (currentSelected) {
            const preselectedOption = document.querySelector(`.option-item[data-value="${currentSelected}"]`);
            if (preselectedOption) {
                selectOption(preselectedOption);
            }
        }
        
        // Error handling for validation
        const errorCheck = () => {
            const errorElement = document.querySelector('.invalid-feedback');
            if (errorElement && hiddenInput.value === '') {
                trigger.classList.add('error-border');
            } else {
                trigger.classList.remove('error-border');
            }
        };
        
        hiddenInput.addEventListener('change', errorCheck);
        errorCheck();
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gunakan hidden input dari custom select
    const hiddenWilayahInput = document.getElementById('selected-wilayah-input');
    const partnerSelect = document.getElementById('partner_wilayah_id');
    const loadingElement = document.getElementById('partner-wilayah-loading');
    const infoElement = document.getElementById('partner-wilayah-info');
    
    if (!hiddenWilayahInput) return;
    
    // Fungsi untuk cek partner berdasarkan kode wilayah
    function checkPartnerByWilayah(kodeWilayah) {
        if (!kodeWilayah) {
            partnerSelect.innerHTML = '<option value="">-- Pilih Wilayah Terlebih Dahulu --</option>';
            partnerSelect.disabled = true;
            infoElement.innerHTML = '';
            loadingElement.classList.add('hidden');
            return;
        }
        
        // Tampilkan loading
        loadingElement.classList.remove('hidden');
        partnerSelect.disabled = true;
        infoElement.innerHTML = '';
        
        // Fetch partner berdasarkan kode wilayah
        fetch(`/ajax/check-partner-by-wilayah/${kodeWilayah}`)
            .then(res => {
                if (!res.ok) throw new Error('Network response was not ok');
                return res.json();
            })
            .then(data => {
                loadingElement.classList.add('hidden');
                
                if (data.exists && data.partners && data.partners.length > 0) {
                    // Ada partner, tampilkan dropdown
                    partnerSelect.disabled = false;
                    partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
                    
                    data.partners.forEach(partner => {
                        const selected = (partner.id == '{{ old('partner_wilayah_id') }}') ? 'selected' : '';
                        partnerSelect.innerHTML += `
                            <option value="${partner.id}" ${selected}>
                                ${partner.kode_partner} - ${partner.nama_perusahaan}
                            </option>
                        `;
                    });
                    
                    infoElement.innerHTML = `
                        <span class="text-green-600">✓ Ditemukan ${data.partners.length} partner di wilayah ini</span>
                    `;
                } else {
                    // Tidak ada partner
                    partnerSelect.innerHTML = '<option value="">-- Tidak Ada Partner di Wilayah Ini --</option>';
                    partnerSelect.disabled = true;
                    infoElement.innerHTML = `
                        <span class="text-orange-500">⚠️ Belum ada partner terdaftar di wilayah ini</span>
                    `;
                }
            })
            .catch(err => {
                console.error('Error checking partner:', err);
                loadingElement.classList.add('hidden');
                partnerSelect.innerHTML = '<option value="">-- Error Memeriksa Partner --</option>';
                partnerSelect.disabled = true;
                infoElement.innerHTML = `
                    <span class="text-red-500">❌ Gagal memeriksa partner: ${err.message}</span>
                `;
            });
    }
    
    // Event listener untuk perubahan wilayah (dari hidden input custom select)
    hiddenWilayahInput.addEventListener('change', function() {
        const kodeWilayah = this.value;
        console.log('Selected wilayah (from hidden):', kodeWilayah);
        checkPartnerByWilayah(kodeWilayah);
    });
    
    // Jika ada old value, cek langsung
    @if(old('kode_wilayah_id'))
        // Set value ke hidden input dulu
        hiddenWilayahInput.value = '{{ old('kode_wilayah_id') }}';
        checkPartnerByWilayah('{{ old('kode_wilayah_id') }}');
    @endif
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const wrapper = document.getElementById('custom-multi-select-wrapper');
    const trigger = document.getElementById('custom-multi-select-trigger');
    const optionsPanel = document.getElementById('custom-multi-options');
    const searchInput = document.getElementById('multi-search-options');
    const optionsList = document.getElementById('multi-options-list');
    const selectedContainer = document.getElementById('selected-items-container');
    const hiddenContainer = document.getElementById('selected-values-container');
    
    let selectedValues = [];
    
    // Inisialisasi dari old values
    @if(old('suggested_product'))
        selectedValues = {!! json_encode(old('suggested_product')) !!};
    @endif
    
    // Function to update display
    function updateDisplay() {
        // Clear container
        selectedContainer.innerHTML = '';
        
        if (selectedValues.length === 0) {
            // Tampilkan placeholder
            const placeholder = document.createElement('span');
            placeholder.className = 'placeholder-text';
            placeholder.textContent = 'Pilih produk yang disarankan...';
            selectedContainer.appendChild(placeholder);
        } else {
            // Tampilkan badges
            selectedValues.forEach(value => {
                const badge = document.createElement('span');
                badge.className = 'selected-item-badge';
                badge.innerHTML = `
                    ${value}
                    <span class="remove-item" data-value="${value}">×</span>
                `;
                selectedContainer.appendChild(badge);
            });
        }
        
        // Update checkboxes
        document.querySelectorAll('.multi-option-item').forEach(item => {
            const checkbox = item.querySelector('.option-checkbox');
            const value = item.getAttribute('data-value');
            if (checkbox) {
                checkbox.checked = selectedValues.includes(value);
            }
        });
        
        // Update hidden inputs
        updateHiddenInputs();
    }
    
    // Function to update hidden inputs for form submission
    function updateHiddenInputs() {
        hiddenContainer.innerHTML = '';
        selectedValues.forEach(value => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'suggested_product[]';
            input.value = value;
            hiddenContainer.appendChild(input);
        });
    }
    
    // Function to add value
    function addValue(value, name) {
        if (!selectedValues.includes(value)) {
            selectedValues.push(value);
            updateDisplay();
        }
    }
    
    // Function to remove value
    function removeValue(value) {
        const index = selectedValues.indexOf(value);
        if (index > -1) {
            selectedValues.splice(index, 1);
            updateDisplay();
        }
    }
    
    // Toggle dropdown
    trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        optionsPanel.classList.toggle('open');
        trigger.classList.toggle('active');
        
        if (optionsPanel.classList.contains('open')) {
            searchInput.focus();
        }
    });
    
    // Handle option click (checkbox)
    document.querySelectorAll('.multi-option-item').forEach(option => {
        const checkbox = option.querySelector('.option-checkbox');
        const value = option.getAttribute('data-value');
        const name = option.getAttribute('data-name');
        
        // Click on entire option
        option.addEventListener('click', function(e) {
            // Prevent if clicking on checkbox (will trigger twice)
            if (e.target.type === 'checkbox') return;
            
            e.stopPropagation();
            if (checkbox.checked) {
                checkbox.checked = false;
                removeValue(value);
            } else {
                checkbox.checked = true;
                addValue(value, name);
            }
        });
        
        // Click on checkbox
        checkbox.addEventListener('click', function(e) {
            e.stopPropagation();
            if (this.checked) {
                addValue(value, name);
            } else {
                removeValue(value);
            }
        });
    });
    
    // Handle remove badge click (event delegation)
    selectedContainer.addEventListener('click', function(e) {
        const removeBtn = e.target.closest('.remove-item');
        if (removeBtn) {
            e.stopPropagation();
            const value = removeBtn.getAttribute('data-value');
            removeValue(value);
        }
    });
    
    // Search functionality
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        const allOptions = document.querySelectorAll('.multi-option-item');
        
        let hasVisibleOptions = false;
        
        allOptions.forEach(option => {
            const text = option.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                option.classList.remove('hidden');
                hasVisibleOptions = true;
            } else {
                option.classList.add('hidden');
            }
        });
        
        // Show message if no results
        let noResultsMsg = document.getElementById('multi-no-results-msg');
        if (!hasVisibleOptions) {
            if (!noResultsMsg) {
                noResultsMsg = document.createElement('div');
                noResultsMsg.id = 'multi-no-results-msg';
                noResultsMsg.style.padding = '1rem';
                noResultsMsg.style.textAlign = 'center';
                noResultsMsg.style.color = '#6b7280';
                noResultsMsg.style.fontSize = '0.875rem';
                noResultsMsg.textContent = 'Tidak ada produk yang ditemukan';
                optionsList.appendChild(noResultsMsg);
            }
            noResultsMsg.style.display = 'block';
        } else if (noResultsMsg) {
            noResultsMsg.style.display = 'none';
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!wrapper.contains(e.target)) {
            optionsPanel.classList.remove('open');
            trigger.classList.remove('active');
        }
    });
    
    // Initial display
    updateDisplay();
});
function filterCustomerTypeByKelompok(kelompokValue) {
    const typeSelect = document.getElementById('customer_type_id');
    if (!typeSelect) return;
    
    // Simpan data asli options jika belum
    if (!typeSelect.__originalOptions) {
        typeSelect.__originalOptions = [];
        for (let i = 0; i < typeSelect.options.length; i++) {
            typeSelect.__originalOptions.push({
                value: typeSelect.options[i].value,
                text: typeSelect.options[i].text,
                kelompok: typeSelect.options[i].getAttribute('data-kelompok')
            });
        }
    }
    
    // Reset dropdown
    typeSelect.innerHTML = '<option value="">-- Pilih Tipe --</option>';
    
    if (!kelompokValue) {
        typeSelect.disabled = true;
        return;
    }
    
    // Filter options berdasarkan kelompok
    let hasOptions = false;
    typeSelect.__originalOptions.forEach(opt => {
        if (opt.value && opt.kelompok === kelompokValue) {
            const option = document.createElement('option');
            option.value = opt.value;
            option.textContent = opt.text;
            typeSelect.appendChild(option);
            hasOptions = true;
        }
    });
    
    if (!hasOptions) {
        const option = document.createElement('option');
        option.value = '';
        option.textContent = '-- Tidak ada tipe untuk kelompok ini --';
        option.disabled = true;
        typeSelect.appendChild(option);
    }
    
    typeSelect.disabled = false;
}

// Fungsi untuk reset filter (tampilkan semua)
function resetCustomerTypeFilter() {
    const typeSelect = document.getElementById('customer_type_id');
    if (!typeSelect || !typeSelect.__originalOptions) return;
    
    typeSelect.innerHTML = '<option value="">-- Pilih Tipe --</option>';
    typeSelect.__originalOptions.forEach(opt => {
        if (opt.value) {
            const option = document.createElement('option');
            option.value = opt.value;
            option.textContent = opt.text;
            typeSelect.appendChild(option);
        }
    });
    typeSelect.disabled = false;
}
document.addEventListener('DOMContentLoaded', function() {
    // Ambil nilai wilayah yang sudah tersimpan
    const selectedWilayahId = document.getElementById('selected-wilayah-input').value;
    
    // Jika ada wilayah yang sudah dipilih, langsung cari partner
    if (selectedWilayahId) {
        loadPartnerByWilayah(selectedWilayahId);
    }
});

function loadPartnerByWilayah(kodeWilayah) {
    const partnerSelect = document.getElementById('partner_wilayah_id');
    const loadingElement = document.getElementById('partner-wilayah-loading');
    const infoElement = document.getElementById('partner-wilayah-info');
    
    if (!kodeWilayah) {
        partnerSelect.innerHTML = '<option value="">-- Pilih Wilayah Terlebih Dahulu --</option>';
        partnerSelect.disabled = true;
        return;
    }
    
    // Tampilkan loading
    if (loadingElement) loadingElement.classList.remove('hidden');
    partnerSelect.disabled = true;
    if (infoElement) infoElement.innerHTML = '';
    
    // Fetch partner berdasarkan kode wilayah
    fetch(`/ajax/check-partner-by-wilayah/${kodeWilayah}`)
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.json();
        })
        .then(data => {
            if (loadingElement) loadingElement.classList.add('hidden');
            
            if (data.exists && data.partners && data.partners.length > 0) {
                partnerSelect.disabled = false;
                partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
                
                data.partners.forEach(partner => {
                    const selected = (partner.id == '{{ old('partner_wilayah_id', $requestData->partner_wilayah_id ?? '') }}') ? 'selected' : '';
                    partnerSelect.innerHTML += `
                        <option value="${partner.id}" ${selected}>
                            ${partner.kode_partner || ''} - ${partner.nama_perusahaan}
                        </option>
                    `;
                });
                
                if (infoElement) {
                    infoElement.innerHTML = `<span class="text-green-600 text-xs">✓ Ditemukan ${data.partners.length} partner di wilayah ini</span>`;
                }
            } else {
                partnerSelect.innerHTML = '<option value="">-- Tidak Ada Partner di Wilayah Ini --</option>';
                partnerSelect.disabled = true;
                if (infoElement) {
                    infoElement.innerHTML = `<span class="text-orange-500 text-xs">⚠️ Belum ada partner terdaftar di wilayah ini</span>`;
                }
            }
        })
        .catch(err => {
            console.error('Error checking partner:', err);
            if (loadingElement) loadingElement.classList.add('hidden');
            partnerSelect.innerHTML = '<option value="">-- Error Memeriksa Partner --</option>';
            partnerSelect.disabled = true;
            if (infoElement) {
                infoElement.innerHTML = `<span class="text-red-500 text-xs">❌ Gagal memeriksa partner</span>`;
            }
        });
}

// Juga panggil saat wilayah berubah (jika user ganti wilayah)
document.getElementById('selected-wilayah-input')?.addEventListener('change', function() {
    loadPartnerByWilayah(this.value);
});
</script>
    @endpush
</x-app-layout>