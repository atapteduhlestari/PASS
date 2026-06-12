@props(['salesOrder' => null, 'products', 'nomor_so' => null])

@php
    // Prioritaskan old input dari session (saat validasi error)
    $items = old('items');
    
    // Jika tidak ada old input, gunakan dari salesOrder (saat edit)
    if (empty($items) && isset($salesOrder) && $salesOrder->items) {
        $items = $salesOrder->items;
        // Data sumber dari sales order (edit)
        $dataSource = $salesOrderData ?? [];
    }
    
    // Jika masih kosong, gunakan items dari penawaran (saat generate dari penawaran)
    if (empty($items) && isset($itemsFromPenawaran) && !empty($itemsFromPenawaran)) {
        $items = $itemsFromPenawaran;
        // Data sumber dari penawaran (create)
        $dataSource = $penawaranData ?? [];
    }
    
    // Jika masih kosong, gunakan array kosong
    if (empty($items)) {
        $items = [];
        $dataSource = [];
    }
    
    $itemCount = count($items);
    
    // Set nilai default (prioritaskan dari dataSource, lalu old, lalu salesOrder)
    $defaultNomorRef = $dataSource['nomor_ref_pelanggan'] ?? old('nomor_ref_pelanggan', $salesOrder?->nomor_ref_pelanggan ?? '');
    $defaultNoPenawaran = $dataSource['no_penawaran'] ?? old('no_penawaran', $salesOrder?->no_penawaran ?? '');
    $defaultPemesan = $dataSource['pemesan'] ?? old('pemesan', $salesOrder?->pemesan ?? '');
    $defaultNpwp = $dataSource['npwp'] ?? old('npwp', $salesOrder?->npwp ?? '');
    $defaultNomorProyek = $dataSource['nomor_proyek'] ?? old('nomor_proyek', $salesOrder?->nomor_proyek ?? '');
    $defaultNamaProyek = $dataSource['nama_proyek'] ?? old('nama_proyek', $salesOrder?->nama_proyek ?? '');
    $defaultAlamatProyek = $dataSource['alamat_proyek'] ?? old('alamat_proyek', $salesOrder?->alamat_proyek ?? '');
    $defaultDiskon = $dataSource['diskon'] ?? old('diskon', $salesOrder?->diskon ?? 0);
    $defaultPpnPersen = $dataSource['ppn_persen'] ?? old('ppn_persen', $salesOrder?->ppn_persen ?? 11);
@endphp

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

<div class="space-y-5">

    {{-- ===== SECTION 1: IDENTITAS SO ===== --}}
    <div class="so-section">
        <div class="so-section-header">
            <div class="so-section-icon" style="background:#eff6ff">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <div class="so-section-title">Identitas Sales Order</div>
                <div class="so-section-subtitle">Nomor, tanggal, dan referensi dokumen</div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="so-label">Nomor SO</label>
                <input type="text" name="nomor_so"
                    value="{{ old('nomor_so', $salesOrder?->nomor_so ?? $nomor_so) }}"
                    class="so-input readonly" readonly>
            </div>
            <div>
                <label class="so-label">Kode Wilayah</label>
                @if(isset($selectedWilayah) && $selectedWilayah)
                    <input type="text" name="kode_wilayah"
                        value="{{ $kode_wilayah }} - {{ $selectedWilayah->parent->nama ?? '' }}, {{ $selectedWilayah->nama }}"
                        class="so-input readonly" readonly>
                    <div class="mt-1 text-xs text-green-600 bg-green-50 p-2 rounded-lg">
                        <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Terdeteksi: {{ $selectedWilayah->parent->nama ?? '' }} - {{ $selectedWilayah->nama }}
                    </div>
                @else
                    <input type="text" 
                        value="{{ $kode_wilayah }} - (Belum terdeteksi)"
                        class="so-input readonly" readonly>
                    @if($kode_wilayah != '00.00')
                    <div class="mt-1 text-xs text-yellow-600 bg-yellow-50 p-2 rounded-lg">
                        <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Kode wilayah {{ $kode_wilayah }} tidak ditemukan di database wilayah
                    </div>
                    @endif
                @endif
                <input type="hidden" name="kode_wilayah" value="{{ $kode_wilayah }}">
            </div>
            <div>
                <label class="so-label">Tanggal SO <span class="req">*</span></label>
                <input type="date" name="tanggal_so"
                    value="{{ old('tanggal_so', $salesOrder?->tanggal_so?->format('Y-m-d') ?? date('Y-m-d')) }}"
                    class="so-input @error('tanggal_so') is-invalid @enderror" required>
                @error('tanggal_so') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="so-label">Syarat Pembayaran</label>
                <select name="syarat_pembayaran" class="so-select">
                    <option value="">— Pilih Syarat —</option>
                    @foreach(['Tunai', 'Transfer'] as $opt)
                        @php $label = $opt === 'Transfer' ? 'Transfer' : $opt; @endphp
                        <option value="{{ $opt }}" {{ old('syarat_pembayaran', $salesOrder?->syarat_pembayaran ?? '') == $opt ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            
            {{-- NOMOR REF PELANGGAN (MANUAL INPUT) --}}
            <div>
                <label class="so-label">Nomor Ref Pelanggan</label>
                <input type="text" name="nomor_ref_pelanggan"
                    value="{{ old('nomor_ref_pelanggan', $salesOrder?->nomor_ref_pelanggan ?? $defaultNomorRef ?? '') }}"
                    class="so-input" placeholder="Input nomor ref pelanggan">
            </div>
            
            {{-- NO PENAWARAN (OTOMATIS DARI PENAWARAN) --}}
            <div>
                <label class="so-label">No Penawaran</label>
                <input type="text" name="no_penawaran"
                    value="{{ old('no_penawaran', $salesOrder?->no_penawaran ?? $penawaranData['no_penawaran'] ?? '') }}"
                    class="so-input @if(isset($penawaranData['no_penawaran']) && !empty($penawaranData['no_penawaran'])) bg-blue-50 @endif" 
                    @if(isset($penawaranData['no_penawaran']) && !empty($penawaranData['no_penawaran'])) readonly @endif
                    placeholder="Otomatis dari penawaran">
                @if(isset($penawaranData['no_penawaran']) && !empty($penawaranData['no_penawaran']))
                <div class="mt-1 text-xs text-blue-600">
                    <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Terisi otomatis dari Penawaran
                </div>
                @endif
            </div>
            
            <div>
                <label class="so-label">Nomor Kontrak</label>
                <input type="text" name="nomor_kontrak"
                    value="{{ old('nomor_kontrak', $salesOrder?->nomor_kontrak ?? '') }}"
                    class="so-input">
            </div>
            <div>
                <label class="so-label">Tanggal Kontrak</label>
                <input type="date" name="tanggal_kontrak"
                    value="{{ old('tanggal_kontrak', $salesOrder?->tanggal_kontrak?->format('Y-m-d') ?? '') }}"
                    class="so-input">
            </div>
        </div>
    </div>

    {{-- ===== SECTION 2: INFORMASI PEMESAN ===== --}}
    <div class="so-section">
        <div class="so-section-header">
            <div class="so-section-icon" style="background:#f0fdf4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <div class="so-section-title">Informasi Pemesan</div>
                <div class="so-section-subtitle">Data pelanggan dan lokasi proyek</div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          
            <div>
    <label class="so-label">Nama Pemesan <span class="req">*</span></label>
<input type="text" name="customer_name" 
    value="{{ $penawaranData->customer->customer_name ?? ($penawaranData['customer']['customer_name'] ?? $defaultPemesan ?? '') }}"
    class="so-input readonly" readonly>
    <!-- <input type="text" name="pemesan" 
        value="{{ $penawaranData['pemesan'] ?? $defaultPemesan ?? '' }}"
        class="so-input readonly" readonly> -->
    <input type="hidden" name="pemesan"value="{{ $penawaranData['customer_id'] }}">
    <!-- <input type="text" name="customer_id" value="{{ $penawaranData['customer_id'] }}"> -->
    
    @error('pemesan') 
        <div class="invalid-feedback">{{ $message }}</div> 
    @enderror
</div>
            <div>
                <label class="so-label">NPWP</label>
                <input type="text" name="npwp" id="npwp-input"
                    value="{{ $defaultNpwp }}"
                    class="so-input" placeholder="xx.xxx.xxx.x-xxx.xxx" readonly>
            </div>
            
         {{-- ===== NOMOR PROYEK ===== --}}
<div>
    <label class="so-label">Nomor Proyek</label>
    <input type="text" name="nomor_proyek" 
        value="{{ $salesOrderData['nomor_proyek'] ?? $penawaranData['nomor_proyek'] ?? '' }}"
        class="so-input readonly" readonly>
</div>
{{-- NAMA PROYEK --}}
<div>
    <label class="so-label">Nama Proyek</label>
    <input type="text" name="nama_proyek" 
        value="{{ $salesOrderData['nama_proyek'] ?? $penawaranData['nama_proyek'] ?? '' }}"
        class="so-input readonly" readonly>
</div>
{{-- ALAMAT PROYEK --}}
<div class="md:col-span-2">
    <label class="so-label">Alamat Proyek</label>
    <textarea name="alamat_proyek" rows="2"
            class="so-textarea readonly" readonly>{{ $dataSource['alamat_proyek'] ?? '' }}</textarea>
</div>
        </div>
    </div>


{{-- ===== SECTION 3: DETAIL ITEM ===== --}}
<div class="so-section">
    <div class="so-section-header" style="flex-direction:column; align-items:flex-start; gap:12px;">
        <div style="display:flex; align-items:center; gap:10px; width:100%;">
            <div class="so-section-icon" style="background:#fdf4ff">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <div style="flex:1;">
                <div class="so-section-title">Detail Item</div>
                <div class="so-section-subtitle">Produk yang dipesan</div>
            </div>
            <button type="button" id="btn-tambah-produk"
                    style="display:inline-flex; align-items:center; gap:6px; padding:8px 18px; background:#2563eb; color:#fff; font-size:13px; font-weight:600; border-radius:10px; border:none; cursor:pointer; white-space:nowrap;">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:15px;height:15px" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                + Tambah Produk
            </button>
        </div>
    </div>

    {{-- Scroll horizontal wrapper --}}
    <div style="overflow-x: auto; margin-top: 16px; width: 100%;">
        <div style="min-width: 1130px;">
            
            {{-- Header --}}
           {{-- Header dengan grid (sama persis dengan item) --}}
<div style="display: grid; grid-template-columns: 100px 180px 100px 70px 70px 110px 70px 100px 120px 60px; gap: 8px; margin-bottom: 12px; padding: 10px 8px; background: #f1f5f9; border-radius: 8px; font-weight: 700; font-size: 11px; color: #475569; text-transform: uppercase;">
    <div>Kode</div>
    <div>Nama Produk</div>
    <div>Kategori</div>
    <div style="text-align: center;">Qty</div>
    <div>Unit</div>
    <div style="text-align: right;">Harga</div>
    <div style="text-align: center;">Disc %</div>
    <div style="text-align: right;">Disc Rp</div>
    <div style="text-align: right;">Total</div>
    <div style="text-align: center;">Aksi</div>
</div>
{{-- Items container --}}
<div id="items-container" class="space-y-3">
    @if(isset($mainProducts))
    <div id="debug-main-products" style="display:none;" data-products='@json($mainProducts)'></div>
    @else
    <div id="debug-main-products" style="display:none;" data-products='{}'></div>
    @endif

    @if($itemCount > 0)
        @for($i = 0; $i < $itemCount; $i++)
            @php 
                $item = $items[$i]; 
                $isModel = is_object($item); 
                $productId = $isModel ? $item->product_id : ($item['product_id'] ?? 0);
                $isMainProduct = isset($mainProducts[$productId]);
            @endphp
            
            <div class="item-row" data-index="{{ $i }}" style="position:relative; margin-bottom: 12px; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; background: #f8fafc;">
                <span class="item-number" style="position:absolute; top:-10px; left:14px; background:#3b82f6; color:#fff; font-size:10px; font-weight:700; padding:2px 10px; border-radius:999px;">#{{ $i + 1 }}</span>
                
                <div style="display:grid; grid-template-columns: 100px 180px 100px 70px 70px 110px 70px 100px 120px 100px; gap:8px; align-items:center;">
                    
                    <div><input type="text" class="product-kode" style="width:100%; padding:8px; background:#fff; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" value="{{ $isModel ? $item->kode_produk : ($item['kode_produk'] ?? '') }}" readonly></div>
                    
                    <div>
                        <input type="text" class="product-nama" style="width:100%; padding:8px; background:#fff; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" value="{{ $isModel ? $item->nama_produk : ($item['nama_produk'] ?? '') }}" readonly>
                        <input type="hidden" name="items[{{ $i }}][product_id]" value="{{ $isModel ? $item->product_id : ($item['product_id'] ?? '') }}">
                        <input type="hidden" name="items[{{ $i }}][hpp_produk]" value="{{ $isModel ? $item->hpp_produk : ($item['hpp_produk'] ?? 0) }}">
                    </div>
                    
                    <div><input type="text" class="product-kategori" style="width:100%; padding:8px; background:#fff; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" value="{{ $isModel ? ($item->kategori ?? '-') : ($item['kategori'] ?? '-') }}" readonly>
                   <input type="hidden" name="items[{{ $i }}][kategori]" value="{{ $isModel ? ($item->kategori ?? '-') : ($item['kategori'] ?? '-') }}">
                </div>
                    
                    <div><input type="number" step="0.01" name="items[{{ $i }}][qty]" value="{{ $isModel ? $item->qty : ($item['qty'] ?? '') }}" class="qty-input" style="width:100%; padding:8px; text-align:center; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0.01"></div>
                    
                    <div><input type="text" name="items[{{ $i }}][unit]" value="{{ $isModel ? $item->unit : ($item['unit'] ?? '') }}" class="unit-input" style="width:100%; padding:8px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" readonly></div>
                    
                    <div><input type="number" step="0.01" name="items[{{ $i }}][harga]" value="{{ $isModel ? $item->harga : ($item['harga'] ?? '') }}" class="harga-input" style="width:100%; padding:8px; text-align:right; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0"></div>
                    
                    <div><input type="number" step="0.01" name="items[{{ $i }}][diskon_persen]" value="{{ $isModel ? $item->diskon_persen : ($item['diskon_persen'] ?? 0) }}" class="diskon-persen-input" style="width:100%; padding:8px; text-align:center; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0" max="100"></div>
                    
                    <div><input type="number" step="0.01" name="items[{{ $i }}][diskon_nominal]" value="{{ $isModel ? $item->diskon_nominal : ($item['diskon_nominal'] ?? 0) }}" class="diskon-nominal-input" style="width:100%; padding:8px; text-align:right; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0"></div>
                    
                    <div><input type="text" class="total-display" style="width:100%; padding:8px; background:#eff6ff; color:#1d4ed8; font-weight:700; text-align:right; border:1px solid #bfdbfe; border-radius:6px; font-size:12px;" value="Rp {{ number_format(($isModel ? $item->jumlah : ($item['qty'] * $item['harga'])), 0, ',', '.') }}" readonly></div>
                    
                    <div style="display:flex; gap:4px; justify-content:center;">
                        @if($isMainProduct)
                        <button type="button" class="btn-generate-produk" data-product-id="{{ $productId }}" data-index="{{ $i }}" style="padding:6px 12px; background:#10b981; color:white; border:none; border-radius:6px; cursor:pointer; font-size:11px; font-weight:500;">Generate</button>
                        @endif
                        <button type="button" class="remove-item" style="width:32px; height:32px; background:#fee2e2; color:#dc2626; border:none; border-radius:6px; cursor:pointer;">✕</button>
                    </div>
                </div>
            </div>
        @endfor
    @else
        <div id="empty-state" class="py-12 text-center bg-slate-50 rounded-xl border-2 border-dashed border-slate-200">
            <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-slate-400">Belum ada item ditambahkan</p>
            <p class="text-xs text-slate-300 mt-1">Klik "Tambah Produk" untuk mulai</p>
        </div>
    @endif
</div>
            
        </div>
    </div>
</div>
    {{-- ===== SECTION 4: PERHITUNGAN + TAMBAHAN ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

       {{-- Informasi Tambahan --}}
<div class="so-section" style="margin-bottom:0">
    <div class="so-section-header">
        <div class="so-section-icon" style="background:#fff7ed">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
            </svg>
        </div>
        <div>
            <div class="so-section-title">Informasi Tambahan</div>
            <div class="so-section-subtitle">BPB, bukti pembayaran & status</div>
        </div>
    </div>

    <div class="space-y-4">
        {{-- Status --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            @if(isset($salesOrder))
                @php
                    $user = Auth::user();
                    $isPartner = $user->isPartner();
                    $currentStatus = $salesOrder->status;
                    
                    // Status lanjutan (sudah sampai packing, on_shipment, completed)
                    $advancedStatus = ['packing', 'on_shipment', 'completed'];
                    
                    if ($isPartner) {
                        // Partner: filter status yang bisa dipilih
                        if (in_array($currentStatus, $advancedStatus)) {
                            // Jika status sedang di Packing/On Shipment/Completed, 
                            // hanya bisa pilih status sekarang (tetap) atau Canceled
                            $allowedStatus = [$currentStatus];
                        } else {
                            // Jika status masih Invoice/Down Payment/Full Payment
                            $allowedStatus = ['down_payment', 'full_payment', 'canceled'];
                            // Tambahkan status sekarang juga agar bisa tetap
                            if (!in_array($currentStatus, $allowedStatus)) {
                                $allowedStatus[] = $currentStatus;
                            }
                        }
                        
                        $filteredStatusList = array_intersect_key($statusList, array_flip($allowedStatus));
                    } else {
                        // Admin/SBU: semua status
                        $filteredStatusList = $statusList;
                    }
                @endphp
                
                <select name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @foreach($filteredStatusList as $value => $label)
                        <option value="{{ $value }}" {{ old('status', $salesOrder->status) == $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                
                @if($isPartner && in_array($currentStatus, $advancedStatus))
                    <p class="text-xs text-yellow-600 mt-1 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Proses sudah berjalan. Anda hanya bisa tetap di status saat ini tidak bisa membatalkan pesanan.
                    </p>
                @elseif($isPartner)
                    <p class="text-xs text-blue-600 mt-1 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Partner dapat mengubah status ke Down Payment, Full Payment, atau Canceled.
                    </p>
                @endif
            @else
                {{-- Untuk Create: default invoice --}}
                <input type="hidden" name="status" value="invoice">
                <input type="text" value="Invoice" class="w-full border-gray-300 rounded-md shadow-sm bg-gray-100" readonly disabled>
            @endif
        </div>
    </div>
</div>
        {{-- Ringkasan Perhitungan --}}
        <div class="so-section" style="margin-bottom:0">
            <div class="so-section-header">
                <div class="so-section-icon" style="background:#eff6ff">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 13h.01M13 13h.01M9 9h.01M13 9h6m-6 4h6"/>
                    </svg>
                </div>
                <div>
                    <div class="so-section-title">Ringkasan Harga</div>
                    <div class="so-section-subtitle">Kalkulasi otomatis</div>
                </div>
            </div>

            {{-- Diskon & PPN inputs --}}
            <div class="grid grid-cols-2 gap-3 mb-4">
                <div>
                    <label class="so-label">Diskon Header (Rp)</label>
                    <input type="number" step="0.01" name="diskon" id="diskon-header"
                        value="{{ old('diskon', $defaultDiskon) }}"
                        class="so-input text-right" min="0">
                </div>
                <div>
                    <label class="so-label">PPN (%)</label>
                    <input type="number" step="0.01" name="ppn_persen" id="ppn-persen"
                        value="{{ old('ppn_persen', $defaultPpnPersen) }}"
                        class="so-input text-center" min="0" max="100">
                </div>
            </div>

            {{-- Summary panel --}}
            <div class="summary-panel">
                <div class="summary-row">
                    <span class="summary-label">Subtotal</span>
                    <span class="summary-value" id="display-subtotal">Rp 0</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Diskon</span>
                    <span class="summary-value text-yellow-200" id="display-diskon">— Rp 0</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Setelah Diskon</span>
                    <span class="summary-value" id="display-total-setelah-diskon">Rp 0</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label" id="label-ppn">PPN (11%)</span>
                    <span class="summary-value" id="display-ppn">Rp 0</span>
                </div>
                <div class="summary-row total-row">
                    <span>TOTAL</span>
                    <span id="display-grand-total">Rp 0</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== AUDIT INFO (edit mode only) ===== --}}
    @if(isset($salesOrder) && ($salesOrder->creator || $salesOrder->updater))
    <div class="so-section">
        <div class="so-section-header" style="margin-bottom:12px; padding-bottom:12px">
            <div class="so-section-icon" style="background:#f8fafc">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="so-section-title">Informasi Audit</div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @if($salesOrder->creator)
            <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr($salesOrder->creator->name, 0, 1)) }}
                </div>
                <div>
                    <div class="text-xs text-slate-400 font-medium uppercase tracking-wider">Dibuat oleh</div>
                    <div class="text-sm font-semibold text-slate-700">{{ $salesOrder->creator->name }}</div>
                    <div class="text-xs text-slate-400">{{ $salesOrder->created_at_wib }}</div>
                </div>
            </div>
            @endif
            @if($salesOrder->updater)
            <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-lg">
                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr($salesOrder->updater->name, 0, 1)) }}
                </div>
                <div>
                    <div class="text-xs text-slate-400 font-medium uppercase tracking-wider">Diupdate oleh</div>
                    <div class="text-sm font-semibold text-slate-700">{{ $salesOrder->updater->name }}</div>
                    <div class="text-xs text-slate-400">{{ $salesOrder->updated_at_wib }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>
    @endif

</div>

{{-- Hidden fields --}}
<input type="hidden" name="subtotal" id="subtotal-hidden" value="0">
<input type="hidden" name="total_setelah_diskon" id="total-setelah-diskon-hidden" value="0">
<input type="hidden" name="ppn" id="ppn-hidden" value="0">
<input type="hidden" name="total" id="grand-total-hidden" value="0">

{{-- ===== MODAL PILIH PRODUK ===== --}}
<div id="modal-produk" class="so-modal-overlay">
    <div class="so-modal-box">
        <div class="so-modal-header">
            <div>
                <h3 class="font-bold text-gray-800 text-base">Pilih Produk</h3>
                <p class="text-xs text-gray-400 mt-0.5">Klik baris atau tombol Pilih untuk menambahkan</p>
            </div>
            <button type="button" id="close-modal" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-400 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="px-4 py-3 border-b border-slate-100 flex-shrink-0">
            <div class="relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" id="search-produk" placeholder="Cari kode atau nama produk..."
                       class="so-input pl-9" style="height:36px; font-size:13px;">
            </div>
        </div>

        <div class="so-modal-body">
            <div class="modal-product-header">
                <span class="so-label mb-0 text-xs">Kode</span>
                <span class="so-label mb-0 text-xs">Nama Produk</span>
                <span class="so-label mb-0 text-xs">Kategori</span>
                <span class="so-label mb-0 text-xs text-center">Unit</span>
                <span class="so-label mb-0 text-xs text-right">Harga Jual</span>
                <span></span>
            </div>

            @foreach($products as $product)
<div class="modal-product-row product-row"
     data-id="{{ $product->id }}"
     data-kode="{{ $product->kode_produk }}"
     data-nama="{{ $product->nama_produk }}"
     data-kategori="{{ $product->category->category_name ?? '-' }}"
     data-unit="{{ $product->unitData->unit_name ?? $product->input_satuan ?? 'PCS' }}"
      data-hpp="{{ $product->harga_pokok_pembelian ?? 0 }}" 
     data-harga="{{ $product->harga_price_list ?? 0 }}">
    <span class="text-xs font-mono text-blue-700 font-semibold">{{ $product->kode_produk }}</span>
    <span class="text-sm text-slate-700 font-medium truncate">{{ $product->nama_produk }}</span>
    <span class="text-xs text-slate-400">{{ $product->category->category_name ?? '-' }}</span>
    <span class="text-xs text-slate-500 text-center">{{ $product->unitData->unit_name ?? $product->input_satuan ?? 'PCS' }}</span>
    <span class="text-xs text-slate-700 font-semibold text-right">Rp {{ number_format($product->harga_price_list ?? 0, 0, ',', '.') }}</span>
    <button type="button" class="btn-select-product px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition-colors">
        Pilih
    </button>
</div>
@endforeach
        </div>

        <div class="so-modal-footer flex justify-between items-center">
            <span class="text-xs text-slate-400" id="modal-product-count">{{ count($products) }} produk tersedia</span>
            <button type="button" id="cancel-modal" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-lg transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- ===== MODAL GENERATE DETAIL PRODUK ===== --}}
<div id="modal-generate" class="so-modal-overlay">
    <div class="so-modal-box" style="max-width: 800px;">
        <div class="so-modal-header">
            <div>
                <h3 class="font-bold text-gray-800 text-base">Generate Detail Produk</h3>
                <p class="text-xs text-gray-400 mt-0.5">Pilih aksesoris dan services yang akan ditambahkan</p>
            </div>
            <button type="button" id="close-generate-modal" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-400 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="so-modal-body p-4">
            <div id="generate-product-info" class="mb-4 p-3 bg-blue-50 rounded-lg">
                <span class="font-semibold text-blue-800">Produk Main:</span>
                <span id="generate-product-name" class="ml-2"></span>
            </div>
            
            {{-- TABEL AKSESORIS --}}
            <div class="mb-4">
                <h4 class="font-semibold text-gray-700 mb-2">Aksesoris</h4>
                <div id="accessories-list" class="space-y-2 max-h-60 overflow-y-auto border rounded-lg p-2">
                    {{-- Akan diisi oleh JavaScript --}}
                </div>
            </div>
            
            {{-- TABEL SERVICES --}}
            <div>
                <h4 class="font-semibold text-gray-700 mb-2">Services</h4>
                <div id="services-list" class="space-y-2 max-h-60 overflow-y-auto border rounded-lg p-2">
                    {{-- Akan diisi oleh JavaScript --}}
                </div>
            </div>
        </div>

        <div class="so-modal-footer flex justify-between items-center">
            <span class="text-xs text-slate-400" id="selected-count">0 item dipilih</span>
            <div>
                <button type="button" id="cancel-generate-modal" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-lg transition-colors mr-2">
                    Tutup
                </button>
                <button type="button" id="btn-add-selected" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors">
                    Tambahkan ke Item
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Helper function untuk escape HTML
function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

function formatRp(n) {
    return 'Rp ' + Math.round(n).toLocaleString('id-ID');
}

// ==================== SATU EVENT DOMContentLoaded ====================
document.addEventListener('DOMContentLoaded', function() {
    
    // ==================== VARIABEL GLOBAL ====================
    let itemIndex = {{ $itemCount }};
    let currentMainProductId = null;
    let currentItemIndex = null;
    let generatedItems = new Set();
    
    // ==================== UNTUK PIPELINE (PROYEK) ====================
    const proyekSelect = document.getElementById('nomor-proyek-select');
    const namaProyekInput = document.getElementById('nama-proyek-input');
    const alamatProyekTextarea = document.getElementById('alamat-proyek-textarea');

    if (proyekSelect) {
        function updateProyekFields() {
            const selectedOption = proyekSelect.options[proyekSelect.selectedIndex];
            
            if (selectedOption && selectedOption.value) {
                const nama = selectedOption.getAttribute('data-nama') || '';
                const alamat = selectedOption.getAttribute('data-alamat') || '';
                
                namaProyekInput.value = nama;
                alamatProyekTextarea.value = alamat;
            } else {
                namaProyekInput.value = '';
                alamatProyekTextarea.value = '';
            }
        }

        updateProyekFields();
        proyekSelect.addEventListener('change', updateProyekFields);
    }

    // ==================== UNTUK CUSTOMER (PEMESAN & NPWP) ====================
    const pemesanSelect = document.getElementById('pemesan-select');
    const npwpInput = document.getElementById('npwp-input');

    if (pemesanSelect) {
        function updateNpwpField() {
            const selectedOption = pemesanSelect.options[pemesanSelect.selectedIndex];
            
            if (selectedOption && selectedOption.value) {
                const npwp = selectedOption.getAttribute('data-npwp') || '';
                npwpInput.value = npwp;
            } else {
                npwpInput.value = '';
            }
        }

        updateNpwpField();
        pemesanSelect.addEventListener('change', updateNpwpField);
    }

    // ==================== FUNGSI-FUNGSI UTAMA ====================
    
    function isProductMain(productId) {
        const debugDiv = document.getElementById('debug-main-products');
        if (debugDiv) {
            try {
                const mainProducts = JSON.parse(debugDiv.dataset.products);
                return mainProducts[productId] && mainProducts[productId].has_accessories === true;
            } catch (e) {
                return false;
            }
        }
        return false;
    }
function buildItemHTML(idx, p, qty = 1, diskonPersen = 0, diskonNominal = 0) {
      console.log('buildItemHTML - HPP value:', p.hpp);  // ← Debug: lihat nilai HPP
    const isMain = isProductMain(p.id);
    const gross = p.harga * qty;
    
    let finalDiskonNominal = diskonNominal;
    let finalDiskonPersen = diskonPersen;
    
    if (finalDiskonNominal === 0 && finalDiskonPersen > 0) {
        finalDiskonNominal = gross * (finalDiskonPersen / 100);
    }
    
    if (finalDiskonPersen === 0 && finalDiskonNominal > 0 && gross > 0) {
        finalDiskonPersen = (finalDiskonNominal / gross) * 100;
    }
    
    const jumlah = Math.max(0, gross - finalDiskonNominal);
    
    return `
        <div class="item-row" data-index="${idx}" style="position:relative; margin-bottom: 12px; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; background: #f8fafc;">
            <span class="item-number" style="position:absolute; top:-10px; left:14px; background:#3b82f6; color:#fff; font-size:10px; font-weight:700; padding:2px 10px; border-radius:999px;">#${idx + 1}</span>
            
            <div style="display:grid; grid-template-columns: 100px 180px 100px 70px 70px 110px 70px 100px 120px 100px; gap:8px; align-items:center;">
                
                <div><input type="text" class="product-kode" style="width:100%; padding:8px; background:#fff; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" value="${escapeHtml(p.kode)}" readonly></div>
                
                <div>
                    <input type="text" class="product-nama" style="width:100%; padding:8px; background:#fff; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" value="${escapeHtml(p.nama)}" readonly>
                    <input type="hidden" name="items[${idx}][product_id]" value="${p.id}">
                         <input type="hidden" name="items[${idx}][hpp_produk]" value="${p.hpp}"> 
                </div>
                
                <div><input type="text" class="product-kategori" style="width:100%; padding:8px; background:#fff; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" value="${escapeHtml(p.kategori || '-')}" readonly>
                  <input type="hidden" name="items[${idx}][kategori]" value="${escapeHtml(p.kategori || '-')}">
                </div>
                
                <div><input type="number" step="0.01" name="items[${idx}][qty]" value="${qty}" class="qty-input" style="width:100%; padding:8px; text-align:center; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0.01"></div>
                
                <div><input type="text" name="items[${idx}][unit]" value="${escapeHtml(p.unit)}" class="unit-input" style="width:100%; padding:8px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" readonly></div>
                
                <div><input type="number" step="0.01" name="items[${idx}][harga]" value="${p.harga}" class="harga-input" style="width:100%; padding:8px; text-align:right; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0"></div>
                
                <div><input type="number" step="0.01" name="items[${idx}][diskon_persen]" value="${finalDiskonPersen.toFixed(2)}" class="diskon-persen-input" style="width:100%; padding:8px; text-align:center; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0" max="100"></div>
                
                <div><input type="number" step="0.01" name="items[${idx}][diskon_nominal]" value="${finalDiskonNominal.toFixed(2)}" class="diskon-nominal-input" style="width:100%; padding:8px; text-align:right; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0"></div>
                
                <div><input type="text" class="total-display" style="width:100%; padding:8px; background:#eff6ff; color:#1d4ed8; font-weight:700; text-align:right; border:1px solid #bfdbfe; border-radius:6px; font-size:12px;" value="${formatRp(jumlah)}" readonly></div>
                
                <div style="display:flex; gap:4px; justify-content:center;">
                    ${isMain ? `<button type="button" class="btn-generate-produk" data-product-id="${p.id}" data-index="${idx}" style="padding:6px 12px; background:#10b981; color:white; border:none; border-radius:6px; cursor:pointer; font-size:11px; font-weight:500;">Generate</button>` : ''}
                    <button type="button" class="remove-item" style="width:32px; height:32px; background:#fee2e2; color:#dc2626; border:none; border-radius:6px; cursor:pointer;">✕</button>
                </div>
            </div>
        </div>
    `;
}
    function calcRow(row) {
    const hargaInput = row.querySelector('.harga-input');
    const qtyInput = row.querySelector('.qty-input');
    const diskonNominalInput = row.querySelector('.diskon-nominal-input');
    const diskonPersenInput = row.querySelector('.diskon-persen-input');
    const jumlahField = row.querySelector('.total-display'); // ← ganti ini
    
    if (!hargaInput || !qtyInput) return;
    
    const harga = parseFloat(hargaInput.value) || 0;
    const qty = parseFloat(qtyInput.value) || 0;
    const gross = harga * qty;
    
    let diskonNominal = parseFloat(diskonNominalInput?.value) || 0;
    
    if (diskonNominal === 0 && diskonPersenInput) {
        const diskonPersen = parseFloat(diskonPersenInput.value) || 0;
        if (diskonPersen > 0) {
            diskonNominal = gross * (diskonPersen / 100);
            if (diskonNominalInput) diskonNominalInput.value = diskonNominal.toFixed(2);
        }
    }
    
    if (diskonNominal > gross) {
        diskonNominal = gross;
        if (diskonNominalInput) diskonNominalInput.value = diskonNominal.toFixed(2);
        if (diskonPersenInput && gross > 0) {
            const diskonPersen = (diskonNominal / gross) * 100;
            diskonPersenInput.value = diskonPersen.toFixed(2);
        }
    }
    
    const jumlah = Math.max(0, gross - diskonNominal);
    
    if (jumlahField) {
        jumlahField.value = formatRp(jumlah);
    }
    
    return jumlah;
}

    function syncDiskonFields(row, changedField) {
        const hargaInput = row.querySelector('.harga-input');
        const qtyInput = row.querySelector('.qty-input');
        const diskonPersenInput = row.querySelector('.diskon-persen-input');
        const diskonNominalInput = row.querySelector('.diskon-nominal-input');
        
        if (!hargaInput || !qtyInput) return;
        
        const harga = parseFloat(hargaInput.value) || 0;
        const qty = parseFloat(qtyInput.value) || 0;
        const gross = harga * qty;
        
        let diskonPersen = parseFloat(diskonPersenInput?.value) || 0;
        let diskonNominal = parseFloat(diskonNominalInput?.value) || 0;
        
        if (changedField === 'diskon-persen-input') {
            if (diskonPersen > 0) {
                diskonNominal = gross * (diskonPersen / 100);
                if (diskonNominalInput) diskonNominalInput.value = diskonNominal.toFixed(2);
            } else {
                if (diskonNominalInput) diskonNominalInput.value = '0';
            }
        }
        
        if (changedField === 'diskon-nominal-input') {
            if (diskonNominal > 0 && gross > 0) {
                diskonPersen = (diskonNominal / gross) * 100;
                if (diskonPersenInput) diskonPersenInput.value = diskonPersen.toFixed(2);
            } else {
                if (diskonPersenInput) diskonPersenInput.value = '0';
            }
        }
        
        if (changedField === 'harga-input' || changedField === 'qty-input') {
            if (diskonPersen > 0 && diskonPersenInput) {
                diskonNominal = gross * (diskonPersen / 100);
                if (diskonNominalInput) diskonNominalInput.value = diskonNominal.toFixed(2);
            } else if (diskonNominal > 0 && diskonNominalInput) {
                diskonPersen = (diskonNominal / gross) * 100;
                if (diskonPersenInput) diskonPersenInput.value = diskonPersen.toFixed(2);
            }
        }
    }

    function validateDiskonNominal(row) {
        const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const gross = harga * qty;
        
        const diskonNominalInput = row.querySelector('.diskon-nominal-input');
        let diskonNominal = parseFloat(diskonNominalInput.value) || 0;
        
        if (diskonNominal > gross) {
            diskonNominal = gross;
            diskonNominalInput.value = diskonNominal.toFixed(2);
            alert('Diskon tidak boleh melebihi total harga (' + formatRp(gross) + ')');
        }
    }

    function initRowEvents(row) {
        const hargaInput = row.querySelector('.harga-input');
        if (hargaInput) {
            hargaInput.addEventListener('input', function() {
                syncDiskonFields(row, 'harga-input');
                calcRow(row);
                recalcAll();
            });
        }
        
        const qtyInput = row.querySelector('.qty-input');
        if (qtyInput) {
            qtyInput.addEventListener('input', function() {
                syncDiskonFields(row, 'qty-input');
                calcRow(row);
                recalcAll();
            });
        }
        
        const diskonPersenInput = row.querySelector('.diskon-persen-input');
        if (diskonPersenInput) {
            diskonPersenInput.addEventListener('input', function() {
                syncDiskonFields(row, 'diskon-persen-input');
                calcRow(row);
                recalcAll();
            });
        }
        
        const diskonNominalInput = row.querySelector('.diskon-nominal-input');
        if (diskonNominalInput) {
            diskonNominalInput.addEventListener('input', function() {
                syncDiskonFields(row, 'diskon-nominal-input');
                calcRow(row);
                recalcAll();
            });
            
            diskonNominalInput.addEventListener('blur', function() {
                validateDiskonNominal(row);
                calcRow(row);
                recalcAll();
            });
        }
        
        calcRow(row);
    }

    function reNumberRows() {
        document.querySelectorAll('.item-row').forEach((row, i) => {
            const num = row.querySelector('.item-number');
            if (num) {
                if (row.classList.contains('detail-item')) {
                    num.textContent = `D#${i + 1}`;
                } else {
                    num.textContent = `#${i + 1}`;
                }
            }
            row.dataset.index = i;
            
            const generateBtn = row.querySelector('.btn-generate-produk');
            if (generateBtn) generateBtn.dataset.index = i;
        });
    }

    function recalcAll() {
        let subtotal = 0;

        document.querySelectorAll('.item-row').forEach(row => {
            const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const diskonNominal = parseFloat(row.querySelector('.diskon-nominal-input').value) || 0;

            const gross = harga * qty;
            const jumlah = Math.max(0, gross - diskonNominal);

            subtotal += jumlah;
        });

        const diskonHeader = parseFloat(document.getElementById('diskon-header').value) || 0;
        const ppnPersen = parseFloat(document.getElementById('ppn-persen').value) || 0;

        const afterDiskon = Math.max(0, subtotal - diskonHeader);
        const ppn = afterDiskon * (ppnPersen / 100);
        const grand = afterDiskon + ppn;

        document.getElementById('display-subtotal').textContent = formatRp(subtotal);
        document.getElementById('display-diskon').textContent = '— ' + formatRp(diskonHeader);
        document.getElementById('display-total-setelah-diskon').textContent = formatRp(afterDiskon);
        document.getElementById('label-ppn').textContent = `PPN (${ppnPersen}%)`;
        document.getElementById('display-ppn').textContent = formatRp(ppn);
        document.getElementById('display-grand-total').textContent = formatRp(grand);

        document.getElementById('subtotal-hidden').value = subtotal.toFixed(2);
        document.getElementById('total-setelah-diskon-hidden').value = afterDiskon.toFixed(2);
        document.getElementById('ppn-hidden').value = ppn.toFixed(2);
        document.getElementById('grand-total-hidden').value = grand.toFixed(2);
    }

    // ==================== FUNGSI LOAD ITEMS DARI PENAWARAN ====================
 function loadItemsFromPenawaran(items) {
    if (!items || items.length === 0) return;
    
    const container = document.getElementById('items-container');
    const empty = document.getElementById('empty-state');
    if (empty) empty.remove();
    
    // Hapus item yang sudah ada sebelumnya (untuk mencegah duplikat)
    const existingRows = container.querySelectorAll('.item-row');
    if (existingRows.length > 0) {
        // Jika sudah ada item, kosongkan dulu
        existingRows.forEach(row => row.remove());
        itemIndex = 0;
        generatedItems.clear();
    }
    
    items.forEach((item) => {
        const p = {
            id: item.product_id,
            kode: item.kode_produk,
            nama: item.nama_produk,
            kategori: item.kategori || '-',
            unit: item.unit,
            hpp: parseFloat(item.hpp_produk) || 0,
            harga: parseFloat(item.harga) || 0
        };
        
        const qty = parseFloat(item.qty) || 1;
        const diskonPersen = parseFloat(item.diskon_persen) || 0;
        let diskonNominal = parseFloat(item.diskon_nominal) || 0;
        
        // Cek apakah item sudah ada (berdasarkan product_id)
        const existingItem = Array.from(container.querySelectorAll('.item-row')).some(row => {
            const productIdInput = row.querySelector('input[name$="[product_id]"]');
            return productIdInput && parseInt(productIdInput.value) === p.id;
        });
        
        if (!existingItem) {
            const html = buildItemHTML(itemIndex, p, qty, diskonPersen, diskonNominal);
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;
            const newRow = tempDiv.firstElementChild;
            container.appendChild(newRow);
            
            initRowEvents(newRow);
            calcRow(newRow);
            
            itemIndex++;
        }
    });
    
    reNumberRows();
    recalcAll();
}

    // ==================== MODAL PILIH PRODUK ====================
    const modal = document.getElementById('modal-produk');
    const searchInput = document.getElementById('search-produk');

    function openModal(row = null) {
        searchInput.value = '';
        filterProducts('');
        modal.classList.add('is-open');
        searchInput.focus();
    }

    function closeModal() {
        modal.classList.remove('is-open');
    }

    document.getElementById('btn-tambah-produk').addEventListener('click', () => openModal(null));
    document.getElementById('close-modal').addEventListener('click', closeModal);
    document.getElementById('cancel-modal').addEventListener('click', closeModal);
    
    modal.addEventListener('click', e => { 
        if (e.target === modal) closeModal(); 
    });

    searchInput.addEventListener('input', function () {
        filterProducts(this.value.toLowerCase());
    });

    function filterProducts(kw) {
        let visible = 0;
        document.querySelectorAll('.product-row').forEach(row => {
            const match = row.dataset.kode.toLowerCase().includes(kw) || row.dataset.nama.toLowerCase().includes(kw);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        document.getElementById('modal-product-count').textContent = visible + ' produk ditemukan';
    }

    document.getElementById('modal-produk').addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-select-product');
        if (btn) {
            e.stopPropagation();
            selectProduct(btn.closest('.product-row'));
            return;
        }
    });

    document.getElementById('modal-produk').addEventListener('dblclick', function(e) {
        const row = e.target.closest('.modal-product-row');
        if (row) selectProduct(row);
    });
function selectProduct(row) {
    const p = {
        id: row.dataset.id,
        kode: row.dataset.kode,
        nama: row.dataset.nama,
        kategori: row.dataset.kategori || '-',
        unit: row.dataset.unit,
              hpp: parseFloat(row.dataset.hpp) || 0,  // ← tambahkan hpp
        harga: parseFloat(row.dataset.harga) || 0
    };

    console.log('Selected product HPP:', p.hpp);
    
    const container = document.getElementById('items-container');
    const empty = document.getElementById('empty-state');
    if (empty) empty.remove();
    
    const html = buildItemHTML(itemIndex, p);
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;
    const newRow = tempDiv.firstElementChild;
    container.appendChild(newRow);
    
    initRowEvents(newRow);
    calcRow(newRow);
    
    itemIndex++;
    reNumberRows();
    recalcAll();
    closeModal();
}
    // ==================== GENERATE PRODUK ====================
    // ==================== GENERATE PRODUK ====================
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-generate-produk');
    if (btn) {
        e.preventDefault();
        const productId = btn.dataset.productId;
        const index = btn.dataset.index;
        const row = btn.closest('.item-row');
        
        // PERBAIKAN: ambil dari product-nama atau product-kode
        const productName = row.querySelector('.product-nama')?.value || 
                           row.querySelector('.product-kode')?.value || 
                           'Produk';
        
        console.log('Generate clicked:', {productId, index, productName});
        
        openGenerateModal(productId, index, productName);
    }
});

    function openGenerateModal(productId, index, productName) {
        const generateModal = document.getElementById('modal-generate');
        if (!generateModal) {
            alert('Modal generate tidak ditemukan!');
            return;
        }
        
        currentMainProductId = productId;
        currentItemIndex = index;
        
        document.getElementById('generate-product-name').textContent = productName;
        document.getElementById('selected-count').textContent = '0 item dipilih';
        document.getElementById('accessories-list').innerHTML = '<div class="text-center py-4 text-gray-400">Loading...</div>';
        document.getElementById('services-list').innerHTML = '';
        
        fetch(`/products/${productId}/accessories`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderAccessoriesList(data.data);
                } else {
                    document.getElementById('accessories-list').innerHTML = '<div class="text-center py-4 text-gray-400">Gagal memuat data</div>';
                }
            })
            .catch(error => {
                document.getElementById('accessories-list').innerHTML = '<div class="text-center py-4 text-gray-400">Error loading data</div>';
            });
        
        generateModal.classList.add('is-open');
    }

    function renderAccessoriesList(items) {
    const accessories = items.filter(item => item.tipe === 'aksesoris');
    const services = items.filter(item => item.tipe === 'services');
    
    if (accessories.length > 0) {
        let html = '';
        accessories.forEach(item => {
            const isAlreadyGenerated = generatedItems.has(item.id.toString());
            html += `
                <div class="generate-item-row ${isAlreadyGenerated ? 'opacity-50' : ''}">
                    <input type="checkbox" class="accessory-checkbox" value="${item.id}" 
                        data-kode="${item.kode_produk}" 
                        data-nama="${item.nama_produk}"
                        data-kategori="${item.kategori || '-'}"
                        data-harga="${item.harga}"
                        data-unit="${item.unit}"
                           data-hpp="${item.hpp}" 
                        data-tipe="${item.tipe}"
                        ${isAlreadyGenerated ? 'disabled' : ''}>
                    <div class="generate-item-info">
                        <div class="font-medium">${item.nama_produk}</div>
                        <div class="generate-item-kode">${item.kode_produk}</div>
                    </div>
                    <div class="generate-item-price">Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}</div>
                    ${isAlreadyGenerated ? '<span class="text-xs text-green-600 ml-2">Sudah ditambahkan</span>' : ''}
                </div>
            `;
        });
        document.getElementById('accessories-list').innerHTML = html;
    } else {
        document.getElementById('accessories-list').innerHTML = '<div class="text-center py-4 text-gray-400">Tidak ada aksesoris</div>';
    }
    
    if (services.length > 0) {
        let html = '';
        services.forEach(item => {
            const isAlreadyGenerated = generatedItems.has(item.id.toString());
            html += `
                <div class="generate-item-row ${isAlreadyGenerated ? 'opacity-50' : ''}">
                    <input type="checkbox" class="service-checkbox" value="${item.id}" 
                        data-kode="${item.kode_produk}" 
                        data-nama="${item.nama_produk}"
                        data-kategori="${item.kategori || '-'}"
                        data-harga="${item.harga}"
                        data-unit="${item.unit}"
                        data-tipe="${item.tipe}"
                        ${isAlreadyGenerated ? 'disabled' : ''}>
                    <div class="generate-item-info">
                        <div class="font-medium">${item.nama_produk}</div>
                        <div class="generate-item-kode">${item.kode_produk}</div>
                    </div>
                    <div class="generate-item-price">Rp ${new Intl.NumberFormat('id-ID').format(item.harga)}</div>
                    ${isAlreadyGenerated ? '<span class="text-xs text-green-600 ml-2">Sudah ditambahkan</span>' : ''}
                </div>
            `;
        });
        document.getElementById('services-list').innerHTML = html;
    } else {
        document.getElementById('services-list').innerHTML = '<div class="text-center py-4 text-gray-400">Tidak ada services</div>';
    }
    
    document.querySelectorAll('.accessory-checkbox:not(:disabled), .service-checkbox:not(:disabled)').forEach(cb => {
        cb.addEventListener('change', updateSelectedCount);
    });
}

    function updateSelectedCount() {
        const accessories = document.querySelectorAll('.accessory-checkbox:checked').length;
        const services = document.querySelectorAll('.service-checkbox:checked').length;
        document.getElementById('selected-count').textContent = (accessories + services) + ' item dipilih';
    }

    document.getElementById('close-generate-modal')?.addEventListener('click', closeGenerateModal);
    document.getElementById('cancel-generate-modal')?.addEventListener('click', closeGenerateModal);

    function closeGenerateModal() {
        const generateModal = document.getElementById('modal-generate');
        if (generateModal) generateModal.classList.remove('is-open');
        currentMainProductId = null;
        currentItemIndex = null;
    }

    document.getElementById('btn-add-selected')?.addEventListener('click', function() {
    const selectedAccessories = document.querySelectorAll('.accessory-checkbox:checked');
    const selectedServices = document.querySelectorAll('.service-checkbox:checked');
    
    if (selectedAccessories.length === 0 && selectedServices.length === 0) {
        alert('Pilih minimal satu item');
        return;
    }
    
    selectedAccessories.forEach(cb => {
        const item = {
            id: cb.value,
            kode: cb.dataset.kode,
            nama: cb.dataset.nama,
              hpp: cb.dataset.hpp,
            kategori: cb.dataset.kategori || '-',  // ← TAMBAHKAN INI
            harga: cb.dataset.harga,
            unit: cb.dataset.unit,
            tipe: cb.dataset.tipe
        };
        createDetailItemRow(item);
    });
    
    selectedServices.forEach(cb => {
        const item = {
            id: cb.value,
            kode: cb.dataset.kode,
            nama: cb.dataset.nama,
            hpp: cb.dataset.hpp,
            kategori: cb.dataset.kategori || '-',  // ← TAMBAHKAN INI
            harga: cb.dataset.harga,
            unit: cb.dataset.unit,
            tipe: cb.dataset.tipe
        };
        createDetailItemRow(item);
    });
    
    closeGenerateModal();
});

    function createDetailItemRow(item) {
    if (generatedItems.has(item.id.toString())) {
        alert('Item ini sudah ditambahkan!');
        return;
    }
    
    const container = document.getElementById('items-container');
    const empty = document.getElementById('empty-state');
    if (empty) empty.remove();
    
    const jumlah = parseFloat(item.harga) || 0;
     const hpp = parseFloat(item.hpp) || 0;
    const qty = 1;
    const gross = item.harga * qty;
    const diskonPersen = 0;
    const diskonNominal = 0;
    const finalJumlah = Math.max(0, gross - diskonNominal);
    
    const html = `
        <div class="item-row detail-item" data-index="${itemIndex}" style="position:relative; margin-bottom: 12px; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; background: #f8fafc;">
            <span class="item-number" style="position:absolute; top:-10px; left:14px; background:#10b981; color:#fff; font-size:10px; font-weight:700; padding:2px 10px; border-radius:999px;">D#${itemIndex + 1}</span>
            
            <div style="display:grid; grid-template-columns: 100px 180px 100px 70px 70px 110px 70px 100px 120px 100px; gap:8px; align-items:center;">
                
                <div><input type="text" class="product-kode" style="width:100%; padding:8px; background:#fff; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" value="${escapeHtml(item.kode)}" readonly></div>
                
                <div>
                 <input type="hidden" name="items[${itemIndex}][hpp_produk]" value="${item.hpp || 0}">
                    <input type="text" class="product-nama" style="width:100%; padding:8px; background:#fff; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" value="${escapeHtml(item.nama)}" readonly>
                    <input type="hidden" name="items[${itemIndex}][product_id]" value="${item.id}">
                    <input type="hidden" name="items[${itemIndex}][is_detail]" value="1">
                    <input type="hidden" name="items[${itemIndex}][parent_product_id]" value="${currentMainProductId || ''}">
                </div>
                
                <div>
                <input type="text" class="product-kategori" style="width:100%; padding:8px; background:#fff; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" value="${escapeHtml(item.kategori || '-')}" readonly>
                   <input type="hidden" name="items[${itemIndex}][kategori]" value="${escapeHtml(item.kategori || '-')}">
                </div>
                
                <div><input type="number" step="0.01" name="items[${itemIndex}][qty]" value="1" class="qty-input" style="width:100%; padding:8px; text-align:center; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0.01"></div>
                
                <div><input type="text" name="items[${itemIndex}][unit]" value="${escapeHtml(item.unit)}" class="unit-input" style="width:100%; padding:8px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" readonly></div>
                
                <div><input type="number" step="0.01" name="items[${itemIndex}][harga]" value="${item.harga}" class="harga-input" style="width:100%; padding:8px; text-align:right; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0"></div>
                
                <div><input type="number" step="0.01" name="items[${itemIndex}][diskon_persen]" value="0" class="diskon-persen-input" style="width:100%; padding:8px; text-align:center; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0" max="100"></div>
                
                <div><input type="number" step="0.01" name="items[${itemIndex}][diskon_nominal]" value="0" class="diskon-nominal-input" style="width:100%; padding:8px; text-align:right; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;" min="0"></div>
                
                <div><input type="text" class="total-display" style="width:100%; padding:8px; background:#eff6ff; color:#1d4ed8; font-weight:700; text-align:right; border:1px solid #bfdbfe; border-radius:6px; font-size:12px;" value="${formatRp(finalJumlah)}" readonly></div>
                
                <div style="display:flex; gap:4px; justify-content:center;">
                    <button type="button" class="remove-item" style="width:32px; height:32px; background:#fee2e2; color:#dc2626; border:none; border-radius:6px; cursor:pointer;">✕</button>
                </div>
            </div>
        </div>
    `;
    
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;
    const newRow = tempDiv.firstElementChild;
    container.appendChild(newRow);
    
    generatedItems.add(item.id.toString());
    initRowEvents(newRow);
    calcRow(newRow);
    itemIndex++;
    reNumberRows();
    recalcAll();
}
    // ==================== REMOVE ITEM ====================
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-item');
        if (!btn) return;
        
        const row = btn.closest('.item-row');
        const container = document.getElementById('items-container');
        
        if (row.classList.contains('detail-item')) {
            const productId = row.querySelector('.product-id-hidden')?.value;
            if (productId) generatedItems.delete(productId);
        }
        
        row.remove();
        
        const remainingRows = document.querySelectorAll('.item-row');
        if (remainingRows.length === 0) {
            itemIndex = 0;
            generatedItems.clear();
            currentMainProductId = null;
            currentItemIndex = null;
            
            container.innerHTML = `
                <div id="empty-state" class="py-12 text-center bg-slate-50 rounded-xl border-2 border-dashed border-slate-200">
                    <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-slate-400">Belum ada item ditambahkan</p>
                    <p class="text-xs text-slate-300 mt-1">Klik "Tambah Produk" untuk mulai</p>
                </div>`;
        } else {
            itemIndex = remainingRows.length;
            reNumberRows();
            recalcAll();
        }
    });

    // ==================== INITIALIZE EXISTING ROWS ====================
    document.querySelectorAll('.item-row').forEach(row => initRowEvents(row));
    
    // ==================== EVENT LISTENERS ====================
    document.getElementById('diskon-header').addEventListener('input', recalcAll);
    document.getElementById('ppn-persen').addEventListener('input', recalcAll);
    
    // ==================== LOAD ITEMS FROM PENAWARAN ====================
    @if(isset($itemsFromPenawaran) && !empty($itemsFromPenawaran))
        loadItemsFromPenawaran(@json($itemsFromPenawaran));
    @endif
    
    // Initial calculation
    recalcAll();
});
</script>
@endpush