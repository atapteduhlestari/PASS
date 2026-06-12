{{-- resources/views/projects/edit.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Project Register -  FORM
        </h2>
    </x-slot>

    {{-- Tambahkan wrapper class --}}
    <div class="project-edit-wrapper">
        <style>
            /* Multi Select Styles */
.multi-select-wrapper {
    position: relative;
    width: 100%;
}

.multi-select-trigger {
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-height: 40px;
    padding: 6px 12px;
    background-color: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    font-size: 13.5px;
    transition: all 0.15s;
}

.multi-select-trigger:hover {
    border-color: #9ca3af;
}

.multi-select-trigger.active {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
}

.multi-select-selected-items {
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

.multi-select-arrow {
    transition: transform 0.2s ease;
    font-size: 12px;
    color: #6b7280;
    margin-left: 8px;
}

.multi-select-trigger.active .multi-select-arrow {
    transform: rotate(180deg);
}

.multi-select-dropdown {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    background-color: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    z-index: 100;
    max-height: 300px;
    overflow: hidden;
}

.multi-select-search-wrap {
    padding: 8px;
    border-bottom: 1px solid #e2e8f0;
}

.multi-select-search-input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 13px;
    outline: none;
}

.multi-select-search-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
}

.multi-select-options-list {
    max-height: 240px;
    overflow-y: auto;
}

.multi-select-option {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 12px;
    cursor: pointer;
    font-size: 13px;
    color: #1e293b;
    transition: background-color 0.15s;
    border-bottom: 1px solid #f1f5f9;
}

.multi-select-option:hover {
    background-color: #f8fafc;
}

.multi-select-option input[type="checkbox"] {
    width: 16px;
    height: 16px;
    cursor: pointer;
    margin: 0;
}

.multi-select-option label {
    flex: 1;
    cursor: pointer;
    margin: 0;
    font-weight: normal;
    color: #1e293b;
}

.multi-select-option.hidden {
    display: none;
}
            /* Styling untuk Tom Select */
.ts-control {
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 8px !important;
    padding: 6px 12px !important;
    min-height: 40px !important;
}

.ts-control input {
    font-size: 13.5px !important;
}

.ts-dropdown {
    border-radius: 8px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
}

.ts-dropdown .option {
    padding: 8px 12px !important;
    font-size: 13px !important;
}

.ts-wrapper.multi .ts-control > div {
    background: #e0f2fe !important;
    color: #0369a1 !important;
    border-radius: 6px !important;
    padding: 2px 8px !important;
    font-size: 12px !important;
}
            /* SEMUA STYLE DI-SCOPE dengan .project-edit-wrapper */
            .project-edit-wrapper .form-card {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                padding: 24px;
                margin-bottom: 20px;
            }
            
            .project-edit-wrapper .form-section-header {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 20px;
                padding-bottom: 14px;
                border-bottom: 1px solid #f1f5f9;
            }
            
            .project-edit-wrapper .form-section-icon {
                width: 34px;
                height: 34px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            
            .project-edit-wrapper .form-section-title {
                font-size: 15px;
                font-weight: 700;
                color: #1e293b;
            }
            
            .project-edit-wrapper .form-section-subtitle {
                font-size: 12px;
                color: #94a3b8;
                margin-top: 1px;
            }
            
            .project-edit-wrapper .form-label {
                font-size: 12px;
                font-weight: 600;
                color: #475569;
                margin-bottom: 4px;
                display: block;
            }
            
            .project-edit-wrapper .form-control {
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
            
            .project-edit-wrapper .form-control:focus {
                border-color: #3b82f6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
            }
            
            .project-edit-wrapper .form-control.error {
                border-color: #dc2626;
            }
            
            .project-edit-wrapper .form-textarea {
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
            
            .project-edit-wrapper .form-textarea:focus {
                border-color: #3b82f6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
            }
            
            .project-edit-wrapper .form-select {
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
            
            .project-edit-wrapper .form-select:focus {
                border-color: #3b82f6;
                box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
            }
            
            .project-edit-wrapper .items-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 13px;
            }
            
            .project-edit-wrapper .items-table th {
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
            
            .project-edit-wrapper .items-table td {
                padding: 8px 12px;
                border-bottom: 1px solid #f1f5f9;
                vertical-align: middle;
            }
            
            .project-edit-wrapper .btn-add-item {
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
            
            .project-edit-wrapper .btn-add-item:hover {
                background: #f1f5f9;
                border-color: #94a3b8;
            }
            
            .project-edit-wrapper .btn-remove-item {
                color: #dc2626;
                background: #fef2f2;
                border: none;
                border-radius: 6px;
                padding: 4px 8px;
                font-size: 12px;
                cursor: pointer;
                transition: all 0.15s;
            }
            
            .project-edit-wrapper .btn-remove-item:hover {
                background: #fee2e2;
            }
            
            .project-edit-wrapper .badge {
                display: inline-flex;
                align-items: center;
                padding: 4px 8px;
                border-radius: 999px;
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 0.3px;
                white-space: nowrap;
            }
            
            .project-edit-wrapper .badge-primary {
                background: #dbeafe;
                color: #1e40af;
            }
            
            .project-edit-wrapper .badge-success {
                background: #dcfce7;
                color: #14532d;
            }
            
            .project-edit-wrapper .badge-warning {
                background: #fef9c3;
                color: #854d0e;
            }
            
            .project-edit-wrapper .badge-default {
                background: #f1f5f9;
                color: #475569;
            }

            /* MODAL STYLES - Tetap global karena modal di luar wrapper */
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

            .modal-table-container {
                overflow-x: auto;
                max-height: 400px;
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

            .invalid-feedback {
                font-size: 11px;
                color: #ef4444;
                margin-top: 3px;
            }
            
            .project-edit-wrapper .hidden {
                display: none !important;
            }
        </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin-proyek.projects.update', $project->slug) }}" enctype="multipart/form-data" id="project-form">
                @csrf
                @method('PUT')
                <input type="hidden" name="user_date" value="{{ old('user_date', $project->user_date) }}">
                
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
        <div class="space-y-4">
            <div>
                <label class="form-label">Project Register ID <span class="text-red-500">*</span></label>
                <input type="text" 
                       value="{{ $project->projectreg_code ?? 'Akan digenerate otomatis' }}"
                       class="form-control bg-gray-100"
                       placeholder="Project Register ID"
                       readonly>
            </div>
            
            <div>
                <label class="form-label">Nama Project <span class="text-red-500">*</span></label>
                <input type="text" 
                       name="projectreg_name" 
                       value="{{ old('projectreg_name', $project->projectreg_name) }}"
                       class="form-control @error('projectreg_name') error @enderror"
                       placeholder="Masukkan nama project"
                       required>
                @error('projectreg_name')
                    <p class="invalid-feedback">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="form-label">Informasi Proyek<span class="text-red-500">*</span></label>
                <select name="projectreg_type" 
                        id="projectreg_type"
                        class="form-select @error('projectreg_type') error @enderror"
                        required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="B" {{ old('projectreg_type', $project->projectreg_type) == 'B' ? 'selected' : '' }}>BCI Asia</option>
                    <option value="O" {{ old('projectreg_type', $project->projectreg_type) == 'O' ? 'selected' : '' }}>Other</option>
                    <option value="L" {{ old('projectreg_type', $project->projectreg_type) == 'L' ? 'selected' : '' }}>LPSE</option>
                    <option value="W" {{ old('projectreg_type', $project->projectreg_type) == 'W' ? 'selected' : '' }}>Website</option>
                    <option value="S" {{ old('projectreg_type', $project->projectreg_type) == 'S' ? 'selected' : '' }}>Sosial Media</option>
                </select>
                @error('projectreg_type')
                    <p class="invalid-feedback">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="form-label">Luas Proyek (m²)<span class="text-red-500">*</span></label>
                <input type="text" 
                       name="luas_proyek" 
                       value="{{ old('luas_proyek', $project->luas_proyek) }}"
                       class="form-control @error('luas_proyek') error @enderror"
                       required>
                @error('luas_proyek')
                    <p class="invalid-feedback">{{ $message }}</p>
                @enderror
            </div>

           
        </div>

        <div class="space-y-4">

        
            <div>
                <label class="form-label">Wilayah Proyek <span class="text-red-500">*</span></label>
                <select name="kode_wilayah_id" 
                        id="kode-wilayah-select"
                        class="@error('kode_wilayah_id') error @enderror"
                        required>
                    <option value="">-- Pilih Wilayah --</option>
                    @php
                        // Kelompokkan data berdasarkan provinsi
                        $provinces = [];
                        $regencies = [];
                        
                        foreach($wilayah as $item) {
                            if ($item->tipe == 'provinsi') {
                                $provinces[$item->id] = $item;
                            } elseif ($item->tipe == 'kabkota') {
                                // Ambil kode provinsi dari 2 digit pertama id
                                $provinceCode = substr($item->id, 0, 2);
                                $regencies[$provinceCode][] = $item;
                            }
                        }
                    @endphp
                    
                    @foreach($provinces as $provinceCode => $province)
                        @foreach($regencies[$provinceCode] ?? [] as $regency)
                            <option value="{{ $regency->id }}" 
                                {{ old('kode_wilayah_id', $project->kode_wilayah_id) == $regency->id ? 'selected' : '' }}
                                data-province="{{ $province->nama }}">
                                {{ $regency->id }} - {{ $regency->nama }}, {{ $province->nama }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
                @error('kode_wilayah_id')
                    <p class="invalid-feedback">{{ $message }}</p>
                @enderror
            </div>

            {{-- TAMBAHAN: PARTNER WILAYAH PROYEK --}}
            {{-- Partner Wilayah Proyek --}}
<div>
    <label class="form-label">Partner Wilayah Proyek <span class="text-red-500">*</span></label>
    
    {{-- Loading indicator --}}
    <div id="partner-wilayah-loading" class="hidden mb-2">
        <div class="flex items-center gap-2 text-gray-500 text-sm">
            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Mencari partner di wilayah ini...</span>
        </div>
    </div>
    
    {{-- Partner select dropdown --}}
    <select name="partner_wilayah_id" 
            id="partner_wilayah_id"
            class="form-select @error('partner_wilayah_id') error @enderror"
            {{ $project->kode_wilayah_id ? '' : 'disabled' }}>
        <option value="">-- Pilih Wilayah Terlebih Dahulu --</option>
        @if($project->partnerWilayah)
            <option value="{{ $project->partnerWilayah->id }}" selected>
                {{ $project->partnerWilayah->kode_partner ?? '' }} - {{ $project->partnerWilayah->nama_perusahaan }}
            </option>
        @endif
    </select>
    
    {{-- Info message --}}
    <div id="partner-wilayah-info" class="mt-1"></div>
    
    @error('partner_wilayah_id')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror
</div>
            <div>
                <label class="form-label">Alamat Proyek <span class="text-red-500">*</span></label>
                <textarea name="alamat_proyek" 
                          rows="3"
                          class="form-textarea @error('alamat_proyek') error @enderror"
                          placeholder="Masukkan alamat lengkap proyek">{{ old('alamat_proyek', $project->alamat_proyek) }}</textarea>
                @error('alamat_proyek')
                    <p class="invalid-feedback">{{ $message }}</p>
                @enderror
            </div>


 <div>
                <label class="form-label">Catatan</label>
                <textarea name="catatan" 
                          rows="2"
                          class="form-textarea @error('catatan') error @enderror"
                          placeholder="Catatan tambahan">{{ old('catatan', $project->catatan) }}</textarea>
                @error('catatan')
                    <p class="invalid-feedback">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>
</div>
{{-- SECTION 2: BCI INFORMATION --}}
<div id="bci-information-section" class="{{ old('projectreg_type', $project->projectreg_type) == 'B' ? '' : 'hidden' }}">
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
            {{-- BCI ID Manual --}}
            <div>
                <label class="form-label">BCI ID (Manual)</label>
                <input type="text" 
                       name="bci_id" 
                       id="bci_id_manual"
                       value="{{ old('bci_id_manual', $project->bci_id_manual) }}"
                       class="form-control @error('bci_id_manual') error @enderror"
                       placeholder="Isi jika ada">
                @error('bci_id_manual')
                    <p class="invalid-feedback">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- BCI Stage dari database --}}
            <div>
                <label class="form-label">BCI Stage <span class="text-red-500">*</span></label>
                <select name="bci_stage" 
                        id="bci_stage_id"
                        class="form-select @error('bci_stage_id') error @enderror"
                        >
                    <option value="">-- Pilih BCI Stage --</option>
                    @foreach($bciStages ?? [] as $bciStage)
                        <option value="{{ $bciStage->id }}" 
                                {{ old('bci_stage_id', $project->bci_stage_id) == $bciStage->id ? 'selected' : '' }}>
                            {{ $bciStage->stage_code }} - {{ $bciStage->bci_status }} ({{ $bciStage->bci_stage ?? '' }}%)
                        </option>
                    @endforeach
                </select>
                @error('bci_stage_id')
                    <p class="invalid-feedback">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- BCI Status (Dropdown) --}}
            <div>
                <label class="form-label">BCI Status <span class="text-red-500">*</span></label>
                <select name="bci_status" 
                        id="bci_status_id" 
                        class="form-select @error('bci_status_id') error @enderror"
                      >
                    <option value="">-- Pilih BCI Stage Terlebih Dahulu --</option>
                    @foreach($bciStatuses->where('bci_stage_id', old('bci_stage_id', $project->bci_stage_id)) as $status)
                        <option value="{{ $status->id }}" 
                            {{ old('bci_status_id', $project->bci_status_id) == $status->id ? 'selected' : '' }}>
                            {{ $status->bci_status_name }}
                        </option>
                    @endforeach
                </select>
                @error('bci_status_id')
                    <p class="invalid-feedback">{{ $message }}</p>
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
    <label class="form-label">Produk Disarankan</label>
    
    {{-- Custom Multi Select --}}
    <div class="multi-select-wrapper" id="multi-select-wrapper">
        <div class="multi-select-trigger" id="multi-select-trigger">
            <div class="multi-select-selected-items" id="multi-select-selected-items">
                <span class="placeholder-text">Pilih produk yang disarankan...</span>
            </div>
            <span class="multi-select-arrow">▼</span>
        </div>
        
        <div class="multi-select-dropdown" id="multi-select-dropdown" style="display: none;">
            <div class="multi-select-search-wrap">
                <input type="text" 
                       id="multi-select-search" 
                       class="multi-select-search-input" 
                       placeholder="Cari produk..."
                       autocomplete="off">
            </div>
            <div class="multi-select-options-list" id="multi-select-options-list">
                @foreach($products as $product)
                    @php
                        $selectedProducts = explode(',', $project->suggested_product ?? '');
                        $selectedProducts = array_map('trim', $selectedProducts);
                        $isSelected = in_array($product->nama_produk, $selectedProducts);
                    @endphp
                    <div class="multi-select-option" 
                         data-value="{{ $product->nama_produk }}"
                         data-selected="{{ $isSelected ? 'true' : 'false' }}">
                        <input type="checkbox" 
                               class="multi-select-checkbox"
                               value="{{ $product->nama_produk }}"
                               id="product_{{ $loop->index }}"
                               {{ $isSelected ? 'checked' : '' }}>
                        <label for="product_{{ $loop->index }}">{{ $product->nama_produk }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    
    {{-- Hidden input untuk menyimpan nilai yang dipilih --}}
    <div id="selected-products-container"></div>
    
    @error('suggested_product')
        <p class="invalid-feedback">{{ $message }}</p>
    @enderror

                        <div>
                            <label class="form-label">Estimasi Nilai Proyek (RP)</label>
                            <input type="text" 
                                   name="estimate_value_display" 
                                   id="estimate_value_display"
                                   value="{{ old('estimate_value', $project->estimate_value) ? 'Rp ' . number_format(old('estimate_value', $project->estimate_value), 0, ',', '.') : 'Rp 0' }}"
                                   class="form-control"
                                   placeholder="Rp 0"
                                   oninput="formatRupiah(this)"
                                   onkeyup="formatRupiah(this)">
                            <input type="hidden" name="estimate_value" id="estimate_value" value="{{ old('estimate_value', $project->estimate_value) }}">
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
                                   value="{{ old('estimate_const_start', $project->estimate_const_start ? $project->estimate_const_start->format('Y-m-d') : '') }}"
                                   class="form-control @error('estimate_const_start') error @enderror"
                                   required>
                            @error('estimate_const_start')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="form-label">Estimasi Konstruksi Berakhir</label>
                            <input type="date" 
                                   name="estimate_const_end" 
                                   id="estimate_const_end"
                                   value="{{ old('estimate_const_end', $project->estimate_const_end ? $project->estimate_const_end->format('Y-m-d') : '') }}"
                                   class="form-control @error('estimate_const_end') error @enderror"
                                   required>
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
                    
                    <div>
                        <select name="collaboration" 
                                class="form-select @error('collaboration') error @enderror w-full md:w-1/2"
                                required>
                            <option value="">-- Pilih Status Kolaborasi --</option>
                            <option value="C" {{ old('collaboration', $project->collaboration) == 'C' ? 'selected' : '' }}>Kolaborasi</option>
                            <option value="N" {{ old('collaboration', $project->collaboration) == 'N' ? 'selected' : '' }}>Tidak</option>
                            <!-- <option value="P" {{ old('collaboration', $project->collaboration) == 'P' ? 'selected' : '' }}>Proses</option> -->
                        </select>
                        @error('collaboration')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>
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

    {{-- ========== 1. OWNER ========== --}}
    <div class="mb-6 border rounded-lg overflow-hidden">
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
                    @foreach($project->stakeholders as $index => $stakeholder)
                        @php
                            $customer = $stakeholder->customer;
                            if($customer && $customer->customerType && $customer->customerType->kelompok == 'owner'):
                                $partner = $customer->partner;
                                $partnerId = $partner ? $partner->id : '';
                                $partnerName = $partner ? $partner->nama_perusahaan : '-';
                                
                                // Format wilayah
                                $wilayahFormatted = '-';
                                $kodeWilayah = '';
                                if ($partner && $partner->kode_partner) {
                                    $kodeWilayah = substr($partner->kode_partner, 0, 5);
                                    $kabupaten = \App\Models\WilayahIndo::where('id', $kodeWilayah)->where('tipe', 'kabkota')->first();
                                    if ($kabupaten) {
                                        $wilayahFormatted = $kodeWilayah . ' - ' . $kabupaten->nama;
                                    }
                                }
                                $sbuName = $customer->sbuKoordinator ? $customer->sbuKoordinator->nama_sbu : '-';
                                $sbuId = $customer->sbu_koordinator_id ?? '';
                                $canDelete = ($stakeholder->send_status == 'N');
                        @endphp
                        <tr class="stakeholder-row" data-role="owner">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="p-2">
                                <input type="hidden" name="stakeholder_customer_id[]" value="{{ $customer->id }}">
                                <input type="hidden" name="stakeholder_role[]" value="owner">
                                <span class="text-sm font-medium">{{ $customer->company_name ?? $customer->customer_name }}</span>
                            </td>
                            <td class="p-2"><span class="text-sm">{{ $customer->customer_name }}</span></td>
                            <td class="p-2">
                                <span class="text-sm">{{ $partnerName }}</span>
                                <input type="hidden" name="stakeholder_partner_id[]" value="{{ $partnerId }}">
                            </td>
                            <td class="p-2">
                                <span class="text-sm">{{ $sbuName }}</span>
                                <input type="hidden" name="stakeholder_sbu_id[]" value="{{ $sbuId }}">
                            </td>
                            <td class="p-2">
                                <span class="text-sm">{{ $wilayahFormatted }}</span>
                                <input type="hidden" name="stakeholder_wilayah[]" value="{{ $wilayahFormatted }}">
                                <input type="hidden" name="stakeholder_kode_wilayah[]" value="{{ $kodeWilayah }}">
                            </td>
                            <td class="p-2 text-center">
                                @if($canDelete)
                                    <button type="button" onclick="removeStakeholderRow(this, 'owner')" class="btn-remove-item" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                @else
                                    <span class="text-gray-400 text-xs">🔒</span>
                                @endif
                            </td>
                        </tr>
                        @endif
                    @endforeach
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
                    @foreach($project->stakeholders as $index => $stakeholder)
                        @php
                            $customer = $stakeholder->customer;
                            if($customer && $customer->customerType && $customer->customerType->kelompok == 'arsitek'):
                                $partner = $customer->partner;
                                $partnerId = $partner ? $partner->id : '';
                                $partnerName = $partner ? $partner->nama_perusahaan : '-';
                                
                                $wilayahFormatted = '-';
                                $kodeWilayah = '';
                                if ($partner && $partner->kode_partner) {
                                    $kodeWilayah = substr($partner->kode_partner, 0, 5);
                                    $kabupaten = \App\Models\WilayahIndo::where('id', $kodeWilayah)->where('tipe', 'kabkota')->first();
                                    if ($kabupaten) {
                                        $wilayahFormatted = $kodeWilayah . ' - ' . $kabupaten->nama;
                                    }
                                }
                                $sbuName = $customer->sbuKoordinator ? $customer->sbuKoordinator->nama_sbu : '-';
                                $sbuId = $customer->sbu_koordinator_id ?? '';
                                $canDelete = ($stakeholder->send_status == 'N');
                        @endphp
                        <tr class="stakeholder-row" data-role="arsitek">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="p-2">
                                <input type="hidden" name="stakeholder_customer_id[]" value="{{ $customer->id }}">
                                <input type="hidden" name="stakeholder_role[]" value="arsitek">
                                <span class="text-sm font-medium">{{ $customer->company_name ?? $customer->customer_name }}</span>
                            </td>
                            <td class="p-2"><span class="text-sm">{{ $customer->customer_name }}</span></td>
                            <td class="p-2">
                                <span class="text-sm">{{ $partnerName }}</span>
                                <input type="hidden" name="stakeholder_partner_id[]" value="{{ $partnerId }}">
                            </td>
                            <td class="p-2">
                                <span class="text-sm">{{ $sbuName }}</span>
                                <input type="hidden" name="stakeholder_sbu_id[]" value="{{ $sbuId }}">
                            </td>
                            <td class="p-2">
                                <span class="text-sm">{{ $wilayahFormatted }}</span>
                                <input type="hidden" name="stakeholder_wilayah[]" value="{{ $wilayahFormatted }}">
                                <input type="hidden" name="stakeholder_kode_wilayah[]" value="{{ $kodeWilayah }}">
                            </td>
                            <td class="p-2 text-center">
                                @if($canDelete)
                                    <button type="button" onclick="removeStakeholderRow(this, 'arsitek')" class="btn-remove-item" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                @else
                                    <span class="text-gray-400 text-xs">🔒</span>
                                @endif
                            </td>
                        </tr>
                        @endif
                    @endforeach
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
                    @foreach($project->stakeholders as $index => $stakeholder)
                        @php
                            $customer = $stakeholder->customer;
                            if($customer && $customer->customerType && $customer->customerType->kelompok == 'contractor'):
                                $partner = $customer->partner;
                                $partnerId = $partner ? $partner->id : '';
                                $partnerName = $partner ? $partner->nama_perusahaan : '-';
                                
                                $wilayahFormatted = '-';
                                $kodeWilayah = '';
                                if ($partner && $partner->kode_partner) {
                                    $kodeWilayah = substr($partner->kode_partner, 0, 5);
                                    $kabupaten = \App\Models\WilayahIndo::where('id', $kodeWilayah)->where('tipe', 'kabkota')->first();
                                    if ($kabupaten) {
                                        $wilayahFormatted = $kodeWilayah . ' - ' . $kabupaten->nama;
                                    }
                                }
                                $sbuName = $customer->sbuKoordinator ? $customer->sbuKoordinator->nama_sbu : '-';
                                $sbuId = $customer->sbu_koordinator_id ?? '';
                                $canDelete = ($stakeholder->send_status == 'N');
                        @endphp
                        <tr class="stakeholder-row" data-role="kontraktor">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="p-2">
                                <input type="hidden" name="stakeholder_customer_id[]" value="{{ $customer->id }}">
                                <input type="hidden" name="stakeholder_role[]" value="kontraktor">
                                <span class="text-sm font-medium">{{ $customer->company_name ?? $customer->customer_name }}</span>
                            </td>
                            <td class="p-2"><span class="text-sm">{{ $customer->customer_name }}</span></td>
                            <td class="p-2">
                                <span class="text-sm">{{ $partnerName }}</span>
                                <input type="hidden" name="stakeholder_partner_id[]" value="{{ $partnerId }}">
                            </td>
                            <td class="p-2">
                                <span class="text-sm">{{ $sbuName }}</span>
                                <input type="hidden" name="stakeholder_sbu_id[]" value="{{ $sbuId }}">
                            </td>
                            <td class="p-2">
                                <span class="text-sm">{{ $wilayahFormatted }}</span>
                                <input type="hidden" name="stakeholder_wilayah[]" value="{{ $wilayahFormatted }}">
                                <input type="hidden" name="stakeholder_kode_wilayah[]" value="{{ $kodeWilayah }}">
                            </td>
                            <td class="p-2 text-center">
                                @if($canDelete)
                                    <button type="button" onclick="removeStakeholderRow(this, 'kontraktor')" class="btn-remove-item" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                @else
                                    <span class="text-gray-400 text-xs">🔒</span>
                                @endif
                            </td>
                        </tr>
                        @endif
                    @endforeach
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
        <button type="button" class="btn-add-item" onclick="addDocumentRow()">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Dokumen
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="items-table" id="documents-table">
            <thead>
                <tr>
                    <th width="30%">Tipe Dokumen</th>
                    <th width="35%">Nama Dokumen</th>
                    <th width="25%">Catatan</th>
                    <th width="10%">Aksi</th>
                 </thead>
            <tbody id="document-tbody">
                {{-- DOKUMEN LAMA (EXISTING) --}}
                @foreach($project->documents as $index => $document)
                <tr class="document-row existing-doc" data-doc-id="{{ $document->id }}" data-is-existing="1">
                    <td class="p-2">
                        <select name="doc_type_id[{{ $document->id }}]" 
                                class="form-select text-xs"
                                style="height: 32px;"
                                required>
                            <option value="">-- Pilih Dokumen --</option>
                            @foreach($documentTypes as $type)
                                <option value="{{ $type->id }}" 
                                    {{ old('doc_type_id.' . $document->id, $document->type_doc_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('doc_type_id.' . $document->id)
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                        <input type="hidden" name="doc_id[{{ $document->id }}]" value="{{ $document->id }}">
                        <input type="hidden" name="is_existing[{{ $document->id }}]" value="1">
                     </td>
                    <td class="p-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            {{-- Tombol Lihat File --}}
                            <button type="button"
                                    onclick="viewDocument('{{ Storage::url($document->upload_document) }}', '{{ $document->documentType->nama ?? 'Dokumen' }}')"
                                    class="text-blue-600 hover:text-blue-800 text-xs flex items-center gap-1 px-2 py-1 bg-blue-50 rounded">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat File
                            </button>
                            
                            {{-- Nama file lama --}}
                            <span class="text-xs text-gray-500">{{ basename($document->upload_document) }}</span>
                        </div>
                        <input type="hidden" name="existing_file[{{ $document->id }}]" value="{{ $document->upload_document }}">
                     </td>
                    <td class="p-2">
                        <input type="text" 
                               name="doc_note[{{ $document->id }}]" 
                               value="{{ old('doc_note.' . $document->id, $document->catatan) }}"
                               class="form-control text-xs"
                               style="height: 32px;"
                               placeholder="Catatan (opsional)">
                    </td>
                    <td class="p-2 text-center">
                        <button type="button"
                                onclick="removeDocumentRow(this)"
                                class="btn-remove-item"
                                title="Hapus">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                     </td>
                 </tr>
                @endforeach
            </tbody>
         </table>
    </div>

    <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('admin-proyek.projects.index') }}" 
                       class="px-6 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg font-medium">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

                

   {{-- MODAL PILIH CUSTOMER --}}
<div id="customerModal" class="so-modal-overlay" onclick="closeModalOnOutsideClick(event)">
    <div class="so-modal-box" style="max-width: 1200px;" onclick="event.stopPropagation()">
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
                               placeholder="Cari nama perusahaan, PIC, partner, wilayah..."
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
                            <th style="width: 15%;">PIC</th>
                            <th style="width: 10%;">Type</th>
                            <th style="width: 18%;">Partner</th>
                            <th style="width: 10%;">SBU</th>
                            <th style="width: 17%;">Kode Wilayah</th>
                            <th style="width: 10%; text-align: center;">Aksi</th>
                        </thead>
                    <tbody id="customerTableBody">
                        @forelse($customers as $customer)
                        @php
                            $kelompok = $customer->customerType->kelompok ?? '';

                            // Ambil data partner
                            $partner = $customer->partner;
                            $partnerName = $partner ? $partner->nama_perusahaan : '-';
                            $partnerId = $partner ? $partner->id : '';
                            
                            // Format wilayah: kode wilayah - nama kabupaten/kota, provinsi
                            $wilayahFormatted = '-';
                            $kodeWilayah = '';
                            
                            if ($partner && $partner->kode_partner) {
                                // Ambil kode wilayah dari kode_partner (5 digit pertama)
                                $kodeWilayah = substr($partner->kode_partner, 0, 5);
                                
                                // Cari data kabupaten/kota berdasarkan kode wilayah
                                $kabupaten = \App\Models\WilayahIndo::where('id', $kodeWilayah)->where('tipe', 'kabkota')->first();
                                $provinsi = null;
                                
                                if ($kabupaten) {
                                    // Ambil kode provinsi dari 2 digit pertama
                                    $provinceCode = substr($kodeWilayah, 0, 2);
                                    $provinsi = \App\Models\WilayahIndo::where('id', $provinceCode)->where('tipe', 'provinsi')->first();
                                    
                                    $wilayahFormatted = $kodeWilayah;
                                    if ($kabupaten->nama) {
                                        $wilayahFormatted .= ' - ' . $kabupaten->nama;
                                    }
                                    if ($provinsi && $provinsi->nama) {
                                        $wilayahFormatted .= ', ' . $provinsi->nama;
                                    }
                                } else {
                                    $wilayahFormatted = $kodeWilayah . ' - Wilayah tidak ditemukan';
                                }
                            }
                            
                            // Ambil SBU
                            $sbu = $customer->sbuKoordinator;
                            $sbuName = $sbu ? $sbu->nama_sbu : '-';
                            $sbuId = $sbu ? $sbu->id : '';
                            
                            // Nama perusahaan (prioritaskan company_name)
                            $companyName = $customer->company_name ?? $customer->customer_name;
                        @endphp
                        <tr class="customer-row" 
                            data-id="{{ $customer->id }}"
                            data-nama="{{ strtolower($companyName) }}"
                            data-pic="{{ strtolower($customer->customer_name) }}"
                            data-type="{{ strtolower($customer->customerType->name ?? '') }}"
                            data-partner="{{ strtolower($partnerName) }}"
                            data-partner-id="{{ $partnerId }}"
                             data-kelompok="{{ strtolower($kelompok) }}"
                            data-sbu="{{ strtolower($sbuName) }}"
                            data-sbu-id="{{ $sbuId }}"
                            data-wilayah="{{ strtolower($wilayahFormatted) }}"
                            data-kode-wilayah="{{ $kodeWilayah }}">
                            <td style="padding: 12px 16px;">
                                <strong>{{ $companyName }}</strong>
                                <input type="hidden" class="customer-company-name" value="{{ $companyName }}">
                            </td>
                            <td style="padding: 12px 16px;">{{ $customer->customer_name }}</td>
                            <td style="padding: 12px 16px;">
                                <span class="badge badge-default">{{ $customer->customerType->name ?? '-' }}</span>
                            </td>
                            <td style="padding: 12px 16px;">{{ $partnerName }}</td>
                            <td style="padding: 12px 16px;">{{ $sbuName }}</td>
                            <td style="padding: 12px 16px;">
                                <span class="text-xs">{{ $wilayahFormatted }}</span>
                            </td>
                            <td style="text-align: center;">
                                <button type="button" 
                                    class="modal-select-btn"
                                    onclick="selectCustomer(
                                        '{{ $customer->id }}',
                                        '{{ addslashes($companyName) }}',
                                        '{{ addslashes($customer->customer_name) }}',
                                        '{{ addslashes($customer->customerType->name ?? '-') }}',
                                        '{{ addslashes($partnerName) }}',
                                        '{{ $partnerId }}',
                                        '{{ $sbuId }}',
                                        '{{ addslashes($sbuName) }}',
                                        '{{ addslashes($wilayahFormatted) }}',
                                        '{{ $kodeWilayah }}'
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
                        {{-- Nama Perusahaan --}}
                        <div>
                            <label class="form-label">Nama Perusahaan <span class="text-red-500">*</span></label>
                            <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Masukkan nama perusahaan" required>
                        </div>

                        {{-- Nama Customer (PIC) --}}
                        <div>
                            <label class="form-label">Nama Customer (PIC) <span class="text-red-500">*</span></label>
                            <input type="text" name="customer_name" id="customer_name" class="form-control" placeholder="Masukkan nama customer" required>
                        </div>

                          <div>
                            <label class="form-label">Tanggal Lahir </label>
                            <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control">
                        </div>


                        {{-- Tipe Customer --}}
                        <div>
                            <label class="form-label">Tipe Customer <span class="text-red-500">*</span></label>
                            <select name="customer_type_id" id="customer_type_id" class="form-select" required>
                                <option value="">-- Pilih Tipe --</option>
                                @foreach($customerTypes ?? [] as $type)
                                    <option value="{{ $type->id }}" data-kelompok="{{ $type->kelompok ?? '' }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Alamat Customer --}}
                        <div>
                            <label class="form-label">Alamat Customer <span class="text-red-500">*</span></label>
                            <textarea name="address" id="address" rows="2" class="form-textarea" placeholder="Masukkan alamat customer"></textarea>
                        </div>

                       {{-- Pilih Provinsi (untuk menentukan SBU) --}}
<div>
    <label class="form-label">Provinsi <span class="text-red-500">*</span></label>
    <select name="province_id" id="province_id" class="form-select" required>
        <option value="">-- Pilih Provinsi --</option>
        @foreach($provinces ?? [] as $province)
            @php
                $sbuInfo = $provinsiToSbu[$province->id] ?? null;
            @endphp
            <option value="{{ $province->id }}" 
                    data-sbu-id="{{ $sbuInfo['sbu_id'] ?? '' }}" 
                    data-sbu-name="{{ $sbuInfo['sbu_nama'] ?? '' }}"
                    data-sbu-pic="{{ $sbuInfo['sbu_pic'] ?? '' }}"
                    data-sbu-email="{{ $sbuInfo['sbu_email'] ?? '' }}"
                    data-sbu-phone="{{ $sbuInfo['sbu_phone'] ?? '' }}"
                    data-sbu-alamat="{{ $sbuInfo['sbu_alamat'] ?? '' }}"
                    {{ old('province_id', $project->province_id) == $province->id ? 'selected' : '' }}>
                {{ $province->nama }}
                @if($sbuInfo)
                    (SBU: {{ $sbuInfo['sbu_nama'] }})
                @else
                    (Tidak ada SBU)
                @endif
            </option>
        @endforeach
    </select>
</div>

                        {{-- SBU Koordinator (otomatis terisi dari provinsi) --}}
                        <div>
                            <label class="form-label">SBU Koordinator <span class="text-red-500">*</span></label>
                            <input type="text" id="sbu_koordinator_display" class="form-control bg-gray-100" placeholder="Akan terisi otomatis dari provinsi" readonly>
                            <input type="hidden" name="sbu_koordinator_id" id="sbu_koordinator_id">
                            <input type="hidden" name="sbu_data" id="sbu_data">
                        </div>

                        {{-- Pilih Kabupaten/Kota (berdasarkan provinsi) --}}
                        <div>
                            <label class="form-label">Kabupaten/Kota <span class="text-red-500">*</span></label>
                            <select name="kabkota_id" id="kabkota_id" class="form-select" required disabled>
                                <option value="">-- Pilih Provinsi Terlebih Dahulu --</option>
                            </select>
                        </div>

                        {{-- Partner (otomatis dari kabupaten/kota) --}}
                        <div>
                            <label class="form-label">Partner <span class="text-red-500">*</span></label>
                            <div class="flex gap-2 items-start">
                                <select name="partner_id" id="partner_id" class="form-select flex-1" disabled>
                                    <option value="">-- Pilih Kabupaten/Kota Terlebih Dahulu --</option>
                                </select>
                                <button type="button" 
                                        id="btn-create-temp-partner"
                                        class="btn-add-item hidden whitespace-nowrap"
                                        onclick="createTemporaryPartner()"
                                        style="background: #fef3c7; border-color: #f59e0b; color: #b45309;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Buat Partner Sementara
                                </button>
                            </div>
                            <div id="partner-info" class="text-xs mt-1"></div>
                        </div>

                        {{-- Email Customer --}}
                        <div>
                            <label class="form-label">Email Customer <span class="text-red-500">*</span></label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="email@example.com">
                        </div>

                        {{-- Telepon Customer --}}
                        <div>
                            <label class="form-label">Telepon Customer <span class="text-red-500">*</span></label>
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

    {{-- MODAL VIEWER DOKUMEN --}}
    <div id="documentViewerModal" class="so-modal-overlay" onclick="closeViewerModalOnOutsideClick(event)">
        <div class="so-modal-box" style="max-width: 1200px; max-height: 90vh;" onclick="event.stopPropagation()">
            <div class="so-modal-header">
                <h3 id="viewerModalTitle">View Dokumen</h3>
                <button onclick="closeDocumentViewer()" class="so-modal-close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <div class="so-modal-body" style="padding: 20px; min-height: 500px;">
                <div id="viewerContent" class="w-full h-full flex items-center justify-center">
                    <iframe id="documentViewerFrame" src="" class="w-full h-full border-0" style="min-height: 500px; display: none;"></iframe>
                    <div id="documentViewerImage" class="w-full h-full flex items-center justify-center" style="display: none;">
                        <img id="documentViewerImg" src="" alt="Document" class="max-w-full max-h-full object-contain">
                    </div>
                    <div id="documentViewerFallback" class="text-center p-8" style="display: none;">
                        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-600 mb-4">File tidak dapat ditampilkan di preview</p>
                        <a href="#" id="downloadFileLink" target="_blank" class="modal-select-btn">Download File</a>
                    </div>
                </div>
            </div>
            
            <div class="so-modal-footer">
                <button type="button" class="modal-footer-btn" onclick="closeDocumentViewer()">Tutup</button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.min.css">

    <script>
        // Tom Select for wilayah
        document.addEventListener('DOMContentLoaded', function() {
            new TomSelect('#kode-wilayah-select', {
                create: false,
                sortField: { field: 'text', direction: 'asc' },
                placeholder: '-- Pilih Kabupaten/Kota --',
                maxOptions: null,
                maxItems: 1
            });
        });

        // ================= STAKEHOLDER FUNCTIONS =================
        let rowCounter = {{ $project->stakeholders->count() }};

        function openStakeholderModal() {
            document.getElementById('customerModal').classList.add('is-open');
            document.getElementById('searchCustomer').value = '';
            filterCustomers();
        }

        function closeCustomerModal() {
            document.getElementById('customerModal').classList.remove('is-open');
        }

        function closeModalOnOutsideClick(event) {
            if (event.target.id === 'customerModal') {
                closeCustomerModal();
            }
        }

        function filterCustomers() {
    const searchText = document.getElementById('searchCustomer')?.value.toLowerCase() || '';
    const rows = document.querySelectorAll('#customerTableBody .customer-row');
    
    rows.forEach(row => {
        const nama = (row.getAttribute('data-nama') || '').toLowerCase();
        const pic = (row.getAttribute('data-pic') || '').toLowerCase();
        const type = (row.getAttribute('data-type') || '').toLowerCase();
        const partner = (row.getAttribute('data-partner') || '').toLowerCase();
        const sbu = (row.getAttribute('data-sbu') || '').toLowerCase();
        const wilayah = (row.getAttribute('data-wilayah') || '').toLowerCase();
        
        if (nama.includes(searchText) || 
            pic.includes(searchText) ||
            type.includes(searchText) || 
            partner.includes(searchText) ||
            sbu.includes(searchText) ||
            wilayah.includes(searchText)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

        function isCustomerAlreadySelected(customerId) {
    const existingRows = document.querySelectorAll('#stakeholder-tbody .stakeholder-row');
    let isDuplicate = false;
    
    existingRows.forEach(row => {
        const hiddenInput = row.querySelector('input[name="stakeholder_customer_id[]"]');
        if (hiddenInput && hiddenInput.value === customerId) {
            isDuplicate = true;
        }
    });
    
    return isDuplicate;
}


     function selectCustomer(customerId, companyName, picName, type, partnerName, partnerId, sbuId, sbuName, wilayah, kodeWilayah) {
    if (isCustomerAlreadySelected(customerId)) {
        alert(`Customer "${companyName}" sudah ada dalam daftar stakeholder.`);
        closeCustomerModal();
        return;
    }
    
    const tbody = document.getElementById('stakeholder-tbody');
    const currentRows = tbody.querySelectorAll('tr').length;
    const newRowNumber = currentRows + 1;
    
    const newRow = document.createElement('tr');
    newRow.className = 'stakeholder-row';
    
    // Format wilayah dengan kode
    let wilayahFormatted = wilayah;
    if (kodeWilayah && !wilayah.includes(kodeWilayah)) {
        wilayahFormatted = `${kodeWilayah} - ${wilayah}`;
    }
    
    // Escape HTML untuk keamanan
    const safeCompanyName = (companyName || '').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safePicName = (picName || '-').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safeType = (type || '-').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safePartnerName = (partnerName || '-').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safeSbuName = (sbuName || '-').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    const safeWilayah = (wilayahFormatted || '-').replace(/'/g, "&apos;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    
    newRow.innerHTML = `
        <td class="text-center">${newRowNumber}</td>
        <td class="p-2">
            <input type="hidden" name="stakeholder_customer_id[]" value="${customerId}">
            <span class="text-sm font-medium">${safeCompanyName}</span>
        </td>
        <td class="p-2">
            <span class="text-sm">${safePicName}</span>
        </td>
        <td class="p-2">
            <span class="badge badge-default">${safeType}</span>
        </td>
        <td class="p-2">
            <span class="text-sm">${safePartnerName}</span>
            <input type="hidden" name="stakeholder_partner_id[]" value="${partnerId || ''}">
        </td>
        <td class="p-2">
            <span class="text-sm">${safeSbuName}</span>
            <input type="hidden" name="stakeholder_sbu_id[]" value="${sbuId || ''}">
        </td>
        <td class="p-2">
            <span class="text-sm">${safeWilayah}</span>
            <input type="hidden" name="stakeholder_wilayah[]" value="${safeWilayah}">
            <input type="hidden" name="stakeholder_kode_wilayah[]" value="${kodeWilayah || ''}">
        </td>
        <td class="p-2 text-center">
            <button type="button"
                    onclick="removeStakeholderRow(this)"
                    class="btn-remove-item"
                    title="Hapus">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </td>
    `;
    
    tbody.appendChild(newRow);
    updateCollaborationStatus();
    closeCustomerModal();
}
       function removeStakeholderRow(button) {
    if (confirm('Apakah Anda yakin ingin menghapus stakeholder ini?')) {
        const row = button.closest('tr');
        if (row) {
            row.remove();
            renumberStakeholders();
            
            // PASTIKAN INI DIPANGGIL SETELAH ROW DIHAPUS
            updateCollaborationStatus();
        }
    }
}

function renumberStakeholders() {
    const rows = document.querySelectorAll('#stakeholder-tbody .stakeholder-row');
    rows.forEach((row, index) => {
        const cell = row.querySelector('td:first-child');
        if (cell) cell.textContent = index + 1;
    });
}

        // ================= DOCUMENT FUNCTIONS =================
        let documentCounter = {{ $project->documents->count() }};

       function addDocumentRow() {
    const tbody = document.getElementById('document-tbody');
    const newIndex = 'new_' + Date.now();
    
    const newRow = document.createElement('tr');
    newRow.className = 'document-row';
    newRow.setAttribute('data-is-new', '1');
    
    newRow.innerHTML = `
        <td class="p-2">
            <select name="doc_type_id[${newIndex}]" 
                    class="form-select text-xs"
                    style="height: 32px;"
                    required>
                <option value="">-- Pilih Dokumen --</option>
                @foreach($documentTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->nama }}</option>
                @endforeach
            </select>
            <input type="hidden" name="doc_id[${newIndex}]" value="">
            <input type="hidden" name="is_existing[${newIndex}]" value="0">
         </td>
        <td class="p-2">
            <input type="file" 
                   name="doc_file[${newIndex}]" 
                   class="form-control text-xs"
                   style="height: 32px; padding: 4px 8px;"
                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx"
                   required>
         </td>
        <td class="p-2">
            <input type="text" 
                   name="doc_note[${newIndex}]" 
                   class="form-control text-xs"
                   style="height: 32px;"
                   placeholder="Catatan (opsional)">
        </td>
        <td class="p-2 text-center">
            <button type="button"
                    onclick="removeDocumentRow(this)"
                    class="btn-remove-item"
                    title="Hapus">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </td>
    `;
    
    tbody.appendChild(newRow);
    documentCounter++;
}

       
        function removeDocumentRow(button) {
    if (confirm('Apakah Anda yakin ingin menghapus dokumen ini?')) {
        const row = button.closest('tr');
        const docId = row.querySelector('input[name^="doc_id"]')?.value;
        const isExisting = row.getAttribute('data-is-existing') === '1';
        
        if (isExisting && docId && docId !== '') {
            const deleteFlag = document.createElement('input');
            deleteFlag.type = 'hidden';
            deleteFlag.name = 'doc_delete[]';
            deleteFlag.value = docId;
            row.appendChild(deleteFlag);
            row.style.display = 'none';
        } else {
            row.remove();
        }
    }
}

        // ================= DOCUMENT VIEWER =================
       function viewDocument(fileUrl, fileName) {
    const modal = document.getElementById('documentViewerModal');
    const iframe = document.getElementById('documentViewerFrame');
    const imageDiv = document.getElementById('documentViewerImage');
    const img = document.getElementById('documentViewerImg');
    const fallbackDiv = document.getElementById('documentViewerFallback');
    const downloadLink = document.getElementById('downloadFileLink');
    const modalTitle = document.getElementById('viewerModalTitle');
    
    iframe.style.display = 'none';
    imageDiv.style.display = 'none';
    fallbackDiv.style.display = 'none';
    
    modalTitle.textContent = fileName || 'View Dokumen';
    downloadLink.href = fileUrl;
    
    const extension = fileUrl.split('.').pop().toLowerCase();
    const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp'];
    const pdfExtensions = ['pdf'];
    
    if (imageExtensions.includes(extension)) {
        img.src = fileUrl;
        imageDiv.style.display = 'flex';
    } else if (pdfExtensions.includes(extension)) {
        iframe.src = fileUrl;
        iframe.style.display = 'block';
    } else {
        fallbackDiv.style.display = 'block';
    }
    
    modal.classList.add('is-open');
}
        function closeDocumentViewer() {
            const modal = document.getElementById('documentViewerModal');
            const iframe = document.getElementById('documentViewerFrame');
            const img = document.getElementById('documentViewerImg');
            
            iframe.src = '';
            img.src = '';
            modal.classList.remove('is-open');
        }

        function closeViewerModalOnOutsideClick(event) {
            if (event.target.id === 'documentViewerModal') {
                closeDocumentViewer();
            }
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
            document.getElementById('addCustomerForm').reset();
            document.getElementById('sbu_koordinator_display').value = '';
            document.getElementById('sbu_koordinator_id').value = '';
        }

        function closeAddCustomerModalOnOutsideClick(event) {
            if (event.target.id === 'addCustomerModal') {
                closeAddCustomerModal();
            }
        }

      function submitCustomerForm(event) {
    event.preventDefault();
    
    // Ambil semua nilai form
    const companyName = document.getElementById('company_name').value.trim();
    const customerName = document.getElementById('customer_name').value.trim();
        const tglLahir = document.getElementById('tgl_lahir').value.trim();
    const customerType = document.getElementById('customer_type_id').value;
    const address = document.getElementById('address').value.trim();
    const provinceId = document.getElementById('province_id').value;
    const kabkotaId = document.getElementById('kabkota_id').value;
    const partnerId = document.getElementById('partner_id').value;
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    
    // Validasi Nama Perusahaan
    if (!companyName) {
        showNotification('Nama Perusahaan harus diisi!', 'error');
        document.getElementById('company_name').focus();
        document.getElementById('company_name').style.borderColor = '#ef4444';
        setTimeout(() => {
            document.getElementById('company_name').style.borderColor = '';
        }, 2000);
        return;
    }
    
    // Validasi Nama Customer
    if (!customerName) {
        showNotification('Nama Customer harus diisi!', 'error');
        document.getElementById('customer_name').focus();
        document.getElementById('customer_name').style.borderColor = '#ef4444';
        setTimeout(() => {
            document.getElementById('customer_name').style.borderColor = '';
        }, 2000);
        return;
    }
    
    // Validasi Tipe Customer
    if (!customerType) {
        showNotification('Tipe Customer harus dipilih!', 'error');
        document.getElementById('customer_type_id').focus();
        document.getElementById('customer_type_id').style.borderColor = '#ef4444';
        setTimeout(() => {
            document.getElementById('customer_type_id').style.borderColor = '';
        }, 2000);
        return;
    }
    
    // Validasi Alamat Customer
    if (!address) {
        showNotification('Alamat Customer harus diisi!', 'error');
        document.getElementById('address').focus();
        document.getElementById('address').style.borderColor = '#ef4444';
        setTimeout(() => {
            document.getElementById('address').style.borderColor = '';
        }, 2000);
        return;
    }
    
    // Validasi Provinsi
    if (!provinceId) {
        showNotification('Provinsi harus dipilih!', 'error');
        document.getElementById('province_id').focus();
        document.getElementById('province_id').style.borderColor = '#ef4444';
        setTimeout(() => {
            document.getElementById('province_id').style.borderColor = '';
        }, 2000);
        return;
    }
    
    // Validasi Kabupaten/Kota
    if (!kabkotaId) {
        showNotification('Kabupaten/Kota harus dipilih!', 'error');
        document.getElementById('kabkota_id').focus();
        document.getElementById('kabkota_id').style.borderColor = '#ef4444';
        setTimeout(() => {
            document.getElementById('kabkota_id').style.borderColor = '';
        }, 2000);
        return;
    }
    
    // Validasi Partner
    if (!partnerId) {
        showNotification('Partner harus dipilih!', 'error');
        document.getElementById('partner_id').focus();
        document.getElementById('partner_id').style.borderColor = '#ef4444';
        setTimeout(() => {
            document.getElementById('partner_id').style.borderColor = '';
        }, 2000);
        return;
    }
    
    // Validasi Email (opsional tapi format harus benar jika diisi)
    if (email && !isValidEmail(email)) {
        showNotification('Format email tidak valid!', 'error');
        document.getElementById('email').focus();
        document.getElementById('email').style.borderColor = '#ef4444';
        setTimeout(() => {
            document.getElementById('email').style.borderColor = '';
        }, 2000);
        return;
    }
    
    // Validasi Telepon (opsional)
    if (phone && !isValidPhone(phone)) {
        showNotification('Format telepon tidak valid! (min 10 digit)', 'error');
        document.getElementById('phone').focus();
        document.getElementById('phone').style.borderColor = '#ef4444';
        setTimeout(() => {
            document.getElementById('phone').style.borderColor = '';
        }, 2000);
        return;
    }
    
    // Jika semua validasi lolos, kirim data
    const formData = new FormData(document.getElementById('addCustomerForm'));
    const submitBtn = event.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = 'Menyimpan...';
    submitBtn.disabled = true;
    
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
            openStakeholderModalByType(currentStakeholderType);
            
            // 4. Tampilkan notifikasi sukses
            showNotification('✅ Customer berhasil ditambahkan!', 'success');
        } else {
            showNotification('❌ Gagal: ' + (data.message || 'Unknown error'), 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('❌ Terjadi kesalahan: ' + error.message, 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

// ================= FUNCTION VALIDASI EMAIL =================
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/;
    return emailRegex.test(email);
}

// ================= FUNCTION VALIDASI TELEPON =================
function isValidPhone(phone) {
    // Hanya angka, minimal 10 digit, maksimal 15 digit
    const phoneRegex = /^[0-9]{10,15}$/;
    return phoneRegex.test(phone.replace(/\s/g, ''));
}

// ================= FUNCTION SHOW NOTIFICATION =================
function showNotification(message, type = 'info', duration = 3000) {
    // Hapus notifikasi lama
    const existingNotification = document.querySelector('.custom-notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Buat elemen notifikasi
    const notification = document.createElement('div');
    notification.className = `custom-notification notification-${type}`;
    
    // Icon berdasarkan type
    let icon = '';
    switch(type) {
        case 'success':
            icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            break;
        case 'error':
            icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            break;
        case 'warning':
            icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
            break;
        default:
            icon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
    }
    
    notification.innerHTML = `
        <div class="notification-icon">${icon}</div>
        <div class="notification-content">${message}</div>
        <button class="notification-close" onclick="this.parentElement.remove()">×</button>
    `;
    
    // Style notifikasi
    let bgColor = '#3b82f6';
    let borderColor = '#3b82f6';
    if (type === 'success') {
        bgColor = '#ecfdf5';
        borderColor = '#10b981';
    } else if (type === 'error') {
        bgColor = '#fef2f2';
        borderColor = '#ef4444';
    } else if (type === 'warning') {
        bgColor = '#fffbeb';
        borderColor = '#f59e0b';
    }
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background: ${bgColor};
        border-left: 4px solid ${borderColor};
        border-radius: 8px;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        animation: slideInRight 0.3s ease-out;
        max-width: 400px;
        font-size: 14px;
        color: #1e293b;
        font-family: system-ui, -apple-system, sans-serif;
    `;
    
    // Tambahkan ke body
    document.body.appendChild(notification);
    
    // Auto close
    setTimeout(() => {
        if (notification && notification.parentElement) {
            notification.style.animation = 'slideOutRight 0.3s ease-in';
            setTimeout(() => {
                if (notification && notification.parentElement) {
                    notification.remove();
                }
            }, 300);
        }
    }, duration);
}

      function addCustomerToTable(customer) {
          console.log('=== addCustomerToTable DEBUG ===');
    console.log('Customer data received:', customer);
    console.log('Customer ID:', customer.id);
    console.log('Company name:', customer.company_name);
    console.log('Customer type:', customer.customer_type);
    console.log('Customer kelompok:', customer.kelompok);
    console.log('Partner:', customer.partner);
    console.log('SBU:', customer.sbu_koordinator);
    const tbody = document.getElementById('customerTableBody');
    const emptyRow = tbody.querySelector('tr td[colspan="7"]');
    if (emptyRow) {
        emptyRow.closest('tr').remove();
    }
    
    // Format wilayah: kode wilayah - nama kabupaten/kota, provinsi
    let wilayahFormatted = '-';
    let kodeWilayah = '';
    let partnerName = customer.partner?.nama_perusahaan || '-';
    let partnerId = customer.partner?.id || '';
    let sbuName = customer.sbu_koordinator?.nama_sbu || '-';
    let sbuId = customer.sbu_koordinator?.id || '';
    
    // Format kode wilayah dari partner
    if (customer.partner && customer.partner.kode_partner) {
        kodeWilayah = customer.partner.kode_partner.substring(0, 5);
        
        // Cari kabupaten/kota dan provinsi berdasarkan kode wilayah
        if (typeof wilayahData !== 'undefined' && wilayahData.length) {
            // Cari kabupaten/kota
            const kabupaten = wilayahData.find(w => w.id === kodeWilayah && w.tipe === 'kabkota');
            
            // Cari provinsi (2 digit pertama dari kode wilayah)
            const provinsiCode = kodeWilayah.substring(0, 2);
            const provinsi = wilayahData.find(w => w.id === provinsiCode && w.tipe === 'provinsi');
            
            if (kabupaten && kabupaten.nama) {
                wilayahFormatted = `${kodeWilayah} - ${kabupaten.nama}`;
                if (provinsi && provinsi.nama) {
                    wilayahFormatted += `, ${provinsi.nama}`;
                }
            } else if (provinsi && provinsi.nama) {
                // Jika tidak ada kabupaten, tampilkan provinsi saja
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
    newRow.setAttribute('data-partner', partnerName.toLowerCase());
    newRow.setAttribute('data-partner-id', partnerId);
     newRow.setAttribute('data-kelompok', (customer.kelompok || '').toLowerCase());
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

        // ================= SBU KOORDINATOR =================
        const sbuData = @json($sbuKoordinator ?? []);

        function fillSbuKoordinator() {
            const partnerSelect = document.getElementById('partner_id');
            if (!partnerSelect) return;
            
            const selectedOption = partnerSelect.options[partnerSelect.selectedIndex];
            const sbuDisplay = document.getElementById('sbu_koordinator_display');
            const sbuHidden = document.getElementById('sbu_koordinator_id');
            const sbuId = selectedOption ? selectedOption.getAttribute('data-sbu') : null;
            
            if (sbuId && sbuId !== '') {
                const sbu = sbuData.find(s => s.id == sbuId);
                if (sbu) {
                    sbuDisplay.value = sbu.nama_sbu || sbu.name || 'SBU ' + sbuId;
                    sbuHidden.value = sbuId;
                } else {
                    sbuDisplay.value = 'SBU ID: ' + sbuId;
                    sbuHidden.value = sbuId;
                }
            } else {
                sbuDisplay.value = '';
                sbuHidden.value = '';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const partnerSelect = document.getElementById('partner_id');
            if (partnerSelect) {
                partnerSelect.addEventListener('change', fillSbuKoordinator);
                if (partnerSelect.value) fillSbuKoordinator();
            }
        });

        // ================= FORMAT RUPIAH =================
        function formatRupiah(input) {
            let nilai = input.value.replace(/[^\d]/g, '');
            let angka = parseInt(nilai) || 0;
            document.getElementById('estimate_value').value = angka;
            input.value = angka > 0 ? 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
        }

        // ================= VALIDASI TANGGAL =================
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

        // ================= TOGGLE BCI SECTION =================
        const projectTypeSelect = document.getElementById('projectreg_type');
        const bciSection = document.getElementById('bci-information-section');

        function toggleBCISection() {
            if (projectTypeSelect && bciSection) {
                if (projectTypeSelect.value === 'B') {
                    bciSection.classList.remove('hidden');
                } else {
                    bciSection.classList.add('hidden');
                }
            }
        }

        if (projectTypeSelect) {
            projectTypeSelect.addEventListener('change', toggleBCISection);
            toggleBCISection();
        }

      // ================= COLLABORATION FUNCTIONS =================
function updateCollaborationStatus() {
    // Gunakan selector yang tepat untuk stakeholder-tbody
    const stakeholderRows = document.querySelectorAll('#stakeholder-tbody .stakeholder-row');
    const collaborationSelect = document.querySelector('select[name="collaboration"]');
    
    if (!collaborationSelect) {
        console.error('Collaboration select not found!');
        return;
    }
    
    console.log('Stakeholder rows count:', stakeholderRows.length);
    
    // Jika tidak ada stakeholder, set ke 'P' (Proses)
    if (stakeholderRows.length === 0) {
        collaborationSelect.value = 'P';
        highlightCollaboration('P');
        console.log('No stakeholders, set to P (Proses)');
        return;
    }
    
    // Kumpulkan semua partner ID dari setiap stakeholder
    const partnerIds = [];
    stakeholderRows.forEach(row => {
        const partnerInput = row.querySelector('input[name="stakeholder_partner_id[]"]');
        if (partnerInput && partnerInput.value && partnerInput.value !== '') {
            partnerIds.push(partnerInput.value);
            console.log('Partner ID found:', partnerInput.value);
        } else {
            console.log('No partner ID in row');
        }
    });
    
    console.log('Partner IDs:', partnerIds);
    
    // Jika tidak ada partner ID (semua stakeholder tidak punya partner)
    if (partnerIds.length === 0) {
        collaborationSelect.value = 'P'; // Proses
        highlightCollaboration('P');
        console.log('No partner IDs, set to P (Proses)');
        return;
    }
    
    // Cek apakah semua partner ID sama
    const allSamePartner = partnerIds.every(id => id === partnerIds[0]);
    console.log('All same partner?', allSamePartner);
    
    if (allSamePartner) {
        collaborationSelect.value = 'N'; // Tidak kolaborasi
        highlightCollaboration('N');
        console.log('All same partner, set to N (Tidak)');
    } else {
        collaborationSelect.value = 'C'; // Kolaborasi
        highlightCollaboration('C');
        console.log('Different partners, set to C (Kolaborasi)');
    }
}

      // ================= BCI FUNCTIONS =================
function updateBciStatusOptions() {
    const bciStageSelect = document.getElementById('bci_id');
    const bciStatusSelect = document.getElementById('bci_status_id');
    
    if (!bciStageSelect || !bciStatusSelect) return;
    
    const selectedOption = bciStageSelect.options[bciStageSelect.selectedIndex];
    const bciStageId = selectedOption?.value;
    
    // Kosongkan dropdown status
    bciStatusSelect.innerHTML = '<option value="">-- Pilih BCI Status --</option>';
    
    if (!bciStageId) {
        bciStatusSelect.disabled = true;
        return;
    }
    
    // Ambil data status dari server
    fetch(`/get-bci-status/${bciStageId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.statuses.length > 0) {
                bciStatusSelect.disabled = false;
                
                data.statuses.forEach(status => {
                    const option = document.createElement('option');
                    option.value = status.id;
                    option.textContent = status.bci_status_name;
                    
                    // Set selected jika sesuai dengan value yang ada
                    const currentValue = '{{ old('bci_status_id', $project->bci_status_id) }}';
                    if (currentValue == status.id) {
                        option.selected = true;
                    }
                    
                    bciStatusSelect.appendChild(option);
                });
            } else {
                bciStatusSelect.innerHTML = '<option value="">-- Tidak ada status untuk stage ini --</option>';
                bciStatusSelect.disabled = true;
            }
        })
        .catch(error => {
            console.error('Error fetching BCI status:', error);
            bciStatusSelect.innerHTML = '<option value="">-- Error loading status --</option>';
            bciStatusSelect.disabled = true;
        });
}

// Event listener untuk BCI Stage
document.addEventListener('DOMContentLoaded', function() {
    const bciStageSelect = document.getElementById('bci_id');
    const projectTypeSelect = document.getElementById('projectreg_type');
    const bciSection = document.getElementById('bci-information-section');
    
    // Setup BCI Status
    if (bciStageSelect) {
        bciStageSelect.addEventListener('change', function() {
            updateBciStatusOptions();
        });
        
        // Trigger initial jika ada value
        if (bciStageSelect.value) {
            updateBciStatusOptions();
        }
    }
    
    // Toggle BCI Section
    function toggleBCISection() {
        if (projectTypeSelect && bciSection) {
            if (projectTypeSelect.value === 'B') {
                bciSection.classList.remove('hidden');
                
                // Set required attribute
                const bciId = document.getElementById('bci_id');
                const bciStatusId = document.getElementById('bci_status_id');
                if (bciId) bciId.setAttribute('required', 'required');
                if (bciStatusId) bciStatusId.setAttribute('required', 'required');
                
                // Update status jika ada value
                if (bciId && bciId.value) {
                    updateBciStatusOptions();
                }
            } else {
                bciSection.classList.add('hidden');
                
                // Remove required attribute
                const bciId = document.getElementById('bci_id');
                const bciStatusId = document.getElementById('bci_status_id');
                if (bciId) bciId.removeAttribute('required');
                if (bciStatusId) bciStatusId.removeAttribute('required');
            }
        }
    }
    
    if (projectTypeSelect) {
        projectTypeSelect.addEventListener('change', toggleBCISection);
        toggleBCISection();
    }
});

// ================= PARTNER WILAYAH OTOMATIS =================
document.addEventListener('DOMContentLoaded', function() {
    const wilayahSelect = document.getElementById('kode-wilayah-select');
    const partnerSelect = document.getElementById('partner_wilayah_id');
    const loadingElement = document.getElementById('partner-wilayah-loading');
    const infoElement = document.getElementById('partner-wilayah-info');
    
    if (!wilayahSelect) return;
    
    // Fungsi untuk cek partner berdasarkan kode wilayah
    function checkPartnerByWilayah(kodeWilayah) {
        if (!kodeWilayah) {
            partnerSelect.innerHTML = '<option value="">-- Pilih Wilayah Terlebih Dahulu --</option>';
            partnerSelect.disabled = true;
            if (infoElement) infoElement.innerHTML = '';
            if (loadingElement) loadingElement.classList.add('hidden');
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
                    // Ada partner, tampilkan dropdown
                    partnerSelect.disabled = false;
                    partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
                    
                    data.partners.forEach(partner => {
                        const selected = (partner.id == '{{ old('partner_wilayah_id', $project->partner_wilayah_id ?? '') }}') ? 'selected' : '';
                        partnerSelect.innerHTML += `
                            <option value="${partner.id}" ${selected}>
                                ${partner.kode_partner || ''} - ${partner.nama_perusahaan}
                            </option>
                        `;
                    });
                    
                    if (infoElement) {
                        infoElement.innerHTML = `
                            <span class="text-green-600 text-xs">✓ Ditemukan ${data.partners.length} partner di wilayah ini</span>
                        `;
                    }
                } else {
                    // Tidak ada partner
                    partnerSelect.innerHTML = '<option value="">-- Tidak Ada Partner di Wilayah Ini --</option>';
                    partnerSelect.disabled = true;
                    if (infoElement) {
                        infoElement.innerHTML = `
                            <span class="text-orange-500 text-xs">⚠️ Belum ada partner terdaftar di wilayah ini</span>
                        `;
                    }
                }
            })
            .catch(err => {
                console.error('Error checking partner:', err);
                if (loadingElement) loadingElement.classList.add('hidden');
                partnerSelect.innerHTML = '<option value="">-- Error Memeriksa Partner --</option>';
                partnerSelect.disabled = true;
                if (infoElement) {
                    infoElement.innerHTML = `
                        <span class="text-red-500 text-xs">❌ Gagal memeriksa partner</span>
                    `;
                }
            });
    }
    
    // Event listener untuk perubahan wilayah
    wilayahSelect.addEventListener('change', function() {
        const kodeWilayah = this.value;
        checkPartnerByWilayah(kodeWilayah);
    });
    
    // Jika ada nilai yang sudah dipilih, cek langsung
    const selectedWilayah = wilayahSelect.value;
    if (selectedWilayah) {
        checkPartnerByWilayah(selectedWilayah);
    }
});
const suggestedProductEl = document.getElementById('suggested_product_select');
if (suggestedProductEl) {
    new TomSelect(suggestedProductEl, {
        maxItems: null,
        placeholder: 'Pilih produk yang disarankan...',
        closeAfterSelect: false,
        plugins: ['remove_button'],
        create: false,
        sortField: { field: 'text', direction: 'asc' }
    });
    console.log('TomSelect initialized for suggested_product_select');
}
// ================= CREATE TEMPORARY PARTNER =================
function createTemporaryPartner() {
    const kabkotaId = document.getElementById('kabkota_id').value;
    const provinceId = document.getElementById('province_id').value;
    const sbuId = document.getElementById('sbu_koordinator_id').value;
    const sbuName = document.getElementById('sbu_koordinator_display').value;
    
    // Ambil nama kabupaten/kota
    const kabkotaSelect = document.getElementById('kabkota_id');
    const kabkotaName = kabkotaSelect.options[kabkotaSelect.selectedIndex]?.text || '';
    
    if (!kabkotaId) {
        showNotification('Pilih Kabupaten/Kota terlebih dahulu!', 'error');
        return;
    }
    
    if (!provinceId) {
        showNotification('Pilih Provinsi terlebih dahulu!', 'error');
        return;
    }
    
    if (!sbuId) {
        showNotification('Data SBU tidak ditemukan untuk provinsi ini!', 'error');
        return;
    }
    
    if (!confirm('Buat partner sementara untuk wilayah ini?')) {
        return;
    }
    
    const submitBtn = document.getElementById('btn-create-temp-partner');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = 'Menyimpan...';
    submitBtn.disabled = true;
    
    // Format nama partner
    const partnerNamaTemp = `Partner Temp (${kabkotaName}) - ${sbuName}`;
    
    const data = {
        provinsi_id: provinceId,
        kabupaten_id: kabkotaId,
        sbu_koordinator_id: sbuId,
        nama_partner_temp: partnerNamaTemp,
        _token: '{{ csrf_token() }}'
    };
    
    console.log('Sending data:', data);
    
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
    .then(async response => {
        const text = await response.text();
        console.log('Raw response:', text);
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${text.substring(0, 200)}`);
        }
        return JSON.parse(text);
    })
    .then(result => {
        if (result.success) {
            const newPartner = result.partner;
            
            // Tambahkan ke partnerData
            if (typeof partnerData !== 'undefined') {
                partnerData.push({
                    id: newPartner.id,
                    nama_perusahaan: newPartner.nama_perusahaan,
                    kabupaten_id: kabkotaId,
                    provinsi_id: provinceId,
                    sbu_koordinator_id: sbuId
                });
            }
            
            // Update dropdown partner
            const partnerSelect = document.getElementById('partner_id');
            if (partnerSelect) {
                // Hapus option placeholder
                if (partnerSelect.options.length === 1 && (!partnerSelect.options[0].value || partnerSelect.options[0].value === '')) {
                    partnerSelect.innerHTML = '';
                }
                
                // Cek duplikasi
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
            }
            
            // Sembunyikan tombol buat partner
            const btn = document.getElementById('btn-create-temp-partner');
            if (btn) btn.classList.add('hidden');
            
            // Tampilkan info sukses
            const partnerInfo = document.getElementById('partner-info');
            if (partnerInfo) {
                partnerInfo.innerHTML = `<span class="text-green-600">✓ Partner sementara berhasil dibuat</span>`;
            }
            
            showNotification('Partner temporary berhasil ditambahkan!', 'success');
        } else {
            showNotification(result.message || 'Gagal menambahkan partner', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan: ' + error.message, 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function refreshPartnerDropdown(kabkotaId, selectedPartnerId = null) {
    fetch(`/ajax/check-partner-by-wilayah/${kabkotaId}`)
        .then(res => res.json())
        .then(data => {
            const partnerSelect = document.getElementById('partner_id');
            const btnTempPartner = document.getElementById('btn-create-temp-partner');
            const partnerInfo = document.getElementById('partner-info');
            
            if (data.exists && data.partners && data.partners.length > 0) {
                partnerSelect.disabled = false;
                partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
                
                data.partners.forEach(partner => {
                    const option = document.createElement('option');
                    option.value = partner.id;
                    option.textContent = `${partner.kode_partner || ''} - ${partner.nama_perusahaan}`;
                    if (selectedPartnerId && partner.id == selectedPartnerId) {
                        option.selected = true;
                    }
                    partnerSelect.appendChild(option);
                });
                
                btnTempPartner.classList.add('hidden');
                partnerInfo.innerHTML = `<span class="text-green-600">✓ Ditemukan ${data.partners.length} partner</span>`;
            } else {
                partnerSelect.innerHTML = '<option value="">-- Tidak ada partner --</option>';
                partnerSelect.disabled = true;
                btnTempPartner.classList.remove('hidden');
                partnerInfo.innerHTML = `<span class="text-orange-500">⚠️ Belum ada partner. Klik "Buat Partner Sementara"</span>`;
            }
        })
        .catch(err => {
            console.error('Error refreshing partner:', err);
        });
}
// ================= CASCADING PROVINCE -> SBU -> KABKOTA -> PARTNER =================
let kabkotaData = @json($kabkota ?? []);
let partnerData = @json($partners ?? []);

document.addEventListener('DOMContentLoaded', function() {
    const provinceSelect = document.getElementById('province_id');
    const kabkotaSelect = document.getElementById('kabkota_id');
    const partnerSelect = document.getElementById('partner_id');
    const sbuDisplay = document.getElementById('sbu_koordinator_display');
    const sbuHidden = document.getElementById('sbu_koordinator_id');
    const btnTempPartner = document.getElementById('btn-create-temp-partner');
    const partnerInfo = document.getElementById('partner-info');
    
    // Ketika provinsi berubah
    provinceSelect.addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const sbuId = selectedOption?.getAttribute('data-sbu-id') || '';
    const sbuName = selectedOption?.getAttribute('data-sbu-name') || '';
    const provinceId = this.value;
    
    // ============ SBU LANGSUNG TERISI OTOMATIS DARI DATA-SBU ============
    if (sbuId && sbuName) {
        sbuDisplay.value = sbuName;
        sbuHidden.value = sbuId;
        console.log('SBU terpilih:', sbuName, '(ID:', sbuId + ')');
    } else {
        sbuDisplay.value = provinceId ? 'Tidak ada SBU untuk provinsi ini' : '';
        sbuHidden.value = '';
        console.log('Tidak ada SBU untuk provinsi ini');
    }
        
        // Reset kabkota
        kabkotaSelect.innerHTML = '<option value="">-- Pilih Kabupaten/Kota --</option>';
        kabkotaSelect.disabled = !provinceId;
        
        // Reset partner
        partnerSelect.innerHTML = '<option value="">-- Pilih Kabupaten/Kota Terlebih Dahulu --</option>';
        partnerSelect.disabled = true;
        btnTempPartner.classList.add('hidden');
        partnerInfo.innerHTML = '';
        
        if (!provinceId) return;
        
        // Filter kabkota berdasarkan province_id (2 digit pertama)
        const provinceCode = provinceId.length === 2 ? provinceId : provinceId.substring(0, 2);
        const filteredKabkota = kabkotaData.filter(item => {
            return item.id.startsWith(provinceCode) && item.tipe === 'kabkota';
        });
        
        console.log('Filtered kabkota for province', provinceCode, ':', filteredKabkota.length);
        
        if (filteredKabkota.length > 0) {
            filteredKabkota.forEach(kabkota => {
                const option = document.createElement('option');
                option.value = kabkota.id;
                option.textContent = kabkota.nama;
                kabkotaSelect.appendChild(option);
            });
            kabkotaSelect.disabled = false;
        } else {
            kabkotaSelect.innerHTML = '<option value="">-- Tidak ada kabupaten/kota --</option>';
            kabkotaSelect.disabled = true;
        }
    });
    
    // Ketika kabupaten/kota berubah
    kabkotaSelect.addEventListener('change', function() {
        const kabkotaId = this.value;
        
        // Reset partner
        partnerSelect.innerHTML = '<option value="">-- Mencari partner... --</option>';
        partnerSelect.disabled = true;
        btnTempPartner.classList.add('hidden');
        partnerInfo.innerHTML = '';
        
        if (!kabkotaId) return;
        
        // Tampilkan loading
        partnerInfo.innerHTML = `<span class="text-gray-500 text-xs">⏳ Mencari partner...</span>`;
        
        // Fetch partner berdasarkan kode wilayah (kabkotaId)
        fetch(`/ajax/check-partner-by-wilayah/${kabkotaId}`)
            .then(res => res.json())
            .then(data => {
                if (data.exists && data.partners && data.partners.length > 0) {
                    // Ada partner, tampilkan dropdown
                    partnerSelect.disabled = false;
                    partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
                    
                    data.partners.forEach(partner => {
                        const option = document.createElement('option');
                        option.value = partner.id;
                        option.textContent = `${partner.kode_partner || ''} - ${partner.nama_perusahaan}`;
                        partnerSelect.appendChild(option);
                    });
                    
                    btnTempPartner.classList.add('hidden');
                    partnerInfo.innerHTML = `<span class="text-green-600">✓ Ditemukan ${data.partners.length} partner</span>`;
                } else {
                    // Tidak ada partner, tampilkan tombol buat partner sementara
                    partnerSelect.innerHTML = '<option value="">-- Tidak ada partner --</option>';
                    partnerSelect.disabled = true;
                    btnTempPartner.classList.remove('hidden');
                    partnerInfo.innerHTML = `<span class="text-orange-500">⚠️ Belum ada partner di wilayah ini. Klik "Buat Partner Sementara"</span>`;
                    
                    // Simpan data untuk pembuatan partner sementara
                    window.selectedKabkotaId = kabkotaId;
                    window.selectedKabkotaName = kabkotaSelect.options[kabkotaSelect.selectedIndex]?.text;
                }
            })
            .catch(err => {
                console.error('Error fetching partner:', err);
                partnerSelect.innerHTML = '<option value="">-- Error --</option>';
                partnerInfo.innerHTML = `<span class="text-red-500">❌ Gagal memeriksa partner</span>`;
            });
    });
    
    // Trigger initial jika provinsi sudah terisi (untuk edit)
    if (provinceSelect.value) {
        provinceSelect.dispatchEvent(new Event('change'));
    }
});
// ================= MULTI-SELECT SEARCHABLE (MANUAL) =================
(function() {
    const wrapper = document.getElementById('multi-select-wrapper');
    const trigger = document.getElementById('multi-select-trigger');
    const dropdown = document.getElementById('multi-select-dropdown');
    const searchInput = document.getElementById('multi-select-search');
    const optionsList = document.getElementById('multi-select-options-list');
    const selectedContainer = document.getElementById('multi-select-selected-items');
    const hiddenContainer = document.getElementById('selected-products-container');
    
    let selectedValues = [];
    
    // Inisialisasi dari old values
    @php
        $selectedProducts = explode(',', $project->suggested_product ?? '');
        $selectedProducts = array_map('trim', $selectedProducts);
    @endphp
    selectedValues = {!! json_encode($selectedProducts) !!};
    
    // Update tampilan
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
                    ${escapeHtml(value)}
                    <span class="remove-item" data-value="${escapeHtml(value)}">×</span>
                `;
                selectedContainer.appendChild(badge);
            });
        }
        
        // Update checkboxes
        document.querySelectorAll('.multi-select-option').forEach(option => {
            const checkbox = option.querySelector('.multi-select-checkbox');
            const value = option.getAttribute('data-value');
            if (checkbox) {
                checkbox.checked = selectedValues.includes(value);
            }
        });
        
        // Update hidden inputs
        updateHiddenInputs();
    }
    
    // Update hidden inputs untuk form submission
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
    
    // Tambah value
    function addValue(value) {
        if (!selectedValues.includes(value)) {
            selectedValues.push(value);
            updateDisplay();
        }
    }
    
    // Hapus value
    function removeValue(value) {
        const index = selectedValues.indexOf(value);
        if (index > -1) {
            selectedValues.splice(index, 1);
            updateDisplay();
        }
    }
    
    // Toggle dropdown
    function toggleDropdown() {
        const isOpen = dropdown.style.display === 'block';
        if (isOpen) {
            dropdown.style.display = 'none';
            trigger.classList.remove('active');
        } else {
            dropdown.style.display = 'block';
            trigger.classList.add('active');
            setTimeout(() => {
                if (searchInput) {
                    searchInput.focus();
                    searchInput.value = '';
                    filterOptions();
                }
            }, 50);
        }
    }
    
    // Filter options
    function filterOptions() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const options = optionsList.querySelectorAll('.multi-select-option');
        let hasVisible = false;
        
        options.forEach(option => {
            const text = option.textContent.toLowerCase();
            if (searchTerm === '' || text.includes(searchTerm)) {
                option.classList.remove('hidden');
                hasVisible = true;
            } else {
                option.classList.add('hidden');
            }
        });
        
        // Tampilkan pesan jika tidak ada hasil
        let noResultMsg = optionsList.querySelector('.no-result-msg');
        if (!hasVisible) {
            if (!noResultMsg) {
                noResultMsg = document.createElement('div');
                noResultMsg.className = 'no-result-msg';
                noResultMsg.style.padding = '12px';
                noResultMsg.style.textAlign = 'center';
                noResultMsg.style.color = '#94a3b8';
                noResultMsg.textContent = 'Produk tidak ditemukan';
                optionsList.appendChild(noResultMsg);
            }
            noResultMsg.style.display = 'block';
        } else if (noResultMsg) {
            noResultMsg.style.display = 'none';
        }
    }
    
    // Event listeners
    if (trigger) {
        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleDropdown();
        });
    }
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterOptions();
        });
    }
    
    // Handle option click
    if (optionsList) {
        optionsList.addEventListener('click', function(e) {
            const option = e.target.closest('.multi-select-option');
            if (option) {
                e.stopPropagation();
                const checkbox = option.querySelector('.multi-select-checkbox');
                const value = option.getAttribute('data-value');
                if (checkbox) {
                    if (checkbox.checked) {
                        checkbox.checked = false;
                        removeValue(value);
                    } else {
                        checkbox.checked = true;
                        addValue(value);
                    }
                }
            }
        });
    }
    
    // Handle remove badge click (event delegation)
    if (selectedContainer) {
        selectedContainer.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-item');
            if (removeBtn) {
                e.stopPropagation();
                const value = removeBtn.getAttribute('data-value');
                removeValue(value);
            }
        });
    }
    
    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function(e) {
        if (wrapper && !wrapper.contains(e.target)) {
            dropdown.style.display = 'none';
            trigger.classList.remove('active');
        }
    });
    
    // Initial display
    updateDisplay();
    
    // Escape HTML function
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
})();

// ================= STAKEHOLDER FUNCTIONS (EDIT MODE) =================

let currentStakeholderType = 'owner';

const kelompokMapping = {
    'owner': ['owner'],
    'arsitek': ['arsitek'],
    'kontraktor': ['contractor']
};

function openStakeholderModalByType(type) {
    currentStakeholderType = type;
    
    const modal = document.getElementById('customerModal');
    if (modal) {
        let title = 'Pilih Customer';
        if (type === 'owner') title = 'Pilih Customer (Owner)';
        else if (type === 'arsitek') title = 'Pilih Customer (Arsitek/Consultant)';
        else if (type === 'kontraktor') title = 'Pilih Customer (Kontraktor)';
        
        const modalTitle = modal.querySelector('.so-modal-header h3');
        if (modalTitle) modalTitle.textContent = title;
        
        modal.classList.add('is-open');
        const searchInput = document.getElementById('searchCustomer');
        if (searchInput) searchInput.value = '';
        filterCustomerTable();
    }
}

function filterCustomerTable() {
    const searchText = document.getElementById('searchCustomer')?.value.toLowerCase() || '';
    const allowedKelompok = kelompokMapping[currentStakeholderType] || [];
    const rows = document.querySelectorAll('#customerTableBody .customer-row');
    
    rows.forEach(row => {
        const customerKelompok = (row.getAttribute('data-kelompok') || '').toLowerCase();
        const isKelompokMatch = allowedKelompok.length === 0 || allowedKelompok.includes(customerKelompok);
        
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
        
        row.style.display = (isKelompokMatch && isSearchMatch) ? '' : 'none';
    });
}

function filterCustomers() {
    filterCustomerTable();
}

function selectCustomer(customerId, companyName, picName, type, partnerName, partnerId, sbuId, sbuName, wilayah, kodeWilayah) {
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    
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
    
    // Cek duplikasi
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
        <td class="p-2">
            <input type="hidden" name="stakeholder_customer_id[]" value="${customerId}">
            <input type="hidden" name="stakeholder_role[]" value="${stakeholderRole}">
            <span class="text-sm font-medium">${safeCompanyName}</span>
        </td>
        <td class="p-2"><span class="text-sm">${safePicName}</span></td>
        <td class="p-2">
            <span class="text-sm">${safePartnerName}</span>
            <input type="hidden" name="stakeholder_partner_id[]" value="${safePartnerId}">
        </td>
        <td class="p-2">
            <span class="text-sm">${safeSbuName}</span>
            <input type="hidden" name="stakeholder_sbu_id[]" value="${safeSbuId}">
        </td>
        <td class="p-2">
            <span class="text-sm">${displayWilayah}</span>
            <input type="hidden" name="stakeholder_wilayah[]" value="${safeWilayah}">
            <input type="hidden" name="stakeholder_kode_wilayah[]" value="${safeKodeWilayah}">
        </td>
        <td class="p-2 text-center">
            <button type="button" onclick="removeStakeholderRow(this, '${stakeholderRole}')" class="btn-remove-item" title="Hapus">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </td>
    `;
    
    tbody.appendChild(newRow);
    updateCollaborationStatus();
    closeCustomerModal();
}

function removeStakeholderRow(button, role) {
    if (confirm('Apakah Anda yakin ingin menghapus stakeholder ini?')) {
        const row = button.closest('tr');
        if (row) {
            row.remove();
            renumberStakeholderTable(role);
            updateCollaborationStatus();
        }
    }
}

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

// Update collaboration status untuk edit mode
function updateCollaborationStatus() {
    const collaborationSelect = document.querySelector('select[name="collaboration"]');
    if (!collaborationSelect) return;
    
    const ownerRows = document.querySelectorAll('#stakeholder-owner-table tr');
    const arsitekRows = document.querySelectorAll('#stakeholder-arsitek-table tr');
    const kontraktorRows = document.querySelectorAll('#stakeholder-kontraktor-table tr');
    const totalStakeholders = ownerRows.length + arsitekRows.length + kontraktorRows.length;
    
    if (totalStakeholders === 0) {
        collaborationSelect.value = 'P';
        return;
    }
    
    const partnerIds = [];
    const allRows = [...ownerRows, ...arsitekRows, ...kontraktorRows];
    
    allRows.forEach(row => {
        const partnerInput = row.querySelector('input[name="stakeholder_partner_id[]"]');
        if (partnerInput && partnerInput.value && partnerInput.value !== '') {
            partnerIds.push(partnerInput.value);
        }
    });
    
    if (partnerIds.length === 0) {
        collaborationSelect.value = 'N';
        return;
    }
    
    const allSamePartner = partnerIds.every(id => id === partnerIds[0]);
    collaborationSelect.value = allSamePartner ? 'N' : 'C';
}

// Inisialisasi saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    updateCollaborationStatus();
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

// Fungsi untuk reset filter (tampilkan semua tipe customer)
function resetCustomerTypeFilter() {
    const typeSelect = document.getElementById('customer_type_id');
    if (!typeSelect || !typeSelect.__originalOptions) return;
    
    // Reset ke tampilan awal (tampilkan semua)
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
    </script>
    
    @endpush
</x-app-layout>