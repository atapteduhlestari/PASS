{{-- resources/views/penawaran/_form.blade.php --}}
<style>
/* Custom Dropdown Styles */
.custom-dropdown {
    position: relative;
    width: 100%;
}

.dropdown-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    background: white;
    cursor: pointer;
    transition: all 0.2s;
}

.dropdown-header:hover {
    border-color: #3b82f6;
}

.dropdown-selected {
    color: #1e293b;
    font-size: 14px;
}

.dropdown-selected.placeholder {
    color: #94a3b8;
}

.dropdown-icon {
    width: 20px;
    height: 20px;
    transition: transform 0.2s;
}

.custom-dropdown.open .dropdown-icon {
    transform: rotate(180deg);
}

.dropdown-list {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    margin-top: 4px;
    background: white;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    z-index: 50;
    max-height: 300px;
    overflow: hidden;
}

.custom-dropdown.open .dropdown-list {
    display: block;
}

.dropdown-search {
    padding: 8px;
    border-bottom: 1px solid #e2e8f0;
}

.dropdown-search .search-input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 13px;
    outline: none;
}

.dropdown-search .search-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59,130,246,0.1);
}

.dropdown-items {
    max-height: 240px;
    overflow-y: auto;
}

.dropdown-item {
    padding: 10px 14px;
    cursor: pointer;
    transition: background 0.15s;
    border-bottom: 1px solid #f1f5f9;
}

.dropdown-item:hover {
    background: #f8fafc;
}

.dropdown-item.selected {
    background: #eff6ff;
    border-left: 3px solid #3b82f6;
}

.customer-name {
    font-size: 14px;
    font-weight: 500;
    color: #1e293b;
}

.customer-sub {
    font-size: 11px;
    color: #94a3b8;
    margin-top: 2px;
}

/* Menutup dropdown saat klik di luar */
.dropdown-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 40;
    display: none;
}

.custom-dropdown.open ~ .dropdown-overlay {
    display: block;
}
</style>
<style>
    /* ===== FORM STYLES ===== */
    .so-section {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }
    .so-section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .so-section-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .so-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
    }
    .so-section-subtitle {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 1px;
    }

    /* Input styles */
    .so-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 5px;
        letter-spacing: 0.2px;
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
        transition: border-color 0.15s, box-shadow 0.15s;
        outline: none;
    }
    .so-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .so-input.readonly, .so-input[readonly] {
        background: #f8fafc;
        color: #64748b;
        cursor: default;
        text-overflow: ellipsis;
        overflow: hidden;
        white-space: nowrap;
    }
    .so-textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1e293b;
        background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
        outline: none;
        resize: vertical;
        min-height: 80px;
    }
    .so-textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .so-select {
        width: 100%;
        height: 38px;
        padding: 0 32px 0 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1e293b;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 10px center / 16px 16px;
        appearance: none;
        -webkit-appearance: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        outline: none;
        cursor: pointer;
    }
    .so-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .so-input-hint {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
    }
    .req { color: #ef4444; }

    /* ===== SUMMARY PANEL ===== */
    .summary-panel {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        border-radius: 14px;
        padding: 20px 24px;
        color: #fff;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        font-size: 13px;
        border-bottom: 1px solid rgba(255,255,255,0.12);
    }
    .summary-row:last-child { border-bottom: none; }
    .summary-row.total-row {
        font-size: 16px;
        font-weight: 700;
        padding-top: 10px;
        margin-top: 4px;
        border-top: 1.5px solid rgba(255,255,255,0.3);
        border-bottom: none;
    }
    .summary-label { opacity: 0.85; }
    .summary-value { font-weight: 600; }

    /* ===== ITEM ROWS ===== */
    .item-row {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        position: relative;
        transition: border-color 0.15s;
    }
    .item-row:hover { border-color: #cbd5e1; }
    .item-number {
        position: absolute;
        top: -10px;
        left: 14px;
        background: #3b82f6;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        letter-spacing: 0.3px;
    }
    .item-remove {
        width: 32px;
        height: 38px;
        border-radius: 8px;
        background: #fee2e2;
        color: #dc2626;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s;
    }
    .item-remove:hover {
        background: #fecaca;
    }

    .jumlah-display {
        background: #eff6ff;
        border-color: #bfdbfe !important;
        color: #1d4ed8;
        font-weight: 700;
    }

    /* Style untuk item detail (hasil generate) */
    .item-row.detail-item .item-number {
        background: #10b981;
    }
    .item-row.detail-item .product-display {
        background: #f0fdf4 !important;
    }

    /* ===== FILE INPUT ===== */
    .so-file-input {
        width: 100%;
        padding: 8px 12px;
        border: 1.5px dashed #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        color: #64748b;
        background: #f8fafc;
        cursor: pointer;
        transition: border-color 0.15s;
    }
    .so-file-input:hover { border-color: #93c5fd; background: #eff6ff; }

    /* ===== STATUS BADGE ===== */
    .status-badge-on_process   { background: #fef9c3; color: #854d0e; border: 1.5px solid #fde68a; }
    .status-badge-pembayaran   { background: #dbeafe; color: #1e40af; border: 1.5px solid #bfdbfe; }
    .status-badge-barang_terkirim { background: #ede9fe; color: #5b21b6; border: 1.5px solid #ddd6fe; }
    .status-badge-selesai      { background: #dcfce7; color: #14532d; border: 1.5px solid #bbf7d0; }
    .status-badge-batal        { background: #fee2e2; color: #7f1d1d; border: 1.5px solid #fecaca; }

    /* ===== MODAL ===== */
    .so-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(2px);
        z-index: 1000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .so-modal-overlay.is-open { display: flex; }
    .so-modal-box {
        background: #fff;
        border-radius: 16px;
        width: 100%;
        max-width: 720px;
        max-height: 85vh;
        display: flex;
        flex-direction: column;
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }
    .so-modal-header {
        padding: 18px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }
    .so-modal-body {
        overflow-y: auto;
        flex: 1;
    }
    .so-modal-footer {
        padding: 14px 20px;
        border-top: 1px solid #f1f5f9;
        flex-shrink: 0;
    }
    .modal-product-row {
        display: grid;
        grid-template-columns: 90px 1fr 100px 60px 110px 80px;
        gap: 8px;
        align-items: center;
        padding: 10px 16px;
        border-bottom: 1px solid #f8fafc;
        transition: background 0.1s;
        cursor: pointer;
    }
    .modal-product-row:hover { background: #f0f9ff; }
    .modal-product-row:last-child { border-bottom: none; }
    .modal-product-header {
        display: grid;
        grid-template-columns: 90px 1fr 100px 60px 110px 80px;
        gap: 8px;
        padding: 8px 16px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        position: sticky;
        top: 0;
    }

    /* Error input highlight */
    .so-input.is-invalid,
    .so-select.is-invalid {
        border-color: #ef4444;
    }
    .invalid-feedback {
        font-size: 11px;
        color: #ef4444;
        margin-top: 3px;
    }

    /* Modal Generate */
    .generate-item-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 6px;
    }
    .generate-item-row:hover {
        background: #f8fafc;
    }
    .generate-item-info {
        flex: 1;
    }
    .generate-item-kode {
        font-size: 11px;
        color: #64748b;
    }
    .generate-item-price {
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
    }
    .generate-item-row.opacity-50 {
        opacity: 0.6;
        background-color: #f3f4f6;
    }
    .generate-item-row input:disabled {
        cursor: not-allowed;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
{{-- ===== IDENTITAS PENAWARAN ===== --}}
<div class="so-section">
    <div class="so-section-header">
        <div class="so-section-icon" style="background: #e0f2fe; color: #0369a1;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
        </div>
        <div>
            <h3 class="so-section-title">Identitas Penawaran</h3>
            <p class="so-section-subtitle">Nomor, tanggal, dan informasi dasar penawaran</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Tanggal Penawaran --}}
        <div>
            <label class="so-label">
                Tanggal Penawaran <span class="req">*</span>
            </label>
            <input type="date"
                   name="tanggal_penawaran"
                   value="{{ old('tanggal_penawaran', date('Y-m-d')) }}"
                   class="so-input"
                   required>
        </div>

        {{-- Tipe Penawaran --}}
        <div>
            <label class="so-label">
                Tipe Penawaran
            </label>
            <select name="tipe" id="tipe" class="so-select" onchange="updateNoPenawaran()">
                <option value="">-- Pilih --</option>
                <option value="Q1" {{ old('tipe') == 'Q1' ? 'selected' : '' }}>Q1</option>
                <option value="Q2" {{ old('tipe') == 'Q2' ? 'selected' : '' }}>Q2</option>
                <option value="Q3" {{ old('tipe') == 'Q3' ? 'selected' : '' }}>Q3</option>
            </select>
        </div>

        {{-- Revisi Penawaran --}}
        <div>
            <label class="so-label">
                Revisi
            </label>
            <input type="text" 
                   name="revisi" 
                   id="revisi" 
                   value="{{ old('revisi', '-') }}"
                   class="so-input"
                   placeholder="Contoh: Revisi 1">
        </div>

        {{-- No Penawaran --}}
        <div>
            <label class="so-label">
                No Penawaran <span class="req">*</span>
            </label>
            <input type="text"
                   name="no_penawaran"
                   id="no_penawaran"
                   value="{{ old('no_penawaran', $noPenawaran ?? '-') }}"
                   class="so-input readonly"
                   readonly
                   required>
        </div>

        {{-- Kode Wilayah --}}
        <div>
            <label class="so-label">
                Kode Wilayah <span class="req">*</span>
            </label>
            <input type="text"
                   id="kode_wilayah"
                   value="{{ old('kode_wilayah', $kodePartner ?? '') }} - {{ old('nama_wilayah', $namaWilayah ?? '') }}"
                   class="so-input readonly"
                   readonly
                   required>
            <input type="hidden" 
                   name="kode_wilayah" 
                   id="user_create_hidden"
                   value="{{ old('kode_wilayah', $kodePartner ?? '') }}">
        </div>

        <!-- {{-- Terdeteksi (opsional) --}}
        <div class="flex items-center mt-6">
            <input type="checkbox" 
                   name="terdeteksi" 
                   id="terdeteksi" 
                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                   {{ old('terdeteksi') ? 'checked' : '' }}>
            <label for="terdeteksi" class="ml-2 block text-sm text-gray-700">
                Terdeteksi: Banten - Cilegon
            </label>
        </div> -->
    </div>
</div>

{{-- ===== BAGIAN UNTUK ADMIN (SBU & PARTNER) ===== --}}
@if(auth()->user()->isAdmin() && isset($sbuKoordinator) && isset($partners))
<div class="so-section">
    <div class="so-section-header">
        <div class="so-section-icon" style="background: #dbeafe; color: #1e40af;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
        </div>
        <div>
            <h3 class="so-section-title">Pilih SBU & Partner</h3>
            <p class="so-section-subtitle">Informasi SBU Koordinator dan Partner</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Pilih SBU Koordinator --}}
        <div>
            <label class="so-label">
                SBU Koordinator <span class="req">*</span>
            </label>
            <select name="sbu_koordinator_id" 
                    id="sbu_koordinator_select"
                    class="so-select"
                    required>
                <option value="">-- Pilih SBU Koordinator --</option>
                @foreach($sbuKoordinator as $sbu)
                    <option value="{{ $sbu->id }}" 
                            {{ old('sbu_koordinator_id') == $sbu->id ? 'selected' : '' }}>
                        {{ $sbu->nama_sbu }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Pilih Partner --}}
        <div>
            <label class="so-label">
                Partner <span class="req">*</span>
            </label>
            <select name="partner_id" 
                    id="partner_select"
                    class="so-select"
                    required>
                <option value="">-- Pilih SBU Koordinator Terlebih Dahulu --</option>
            </select>
        </div>
    </div>
</div>
@endif

<input type="hidden" name="partner_relasi" id="partner_relasi" value="{{ $user->partner_id ?? '' }}">

{{-- ===== IDENTITAS PROYEK ===== --}}
<div class="so-section">
    <div class="so-section-header">
        <div class="so-section-icon" style="background: #dcfce7; color: #166534;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
        </div>
        <div>
            <h3 class="so-section-title">Informasi Proyek</h3>
            <p class="so-section-subtitle">Informasi proyek terkait penawaran</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        {{-- No Proyek --}}
        <div>
    <label class="so-label">
        No Proyek <span class="req">*</span>
    </label>
    <select name="no_proyek" 
            id="no_proyek"
            class="so-select"
            required>
        <option value="">-- Pilih No Proyek --</option>
        @foreach($pipelines as $pipelineItem)
            <option value="{{ $pipelineItem->pipeline_code }}" 
                    data-nama="{{ $pipelineItem->pipeline_name }}"
                    data-info="{{ $pipelineItem->projectreg_type }}"
                    {{ (old('no_proyek') ?? $pipeline->pipeline_code ?? '') == $pipelineItem->pipeline_code ? 'selected' : '' }}>
                {{ $pipelineItem->pipeline_code }} - {{ $pipelineItem->pipeline_name }}
            </option>
        @endforeach
    </select>
</div>  

        {{-- Nama Proyek --}}
        <div>
            <label class="so-label">
                Nama Proyek <span class="req">*</span>
            </label>
            <input type="text"
                   name="nama_proyek"
                   id="nama_proyek"
                   value="{{ old('nama_proyek') }}"
                   class="so-input readonly"
                   readonly
                  >
        </div>

       <div>
    <label class="so-label">
        Info Proyek
    </label>
    <input name="info_proyek"
           id="info_proyek"
           value="{{ ($pipeline->projectreg_type ?? '') == 'O' ? 'Other' : (($pipeline->projectreg_type ?? '') == 'B' ? 'BCI' : ($pipeline->projectreg_type ?? '')) }}"
           class="so-input readonly"
           readonly>
</div>
        {{-- Perihal Penawaran (full width) --}}
        <div class="md:col-span-2 lg:col-span-3">
            <label class="so-label">
                Perihal <span class="req">*</span>
            </label>
            <textarea name="perihal"
                      rows="2"
                      class="so-textarea"
                     >{{ old('perihal') }}</textarea>
        </div>
    </div>
</div>

{{-- ===== INFORMASI CUSTOMER ===== --}}
<div class="so-section">
    <div class="so-section-header">
        <div class="so-section-icon" style="background: #fef9c3; color: #854d0e;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
        </div>
        <div>
            <h3 class="so-section-title">Informasi Customer</h3>
            <p class="so-section-subtitle">Data customer yang dituju</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        {{-- Kepada (Customer) dengan Custom Dropdown --}}
        <div class="md:col-span-2 lg:col-span-3">
            <label class="so-label">
                Kepada <span class="req">*</span>
            </label>
            
            {{-- Custom Dropdown --}}
            <div class="custom-dropdown" id="customerDropdown">
                <div class="dropdown-header" onclick="toggleDropdown()">
                    <span class="dropdown-selected" id="selectedCustomer">-- Pilih Customer --</span>
                    <svg class="dropdown-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
                <div class="dropdown-list" id="dropdownList">
                    <div class="dropdown-search">
                        <input type="text" 
                               id="searchCustomer" 
                               placeholder="Cari customer..." 
                               class="search-input"
                               onkeyup="filterCustomers()">
                    </div>
                    <div class="dropdown-items" id="dropdownItems">
                        @foreach($customers ?? [] as $customer)
                            <div class="dropdown-item" 
                                 data-id="{{ $customer->id }}"
                                 data-up="{{ $customer->customer_name }}"
                                 data-nohp="{{ $customer->phone }}"
                                 data-alamat="{{ $customer->address }}"
                                 onclick="selectCustomer(this)">
                                <div class="customer-name">{{ $customer->company_name ?? $customer->customer_name }}</div>
                                @if($customer->company_name)
                                    <div class="customer-sub">{{ $customer->customer_name }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            {{-- Hidden input untuk value --}}
            <input type="hidden" name="kepada" id="customer_id" value="{{ old('kepada') }}">
        </div>

        {{-- UP --}}
        <div>
            <label class="so-label">
                UP <span class="req">*</span>
            </label>
            <input type="text"
                   name="up"
                   id="up_field"
                   value="{{ old('up') }}"
                   class="so-input"
                   required>
        </div>

        {{-- Nomor HP --}}
        <div>
            <label class="so-label">
                Nomor HP <span class="req">*</span>
            </label>
            <input type="text"
                   name="nomor_hp"
                   id="nomor_hp_field"
                   value="{{ old('nomor_hp') }}"
                   class="so-input"
                   required>
        </div>

        {{-- NPWP --}}
        <div>
            <label class="so-label">
                NPWP
            </label>
            <input type="text"
                   name="npwp"
                   id="npwp_field"
                   value="{{ old('npwp') }}"
                   class="so-input"
                   placeholder="Contoh: 01.234.567.8-123.000">
        </div>

        {{-- Alamat --}}
        <div class="md:col-span-2 lg:col-span-3">
            <label class="so-label">
                Alamat <span class="req">*</span>
            </label>
            <textarea name="alamat"
                      id="alamat_field"
                      rows="2"
                      class="so-textarea"
                      required>{{ old('alamat') }}</textarea>
        </div>
    </div>
</div>
{{-- ===== DETAIL PRODUK ===== --}}
<div class="so-section">
    <div class="so-section-header">
        <div class="so-section-icon" style="background: #f1f5f9; color: #334155;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
        </div>
        <div>
            <h3 class="so-section-title">Detail Produk</h3>
            <p class="so-section-subtitle">Daftar produk yang ditawarkan</p>
        </div>
        <div class="ml-auto">
            <button type="button" 
                    onclick="openModal()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Pilih Produk
            </button>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200" id="produk-table">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Produk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Barang</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe Produk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Price List</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="produk-body">
                <tr class="produk-row">
                    <td class="px-4 py-2">
                        <input type="text" 
                               name="kode_produk[]" 
                               class="kode-produk w-24 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                               readonly
                               placeholder="Kode">
                        <input type="hidden" name="produk_id[]" class="produk-id">
                         {{-- TAMBAHKAN DI SINI: Hidden Input untuk Harga Pokok --}}
                        <input type="hidden" 
                               name="harga_pokok_produk[]" 
                               class="harga-pokok-hidden" 
                               value="0">
                    </td>
                    
                    <td class="px-4 py-2">
                        <input type="text" 
                               name="produk_nama[]" 
                               class="produk-nama w-40 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                               readonly
                               placeholder="Nama produk">
                    </td>
                    <td class="px-4 py-2">
                        <input type="text" 
                               name="kategori[]" 
                               class="kategori w-24 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                               readonly
                               placeholder="Kategori">
                    </td>
                    <td class="px-4 py-2">
                        <input type="text" 
                               name="tipe_produk[]" 
                               class="tipe-produk w-24 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                               readonly
                               placeholder="Tipe">
                    </td>
                    <td class="px-4 py-2">
                        <input type="text" 
                               name="unit_produk[]" 
                               class="unit-produk w-20 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                               readonly
                               placeholder="Satuan">
                    </td>
                    <td class="px-4 py-2">
                        <input type="text" 
                               name="harga_price_list_display[]" 
                               class="harga-price-list-display w-32 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                               readonly>
                        <input type="hidden" name="harga_price_list[]" class="harga-price-list-hidden">
                    </td>
                    <td class="px-4 py-2">
                        <input type="number" 
                               name="qty[]" 
                               class="qty-input w-20 px-2 py-1 border border-gray-300 rounded text-sm" 
                               min="1" 
                               value="1" 
                               required>
                    </td>
                    <td class="px-4 py-2">
                        <div class="flex space-x-1">
                            <input type="number" 
                                   name="diskon_persen_produk[]" 
                                   class="diskon-persen-produk w-16 px-2 py-1 border border-gray-300 rounded text-sm" 
                                   min="0" 
                                   max="100"
                                   step="0.01"  
                                   value="0"
                                   placeholder="%">
                            <span class="text-sm text-gray-500 self-center">/</span>
                            <input type="text" 
                                   name="diskon_rupiah_produk_display[]" 
                                   class="diskon-rupiah-produk-display w-24 px-2 py-1 border border-gray-300 rounded text-sm" 
                                   value="Rp 0"
                                   placeholder="Rp"
                                   oninput="formatInputRupiah(this)"
                                   onkeyup="formatInputRupiah(this)">
                            <input type="hidden" name="diskon_rupiah_produk[]" class="diskon-rupiah-produk-hidden">
                        </div>
                    </td>
                     <input type="hidden" name="harga_setelah_diskon_per_unit[]" class="harga-setelah-diskon-per-unit-hidden">
                    <td class="px-4 py-2">
                        <input type="text" 
                               name="total_display[]" 
                               class="total-display w-32 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                               readonly>
                        <input type="hidden" name="total[]" class="total-hidden">
                    </td>
                    <td class="px-4 py-2">
                        <div class="flex space-x-2">
                            <button type="button" class="remove-row text-red-600 hover:text-red-800" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                            <button type="button" 
                                class="btnAksesoris inline-flex items-center gap-2 text-xs px-3 py-1.5 bg-purple-100 text-purple-700 hover:bg-purple-200 hover:text-purple-800 rounded-md text-sm font-medium transition-colors duration-200"
                                style="display: none;"
                                title="Generate aksesoris & jasa untuk produk ini">
                                <span>Generate Aksesoris</span>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
            <tbody id="aksesoriesContainer"></tbody>
            <tfoot class="bg-gray-50">
                <tr>
                    <td colspan="10" class="px-4 py-3">
                        <button type="button" 
                                id="tambah-produk" 
                                class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded hidden">
                            + Tambah Baris Produk
                        </button>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

{{-- ===== INFORMASI KEUANGAN ===== --}}
<div class="so-section">
    <div class="so-section-header">
        <div class="so-section-icon" style="background: #e0f2fe; color: #0369a1;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <div>
            <h3 class="so-section-title">Informasi Nilai Penawaran</h3>
            <p class="so-section-subtitle">Detail Total Harga</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Sub Total --}}
        <div>
            <label class="so-label">Sub Total</label>
            <div class="relative">
                <input type="text"
                       name="sub_total_display"
                       value="{{ old('sub_total') ? 'Rp ' . number_format(old('sub_total'), 0, ',', '.') : 'Rp 0' }}"
                       class="so-input readonly jumlah-display"
                       id="sub_total_display"
                       readonly>
                <input type="hidden" name="sub_total" id="sub_total" value="{{ old('sub_total', 0) }}">
            </div>
        </div>

        {{-- Diskon --}}
        <div>
            <label class="so-label">Diskon</label>
            <div class="relative">
                <input type="text"
                       name="diskon_display"
                       value="{{ old('diskon', 0) ? 'Rp ' . number_format(old('diskon', 0), 0, ',', '.') : 'Rp 0' }}"
                       class="so-input"
                       id="diskon_display"
                       oninput="formatInputRupiah(this)"
                       onkeyup="formatInputRupiah(this)">
                <input type="hidden" name="diskon" id="diskon" value="{{ old('diskon', 0) }}">
            </div>
        </div>

        {{-- Harga Setelah Diskon --}}
        <div>
            <label class="so-label">Harga Setelah Diskon</label>
            <div class="relative">
                <input type="text"
                       name="harga_setelah_diskon_display"
                       value="{{ old('harga_setelah_diskon') ? 'Rp ' . number_format(old('harga_setelah_diskon'), 0, ',', '.') : 'Rp 0' }}"
                       class="so-input readonly jumlah-display"
                       id="harga_setelah_diskon_display"
                       readonly>
                <input type="hidden" name="harga_setelah_diskon" id="harga_setelah_diskon" value="{{ old('harga_setelah_diskon', 0) }}">
            </div>
        </div>

        {{-- PPN --}}
        <div>
            <label class="so-label">PPN (11%)</label>
            <div class="relative">
                <input type="text"
                       name="ppn_display"
                       value="{{ old('ppn') ? 'Rp ' . number_format(old('ppn'), 0, ',', '.') : 'Rp 0' }}"
                       class="so-input readonly jumlah-display"
                       id="ppn_display"
                       readonly>
                <input type="hidden" name="ppn" id="ppn" value="{{ old('ppn', 0) }}">
            </div>
        </div>

        {{-- Total Harga (full width) --}}
        <div class="md:col-span-2 lg:col-span-4">
            <label class="so-label">Total Harga</label>
            <div class="relative">
                <input type="text"
                       name="total_harga_display"
                       value="{{ old('total_harga') ? 'Rp ' . number_format(old('total_harga'), 0, ',', '.') : 'Rp 0' }}"
                       class="so-input readonly jumlah-display font-bold text-blue-700"
                       id="total_harga_display"
                       readonly>
                <input type="hidden" name="total_harga" id="total_harga" value="{{ old('total_harga', 0) }}">
                <input type="hidden" name="display-grand-total" id="display-grand-total" value="{{ old('total_harga') ? 'Rp ' . number_format(old('total_harga'), 0, ',', '.') : 'Rp 0' }}">
            </div>
        </div>

        {{-- Catatan --}}
        <div class="md:col-span-2 lg:col-span-4">
            <label class="so-label">Catatan</label>
            <textarea name="catatan"
                      rows="2"
                      class="so-textarea">{{ old('catatan') }}</textarea>
        </div>
    </div>
</div>



{{-- ===== INFORMASI SISTEM ===== --}}
<div class="so-section">
    <div class="so-section-header">
        <div class="so-section-icon" style="background: #f1f5f9; color: #475569;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
        </div>
        <div>
            <h3 class="so-section-title">Informasi Sistem</h3>
            <p class="so-section-subtitle">Data pembuat dan pengubah</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- User Create -->
        <div>
            <label class="so-label">User Create</label>
            <input type="hidden" 
                   name="user_create" 
                   id="user_create_hidden"
                   value="{{ old('user_create', Auth::id()) }}">
            <input type="text"
                   value="{{ old('user_create', Auth::user()->name ?? '') }}"
                   class="so-input readonly"
                   readonly>
        </div>

        <!-- Tanggal Create -->
        <div>
            <label class="so-label">Tanggal Create</label>
            <input type="date" 
                   name="tanggal_create" 
                   id="tanggal_create"
                   value="{{ old('tanggal_create', date('Y-m-d')) }}"
                   class="so-input readonly"
                   readonly>
        </div>

        <!-- User Update -->
        <div>
            <label class="so-label">User Update</label>
            <input type="hidden" 
                   name="user_update" 
                   id="user_update_hidden"
                   value="{{ old('user_update', Auth::id()) }}">
            <input type="text"
                   value="{{ old('user_update', Auth::user()->name ?? '') }}"
                   class="so-input readonly"
                   readonly>
        </div>

        <!-- Tanggal Update -->
        <div>
            <label class="so-label">Tanggal Update</label>
            <input type="date" 
                   name="tanggal_update" 
                   id="tanggal_update"
                   value="{{ old('tanggal_update') }}"
                   class="so-input readonly"
                   readonly>
        </div>
    </div>
</div>

{{-- MODAL PILIH PRODUK --}}
<div id="produkModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50" style="display: none;">
    <div class="relative top-20 mx-auto p-5 border w-3/4 max-w-4xl shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Pilih Produk</h3>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div class="mb-4 flex gap-2">
            <input type="text" 
                   id="searchProduk" 
                   placeholder="Cari produk..." 
                   class="w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            
            <select id="filterTipe" 
                    class="w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua Tipe</option>
                <option value="main">Main Product</option>
                <option value="aksesoris">Aksesoris</option>
                <option value="jasa">Jasa</option>
            </select>
        </div>
        
        <div class="overflow-y-auto max-h-96">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 sticky top-0">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Produk</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Satuan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="produk-list">
                    @foreach($products as $product)
                    <tr class="hover:bg-gray-50 produk-item" data-tipe="{{ $product->tipe_produk ?? 'main' }}">
                        <td class="px-4 py-2 text-sm">{{ $product->kode_produk }}</td>
                        <td class="px-4 py-2 text-sm">{{ $product->nama_produk }}</td>
                        <td class="px-4 py-2 text-sm">{{ $product->category->category_name ?? '-' }}</td>
                        <td class="px-4 py-2 text-sm">{{ $product->tipe_produk ?? 'main' }}</td>
                        <td class="px-4 py-2 text-sm">{{ $product->unitData->unit_name ?? '-' }}</td>
                        <td class="px-4 py-2 text-sm">Rp {{ number_format($product->harga_price_list, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 text-sm">
                           <button type="button" 
        onclick="pilihProduk(
            {{ $product->id }}, 
            '{{ addslashes($product->nama_produk) }}', 
            {{ $product->harga_price_list }},
            '{{ addslashes($product->kode_produk) }}',
            '{{ addslashes($product->category->category_name ?? '') }}',
            '{{ addslashes($product->tipe_produk ?? '') }}',
            '{{ addslashes($product->unitData->unit_name ?? '') }}',
            '{{ $product->tipe_produk ?? 'main' }}',
           {{ number_format($product->harga_pokok_pembelian, 0, '', '') }}  // Hapus desimal .00
        )"
        class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white text-xs rounded"
        onclick="console.log('Nilai dari database: {{ $product->harga_pokok_pembelian ?? 0 }}')">
    Pilih
</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    #produkModal {
        transition: opacity 0.3s ease;
    }
    button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px;
        font-size: 13.5px;
        color: #1e293b;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .select2-container--default .select2-selection--single:focus-within {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
</style>
<script>
$(document).ready(function() {
    // ===== INISIALISASI SELECT2 =====
    if ($('#customer_select').length) {
        $('#customer_select').select2({
            placeholder: '-- Pilih Customer --',
            allowClear: true,
            width: '100%'
        });
        
        // Auto-fill saat customer dipilih
        $('#customer_select').on('change', function() {
            var selected = $(this).find('option:selected');
            $('#up_field').val(selected.data('up') || '');
            $('#nomor_hp_field').val(selected.data('nohp') || '');
            $('#alamat_field').val(selected.data('alamat') || '');
        });
        
        // Trigger change jika ada old value
        if ($('#customer_select').val()) {
            $('#customer_select').trigger('change');
        }
    }
});
</script>

<script>
// ===== FUNGSI GLOBAL =====

// Fungsi modal
function openModal() {
    document.getElementById('produkModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('produkModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Format Rupiah
function formatRupiah(angka) {
    if (!angka) return 'Rp 0';
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
}

function formatInputRupiah(input) {
    let nilai = input.value.replace(/[^\d]/g, '');
    let angka = parseInt(nilai) || 0;
    
    const hiddenId = input.id.replace('_display', '');
    const hiddenInput = document.getElementById(hiddenId);
    if (hiddenInput) {
        hiddenInput.value = angka;
    }
    
    if (angka > 0) {
        input.value = 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    } else {
        input.value = 'Rp 0';
    }
    
    if (hiddenId === 'diskon') {
        calculateTotals();
    }
}

// Update No Penawaran berdasarkan tipe
function updateNoPenawaran() {
    let tipe = document.getElementById('tipe')?.value;
    let noPenawaran = document.getElementById('no_penawaran');
    
    if (!tipe || !noPenawaran) return;
    
    let parts = noPenawaran.value.split('/');
    if (parts.length >= 2) {
        parts[1] = 'SPH-' + tipe;
        noPenawaran.value = parts.join('/');
    }
}

// Cek duplikasi produk
function cekProdukSudahAda(produkId) {
    const semuaProdukId = document.querySelectorAll('.produk-id');
    for (let input of semuaProdukId) {
        if (input.value == produkId) {
            return true;
        }
    }
    return false;
}

// Dapatkan daftar produk existing
function getDaftarProdukExisting() {
    let daftarProduk = [];
    document.querySelectorAll('.produk-row, .aksesories-row').forEach(row => {
        const produkId = row.querySelector('.produk-id')?.value;
        const produkNama = row.querySelector('.produk-nama')?.value;
        if (produkId) {
            daftarProduk.push({
                id: produkId,
                nama: produkNama
            });
        }
    });
    return daftarProduk;
}

// Pilih produk dari modal
function pilihProduk(id, nama, harga, kode, kategori, tipe, unit, tipeProduk, hargaPokok) {
    console.log('pilihProduk dipanggil dengan:', { id, nama, harga, hargaPokok }); // Tambah ini untuk debugging
    
    if (cekProdukSudahAda(id)) {
        alert(`PRODUK SUDAH ADA!\n\nProduk "${nama}" (Tipe: ${tipe || '-'}) sudah ditambahkan sebelumnya.`);
        closeModal();
        return;
    }
    
    const produkRows = document.querySelectorAll('.produk-row');
    let targetRow = null;
    
    for (let r of produkRows) {
        const produkNama = r.querySelector('.produk-nama');
        if (produkNama && !produkNama.value) {
            targetRow = r;
            break;
        }
    }
    
    if (!targetRow) {
        const tambahBtn = document.getElementById('tambah-produk');
        if (tambahBtn) tambahBtn.click();
        
        setTimeout(function() {
            const lastRow = document.querySelector('#produk-body tr:last-child');
            if (lastRow && lastRow.classList.contains('produk-row')) {
                // PASTIKAN parameter hargaPokok diteruskan
                isiDataProduk(lastRow, id, nama, harga, kode, kategori, tipe, unit, tipeProduk, hargaPokok);
            }
        }, 100);
    } else {
        // PASTIKAN parameter hargaPokok diteruskan
        isiDataProduk(targetRow, id, nama, harga, kode, kategori, tipe, unit, tipeProduk, hargaPokok);
    }
    
    closeModal();
}
// Isi data produk ke row
// Isi data produk ke row - TAMBAHKAN PARAMETER hargaPokok
// Isi data produk ke row
function isiDataProduk(row, id, nama, harga, kode, kategori, tipe, unit, tipeProduk, hargaPokok) {
    console.log('isiDataProduk dipanggil dengan:', { id, nama, harga, hargaPokok }); // Tambah ini untuk debugging
    
    if (!row) return;
    
    const produkIdInput = row.querySelector('.produk-id');
    const kodeInput = row.querySelector('.kode-produk');
    const namaInput = row.querySelector('.produk-nama');
    const kategoriInput = row.querySelector('.kategori');
    const tipeInput = row.querySelector('.tipe-produk');
    const unitInput = row.querySelector('.unit-produk');
    const hargaDisplay = row.querySelector('.harga-price-list-display');
    const hargaHidden = row.querySelector('.harga-price-list-hidden');
    const qtyInput = row.querySelector('.qty-input');
    const diskonPersen = row.querySelector('.diskon-persen-produk');
    const diskonRupiahDisplay = row.querySelector('.diskon-rupiah-produk-display');
    const diskonRupiahHidden = row.querySelector('.diskon-rupiah-produk-hidden');
    const totalDisplay = row.querySelector('.total-display');
    const totalHidden = row.querySelector('.total-hidden');
    const btnAksesoris = row.querySelector('.btnAksesoris');
    
    // Hidden input untuk harga pokok
    const hargaPokokHidden = row.querySelector('.harga-pokok-hidden');
    
    // Input hidden untuk harga setelah diskon per unit
    const hargaPerUnitHidden = row.querySelector('.harga-setelah-diskon-per-unit-hidden');
    
    if (produkIdInput) produkIdInput.value = id;
    if (kodeInput) kodeInput.value = kode || '';
    if (namaInput) namaInput.value = nama;
    if (kategoriInput) kategoriInput.value = kategori || '-';
    if (tipeInput) tipeInput.value = tipe || '-';
    if (unitInput) unitInput.value = unit || '-';
    if (hargaDisplay) hargaDisplay.value = formatRupiah(harga);
    if (hargaHidden) hargaHidden.value = harga;
    
    // PASTIKAN INI: Isi harga pokok dari parameter
    if (hargaPokokHidden) {
        // Konversi ke number dan pastikan tidak undefined
        const pokokValue = parseFloat(hargaPokok) || 0;
        hargaPokokHidden.value = pokokValue;
        console.log('Harga pokok hidden diisi:', pokokValue); // Untuk debugging
    }
    
    if (diskonPersen) diskonPersen.value = 0;
    if (diskonRupiahDisplay) diskonRupiahDisplay.value = 'Rp 0';
    if (diskonRupiahHidden) diskonRupiahHidden.value = 0;
    
    // Set harga per unit setelah diskon (awalnya sama dengan harga)
    if (hargaPerUnitHidden) hargaPerUnitHidden.value = harga;
    
    row.setAttribute('data-produk-id', id);
    row.setAttribute('data-tipe-produk', tipeProduk);
    
    const qty = parseFloat(qtyInput ? qtyInput.value : 1) || 1;
    const total = qty * harga;
    if (totalDisplay) totalDisplay.value = formatRupiah(total);
    if (totalHidden) totalHidden.value = total;
    
    if (btnAksesoris) {
        btnAksesoris.style.display = tipeProduk === 'main' ? 'inline-flex' : 'none';
    }
    
    updateGrandTotal();
}


// Hitung diskon per produk
// Hitung diskon per produk
function hitungDiskonProduk(row) {
    if (!row) return;
    
    const hargaHidden = row.querySelector('.harga-price-list-hidden');
    const qtyInput = row.querySelector('.qty-input');
    const diskonPersenInput = row.querySelector('.diskon-persen-produk');
    const diskonRupiahDisplay = row.querySelector('.diskon-rupiah-produk-display');
    const diskonRupiahHidden = row.querySelector('.diskon-rupiah-produk-hidden');
    const totalDisplay = row.querySelector('.total-display');
    const totalHidden = row.querySelector('.total-hidden');
    
    // Input hidden untuk harga setelah diskon per unit
    const hargaPerUnitHidden = row.querySelector('.harga-setelah-diskon-per-unit-hidden');
    
    if (!hargaHidden || !qtyInput || !diskonPersenInput || !diskonRupiahDisplay || !diskonRupiahHidden || !totalDisplay || !totalHidden) {
        return;
    }
    
    const harga = parseFloat(hargaHidden.value) || 0;
    const qty = parseFloat(qtyInput.value) || 1;
    const subtotal = harga * qty;
    
    let diskonPersen = 0;
    let diskonRupiah = 0;
    
    const activeInput = document.activeElement;
    
    if (activeInput === diskonPersenInput) {
        // Jika mengubah persen, hitung rupiah berdasarkan subtotal
        diskonPersen = parseFloat(diskonPersenInput.value) || 0;
        diskonPersen = Math.min(Math.max(diskonPersen, 0), 100);
        diskonPersenInput.value = diskonPersen;
        
        diskonRupiah = subtotal * (diskonPersen / 100);
        diskonRupiahHidden.value = diskonRupiah;
        diskonRupiahDisplay.value = diskonRupiah > 0 ? 'Rp ' + Math.round(diskonRupiah).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
        
    } else if (activeInput === diskonRupiahDisplay) {
        // Jika mengubah rupiah, hitung persen
        let rupiahText = diskonRupiahDisplay.value.replace(/[^\d]/g, '');
        diskonRupiah = parseInt(rupiahText) || 0;
        diskonRupiahHidden.value = diskonRupiah;
        
        if (subtotal > 0) {
            diskonPersen = (diskonRupiah / subtotal) * 100;
            diskonPersen = Math.min(Math.round(diskonPersen * 100) / 100, 100);
            diskonPersenInput.value = diskonPersen;
        }
    } else {
        // Jika qty berubah atau inisialisasi
        diskonPersen = parseFloat(diskonPersenInput.value) || 0;
        diskonRupiah = parseFloat(diskonRupiahHidden.value) || 0;
        
        // Jika ada persen, hitung ulang rupiah berdasarkan subtotal baru
        if (diskonPersen > 0) {
            diskonRupiah = subtotal * (diskonPersen / 100);
            diskonRupiahHidden.value = diskonRupiah;
            diskonRupiahDisplay.value = diskonRupiah > 0 ? 'Rp ' + Math.round(diskonRupiah).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
        } 
        // Jika ada rupiah, validasi tidak melebihi subtotal
        else if (diskonRupiah > 0) {
            if (diskonRupiah > subtotal) {
                diskonRupiah = subtotal;
                diskonRupiahHidden.value = diskonRupiah;
                diskonRupiahDisplay.value = 'Rp ' + Math.round(diskonRupiah).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
            
            // Hitung persen dari rupiah
            if (subtotal > 0) {
                diskonPersen = (diskonRupiah / subtotal) * 100;
                diskonPersen = Math.min(Math.round(diskonPersen * 100) / 100, 100);
                diskonPersenInput.value = diskonPersen;
            }
        }
    }
    
    // Pastikan diskon tidak melebihi subtotal
    if (diskonRupiah > subtotal) {
        diskonRupiah = subtotal;
        diskonRupiahHidden.value = diskonRupiah;
        diskonRupiahDisplay.value = 'Rp ' + Math.round(diskonRupiah).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        
        if (subtotal > 0) {
            diskonPersen = 100;
            diskonPersenInput.value = diskonPersen;
        }
    }
    
    let totalSetelahDiskon = Math.max(subtotal - diskonRupiah, 0);
    
    // HITUNG HARGA PER UNIT SETELAH DISKON
    let hargaPerUnitSetelahDiskon = 0;
    if (qty > 0) {
        hargaPerUnitSetelahDiskon = totalSetelahDiskon / qty;
    }
    
    // Update total produk
    totalDisplay.value = 'Rp ' + Math.round(totalSetelahDiskon).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    totalHidden.value = totalSetelahDiskon;
    
    // Update hidden input untuk harga per unit setelah diskon
    if (hargaPerUnitHidden) {
        hargaPerUnitHidden.value = hargaPerUnitSetelahDiskon;
    }
    
    updateGrandTotal();
}

// Update grand total
function updateGrandTotal() {
    let subtotal = 0;
    document.querySelectorAll('.total-hidden').forEach(input => {
        subtotal += parseFloat(input.value) || 0;
    });
    
    const subTotalHidden = document.getElementById('sub_total');
    const subTotalDisplay = document.getElementById('sub_total_display');
    
    if (subTotalHidden && subTotalDisplay) {
        subTotalHidden.value = subtotal;
        subTotalDisplay.value = subtotal > 0 ? 'Rp ' + Math.round(subtotal).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
        calculateTotals();
    }
}

// Hitung total keseluruhan
function calculateTotals() {
    const subTotal = parseFloat(document.getElementById('sub_total')?.value) || 0;
    const diskon = parseFloat(document.getElementById('diskon')?.value) || 0;
    
    const afterDiscount = Math.max(subTotal - diskon, 0);
    
    const hargaSetelahDiskon = document.getElementById('harga_setelah_diskon');
    const hargaSetelahDiskonDisplay = document.getElementById('harga_setelah_diskon_display');
    if (hargaSetelahDiskon && hargaSetelahDiskonDisplay) {
        hargaSetelahDiskon.value = afterDiscount;
        hargaSetelahDiskonDisplay.value = afterDiscount > 0 ? 'Rp ' + Math.round(afterDiscount).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
    }
    
    const ppn = afterDiscount * 0.11;
    const ppnInput = document.getElementById('ppn');
    const ppnDisplay = document.getElementById('ppn_display');
    if (ppnInput && ppnDisplay) {
        ppnInput.value = ppn;
        ppnDisplay.value = ppn > 0 ? 'Rp ' + Math.round(ppn).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
    }
    
    const total = afterDiscount + ppn;
    const totalInput = document.getElementById('total_harga');
    const totalDisplay = document.getElementById('total_harga_display');
    if (totalInput && totalDisplay) {
        totalInput.value = total;
        totalDisplay.value = total > 0 ? 'Rp ' + Math.round(total).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
    }
}

// Format rupiah di input produk
function formatRupiahProduk(input) {
    let nilai = input.value.replace(/[^\d]/g, '');
    let angka = parseInt(nilai) || 0;
    
    const row = input.closest('tr');
    const hiddenInput = row.querySelector('.diskon-rupiah-produk-hidden');
    
    if (hiddenInput) {
        hiddenInput.value = angka;
    }
    
    if (angka > 0) {
        input.value = 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    } else {
        input.value = 'Rp 0';
    }
    
    hitungDiskonProduk(row);
}

// ===== EVENT LISTENERS =====
document.addEventListener('DOMContentLoaded', function() {
    
    // Filter produk di modal
    const searchInput = document.getElementById('searchProduk');
    const filterTipe = document.getElementById('filterTipe');
    
    if (searchInput && filterTipe) {
        function filterProduk() {
            const searchValue = searchInput.value.toLowerCase();
            const tipeValue = filterTipe.value;
            const rows = document.querySelectorAll('#produk-list tr');
            
            rows.forEach(row => {
                const kode = row.cells[0]?.textContent.toLowerCase() || '';
                const nama = row.cells[1]?.textContent.toLowerCase() || '';
                const matchesSearch = kode.includes(searchValue) || nama.includes(searchValue);
                
                const tipeRow = row.dataset.tipe || '';
                const matchesTipe = !tipeValue || tipeRow === tipeValue;
                
                row.style.display = (matchesSearch && matchesTipe) ? '' : 'none';
            });
        }
        
        searchInput.addEventListener('keyup', filterProduk);
        filterTipe.addEventListener('change', filterProduk);
    }
    
    // Event untuk input diskon global
    const diskonDisplay = document.getElementById('diskon_display');
    if (diskonDisplay) {
        diskonDisplay.addEventListener('input', function() { formatInputRupiah(this); });
        diskonDisplay.addEventListener('keyup', function() { formatInputRupiah(this); });
    }
    
    // Tambah baris produk
    // Tambah baris produk
const tambahProdukBtn = document.getElementById('tambah-produk');
if (tambahProdukBtn) {
    tambahProdukBtn.addEventListener('click', function() {
        const tbody = document.getElementById('produk-body');
        const firstRow = tbody.querySelector('.produk-row');
        const newRow = firstRow.cloneNode(true);
        
        newRow.querySelector('.produk-id').value = '';
        newRow.querySelector('.kode-produk').value = '';
        newRow.querySelector('.produk-nama').value = '';
        newRow.querySelector('.kategori').value = '';
        newRow.querySelector('.tipe-produk').value = '';
        newRow.querySelector('.unit-produk').value = '';
        newRow.querySelector('.harga-price-list-display').value = '';
        newRow.querySelector('.harga-price-list-hidden').value = '';
        newRow.querySelector('.diskon-persen-produk').value = '0';
        newRow.querySelector('.diskon-rupiah-produk-display').value = 'Rp 0';
        newRow.querySelector('.diskon-rupiah-produk-hidden').value = '0';
        newRow.querySelector('.qty-input').value = '1';
        newRow.querySelector('.total-display').value = '';
        newRow.querySelector('.total-hidden').value = '';
        
        // TAMBAHKAN INI: Reset harga pokok
        const hargaPokokHidden = newRow.querySelector('.harga-pokok-hidden');
        if (hargaPokokHidden) hargaPokokHidden.value = '0';
        
        tbody.appendChild(newRow);
    });
}
    
    // Event untuk No Proyek
    const noProyekSelect = document.getElementById('no_proyek');
    if (noProyekSelect) {
        noProyekSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const namaProyek = selectedOption.getAttribute('data-nama') || '';
            const infoProyek = selectedOption.getAttribute('data-info') || '';
            
            document.getElementById('nama_proyek').value = namaProyek;
            document.getElementById('info_proyek').value = infoProyek;
        });
        
        if (noProyekSelect.value) {
            setTimeout(() => {
                const event = new Event('change');
                noProyekSelect.dispatchEvent(event);
            }, 100);
        }
    }
    
    // Initial calculation
    calculateTotals();
});

// Hapus baris produk
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-row')) {
        const row = e.target.closest('tr');
        const tbody = document.getElementById('produk-body');
        
        if (tbody.querySelectorAll('.produk-row').length > 1) {
            row.remove();
            updateGrandTotal();
        } else {
            alert('Minimal satu produk harus diisi');
        }
    }
});

// Hitung ulang total saat input berubah
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('qty-input') || 
        e.target.classList.contains('diskon-persen-produk') || 
        e.target.classList.contains('diskon-rupiah-produk-display')) {
        
        const row = e.target.closest('tr');
        if (e.target.classList.contains('diskon-rupiah-produk-display')) {
            formatRupiahProduk(e.target);
        } else {
            hitungDiskonProduk(row);
        }
    }
});

// Tutup modal jika klik di luar
window.onclick = function(event) {
    const modal = document.getElementById('produkModal');
    if (event.target == modal) {
        closeModal();
    }
}

// ===== JQUERY UNTUK AKSESORIS =====
$(document).ready(function() {
    
    $(document).off('click', '.btnAksesoris').on('click', '.btnAksesoris', function() {
        let row = $(this).closest('tr');
        let produkId = row.find('.produk-id').val();
        let produkNamaMain = row.find('.produk-nama').val();
        
        $(this).prop('disabled', true).css('opacity', '0.5');
        
        let daftarExisting = getDaftarProdukExisting();
        
        $.ajax({
            url: '/penawaran/' + produkId + '/aksesories',
            type: 'GET',
            success: function(data) {
                let aksesorisBaru = [];
                let aksesorisDuplikat = [];
                
                data.forEach(function(item) {
                    let sudahAda = daftarExisting.some(p => p.id == item.id);
                    if (sudahAda) {
                        aksesorisDuplikat.push(item);
                    } else {
                        aksesorisBaru.push(item);
                    }
                });
                
                if (aksesorisDuplikat.length > 0) {
                    let pesan = `PRODUK SUDAH ADA!\n\nProduk utama: ${produkNamaMain}\n\n`;
                    pesan += `Aksesoris/Jasa berikut sudah ada:\n`;
                    aksesorisDuplikat.forEach(item => {
                        pesan += `- ${item.nama_produk} (${item.tipe_produk || '-'})\n`;
                    });
                    
                    if (aksesorisBaru.length > 0) {
                        pesan += `\n${aksesorisBaru.length} aksesoris/jasa lainnya akan ditambahkan.`;
                    }
                    
                    alert(pesan);
                }
                
                if (aksesorisBaru.length === 0) {
                    if (aksesorisDuplikat.length === 0) {
                        alert(`Tidak ada aksesoris/jasa untuk produk "${produkNamaMain}".`);
                    }
                    $(this).prop('disabled', false).css('opacity', '1');
                    return;
                }
                
                $(this).hide();
                
                let html = '';
                aksesorisBaru.forEach(function(item) {
                    let hargaFormatted = 'Rp ' + parseInt(item.harga_price_list).toLocaleString('id-ID');
                    let tipeProduk = item.tipe_produk || 'aksesoris';
                    
                    html += `
<tr class="aksesories-row bg-gray-50">
    <td class="px-4 py-2">
        <input type="text" class="kode-produk w-24 px-2 py-1 border rounded text-sm bg-gray-50"
               name="kode_produk[]" value="${item.kode_produk || ''}" readonly>
        <input type="hidden" name="produk_id[]" class="produk-id" value="${item.id}">
       <input type="hidden" name="harga_pokok_produk[]" class="harga-pokok-hidden" value="${item.harga_pokok_pembelian || 0}">
    </td>
    <td class="px-4 py-2">
        <input type="text" class="produk-nama w-40 px-2 py-1 border rounded text-sm bg-gray-50"
               name="produk_nama[]" value="${item.nama_produk}" readonly>
    </td>
    <td class="px-4 py-2">
        <input type="text" class="kategori w-24 px-2 py-1 border rounded text-sm bg-gray-50"
               name="kategori[]" value="${item.kategori || '-'}" readonly>
    </td>
    <td class="px-4 py-2">
        <input type="text" class="tipe-produk w-24 px-2 py-1 border rounded text-sm bg-gray-50"
               name="tipe_produk[]" value="${tipeProduk}" readonly>
    </td>
    <input type="hidden" name="harga_setelah_diskon_per_unit[]" class="harga-setelah-diskon-per-unit-hidden" value="${item.harga_price_list}">
    <td class="px-4 py-2">
        <input type="text" class="unit-produk w-20 px-2 py-1 border rounded text-sm bg-gray-50"
               name="unit_produk[]" value="${item.unit || '-'}" readonly>
    </td>
    <td class="px-4 py-2">
        <input type="text" class="harga-price-list-display w-32 px-2 py-1 border rounded text-sm bg-gray-50"
               value="${hargaFormatted}" readonly>
        <input type="hidden" name="harga_price_list[]" class="harga-price-list-hidden" value="${item.harga_price_list}">
    </td>
    <td class="px-4 py-2">
        <input type="number" name="qty[]" class="qty-input w-20 px-2 py-1 border border-gray-300 rounded text-sm"
               value="1" min="1">
    </td>
    <td class="px-4 py-2">
        <div class="flex items-center space-x-2">
            <div class="flex items-center border border-gray-300 rounded-md overflow-hidden">
                <input type="number" name="diskon_persen_produk[]" class="diskon-persen-produk w-16 px-2 py-1.5 text-sm border-0 focus:ring-0" 
                       min="0" max="100" value="0" step="0.01" placeholder="%">
                <span class="px-1 text-sm text-gray-500 bg-gray-50 h-full flex items-center">%</span>
            </div>
            <span class="text-sm text-gray-400">/</span>
            <div class="flex items-center border border-gray-300 rounded-md overflow-hidden">
                <span class="px-2 text-sm text-gray-500 bg-gray-50 h-full flex items-center">Rp</span>
                <input type="text" name="diskon_rupiah_produk_display[]" class="diskon-rupiah-produk-display w-24 px-2 py-1.5 text-sm border-0 focus:ring-0" 
                       value="Rp 0" placeholder="0">
                <input type="hidden" name="diskon_rupiah_produk[]" class="diskon-rupiah-produk-hidden" value="0">
            </div>
        </div>
    </td>
    <td class="px-4 py-2">
        <input type="text" class="total-display w-32 px-2 py-1 border rounded text-sm bg-gray-50"
               value="${hargaFormatted}" readonly>
        <input type="hidden" name="total[]" class="total-hidden" value="${item.harga_price_list}">
    </td>
    <td class="px-4 py-2">
        <div class="flex space-x-2">
            <button type="button" class="hapus-aksesories text-red-600 hover:text-red-800" title="Hapus">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </div>
    </td>
</tr>`;
                });
                
                let newRows = $(html);
                row.after(newRows);
                
                setTimeout(function() {
                    newRows.each(function() {
                        hitungDiskonProduk(this);
                    });
                    updateGrandTotal();
                }, 100);
                
                $(this).prop('disabled', false).css('opacity', '1');
            }.bind(this),
            error: function() {
                alert('Gagal mengambil data aksesoris. Silakan coba lagi.');
                $(this).prop('disabled', false).css('opacity', '1');
            }
        });
    });

    $(document).on('input', '.qty-input, .diskon-persen-produk, .diskon-rupiah-produk-display', function() {
        let row = $(this).closest('tr')[0];
        hitungDiskonProduk(row);
    });

    $(document).on('click', '.hapus-aksesories', function() {
        if (confirm('Yakin ingin menghapus aksesoris ini?')) {
            $(this).closest('tr').remove();
            updateGrandTotal();
        }
    });
});

// Ekspos fungsi ke global
window.pilihProduk = pilihProduk;
window.openModal = openModal;
window.closeModal = closeModal;
window.formatRupiah = formatRupiah;
window.formatInputRupiah = formatInputRupiah;
window.calculateTotals = calculateTotals;
window.updateGrandTotal = updateGrandTotal;
window.updateNoPenawaran = updateNoPenawaran;
</script>

{{-- Script untuk Admin Pusat --}}
@if(auth()->user()->role === 'admin_pusat' && isset($sbuKoordinator) && isset($partners))
<script>
    // Data SBU dan Partner dari server
    const sbuData = @json($sbuKoordinator ?? []);
    const partnerData = @json($partners ?? []);
    
    // Filter partner berdasarkan SBU ID
    function filterPartnerBySBU(sbuId) {
        const partnerSelect = document.getElementById('partner_select');
        if (!partnerSelect) return;
        
        partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
        
        if (!sbuId) {
            partnerSelect.innerHTML = '<option value="">-- Pilih SBU Koordinator Terlebih Dahulu --</option>';
            return;
        }
        
        const filteredPartners = partnerData.filter(partner => partner.sbu_koordinator_id == sbuId);
        
        if (filteredPartners.length === 0) {
            partnerSelect.innerHTML = '<option value="">-- Tidak ada partner untuk SBU ini --</option>';
            return;
        }
        
        filteredPartners.forEach(partner => {
            const option = document.createElement('option');
            option.value = partner.id;
            option.textContent = partner.nama_perusahaan;
            partnerSelect.appendChild(option);
        });
        
        if (partnerSelect.options.length > 1 && !partnerSelect.value) {
            partnerSelect.value = partnerSelect.options[1].value;
            partnerSelect.dispatchEvent(new Event('change'));
        }
    }

    // Update kode wilayah dan no penawaran
    function updateWilayahDanNoPenawaran(partnerId) {
        if (!partnerId) return;
        
        const tipe = document.getElementById('tipe')?.value || 'Q1';
        
        const kodeWilayah = document.getElementById('kode_wilayah');
        const noPenawaran = document.getElementById('no_penawaran');
        
        if (kodeWilayah) kodeWilayah.value = 'Loading...';
        if (noPenawaran) noPenawaran.value = 'Loading...';
        
        fetch(`/get-partner-data/${partnerId}?tipe=${tipe}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (kodeWilayah) {
                        kodeWilayah.value = data.kode_partner + ' - ' + (data.nama_wilayah || '');
                    }
                    const userCreateHidden = document.getElementById('user_create_hidden');
                    if (userCreateHidden) userCreateHidden.value = data.kode_partner;
                    if (noPenawaran) noPenawaran.value = data.no_penawaran;
                    
                    loadCustomersByPartner(partnerId);
                } else {
                    alert('Gagal mengambil data partner');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (kodeWilayah) kodeWilayah.value = 'Error loading data';
                alert('Terjadi kesalahan saat mengambil data partner');
            });
    }

    // Load customers by partner
    function loadCustomersByPartner(partnerId) {
        if (!partnerId) {
            $('#customer_select').empty().append('<option value="">-- Pilih Customer --</option>').trigger('change');
            $('#up_field, #nomor_hp_field, #alamat_field').val('');
            return;
        }
        
        $('#customer_select').empty().append('<option value="">Loading customers...</option>').trigger('change');
        
        fetch(`/get-customers-by-partner/${partnerId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    $('#customer_select').empty().append('<option value="">-- Pilih Customer --</option>');
                    
                    data.customers.forEach(customer => {
                        const option = new Option(
                            customer.company_name || customer.customer_name, 
                            customer.id, 
                            false, 
                            false
                        );
                        $(option).data('up', customer.customer_name)
                                 .data('nohp', customer.phone || '')
                                 .data('alamat', customer.address || '');
                        $('#customer_select').append(option);
                    });
                    
                    $('#customer_select').trigger('change');
                } else {
                    $('#customer_select').empty().append('<option value="">Error loading customers</option>').trigger('change');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                $('#customer_select').empty().append('<option value="">Error loading customers</option>').trigger('change');
            });
    }

    // Event listeners untuk admin
    document.addEventListener('DOMContentLoaded', function() {
        const sbuSelect = document.getElementById('sbu_koordinator_select');
        const partnerSelect = document.getElementById('partner_select');
        const tipeSelect = document.getElementById('tipe');
        
        if (sbuSelect) {
            sbuSelect.addEventListener('change', function() {
                filterPartnerBySBU(this.value);
            });
        }
        
        if (partnerSelect) {
            partnerSelect.addEventListener('change', function() {
                updateWilayahDanNoPenawaran(this.value);
            });
        }
        
        if (tipeSelect) {
            tipeSelect.addEventListener('change', function() {
                if (partnerSelect && partnerSelect.value) {
                    updateWilayahDanNoPenawaran(partnerSelect.value);
                }
            });
        }
        
        // Inisialisasi Select2 untuk customer
        $('#customer_select').select2({
            placeholder: '-- Pilih Customer --',
            allowClear: true,
            width: '100%'
        });
        
        // Auto-fill saat customer dipilih
        $('#customer_select').on('change', function() {
            const selected = $(this).find('option:selected');
            $('#up_field').val(selected.data('up') || '');
            $('#nomor_hp_field').val(selected.data('nohp') || '');
            $('#alamat_field').val(selected.data('alamat') || '');
        });
    });
</script>
@endif
<script>
// Definisikan fungsi sebelum digunakan
function toggleDropdown() {
    const dropdown = document.getElementById('customerDropdown');
    if (dropdown) {
        dropdown.classList.toggle('open');
    }
}

function selectCustomer(element) {
    const id = element.dataset.id;
    const name = element.querySelector('.customer-name')?.innerText || '';
    const up = element.dataset.up || '';
    const nohp = element.dataset.nohp || '';
    const alamat = element.dataset.alamat || '';
    
    // Update hidden input
    const customerIdInput = document.getElementById('customer_id');
    if (customerIdInput) customerIdInput.value = id;
    
    // Update selected text
    const selectedSpan = document.getElementById('selectedCustomer');
    if (selectedSpan) {
        selectedSpan.innerText = name;
        selectedSpan.classList.remove('placeholder');
    }
    
    // Update form fields
    const upField = document.getElementById('up_field');
    if (upField) upField.value = up;
    
    const nohpField = document.getElementById('nomor_hp_field');
    if (nohpField) nohpField.value = nohp;
    
    const alamatField = document.getElementById('alamat_field');
    if (alamatField) alamatField.value = alamat;
    
    // Tutup dropdown
    const dropdown = document.getElementById('customerDropdown');
    if (dropdown) dropdown.classList.remove('open');
    
    // Update selected style
    document.querySelectorAll('.dropdown-item').forEach(item => {
        item.classList.remove('selected');
    });
    element.classList.add('selected');
}

function filterCustomers() {
    const searchValue = document.getElementById('searchCustomer')?.value.toLowerCase() || '';
    const items = document.querySelectorAll('.dropdown-item');
    
    items.forEach(item => {
        const name = item.querySelector('.customer-name')?.innerText.toLowerCase() || '';
        if (name.includes(searchValue)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Tutup dropdown saat klik di luar
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('customerDropdown');
    if (dropdown && !dropdown.contains(event.target)) {
        dropdown.classList.remove('open');
    }
});

// Inisialisasi jika ada old value
document.addEventListener('DOMContentLoaded', function() {
    const oldCustomerId = document.getElementById('customer_id')?.value;
    if (oldCustomerId) {
        const selectedItem = document.querySelector(`.dropdown-item[data-id="${oldCustomerId}"]`);
        if (selectedItem) {
            selectCustomer(selectedItem);
        }
    }
});
</script>