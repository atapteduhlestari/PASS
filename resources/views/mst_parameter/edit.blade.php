<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.mst_parameter.index') }}"
                   class="w-8 h-8 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center shadow-sm transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">{{ $title }}</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Atur parameter HPP produk</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">
        {{-- ERROR --}}
        @if ($errors->any())
            <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl flex gap-3">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-red-700">Terdapat {{ $errors->count() }} kesalahan:</p>
                    <ul class="mt-1 text-sm text-red-600 list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Form Card --}}
        <div class="so-section">
            <div class="so-section-header">
                <div class="so-section-icon" style="background: #e0f2fe; color: #0369a1;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="so-section-title">Parameter HPP (Harga Pokok Penjualan)</h3>
                    <p class="so-section-subtitle">Atur persentase HPP untuk setiap tipe produk</p>
                </div>
            </div>

            <form method="POST" 
                  action="{{ route($submitRoute, $paramater->id ?? '') }}" 
                  class="space-y-6">
                @csrf
                @if(isset($paramater->id))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Pilih Jenis Produk --}}
                    <div>
                        <label class="so-label">
                            Pilih Jenis Produk <span class="req">*</span>
                        </label>
                        <input type="hidden" name="jenis_produk" value="{{ old('jenis_produk', $paramater->jenis_produk ?? '') }}">
                        <select id="jenis_produk" class="so-select" required disabled>
                            <option value="">-- Pilih Jenis Produk --</option>
                            <option value="main" {{ old('jenis_produk', $paramater->jenis_produk ?? '') == 'main' ? 'selected' : '' }}>Main Product</option>
                            <option value="aksesoris" {{ old('jenis_produk', $paramater->jenis_produk ?? '') == 'aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                            <option value="jasa" {{ old('jenis_produk', $paramater->jenis_produk ?? '') == 'jasa' ? 'selected' : '' }}>Jasa</option>
                        </select>
                        <p class="so-input-hint">Pilih jenis produk yang akan diatur parameter HPP-nya</p>
                    </div>

                    {{-- Input HPP --}}
                    <div>
                        <label class="so-label">
                            Nilai HPP <span class="req">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   name="hpp_paramater" 
                                   id="hpp_paramater"
                                   value="{{ old('hpp_paramater', $paramater->hpp_parameter ?? '') }}"
                                   class="so-input pr-12"
                                   step="0.01"
                                   min="0"
                                   max="100"
                                   required>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-500">%</span>
                        </div>
                        <p class="so-input-hint">Persentase HPP (contoh: 25.5 untuk 25.5%)</p>
                    </div>
                </div>

                {{-- Info Card --}}
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 flex gap-3">
                    <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="text-sm text-blue-700">
                        <p class="font-medium">Informasi:</p>
                        <ul class="list-disc list-inside mt-1 space-y-1">
                            <li>Nilai HPP akan digunakan untuk perhitungan harga pokok penjualan</li>
                            <li>Nilai dalam persen (%), contoh: 25.5 untuk 25.5%</li>
                            <li>Range nilai: 0 - 100</li>
                            <li>Setiap jenis produk hanya bisa memiliki satu parameter</li>
                        </ul>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('admin.mst_parameter.index') }}" 
                       class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                        {{ isset($paramater->id) ? 'Update' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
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
