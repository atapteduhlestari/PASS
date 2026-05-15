<x-app-layout>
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

             <input type="hidden" name="cust_id" value="{{ $pipeline->cust_id }}">
{{-- Informasi Dasar Pipeline --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-semibold text-gray-800">Informasi Dasar Pipeline</h3>
                <p class="text-xs text-gray-500">Data utama pipeline</p>
            </div>
        </div>
    </div>

    <div class="p-6">
        {{-- SECTION 1: Data Project Register (hanya jika ada) --}}
        @if($pipeline->projectreg_id)
        <div class="mb-6 pb-4 border-b border-gray-200">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Data Project Register</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center">
                    <div class="w-32 text-xs text-gray-500">Project Register Name</div>
                    <div class="text-sm text-gray-800 font-medium">: {{ $pipeline->projectRegister->projectreg_name ?? '-' }}</div>
                </div>
                <div class="flex items-center">
                    <div class="w-32 text-xs text-gray-500">Project Register Code</div>
                    <div class="text-sm text-gray-800 font-mono">: {{ $pipeline->projectRegister->projectreg_code ?? '-' }}</div>
                </div>
            </div>
        </div>
        @endif

        {{-- SECTION 2: Data Pipeline --}}
        <div class="mb-6 pb-4 border-b border-gray-200">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Data Pipeline</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center">
                    <div class="w-32 text-xs text-gray-500">Pipeline Name</div>
                    <div class="text-sm text-gray-800 font-medium">: {{ $pipeline->pipeline_name ?? '-' }}</div>
                </div>
                <div class="flex items-center">
    <div class="w-32 text-xs text-gray-500">Pipeline Code</div>
    <div class="text-sm text-gray-800 font-mono">: {{ $pipeline_code ?? $pipeline->pipeline_code ?? '-' }}</div>
</div>

{{-- TAMBAHKAN INPUT HIDDEN UNTUK PIPELINE CODE --}}
<input type="hidden" name="pipeline_code" id="pipeline_code_input" value="{{ $pipeline_code ?? $pipeline->pipeline_code ?? '' }}">
                <div class="flex items-center">
                    <div class="w-32 text-xs text-gray-500">Pipeline Status</div>
                    <div class="text-sm">: 
                        @php
                            $statusColor = $pipeline->pipeline_status == 'op' ? 'bg-blue-100 text-blue-700' : ($pipeline->pipeline_status == 'new' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700');
                            $statusText = $pipeline->pipeline_status == 'op' ? 'OP' : ($pipeline->pipeline_status == 'new' ? 'New' : ($pipeline->pipeline_status ?? 'Pending'));
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                            {{ $statusText }}
                        </span>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="w-32 text-xs text-gray-500">Collaboration</div>
                    <div class="text-sm">: 
                        @if($pipeline->collaboration == 'C')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">Kolaborasi</span>
                        @elseif($pipeline->collaboration == 'N')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Tidak Kolaborasi</span>
                        @elseif($pipeline->collaboration == 'P')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Proses</span>
                        @else
                            <span class="text-sm text-gray-500">-</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 3: Data Proyek --}}
        <div>
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Data Proyek</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-start">
                    <div class="w-32 text-xs text-gray-500 shrink-0">Alamat Proyek</div>
                    <div class="text-sm text-gray-700">: {{ $pipeline->alamat_proyek ?? '-' }}</div>
                </div>
                <div class="flex items-center">
    <div class="w-32 text-xs text-gray-500">Wilayah Proyek</div>
    <div class="text-sm text-gray-800">
        : 
        @php
            $wilayahDisplay = '-';
            if ($pipeline->wilayah) {
                $kodeWilayah = $pipeline->wilayah->id ?? '';
                $namaWilayah = $pipeline->wilayah->nama ?? '';
                
                // Cari provinsi (2 digit pertama dari kode wilayah)
                $kodeProvinsi = substr($kodeWilayah, 0, 2);
                $provinsi = \App\Models\WilayahIndo::where('id', $kodeProvinsi)->first();
                $namaProvinsi = $provinsi ? $provinsi->nama : '';
                
                // Format: kode - nama kabupaten, provinsi
                $wilayahDisplay = $kodeWilayah;
                if ($namaWilayah) {
                    $wilayahDisplay .= ' - ' . $namaWilayah;
                }
                if ($namaProvinsi) {
                    $wilayahDisplay .= ', ' . $namaProvinsi;
                }
            }
        @endphp
        {{ $wilayahDisplay }}
    </div>
</div>
         {{-- Partner Wilayah - Hanya tampil jika projectreg_id ada dan partner_wilayah_id not null --}}
@if($pipeline->projectreg_id && $pipeline->projectRegister && $pipeline->projectRegister->partner_wilayah_id)
<div class="flex items-center">
    <div class="w-32 text-xs text-gray-500">Partner Wilayah</div>
    <div class="text-sm text-gray-800">: {{ $pipeline->projectRegister->partnerWilayah->nama_perusahaan ?? '-' }}</div>
</div>
@endif
            </div>
        </div>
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

            {{-- Estimasi Nilai Proyek --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-semibold text-gray-800">Estimasi Proyek</h3>
                <p class="text-xs text-gray-500">Perkiraan nilai dan timeline</p>
            </div>
        </div>
    </div>

    <div class="p-6">
        {{-- Estimate Value & Suggested Product --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <div class="flex items-center gap-1.5 mb-1">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Estimate Value</span>
                </div>
                <div class="text-base font-semibold text-green-700 bg-green-50 inline-block px-3 py-1.5 rounded-lg">
                    {{ $pipeline->estimate_value ? 'Rp ' . number_format($pipeline->estimate_value, 0, ',', '.') : '-' }}
                </div>
            </div>
            <div>
                <div class="flex items-center gap-1.5 mb-1">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Suggested Product</span>
                </div>
                @php
    $suggestedProducts = $pipeline->suggested_product ? explode(',', $pipeline->suggested_product) : [];
@endphp

@if(count($suggestedProducts) > 0)
    <ul class="space-y-1">
        @foreach($suggestedProducts as $product)
            <li class="flex items-start gap-2 text-sm text-gray-700">
                <svg class="w-3.5 h-3.5 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ trim($product) }}</span>
            </li>
        @endforeach
    </ul>
@else
    <div class="text-sm text-gray-500 bg-gray-50 px-3 py-1.5 rounded-lg inline-block">
        -
    </div>
@endif
            </div>
        </div>

        {{-- Timeline --}}
        <div class="border-t border-gray-100 pt-5">
            <div class="flex items-center gap-1.5 mb-3">
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Estimasi Timeline Konstruksi</span>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">Mulai:</span>
                    <span class="text-sm font-medium text-gray-800 bg-gray-50 px-3 py-1.5 rounded-lg">
                        {{ $pipeline->estimate_const_start ? \Carbon\Carbon::parse($pipeline->estimate_const_start)->format('d M Y') : '-' }}
                    </span>
                </div>
                <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">Selesai:</span>
                    <span class="text-sm font-medium text-gray-800 bg-gray-50 px-3 py-1.5 rounded-lg">
                        {{ $pipeline->estimate_const_end ? \Carbon\Carbon::parse($pipeline->estimate_const_end)->format('d M Y') : '-' }}
                    </span>
                </div>
                @if($pipeline->estimate_const_start && $pipeline->estimate_const_end)
                <div class="ml-2">
                    @php
                        $start = \Carbon\Carbon::parse($pipeline->estimate_const_start);
                        $end = \Carbon\Carbon::parse($pipeline->estimate_const_end);
                        $duration = $start->diffInDays($end);
                    @endphp
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Durasi: {{ $duration }} hari
                    </span>
                </div>
                @endif
            </div>
        </div>

        {{-- Progress Bar (Optional) --}}
        @if($pipeline->estimate_const_start && $pipeline->estimate_const_end)
        <div class="mt-5 pt-4 border-t border-gray-100">
            <div class="flex justify-between text-xs text-gray-500 mb-1">
                <span>Progress Timeline</span>
                @php
                    $today = \Carbon\Carbon::now();
                    $start = \Carbon\Carbon::parse($pipeline->estimate_const_start);
                    $end = \Carbon\Carbon::parse($pipeline->estimate_const_end);
                    $totalDays = $start->diffInDays($end);
                    $elapsedDays = $start->diffInDays($today);
                    $progress = $totalDays > 0 ? min(100, max(0, ($elapsedDays / $totalDays) * 100)) : 0;
                @endphp
                <span>{{ round($progress) }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-1.5">
                <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ $progress }}%"></div>
            </div>
            <div class="flex justify-between text-[10px] text-gray-400 mt-1">
                <span>{{ \Carbon\Carbon::parse($pipeline->estimate_const_start)->format('d/m/Y') }}</span>
                <span>{{ \Carbon\Carbon::parse($pipeline->estimate_const_end)->format('d/m/Y') }}</span>
            </div>
        </div>
        @endif
    </div>
</div>  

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
                <h3 class="text-base font-semibold text-gray-800">Pipeline Items</h3>
                <p class="text-xs text-gray-500">Produk-produk dalam pipeline (readonly)</p>
            </div>
        </div>
    </div>

    @if($pipeline->items && $pipeline->items->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Satuan</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon %</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon Rp</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach($pipeline->items as $index => $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-sm text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            @php
                                $product = \App\Models\Product::find($item->product_id);
                                $isMainProduct = $product && $product->tipe_produk == 'main';
                            @endphp
                            <span class="text-sm font-medium text-gray-800">{{ $item->nama_produk }}</span>
                            @if($isMainProduct)
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-blue-100 text-blue-700">
                                    Main
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $item->unit ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm text-right font-medium">{{ number_format($item->qty, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm text-right">{{ $item->diskon_persen ? number_format($item->diskon_persen, 0) . '%' : '-' }}</td>
                    <td class="px-4 py-3 text-sm text-right">{{ $item->diskon_nominal ? 'Rp ' . number_format($item->diskon_nominal, 0, ',', '.') : '-' }}</td>
                    <td class="px-4 py-3 text-sm text-right font-semibold text-blue-700">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Summary --}}
    <div class="border-t border-gray-100 bg-gray-50/30 px-6 py-4">
        <div class="flex justify-end">
            <div class="w-80 space-y-2">
                <div class="flex justify-between items-center py-1">
                    <span class="text-sm text-gray-600">Subtotal</span>
                    <span class="text-sm font-medium text-gray-800">Rp {{ number_format($pipeline->items->sum('jumlah'), 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-gray-200">
                    <span class="text-sm text-gray-600">Diskon</span>
                    <span class="text-sm font-medium text-red-600">- Rp {{ number_format($pipeline->diskon ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-gray-200">
                    <span class="text-sm text-gray-600">PPN (11%)</span>
                    <span class="text-sm font-medium text-gray-800">Rp {{ number_format($pipeline->ppn_persen ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center pt-2 mt-1 border-t-2 border-gray-200">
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
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-semibold text-gray-800">Pipeline Stakeholders</h3>
                <p class="text-xs text-gray-500">Para pemangku kepentingan dalam pipeline</p>
            </div>
        </div>
    </div>
    
    <div class="p-4">
        @if($stakeholders && $stakeholders->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-xs">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase tracking-wider w-12">No</th>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase tracking-wider">Nama Perusahaan</th>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase tracking-wider">PIC</th>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase tracking-wider">Partner</th>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase tracking-wider">SBU</th>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase tracking-wider">Wilayah</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($stakeholders as $index => $stakeholder)
                    @php
                        $customer = $stakeholder->customer;
                        $partner = $customer->partner;
                        
                        $displayWilayah = '-';
                        
                        if ($partner && $partner->kode_partner) {
                            $kodeKabupaten = substr($partner->kode_partner, 0, 5);
                            $kodeProvinsi = substr($partner->kode_partner, 0, 2);
                            
                            $kabupaten = \App\Models\WilayahIndo::where('id', $kodeKabupaten)->first();
                            $provinsi = \App\Models\WilayahIndo::where('id', $kodeProvinsi)->first();
                            
                            $namaKabupaten = $kabupaten ? $kabupaten->nama : '';
                            $namaProvinsi = $provinsi ? $provinsi->nama : '';
                            
                            $displayWilayah = $kodeKabupaten;
                            if ($namaKabupaten) $displayWilayah .= ' - ' . $namaKabupaten;
                            if ($namaProvinsi) $displayWilayah .= ', ' . $namaProvinsi;
                        }
                        
                        $companyName = $stakeholder->company_name ?? ($customer->company_name ?? $customer->customer_name ?? '-');
                        $picName = $stakeholder->pic_name ?? ($customer->customer_name ?? '-');
                        $customerType = $stakeholder->customer_type ?? ($customer->customerType->name ?? '-');
                        $partnerName = $stakeholder->partner_name ?? ($customer->partner->nama_perusahaan ?? '-');
                        $sbuName = $stakeholder->sbu_name ?? ($customer->sbuKoordinator->nama_sbu ?? '-');
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-3 py-2 text-[11px] text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-3 py-2">
                            <span class="text-[11px] font-medium text-gray-800">{{ $companyName }}</span>
                            @if(!empty($stakeholder->cust_id))
                                <input type="hidden" name="stakeholders[{{ $index + 1 }}][cust_id]" value="{{ $stakeholder->cust_id }}">
                            @endif
                        </td>
                        <td class="px-3 py-2 text-[11px] text-gray-600">{{ $picName }}</td>
                        <td class="px-3 py-2">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-medium bg-gray-100 text-gray-600">
                                {{ $customerType }}
                            </span>
                        </td>
                        <td class="px-3 py-2 text-[11px] text-gray-600">{{ $partnerName }}</td>
                        <td class="px-3 py-2 text-[11px] text-gray-600">{{ $sbuName }}</td>
                        <td class="px-3 py-2 text-[11px] text-gray-500">{{ $displayWilayah }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-6">
            <div class="w-10 h-10 mx-auto mb-2 rounded-full bg-gray-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <p class="text-[11px] text-gray-500">Tidak ada data stakeholder</p>
        </div>
        @endif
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
            <h3 class="form-section-title">Pipeline Documents</h3>
            <p class="form-section-subtitle">Dokumen-dokumen terkait pipeline</p>
            <p class="text-xs text-gray-500 mt-1">Format: PDF, JPG, PNG, DOC, DOCX, XLS, XLSX (Max: 2MB)</p>
        </div>
    </div>
    
    {{-- Form Upload Dokumen Baru --}}
    <!-- <div class="mb-6">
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
                <button type="button" class="btn-add-item w-full" onclick="addDocument()">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Dokumen
                </button>
            </div>
        </div>
    </div>
     -->
    {{-- Daftar Semua Dokumen --}}
    <div class="overflow-x-auto">
        <h4 class="text-sm font-semibold text-gray-700 mb-3">Daftar Dokumen</h4>
        <table class="items-table w-full">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="25%">Tipe Dokumen</th>
                    <th width="40%">Nama File</th>
                    <th width="20%">Catatan</th>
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
                    <td>
                         <span class="text-sm">{{ $doc->catatan }}</span>
                    </td>
                   <td class="text-center">
    <div class="flex items-center justify-center gap-2">
        {{-- Tombol Lihat/Download --}}
        <a href="{{ Storage::url($doc->upload_document) }}" 
           target="_blank"
           class="text-blue-600 hover:text-blue-800 p-1"
           title="Lihat Dokumen">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
        </a>
        
        {{-- Tombol Hapus --}}
        <button type="button" onclick="removeExistingDocument({{ $doc->pipeline_doc_id }})" 
                class="text-red-600 hover:text-red-800 p-1"
                title="Hapus Dokumen">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </button>
    </div>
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
                    <th width="15%">Customer</th>
                    <th width="10%">Tanggal</th>
                    <th width="12%">Type Visit</th>
                    <th width="15%">Subject</th>
                    <th width="18%">Result</th>
                    <th width="8%">Stage</th>
                    <th width="7%">PF%</th>
                    <th width="10%">User</th>
                    <th width="5%">Aksi</th>
                 </thead>
            <tbody id="activities-body">
                @foreach($pipeline->activities as $index => $activity)
                <tr id="activity-row-{{ $activity->id }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <span class="text-sm text-gray-800">{{ $activity->customer->company_name ?? $activity->customer->customer_name ?? '-' }}</span>
                        <input type="hidden" name="activities[{{ $activity->id }}][cust_id]" value="{{ $activity->cust_id ?? '' }}">
                    </td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($activity->tanggal_activity)->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-primary">{{ $activity->visitType->nama_visit ?? '-' }}</span>
                    </td>
                    <td class="font-medium">{{ $activity->subject }}</td>
                    <td class="text-sm text-gray-600">{{ $activity->result ?: '-' }}</td>
                    <td class="text-center">
                        @if($activity->stage)
                            @php
                                $stageClass = '';
                                $stageDisplay = '';
                                switch($activity->stage) {
                                    case 'op':
                                        $stageClass = 'badge-primary';
                                        $stageDisplay = 'OP';
                                        break;
                                    case 'win':
                                        $stageClass = 'badge-success';
                                        $stageDisplay = 'WIN';
                                        break;
                                    case 'lose':
                                        $stageClass = 'badge-danger';
                                        $stageDisplay = 'LOSE';
                                        break;
                                    default:
                                        $stageClass = 'badge-default';
                                        $stageDisplay = $activity->stage;
                                }
                            @endphp
                            <span class="badge {{ $stageClass }}">{{ $stageDisplay }}</span>
                        @else
                            -
                        @endif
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

            {{-- Catatan --}}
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
                
                <textarea name="catatan" class="form-textarea">{{ old('catatan', $pipeline->catatan) }}</textarea>
            </div>

            {{-- Submit Button --}}
            <div class="flex justify-end gap-2 mt-6">
    <button type="button" 
            onclick="updateCodeAndActivitiesOnly()" 
            class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700">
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
    <select id="activity_cust_id" class="form-select" required>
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
                    <select id="activity_stage" class="form-select">
                        <option value="">-- Pilih Stage --</option>
                        <option value="op">OP</option>
                        <option value="win">Win</option>
                        <option value="lose">Lose</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">PF%</label>
                    <input type="number" id="activity_pf" class="form-control" placeholder="Progress %" min="0" max="100" step="1">
                </div>
            </div>
            
            <div class="mb-4">
    <label class="form-label">User</label>
    <input type="text" id="activity_user" class="form-control bg-gray-100" 
           value="{{ Auth::user()->name }}" 
           readonly
           style="cursor: not-allowed;">
</div>
        </div>
        
        <div class="so-modal-footer" style="display: flex; justify-content: flex-end; gap: 12px; padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc;">
            <button type="button" 
                    onclick="closeActivityModal()" 
                    style="padding: 8px 20px; background: white; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 13px; font-weight: 500; color: #64748b; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;"
                    onmouseover="this.style.background='#f1f5f9'; this.style.borderColor='#94a3b8'"
                    onmouseout="this.style.background='white'; this.style.borderColor='#e2e8f0'">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
                Batal
            </button>
            
            <button type="button" 
                    onclick="saveActivity()" 
                    style="padding: 8px 24px; background: #2563eb; border: none; border-radius: 10px; font-size: 13px; font-weight: 600; color: white; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.05);"
                    onmouseover="this.style.background='#1d4ed8'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.1)'"
                    onmouseout="this.style.background='#2563eb'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.05)'">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 6L9 17l-5-5"/>
                </svg>
                Simpan
            </button>
        </div>
    </div>
</div>

    <script>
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

        // Stakeholder Functions
        function addStakeholder() {
            const select = document.getElementById('stakeholder_select');
            const option = select.options[select.selectedIndex];
            
            if (!option.value) return alert('Pilih stakeholder!');
            
            if (stakeholderList.includes(option.value)) {
                return alert('Stakeholder sudah ada!');
            }
            
            stakeholderList.push(option.value);
            stakeholderCounter++;
            
            const tbody = document.getElementById('stakeholders-body');
            const row = document.createElement('tr');
            row.id = `stakeholder-row-${stakeholderCounter}`;
            row.dataset.custId = option.value;
            row.innerHTML = `
                <td>${stakeholderCounter}</td>
                <td>${option.dataset.nama || ''}</td>
                <td>${option.text.split('(')[0].trim()}</td>
                <td>
                    <span class="badge badge-default">${option.dataset.kategori || 'Umum'}</span>
                </td>
                <td>
                    <input type="hidden" name="stakeholders[${stakeholderCounter}][cust_id]" value="${option.value}">
                    <button type="button" class="btn-remove-item" onclick="removeStakeholder(${stakeholderCounter}, '${option.value}')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </td>
            `;
            tbody.appendChild(row);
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
    
    if (!typeSelect.value) {
        alert('Pilih jenis dokumen terlebih dahulu!');
        return;
    }
    
    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Pilih file terlebih dahulu!');
        return;
    }
    
    const file = fileInput.files[0];
    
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
        fileSize: file.size
    };
    
    newDocuments.push(newDoc);
    
    // Render dokumen baru
    renderNewDocuments();
    
    // Reset input
    typeSelect.selectedIndex = 0;
    fileInput.value = '';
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
        const fileSize = (doc.fileSize / 1024).toFixed(2) + ' KB';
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
                <td>
                    <span class="badge" style="background: #fef9c3; color: #854d0e;">
                        Baru
                    </span>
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

// ============ LOAD CUSTOMER BERDASARKAN ROLE ============
function loadCustomersForActivity() {
    const customerSelect = document.getElementById('activity_cust_id');
    if (!customerSelect) return;
    
    const userRole = '{{ auth()->user()->role }}';
    const isAdminPusat = (userRole === 'admin_pusat');
    
    customerSelect.innerHTML = '<option value="">Loading...</option>';
    
    let url = '';
    if (isAdminPusat) {
        const slug = '{{ $pipeline->slug }}';
        url = `/admin/ajax/customers-by-pipeline/${slug}`;
    } else {
        url = '/get-customers-by-user';
    }
    
    fetch(url)
        .then(res => res.json())
        .then(data => {
            customerSelect.innerHTML = '<option value="">-- Pilih Customer --</option>';
            data.forEach(customer => {
                const name = customer.company_name || customer.customer_name;
                customerSelect.innerHTML += `<option value="${customer.id}">${name}</option>`;
            });
        })
        .catch(err => {
            console.error('Error:', err);
            customerSelect.innerHTML = '<option value="">Gagal load customer</option>';
        });
}

// Load existing activities ke dalam array
@foreach($pipeline->activities as $activity)
activityList.push({
    id: {{ $activity->id }},
    tanggal: '{{ $activity->tanggal_activity }}',
    type_visit_id: {{ $activity->type_visit }},
    type_visit_name: '{{ $activity->visitType->name ?? '' }}',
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
    
    // Load customers berdasarkan role
    loadCustomersForActivity();
    
    // Buka modal
    document.getElementById('activity-modal').classList.add('is-open');
}

function closeActivityModal() {
    document.getElementById('activity-modal').classList.remove('is-open');
}

function saveActivity() {
    const custId = document.getElementById('activity_cust_id').value;
    const custName = document.getElementById('activity_cust_id').options[document.getElementById('activity_cust_id').selectedIndex]?.text;
    const tanggal = document.getElementById('activity_tanggal').value;
    const typeVisitSelect = document.getElementById('activity_type_visit');
    const typeVisitId = typeVisitSelect.value;
    const typeVisitName = typeVisitSelect.options[typeVisitSelect.selectedIndex]?.text;
    const subject = document.getElementById('activity_subject').value.trim();
    const result = document.getElementById('activity_result').value.trim();
    const stage = document.getElementById('activity_stage').value;
    const pf = document.getElementById('activity_pf').value;
    const user = document.getElementById('activity_user').value; // Ambil dari input readonly
    
    // Validasi
    if (!custId) { alert('Pilih customer terlebih dahulu!'); return; }
    if (!tanggal) { alert('Pilih tanggal terlebih dahulu!'); return; }
    if (!typeVisitId) { alert('Pilih type visit terlebih dahulu!'); return; }
    if (!subject) { alert('Isi subject terlebih dahulu!'); return; }
    
    activityCounter++;
    const activityId = 'new_' + Date.now();
    
    const activityData = {
        id: activityId,
        cust_id: custId,
        customer_name: custName,
        tanggal: tanggal,
        type_visit_id: typeVisitId,
        type_visit_name: typeVisitName,
        subject: subject,
        result: result,
        stage: stage,
        pf: pf,
        user: user, // Langsung pakai dari input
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
                <td class="text-sm text-gray-800">${escapeHtml(activity.customer_name || '-')}</td>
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
                        <input type="hidden" name="activities[${activity.id}][cust_id]" value="${activity.cust_id}">
                        <input type="hidden" name="activities[${activity.id}][tanggal]" value="${activity.tanggal}">
                        <input type="hidden" name="activities[${activity.id}][type_visit_id]" value="${activity.type_visit_id}">
                        <input type="hidden" name="activities[${activity.id}][subject]" value="${escapeHtml(activity.subject)}">
                        <input type="hidden" name="activities[${activity.id}][result]" value="${escapeHtml(activity.result)}">
                        <input type="hidden" name="activities[${activity.id}][stage]" value="${activity.stage}">
                        <input type="hidden" name="activities[${activity.id}][pf]" value="${activity.pf}">
                        <input type="hidden" name="activities[${activity.id}][user]" value="${escapeHtml(activity.user)}">
                    ` : `
                        <input type="hidden" name="new_activities[${activity.id}][cust_id]" value="${activity.cust_id}">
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
function updateCodeAndActivitiesOnly() {
    const slug = '{{ $pipeline->slug }}';
    
    // Ambil pipeline_code
    let pipelineCode = document.getElementById('pipeline_code_input')?.value;
    
    const activities = [];
    const newActivities = [];
    
    // Loop semua row di tabel activities
    document.querySelectorAll('#activities-body tr').forEach((row, index) => {
        const hiddenInputs = row.querySelectorAll('input[type="hidden"]');
        
        let activityData = {};
        
        hiddenInputs.forEach(input => {
            const name = input.name;
            if (name) {
                if (name.includes('[id]')) activityData.id = input.value;
                if (name.includes('[cust_id]')) activityData.cust_id = input.value;
                if (name.includes('[tanggal]')) activityData.tanggal = input.value;
                if (name.includes('[type_visit_id]')) activityData.type_visit_id = input.value;
                if (name.includes('[subject]')) activityData.subject = input.value;
                if (name.includes('[result]')) activityData.result = input.value;
                if (name.includes('[stage]')) activityData.stage = input.value;
                if (name.includes('[pf]')) activityData.pf = input.value;
                if (name.includes('[user]')) activityData.user = input.value;
            }
        });
        
        if (activityData.id && !isNaN(parseInt(activityData.id))) {
            activities.push(activityData);
        } else if (activityData.cust_id && activityData.tanggal) {
            newActivities.push(activityData);
        }
    });
    
    console.log('Activities found:', activities.length);
    console.log('New activities found:', newActivities.length);
    
    // ✅ PERUBAHAN: Hanya cek pipeline_code, tidak wajib ada activity
    if (!pipelineCode) {
        alert('Pipeline code tidak ditemukan!');
        return;
    }
    
    // ✅ PERUBAHAN: Jika tidak ada activity, tetap lanjut (hanya update pipeline_code)
    if (activities.length === 0 && newActivities.length === 0) {
        if (!confirm('Tidak ada perubahan pada activities. Update pipeline code saja?')) {
            return;
        }
    } else {
        if (!confirm('Update pipeline code dan activities?')) {
            return;
        }
    }
    
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<svg class="animate-spin w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>Mengupdate...';
    btn.disabled = true;
    
    fetch(`/pipeline/${slug}/update-code-activities`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            pipeline_code: pipelineCode,
            activities: activities,
            new_activities: newActivities
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ ' + data.message);
            location.reload();
        } else {
            alert('❌ Gagal: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ Terjadi kesalahan: ' + error.message);
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}
    </script>
</x-app-layout>