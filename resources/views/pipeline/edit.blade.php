<x-app-layout>
    <input type="hidden" id="selectedPartnerId" value="{{ $pipeline->partner_id ?? '' }}">
    <style>
        .modal-search-section {
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    background: white;
    position: sticky;
    top: 0;
    z-index: 10;
}

.modal-search-wrapper {
    position: relative;
    flex: 1;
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
        .req { color: #ef4444; }
        .form-input {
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

.form-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
}
        #stakeholder_select option[data-is-new="true"] {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%) !important;
    border-left: 3px solid #0ea5e9 !important;
    font-weight: 500 !important;
    color: #0c4a6e !important;
}

#stakeholder_select option[data-is-new="true"]:hover {
    background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%) !important;
}
.btn-add-customer {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 200;
    font-size:14px;
    transition: transform 0.2s, box-shadow 0.2s;
}

.btn-add-customer:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

/* Modal Styles */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
}

.modal-container {
    position: relative;
    background: white;
    border-radius: 24px;
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-bottom: none;
}

.modal-title {
    font-size: 18px;
    font-weight: 600;
    color: white;
    margin: 0;
}

.modal-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 999px;
    font-size: 20px;
    cursor: pointer;
    color: white;
    transition: all 0.2s;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
    color: white;
}

.modal-body {
    padding: 28px 24px;
    max-height: calc(90vh - 140px);
    overflow-y: auto;
    background: #ffffff;
}

/* Scrollbar styling untuk modal body */
.modal-body::-webkit-scrollbar {
    width: 6px;
}

.modal-body::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    padding: 16px 24px;
    border-top: 1px solid #f0f0f0;
    background: #fafafa;
}

/* Button styles dalam modal */
.modal-footer .btn-secondary {
    padding: 10px 20px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 500;
    font-size: 14px;
    color: #64748b;
    transition: all 0.2s;
}

.modal-footer .btn-secondary:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #475569;
}

.modal-footer .btn-primary {
    padding: 10px 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.2s;
}

.modal-footer .btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.modal-footer .btn-primary:active {
    transform: translateY(0);
}
.multi-select-container {
    position: relative;
    width: 100%;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    background: #fff;
    transition: all 0.15s;
}

.multi-select-container:focus-within {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
}

.multi-select-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    padding: 8px;
    min-height: 44px;
    border-bottom: 1px solid #e2e8f0;
}

.multi-select-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 8px 4px 12px;
    background: #e0e7ff;
    color: #1e40af;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
}

.multi-select-tag-remove {
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.1);
    color: #1e40af;
    font-size: 14px;
    font-weight: bold;
}

.multi-select-tag-remove:hover {
    background: rgba(0, 0, 0, 0.2);
}

.multi-select-trigger {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    cursor: pointer;
}

.multi-select-placeholder {
    color: #3b82f6;
    font-size: 13px;
    font-weight: 500;
}

.multi-select-arrow {
    color: #94a3b8;
    font-size: 10px;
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
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    z-index: 100;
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
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 13px;
    outline: none;
}

.multi-select-search-input:focus {
    border-color: #3b82f6;
}

.multi-select-options {
    max-height: 250px;
    overflow-y: auto;
}

.multi-select-option {
    padding: 10px 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}

.multi-select-option:hover {
    background: #f8fafc;
}

.multi-select-option input {
    margin: 0;
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.multi-select-option label {
    cursor: pointer;
    font-size: 14px;
    color: #1e293b;
    margin: 0;
    flex: 1;
}
</style>
    <style>
        /* Copy semua style dari _form.blade.php yang sudah kita buat sebelumnya */
        .form-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; margin-bottom: 20px; }
        .form-section-header { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9; }
        .form-section-icon { width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .form-section-title { font-size: 15px; font-weight: 700; color: #1e293b; }
        .form-section-subtitle { font-size: 12px; color: #94a3b8; margin-top: 1px; }
        .form-label { font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 4px; display: block; }
        .form-control { width: 100%; height: 40px; padding: 0 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; color: #1e293b; background: #fff; transition: all 0.15s; outline: none; }
        .form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12); }
        .form-control.error { border-color: #dc2626; }
        .form-textarea { width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; color: #1e293b; background: #fff; transition: all 0.15s; outline: none; min-height: 80px; }
        .form-select { width: 100%; height: 40px; padding: 0 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13.5px; color: #1e293b; background: #fff; transition: all 0.15s; outline: none; cursor: pointer; }
        .items-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .items-table th { padding: 10px 12px; background: #f8fafc; color: #64748b; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px; border-bottom: 1px solid #e2e8f0; }
        .items-table td { padding: 8px 12px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .btn-add-item { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 8px; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer; }
        .btn-remove-item { color: #dc2626; background: #fef2f2; border: none; border-radius: 6px; padding: 4px 8px; font-size: 12px; cursor: pointer; }
        .badge { display: inline-flex; align-items: center; padding: 4px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge-primary { background: #dbeafe; color: #1e40af; }
        .badge-success { background: #dcfce7; color: #14532d; }
        .badge-warning { background: #fef9c3; color: #854d0e; }

/* Modal Styles */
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
    overflow-y: hidden;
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

/* Search Section */
.modal-search-section {
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    background: white;
}

.modal-search-section .flex {
    display: flex;
    gap: 16px;
    align-items: center;
}

.modal-search-section .form-control {
    height: 42px;
    padding: 0 16px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    color: #1e293b;
    background: #fff;
    transition: all 0.2s;
    outline: none;
}

.modal-search-section .form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.modal-search-section .form-select {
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

/* Table Styles */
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
/* Modal Footer Buttons */
.modal-footer-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    border-radius: 0 0 16px 16px;
}

.btn-modal-cancel {
    padding: 8px 20px;
    background: white;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-modal-cancel:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
    transform: translateY(-1px);
}

.btn-modal-save {
    padding: 8px 24px;
    background: #2563eb;
    border: none;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    color: white;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.btn-modal-save:hover {
    background: #1d4ed8;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.btn-modal-save:active {
    transform: translateY(0);
}
    </style>

    <div class="container mx-auto px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Edit Pipeline</h1>
            <a href="{{ route('pipeline.show', $pipeline->slug) }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                Batal
            </a>
        </div>

        <form action="{{ route('pipeline.update', $pipeline->pipeline_id) }}" 
              method="POST" 
              enctype="multipart/form-data"
              id="pipeline-form">
            @csrf
            @method('PUT')

             <input type="hidden" name="cust_id" value="{{ $pipeline->cust_id }}">
{{-- INFORMASI PIPELINE & PROYEK (DIGABUNG) --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #e0f2fe; color: #0369a1;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Informasi Proyek</h3>
            <p class="form-section-subtitle">Data lengkap proyek</p>
        </div>
    </div>

    {{-- BARIS 1: Pipeline Code, Pipeline Name, Status Pipeline (3 kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="form-label">Kode Proyek<span class="text-red-500">*</span></label>
            <input type="text" 
                   name="pipeline_code" 
                   value="{{ $pipeline_code ?? $pipeline->pipeline_code ?? '' }}"
                   class="form-control bg-gray-100 @error('pipeline_code') error @enderror"
                   readonly required>
            @error('pipeline_code')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Nama Proyek<span class="text-red-500">*</span></label>
            <input type="text" 
                   name="pipeline_name" 
                   value="{{ old('pipeline_name', $pipeline->pipeline_name ?? '') }}"
                   class="form-control @error('pipeline_name') error @enderror"
                   placeholder="Masukkan nama pipeline"
                   required>
            @error('pipeline_name')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Status Proyek <span class="text-red-500">*</span></label>
            <select name="status" class="form-select @error('status') error @enderror" required>
                <option value="new" {{ old('status', $pipeline->pipeline_status ?? 'new') == 'new' ? 'selected' : '' }}>New</option>
                <option value="on_proses" {{ old('status', $pipeline->pipeline_status ?? '') == 'on_proses' ? 'selected' : '' }}>On Proses</option>
                <option value="on_hold" {{ old('status', $pipeline->pipeline_status ?? '') == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                <option value="complete" {{ old('status', $pipeline->pipeline_status ?? '') == 'complete' ? 'selected' : '' }}>Complete</option>
            </select>
            @error('status')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- GARIS PEMISAH --}}
    <div class="border-t border-gray-200 my-6"></div>

    {{-- BARIS 2: Wilayah Proyek, Alamat Proyek, Info Proyek (3 kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="form-label">Wilayah Proyek</label>
            <select name="kode_wilayah_id" 
                    id="wilayah-select" 
                    class="form-select @error('kode_wilayah_id') error @enderror">
                <option value="">-- Pilih Wilayah --</option>
                @foreach($wilayah as $w)
                    @php
                        $kodeProvinsi = substr($w->id, 0, 2);
                        $provinsi = \App\Models\WilayahIndo::where('id', $kodeProvinsi)->where('tipe', 'provinsi')->first();
                        $namaProvinsi = $provinsi ? $provinsi->nama : '';
                        $displayName = $w->id;
                        if ($w->nama) $displayName .= ' - ' . $w->nama;
                        if ($namaProvinsi) $displayName .= ', ' . $namaProvinsi;
                    @endphp
                    <option value="{{ $w->id }}" {{ old('kode_wilayah_id', $pipeline->kode_wilayah_id ?? '') == $w->id ? 'selected' : '' }}>
                        {{ $displayName }}
                    </option>
                @endforeach
            </select>
            @error('kode_wilayah_id')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Alamat Proyek</label>
            <textarea name="alamat_proyek" 
                      rows="2" 
                      class="form-textarea @error('alamat_proyek') error @enderror" 
                      placeholder="Alamat lengkap proyek">{{ old('alamat_proyek', $pipeline->alamat_proyek ?? '') }}</textarea>
            @error('alamat_proyek')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Sumber Informasi Proyek<span class="text-red-500">*</span></label>
            <select name="projectreg_type" class="form-select @error('projectreg_type') error @enderror" required>
                <option value="">-- Pilih Sumber Informasi Proyek --</option>
                <option value="B" {{ old('projectreg_type', $pipeline->projectreg_type ?? '') == 'B' ? 'selected' : '' }}>BCI - Asia</option>
                <option value="L" {{ old('projectreg_type', $pipeline->projectreg_type ?? '') == 'L' ? 'selected' : '' }}>LPSE</option>
                <option value="S" {{ old('projectreg_type', $pipeline->projectreg_type ?? '') == 'S' ? 'selected' : '' }}>Sosial Media</option>
                <option value="W" {{ old('projectreg_type', $pipeline->projectreg_type ?? '') == 'W' ? 'selected' : '' }}>Website</option>
                <option value="O" {{ old('projectreg_type', $pipeline->projectreg_type ?? '') == 'O' ? 'selected' : '' }}>Other</option>
            </select>
            @error('projectreg_type')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- GARIS PEMISAH --}}
    <div class="border-t border-gray-200 my-6"></div>

    {{-- BARIS 3: Estimasi Project Value, Luas Proyek (2 kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="form-label">Estimasi Nilai Proyek</label>
            <div class="relative">
                <input type="text" 
                       id="estimate_value_display"
                       value="{{ old('estimate_value', $pipeline->estimate_value ?? '') ? 'Rp ' . number_format($pipeline->estimate_value, 0, ',', '.') : '' }}"
                       class="form-control @error('estimate_value') error @enderror"
                       placeholder="Rp 0"
                       oninput="formatRupiahDisplay(this)">
                <input type="hidden" 
                       name="estimate_value" 
                       id="estimate_value"
                       value="{{ old('estimate_value', $pipeline->estimate_value ?? '') }}">
            </div>
            @error('estimate_value')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Luas Proyek</label>
            <div class="relative">
                <input type="text" 
                       name="luas_proyek" 
                       id="luas_proyek" 
                       value="{{ old('luas_proyek', $pipeline->luas_proyek ?? '') }}" 
                       class="form-control @error('luas_proyek') error @enderror" 
                       placeholder="Masukkan luas proyek">
                <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 pointer-events-none">m²</span>
            </div>
            @error('luas_proyek')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- GARIS PEMISAH --}}
    <div class="border-t border-gray-200 my-6"></div>

    {{-- BARIS 4: Estimate Construction Start, Estimate Construction End, Due Date Proyek (3 kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="form-label">Estimasi Tanggal Mulai Konstruksi</label>
            <input type="date" 
                   name="estimate_const_start" 
                   value="{{ old('estimate_const_start', isset($pipeline->estimate_const_start) ? \Carbon\Carbon::parse($pipeline->estimate_const_start)->format('Y-m-d') : '') }}"
                   class="form-control @error('estimate_const_start') error @enderror">
            @error('estimate_const_start')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Estimasi Tanggal Berakhir Konstruksi</label>
            <input type="date" 
                   name="estimate_const_end" 
                   value="{{ old('estimate_const_end', isset($pipeline->estimate_const_end) ? \Carbon\Carbon::parse($pipeline->estimate_const_end)->format('Y-m-d') : '') }}"
                   class="form-control @error('estimate_const_end') error @enderror">
            @error('estimate_const_end')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Estimasi Kirim Barang (Due Date)</label>
            <input type="date" 
                   name="due_date_proyek" 
                   class="form-control w-full"
                   value="{{ old('due_date_proyek', isset($pipeline->due_date_proyek) ? \Carbon\Carbon::parse($pipeline->due_date_proyek)->format('Y-m-d') : '') }}">
            @error('due_date_proyek')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- GARIS PEMISAH --}}
    <div class="border-t border-gray-200 my-6"></div>

    {{-- BARIS 5: Suggested Product & Catatan (2 kolom) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="form-label">Produk Disarankan</label>
            
            <select name="suggested_product[]" 
                    id="suggested_product_original" 
                    multiple 
                    style="display: none;">
                @foreach($products as $product)
                    @php
                        $selectedProducts = explode(',', $pipeline->suggested_product ?? '');
                        $selectedProducts = array_map('trim', $selectedProducts);
                    @endphp
                    <option value="{{ $product->nama_produk }}" 
                            {{ in_array($product->nama_produk, $selectedProducts) ? 'selected' : '' }}>
                        {{ $product->nama_produk }}
                    </option>
                @endforeach
            </select>
            
            <div class="multi-select-container" id="multiSelectContainer">
                <div class="multi-select-tags" id="multiSelectTags"></div>
                <div class="multi-select-trigger" id="multiSelectTrigger">
                    <span class="multi-select-placeholder">+ Tambah Produk</span>
                    <span class="multi-select-arrow">▼</span>
                </div>
                
                <div class="multi-select-dropdown" id="multiSelectDropdown">
                    <div class="multi-select-search">
                        <input type="text" id="multiSelectSearch" placeholder="Cari produk..." class="multi-select-search-input">
                    </div>
                    <div class="multi-select-options" id="multiSelectOptions">
                        @foreach($products as $product)
                            <div class="multi-select-option" data-value="{{ $product->nama_produk }}">
                                <input type="checkbox" class="multi-select-checkbox" value="{{ $product->nama_produk }}" id="opt_{{ $loop->index }}">
                                <label for="opt_{{ $loop->index }}">{{ $product->nama_produk }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            @error('suggested_product')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Catatan</label>
            <textarea name="catatan" 
                      rows="3" 
                      class="form-textarea @error('catatan') error @enderror" 
                      placeholder="Tambahkan catatan untuk pipeline ini...">{{ old('catatan', $pipeline->catatan ?? '') }}</textarea>
            @error('catatan')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- GARIS PEMISAH --}}
    <div class="border-t border-gray-200 my-6"></div>

   {{-- BARIS 6: Collaboration (1 kolom) --}}
<div>
    <label class="form-label">Kolaborasi</label>
    <div class="flex items-center gap-4 mt-2">
        <label class="inline-flex items-center">
            <input type="radio" name="collaboration" value="C" class="form-radio"
                {{ old('collaboration', $pipeline->collaboration ?? '') == 'C' ? 'checked' : '' }}
                onclick="return false;">
            <span class="ml-2 text-sm text-gray-700">Kolaborasi (C)</span>
        </label>
        <label class="inline-flex items-center">
            <input type="radio" name="collaboration" value="N" class="form-radio"
                {{ old('collaboration', $pipeline->collaboration ?? 'N') == 'N' ? 'checked' : '' }}
                onclick="return false;">
            <span class="ml-2 text-sm text-gray-700">Tidak (N)</span>
        </label>
    </div>
    
    {{-- Hidden field untuk tetap mengirim nilai saat tidak bisa diubah --}}
    <input type="hidden" name="collaboration" value="{{ old('collaboration', $pipeline->collaboration ?? 'N') }}">
    
    @error('collaboration')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>
</div>
   {{-- BCI Information --}}
@if($pipeline->projectreg_type == 'B')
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
        <div>
            <label class="form-label">BCI ID (Manual)</label>
            <input type="text" name="bci_id_manual" value="{{ old('bci_id_manual', $pipeline->bci_id) }}" class="form-control">
        </div>
        <div>
            <label class="form-label">BCI Stage <span class="text-red-500">*</span></label>
            <select name="bci_id" id="bci_id" class="form-select" required>
                <option value="">-- Pilih BCI Stage --</option>
                @foreach($bciList as $bci)
                    <option value="{{ $bci->id }}" 
                            data-stage="{{ $bci->bci_stage }}"
                            data-status="{{ $bci->bci_status }}"
                            data-warna="{{ $bci->warna }}"
                            {{ $pipeline->bci_stage_id == $bci->id ? 'selected' : '' }}>
                        {{ $bci->bci_stage }}% - {{ $bci->bci_status }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">BCI Status</label>
            <input type="text" id="bci_status_display" class="form-control bg-gray-100" readonly 
                   value="{{ $pipeline->bci ? $pipeline->bci->bci_status . ' (' . $pipeline->bci->bci_stage . '%)' : '' }}">
        </div>
    </div>
</div>
@endif

          {{-- Pipeline Items --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-semibold text-gray-800">Detail Produk</h3>
                <p class="text-xs text-gray-500">Produk-produk dalam pipeline</p>
            </div>
        </div>
    </div>

    @if($pipeline->items && $pipeline->items->count() > 0)
    <div class="p-4">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Produk</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Price List</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">HPP</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon %</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon Rp</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($pipeline->items as $index => $item)
                    @php
                        $product = \App\Models\Product::find($item->product_id);
                        $hpp = $product->hpp ?? $item->hpp ?? 0;
                        $priceList = $item->harga ?? 0;
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-500 text-center">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 text-sm font-mono text-gray-600">{{ $item->kode_produk ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-800">{{ $item->nama_produk }}</span>
                                @if($product && $product->tipe_produk == 'main')
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-blue-100 text-blue-700">Main</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $item->unit ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $item->kategori ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-right font-medium">Rp {{ number_format($priceList, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm text-right text-gray-600">Rp {{ number_format($hpp, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm text-right">{{ $item->diskon_persen ? number_format($item->diskon_persen, 0) . '%' : '0%' }}</td>
                        <td class="px-4 py-3 text-sm text-right">{{ $item->diskon_nominal ? 'Rp ' . number_format($item->diskon_nominal, 0, ',', '.') : 'Rp 0' }}</td>
                        <td class="px-4 py-3 text-sm text-right font-medium">{{ number_format($item->qty, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm text-right font-semibold text-blue-700">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Summary --}}
    <div class="border-t border-gray-100 bg-gray-50/30 px-6 py-4">
        <div class="flex justify-end">
            <div class="w-96 space-y-2">
                <div class="flex justify-between items-center py-1">
                    <span class="text-sm text-gray-600">Subtotal</span>
                    <span class="text-sm font-medium text-gray-800">Rp {{ number_format($pipeline->items->sum('jumlah'), 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center py-1">
                    <span class="text-sm text-gray-600">Total Diskon</span>
                    <span class="text-sm font-medium text-red-600">- Rp {{ number_format($pipeline->diskon ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-gray-200">
                    <span class="text-sm text-gray-600">PPN (11%)</span>
                    <span class="text-sm font-medium text-gray-800">Rp {{ number_format($pipeline->ppn_persen ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center pt-2 mt-1 border-t-2 border-gray-300">
                    <span class="text-base font-bold text-gray-800">Total</span>
                    <span class="text-lg font-bold text-blue-700">Rp {{ number_format($pipeline->jumlah ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="p-8 text-center">
        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gray-100 flex items-center justify-center">
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </div>
        <p class="text-gray-500 text-sm">Belum ada item dalam pipeline</p>
    </div>
    @endif
</div>
{{-- Pipeline Stakeholders --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #fef9c3; color: #854d0e;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Stakeholders</h3>
            <p class="form-section-subtitle">Para pemangku kepentingan dalam pipeline (Owner, Arsitek, Kontraktor)</p>
        </div>
    </div>

    @php
    function formatWilayahDisplay($customer) {
        if (!$customer || !$customer->partner || !$customer->partner->kode_partner) return '-';
        
        $kodePartner = $customer->partner->kode_partner;
        $kodeKabupaten = substr($kodePartner, 0, 5);
        $kodeProvinsi = substr($kodePartner, 0, 2);
        
        $kabupaten = \App\Models\WilayahIndo::where('id', $kodeKabupaten)->first();
        $provinsi = \App\Models\WilayahIndo::where('id', $kodeProvinsi)->where('tipe', 'provinsi')->first();
        
        $text = $kodeKabupaten;
        if ($kabupaten) {
            $text .= ' - ' . $kabupaten->nama;
            if ($provinsi) {
                $text .= ', ' . $provinsi->nama;
            }
        }
        return $text;
    }
@endphp

    {{-- ========== 1. OWNER TABLE ========== --}}
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-indigo-50 px-4 py-2 border-b flex justify-between items-center">
            <h4 class="font-semibold text-gray-800">Owner / Pemilik Proyek</h4>
            <button type="button" class="btn-add-item py-1 px-3 text-xs" onclick="openModalOwner()">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                + Tambah Owner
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
                    @php $ownerCounter = 0; @endphp
                    @foreach($stakeholders as $stakeholder)
                        @php
                            $customerKelompok = $stakeholder->customer->customerType->kelompok ?? '';
                        @endphp
                        @if($customerKelompok === 'owner')
                            @php $ownerCounter++; @endphp
                            <tr id="stakeholder-owner-row-{{ $ownerCounter }}" data-cust-id="{{ $stakeholder->cust_id }}">
                                <td class="text-center">{{ $ownerCounter }}</td>
                                <td>
                                    <input type="hidden" name="stakeholders[owner][{{ $ownerCounter }}][cust_id]" value="{{ $stakeholder->cust_id }}">
                                    <span class="stakeholder-text">{{ $stakeholder->customer->company_name ?? $stakeholder->customer->customer_name ?? '-' }}</span>
                                </td>
                                <td><span class="stakeholder-text">{{ $stakeholder->customer->customer_name ?? '-' }}</span></td>
                                <td><span class="stakeholder-text">{{ $stakeholder->customer->partner->nama_perusahaan ?? '-' }}</span></td>
                                <td><span class="stakeholder-text">{{ $stakeholder->customer->sbuKoordinator->nama_sbu ?? '-' }}</span></td>
                               <td class="text-center">
    <span class="stakeholder-text">{{ formatWilayahDisplay($stakeholder->customer) }}</span>
</td>
                                <td class="text-center">
                                    <button type="button" class="btn-remove-item" onclick="removeStakeholderRow(this, 'owner', {{ $ownerCounter }}, '{{ $stakeholder->cust_id }}')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========== 2. ARSITEK / CONSULTANT TABLE ========== --}}
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-emerald-50 px-4 py-2 border-b flex justify-between items-center">
            <h4 class="font-semibold text-gray-800">Arsitek / Consultant</h4>
            <button type="button" class="btn-add-item py-1 px-3 text-xs" onclick="openModalArsitek()">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                + Tambah Arsitek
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
                    @php $arsitekCounter = 0; @endphp
                    @foreach($stakeholders as $stakeholder)
                        @php
                            $customerKelompok = $stakeholder->customer->customerType->kelompok ?? '';
                        @endphp
                        @if($customerKelompok === 'arsitek')
                            @php $arsitekCounter++; @endphp
                            <tr id="stakeholder-arsitek-row-{{ $arsitekCounter }}" data-cust-id="{{ $stakeholder->cust_id }}">
                                <td class="text-center">{{ $arsitekCounter }}</td>
                                <td>
                                    <input type="hidden" name="stakeholders[arsitek][{{ $arsitekCounter }}][cust_id]" value="{{ $stakeholder->cust_id }}">
                                    <span class="stakeholder-text">{{ $stakeholder->customer->company_name ?? $stakeholder->customer->customer_name ?? '-' }}</span>
                                </td>
                                <td><span class="stakeholder-text">{{ $stakeholder->customer->customer_name ?? '-' }}</span></td>
                                <td><span class="stakeholder-text">{{ $stakeholder->customer->partner->nama_perusahaan ?? '-' }}</span></td>
                                <td><span class="stakeholder-text">{{ $stakeholder->customer->sbuKoordinator->nama_sbu ?? '-' }}</span></td>
                              <td class="text-center">
    <span class="stakeholder-text">{{ formatWilayahDisplay($stakeholder->customer) }}</span>
</td>
                                <td class="text-center">
                                    <button type="button" class="btn-remove-item" onclick="removeStakeholderRow(this, 'arsitek', {{ $arsitekCounter }}, '{{ $stakeholder->cust_id }}')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ========== 3. KONTRAKTOR TABLE ========== --}}
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-amber-50 px-4 py-2 border-b flex justify-between items-center">
            <h4 class="font-semibold text-gray-800">Kontraktor</h4>
            <button type="button" class="btn-add-item py-1 px-3 text-xs" onclick="openModalKontraktor()">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                + Tambah Kontraktor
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
                    @php $kontraktorCounter = 0; @endphp
                    @foreach($stakeholders as $stakeholder)
                        @php
                            $customerKelompok = $stakeholder->customer->customerType->kelompok ?? '';
                        @endphp
                        @if($customerKelompok === 'contractor')
                            @php $kontraktorCounter++; @endphp
                            <tr id="stakeholder-kontraktor-row-{{ $kontraktorCounter }}" data-cust-id="{{ $stakeholder->cust_id }}">
                                <td class="text-center">{{ $kontraktorCounter }}</td>
                                <td>
                                    <input type="hidden" name="stakeholders[kontraktor][{{ $kontraktorCounter }}][cust_id]" value="{{ $stakeholder->cust_id }}">
                                    <span class="stakeholder-text">{{ $stakeholder->customer->company_name ?? $stakeholder->customer->customer_name ?? '-' }}</span>
                                </td>
                                <td><span class="stakeholder-text">{{ $stakeholder->customer->customer_name ?? '-' }}</span></td>
                                <td><span class="stakeholder-text">{{ $stakeholder->customer->partner->nama_perusahaan ?? '-' }}</span></td>
                                <td><span class="stakeholder-text">{{ $stakeholder->customer->sbuKoordinator->nama_sbu ?? '-' }}</span></td>
                               <td class="text-center">
    <span class="stakeholder-text">{{ formatWilayahDisplay($stakeholder->customer) }}</span>
</td>
                                <td class="text-center">
                                    <button type="button" class="btn-remove-item" onclick="removeStakeholderRow(this, 'kontraktor', {{ $kontraktorCounter }}, '{{ $stakeholder->cust_id }}')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
        {{-- Pipeline Documents --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #ede9fe; color: #5b21b6;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Documents</h3>
            <p class="form-section-subtitle">Dokumen-dokumen terkait pipeline</p>
            <p class="text-xs text-gray-500 mt-1">Format: PDF, JPG, PNG, DOC, DOCX, XLS, XLSX (Max: 2MB)</p>
        </div>
    </div>
    
    {{-- Form Upload Dokumen Baru --}}
    <div class="mb-6">
        <h4 class="text-sm font-semibold text-gray-700 mb-4">Tambah Dokumen Baru</h4>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end mb-4">
            <div>
                <label class="form-label">Jenis Dokumen <span class="text-red-500">*</span></label>
                <select id="doc_type_select" class="form-select">
                    <option value="">-- Pilih Jenis Dokumen --</option>
                    @foreach($documentTypes as $type)
                        <option value="{{ $type->id }}" data-nama="{{ $type->nama }}">
                            {{ $type->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Upload File <span class="text-red-500">*</span></label>
                <input type="file" 
                       id="document_upload"
                       class="form-control" 
                       style="padding-top: 6px; padding-bottom: 6px; height: auto;"
                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
            </div>
            <div>
                <label class="form-label">Catatan</label>
                <input type="text" 
                       id="document_note"
                       class="form-control"
                       placeholder="Catatan (opsional)">
            </div>
            <div>
                <button type="button" class="btn-add-item w-full" onclick="addDocument()">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Dokumen
                </button>
            </div>
        </div>
    </div>
    
    {{-- Daftar Semua Dokumen --}}
    <div class="overflow-x-auto">
        <h4 class="text-sm font-semibold text-gray-700 mb-3">Daftar Dokumen</h4>
        <table class="items-table w-full">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="25%">Jenis Dokumen</th>
                    <th width="35%">Nama File</th>
                    <th width="25%">Catatan</th>
                    <th width="10%">Aksi</th>
                 </thead>
            <tbody id="all-documents-body">
                {{-- Dokumen Existing --}}
                @foreach($pipeline->documents as $doc)
                <tr id="existing-doc-row-{{ $doc->pipeline_doc_id }}" class="existing-doc">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                        <select name="existing_documents[{{ $doc->pipeline_doc_id }}][type_doc_id]" class="form-select" style="font-size: 12px; height: 35px;">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($documentTypes as $type)
                                <option value="{{ $type->id }}" {{ $doc->type_doc_id == $type->id ? 'selected' : '' }}>
                                    {{ $type->nama }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="existing_documents[{{ $doc->pipeline_doc_id }}][id]" value="{{ $doc->pipeline_doc_id }}">
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm">{{ basename($doc->upload_document) }}</span>
                        </div>
                    </td>
                    <td class="text-sm text-gray-600">
                        {{ $doc->catatan ?? '-' }}
                        <input type="hidden" name="existing_documents[{{ $doc->pipeline_doc_id }}][note]" value="{{ $doc->catatan }}">
                    </td>
                    <td class="text-center">
                        <button type="button" onclick="removeExistingDocument({{ $doc->pipeline_doc_id }})" 
                                class="text-red-600 hover:text-red-800 p-1"
                                title="Hapus Dokumen">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
         </table>
        
        @if($pipeline->documents->count() == 0)
        <div id="no-documents-message" class="text-center py-8 text-gray-500">
            <p>Belum ada dokumen</p>
        </div>
        @endif
    </div>
</div>

{{-- Activity Management --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #e0e7ff; color: #4338ca;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Activity Management</h3>
            <p class="form-section-subtitle">Catatan aktivitas dan kunjungan pipeline</p>
        </div>
    </div>
    
    <div class="mb-4">
        <button type="button" class="btn-add-item" onclick="openActivityModal()">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Aktivitas
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="items-table" id="activities-table">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="15%">Customer</th>  <!-- Kolom Customer ditambahkan -->
            <th width="10%">Tanggal</th>
            <th width="12%">Type Visit</th>
            <th width="18%">Subject</th>
            <th width="20%">Result</th>
            <th width="8%">Stage</th>
            <th width="7%">PF%</th>
            <th width="10%">User</th>
            <th width="5%">Aksi</th>
        </tr>
    </thead>
    <tbody id="activities-body">
        @foreach($pipeline->activities as $index => $activity)
        <tr id="activity-row-{{ $activity->id }}">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">
                {{ $activity->customer->customer_name ?? $activity->customer_id ?? '-' }}
            </td>  <!-- Menampilkan nama customer -->
            <td class="text-center">{{ \Carbon\Carbon::parse($activity->tanggal_activity)->format('d/m/Y') }}</td>
            <td>
                <span class="badge badge-primary">{{ $activity->visitType->nama_visit ?? '-' }}</span>
            </td>
            <td class="font-medium">{{ $activity->subject }}</td>
            <td class="text-sm text-gray-600">{{ $activity->result ?: '-' }}</td>
         <td class="text-center">
    {{ $activity->stageRel->stage_name ?? '-' }}
</td>
            <td class="text-center">{{ $activity->pf ? $activity->pf . '%' : '-' }}</td>
            <td>{{ $activity->user_activity ?? '-' }}</td>
            <td class="text-center">
                <input type="hidden" name="activities[{{ $activity->id }}][id]" value="{{ $activity->id }}">
                <input type="hidden" name="activities[{{ $activity->id }}][tanggal]" value="{{ $activity->tanggal_activity }}">
                <input type="hidden" name="activities[{{ $activity->id }}][type_visit_id]" value="{{ $activity->type_visit }}">
                <input type="hidden" name="activities[{{ $activity->id }}][subject]" value="{{ $activity->subject }}">
                <input type="hidden" name="activities[{{ $activity->id }}][result]" value="{{ $activity->result }}">
                <input type="hidden" name="activities[{{ $activity->id }}][stage]" value="{{ $activity->stage }}">
                <input type="hidden" name="activities[{{ $activity->id }}][pf]" value="{{ $activity->pf }}">
                <input type="hidden" name="activities[{{ $activity->id }}][user]" value="{{ $activity->user_activity }}">
                <button type="button" class="btn-remove-item" onclick="removeActivity({{ $activity->id }})">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
    </div>
</div>


            {{-- Submit Button --}}
            <div class="flex justify-end gap-2 mt-6">
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700">
                    Update Pipeline
                </button>
            </div>
        </form>
    </div>

    {{-- Modal Pilih Produk --}}
<div class="so-modal-overlay" id="product-modal">
    <div class="so-modal-box">
        <div class="so-modal-header">
            <h3>Pilih Produk</h3>
            <button type="button" onclick="closeModal()" class="so-modal-close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        {{-- SEARCH SECTION --}}
        <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; background: white;">
            <div style="display: flex; gap: 16px; align-items: center;">
                <div style="flex: 1; position: relative;">
                    <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text" 
                           id="modal-search" 
                           style="width: 100%; height: 42px; padding: 0 16px 0 42px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 14px; outline: none;"
                           placeholder="Cari kode atau nama produk..."
                           onkeyup="filterProducts()">
                </div>
                
                <select id="modal-filter" 
                        style="width: 180px; height: 42px; padding: 0 32px 0 12px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 14px; background: white; cursor: pointer; outline: none;"
                        onchange="filterProducts()">
                    <option value="">Semua Tipe</option>
                    <option value="main">Main</option>
                    <option value="aksesoris">Aksesoris</option>
                    <option value="jasa">Jasa</option>
                </select>
            </div>
        </div>
        
        {{-- TABLE --}}
        <div style="overflow-x: auto; max-height: 400px; overflow-y: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead>
                    <tr style="background: #f8fafc; position: sticky; top: 0; z-index: 10;">
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #475569; border-bottom: 1px solid #e2e8f0;">Kode</th>
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #475569; border-bottom: 1px solid #e2e8f0;">Nama Produk</th>
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #475569; border-bottom: 1px solid #e2e8f0;">Tipe</th>
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #475569; border-bottom: 1px solid #e2e8f0;">Satuan</th>
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #475569; border-bottom: 1px solid #e2e8f0;">Harga</th>
                        <th style="padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #475569; border-bottom: 1px solid #e2e8f0;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="product-list">
                    @foreach($products as $product)
                    <tr class="modal-product-row" 
                        data-id="{{ $product->id }}"
                        data-kode="{{ $product->kode_produk }}"
                        data-nama="{{ $product->nama_produk }}"
                        data-tipe="{{ $product->tipe_produk }}"
                        data-kategori="{{ $product->category_name }}"
                        data-satuan="{{ $product->unit_name }}"
                        data-harga="{{ $product->harga_price_list ?? $product->harga ?? 0 }}"
                        style="cursor: pointer; transition: background 0.15s;"
                        onmouseover="this.style.background='#f0f9ff'" 
                        onmouseout="this.style.background=''">
                        <td style="padding: 12px 16px; border-bottom: 1px solid #f1f5f9;">{{ $product->kode_produk }}</td>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #f1f5f9;">{{ $product->nama_produk }}</td>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #f1f5f9;">
                            @if($product->tipe_produk == 'main')
                                <span style="background: #dbeafe; color: #1e40af; padding: 4px 8px; border-radius: 999px; font-size: 11px; font-weight: 600;">Main</span>
                            @elseif($product->tipe_produk == 'aksesoris')
                                <span style="background: #dcfce7; color: #14532d; padding: 4px 8px; border-radius: 999px; font-size: 11px; font-weight: 600;">Aksesoris</span>
                            @elseif($product->tipe_produk == 'jasa')
                                <span style="background: #fef9c3; color: #854d0e; padding: 4px 8px; border-radius: 999px; font-size: 11px; font-weight: 600;">Jasa</span>
                            @else
                                <span style="background: #f1f5f9; color: #475569; padding: 4px 8px; border-radius: 999px; font-size: 11px; font-weight: 600;">{{ $product->tipe_produk }}</span>
                            @endif
                        </td>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #f1f5f9;">{{ $product->unit_name }}</td>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #f1f5f9; font-weight: 600;">Rp {{ number_format($product->harga_price_list ?? $product->harga ?? 0, 0, ',', '.') }}</td>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #f1f5f9;">
                            <button type="button" 
                                    onclick="selectProductFromModal(this)" 
                                    style="padding: 6px 12px; background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; border-radius: 6px; font-size: 12px; font-weight: 500; cursor: pointer;">
                                Pilih
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if(count($products) == 0)
            <div style="padding: 48px 24px; text-align: center; color: #94a3b8;">
                <svg width="48" height="48" style="margin: 0 auto 12px; color: #cbd5e1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <p>Tidak ada produk yang tersedia</p>
            </div>
            @endif
        </div>
        
        <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc; border-radius: 0 0 16px 16px; display: flex; justify-content: flex-end;">
            <button type="button" 
                    onclick="closeModal()" 
                    style="padding: 8px 20px; background: white; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 600; color: #475569; cursor: pointer;">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- Modal Aksesoris --}}
<div class="so-modal-overlay" id="accessories-modal">
    <div class="so-modal-box" style="max-width: 600px;">
        <div class="so-modal-header">
            <h3>Pilih Aksesoris</h3>
            <button type="button" onclick="closeAccessoriesModal()" class="so-modal-close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="so-modal-body">
            {{-- Product Info --}}
            <div style="padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <div style="font-size: 13px; color: #64748b; margin-bottom: 4px;">Produk Utama:</div>
                <div id="main-product-info" style="font-weight: 600; color: #2563eb; font-size: 14px;"></div>
            </div>
            
            {{-- Select All Section --}}
            <div id="select-all-section" style="display: none; background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 10px; padding: 16px; margin: 16px 20px;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <input type="checkbox" id="select-all-checkbox" style="width: 18px; height: 18px; cursor: pointer; accent-color: #2563eb;" onchange="toggleSelectAll()">
                        <label for="select-all-checkbox" style="font-weight: 600; color: #0369a1;">Pilih Semua Aksesoris</label>
                    </div>
                    <button type="button" onclick="addSelectedAccessories()" style="padding: 6px 14px; background: white; color: #2563eb; border: 1.5px solid #2563eb; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">
                        Tambah yang Dipilih
                    </button>
                </div>
            </div>
            
            {{-- Accessories List --}}
            <div id="accessories-list" style="padding: 20px; max-height: 400px; overflow-y: auto;">
                <!-- Aksesoris akan diisi via JavaScript -->
                <div style="text-align: center; padding: 40px; color: #94a3b8;">
                    <svg width="48" height="48" style="margin: 0 auto 12px; color: #cbd5e1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p>Memuat data aksesoris...</p>
                </div>
            </div>
        </div>
        
        <div class="so-modal-footer" style="justify-content: space-between;">
            <div style="font-size: 13px; color: #64748b;">
                <span id="selected-count">0</span> aksesoris dipilih
            </div>
            <button type="button" class="modal-footer-btn" onclick="closeAccessoriesModal()">Tutup</button>
        </div>
    </div>
</div>

{{-- Modal Activity Form --}}
<div class="so-modal-overlay" id="activity-modal">
    <div class="so-modal-box" style="max-width: 500px; max-height: 85vh; display: flex; flex-direction: column;">
        <div class="so-modal-header">
            <h3>Tambah Aktivitas</h3>
            <button type="button" onclick="closeActivityModal()" class="so-modal-close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="so-modal-body" style="padding: 24px; overflow-y: auto; flex: 1;">
            {{-- FIELD CUSTOMER --}}
            <div class="mb-4">
                <label class="form-label">Customer <span class="text-red-500">*</span></label>
                <select id="activity_customer" class="form-select" required>
                    <option value="">-- Pilih Customer --</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" id="activity_tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Type Visit <span class="text-red-500">*</span></label>
                <select id="activity_type_visit" class="form-select" required>
                    <option value="">-- Pilih Tipe Visit --</option>
                    @if(isset($visitTypes) && count($visitTypes) > 0)
                        @foreach($visitTypes as $visitType)
                            <option value="{{ $visitType->id }}">{{ $visitType->nama_visit }}</option>
                        @endforeach
                    @else
                        <option value="1">Site Visit</option>
                        <option value="2">Meeting</option>
                        <option value="3">Presentation</option>
                        <option value="4">Negotiation</option>
                        <option value="5">Follow Up</option>
                        <option value="6">Survey</option>
                    @endif
                </select>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Subject <span class="text-red-500">*</span></label>
                <input type="text" id="activity_subject" class="form-control" placeholder="Masukkan subject aktivitas" required>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Result</label>
                <textarea id="activity_result" class="form-textarea" rows="3" placeholder="Hasil aktivitas / catatan penting..."></textarea>
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                 <div>
    <label class="form-label">Stage</label>
    <select id="activity_stage" name="stage" class="form-select">
        <option value="">-- Pilih Stage --</option>
        @foreach($stages as $stage)
            <option value="{{ $stage->id }}" data-percent="{{ $stage->stage_percent }}">
                {{ $stage->stage_name }}
            </option>
        @endforeach
    </select>
</div>
               <div>
    <label class="form-label">PF% (Probability Factor)</label>
    <select id="activity_pf" class="form-select">
        <option value="">-- Pilih PF --</option>
        @foreach($pfs as $pf)
            <option value="{{ $pf->id }}" data-percent="{{ $pf->pf_percent }}">
                {{ $pf->pf_name }} ({{ $pf->pf_percent }}%)
            </option>
        @endforeach
    </select>
</div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">User</label>
                <input type="text" id="activity_user" class="form-control bg-gray-100" 
                       value="{{ Auth::user()->name }}" readonly>
            </div>
        </div>
        
        <div class="so-modal-footer" style="display: flex; justify-content: flex-end; gap: 12px; padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc;">
            <button type="button" onclick="closeActivityModal()" class="btn-modal-cancel">Batal</button>
            <button type="button" onclick="saveActivity()" class="btn-modal-save">Simpan</button>
        </div>
    </div>
</div>

{{-- Modal Pilih Customer (POPUP) --}}
<div id="modalPilihCustomer" class="so-modal-overlay" onclick="closeModalPilihCustomer()">
    <div class="so-modal-box" style="max-width: 800px;" onclick="event.stopPropagation()">
        <div class="so-modal-header">
            <h3 id="modalPilihCustomerTitle">Pilih Customer</h3>
            <button onclick="closeModalPilihCustomer()" class="so-modal-close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="so-modal-body">
            <div class="modal-search-section">
                <div style="display: flex; gap: 12px; align-items: center;">
                    <div class="modal-search-wrapper" style="flex: 1;">
                        <span class="modal-search-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" id="searchCustomerModal" class="modal-search-input" placeholder="Cari customer..." onkeyup="filterCustomerModal()">
                    </div>
                    
                    <button type="button" 
                            onclick="openAddCustomerModal()" 
                            class="modal-select-btn" 
                            style="background: #10b981; color: white; border-color: #059669; white-space: nowrap;">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        + Tambah Customer
                    </button>
                </div>
            </div>

            <div class="modal-table-container" style="overflow-x: auto; max-height: 400px; overflow-y: auto;">
                <table class="modal-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                    <thead style="position: sticky; top: 0; background: #f8fafc; z-index: 5;">
                        <tr>
                            <th style="padding: 12px 16px; text-align: left;">Nama Perusahaan</th>
                            <th style="padding: 12px 16px; text-align: left;">PIC</th>
                            <th style="padding: 12px 16px; text-align: left;">Type</th>
                            <th style="padding: 12px 16px; text-align: left;">Partner</th>
                            <th style="padding: 12px 16px; text-align: left;">SBU</th>
                            <th style="padding: 12px 16px; text-align: left;">Wilayah</th>
                            <th style="padding: 12px 16px; text-align: center; width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="customerModalBody">
                        {{-- Data akan diisi via JS --}}
                    </tbody>
                </table>
            </div>
        </div>

        <div class="so-modal-footer border-t border-gray-100 px-6 py-4 flex justify-end gap-3">
    <button type="button" 
            onclick="closeModalPilihCustomer()" 
            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors duration-200">
        Tutup
    </button>
</div>
    </div>
</div>

<!-- Modal Popup untuk Tambah Customer -->
<!-- Modal Popup untuk Tambah Customer -->
<div id="customerModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeCustomerModal()"></div>
    <div class="modal-container">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Customer Baru</h3>
            <button type="button" class="modal-close" onclick="closeCustomerModal()">×</button>
        </div>
        <div class="modal-body">
            <form id="customerForm">
                <div class="form-group">
                    <label class="form-label">Nama Perusahaan <span class="req">*</span></label>
                    <input type="text" id="customer_name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">NPWP</label>
                    <input type="text" id="customer_npwp" class="form-control" placeholder="xx.xxx.xxx.x-xxx.xxx">
                    <small class="text-gray-500 text-xs">Contoh: 01.234.567.8-901.234</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">PIC (Person In Charge) <span class="req">*</span></label>
                    <input type="text" id="customer_pic" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" id="tgl_lahir" class="form-control">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Type <span class="req">*</span></label>
                    <select id="customer_type" class="form-select" required>
                        <option value="">Pilih Type Customer</option>
                        @foreach($customerTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                {{-- Partner, SBU, Wilayah (Readonly untuk yang sudah login) --}}
                <div class="form-group">
                    <label class="form-label">Partner <span class="req">*</span></label>
                    <input type="text" id="customer_partner_display" class="form-control" readonly disabled 
                           value="{{ $partner->kode_partner ?? '' }} - {{ $partner->nama_perusahaan ?? '' }}"
                           style="background-color: #f3f4f6;">
                    <input type="hidden" id="customer_partner" value="{{ $pipeline->partner_id ?? $partner->id ?? '' }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label">SBU <span class="req">*</span></label>
                    <input type="text" id="customer_sbu_display" class="form-control" readonly disabled 
                           value="{{ $sbuName ?? '-' }}"
                           style="background-color: #f3f4f6;">
                    <input type="hidden" id="customer_sbu" value="{{ $partner->sbu_koordinator_id ?? '' }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Wilayah <span class="req">*</span></label>
                    <input type="text" id="customer_wilayah_display" class="form-control" readonly disabled 
                           value="{{ $wilayahName ?? '-' }}"
                           style="background-color: #f3f4f6;">
                    <input type="hidden" id="customer_wilayah" value="{{ $partner->kabupaten_id ?? '' }}">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email <span class="req">*</span></label>
                    <input type="email" id="customer_email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Telepon <span class="req">*</span></label>
                    <input type="tel" id="customer_phone" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Alamat <span class="req">*</span></label>
                    <textarea id="customer_address" class="form-textarea" rows="3" required></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeCustomerModal()">Batal</button>
            <button type="button" class="btn-primary" onclick="saveCustomer()">Simpan Customer</button>
        </div>
    </div>
</div>

    <script>
        // TomSelect untuk Suggested Product
// TomSelect untuk Suggested Product - PASTIKAN ADA DI DALAM DOMContentLoaded
document.addEventListener('DOMContentLoaded', function() {
    // TomSelect untuk suggested product
    const suggestedProductEl = document.getElementById('suggested_product');
    if (suggestedProductEl) {
        new TomSelect(suggestedProductEl, {
            maxItems: null,
            placeholder: 'Pilih produk yang disarankan...',
            closeAfterSelect: false,
            plugins: ['remove_button'],
            create: false
        });
        console.log('TomSelect initialized for suggested_product');
    } else {
        console.log('Element #suggested_product not found');
    }
});
        let itemCounter = {{ count($pipeline->items) }};
        let stakeholderCounter = {{ count($pipeline->stakeholders) }};
        let currentItemRow = null;
        const stakeholderList = [];
        
        @foreach($pipeline->stakeholders as $sh)
            stakeholderList.push('{{ $sh->cust_id }}');
        @endforeach

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateBciStatus();
            
            const bciSelect = document.getElementById('bci_id');
            if (bciSelect) {
                bciSelect.addEventListener('change', updateBciStatus);
            }
            
            calculateTotals();
        });

        // Item Functions
        function openModal(rowId = null) {
    document.getElementById('product-modal').classList.add('is-open');
    
    // Reset search dan filter
    document.getElementById('modal-search').value = '';
    document.getElementById('modal-filter').value = '';
    
    // Tampilkan semua produk
    filterProducts();
    
    currentItemRow = rowId;
}

function filterProducts() {
    const searchText = document.getElementById('modal-search').value.toLowerCase();
    const filterType = document.getElementById('modal-filter').value;
    const rows = document.querySelectorAll('.modal-product-row');
    
    rows.forEach(row => {
        const kode = row.getAttribute('data-kode')?.toLowerCase() || '';
        const nama = row.getAttribute('data-nama')?.toLowerCase() || '';
        const tipe = row.getAttribute('data-tipe');
        
        const matchSearch = searchText === '' || kode.includes(searchText) || nama.includes(searchText);
        const matchFilter = filterType === '' || tipe === filterType;
        
        row.style.display = matchSearch && matchFilter ? 'table-row' : 'none';
    });
}

        function closeModal() {
            document.getElementById('product-modal').classList.remove('is-open');
            currentItemRow = null;
        }


        function selectProductFromModal(button) {
    const row = button.closest('.modal-product-row');
    const productId = row.getAttribute('data-id');
    const kode = row.getAttribute('data-kode');
    const nama = row.getAttribute('data-nama');
    const tipe = row.getAttribute('data-tipe');
    const kategori = row.getAttribute('data-kategori') || '-';
    const satuan = row.getAttribute('data-satuan');
    const harga = row.getAttribute('data-harga');
    
    // CEK DUPLIKAT PRODUK
    const duplicateCheck = isProductExists(productId, currentItemRow);
    
    if (duplicateCheck.exists) {
        // Jika produk sudah ada, tambah quantity
        const existingRow = duplicateCheck.row;
        const qtyInput = existingRow.querySelector(`#qty_${duplicateCheck.rowId}`);
        if (qtyInput) {
            const currentQty = parseFloat(qtyInput.value) || 1;
            const newQty = currentQty + 1;
            qtyInput.value = newQty;
            
            // Hitung ulang total
            calculateItemTotal(duplicateCheck.rowId);
            
            // Tampilkan notifikasi
            alert(`Produk "${nama}" sudah ada. Quantity ditambahkan menjadi ${newQty}`);
        }
        
        closeModal();
        return;
    }
    
    // Jika produk belum ada, tambah baru
    if (currentItemRow) {
        // Update existing item
        updateItemRow(currentItemRow, {
            product_id: productId,
            kode_produk: kode,
            nama_produk: nama,
            kategori: tipe,
            category_name: kategori,
            unit: satuan,
            harga: harga
        });
    } else {
        // Add new item
        addItemFromModal({
            product_id: productId,
            kode_produk: kode,
            nama_produk: nama,
            kategori: tipe,
            category_name: kategori,
            unit: satuan,
            harga: harga
        });
    }
    
    closeModal();
}

        function addItemFromModal(productData) {
    itemCounter++;
    const tbody = document.getElementById('items-body');
    
    // Cek apakah produk ini main
    const isMainProduct = productData.kategori === 'main';
    
    const row = document.createElement('tr');
    row.id = `item-row-${itemCounter}`;
    row.dataset.productId = productData.product_id;
    row.dataset.tipe = productData.kategori;
    
    // Generate tombol aksi berdasarkan tipe
    let actionButtons = '';
    if (isMainProduct) {
        actionButtons = `
            <div class="flex items-center gap-1 justify-center">
                <button type="button" 
                        class="btn-generate" 
                        style="padding: 4px 8px; background: #2563eb; color: white; border: none; border-radius: 4px; font-size: 11px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 2px;"
                        onclick="openAccessoriesModal('${productData.product_id}', ${itemCounter})" 
                        title="Generate Aksesoris">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </button>
                <button type="button" class="btn-remove-item" onclick="removeItem(${itemCounter})" style="padding: 4px 8px; background: #fef2f2; color: #dc2626; border: none; border-radius: 4px; cursor: pointer;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `;
    } else {
        actionButtons = `
            <div class="flex items-center gap-1 justify-center">
                <button type="button" class="btn-remove-item" onclick="removeItem(${itemCounter})" style="padding: 4px 8px; background: #fef2f2; color: #dc2626; border: none; border-radius: 4px; cursor: pointer;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `;
    }
    
    row.innerHTML = `
        <td class="text-center">${itemCounter}</td>
        <td>
            <input type="hidden" name="items[${itemCounter}][product_id]" value="${productData.product_id}">
            <input type="hidden" name="items[${itemCounter}][kode_produk]" value="${productData.kode_produk}">
            <input type="hidden" name="items[${itemCounter}][nama_produk]" value="${productData.nama_produk}">
            <input type="hidden" name="items[${itemCounter}][unit_name]" value="${productData.unit}">
            <input type="hidden" name="items[${itemCounter}][category_name]" value="${productData.category_name}">
            <span class="text-sm font-medium">${productData.nama_produk}</span>
            ${isMainProduct ? '<span class="text-xs text-blue-600 ml-1">(Main)</span>' : ''}
        </td>
        <td>${productData.unit}</td>
        <td>
            <input type="number" name="items[${itemCounter}][qty]" id="qty_${itemCounter}" 
                   class="form-control text-xs" style="height: 32px; width: 70px;" value="${productData.qty || 1}" min="1" 
                   onchange="calculateItemTotal(${itemCounter})">
        </td>
        <td>
            <span class="text-sm" id="harga_display_${itemCounter}">${formatRupiahText(productData.harga)}</span>
            <input type="hidden" name="items[${itemCounter}][harga]" id="harga_${itemCounter}" value="${productData.harga}">
        </td>
        <td>
            <input type="number" name="items[${itemCounter}][diskon_persen]" id="diskon_persen_${itemCounter}" 
                   class="form-control text-xs" style="height: 32px; width: 60px;" value="0" min="0" max="100" step="0.1"
                   onchange="calculateItemTotal(${itemCounter})">
        </td>
        <td>
            <input type="number" name="items[${itemCounter}][diskon_nominal]" id="diskon_nominal_${itemCounter}" 
                   class="form-control text-xs" style="height: 32px; width: 100px;" value="0" min="0" step="1000"
                   onchange="calculateItemTotal(${itemCounter})">
        </td>
        <td>
            <span class="text-xs text-blue-700" id="total_display_${itemCounter}">${formatRupiahText(productData.harga * (productData.qty || 1))}</span>
            <input type="hidden" name="items[${itemCounter}][jumlah]" id="jumlah_${itemCounter}" value="${productData.harga * (productData.qty || 1)}">
        </td>
        <td class="text-center">
            ${actionButtons}
        </td>
    `;
    
    tbody.appendChild(row);
    bindItemEvents(itemCounter);
    calculateItemTotal(itemCounter);
}

        function updateItemRow(rowId, productData) {
            const row = document.getElementById(`item-row-${rowId}`);
            if (!row) return;
            
            row.querySelector(`input[name="items[${rowId}][product_id]"]`).value = productData.product_id;
            row.querySelector(`input[name="items[${rowId}][nama_produk]"]`).value = productData.nama_produk;
            row.querySelector(`input[name="items[${rowId}][unit_name]"]`).value = productData.unit;
            row.querySelector(`input[name="items[${rowId}][category_name]"]`).value = productData.category_name;
            row.querySelector('td:nth-child(2) span').textContent = productData.nama_produk;
            row.querySelector('td:nth-child(3)').textContent = productData.unit;
            
            document.getElementById(`harga_${rowId}`).value = productData.harga;
            document.getElementById(`harga_display_${rowId}`).textContent = formatRupiahText(productData.harga);
            
            calculateItemTotal(rowId);
        }

        function bindItemEvents(rowId) {
            const qty = document.getElementById(`qty_${rowId}`);
            const diskonPersen = document.getElementById(`diskon_persen_${rowId}`);
            const diskonNominal = document.getElementById(`diskon_nominal_${rowId}`);

            if (qty) qty.addEventListener('change', () => calculateItemTotal(rowId));
            if (diskonPersen) diskonPersen.addEventListener('input', () => calculateItemTotal(rowId));
            if (diskonNominal) {
                diskonNominal.addEventListener('input', function() {
                    if (diskonPersen) diskonPersen.value = 0;
                    calculateItemTotal(rowId);
                });
            }
        }

        function calculateItemTotal(rowId) {
            const qty = parseFloat(document.getElementById(`qty_${rowId}`)?.value) || 0;
            const harga = parseFloat(document.getElementById(`harga_${rowId}`)?.value) || 0;
            const diskonPersen = parseFloat(document.getElementById(`diskon_persen_${rowId}`)?.value) || 0;
            let diskonNominal = parseFloat(document.getElementById(`diskon_nominal_${rowId}`)?.value) || 0;
            
            let hargaAfter = harga;
            
            if (diskonPersen > 0) {
                const diskonPerUnit = harga * (diskonPersen / 100);
                diskonNominal = Math.round(diskonPerUnit * qty);
                document.getElementById(`diskon_nominal_${rowId}`).value = diskonNominal;
                hargaAfter = harga - diskonPerUnit;
            } else if (diskonNominal > 0 && qty > 0) {
                hargaAfter = harga - (diskonNominal / qty);
            }
            
            const total = hargaAfter * qty;
            document.getElementById(`total_display_${rowId}`).textContent = formatRupiahText(total);
            document.getElementById(`jumlah_${rowId}`).value = total.toFixed(2);
            
            calculateTotals();
        }

        function calculateTotals() {
            let subtotal = 0;
            document.querySelectorAll('input[name$="[jumlah]"]').forEach(input => {
                subtotal += parseFloat(input.value) || 0;
            });

            const diskon = parseFloat(document.getElementById('diskon')?.value) || 0;
            const setelahDiskon = subtotal - diskon;
            const ppn = setelahDiskon * 0.11;
            const grandTotal = setelahDiskon + ppn;

            document.getElementById('subtotal').textContent = formatRupiahText(subtotal);
            document.getElementById('ppn').value = ppn;
            document.getElementById('ppn_display').textContent = formatRupiahText(ppn);
            document.getElementById('display-grand-total').textContent = formatRupiahText(grandTotal);
            
            const actionBarTotal = document.getElementById('action-bar-total');
            if (actionBarTotal) actionBarTotal.textContent = formatRupiahText(grandTotal);
        }

        function removeItem(rowId) {
            document.getElementById(`item-row-${rowId}`)?.remove();
            calculateTotals();
            renumberItems();
        }

        function renumberItems() {
            document.querySelectorAll('#items-body tr').forEach((row, i) => {
                row.querySelector('td:first-child').textContent = i + 1;
            });
        }

     // ============ STAKEHOLDER MANAGEMENT (EDIT) ============

let ownerCounter = {{ $ownerCounter ?? 0 }};
let arsitekCounter = {{ $arsitekCounter ?? 0 }};
let kontraktorCounter = {{ $kontraktorCounter ?? 0 }};
let ownerList = [], arsitekList = [], kontraktorList = [];
let customerData = [];
let currentTableTarget = '';

// Inisialisasi list dari data existing
@foreach($stakeholders as $stakeholder)
    @php
        $customerKelompok = $stakeholder->customer->customerType->kelompok ?? '';
    @endphp
    @if($customerKelompok === 'owner')
        ownerList.push('{{ $stakeholder->cust_id }}');
    @elseif($customerKelompok === 'arsitek')
        arsitekList.push('{{ $stakeholder->cust_id }}');
    @elseif($customerKelompok === 'contractor')
        kontraktorList.push('{{ $stakeholder->cust_id }}');
    @endif
@endforeach

function openModalOwner() {
    currentTableTarget = 'owner';
    document.getElementById('modalPilihCustomerTitle').textContent = 'Pilih Customer (Owner)';
    openModalPilihCustomer();
}

function openModalArsitek() {
    currentTableTarget = 'arsitek';
    document.getElementById('modalPilihCustomerTitle').textContent = 'Pilih Customer (Arsitek)';
    openModalPilihCustomer();
}

function openModalKontraktor() {
    currentTableTarget = 'kontraktor';
    document.getElementById('modalPilihCustomerTitle').textContent = 'Pilih Customer (Kontraktor)';
    openModalPilihCustomer();
}

function openModalPilihCustomer() {
    const modal = document.getElementById('modalPilihCustomer');
    if (modal) {
        modal.classList.add('is-open');
        document.getElementById('searchCustomerModal').value = '';
        loadCustomerToModal();
    }
}

function closeModalPilihCustomer() {
    const modal = document.getElementById('modalPilihCustomer');
    if (modal) {
        modal.classList.remove('is-open');
    }
}

function loadCustomerToModal() {
    const partnerId = document.getElementById('selectedPartnerId').value;
    
    if (!partnerId) {
        document.getElementById('customerModalBody').innerHTML = `
            <tr><td colspan="7" class="modal-empty">Pilih partner terlebih dahulu</td>
        `;
        return;
    }
    
    fetch(`/ajax/stakeholders-by-partner/${partnerId}`)
        .then(res => res.json())
        .then(data => {
            customerData = data;
            renderCustomerModal();
        })
        .catch(err => {
            console.error('Error:', err);
            document.getElementById('customerModalBody').innerHTML = `
                <tr><td colspan="7" class="modal-empty">Gagal memuat data</td>
            `;
        });
}

function renderCustomerModal() {
    const searchText = document.getElementById('searchCustomerModal')?.value.toLowerCase() || '';
    const tbody = document.getElementById('customerModalBody');
    
    if (!tbody) return;
    
    let html = '';
    
    customerData.forEach(customer => {
        let isMatch = false;
        if (currentTableTarget === 'owner' && customer.kelompok === 'owner') isMatch = true;
        else if (currentTableTarget === 'arsitek' && customer.kelompok === 'arsitek') isMatch = true;
        else if (currentTableTarget === 'kontraktor' && customer.kelompok === 'contractor') isMatch = true;
        
        const namaMatch = (customer.nama_perusahaan || '').toLowerCase().includes(searchText);
        const picMatch = (customer.pic || '').toLowerCase().includes(searchText);
        
        if (isMatch && (searchText === '' || namaMatch || picMatch)) {
            html += `
                <tr onclick="pilihCustomer('${customer.id}', '${escapeHtml(customer.nama_perusahaan)}', '${escapeHtml(customer.pic || '-')}', '${escapeHtml(customer.partner || '-')}', '${escapeHtml(customer.sbu || '-')}', '${escapeHtml(customer.wilayah || '-')}')" style="cursor: pointer;">
                    <td style="padding: 12px 16px;"><strong>${escapeHtml(customer.nama_perusahaan)}</strong></td>
                    <td style="padding: 12px 16px;">${escapeHtml(customer.pic || '-')}</td>
                    <td style="padding: 12px 16px;"><span class="badge badge-default">${escapeHtml(customer.type || '-')}</span></td>
                    <td style="padding: 12px 16px;">${escapeHtml(customer.partner || '-')}</td>
                    <td style="padding: 12px 16px;">${escapeHtml(customer.sbu || '-')}</td>
                    <td style="padding: 12px 16px;">${escapeHtml(customer.wilayah || '-')}</td>
                    <td style="text-align: center;">
                        <button type="button" class="modal-select-btn" onclick="event.stopPropagation(); pilihCustomer('${customer.id}', '${escapeHtml(customer.nama_perusahaan)}', '${escapeHtml(customer.pic || '-')}', '${escapeHtml(customer.partner || '-')}', '${escapeHtml(customer.sbu || '-')}', '${escapeHtml(customer.wilayah || '-')}')">
                            Pilih
                        </button>
                    </td>
                </td>
            `;
        }
    });
    
    if (html === '') {
        html = `<tr><td colspan="7" class="modal-empty">Tidak ada customer</td></tr>`;
    }
    
    tbody.innerHTML = html;
}

function filterCustomerModal() {
    renderCustomerModal();
}

function pilihCustomer(id, nama, pic, partner, sbu, wilayah) {
    let targetTableId, list, counter, roleType;
    
    if (currentTableTarget === 'owner') {
        targetTableId = 'stakeholder-owner-table';
        list = ownerList;
        counter = ++ownerCounter;
        roleType = 'owner';
    } else if (currentTableTarget === 'arsitek') {
        targetTableId = 'stakeholder-arsitek-table';
        list = arsitekList;
        counter = ++arsitekCounter;
        roleType = 'arsitek';
    } else {
        targetTableId = 'stakeholder-kontraktor-table';
        list = kontraktorList;
        counter = ++kontraktorCounter;
        roleType = 'kontraktor';
    }
    
    if (list.includes(id)) {
        alert('Customer sudah ditambahkan!');
        closeModalPilihCustomer();
        return;
    }
    
    list.push(id);
    
    const tbody = document.getElementById(targetTableId);
    const row = document.createElement('tr');
    row.setAttribute('data-cust-id', id);
    row.innerHTML = `
        <td class="text-center">${counter}</td>
        <td>
            <input type="hidden" name="stakeholders[${roleType}][${counter}][cust_id]" value="${id}">
            <span class="stakeholder-text">${escapeHtml(nama)}</span>
        </td>
        <td><span class="stakeholder-text">${escapeHtml(pic)}</span></td>
        <td><span class="stakeholder-text">${escapeHtml(partner)}</span></td>
        <td><span class="stakeholder-text">${escapeHtml(sbu || '-')}</span></td>
        <td><span class="stakeholder-text">${escapeHtml(wilayah)}</span></td>
        <td class="text-center">
            <button type="button" class="btn-remove-item" onclick="removeStakeholderRow(this, '${roleType}', ${counter}, '${id}')">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </td>
    `;
    tbody.appendChild(row);
    
    closeModalPilihCustomer();
    updateActivityCustomerDropdown();
}

function removeStakeholderRow(button, roleType, rowNumber, custId) {
    if (confirm('Hapus stakeholder ini?')) {
        const row = button.closest('tr');
        if (row) {
            row.remove();
            
            if (roleType === 'owner') {
                ownerList = ownerList.filter(id => id != custId);
                renumberTable('stakeholder-owner-table');
            } else if (roleType === 'arsitek') {
                arsitekList = arsitekList.filter(id => id != custId);
                renumberTable('stakeholder-arsitek-table');
            } else if (roleType === 'kontraktor') {
                kontraktorList = kontraktorList.filter(id => id != custId);
                renumberTable('stakeholder-kontraktor-table');
            }
            
            // Update dropdown activity customer
            updateActivityCustomerDropdown();
            
            // 🔥 JANGAN PANGGIL APAPUN YANG MEMPENGARUHI MODAL 🔥
            // Hanya update data di tabel utama, modal pilih customer tidak perlu disentuh
        }
    }
}

function renumberTable(tableId) {
    const rows = document.querySelectorAll(`#${tableId} tr`);
    rows.forEach((row, index) => {
        const firstCell = row.querySelector('td:first-child');
        if (firstCell) firstCell.textContent = index + 1;
        
        const hiddenInput = row.querySelector('input[name*="[cust_id]"]');
        if (hiddenInput) {
            const name = hiddenInput.getAttribute('name');
            if (name) {
                const newName = name.replace(/\[\d+\]/, `[${index + 1}]`);
                hiddenInput.setAttribute('name', newName);
            }
        }
    });
}

function updateActivityCustomerDropdown() {
    const customerSelect = document.getElementById('activity_customer');
    if (!customerSelect) return;
    
    customerSelect.innerHTML = '<option value="">-- Pilih Customer --</option>';
    
    const tables = ['stakeholder-owner-table', 'stakeholder-arsitek-table', 'stakeholder-kontraktor-table'];
    
    tables.forEach(tableId => {
        document.querySelectorAll(`#${tableId} tr`).forEach(row => {
            const input = row.querySelector('input[name*="[cust_id]"]');
            const nameSpan = row.querySelector('td:nth-child(2) .stakeholder-text');
            const picSpan = row.querySelector('td:nth-child(3) .stakeholder-text');
            if (input && nameSpan) {
                const option = document.createElement('option');
                option.value = input.value;
                option.textContent = `${nameSpan.textContent} - ${picSpan?.textContent || '-'}`;
                customerSelect.appendChild(option);
            }
        });
    });
}

function escapeHtml(text) {
    if (!text) return '-';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
        // Utility Functions
        function formatRupiah(input) {
            let value = input.value.replace(/\D/g, '');
            if (value) {
                input.value = 'Rp ' + parseInt(value).toLocaleString('id-ID');
            }
        }

        function formatRupiahText(angka) {
            return 'Rp ' + Math.round(angka || 0).toLocaleString('id-ID');
        }

        function formatRupiahDiskon(input) {
            let value = input.value.replace(/\D/g, '');
            let angka = parseInt(value) || 0;
            document.getElementById('diskon').value = angka;
            input.value = 'Rp ' + angka.toLocaleString('id-ID');
            calculateTotals();
        }

        function updateBciStatus() {
            const select = document.getElementById('bci_id');
            const display = document.getElementById('bci_status_display');
            
            const opt = select.options[select.selectedIndex];
            if (opt?.value) {
                display.value = (opt.dataset.status || '') + (opt.dataset.stage ? ` (${opt.dataset.stage}%)` : '');
                display.style.backgroundColor = (opt.dataset.warna || '#3b82f6') + '20';
            } else {
                display.value = '';
                display.style.backgroundColor = '';
            }
        }
        // Di bagian script, tambahkan fungsi-fungsi berikut:

// Document Management
let documentCounter = {{ $pipeline->documents->count() }};
let newDocuments = [];
let deletedDocumentIds = [];

function addDocument() {
    const typeSelect = document.getElementById('doc_type_select');
    const fileInput = document.getElementById('document_upload');
    const noteInput = document.getElementById('document_note');
    
    if (!typeSelect.value) {
        alert('Pilih jenis dokumen terlebih dahulu!');
        return;
    }
    
    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Pilih file terlebih dahulu!');
        return;
    }
    
    const file = fileInput.files[0];
    const catatan = noteInput.value.trim();
    
    // Validasi ukuran file (max 2MB)
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file maksimal 2MB!');
        return;
    }
    
    documentCounter++;
    
    const newDoc = {
        tempId: Date.now(),
        typeId: typeSelect.value,
        typeName: typeSelect.options[typeSelect.selectedIndex].dataset.nama || typeSelect.options[typeSelect.selectedIndex].text,
        file: file,
        fileName: file.name,
        fileSize: file.size,
        note: catatan
    };
    
    newDocuments.push(newDoc);
    
    // Render dokumen baru
    renderNewDocuments();
    
    // Reset input
    typeSelect.selectedIndex = 0;
    fileInput.value = '';
    noteInput.value = '';
}
function renderNewDocuments() {
    const tbody = document.getElementById('all-documents-body');
    if (!tbody) return;
    
    // Hapus semua baris new-doc yang ada
    document.querySelectorAll('.new-doc').forEach(el => el.remove());
    
    if (newDocuments.length === 0) return;
    
    let html = '';
    let existingCount = {{ $pipeline->documents->count() }};
    let no = existingCount + 1;
    
    newDocuments.forEach((doc, index) => {
        html += `
            <tr id="new-doc-row-${doc.tempId}" class="new-doc">
                <td class="text-center">${no++}<\/td>
                <td>
                    <span class="badge" style="background: #e0f2fe; color: #0369a1;">
                        ${doc.typeName}
                    </span>
                    <input type="hidden" name="new_documents[${index}][type_doc_id]" value="${doc.typeId}">
                <\/td>
                <td>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-sm">${doc.fileName}</span>
                    </div>
                    <input type="file" 
                           name="new_documents[${index}][file]" 
                           style="display: none;" 
                           id="new-doc-file-${doc.tempId}">
                <\/td>
                <td class="text-sm text-gray-600">
                    ${escapeHtml(doc.note) || '-'}
                    <input type="hidden" name="new_documents[${index}][note]" value="${escapeHtml(doc.note)}">
                <\/td>
                <td class="text-center">
                    <button type="button" onclick="removeNewDocument(${doc.tempId})" 
                            class="text-red-600 hover:text-red-800 p-1"
                            title="Hapus">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                <\/td>
            <\/tr>
        `;
    });
    
    tbody.insertAdjacentHTML('beforeend', html);
    
    // Set file ke input file untuk setiap dokumen baru
    newDocuments.forEach((doc, index) => {
        const fileInput = document.getElementById(`new-doc-file-${doc.tempId}`);
        if (fileInput && doc.file) {
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(doc.file);
            fileInput.files = dataTransfer.files;
        }
    });
    
    // Sembunyikan pesan "Belum ada dokumen"
    const noDocsMsg = document.getElementById('no-documents-message');
    if (noDocsMsg) {
        noDocsMsg.style.display = 'none';
    }
}

function removeNewDocument(tempId) {
    const index = newDocuments.findIndex(d => d.tempId === tempId);
    if (index > -1) {
        newDocuments.splice(index, 1);
        renderNewDocuments();
    }
}
function renderAllDocuments() {
    const tbody = document.getElementById('all-documents-body');
    if (!tbody) return;
    
    let html = '';
    let no = 1;
    
    // Dokumen existing sudah ada di HTML dari server
    // Kita hanya perlu menambahkan dokumen baru
    
    // Tampilkan dokumen baru
    newDocuments.forEach((doc, index) => {
        const fileSize = (doc.fileSize / 1024).toFixed(2) + ' KB';
        html += `
            <tr id="new-doc-row-${doc.id}" class="new-doc">
                <td>${no++}</td>
                <td>
                    <span class="badge" style="background: #e0f2fe; color: #0369a1;">
                        ${doc.typeName}
                    </span>
                </td>
                <td>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-sm">${doc.fileName}</span>
                    </div>
                    <input type="file" 
                           name="new_documents[${doc.id}][file]" 
                           style="display: none;" 
                           id="new-doc-file-${doc.id}"
                           data-doc-id="${doc.id}">
                    <input type="hidden" name="new_documents[${doc.id}][type_doc_id]" value="${doc.typeId}">
                </td>
                <td>${fileSize}</td>
                <td>
                    <span class="badge" style="background: #fef9c3; color: #854d0e;">
                        Baru
                    </span>
                </td>
                <td>
                    <button type="button" onclick="removeNewDocument(${doc.id})" 
                            class="text-red-600 hover:text-red-800 p-1"
                            title="Hapus">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </td>
            </tr>
        `;
    });
    
    // Jika tidak ada dokumen baru, biarkan tbody apa adanya
    if (newDocuments.length > 0) {
        // Append dokumen baru ke tbody
        tbody.insertAdjacentHTML('beforeend', html);
    }
    
    // Set file ke hidden input untuk setiap dokumen baru
    newDocuments.forEach(doc => {
        const hiddenInput = document.getElementById(`new-doc-file-${doc.id}`);
        if (hiddenInput && doc.file) {
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(doc.file);
            hiddenInput.files = dataTransfer.files;
        }
    });
    
    // Sembunyikan pesan "Belum ada dokumen" jika ada dokumen
    const noDocsMsg = document.getElementById('no-documents-message');
    if (noDocsMsg && ({{ $pipeline->documents->count() }} > 0 || newDocuments.length > 0)) {
        noDocsMsg.style.display = 'none';
    }
}
function removeNewDocument(docId) {
    const index = newDocuments.findIndex(d => d.id === docId);
    if (index > -1) {
        newDocuments.splice(index, 1);
        renderAllDocuments();
    }
}

function removeExistingDocument(docId) {
    if (!confirm('Hapus dokumen ini?')) return;
    
    // Sembunyikan row
    const row = document.getElementById(`existing-doc-row-${docId}`);
    if (row) {
        row.style.display = 'none';
    }
    
    // Tandai untuk dihapus
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'deleted_documents[]';
    input.value = docId;
    document.getElementById('pipeline-form').appendChild(input);
}

// Panggil renderAllDocuments saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    renderAllDocuments();
});
        // ============ ACCESSORIES FUNCTIONS ============
let currentMainRowId = null;
let selectedAccessories = new Set();
let accessoryItems = [];

function openAccessoriesModal(productId, rowId) {
    console.log('Opening accessories modal for product:', productId, 'row:', rowId);
    
    currentMainRowId = rowId;
    selectedAccessories.clear();
    document.getElementById('selected-count').textContent = '0';
    
    // Get product info from row
    const row = document.getElementById(`item-row-${rowId}`);
    if (row) {
        const productNama = row.querySelector('td:nth-child(2) span')?.textContent || '';
        document.getElementById('main-product-info').innerHTML = `<strong>${productNama}</strong>`;
    }
    
    // Show loading
    document.getElementById('select-all-section').style.display = 'none';
    document.getElementById('accessories-list').innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <div style="border: 3px solid #f3f3f3; border-top: 3px solid #3498db; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto 10px;"></div>
            <p style="color: #64748b;">Memuat data aksesoris...</p>
        </div>
    `;
    
    // Fetch accessories from server
    fetch(`/pipeline/api/products/${productId}/accessories`)
        .then(response => response.json())
        .then(data => {
            console.log('Accessories data:', data);
            
            if (!data.success) {
                document.getElementById('accessories-list').innerHTML = `
                    <div class="modal-empty">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p>${data.message || 'Gagal mengambil data aksesoris'}</p>
                    </div>
                `;
                return;
            }
            
            if (!data.data || data.data.length === 0) {
                document.getElementById('accessories-list').innerHTML = `
                    <div class="modal-empty">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <p>Tidak ada aksesoris untuk produk ini</p>
                    </div>
                `;
            } else {
                // Show select all section
                document.getElementById('select-all-section').style.display = 'block';
                
                let html = '<div style="display: flex; flex-direction: column; gap: 12px;">';
                data.data.forEach(acc => {
                    const accId = acc.id;
                    const harga = acc.harga || 0;
                    const unit = acc.unit || '-';
                    
                    html += `
                        <div style="display: flex; align-items: center; gap: 16px; padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;" data-accessory-id="${accId}">
                            <div style="flex: 1;">
                                <div style="font-weight: 600; color: #1e293b; margin-bottom: 4px;">
                                    <strong>${acc.kode_produk || ''}</strong> - ${acc.nama_produk || ''}
                                </div>
                                <div style="font-size: 11px; color: #64748b; display: flex; gap: 12px; margin-bottom: 4px;">
                                    <span>Tipe: ${acc.tipe_produk || '-'}</span>
                                    <span>Satuan: ${unit}</span>
                                </div>
                                <div style="font-weight: 600; color: #059669; font-size: 13px;">
                                    Rp ${new Intl.NumberFormat('id-ID').format(harga)}
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <input type="checkbox" 
                                       class="accessory-checkbox" 
                                       id="acc-check-${accId}" 
                                       data-id="${accId}"
                                       data-kode="${acc.kode_produk || ''}"
                                       data-nama="${acc.nama_produk || ''}"
                                       data-tipe="${acc.tipe_produk || 'aksesoris'}"
                                       data-harga="${harga}"
                                       data-unit="${unit}"
                                       data-qty="1"
                                       onchange="updateSelectedCount()"
                                       style="width: 18px; height: 18px; cursor: pointer; accent-color: #2563eb;">
                                <input type="number" 
                                       id="acc-qty-${accId}" 
                                       class="accessory-qty" 
                                       value="1" 
                                       min="1"
                                       style="width: 70px; height: 36px; padding: 0 8px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13px; text-align: center; outline: none;"
                                       onchange="updateAccessoryQty(${accId})">
                                <button type="button" 
                                        onclick="addSingleAccessory('${accId}')"
                                        style="padding: 8px 16px; background: #2563eb; color: white; border: none; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                    Tambah
                                </button>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                document.getElementById('accessories-list').innerHTML = html;
            }
            
            document.getElementById('accessories-modal').classList.add('is-open');
        })
        .catch(error => {
            console.error('Error fetching accessories:', error);
            document.getElementById('accessories-list').innerHTML = `
                <div class="modal-empty">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p>Gagal mengambil data aksesoris: ${error.message}</p>
                </div>
            `;
        });
}

function closeAccessoriesModal() {
    document.getElementById('accessories-modal').classList.remove('is-open');
    currentMainRowId = null;
    selectedAccessories.clear();
}

function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.accessory-checkbox:checked');
    selectedAccessories.clear();
    
    checkboxes.forEach(cb => {
        selectedAccessories.add(cb.dataset.id);
    });
    
    document.getElementById('selected-count').textContent = selectedAccessories.size;
}

function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('select-all-checkbox');
    const checkboxes = document.querySelectorAll('.accessory-checkbox');
    
    checkboxes.forEach(cb => {
        cb.checked = selectAllCheckbox.checked;
    });
    
    updateSelectedCount();
}

function updateAccessoryQty(accessoryId) {
    const qtyInput = document.getElementById(`acc-qty-${accessoryId}`);
    const checkbox = document.getElementById(`acc-check-${accessoryId}`);
    
    if (checkbox && qtyInput) {
        checkbox.dataset.qty = qtyInput.value;
    }
}

function addSingleAccessory(accessoryId) {
    const qtyInput = document.getElementById(`acc-qty-${accessoryId}`);
    const qty = qtyInput ? parseFloat(qtyInput.value) || 1 : 1;
    
    // Ambil data dari checkbox
    const checkbox = document.getElementById(`acc-check-${accessoryId}`);
    const accessoryName = checkbox ? checkbox.dataset.nama : 'Aksesoris';
    
    // Cek apakah aksesoris sudah ada
    const duplicateCheck = isProductExists(accessoryId);
    
    if (duplicateCheck.exists) {
        // Jika sudah ada, tambah quantity
        const existingRow = duplicateCheck.row;
        const qtyInput = existingRow.querySelector(`#qty_${duplicateCheck.rowId}`);
        if (qtyInput) {
            const currentQty = parseFloat(qtyInput.value) || 1;
            qtyInput.value = currentQty + qty;
            calculateItemTotal(duplicateCheck.rowId);
            alert(`Quantity "${accessoryName}" ditambahkan. Total sekarang: ${qtyInput.value}`);
        }
    } else {
        // Jika belum ada, tambah row baru
        addAccessoryToItems(accessoryId, qty);
    }
}

function addSelectedAccessories() {
    const checkboxes = document.querySelectorAll('.accessory-checkbox:checked');
    
    if (checkboxes.length === 0) {
        alert('Pilih minimal satu aksesoris!');
        return;
    }
    
    let addedCount = 0;
    let updatedCount = 0;
    
    checkboxes.forEach(cb => {
        const accessoryId = cb.dataset.id;
        const accessoryName = cb.dataset.nama;
        const qty = parseFloat(cb.dataset.qty) || 1;
        
        // Cek apakah aksesoris sudah ada
        const duplicateCheck = isProductExists(accessoryId);
        
        if (duplicateCheck.exists) {
            // Jika sudah ada, tambah quantity
            const existingRow = duplicateCheck.row;
            const qtyInput = existingRow.querySelector(`#qty_${duplicateCheck.rowId}`);
            if (qtyInput) {
                const currentQty = parseFloat(qtyInput.value) || 1;
                qtyInput.value = currentQty + qty;
                calculateItemTotal(duplicateCheck.rowId);
                updatedCount++;
            }
        } else {
            // Jika belum ada, tambah row baru
            addAccessoryToItems(accessoryId, qty);
            addedCount++;
        }
    });
    
    // Tampilkan ringkasan
    let message = '';
    if (addedCount > 0) message += `${addedCount} aksesoris baru ditambahkan. `;
    if (updatedCount > 0) message += `${updatedCount} aksesoris ditambah quantity.`;
    if (message) alert(message);
    
    closeAccessoriesModal();
}

function addAccessoryToItems(accessoryId, qty) {
    fetch(`/pipeline/api/products/${accessoryId}`)
        .then(res => res.json())
        .then(result => {
            if (result.success) {
                const acc = result.data;
                
                addItemFromModal({
                    product_id: acc.id,
                    kode_produk: acc.kode_produk || '',
                    nama_produk: acc.nama_produk || '',
                    kategori: acc.tipe_produk || 'aksesoris',
                    category_name: acc.kategori || 'Aksesoris',
                    unit: acc.unit || '-',
                    harga: acc.harga || 0,
                    qty: qty || 1
                });
            } else {
                alert('Gagal mengambil data aksesoris: ' + result.message);
            }
        })
        .catch(error => {
            console.error('Error fetching accessory:', error);
            alert('Gagal mengambil data aksesoris: ' + error.message);
        });
}

// ============ ACTIVITY MANAGEMENT FUNCTIONS ============
let activityList = [];
let activityCounter = {{ $pipeline->activities->count() }};
// Di awal file, setelah data dari server
const stagesData = @json($stages);
const pfsData = @json($pfs);

// Simpan ke window supaya bisa diakses fungsi lain
window.stagesData = stagesData;
window.pfsData = pfsData;

// Load existing activities ke dalam array
@foreach($pipeline->activities as $activity)
activityList.push({
    id: {{ $activity->id }},
    customer_id: '{{ $activity->customer_id }}',
    customer_name: '{{ $activity->customer->customer_name }}',
    tanggal: '{{ $activity->tanggal_activity }}',
    type_visit_id: {{ $activity->type_visit }},
    type_visit_name: '{{ $activity->visitType->nama_visit ?? '' }}',
    subject: '{{ addslashes($activity->subject) }}',
    result: '{{ addslashes($activity->result) }}',
    stage: '{{ $activity->stage }}',
    pf: '{{ $activity->pf }}',
    user: '{{ addslashes($activity->user_activity) }}',
    isExisting: true
});
@endforeach

function openActivityModal() {
    // Reset form
    document.getElementById('activity_tanggal').value = new Date().toISOString().slice(0, 10);
    document.getElementById('activity_type_visit').value = '';
    document.getElementById('activity_subject').value = '';
    document.getElementById('activity_result').value = '';
    document.getElementById('activity_stage').value = '';
    document.getElementById('activity_pf').value = '';
    document.getElementById('activity_user').value = '';
    
    document.getElementById('activity-modal').classList.add('is-open');
}

function closeActivityModal() {
    document.getElementById('activity-modal').classList.remove('is-open');
}

function saveActivity() {
      const customerSelect = document.getElementById('activity_customer');
    const customerId = customerSelect.value;
    const tanggal = document.getElementById('activity_tanggal').value;
    const typeVisitSelect = document.getElementById('activity_type_visit');
    const typeVisitId = typeVisitSelect.value;
    const typeVisitName = typeVisitSelect.options[typeVisitSelect.selectedIndex]?.text;
    const subject = document.getElementById('activity_subject').value.trim();
    const result = document.getElementById('activity_result').value.trim();
    const stage = document.getElementById('activity_stage').value;
    const pf = document.getElementById('activity_pf').value;
    const user = document.getElementById('activity_user').value.trim();
    
    // Validasi
    if (!tanggal) { alert('Pilih tanggal terlebih dahulu!'); return; }
    if (!typeVisitId) { alert('Pilih type visit terlebih dahulu!'); return; }
    if (!subject) { alert('Isi subject terlebih dahulu!'); return; }
    
    activityCounter++;
    const activityId = 'new_' + Date.now();
    
    const activityData = {
        id: activityId,
        customer_id: customerId,
        customer_name: customerName,
        tanggal: tanggal,
        type_visit_id: typeVisitId,
        type_visit_name: typeVisitName,
        subject: subject,
        result: result,
        stage: stage,
        pf: pf,
        user: user,
        isExisting: false
    };
    
    activityList.push(activityData);
    renderActivitiesTable();
    closeActivityModal();
}

function renderActivitiesTable() {
    const tbody = document.getElementById('activities-body');
    if (!tbody) return;
    
    let html = '';
    
    activityList.forEach((activity, index) => {
        const no = index + 1;
        
        let stageBadgeClass = '';
        let stageDisplay = '';
        switch(activity.stage) {
            case 'op': stageBadgeClass = 'badge-primary'; stageDisplay = 'OP'; break;
            case 'win': stageBadgeClass = 'badge-success'; stageDisplay = 'WIN'; break;
            case 'lose': stageBadgeClass = 'badge-danger'; stageDisplay = 'LOSE'; break;
            default: stageBadgeClass = 'badge-default'; stageDisplay = activity.stage || '-';
        }
        
        html += `
            <tr id="activity-row-${activity.id}">
                <td class="text-center">${no}</td>
                <td class="text-center">${formatActivityDate(activity.tanggal)}</td>
                <td><span class="badge badge-primary">${escapeHtml(activity.type_visit_name)}</span></td>
                <td class="font-medium">${escapeHtml(activity.subject)}</td>
                <td class="text-sm text-gray-600">${escapeHtml(activity.result) || '-'}</td>
                <td class="text-center">${activity.stage ? `<span class="badge ${stageBadgeClass}">${stageDisplay}</span>` : '-'}</td>
                <td class="text-center">${activity.pf ? activity.pf + '%' : '-'}</td>
                <td>${escapeHtml(activity.user) || '-'}</td>
                <td class="text-center">
                    ${activity.isExisting ? `
                        <input type="hidden" name="activities[${activity.id}][id]" value="${activity.id}">
                        <input type="hidden" name="activities[${activity.id}][tanggal]" value="${activity.tanggal}">
                        <input type="hidden" name="activities[${activity.id}][type_visit_id]" value="${activity.type_visit_id}">
                        <input type="hidden" name="activities[${activity.id}][subject]" value="${escapeHtml(activity.subject)}">
                        <input type="hidden" name="activities[${activity.id}][result]" value="${escapeHtml(activity.result)}">
                        <input type="hidden" name="activities[${activity.id}][stage]" value="${activity.stage}">
                        <input type="hidden" name="activities[${activity.id}][pf]" value="${activity.pf}">
                        <input type="hidden" name="activities[${activity.id}][user]" value="${escapeHtml(activity.user)}">
                    ` : `
                        <input type="hidden" name="new_activities[${activity.id}][tanggal]" value="${activity.tanggal}">
                        <input type="hidden" name="new_activities[${activity.id}][type_visit_id]" value="${activity.type_visit_id}">
                        <input type="hidden" name="new_activities[${activity.id}][subject]" value="${escapeHtml(activity.subject)}">
                        <input type="hidden" name="new_activities[${activity.id}][result]" value="${escapeHtml(activity.result)}">
                        <input type="hidden" name="new_activities[${activity.id}][stage]" value="${activity.stage}">
                        <input type="hidden" name="new_activities[${activity.id}][pf]" value="${activity.pf}">
                        <input type="hidden" name="new_activities[${activity.id}][user]" value="${escapeHtml(activity.user)}">
                    `}
                    <button type="button" class="btn-remove-item" onclick="removeActivity('${activity.id}')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function removeActivity(activityId) {
    if (confirm('Hapus aktivitas ini?')) {
        const index = activityList.findIndex(a => a.id == activityId);
        if (index > -1) {
            const removed = activityList.splice(index, 1)[0];
            
            // Jika aktivitas existing, tandai untuk dihapus
            if (removed.isExisting) {
                const deleteFlag = document.createElement('input');
                deleteFlag.type = 'hidden';
                deleteFlag.name = 'deleted_activities[]';
                deleteFlag.value = removed.id;
                document.getElementById('pipeline-form').appendChild(deleteFlag);
            }
        }
        renderActivitiesTable();
    }
}

function formatActivityDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Tambahkan fungsi isProductExists jika belum ada
function isProductExists(productId, excludeRowId = null) {
    const rows = document.querySelectorAll('#items-body tr');
    for (let row of rows) {
        if (excludeRowId && row.id === `item-row-${excludeRowId}`) continue;
        
        const input = row.querySelector('input[name$="[product_id]"]');
        if (input && input.value == productId) {
            return {
                exists: true,
                rowId: row.id.replace('item-row-', ''),
                row: row
            };
        }
    }
    return { exists: false };
}

// ============ LOAD CUSTOMER DARI STAKEHOLDERS ============
function loadCustomersFromStakeholders() {
    const customerSelect = document.getElementById('activity_customer');
    if (!customerSelect) return;
    
    // Ambil semua customer dari tabel stakeholders
    const stakeholderRows = document.querySelectorAll('#stakeholders-body tr');
    const customerIds = [];
    const customers = [];
    
    stakeholderRows.forEach(row => {
        const custId = row.querySelector('input[name$="[cust_id]"]')?.value;
        const companyName = row.querySelector('td:nth-child(2) span')?.textContent || '-';
        
        if (custId && !customerIds.includes(custId)) {
            customerIds.push(custId);
            customers.push({ id: custId, name: companyName });
        }
    });
    
    // Isi dropdown
    customerSelect.innerHTML = '<option value="">-- Pilih Customer --</option>';
    
    if (customers.length === 0) {
        customerSelect.innerHTML = '<option value="">Tidak ada customer (tambah stakeholder dulu)</option>';
    } else {
        customers.forEach(customer => {
            customerSelect.innerHTML += `<option value="${customer.id}">${customer.name}</option>`;
        });
    }
}

// Update fungsi openActivityModal
function openActivityModal() {
    // Reset form
    document.getElementById('activity_tanggal').value = new Date().toISOString().slice(0, 10);
    document.getElementById('activity_type_visit').value = '';
    document.getElementById('activity_subject').value = '';
    document.getElementById('activity_result').value = '';
    document.getElementById('activity_stage').value = '';
    document.getElementById('activity_pf').value = '';
    
    // Load customer dari stakeholders
    loadCustomersFromStakeholders();
    
    // Buka modal
    document.getElementById('activity-modal').classList.add('is-open');
}

// Update fungsi saveActivity
function saveActivity() {
    const customerId = document.getElementById('activity_customer').value;
    const customerName = document.getElementById('activity_customer').options[document.getElementById('activity_customer').selectedIndex]?.text;
    const tanggal = document.getElementById('activity_tanggal').value;
    const typeVisitSelect = document.getElementById('activity_type_visit');
    const typeVisitId = typeVisitSelect.value;
    const typeVisitName = typeVisitSelect.options[typeVisitSelect.selectedIndex]?.text;
    const subject = document.getElementById('activity_subject').value.trim();
    const result = document.getElementById('activity_result').value.trim();
    const stage = document.getElementById('activity_stage').value;
    const pf = document.getElementById('activity_pf').value;
    const user = document.getElementById('activity_user').value.trim();
    
    // Validasi
    if (!customerId) {
        alert('Pilih customer terlebih dahulu!');
        return;
    }
    if (!tanggal) {
        alert('Pilih tanggal terlebih dahulu!');
        return;
    }
    if (!typeVisitId) {
        alert('Pilih type visit terlebih dahulu!');
        return;
    }
    if (!subject) {
        alert('Isi subject terlebih dahulu!');
        return;
    }
    
    activityCounter++;
    const activityId = 'new_' + Date.now();
    
    const activityData = {
        id: activityId,
        cust_id: customerId,
        customer_name: customerName,
        tanggal: tanggal,
        type_visit_id: typeVisitId,
        type_visit_name: typeVisitName,
        subject: subject,
        result: result,
        stage: stage,
        pf: pf,
        user: user,
        isExisting: false
    };
    
    activityList.push(activityData);
    renderActivitiesTable();
    closeActivityModal();
}

/// Update renderActivitiesTable untuk menampilkan customer
function renderActivitiesTable() {
    const tbody = document.getElementById('activities-body');
    if (!tbody) return;
    
    let html = '';
    
    activityList.forEach((activity, index) => {
        const no = index + 1;
        
        // Ambil nama stage dari data stages (sudah di-pass dari server)
        let stageDisplay = '-';
        let stagePercent = '';
        
        if (activity.stage && window.stagesData) {
            const stageData = window.stagesData.find(s => s.id == activity.stage);
            if (stageData) {
                stageDisplay = stageData.stage_name;
                stagePercent = stageData.stage_percent;
            }
        }
        
        // Ambil nama PF
        let pfDisplay = '-';
        if (activity.pf && window.pfsData) {
            const pfData = window.pfsData.find(p => p.id == activity.pf);
            if (pfData) {
                pfDisplay = pfData.pf_name + ' (' + pfData.pf_percent + '%)';
            }
        }
        
        html += `
            <tr id="activity-row-${activity.id}">
                <td class="text-center">${no}</td>
                <td class="text-sm text-gray-800">${escapeHtml(activity.customer_name || '-')}</td>
                <td class="text-center">${formatActivityDate(activity.tanggal)}</td>
                <td><span class="badge badge-primary">${escapeHtml(activity.type_visit_name)}</span></td>
                <td class="font-medium">${escapeHtml(activity.subject)}</td>
                <td class="text-sm text-gray-600">${escapeHtml(activity.result) || '-'}</td>
                <td class="text-center">${stageDisplay}</td>
                <td class="text-center">${pfDisplay}</td>
                      <td>${escapeHtml(activity.user) || '-'}</td>
                ${activity.isExisting ? `
                    <td class="text-center">
                        <input type="hidden" name="activities[${activity.id}][id]" value="${activity.id}">
                        <input type="hidden" name="activities[${activity.id}][cust_id]" value="${activity.cust_id}">
                        <input type="hidden" name="activities[${activity.id}][tanggal]" value="${activity.tanggal}">
                        <input type="hidden" name="activities[${activity.id}][type_visit_id]" value="${activity.type_visit_id}">
                        <input type="hidden" name="activities[${activity.id}][subject]" value="${escapeHtml(activity.subject)}">
                        <input type="hidden" name="activities[${activity.id}][result]" value="${escapeHtml(activity.result)}">
                        <input type="hidden" name="activities[${activity.id}][stage]" value="${activity.stage}">
                        <input type="hidden" name="activities[${activity.id}][pf]" value="${activity.pf}">
                        <button type="button" class="btn-remove-item" onclick="removeActivity('${activity.id}')">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </td>
                ` : `
                    <td class="text-center">
                        <input type="hidden" name="new_activities[${activity.id}][cust_id]" value="${activity.cust_id}">
                        <input type="hidden" name="new_activities[${activity.id}][tanggal]" value="${activity.tanggal}">
                        <input type="hidden" name="new_activities[${activity.id}][type_visit_id]" value="${activity.type_visit_id}">
                        <input type="hidden" name="new_activities[${activity.id}][subject]" value="${escapeHtml(activity.subject)}">
                        <input type="hidden" name="new_activities[${activity.id}][result]" value="${escapeHtml(activity.result)}">
                        <input type="hidden" name="new_activities[${activity.id}][stage]" value="${activity.stage}">
                        <input type="hidden" name="new_activities[${activity.id}][pf]" value="${activity.pf}">
                        <button type="button" class="btn-remove-item" onclick="removeActivity('${activity.id}')">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </td>
                `}
            </tr>
        `;
    });
    
    if (activityList.length === 0) {
        html = `
            <tr>
                <td colspan="9" class="text-center py-8 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p>Belum ada aktivitas yang ditambahkan</p>
                </td>
            </tr>
        `;
    }
    
    tbody.innerHTML = html;
}
    </script>
    {{-- JavaScript untuk multi-select --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('multiSelectContainer');
    const trigger = document.getElementById('multiSelectTrigger');
    const dropdown = document.getElementById('multiSelectDropdown');
    const originalSelect = document.getElementById('suggested_product_original');
    const tagsContainer = document.getElementById('multiSelectTags');
    const optionsContainer = document.getElementById('multiSelectOptions');
    const searchInput = document.getElementById('multiSelectSearch');
    
    let selectedValues = new Set();
    
    // Load initial values dari old() atau database
    function loadInitialValues() {
        for (let i = 0; i < originalSelect.options.length; i++) {
            if (originalSelect.options[i].selected) {
                selectedValues.add(originalSelect.options[i].value);
            }
        }
        renderTags();
        updateCheckboxes();
    }
    
    // Render tags yang sudah dipilih
    function renderTags() {
        tagsContainer.innerHTML = '';
        
        selectedValues.forEach(value => {
            const tag = document.createElement('span');
            tag.className = 'multi-select-tag';
            tag.innerHTML = `
                ${escapeHtml(value)}
                <span class="multi-select-tag-remove" data-value="${escapeHtml(value)}">×</span>
            `;
            tagsContainer.appendChild(tag);
        });
        
        // Add remove event ke setiap tag
        document.querySelectorAll('.multi-select-tag-remove').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const value = this.getAttribute('data-value');
                selectedValues.delete(value);
                renderTags();
                updateCheckboxes();
                updateOriginalSelect();
            });
        });
    }
    
    // Update checkbox sesuai selectedValues
    function updateCheckboxes() {
        document.querySelectorAll('.multi-select-checkbox').forEach(checkbox => {
            checkbox.checked = selectedValues.has(checkbox.value);
        });
    }
    
    // Update hidden original select untuk form submission
    function updateOriginalSelect() {
        for (let i = 0; i < originalSelect.options.length; i++) {
            originalSelect.options[i].selected = selectedValues.has(originalSelect.options[i].value);
        }
    }
    
    // Toggle dropdown
    trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        dropdown.classList.toggle('show');
        trigger.classList.toggle('active');
    });
    
    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function(e) {
        if (!container.contains(e.target)) {
            dropdown.classList.remove('show');
            trigger.classList.remove('active');
        }
    });
    
    // Pilih/deselect option saat klik
    optionsContainer.addEventListener('click', function(e) {
        const option = e.target.closest('.multi-select-option');
        if (option) {
            const checkbox = option.querySelector('.multi-select-checkbox');
            const value = checkbox.value;
            
            if (selectedValues.has(value)) {
                selectedValues.delete(value);
            } else {
                selectedValues.add(value);
            }
            
            renderTags();
            updateCheckboxes();
            updateOriginalSelect();
        }
    });
    
    // Filter pencarian
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            document.querySelectorAll('.multi-select-option').forEach(option => {
                const text = option.textContent.toLowerCase();
                option.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    loadInitialValues();
});

// ============ CUSTOMER MANAGEMENT ============

// Buka modal tambah customer
// Buka modal tambah customer
function openAddCustomerModal() {
    // Tutup modal pilih customer dulu
    closeModalPilihCustomer();
    
    const modal = document.getElementById('customerModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Reset form
        const form = document.getElementById('customerForm');
        if (form) form.reset();
    }
}

// Tutup modal tambah customer
function closeCustomerModal() {
    const modal = document.getElementById('customerModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}
// Format NPWP otomatis
function formatNPWP(input) {
    let value = input.value.replace(/[^\d]/g, '');
    
    if (value.length > 15) {
        value = value.substring(0, 15);
    }
    
    if (value.length >= 2) {
        value = value.substring(0, 2) + '.' + value.substring(2);
    }
    if (value.length >= 6) {
        value = value.substring(0, 6) + '.' + value.substring(6);
    }
    if (value.length >= 9) {
        value = value.substring(0, 9) + '.' + value.substring(9);
    }
    if (value.length >= 11) {
        value = value.substring(0, 11) + '-' + value.substring(11);
    }
    if (value.length >= 15) {
        value = value.substring(0, 15) + '.' + value.substring(15);
    }
    
    input.value = value;
}

// Event listener untuk format NPWP
document.addEventListener('DOMContentLoaded', function() {
    const npwpInput = document.getElementById('customer_npwp');
    if (npwpInput) {
        npwpInput.addEventListener('input', function() {
            formatNPWP(this);
        });
    }
});

// Simpan customer
// Simpan customer
async function saveCustomer(event) {
    if (event) event.preventDefault();
    
    // Ambil nilai dari form
    const companyName = document.getElementById('customer_name')?.value;
    const customerName = document.getElementById('customer_pic')?.value;
      const tglLahir = document.getElementById('tgl_lahir')?.value;
    const customerTypeId = document.getElementById('customer_type')?.value;
    const npwp = document.getElementById('customer_npwp')?.value;
    const email = document.getElementById('customer_email')?.value;
    const phone = document.getElementById('customer_phone')?.value;
    const address = document.getElementById('customer_address')?.value;
    
    // Ambil partner_id (bisa dari select atau hidden input)
    let partnerId = document.getElementById('customer_partner')?.value;
    let sbuKoordinatorId = document.getElementById('customer_sbu')?.value;
    
    // Ambil NAMA partner dan sbu (dengan cara yang berbeda untuk admin dan partner)
    let partnerName = '-';
    let sbuName = '-';
    let typeName = '-';
    
    // Ambil type name dari select
    const typeSelect = document.getElementById('customer_type');
    if (typeSelect && typeSelect.selectedIndex >= 0) {
        const selectedOption = typeSelect.options[typeSelect.selectedIndex];
        typeName = selectedOption ? (selectedOption.text || '-') : '-';
    }
    
    // CEK ROLE: Apakah admin pusat atau partner?
    @if(auth()->user()->hasRole('admin_pusat'))
        // ADMIN PUSAT: ambil dari select
        const partnerSelect = document.getElementById('customer_partner');
        if (partnerSelect && partnerSelect.selectedIndex >= 0) {
            const selectedOption = partnerSelect.options[partnerSelect.selectedIndex];
            partnerName = selectedOption ? (selectedOption.text || '-') : '-';
        }
        
        const sbuSelect = document.getElementById('customer_sbu');
        if (sbuSelect && sbuSelect.selectedIndex >= 0) {
            const selectedOption = sbuSelect.options[sbuSelect.selectedIndex];
            sbuName = selectedOption ? (selectedOption.text || '-') : '-';
        }
    @else
        // PARTNER: ambil dari text yang sudah ditampilkan di input readonly
        const partnerInput = document.querySelector('#customerModal .form-group input[readonly][style*="background-color"]');
        if (partnerInput) {
            partnerName = partnerInput.value || '-';
        }
        
        const sbuInput = document.querySelectorAll('#customerModal .form-group input[readonly][style*="background-color"]')[1];
        if (sbuInput) {
            sbuName = sbuInput.value || '-';
        }
        
        // Untuk partner, partner_id dan sbu_id sudah dari hidden input, tidak perlu diambil dari select
    @endif
    
    // Validasi
    if (!companyName) {
        alert('Nama Perusahaan wajib diisi!');
        return;
    }
    if (!customerName) {
        alert('Nama PIC wajib diisi!');
        return;
    }
    if (!customerTypeId) {
        alert('Pilih Type Customer!');
        return;
    }
    if (!partnerId) {
        alert('Partner tidak valid!');
        return;
    }
    
    // Debug
    console.log('Data yang akan dikirim:', {
        companyName, customerName, customerTypeId, partnerId, sbuKoordinatorId,
        partnerName, sbuName, typeName
    });
    
    // Siapkan data
    const formData = new FormData();
    formData.append('company_name', companyName);
    formData.append('customer_name', customerName);
    formData.append('tgl_lahir', tglLahir);
    formData.append('customer_type_id', customerTypeId);
    formData.append('partner_id', partnerId);
    formData.append('npwp', npwp || '');
    formData.append('sbu_koordinator_id', sbuKoordinatorId || '');
    formData.append('email', email || '');
    formData.append('phone', phone || '');
    formData.append('address', address || '');
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    if (csrfToken) formData.append('_token', csrfToken);
    
    const saveBtn = document.querySelector('#customerModal .btn-primary');
    const originalText = saveBtn?.innerHTML;
    if (saveBtn) {
        saveBtn.innerHTML = 'Menyimpan...';
        saveBtn.disabled = true;
    }
    
    try {
        const response = await fetch('/customers/ajax-store', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken || '',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        
        const result = await response.json();
        
        console.log('Response:', result);
        
        if (response.ok && result.success) {
    const customer = result.customer;
    
    if (!customer || !customer.id) {
        throw new Error('Data customer tidak lengkap');
    }
    
    const wilayahName = result.wilayah_formatted || '-';
    
    // 🔥 BUAT OBJEK CUSTOMER BARU 🔥
    const newCustomer = {
        id: customer.id,
        nama_perusahaan: customer.company_name || companyName,
        pic: customer.customer_name || customerName,
        type: typeName,
        kelompok: result.customer_kelompok || '',
        partner: partnerName,
        sbu: sbuName,
        wilayah: wilayahName
    };
    
    // 🔥 TAMBAHKAN KE customerData 🔥
    if (typeof customerData !== 'undefined' && customerData) {
        customerData.push(newCustomer);
    } else {
        window.customerData = [newCustomer];
    }
    
    // 🔥 TUTUP MODAL TAMBAH CUSTOMER 🔥
    closeCustomerModal();
    
    // 🔥 BUKA MODAL PILIH CUSTOMER 🔥
    openModalPilihCustomer();
    
    // 🔥 RENDER ULANG TABEL CUSTOMER DI MODAL 🔥
    renderCustomerModal();
    
    showNotification('Customer berhasil ditambahkan!', 'success');
} else {
            throw new Error(result.message || 'Gagal menyimpan');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Gagal menyimpan customer', 'error');
    } finally {
        if (saveBtn) {
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;
        }
    }
}
// Fungsi notifikasi (tanpa alert)
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    const colors = {
        success: '#10b981',
        error: '#ef4444',
        info: '#3b82f6'
    };
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        border-radius: 8px;
        color: white;
        z-index: 9999;
        background: ${colors[type] || '#3b82f6'};
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideInRight 0.3s ease-out;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}
</script>
<script>
function formatRupiahDisplay(input) {
    let nilai = input.value.replace(/[^\d]/g, '');
    let angka = parseInt(nilai) || 0;
    
    // Update hidden input
    const hiddenInput = document.getElementById('estimate_value');
    if (hiddenInput) {
        hiddenInput.value = angka;
    }
    
    // Format tampilan
    if (angka > 0) {
        input.value = 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    } else {
        input.value = '';
    }
}
</script>
</x-app-layout>