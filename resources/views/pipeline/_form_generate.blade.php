{{-- resources/views/pipeline/_form_generate.blade.php --}}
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

    /* MODAL STYLES */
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

    .accessory-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .accessory-info {
        flex: 1;
    }

    .accessory-name {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .accessory-details {
        font-size: 11px;
        color: #64748b;
        display: flex;
        gap: 12px;
    }

    .accessory-price {
        font-weight: 600;
        color: #059669;
        font-size: 13px;
    }

    .accessory-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .accessory-qty {
        width: 70px;
        height: 36px;
        padding: 0 8px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        text-align: center;
    }

    .accessory-add-btn {
        padding: 8px 16px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .select-all-section {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 10px;
        padding: 16px;
        margin: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .select-all-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .select-all-checkbox {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #2563eb;
    }

    .select-all-label {
        font-weight: 600;
        color: #0369a1;
    }

    .select-all-btn {
        padding: 6px 14px;
        background: white;
        color: #2563eb;
        border: 1.5px solid #2563eb;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .select-all-btn:hover {
        background: #2563eb;
        color: white;
    }
</style>

{{-- INFORMASI DASAR PIPELINE --}}
<form action="{{ route('partnership.pipeline.store-generate') }}"
      method="POST"
      enctype="multipart/form-data"
      id="pipeline-form">
    @csrf
    <input type="hidden" name="project_id" value="{{ $project->id }}">

<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #e0f2fe; color: #0369a1;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Informasi Dasar Pipeline</h3>
            <p class="form-section-subtitle">Data utama pipeline proyek</p>
        </div>
    </div>
    <input type="hidden" name="customer_id" value="{{ $customer->id }}">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label class="form-label">Pipeline Name <span class="text-red-500">*</span></label>
            <input type="text" 
                   name="pipeline_name" 
                   id="pipeline_name"
                   value="{{ old('pipeline_name') }}"
                   class="form-control @error('pipeline_name') error @enderror"
                   placeholder="Masukkan nama pipeline"
                   required>
            @error('pipeline_name')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">Pipeline Code <span class="text-red-500">*</span></label>
            <input type="text" 
                   name="pipeline_code" 
                   id="pipeline_code"
                   value="{{ old('pipeline_code', $pipeline_code) }}"
                   class="form-control bg-gray-100 @error('pipeline_code') error @enderror"
                   readonly
                   required>
            @error('pipeline_code')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
    <label class="form-label">Status Pipeline <span class="text-red-500">*</span></label>
    <select name="status" class="form-select @error('status') error @enderror" required>
        <option value="op" {{ old('status', 'new') == 'op' ? 'selected' : '' }}>OP</option>
        <option value="new" {{ old('status', 'new') == 'new' ? 'selected' : '' }}>New</option>
    </select>
    @error('status')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>
    </div>
        
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
         <div>
    <label class="form-label">Project Registrasi Name</label>
    <input type="text" 
           name="projectreg_name" 
           value="{{ old('projectreg_name', $project->nama_paket ?? $project->projectreg_name ?? '') }}"
           class="form-control @error('projectreg_name') error @enderror"
           placeholder="Nama registrasi proyek"
           readonly>
    @error('projectreg_name')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="form-label">Nomor Project Registrasi</label>
    <input type="text" 
           name="projectreg_number" 
           value="{{ old('projectreg_number', $project->nomor_registrasi ?? $project->projectreg_code ?? $project->id) }}"
           class="form-control @error('projectreg_number') error @enderror"
           placeholder="Nomor registrasi proyek"
           readonly>
    @error('projectreg_number')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="form-label">Type Project</label>
    <input type="text" 
           value="{{ old('projectreg_type', 
               $project->projectreg_type == 'B' ? 'BCI - Asia' : 
               ($project->projectreg_type == 'O' ? 'Other' : '-')
           ) }}"
           class="form-control bg-gray-100 @error('projectreg_type') error @enderror"
           readonly>
    
    {{-- TAMBAHKAN HIDDEN INPUT UNTUK KODE ASLI (B/O) --}}
    <input type="hidden" 
           name="projectreg_type" 
           value="{{ $project->projectreg_type }}">
    
    @error('projectreg_type')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="form-label">Alamat Proyek</label>
    <div class="form-control bg-gray-100" style="height: auto; min-height: 40px; padding: 8px 12px;">
        {{ $project->alamat_proyek ?? '-' }}
    </div>
    {{-- Kalo mau tetap kirim data ke controller --}}
    <input type="hidden" name="alamat_proyek" value="{{ $project->alamat_proyek ?? '' }}">
</div>
        
        <div>
    <label class="form-label">Wilayah</label>
    <select name="kode_wilayah_id" class="form-select @error('kode_wilayah_id') error @enderror">
        <option value="">-- Pilih Wilayah --</option>
        @foreach($wilayah as $w)
            <option value="{{ $w->id }}" 
                {{ old('kode_wilayah_id', $project->kode_wilayah_id) == $w->id ? 'selected' : '' }}>
                {{ $w->nama }} ({{ $w->tipe }})
            </option>
        @endforeach
    </select>
    @error('kode_wilayah_id')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-1 gap-6 mt-4">
       <div>
    <label class="form-label">Collaboration</label>
    <div class="flex items-center gap-4 mt-2">
        <label class="inline-flex items-center">
            <input type="radio" name="collaboration" value="Y" class="form-radio" 
                {{ old('collaboration', $project->collaboration) == 'C' ? 'checked' : '' }}>
            <span class="ml-2 text-sm">Ya (C)</span>
        </label>
        <label class="inline-flex items-center">
            <input type="radio" name="collaboration" value="N" class="form-radio" 
                {{ old('collaboration', $project->collaboration) == 'N' ? 'checked' : '' }}>
            <span class="ml-2 text-sm">Tidak (N)</span>
        </label>
    </div>
    @error('collaboration')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>
    </div>
</div>

{{-- BCI INFORMATION --}}
@if(isset($project) && $project->projectreg_type == 'B')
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
            <input type="text" 
                   name="bci_id_manual" 
                   id="bci_id_manual"
                 value="{{ old('bci_id_manual', $project->bci_id ?? '') }}"
                   class="form-control @error('bci_id_manual') error @enderror"
                   placeholder="Isi jika ada">
            @error('bci_id_manual')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div>
            <label class="form-label">BCI Stage <span class="text-red-500">*</span></label>
            <select name="bci_id" id="bci_id" class="form-select @error('bci_id') error @enderror">
                <option value="">-- Pilih BCI Stage --</option>
                @foreach($bciList as $bci)
                    <option value="{{ $bci->id }}" 
                            data-stage="{{ $bci->bci_stage }}"
                            data-status="{{ $bci->bci_status }}"
                            data-kode="{{ $bci->kode_bci }}"
                            data-warna="{{ $bci->warna }}"
                            {{ old('bci_id', $project->bci_stage_id ?? '') == $bci->id ? 'selected' : '' }}>
                        {{ $bci->bci_stage }}% - {{ $bci->bci_status }}
                    </option>
                @endforeach
            </select>
            @error('bci_id')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="form-label">BCI Status</label>
            <input type="text" 
                   id="bci_status_display"
                   class="form-control bg-gray-100" 
                   readonly
                   placeholder="Pilih BCI Stage terlebih dahulu"
                   value="{{ old('bci_id') 
                       ? $bciList->firstWhere('id', old('bci_id'))?->bci_status . ' (' . $bciList->firstWhere('id', old('bci_id'))?->bci_stage . '%)' 
                       : (isset($project->bci_stage_id) && $project->bci_stage_id ? $bciList->firstWhere('id', $project->bci_stage_id)?->bci_status . ' (' . $bciList->firstWhere('id', $project->bci_stage_id)?->bci_stage . '%)' : '') }}">
        </div>
    </div>
</div>
@endif

{{-- ESTIMASI NILAI PROYEK --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #fef9c3; color: #854d0e;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Estimasi Nilai Proyek</h3>
            <p class="form-section-subtitle">Perkiraan nilai dan timeline</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
   <div>
    <label class="form-label">Estimate Value</label>
    
    {{-- Input untuk tampilan user (dengan format Rp) --}}
    <input type="text" 
           id="estimate_value_display"
           value="{{ old('estimate_value', $project->estimate_value ? 'Rp ' . number_format($project->estimate_value, 0, ',', '.') : '') }}"
           class="form-control @error('estimate_value') error @enderror"
           placeholder="0"
           oninput="formatRupiahDisplay(this)">
    
    {{-- Input hidden untuk angka murni ke server --}}
    <input type="hidden" 
           name="estimate_value" 
           id="estimate_value"
           value="{{ old('estimate_value', $project->estimate_value ?? '') }}">
    
    @error('estimate_value')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>
    
    <div>
        <label class="form-label">Suggested Product</label>
        <input type="text" 
               name="suggested_product" 
               value="{{ old('suggested_product', $project->suggested_product ?? '') }}"
               class="form-control @error('suggested_product') error @enderror"
               placeholder="Produk yang disarankan">
        @error('suggested_product')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
    <div>
    <label class="form-label">Estimate Const Start</label>
    <input type="date" 
           name="estimate_const_start" 
           value="{{ old('estimate_const_start', $project->estimate_const_start ? $project->estimate_const_start->format('Y-m-d') : '') }}"
           class="form-control @error('estimate_const_start') error @enderror">
    @error('estimate_const_start')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>
    
    <div>
        <label class="form-label">Estimate Const End</label>
        <input type="date" 
               name="estimate_const_end" 
                 value="{{ old('estimate_const_start', $project->estimate_const_end ? $project->estimate_const_end->format('Y-m-d') : '') }}"
               class="form-control @error('estimate_const_end') error @enderror">
        @error('estimate_const_end')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>
    </div>
</div>

{{-- PIPELINE ITEMS --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #f1f5f9; color: #334155;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Pipeline Items</h3>
            <p class="form-section-subtitle">Produk-produk dalam pipeline</p>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="items-table" id="items-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="30%">Nama Produk</th>
                    <th width="10%">Satuan</th>
                    <th width="8%">Qty</th>
                    <th width="12%">Harga</th>
                    <th width="8%">Diskon %</th>
                    <th width="8%">Diskon Rp</th>
                    <th width="12%">Total</th>
                    <th width="7%">Aksi</th>
                </tr>
            </thead>
            <tbody id="items-body">
                {{-- Items akan ditambahkan via JavaScript --}}
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8" class="text-right font-bold">SUBTOTAL</td>
                    <td class="text-right font-bold" id="subtotal">Rp 0</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
    
    <div class="mt-4">
        <div class="mb-4">
            <button type="button" class="btn-add-item" onclick="openModal()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Item
            </button>
        </div>
        
        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
            <div class="flex justify-end items-center mb-3">
                <div class="w-64">
                    <div class="flex justify-between items-center py-2 border-t border-gray-200">
                        <span class="text-sm text-gray-600">Diskon:</span>
                        <div class="relative w-36">
                            <input type="text" 
                                   name="diskon_display" 
                                   id="diskon_display"
                                   value="{{ old('diskon', 0) ? 'Rp ' . number_format(old('diskon', 0), 0, ',', '.') : 'Rp 0' }}"
                                   class="form-control w-full text-right text-sm"
                                   style="height: 32px;"
                                   oninput="formatRupiahDiskon(this)">
                            <input type="hidden" name="diskon" id="diskon" value="{{ old('diskon', 0) }}">
                        </div>
                    </div>
                    <div class="flex justify-between items-center py-2 border-t border-gray-200">
                        <span class="text-sm text-gray-600">PPN (11%):</span>
                        <div class="relative w-36">
                            <input type="text" 
                                   name="ppn_display" 
                                   id="ppn_display"
                                   value="Rp 0"
                                   class="form-control w-full text-right text-sm bg-gray-100"
                                   style="height: 32px;"
                                   readonly>
                            <input type="hidden" name="ppn" id="ppn" value="0">
                        </div>
                    </div>
                    <div class="flex justify-between items-center py-3 border-t-2 border-gray-300 mt-2">
                        <span class="text-base font-bold text-gray-700">Total Harga:</span>
                        <span class="text-xl font-bold text-blue-700" id="display-grand-total">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- PIPELINE STAKEHOLDERS --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #fef9c3; color: #854d0e;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Pipeline Stakeholders</h3>
            <p class="form-section-subtitle">Para pemangku kepentingan dalam pipeline</p>
        </div>
    </div>
    
    <div class="mb-4">
        <!-- <div class="flex gap-2 items-end">
            <div class="flex-1">
                <label class="form-label">Tambah Stakeholder</label>
                <select id="stakeholder_select" class="form-select">
                    <option value="">-- Pilih Customer --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" 
                                data-nama="{{ $customer->company_name ?? $customer->customer_name }}"
                                data-kategori="{{ $customer->customerType->name ?? '-' }}"
                                data-kategori-id="{{ $customer->customer_type_id ?? '' }}">
                            {{ $customer->company_name ?? $customer->customer_name }} 
                            @if($customer->customerType)
                                ({{ $customer->customerType->name }})
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="btn-add-item mb-1" onclick="addStakeholder()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah
            </button>
        </div>
    </div> -->
    
    <div class="overflow-x-auto">
        <table class="items-table" id="stakeholders-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="40%">Nama Stakeholder</th>
                    <th width="40%">Perusahaan</th>
                    <th width="40%">Kategori</th>
                    <!-- <th width="15%">Aksi</th> -->
                </tr>
            </thead>
            <tbody id="stakeholders-body">
    {{-- STAKEHOLDER DARI PROJECT OTOMATIS --}}
    @if(isset($projectStakeholders) && count($projectStakeholders) > 0)
        @foreach($projectStakeholders as $index => $sh)
            @if($sh->customer) {{-- Pastikan customer ada --}}
            <tr id="stakeholder-row-{{ $index }}" data-cust-id="{{ $sh->customer->id }}">
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $sh->customer->company_name ?? $sh->customer->customer_name ?? '-' }}</td>
                <td>{{ $sh->customer->company_name ?? $sh->customer->customer_name ?? '-' }}</td>
                <td>
                    <span class="badge badge-default">{{ $sh->customer->customerType->name ?? 'Umum' }}</span>
                    <input type="hidden" name="stakeholders[{{ $index }}][customer_type_id]" value="{{ $sh->customer->customer_type_id ?? '' }}">
                </td>
                <td class="text-center">
                    <input type="hidden" name="stakeholders[{{ $index }}][cust_id]" value="{{ $sh->customer->id }}">
                    <!-- <button type="button" class="btn-remove-item" onclick="removeStakeholder({{ $index }}, '{{ $sh->customer->id }}')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button> -->
                </td>
            </tr>
            @endif
        @endforeach
    @else
        <tr>
            <td colspan="5" class="text-center py-4 text-gray-500">
                Tidak ada stakeholder dari project ini
            </td>
        </tr>
    @endif
</tbody>
        </table>
    </div>
</div>

{{-- PIPELINE DOCUMENTS --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #ede9fe; color: #5b21b6;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Pipeline Documents</h3>
            <p class="form-section-subtitle">Dokumen-dokumen terkait pipeline</p>
            <p class="text-xs text-gray-500 mt-1">Format: PDF, JPG, PNG, DOC, DOCX, XLS, XLSX (Max: 2MB)</p>
        </div>
    </div>
    
    <div class="mb-4">
        <!-- <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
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
                <button type="button" class="btn-add-item w-full" onclick="addDocument()">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Dokumen
                </button>
            </div>
        </div> -->
    </div>
    
    <div class="overflow-x-auto">
        <table class="items-table" id="documents-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="40%">Nama File</th>
                    <th width="30%">Aksi</th>
                </tr>
            </thead>
           <tbody id="documents-body">
    {{-- DOKUMEN DARI PROJECT --}}
    @if(isset($project->documents) && count($project->documents) > 0)
        @foreach($project->documents as $index => $doc)
        <tr id="project-doc-row-{{ $doc->id }}">
            <td class="text-center">{{ $index + 1 }}</td>
            <td>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold bg-blue-100 text-blue-800 px-2 py-1 rounded">
                        {{ $doc->type_doc_id == 1 ? 'Dokumen' : 'File' }}
                        {{-- Kalo mau ambil nama type dari relasi --}}
                        @if($doc->documentType)
                            {{ $doc->documentType->nama }}
                        @endif
                    </span>
                    <span class="text-sm">
                        {{ basename($doc->upload_document) }}
                    </span>
                </div>
                {{-- Hidden inputs untuk referensi dokumen project --}}
                <input type="hidden" name="project_documents[{{ $index }}][id]" value="{{ $doc->id }}">
                <input type="hidden" name="project_documents[{{ $index }}][type_doc_id]" value="{{ $doc->type_doc_id }}">
                <input type="hidden" name="project_documents[{{ $index }}][upload_document]" value="{{ $doc->upload_document }}">
            </td>
            <td class="text-center">
                <button type="button" class="btn-view" onclick="viewDocument('{{ $doc->upload_document }}')" title="Lihat">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
                <!-- <button type="button" class="btn-remove-item" onclick="removeProjectDocument({{ $doc->id }})">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button> -->
            </td>
        </tr>
        @endforeach
    @else
        <tr>
            <td colspan="3" class="text-center py-4 text-gray-500">
                Tidak ada dokumen dari project ini
            </td>
        </tr>
    @endif
</tbody>
        </table>
    </div>
</div>

{{-- PIPELINE ACTIVITY MANAGEMENT --}}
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
                    <th width="10%">Tanggal</th>
                    <th width="12%">Type Visit</th>
                    <th width="20%">Subject</th>
                    <th width="25%">Result</th>
                    <th width="8%">Stage</th>
                    <th width="8%">PF%</th>
                    <th width="12%">User</th>
                    <th width="7%">Aksi</th>
                </tr>
            </thead>
            <tbody id="activities-body">
                {{-- Activities akan ditambahkan via JavaScript --}}
            </tbody>
        </table>
    </div>
</div>

{{-- CATATAN --}}
<div class="form-card">
    <div class="form-section-header">
        <div class="form-section-icon" style="background: #f1f5f9; color: #475569;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
        </div>
        <div>
            <h3 class="form-section-title">Catatan</h3>
            <p class="form-section-subtitle">Informasi tambahan</p>
        </div>
    </div>
    
    <textarea name="catatan" class="form-textarea @error('catatan') error @enderror" 
              placeholder="Catatan untuk pipeline ini...">{{ old('catatan', $project->catatan ?? $project->keterangan ?? '') }}</textarea>
    @error('catatan')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
    @enderror
</div>

{{-- Action Bar --}}
<div class="flex items-center justify-between mt-6 p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
    <a href="{{ route('partnership.daftar_projects.show', $project->slug ?? $project->id) }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-xl transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        Batal
    </a>

    <div class="flex items-center gap-2">
        <span class="text-xs text-gray-400">Total Estimasi:</span>
        <span class="text-sm font-bold text-blue-700" id="action-bar-total">Rp 0</span>
        <button type="submit"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Simpan Pipeline
        </button>
    </div>
</div>

</form>

{{-- MODAL PRODUK --}}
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
        
        <div class="so-modal-body">
            <div class="modal-search-section">
                <div style="display: flex; gap: 16px; align-items: center;">
                    <div class="modal-search-wrapper">
                        <span class="modal-search-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text" id="modal-search" class="modal-search-input" placeholder="Cari kode atau nama produk..." onkeyup="filterProducts()">
                    </div>
                    <div>
                        <select id="modal-filter" class="modal-filter-select" onchange="filterProducts()">
                            <option value="">Semua Tipe</option>
                            <option value="main">Main</option>
                            <option value="aksesoris">Aksesoris</option>
                            <option value="jasa">Jasa</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="modal-table-container">
                <table class="modal-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Tipe</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="product-list">
                        @foreach($products as $product)
                        <tr class="modal-product-row" 
                            data-id="{{ $product->id }}"
                            data-kode="{{ $product->kode_produk }}"
                            data-nama="{{ $product->nama_produk }}"
                            data-tipe="{{ $product->tipe_produk }}"
                            data-satuan="{{ optional($product->unitData)->unit_name ?? '-' }}"
                            data-harga="{{ $product->harga_price_list ?? $product->harga ?? 0 }}">
                            <td>{{ $product->kode_produk }}</td>
                            <td>{{ $product->nama_produk }}</td>
                            <td>
                                @if($product->tipe_produk == 'main')
                                    <span class="badge badge-primary">Main</span>
                                @elseif($product->tipe_produk == 'aksesoris')
                                    <span class="badge badge-success">Aksesoris</span>
                                @elseif($product->tipe_produk == 'jasa')
                                    <span class="badge badge-warning">Jasa</span>
                                @else
                                    <span class="badge badge-default">{{ $product->tipe_produk }}</span>
                                @endif
                            </td>
                            <td>{{ optional($product->unitData)->unit_name ?? '-' }}</td>
                            <td>Rp {{ number_format($product->harga_price_list ?? $product->harga ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <button type="button" class="modal-select-btn" onclick="selectProductFromModal(this)">Pilih</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                @if(count($products) == 0)
                <div class="modal-empty">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p>Tidak ada produk yang tersedia</p>
                </div>
                @endif
            </div>
        </div>
        
        <div class="so-modal-footer">
            <button type="button" class="modal-footer-btn" onclick="closeModal()">Tutup</button>
        </div>
    </div>
</div>

{{-- MODAL AKSESORIS --}}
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
            <div style="padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <div style="font-size: 13px; color: #64748b;">Produk Utama:</div>
                <div id="main-product-info" style="font-weight: 600; color: #2563eb;"></div>
            </div>
            
            <div id="select-all-section" class="select-all-section" style="display: none;">
                <div class="select-all-info">
                    <input type="checkbox" id="select-all-checkbox" class="select-all-checkbox" onchange="toggleSelectAll()">
                    <label for="select-all-checkbox" class="select-all-label">Pilih Semua Aksesoris</label>
                </div>
                <button type="button" class="select-all-btn" onclick="addSelectedAccessories()">Tambah yang Dipilih</button>
            </div>
            
            <div id="accessories-list" class="accessories-modal-body" style="padding: 20px;"></div>
        </div>
        
        <div class="so-modal-footer" style="justify-content: space-between;">
            <div><span id="selected-count">0</span> aksesoris dipilih</div>
            <button type="button" class="modal-footer-btn" onclick="closeAccessoriesModal()">Tutup</button>
        </div>
    </div>
</div>

{{-- MODAL ACTIVITY FORM --}}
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
            <form id="activity-form">
                <div class="mb-4">
                    <label class="form-label">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" 
                           id="activity_tanggal"
                           class="form-control"
                           value="{{ date('Y-m-d') }}"
                           required>
                </div>
                
               <div class="mb-4">
    <label class="form-label">Type Visit <span class="text-red-500">*</span></label>
    <select id="activity_type_visit" class="form-select" required>
        <option value="">-- Pilih Tipe Visit --</option>
        @if(isset($visitTypes) && count($visitTypes) > 0)
            @foreach($visitTypes as $visitType)
                <option value="{{ $visitType->id }}" 
                        data-name="{{ $visitType->name }}" 
                        class="capitalize">
                    {{ $visitType->nama_visit }}
                </option>
            @endforeach
        @else
            {{-- Fallback jika tidak ada data --}}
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
                    <input type="text" 
                           id="activity_subject"
                           class="form-control"
                           placeholder="Masukkan subject aktivitas"
                           required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Result</label>
                    <textarea id="activity_result" 
                              class="form-textarea" 
                              rows="3"
                              placeholder="Hasil aktivitas / catatan penting..."></textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="form-label">Stage</label>
                        <select id="activity_stage" class="form-select">
                            <option value="">-- Pilih Stage --</option>
                            <option value="op">OP</option>
                            <option value="win">Win</option>
                            <option value="lose">Lose</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">PF%</label>
                        <input type="number" 
                               id="activity_pf"
                               class="form-control"
                               placeholder="Progress %"
                               min="0"
                               max="100"
                               step="1">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">User</label>
                    <input type="text" 
                           id="activity_user"
                           class="form-control"
                           placeholder="User yang Activity">
                </div>
            </form>
        </div>
        
        <div class="so-modal-footer">
            <button type="button" class="modal-footer-btn" onclick="closeActivityModal()">Batal</button>
            <button type="button" class="modal-footer-btn" style="background: #2563eb; color: white; border: none;" onclick="saveActivity()">Simpan</button>
        </div>
    </div>
</div>


{{-- SCRIPTS --}}
<script>
    // ============ VARIABLES ============
    let itemCounter = 0;
    let stakeholderCounter = 0;
    let documentCounter = 0;
    let currentItemRow = null;
    let currentMainRowId = null;
    let selectedAccessories = new Set();
    const stakeholderList = [];
    const selectedFiles = [];
    const products = @json($products);

    // ============ INITIALIZATION ============
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Form initialized');
        
        // BCI Status
        updateBciStatus();
        
        // BCI Event Listener
        const bciSelect = document.getElementById('bci_id');
        if (bciSelect) {
            bciSelect.addEventListener('change', updateBciStatus);
        }
        
        // Observer for total
        const gt = document.getElementById('display-grand-total');
        if (gt) {
            new MutationObserver(() => {
                const ab = document.getElementById('action-bar-total');
                if (ab) ab.textContent = gt.textContent;
            }).observe(gt, { childList: true, subtree: true, characterData: true });
        }
          @if(isset($projectStakeholders) && count($projectStakeholders) > 0)
        // Set stakeholder counter
        stakeholderCounter = {{ count($projectStakeholders) }};
        
        // Add all stakeholder IDs to stakeholderList
        @foreach($projectStakeholders as $sh)
            @if($sh->customer)
                stakeholderList.push('{{ $sh->customer->id }}');
            @endif
        @endforeach
    @endif
    });

    // ============ ITEM FUNCTIONS ============
    function openModal(rowId = null) {
        document.getElementById('product-modal').classList.add('is-open');
        document.getElementById('modal-search').value = '';
        document.getElementById('modal-filter').value = '';
        filterProducts();
        currentItemRow = rowId;
    }

    function closeModal() {
        document.getElementById('product-modal').classList.remove('is-open');
        currentItemRow = null;
    }

    function filterProducts() {
        const search = document.getElementById('modal-search').value.toLowerCase();
        const filter = document.getElementById('modal-filter').value;
        const rows = document.querySelectorAll('.modal-product-row');
        
        rows.forEach(row => {
            const kode = row.dataset.kode?.toLowerCase() || '';
            const nama = row.dataset.nama?.toLowerCase() || '';
            const tipe = row.dataset.tipe;
            
            const matchSearch = !search || kode.includes(search) || nama.includes(search);
            const matchFilter = !filter || tipe === filter;
            
            row.style.display = matchSearch && matchFilter ? 'table-row' : 'none';
        });
    }

    function selectProductFromModal(button) {
    const row = button.closest('.modal-product-row');
    const productId = row.getAttribute('data-id');
    const kode = row.getAttribute('data-kode');
    const nama = row.getAttribute('data-nama');
    const tipe = row.getAttribute('data-tipe');
    const kategori = row.getAttribute('data-kategori') || '-'; // AMBIL DATA KATEGORI
    const satuan = row.getAttribute('data-satuan');
    const harga = row.getAttribute('data-harga');
    
    // Cek duplikat produk
    const duplicateCheck = isProductExists(productId, currentItemRow);
    
    if (duplicateCheck.exists) {
        // Jika produk sudah ada
        if (tipe === 'main') {
            // Untuk produk main, tampilkan alert dan batalkan
            showDuplicateAlert(nama);
            closeModal();
            return;
        } else {
            // Untuk aksesoris, tawarkan untuk menambah quantity
            const confirmAdd = confirm(`Produk "${nama}" sudah ada. Apakah Anda ingin menambah quantity?`);
            if (confirmAdd) {
                // Tambah quantity ke row yang sudah ada
                const existingRow = duplicateCheck.row;
                const qtyInput = existingRow.querySelector(`#qty_${duplicateCheck.rowId}`);
                if (qtyInput) {
                    const currentQty = parseFloat(qtyInput.value) || 1;
                    qtyInput.value = currentQty + 1;
                    calculateItemTotal(duplicateCheck.rowId);
                }
            }
            closeModal();
            return;
        }
    }
    
    // Jika produk belum ada, lanjutkan seperti biasa
    if (currentItemRow) {
        // Update existing item
        updateItemRow(currentItemRow, {
            product_id: productId,
            kode_produk: kode,
            nama_produk: nama,
            kategori: tipe,
            category_name: kategori, // TAMBAHKAN INI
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
            category_name: kategori, // TAMBAHKAN INI
            unit: satuan,
            harga: harga
        });
    }
    
    // Jika tipe produk adalah MAIN
    if (tipe === 'main') {
        selectedMainProduct = {
            id: productId,
            kode: kode,
            nama: nama,
            rowId: currentItemRow || itemCounter
        };
    }
    
    closeModal();
}

    function addItemFromModal(productData) {
        itemCounter++;
        const tbody = document.getElementById('items-body');
        if (!tbody) return;

        const row = document.createElement('tr');
        row.id = `item-row-${itemCounter}`;
        row.dataset.productId = productData.product_id;
        row.dataset.tipe = productData.kategori;
        
        row.innerHTML = `
            <td class="text-center">${itemCounter}</td>
            <td>
                <input type="hidden" name="items[${itemCounter}][product_id]" value="${productData.product_id}">
                <input type="hidden" name="items[${itemCounter}][kode_produk]" value="${productData.kode_produk}">
                <input type="hidden" name="items[${itemCounter}][nama_produk]" value="${productData.nama_produk}">
                <input type="hidden" name="items[${itemCounter}][unit_name]" value="${productData.unit}">
                  <input type="hidden" name="items[${itemCounter}][category_name]" value="${productData.category_name}">
                <span class="text-sm font-medium">${productData.nama_produk}</span>
            </td>
            <td><span class="text-xs">${productData.unit}</span></td>
            <td><input type="number" name="items[${itemCounter}][qty]" id="qty_${itemCounter}" class="form-control text-xs" style="height: 32px;width:60px;" value="1" min="1" onchange="calculateItemTotal(${itemCounter})"></td>
            <td>
                <span class="text-xs" id="harga_display_${itemCounter}">${formatRupiahText(productData.harga)}</span>
                <input type="hidden" name="items[${itemCounter}][harga]" id="harga_${itemCounter}" value="${productData.harga}">
            </td>
            <td><input type="number" name="items[${itemCounter}][diskon_persen]" id="diskon_persen_${itemCounter}" class="form-control text-xs" style="height: 32px;" value="0" min="0" max="100" step="0.1" onchange="calculateItemTotal(${itemCounter})"></td>
            <td><input type="number" name="items[${itemCounter}][diskon_nominal]" id="diskon_nominal_${itemCounter}" class="form-control text-xs" style="height: 32px;width:90px;"" value="0" min="0" step="1000" onchange="calculateItemTotal(${itemCounter})"></td>
            <td>
                <span class="text-xs text-blue-700" id="total_display_${itemCounter}">${formatRupiahText(productData.harga)}</span>
                <input type="hidden" name="items[${itemCounter}][jumlah]" id="jumlah_${itemCounter}" value="${productData.harga}">
            </td>
            <td class="text-center">
                <div class="flex items-center gap-1">
                    ${productData.kategori === 'main' ? `
                    <button type="button" class="btn-view" style="padding: 4px;" onclick="openAccessoriesModal('${productData.product_id}', ${itemCounter})" title="Generate Aksesoris">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    </button>
                    ` : ''}
                    <button type="button" class="btn-remove-item" onclick="removeItem(${itemCounter})">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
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

          const categoryInput = row.querySelector(`input[name="items[${rowId}][category_name]"]`);
        if (categoryInput) {
            categoryInput.value = productData.category_name || '-';
        }
        row.querySelector('td:nth-child(2) span').textContent = productData.nama_produk;
        row.querySelector('td:nth-child(3) span').textContent = productData.unit;
        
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
        document.getElementById(`jumlah_${rowId}`).value = total;
        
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
        document.getElementById('ppn_display').value = ppn > 0 ? 'Rp ' + Math.round(ppn).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
        document.getElementById('display-grand-total').textContent = formatRupiahText(grandTotal);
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

    // ============ STAKEHOLDER FUNCTIONS ============
    function addStakeholder() {
        const select = document.getElementById('stakeholder_select');
        const option = select.options[select.selectedIndex];
        
        if (!option.value) return alert('Pilih stakeholder!');
        
        const custId = option.value;
        if (stakeholderList.includes(custId)) return alert('Stakeholder sudah ada!');
        
        stakeholderList.push(custId);
        stakeholderCounter++;
        
        const row = document.createElement('tr');
        row.id = `stakeholder-row-${stakeholderCounter}`;
        row.innerHTML = `
            <td class="text-center">${stakeholderCounter}</td>
            <td>${option.dataset.nama || ''}</td>
            <td>${option.text.split('(')[0].trim()}</td>
            <td><span class="badge badge-default">${option.dataset.kategori || 'Umum'}</span>
                <input type="hidden" name="stakeholders[${stakeholderCounter}][customer_type_id]" value="${option.dataset.kategoriId || ''}">
            </td>
            <td class="text-center">
                <input type="hidden" name="stakeholders[${stakeholderCounter}][cust_id]" value="${custId}">
                <button type="button" class="btn-remove-item" onclick="removeStakeholder(${stakeholderCounter}, '${custId}')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </td>
        `;
        document.getElementById('stakeholders-body').appendChild(row);
        select.selectedIndex = 0;
    }

    function removeStakeholder(rowId, custId) {
        document.getElementById(`stakeholder-row-${rowId}`)?.remove();
        const index = stakeholderList.indexOf(custId);
        if (index > -1) stakeholderList.splice(index, 1);
        renumberStakeholders();
    }

    function renumberStakeholders() {
        document.querySelectorAll('#stakeholders-body tr').forEach((row, i) => {
            row.querySelector('td:first-child').textContent = i + 1;
        });
    }

    // ============ DOCUMENT FUNCTIONS ============
    function addDocument() {
        const typeSelect = document.getElementById('doc_type_select');
        const fileInput = document.getElementById('document_upload');
        
        if (!typeSelect.value) return alert('Pilih jenis dokumen!');
        if (!fileInput.files.length) return alert('Pilih file!');
        
        const file = fileInput.files[0];
        if (file.size > 2 * 1024 * 1024) return alert('Maksimal 2MB!');
        
        documentCounter++;
        selectedFiles.push({
            id: documentCounter,
            typeId: typeSelect.value,
            typeNama: typeSelect.options[typeSelect.selectedIndex].dataset.nama || typeSelect.options[typeSelect.selectedIndex].text,
            file: file,
            fileName: file.name
        });
        
        renderDocuments();
        typeSelect.selectedIndex = 0;
        fileInput.value = '';
    }

    function renderDocuments() {
        const tbody = document.getElementById('documents-body');
        if (!tbody) return;
        
        if (selectedFiles.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-center py-8 text-gray-500">Belum ada dokumen</td></tr>';
            return;
        }
        
        let html = '';
        selectedFiles.forEach((doc, i) => {
            html += `
                <tr id="document-row-${doc.id}">
                    <td class="text-center">${i+1}</td>
                    <td>
                        <span class="text-xs font-semibold bg-blue-100 text-blue-800 px-2 py-1 rounded">${doc.typeNama}</span>
                        <span class="text-sm ml-2">${doc.fileName}</span>
                        <input type="hidden" name="documents[${doc.id}][type_doc_id]" value="${doc.typeId}">
                        <input type="file" name="documents[${doc.id}][file]" style="display:none;" id="doc-file-${doc.id}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn-remove-item" onclick="removeDocument(${doc.id})">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </td>
                </tr>
            `;
        });
        tbody.innerHTML = html;
        
        selectedFiles.forEach(doc => {
            const input = document.getElementById(`doc-file-${doc.id}`);
            if (input && doc.file) {
                const dt = new DataTransfer();
                dt.items.add(doc.file);
                input.files = dt.files;
            }
        });
    }

    function removeDocument(id) {
        const index = selectedFiles.findIndex(f => f.id === id);
        if (index > -1) selectedFiles.splice(index, 1);
        renderDocuments();
    }

   function viewDocument(path) {
    // Buka file di tab baru
    window.open('/storage/' + path, '_blank');
}

function removeProjectDocument(docId) {
    if(confirm('Hapus dokumen ini dari pipeline? (Dokumen asli di project tetap ada)')) {
        document.getElementById(`project-doc-row-${docId}`)?.remove();
        
        // Tandai untuk tidak di-copy ke pipeline
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'exclude_project_documents[]';
        input.value = docId;
        document.getElementById('pipeline-form').appendChild(input);
    }
}

function removeProjectDocument(docId) {
    if(confirm('Hapus dokumen ini dari pipeline? (Dokumen asli di project tetap ada)')) {
        // Hanya hapus dari tampilan, gak hapus dari database project
        document.getElementById(`project-doc-row-${docId}`)?.remove();
        
        // Tandai untuk tidak di-copy ke pipeline (opsional)
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'exclude_project_documents[]';
        input.value = docId;
        document.getElementById('pipeline-form').appendChild(input);
    }
}

// Fungsi addDocument() yang sudah ada tetap sama untuk upload baru

    // ============ ACCESSORIES FUNCTIONS ============
    function openAccessoriesModal(productId, rowId) {
        currentMainRowId = rowId;
        selectedAccessories.clear();
        document.getElementById('selected-count').textContent = '0';
        
        const row = document.getElementById(`item-row-${rowId}`);
        if (row) {
            document.getElementById('main-product-info').innerHTML = 
                `<strong>${row.querySelector('input[name$="[nama_produk]"]')?.value || ''}</strong>`;
        }
        
        document.getElementById('select-all-section').style.display = 'none';
        document.getElementById('accessories-list').innerHTML = '<div class="text-center p-10">Loading...</div>';
        
        fetch(`/pipeline/api/products/${productId}/accessories`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.data?.length) {
                    document.getElementById('select-all-section').style.display = 'flex';
                    
                    let html = '<div class="accessories-list">';
                    data.data.forEach(acc => {
                        html += `
                            <div class="accessory-item">
                                <div class="accessory-info">
                                    <div class="accessory-name"><strong>${acc.kode_produk}</strong> - ${acc.nama_produk}</div>
                                    <div class="accessory-price">${formatRupiahText(acc.harga || 0)}</div>
                                </div>
                                <div class="accessory-actions">
                                    <input type="checkbox" class="accessory-checkbox" data-id="${acc.id}" data-nama="${acc.nama_produk}" data-harga="${acc.harga || 0}" data-qty="1" onchange="updateSelectedCount()">
                                    <input type="number" class="accessory-qty" value="1" min="1" onchange="updateAccessoryQty(this, '${acc.id}')">
                                    <button class="accessory-add-btn" onclick="addSingleAccessory('${acc.id}')">Tambah</button>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    document.getElementById('accessories-list').innerHTML = html;
                } else {
                    document.getElementById('accessories-list').innerHTML = '<div class="modal-empty">Tidak ada aksesoris</div>';
                }
                document.getElementById('accessories-modal').classList.add('is-open');
            });
    }

    function closeAccessoriesModal() {
        document.getElementById('accessories-modal').classList.remove('is-open');
        currentMainRowId = null;
    }

   function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.accessory-checkbox:checked');
    const count = checkboxes.length;
    document.getElementById('selected-count').textContent = count;
}

    function updateAccessoryQty(input, id) {
    const checkbox = document.querySelector(`.accessory-checkbox[data-id="${id}"]`);
    if (checkbox) {
        checkbox.dataset.qty = input.value;
    }
}

    function addSingleAccessory(id) {
        const checkbox = document.querySelector(`.accessory-checkbox[data-id="${id}"]`);
        const qty = parseInt(checkbox?.nextElementSibling?.value) || 1;
        addAccessoryToItems(id, qty);
    }

    function addSelectedAccessories() {
        document.querySelectorAll('.accessory-checkbox:checked').forEach(cb => {
            addAccessoryToItems(cb.dataset.id, parseInt(cb.dataset.qty) || 1);
        });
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
                        kode_produk: acc.kode_produk,
                        nama_produk: acc.nama_produk,
                        kategori: 'aksesoris',
                        category_name: acc.category_name || 'Aksesoris', 
                        unit: acc.unit || '-',
                        harga: acc.harga || 0
                    });
                }
            });
    }
    function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('select-all-checkbox');
    const checkboxes = document.querySelectorAll('.accessory-checkbox');
    
    checkboxes.forEach(cb => {
        cb.checked = selectAllCheckbox.checked;
    });
    
    updateSelectedCount();
}

    // ============ UTILITY FUNCTIONS ============
    function formatRupiah(input) {
        let value = input.value.replace(/\D/g, '');
        if (value) input.value = 'Rp ' + parseInt(value).toLocaleString('id-ID');
    }

    function formatRupiahText(angka) {
        return 'Rp ' + parseInt(angka || 0).toLocaleString('id-ID');
    }

    function formatRupiahDiskon(input) {
        let value = input.value.replace(/\D/g, '');
        let angka = parseInt(value) || 0;
        document.getElementById('diskon').value = angka;
        input.value = 'Rp ' + angka.toLocaleString('id-ID');
        calculateTotals();
    }

    function isProductExists(productId, excludeRowId = null) {
        for (let row of document.querySelectorAll('#items-body tr')) {
            if (excludeRowId && row.id === `item-row-${excludeRowId}`) continue;
            if (row.querySelector('input[name$="[product_id]"]')?.value == productId) {
                return { exists: true, rowId: row.id.replace('item-row-', ''), row: row };
            }
        }
        return { exists: false };
    }

    function showDuplicateAlert(productName) {
    alert(`Produk "${productName}" sudah ada dalam daftar. Tidak boleh menambahkan produk yang sama!`);
}

    function updateBciStatus() {
        const select = document.getElementById('bci_id');
        const display = document.getElementById('bci_status_display');
        if (!select || !display) return;
        
        const opt = select.options[select.selectedIndex];
        if (opt?.value) {
            display.value = (opt.dataset.status || '') + (opt.dataset.stage ? ` (${opt.dataset.stage}%)` : '');
            display.style.backgroundColor = (opt.dataset.warna || '#3b82f6') + '20';
        } else {
            display.value = '';
            display.style.backgroundColor = '';
        }
    }

    // ============ ACTIVITY MANAGEMENT FUNCTIONS ============
let activityCounter = 0;
let activityList = [];

function openActivityModal() {
    // Reset form
    document.getElementById('activity_tanggal').value = new Date().toISOString().slice(0, 10);
    document.getElementById('activity_type_visit').value = '';
    document.getElementById('activity_subject').value = '';
    document.getElementById('activity_result').value = '';
    document.getElementById('activity_stage').value = '';
    document.getElementById('activity_pf').value = '';
    document.getElementById('activity_user').value = '';
    
    // Buka modal
    document.getElementById('activity-modal').classList.add('is-open');
}

function closeActivityModal() {
    document.getElementById('activity-modal').classList.remove('is-open');
}

function saveActivity() {
    // Ambil nilai dari form
    const tanggal = document.getElementById('activity_tanggal').value;
    const typeVisitSelect = document.getElementById('activity_type_visit');
    const typeVisitId = typeVisitSelect.value;
    const typeVisitName = typeVisitSelect.options[typeVisitSelect.selectedIndex]?.text;
    const subject = document.getElementById('activity_subject').value.trim();
    const result = document.getElementById('activity_result').value.trim();
    const stageSelect = document.getElementById('activity_stage');
    const stageValue = stageSelect.value;
    const pf = document.getElementById('activity_pf').value;
    const user = document.getElementById('activity_user').value.trim();
    
    // Validasi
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
    
    // Tambah ke list
    activityCounter++;
    
    const activityData = {
        id: activityCounter,
        tanggal: tanggal,
        type_visit_id: typeVisitId,
        type_visit_name: typeVisitName,
        subject: subject,
        result: result,
        stage: stageValue,
        pf: pf,
        user: user
    };
    
    activityList.push(activityData);
    
    // Render ulang tabel
    renderActivitiesTable();
    
    // Update hidden JSON input
    updateActivitiesJsonInput();
    
    // Log untuk debugging
    console.log('Activity added:', activityData);
    console.log('Total activities:', activityList.length);
    
    // Tutup modal
    closeActivityModal();
}

function renderActivitiesTable() {
    const tbody = document.getElementById('activities-body');
    if (!tbody) return;
    
    let html = '';
    
    activityList.forEach((activity, index) => {
        const no = index + 1;
        
        // Tentukan badge class untuk stage
        let stageBadgeClass = '';
        let stageDisplay = '';
        switch(activity.stage) {
            case 'op':
                stageBadgeClass = 'badge-primary';
                stageDisplay = 'OP';
                break;
            case 'win':
                stageBadgeClass = 'badge-success';
                stageDisplay = 'WIN';
                break;
            case 'lose':
                stageBadgeClass = 'badge-danger';
                stageDisplay = 'LOSE';
                break;
            default:
                stageBadgeClass = 'badge-default';
                stageDisplay = activity.stage || '-';
        }
        
        // Tentukan badge class untuk type visit
        let visitTypeBadgeClass = 'badge-primary';
        switch(parseInt(activity.type_visit_id)) {
            case 1: visitTypeBadgeClass = 'badge-primary'; break;
            case 2: visitTypeBadgeClass = 'badge-success'; break;
            case 3: visitTypeBadgeClass = 'badge-warning'; break;
            case 4: visitTypeBadgeClass = 'badge-danger'; break;
            case 5: visitTypeBadgeClass = 'badge-info'; break;
            default: visitTypeBadgeClass = 'badge-default';
        }
        
        html += `
            <tr id="activity-row-${activity.id}">
                <td class="text-center">${no}<\/td>
                <td class="text-center">${formatDateActivity(activity.tanggal)}<\/td>
                <td class="text-center">
                    <span class="badge ${visitTypeBadgeClass}">${escapeHtml(activity.type_visit_name)}<\/span>
                <\/td>
                <td class="font-medium">${escapeHtml(activity.subject)}<\/td>
                <td class="text-sm text-gray-600">${escapeHtml(activity.result) || '-'}<\/td>
                <td class="text-center">
                    ${activity.stage ? `<span class="badge ${stageBadgeClass}">${stageDisplay}<\/span>` : '-'}
                <\/td>
                <td class="text-center">${activity.pf ? activity.pf + '%' : '-'}<\/td>
                <td class="text-center">${escapeHtml(activity.user) || '-'}<\/td>
                <td class="text-center">
                    <button type="button" class="btn-remove-item" onclick="removeActivity(${activity.id})">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                <\/td>
            <\/tr>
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
                <\/td>
            <\/tr>
        `;
    }
    
    tbody.innerHTML = html;
    
    // TAMBAHKAN HIDDEN INPUT UNTUK ACTIVITIES JSON (akan diupdate setiap kali ada perubahan)
    updateActivitiesJsonInput();
}

// Fungsi untuk update hidden input activities_json
function updateActivitiesJsonInput() {
    // Hapus input activities_json yang lama jika ada
    const oldInput = document.querySelector('input[name="activities_json"]');
    if (oldInput) {
        oldInput.remove();
    }
    
    // Buat input baru
    const jsonInput = document.createElement('input');
    jsonInput.type = 'hidden';
    jsonInput.name = 'activities_json';
    jsonInput.value = JSON.stringify(activityList);
    document.getElementById('pipeline-form').appendChild(jsonInput);
    
    console.log('Activities JSON updated:', activityList.length, 'activities');
}

function removeActivity(activityId) {
    if (confirm('Hapus aktivitas ini?')) {
        const index = activityList.findIndex(a => a.id === activityId);
        if (index > -1) {
            activityList.splice(index, 1);
        }
        renderActivitiesTable();
    }
}

function formatDateActivity(dateString) {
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

    // PAKSA SUBMIT DENGAN JSON - TAMBAHKAN INI!
document.getElementById('pipeline-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    console.log('=== MENGIRIM ITEMS VIA JSON ===');
    console.log('Items count:', document.querySelectorAll('#items-body tr').length);
    console.log('Activities count:', activityList.length);
    
    // Kumpulkan semua items dari tabel
    const items = [];
    document.querySelectorAll('#items-body tr').forEach((row, index) => {
        const item = {
            product_id: row.querySelector('input[name$="[product_id]"]')?.value,
            kode_produk: row.querySelector('input[name$="[kode_produk]"]')?.value,
            nama_produk: row.querySelector('input[name$="[nama_produk]"]')?.value,
            unit_name: row.querySelector('input[name$="[unit_name]"]')?.value,
            category_name: row.querySelector('input[name$="[category_name]"]')?.value,
            qty: row.querySelector('input[name$="[qty]"]')?.value,
            harga: row.querySelector('input[name$="[harga]"]')?.value,
            diskon_persen: row.querySelector('input[name$="[diskon_persen]"]')?.value || 0,
            diskon_nominal: row.querySelector('input[name$="[diskon_nominal]"]')?.value || 0,
            jumlah: row.querySelector('input[name$="[jumlah]"]')?.value
        };
        items.push(item);
    });
    
    console.log(`Mengirim ${items.length} items via JSON`);
    console.log(`Mengirim ${activityList.length} activities via JSON`);
    
    // Hapus semua input items yang lama
    document.querySelectorAll('input[name^="items"]').forEach(input => input.remove());
    
    // Hapus semua input activities yang lama
    document.querySelectorAll('input[name^="activities"]').forEach(input => input.remove());
    
    // Tambah hidden input untuk items JSON
    const itemsJsonInput = document.createElement('input');
    itemsJsonInput.type = 'hidden';
    itemsJsonInput.name = 'items_json';
    itemsJsonInput.value = JSON.stringify(items);
    this.appendChild(itemsJsonInput);
    
    // Tambah hidden input untuk activities JSON
    const activitiesJsonInput = document.createElement('input');
    activitiesJsonInput.type = 'hidden';
    activitiesJsonInput.name = 'activities_json';
    activitiesJsonInput.value = JSON.stringify(activityList);
    this.appendChild(activitiesJsonInput);
    
    console.log('Items JSON:', items);
    console.log('Activities JSON:', activityList);
    
    // LANJUTKAN SUBMIT
    this.submit();
});
</script>
