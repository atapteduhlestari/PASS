<x-app-layout>
   <x-slot name="header">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-md">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h2 class="font-bold text-xl text-gray-800">
                Buat Penawaran dari Pipeline
            </h2>
            <p class="text-sm text-gray-500">Konversi pipeline menjadi penawaran</p>
        </div>
    </div>
</x-slot>

    <div class="py-8 px-4">
        <div class="max-w-7xl mx-auto">
            <form action="{{ route('penawaran.store-from-pipeline') }}" method="POST" id="penawaranForm">
                @csrf
                
                {{-- Hidden inputs --}}
                <input type="hidden" name="pipeline_id" value="{{ $pipeline->id }}">
                <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                <input type="hidden" name="pipeline_code" value="{{ $pipeline->pipeline_code }}">
                <input type="hidden" name="pipeline_name" value="{{ $pipeline->pipeline_name }}">

                <style>
                    .produk-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    min-width: 1300px; /* Lebar minimal tabel */
}

.kode-produk {
    width: 120px;
    min-width: 120px;
}

.produk-nama {
    width: 250px;
    min-width: 200px;
}

.kategori, .tipe-produk-display {
    width: 120px;
    min-width: 100px;
}

.unit-produk {
    width: 100px;
    min-width: 80px;
}

.harga-price-list-display {
    width: 150px;
    min-width: 130px;
    background: #f8fafc;
}

.qty-input {
    width: 100px;
    min-width: 80px;
}

.diskon-group {
    display: flex;
    align-items: center;
    gap: 6px;
    min-width: 200px;
}

.diskon-persen-produk {
    width: 80px;
    min-width: 70px;
}

.diskon-rupiah-produk-display {
    width: 130px;
    min-width: 110px;
}

.total-display {
    width: 150px;
    min-width: 130px;
    background: #f8fafc;
    font-weight: 600;
    color: #1d4ed8;
}

/* Kolom HPP baru */
.hpp-display {
    width: 130px;
    min-width: 110px;
    background: #fef3c7;
    color: #92400e;
    font-weight: 600;
}

/* Container tabel dengan scroll horizontal */
.table-container {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    margin-top: 16px;
}
                    /* CSS Styles */
                    .modal-aksesoris {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    z-index: 1100;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-aksesoris-content {
    background: white;
    border-radius: 16px;
    width: 90%;
    max-width: 900px;
    max-height: 80vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.modal-aksesoris-content .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 20px;
    border-bottom: 1px solid #e2e8f0;
}

.modal-aksesoris-content .modal-body {
    padding: 20px;
    overflow-y: auto;
    flex: 1;
}

.modal-aksesoris-content .modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    padding: 16px 20px;
    border-top: 1px solid #e2e8f0;
}

.aksesoris-table {
    width: 100%;
    border-collapse: collapse;
}

.aksesoris-table th,
.aksesoris-table td {
    padding: 10px 8px;
    text-align: left;
    border-bottom: 1px solid #f1f5f9;
}

.aksesoris-table th {
    background: #f8fafc;
    font-weight: 600;
    font-size: 12px;
}

.info-box {
    background: #eff6ff;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 16px;
    font-size: 13px;
    color: #1e40af;
}

.btn-generate-aksesoris {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: #8b5cf6;
    color: white;
    font-size: 11px;
    font-weight: 600;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-generate-aksesoris:hover {
    background: #7c3aed;
}

.spinner {
    display: inline-block;
    width: 14px;
    height: 14px;
    border: 2px solid white;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 0.6s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }

                    /* Section Styles */
                    .so-section {
                        background: #ffffff;
                        border: 1px solid #e2e8f0;
                        border-radius: 16px;
                        padding: 24px;
                        margin-bottom: 24px;
                        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
                        transition: box-shadow 0.2s ease;
                    }

                    .so-section:hover {
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                    }

                    .so-section-header {
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        margin-bottom: 24px;
                        padding-bottom: 16px;
                        border-bottom: 2px solid #f1f5f9;
                    }

                    .so-section-icon {
                        width: 40px;
                        height: 40px;
                        border-radius: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        flex-shrink: 0;
                    }

                    .icon-blue {
                        background: #e0f2fe;
                        color: #0369a1;
                    }

                    .icon-green {
                        background: #dcfce7;
                        color: #166534;
                    }

                    .icon-yellow {
                        background: #fef9c3;
                        color: #854d0e;
                    }

                    .icon-gray {
                        background: #f1f5f9;
                        color: #334155;
                    }

                    .icon-purple {
                        background: #f3e8ff;
                        color: #6b21a5;
                    }

                    .so-section-title {
                        font-size: 16px;
                        font-weight: 700;
                        color: #1e293b;
                        margin: 0;
                    }

                    .so-section-subtitle {
                        font-size: 12px;
                        color: #94a3b8;
                        margin-top: 2px;
                    }

                    /* Form Grid */
                    .form-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                        gap: 20px;
                    }

                    .form-field {
                        display: flex;
                        flex-direction: column;
                    }

                    .form-field.full-width {
                        grid-column: 1 / -1;
                    }

                    /* Financial Grid */
                    .financial-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                        gap: 20px;
                    }

                    .financial-item {
                        display: flex;
                        flex-direction: column;
                    }

                    .financial-item.full-width {
                        grid-column: 1 / -1;
                    }

                    /* Form Elements */
                    .so-label {
                        display: block;
                        font-size: 12px;
                        font-weight: 600;
                        color: #475569;
                        margin-bottom: 6px;
                        letter-spacing: 0.3px;
                        text-transform: uppercase;
                    }

                    .req {
                        color: #ef4444;
                        margin-left: 2px;
                    }

                    .so-input {
                        width: 100%;
                        height: 42px;
                        padding: 0 14px;
                        border: 1.5px solid #e2e8f0;
                        border-radius: 10px;
                        font-size: 14px;
                        color: #1e293b;
                        background: #ffffff;
                        transition: all 0.2s ease;
                        outline: none;
                    }

                    .so-input:focus {
                        border-color: #3b82f6;
                        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
                    }

                    .so-input.readonly,
                    .so-input[readonly] {
                        background: #f8fafc;
                        color: #64748b;
                        cursor: default;
                        border-color: #e2e8f0;
                    }

                    .so-textarea {
                        width: 100%;
                        padding: 10px 14px;
                        border: 1.5px solid #e2e8f0;
                        border-radius: 10px;
                        font-size: 14px;
                        resize: vertical;
                        min-height: 80px;
                        outline: none;
                        font-family: inherit;
                        transition: all 0.2s ease;
                    }

                    .so-textarea:focus {
                        border-color: #3b82f6;
                        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
                    }

                    .so-select {
                        width: 100%;
                        height: 42px;
                        padding: 0 32px 0 14px;
                        border: 1.5px solid #e2e8f0;
                        border-radius: 10px;
                        font-size: 14px;
                        background: #ffffff;
                        appearance: none;
                        cursor: pointer;
                        outline: none;
                        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%2364748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>');
                        background-repeat: no-repeat;
                        background-position: right 12px center;
                    }

                    .so-select:focus {
                        border-color: #3b82f6;
                        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
                    }

                    .jumlah-display {
                        background: #eff6ff;
                        border-color: #bfdbfe !important;
                        color: #1d4ed8;
                        font-weight: 700;
                    }

                    .total-display-final {
                        background: #dbeafe;
                        border-color: #93c5fd !important;
                        color: #1e3a8a;
                        font-weight: 800;
                        font-size: 16px;
                    }

                    /* Buttons */
                    .btn-primary {
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        padding: 8px 20px;
                        background: #3b82f6;
                        color: white;
                        font-size: 13px;
                        font-weight: 600;
                        border: none;
                        border-radius: 10px;
                        cursor: pointer;
                        transition: all 0.2s ease;
                        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
                    }

                    .btn-primary:hover {
                        background: #2563eb;
                        transform: translateY(-1px);
                        box-shadow: 0 4px 8px rgba(59, 130, 246, 0.2);
                    }

                    .btn-primary:active {
                        transform: translateY(0);
                    }

                    .btn-add-row {
                        padding: 8px 16px;
                        background: #10b981;
                        color: white;
                        font-size: 13px;
                        font-weight: 600;
                        border: none;
                        border-radius: 8px;
                        cursor: pointer;
                        transition: all 0.2s ease;
                    }

                    .btn-add-row:hover {
                        background: #059669;
                        transform: translateY(-1px);
                    }

                    .btn-pilih-produk {
                        padding: 6px 14px;
                        background: #10b981;
                        color: white;
                        font-size: 12px;
                        font-weight: 600;
                        border: none;
                        border-radius: 6px;
                        cursor: pointer;
                        transition: all 0.2s ease;
                    }

                    .btn-pilih-produk:hover {
                        background: #059669;
                    }

                    .btn-pilih-aksesoris {
                        padding: 6px 14px;
                        background: #8b5cf6;
                        color: white;
                        font-size: 12px;
                        font-weight: 600;
                        border: none;
                        border-radius: 6px;
                        cursor: pointer;
                        transition: all 0.2s ease;
                    }

                    .btn-pilih-aksesoris:hover {
                        background: #7c3aed;
                    }

                    .remove-row {
                        background: none;
                        border: none;
                        cursor: pointer;
                        color: #ef4444;
                        transition: all 0.2s ease;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                    }

                    .remove-row:hover {
                        color: #dc2626;
                        transform: scale(1.1);
                    }

                    .action-buttons {
                        display: flex;
                        justify-content: flex-end;
                        gap: 12px;
                        margin-top: 32px;
                    }

                    .btn-cancel {
                        padding: 10px 24px;
                        background: #6b7280;
                        color: white;
                        font-size: 14px;
                        font-weight: 600;
                        border: none;
                        border-radius: 12px;
                        cursor: pointer;
                        text-decoration: none;
                        transition: all 0.2s ease;
                        display: inline-block;
                    }

                    .btn-cancel:hover {
                        background: #4b5563;
                        transform: translateY(-1px);
                    }

                    .btn-submit {
                        padding: 10px 28px;
                        background: #3b82f6;
                        color: white;
                        font-size: 14px;
                        font-weight: 600;
                        border: none;
                        border-radius: 12px;
                        cursor: pointer;
                        transition: all 0.2s ease;
                    }

                    .btn-submit:hover {
                        background: #2563eb;
                        transform: translateY(-1px);
                        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
                    }

                    /* Table Styles */
                    .table-container {
                        overflow-x: auto;
                        border-radius: 12px;
                        border: 1px solid #e2e8f0;
                    }

                    .produk-table {
                        width: 100%;
                        border-collapse: collapse;
                        font-size: 13px;
                    }

                    .produk-table thead {
                        background: #f8fafc;
                        border-bottom: 1px solid #e2e8f0;
                    }

                    .produk-table th {
                        padding: 12px 8px;
                        text-align: left;
                        font-weight: 600;
                        color: #475569;
                        font-size: 12px;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    }

                    .produk-table td {
                        padding: 8px;
                        border-bottom: 1px solid #f1f5f9;
                    }

                    .produk-table tbody tr:hover {
                        background: #fafbff;
                    }

                    .produk-table input {
                        width: 100%;
                        padding: 6px 8px;
                        border: 1px solid #e2e8f0;
                        border-radius: 6px;
                        font-size: 12px;
                        transition: all 0.2s ease;
                    }

                    .produk-table input:focus {
                        outline: none;
                        border-color: #3b82f6;
                        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
                    }

                    .produk-table input[readonly] {
                        background: #f8fafc;
                        color: #64748b;
                    }

                    .kode-produk {
                        width: 100px;
                    }

                    .produk-nama {
                        width: 180px;
                    }

                    .kategori, .tipe-produk {
                        width: 100px;
                    }

                    .unit-produk {
                        width: 80px;
                    }

                    .harga-price-list-display, .total-display {
                        width: 130px;
                        background: #f8fafc;
                    }

                    .qty-input {
                        width: 80px;
                    }

                    .diskon-group {
                        display: flex;
                        align-items: center;
                        gap: 6px;
                    }

                    .diskon-persen-produk {
                        width: 70px;
                    }

                    .diskon-rupiah-produk-display {
                        width: 110px;
                    }

                    .separator {
                        color: #94a3b8;
                        font-size: 12px;
                    }

                    /* Tab Styles untuk Produk & Aksesoris */
                    .product-tabs {
                        display: flex;
                        gap: 8px;
                        margin-bottom: 20px;
                        border-bottom: 1px solid #e2e8f0;
                        padding-bottom: 12px;
                    }

                    .tab-button {
                        padding: 8px 20px;
                        background: #f1f5f9;
                        border: none;
                        border-radius: 8px;
                        cursor: pointer;
                        font-size: 13px;
                        font-weight: 600;
                        color: #64748b;
                        transition: all 0.2s ease;
                    }

                    .tab-button.active {
                        background: #3b82f6;
                        color: white;
                    }

                    .tab-button:hover:not(.active) {
                        background: #e2e8f0;
                    }

                    .tab-content {
                        display: none;
                    }

                    .tab-content.active {
                        display: block;
                    }

                    /* Modal Styles */
                    .modal {
                        position: fixed;
                        inset: 0;
                        background: rgba(0, 0, 0, 0.5);
                        backdrop-filter: blur(4px);
                        overflow-y: auto;
                        z-index: 1000;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    }

                    .modal-content {
                        position: relative;
                        background: white;
                        border-radius: 20px;
                        width: 90%;
                        max-width: 1100px;
                        max-height: 85vh;
                        display: flex;
                        flex-direction: column;
                        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                        animation: modalSlideIn 0.2s ease;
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

                    .modal-header {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        padding: 20px 24px;
                        border-bottom: 1px solid #e2e8f0;
                    }

                    .modal-title {
                        font-size: 18px;
                        font-weight: 700;
                        color: #1e293b;
                        margin: 0;
                    }

                    .modal-close {
                        background: none;
                        border: none;
                        cursor: pointer;
                        color: #94a3b8;
                        transition: color 0.2s ease;
                    }

                    .modal-close:hover {
                        color: #475569;
                    }

                    .modal-filters {
                        display: flex;
                        gap: 12px;
                        padding: 16px 24px;
                        background: #f8fafc;
                        border-bottom: 1px solid #e2e8f0;
                    }

                    .search-input {
                        flex: 1;
                        padding: 10px 14px;
                        border: 1px solid #e2e8f0;
                        border-radius: 10px;
                        font-size: 14px;
                        outline: none;
                        transition: all 0.2s ease;
                    }

                    .search-input:focus {
                        border-color: #3b82f6;
                        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
                    }

                    .filter-select {
                        width: 200px;
                        padding: 10px 14px;
                        border: 1px solid #e2e8f0;
                        border-radius: 10px;
                        font-size: 14px;
                        background: white;
                        cursor: pointer;
                        outline: none;
                    }

                    .filter-select:focus {
                        border-color: #3b82f6;
                    }

                    .modal-body {
                        padding: 20px 24px;
                        overflow-y: auto;
                        flex: 1;
                    }

                    .produk-list-table {
                        width: 100%;
                        border-collapse: collapse;
                    }

                    .produk-list-table thead {
                        background: #f8fafc;
                        position: sticky;
                        top: 0;
                    }

                    .produk-list-table th {
                        padding: 12px 8px;
                        text-align: left;
                        font-weight: 600;
                        color: #475569;
                        font-size: 12px;
                        text-transform: uppercase;
                        border-bottom: 1px solid #e2e8f0;
                    }

                    .produk-list-table td {
                        padding: 10px 8px;
                        border-bottom: 1px solid #f1f5f9;
                        font-size: 13px;
                    }

                    .produk-list-table tbody tr:hover {
                        background: #fafbff;
                    }

                    /* Badge */
                    .badge-main {
                        background: #10b981;
                        color: white;
                        padding: 2px 8px;
                        border-radius: 12px;
                        font-size: 10px;
                        font-weight: 600;
                    }

                    .badge-aksesoris {
                        background: #8b5cf6;
                        color: white;
                        padding: 2px 8px;
                        border-radius: 12px;
                        font-size: 10px;
                        font-weight: 600;
                    }

                    .badge-jasa {
                        background: #f59e0b;
                        color: white;
                        padding: 2px 8px;
                        border-radius: 12px;
                        font-size: 10px;
                        font-weight: 600;
                    }

                    /* Responsive */
                    @media (max-width: 768px) {
                        .so-section {
                            padding: 16px;
                        }

                        .form-grid {
                            grid-template-columns: 1fr;
                            gap: 16px;
                        }

                        .financial-grid {
                            grid-template-columns: 1fr;
                        }

                        .modal-content {
                            width: 95%;
                            max-height: 90vh;
                        }

                        .modal-filters {
                            flex-direction: column;
                        }

                        .filter-select {
                            width: 100%;
                        }

                        .table-container {
                            overflow-x: scroll;
                        }

                        .produk-table {
                            min-width: 900px;
                        }
                    }
                </style>

                {{-- ===== IDENTITAS PENAWARAN ===== --}}
                <div class="so-section">
                    <div class="so-section-header">
                        <div class="so-section-icon icon-blue">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="so-section-title">Identitas Penawaran</h3>
                            <p class="so-section-subtitle">Nomor, tanggal, dan informasi dasar penawaran</p>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-field">
                            <label class="so-label">Tanggal Penawaran <span class="req">*</span></label>
                            <input type="date" name="tanggal_penawaran" value="{{ date('Y-m-d') }}" class="so-input" required>
                        </div>
                        <div class="form-field">
                            <label class="so-label">Tipe Penawaran</label>
                            <select name="tipe" id="tipe" class="so-select" onchange="updateNoPenawaran()">
                                <option value="">-- Pilih --</option>
                                <option value="Q1" selected>Q1</option>
                                <option value="Q2">Q2</option>
                                <option value="Q3">Q3</option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label class="so-label">Revisi</label>
                            <input type="text" name="revisi" id="revisi" value="-" class="so-input" placeholder="Contoh: Revisi 1">
                        </div>
                        <div class="form-field">
                            <label class="so-label">No Penawaran <span class="req">*</span></label>
                            <input type="text" name="no_penawaran" id="no_penawaran" value="{{ $noPenawaran }}" class="so-input readonly" readonly required>
                        </div>
                      <div class="form-field">
    <label class="so-label">Kode Wilayah <span class="req">*</span></label>
    <input type="text" id="kode_wilayah" value="{{ $kodeWilayah }} - {{ $namaWilayah }}, {{ $namaProvinsi }}" class="so-input readonly" readonly required>
    <input type="hidden" name="kode_wilayah" value="{{ $kodeWilayah }}">
</div>
                    </div>
                </div>
<input type="hidden" name="projectreg_id" value="{{ $projectregId ?? '' }}">
                {{-- ===== IDENTITAS PROYEK ===== --}}
                <div class="so-section">
                    <div class="so-section-header">
                        <div class="so-section-icon icon-green">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="so-section-title">Identitas Proyek</h3>
                            <p class="so-section-subtitle">Informasi proyek dari pipeline</p>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-field">
                            <label class="so-label">No Proyek <span class="req">*</span></label>
                            <input type="text" name="no_proyek" value="{{ $pipeline->pipeline_code }}" class="so-input readonly" readonly required>
                        </div>
                        <div class="form-field">
                            <label class="so-label">Nama Proyek <span class="req">*</span></label>
                            <input type="text" name="nama_proyek" value="{{ $pipeline->pipeline_name }}" class="so-input readonly" readonly required>
                        </div>
                       <div class="form-field">
    <label class="so-label">Info Proyek</label>
    <input type="text" name="info_proyek" value="@php
        $infoProyek = $pipeline->projectreg_type ?? '-';
        if ($infoProyek == 'O') $infoProyek = 'Other';
        if ($infoProyek == 'B') $infoProyek = 'BCI Asia';
        if ($infoProyek == 'L') $infoProyek = 'LPSE';
        if ($infoProyek == 'W') $infoProyek = 'Website';
        if ($infoProyek == 'S') $infoProyek = 'Sosial Media';
        echo $infoProyek;
    @endphp" class="so-input readonly" readonly>
</div>
                        <div class="form-field full-width">
                            <label class="so-label">Perihal <span class="req">*</span></label>
                            <textarea name="perihal" rows="2" class="so-textarea" required>{{ $pipeline->pipeline_name }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- ===== INFORMASI CUSTOMER ===== --}}
<div class="so-section">
    <div class="so-section-header">
        <div class="so-section-icon icon-yellow">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <div>
            <h3 class="so-section-title">Informasi Customer</h3>
            <p class="so-section-subtitle">Data customer dari pipeline</p>
        </div>
    </div>
    <div class="form-grid">
        <div class="form-field full-width">
            <label class="so-label">Kepada <span class="req">*</span></label>
            <input type="text" name="kepada_display" value="{{ $customer->company_name ?? $customer->customer_name }}" class="so-input readonly" readonly>
            <input type="hidden" name="kepada" value="{{ $customer->id }}">
        </div>
        <div class="form-field">
            <label class="so-label">UP <span class="req">*</span></label>
            <input type="text" name="up" value="{{ $customer->customer_name ?? '' }}" class="so-input" required  readonly>
        </div>
        <div class="form-field">
            <label class="so-label">Nomor HP <span class="req">*</span></label>
            <input type="text" name="nomor_hp" value="{{ $customer->phone ?? '' }}" class="so-input" required readonly>
        </div>
        <div class="form-field">
            <label class="so-label">NPWP</label>
            <input type="text" name="npwp" value="{{ $customer->npwp ?? '' }}" class="so-input" placeholder="Contoh: 01.234.567.8-123.000" readonly>
        </div>
        <div class="form-field full-width">
            <label class="so-label">Alamat <span class="req">*</span></label>
            <textarea name="alamat" rows="2" class="so-textarea" required>{{ $customer->address ?? '' }}</textarea>
        </div>
    </div>
</div>

                {{-- ===== DETAIL PRODUK & AKSESORIS ===== --}}
                <div class="so-section">
                    <div class="so-section-header">
                        <div class="so-section-icon icon-purple">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="so-section-title">Detail Produk & Aksesoris</h3>
                            <p class="so-section-subtitle">Daftar produk utama dan aksesoris yang ditawarkan</p>
                        </div>
                        <div class="ml-auto">
                            <button type="button" onclick="openModal()" class="btn-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Pilih Produk / Aksesoris
                            </button>
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <table class="produk-table" id="produk-table">
<thead>
    <tr>
        <th>Kode</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Tipe</th>
        <th>Unit</th>
        <th>Harga Jual</th>
        <th>HPP</th>
        <th>Qty</th>
        <th>Diskon</th>
        <th>Total</th>
        <th>Generate</th>
        <th>Aksi</th>
    </tr>
</thead>
<tbody id="produk-body">
    <tr class="produk-row">
        <td>
            <input type="text" name="kode_produk[]" class="kode-produk" readonly placeholder="Kode">
            <input type="hidden" name="produk_id[]" class="produk-id">
            <input type="hidden" name="harga_pokok_produk[]" class="harga-pokok-hidden">
            <input type="hidden" name="tipe_produk_item[]" class="tipe-produk-item-hidden">
        </td>
        <td><input type="text" name="produk_nama[]" class="produk-nama" readonly placeholder="Nama produk"></td>
        <td><input type="text" name="kategori[]" class="kategori" readonly placeholder="Kategori"></td>
        <td><input type="text" name="tipe_produk_display[]" class="tipe-produk-display" readonly placeholder="Tipe"></td>
        <td><input type="text" name="unit_produk[]" class="unit-produk" readonly placeholder="Satuan"></td>
        <td class="px-4 py-2">
            <input type="text" name="harga_price_list_display[]" class="harga-price-list-display" readonly>
            <input type="hidden" name="harga_price_list[]" class="harga-price-list-hidden">
        </td>
        <td class="px-4 py-2">
            <input type="text" name="hpp_display[]" class="hpp-display" readonly>
            <input type="hidden" name="hpp[]" class="hpp-hidden">
        </td>
        <td><input type="number" name="qty[]" class="qty-input" min="1" value="1" required></td>
        <td>
            <div class="diskon-group">
                <input type="number" name="diskon_persen_produk[]" class="diskon-persen-produk" min="0" max="100" step="0.01" value="0" placeholder="%">
                <span class="separator">/</span>
                <input type="text" name="diskon_rupiah_produk_display[]" class="diskon-rupiah-produk-display" value="Rp 0" placeholder="Rp">
                <input type="hidden" name="diskon_rupiah_produk[]" class="diskon-rupiah-produk-hidden">
            </div>
        </td>
        <input type="hidden" name="harga_setelah_diskon_per_unit[]" class="harga-setelah-diskon-per-unit-hidden">
        <td>
            <input type="text" name="total_display[]" class="total-display" readonly>
            <input type="hidden" name="total[]" class="total-hidden">
        </td>
        
        <td>
            <button type="button" class="btn-generate-aksesoris" style="display: none;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Generate Aksesoris
            </button>
        </td>
        <td>
            <button type="button" class="remove-row">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </td>
    </tr>
</tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="10">
                                        <button type="button" id="tambah-produk" class="btn-add-row hidden">+ Tambah Baris</button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- ===== INFORMASI KEUANGAN ===== --}}
                <div class="so-section">
                    <div class="so-section-header">
                        <div class="so-section-icon icon-blue">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="so-section-title">Informasi Nilai Penawaran</h3>
                            <p class="so-section-subtitle">Detail Total Harga</p>
                        </div>
                    </div>
                    <div class="financial-grid">
                        <div class="financial-item">
                            <label class="so-label">Sub Total</label>
                            <input type="text" name="sub_total_display" value="Rp 0" class="so-input jumlah-display" id="sub_total_display" readonly>
                            <input type="hidden" name="sub_total" id="sub_total" value="0">
                        </div>
                        <div class="financial-item">
                            <label class="so-label">Diskon</label>
                            <input type="text" name="diskon_display" value="Rp 0" class="so-input" id="diskon_display">
                            <input type="hidden" name="diskon" id="diskon" value="0">
                        </div>
                        <div class="financial-item">
                            <label class="so-label">Harga Setelah Diskon</label>
                            <input type="text" name="harga_setelah_diskon_display" value="Rp 0" class="so-input jumlah-display" id="harga_setelah_diskon_display" readonly>
                            <input type="hidden" name="harga_setelah_diskon" id="harga_setelah_diskon" value="0">
                        </div>
                        <div class="financial-item">
                            <label class="so-label">PPN (11%)</label>
                            <input type="text" name="ppn_display" value="Rp 0" class="so-input jumlah-display" id="ppn_display" readonly>
                            <input type="hidden" name="ppn" id="ppn" value="0">
                        </div>
                        <div class="financial-item full-width">
                            <label class="so-label">Total Harga</label>
                            <input type="text" name="total_harga_display" value="Rp 0" class="so-input total-display-final" id="total_harga_display" readonly>
                            <input type="hidden" name="total_harga" id="total_harga" value="0">
                        </div>
                        <div class="financial-item full-width">
                            <label class="so-label">Catatan</label>
                           <textarea name="catatan" rows="6" class="so-textarea w-full p-3 border rounded-lg" placeholder="Catatan tambahan untuk penawaran..."></textarea>
                        </div>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="action-buttons">
                    <a href="{{ route('pipeline.show', $pipeline->slug) }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Penawaran</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL PRODUK & AKSESORIS ===== --}}
    <div id="produkModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Pilih Produk / Aksesoris</h3>
                <button type="button" onclick="closeModal()" class="modal-close">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            {{-- Tab Navigation --}}
            <div class="modal-filters">
                <div class="product-tabs" style="width: 100%;">
                    <button type="button" class="tab-button active" onclick="switchTab('main')">Main Product</button>
                    <button type="button" class="tab-button" onclick="switchTab('aksesoris')">Aksesoris</button>
                    <button type="button" class="tab-button" onclick="switchTab('jasa')">Jasa</button>
                </div>
            </div>
            
            <div class="modal-filters" style="border-top: none;">
                <input type="text" id="searchProduk" placeholder="Cari produk / aksesoris..." class="search-input">
            </div>
            
            <div class="modal-body">
                {{-- Tab Main Product --}}
                <div id="tab-main" class="tab-content active">
                    <table class="produk-list-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Unit</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="produk-list-main">
                            @foreach($products as $product)
                                @if(($product->tipe_produk ?? 'main') == 'main')
                                <tr class="produk-item" data-tipe="main" data-kategori="{{ $product->category->category_name ?? '' }}">
                                    <td>{{ $product->kode_produk }}</td>
                                    <td>{{ $product->nama_produk }}</td>
                                    <td>{{ $product->category->category_name ?? '-' }}</td>
                                    <td>{{ $product->unitData->unit_name ?? '-' }}</td>
                                    <td>Rp {{ number_format($product->harga_price_list, 0, ',', '.') }}</td>
                                    <td>
                                        <button type="button" onclick="pilihProduk({{ $product->id }}, '{{ addslashes($product->nama_produk) }}', {{ $product->harga_price_list }}, '{{ addslashes($product->kode_produk) }}', '{{ addslashes($product->category->category_name ?? '') }}', 'main', '{{ addslashes($product->unitData->unit_name ?? '') }}', {{ $product->harga_pokok_pembelian ?? 0 }})" class="btn-pilih-produk">
                                            Pilih
                                        </button>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Tab Aksesoris --}}
                <div id="tab-aksesoris" class="tab-content">
                    <table class="produk-list-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Aksesoris</th>
                                <th>Kategori</th>
                                <th>Unit</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="produk-list-aksesoris">
                            @foreach($products as $product)
                                @if(($product->tipe_produk ?? '') == 'aksesoris')
                                <tr class="produk-item" data-tipe="aksesoris" data-kategori="{{ $product->category->category_name ?? '' }}">
                                    <td>{{ $product->kode_produk }}</td>
                                    <td>{{ $product->nama_produk }}</td>
                                    <td>{{ $product->category->category_name ?? '-' }}</td>
                                    <td>{{ $product->unitData->unit_name ?? '-' }}</td>
                                    <td>Rp {{ number_format($product->harga_price_list, 0, ',', '.') }}</td>
                                    <td>
                                        <button type="button" onclick="pilihProduk({{ $product->id }}, '{{ addslashes($product->nama_produk) }}', {{ $product->harga_price_list }}, '{{ addslashes($product->kode_produk) }}', '{{ addslashes($product->category->category_name ?? '') }}', 'aksesoris', '{{ addslashes($product->unitData->unit_name ?? '') }}', {{ $product->harga_pokok_pembelian ?? 0 }})" class="btn-pilih-aksesoris">
                                            Pilih Aksesoris
                                        </button>
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Tab Jasa --}}
                <div id="tab-jasa" class="tab-content">
                    <table class="produk-list-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Jasa</th>
                                <th>Kategori</th>
                                <th>Unit</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="produk-list-jasa">
                            @foreach($products as $product)
                                @if(($product->tipe_produk ?? '') == 'jasa')
                                <tr class="produk-item" data-tipe="jasa" data-kategori="{{ $product->category->category_name ?? '' }}">
                                    <td>{{ $product->kode_produk }}</td>
                                    <td>{{ $product->nama_produk }}</td>
                                    <td>{{ $product->category->category_name ?? '-' }}</td>
                                    <td>{{ $product->unitData->unit_name ?? '-' }}</td>
                                    <td>Rp {{ number_format($product->harga_price_list, 0, ',', '.') }}</td>
                                    <td>
                                        <button type="button" onclick="pilihProduk({{ $product->id }}, '{{ addslashes($product->nama_produk) }}', {{ $product->harga_price_list }}, '{{ addslashes($product->kode_produk) }}', '{{ addslashes($product->category->category_name ?? '') }}', 'jasa', '{{ addslashes($product->unitData->unit_name ?? '') }}', {{ $product->harga_pokok_pembelian ?? 0 }})" class="btn-pilih-produk" style="background: #f59e0b;">
                                            Pilih Jasa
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
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Format Rupiah
        function formatRupiah(angka) {
            if (!angka && angka !== 0) return 'Rp 0';
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(angka));
        }

        function parseRupiah(value) {
            return parseInt(value.replace(/[^\d]/g, '')) || 0;
        }

        function formatInputRupiah(input) {
            let nilai = input.value.replace(/[^\d]/g, '');
            let angka = parseInt(nilai) || 0;
            const hiddenId = input.id.replace('_display', '');
            const hiddenInput = document.getElementById(hiddenId);
            if (hiddenInput) hiddenInput.value = angka;
            input.value = angka > 0 ? 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
            if (hiddenId === 'diskon') calculateTotals();
        }

        // Tab Switching
        function switchTab(tab) {
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });
            
            document.getElementById(`tab-${tab}`).classList.add('active');
            
            if (tab === 'main') {
                document.querySelector('.tab-button:first-child').classList.add('active');
            } else if (tab === 'aksesoris') {
                document.querySelectorAll('.tab-button')[1].classList.add('active');
            } else if (tab === 'jasa') {
                document.querySelectorAll('.tab-button')[2].classList.add('active');
            }
        }

        // Modal
        function openModal() {
            document.getElementById('produkModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('produkModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Cek duplikasi produk
        function cekProdukSudahAda(produkId) {
            const semuaProdukId = document.querySelectorAll('.produk-id');
            for (let input of semuaProdukId) {
                if (input.value == produkId) return true;
            }
            return false;
        }

        // Pilih produk
        function pilihProduk(id, nama, harga, kode, kategori, tipe, unit, hargaPokok) {
            if (cekProdukSudahAda(id)) {
                alert(`"${nama}" sudah ditambahkan!`);
                closeModal();
                return;
            }
            
            const produkRows = document.querySelectorAll('.produk-row');
            let targetRow = null;
            
            for (let r of produkRows) {
                if (!r.querySelector('.produk-nama').value) {
                    targetRow = r;
                    break;
                }
            }
            
            if (!targetRow) {
                document.getElementById('tambah-produk').click();
                setTimeout(() => {
                    const lastRow = document.querySelector('#produk-body tr:last-child');
                    if (lastRow) isiDataProduk(lastRow, id, nama, harga, kode, kategori, tipe, unit, hargaPokok);
                }, 100);
            } else {
                isiDataProduk(targetRow, id, nama, harga, kode, kategori, tipe, unit, hargaPokok);
            }
            
            closeModal();
        }

        function isiDataProduk(row, id, nama, harga, kode, kategori, tipe, unit, hargaPokok) {
            row.querySelector('.produk-id').value = id;
            row.querySelector('.kode-produk').value = kode || '';
            row.querySelector('.produk-nama').value = nama;
            row.querySelector('.kategori').value = kategori || '-';
            row.querySelector('.tipe-produk-display').value = tipe || '-';
            row.querySelector('.tipe-produk-item-hidden').value = tipe || 'main';
            row.querySelector('.unit-produk').value = unit || '-';
            row.querySelector('.harga-price-list-display').value = formatRupiah(harga);
            row.querySelector('.harga-price-list-hidden').value = harga;
            row.querySelector('.harga-pokok-hidden').value = hargaPokok || 0;
            row.querySelector('.diskon-persen-produk').value = 0;
            row.querySelector('.diskon-rupiah-produk-display').value = 'Rp 0';
            row.querySelector('.diskon-rupiah-produk-hidden').value = 0;
            row.querySelector('.harga-setelah-diskon-per-unit-hidden').value = harga;
            
            // Set badge color based on type
            const tipeCell = row.querySelector('.tipe-produk-display');
            if (tipe === 'aksesoris') {
                tipeCell.style.color = '#8b5cf6';
                tipeCell.style.fontWeight = '600';
            } else if (tipe === 'jasa') {
                tipeCell.style.color = '#f59e0b';
                tipeCell.style.fontWeight = '600';
            } else {
                tipeCell.style.color = '#10b981';
                tipeCell.style.fontWeight = '600';
            }
            
            const qty = parseFloat(row.querySelector('.qty-input').value) || 1;
            const total = qty * harga;
            row.querySelector('.total-display').value = formatRupiah(total);
            row.querySelector('.total-hidden').value = total;
            
            updateGrandTotal();
        }

        function hitungDiskonProduk(row) {
    const harga = parseFloat(row.querySelector('.harga-price-list-hidden').value) || 0;
    const qty = parseFloat(row.querySelector('.qty-input').value) || 1;
    const subtotal = harga * qty;
    
    let diskonPersen = parseFloat(row.querySelector('.diskon-persen-produk').value) || 0;
    let diskonRupiah = parseFloat(row.querySelector('.diskon-rupiah-produk-hidden').value) || 0;
    
    const active = document.activeElement;
    
    if (active === row.querySelector('.diskon-persen-produk')) {
        // Diskon persen: persen dari subtotal
        diskonPersen = Math.min(Math.max(diskonPersen, 0), 100);
        diskonRupiah = subtotal * (diskonPersen / 100);
        row.querySelector('.diskon-rupiah-produk-hidden').value = diskonRupiah;
        row.querySelector('.diskon-rupiah-produk-display').value = diskonRupiah > 0 ? formatRupiah(diskonRupiah) : 'Rp 0';
    } else if (active === row.querySelector('.diskon-rupiah-produk-display')) {
        // Diskon rupiah: total diskon untuk semua qty
        if (diskonRupiah > subtotal) diskonRupiah = subtotal;
        // Hitung persen berdasarkan subtotal
        diskonPersen = subtotal > 0 ? (diskonRupiah / subtotal) * 100 : 0;
        row.querySelector('.diskon-persen-produk').value = diskonPersen.toFixed(2);
    }
    
    // Total setelah diskon = subtotal - total diskon
    let totalSetelahDiskon = Math.max(subtotal - diskonRupiah, 0);
    
    // Harga per unit setelah diskon
    let hargaPerUnit = totalSetelahDiskon / qty;
    
    row.querySelector('.harga-setelah-diskon-per-unit-hidden').value = hargaPerUnit;
    row.querySelector('.total-display').value = formatRupiah(totalSetelahDiskon);
    row.querySelector('.total-hidden').value = totalSetelahDiskon;
    
    updateGrandTotal();
}

        function updateGrandTotal() {
            let subtotal = 0;
            document.querySelectorAll('.total-hidden').forEach(input => {
                subtotal += parseFloat(input.value) || 0;
            });
            
            document.getElementById('sub_total').value = subtotal;
            document.getElementById('sub_total_display').value = formatRupiah(subtotal);
            calculateTotals();
        }

        function calculateTotals() {
            const subTotal = parseFloat(document.getElementById('sub_total').value) || 0;
            const diskon = parseFloat(document.getElementById('diskon').value) || 0;
            const afterDiscount = Math.max(subTotal - diskon, 0);
            
            document.getElementById('harga_setelah_diskon').value = afterDiscount;
            document.getElementById('harga_setelah_diskon_display').value = formatRupiah(afterDiscount);
            
            const ppn = afterDiscount * 0.11;
            document.getElementById('ppn').value = ppn;
            document.getElementById('ppn_display').value = formatRupiah(ppn);
            
            const total = afterDiscount + ppn;
            document.getElementById('total_harga').value = total;
            document.getElementById('total_harga_display').value = formatRupiah(total);
        }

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

        // Filter produk di modal
        function filterProduk() {
            const searchValue = document.getElementById('searchProduk')?.value.toLowerCase() || '';
            const kategoriValue = document.getElementById('filterKategori')?.value || '';
            const activeTab = document.querySelector('.tab-content.active').id;
            
            let produkList = [];
            if (activeTab === 'tab-main') {
                produkList = document.querySelectorAll('#produk-list-main tr');
            } else if (activeTab === 'tab-aksesoris') {
                produkList = document.querySelectorAll('#produk-list-aksesoris tr');
            } else if (activeTab === 'tab-jasa') {
                produkList = document.querySelectorAll('#produk-list-jasa tr');
            }
            
            produkList.forEach(row => {
                const kode = row.cells[0]?.textContent.toLowerCase() || '';
                const nama = row.cells[1]?.textContent.toLowerCase() || '';
                const kategori = row.dataset.kategori || '';
                const matchesSearch = kode.includes(searchValue) || nama.includes(searchValue);
                const matchesKategori = !kategoriValue || kategori === kategoriValue;
                row.style.display = (matchesSearch && matchesKategori) ? '' : 'none';
            });
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Tambah produk
            document.getElementById('tambah-produk')?.addEventListener('click', function() {
                const tbody = document.getElementById('produk-body');
                const firstRow = tbody.querySelector('.produk-row');
                const newRow = firstRow.cloneNode(true);
                
                // Reset values
                newRow.querySelector('.produk-id').value = '';
                newRow.querySelector('.kode-produk').value = '';
                newRow.querySelector('.produk-nama').value = '';
                newRow.querySelector('.kategori').value = '';
                newRow.querySelector('.tipe-produk-display').value = '';
                newRow.querySelector('.tipe-produk-item-hidden').value = '';
                newRow.querySelector('.unit-produk').value = '';
                newRow.querySelector('.harga-price-list-display').value = '';
                newRow.querySelector('.harga-price-list-hidden').value = '';
                newRow.querySelector('.harga-pokok-hidden').value = '0';
                newRow.querySelector('.diskon-persen-produk').value = '0';
                newRow.querySelector('.diskon-rupiah-produk-display').value = 'Rp 0';
                newRow.querySelector('.diskon-rupiah-produk-hidden').value = '0';
                newRow.querySelector('.qty-input').value = '1';
                newRow.querySelector('.total-display').value = '';
                newRow.querySelector('.total-hidden').value = '';
                
                tbody.appendChild(newRow);
            });
            
            // Diskon input
            document.getElementById('diskon_display')?.addEventListener('input', function() {
                formatInputRupiah(this);
            });
            
            calculateTotals();

            // Filter listeners
            const searchInput = document.getElementById('searchProduk');
            const filterKategori = document.getElementById('filterKategori');
            
            if (searchInput) searchInput.addEventListener('keyup', filterProduk);
            if (filterKategori) filterKategori.addEventListener('change', filterProduk);
        });

        // Event delegation for dynamic elements
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('qty-input') || e.target.classList.contains('diskon-persen-produk')) {
                hitungDiskonProduk(e.target.closest('tr'));
            }
            if (e.target.classList.contains('diskon-rupiah-produk-display')) {
                let nilai = parseRupiah(e.target.value);
                const hiddenInput = e.target.closest('tr').querySelector('.diskon-rupiah-produk-hidden');
                if (hiddenInput) hiddenInput.value = nilai;
                hitungDiskonProduk(e.target.closest('tr'));
            }
        });
        
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-row')) {
                const row = e.target.closest('tr');
                if (document.querySelectorAll('.produk-row').length > 1) {
                    row.remove();
                    updateGrandTotal();
                } else {
                    alert('Minimal satu produk harus diisi');
                }
            }
        });
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('produkModal');
            if (event.target === modal) closeModal();
        }

          async function generateAksesoris(button, row) {
        const produkId = row.querySelector('.produk-id').value;
        const produkNama = row.querySelector('.produk-nama').value;
        
        if (!produkId) {
            alert('Pilih produk terlebih dahulu!');
            return;
        }
        
        // Tampilkan loading
        const originalText = button.innerHTML;
        button.innerHTML = '<div class="spinner"></div> Loading...';
        button.disabled = true;
        
        try {
            const response = await fetch(`/get-aksesoris/${produkId}`);
            const result = await response.json();
            
            if (result.success && result.data.length > 0) {
                // Tampilkan modal konfirmasi aksesoris
                showAksesorisModal(result.data, result.main_product, row);
            } else {
                alert(`Tidak ada aksesoris untuk produk "${produkNama}"`);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Gagal mengambil data aksesoris');
        } finally {
            button.innerHTML = originalText;
            button.disabled = false;
        }
    }
    
    // Modal untuk memilih aksesoris
   function showAksesorisModal(aksesorisList, mainProduct, mainProductRow) {
    console.log('Data aksesoris:', aksesorisList); // Debug: lihat data yang masuk
    
    const modal = document.createElement('div');
    modal.className = 'modal-aksesoris';
    modal.innerHTML = `
        <div class="modal-aksesoris-content">
            <div class="modal-header">
                <h3>Tambah Aksesoris untuk ${mainProduct.nama_produk}</h3>
                <button type="button" onclick="this.closest('.modal-aksesoris').remove()">✕</button>
            </div>
            <div class="modal-body">
                <div class="info-box">
                    <strong>Info:</strong> Pilih aksesoris yang ingin ditambahkan ke penawaran
                </div>
                <div class="search-aksesoris">
                    <input type="text" id="searchAksesoris" placeholder="Cari aksesoris..." class="search-input mb-2">
                </div>
                <table class="aksesoris-table">
                    <thead>
                        <tr>
                            <th style="width: 40px;"><input type="checkbox" id="selectAllAksesoris"></th>
                            <th>Kode</th>
                            <th>Nama Aksesoris</th>
                            <th>Kategori</th>
                            <th>Unit</th>
                            <th>Harga Jual</th>
                            <th>HPP</th>
                            <th style="width: 100px;">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${aksesorisList.map(aksesoris => {
                            // Ambil nama unit dari berbagai kemungkinan field
                            let unitName = '-';
                            
                            // Coba ambil dari berbagai sumber
                            if (aksesoris.unit) {
                                unitName = aksesoris.unit;
                            } else if (aksesoris.satuan) {
                                unitName = aksesoris.satuan;
                            } else if (aksesoris.unit_name) {
                                unitName = aksesoris.unit_name;
                            } else if (aksesoris.nama_unit) {
                                unitName = aksesoris.nama_unit;
                            } else if (aksesoris.unitData) {
                                // Jika ada object unitData
                                unitName = aksesoris.unitData.unit_name || aksesoris.unitData.nama_unit || '-';
                            }
                            
                            // Ambil nama kategori
                            let kategoriName = '-';
                            if (aksesoris.category) {
                                kategoriName = aksesoris.category.category_name || aksesoris.category.nama_kategori || '-';
                            } else if (aksesoris.category_name) {
                                kategoriName = aksesoris.category_name;
                            }
                            
                            return `
                                <tr class="aksesoris-row" data-nama="${(aksesoris.nama_produk || '').toLowerCase()}" data-kode="${(aksesoris.kode_produk || '').toLowerCase()}">
                                    <td>
                                        <input type="checkbox" class="select-aksesoris" 
                                            data-id="${aksesoris.id}" 
                                            data-nama="${aksesoris.nama_produk || ''}" 
                                            data-kode="${aksesoris.kode_produk || ''}" 
                                            data-kategori="${kategoriName}" 
                                            data-unit="${unitName}" 
                                            data-harga="${aksesoris.harga_price_list || 0}" 
                                            data-hpp="${aksesoris.harga_pokok_pembelian || 0}">
                                    </td>
                                    <td>${aksesoris.kode_produk || '-'}</td>
                                    <td>${aksesoris.nama_produk || '-'}</td>
                                    <td>${kategoriName}</td>
                                    <td>${unitName}</td>
                                    <td>Rp ${new Intl.NumberFormat('id-ID').format(aksesoris.harga_price_list || 0)}</td>
                                    <td>Rp ${new Intl.NumberFormat('id-ID').format(aksesoris.harga_pokok_pembelian || 0)}</td>
                                    <td>
                                        <input type="number" class="qty-aksesoris" value="1" min="1" style="width: 80px; padding: 6px; border: 1px solid #e2e8f0; border-radius: 6px;">
                                    </td>
                                </tr>
                            `;
                        }).join('')}
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="this.closest('.modal-aksesoris').remove()" class="btn-cancel">Batal</button>
                <button type="button" onclick="tambahAksesorisKeTabel(this)" class="btn-primary">Tambah Aksesoris</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Select all functionality
    const selectAll = modal.querySelector('#selectAllAksesoris');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            modal.querySelectorAll('.select-aksesoris').forEach(cb => cb.checked = this.checked);
        });
    }
    
    // Search functionality
    const searchInput = modal.querySelector('#searchAksesoris');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = modal.querySelectorAll('.aksesoris-row');
            rows.forEach(row => {
                const nama = row.dataset.nama || '';
                const kode = row.dataset.kode || '';
                const match = nama.includes(searchValue) || kode.includes(searchValue);
                row.style.display = match ? '' : 'none';
            });
        });
    }
}
    
    // Fungsi untuk menambahkan aksesoris ke tabel
  function tambahAksesorisKeTabel(button) {
    const modal = button.closest('.modal-aksesoris');
    const selectedAksesoris = modal.querySelectorAll('.select-aksesoris:checked');
    
    if (selectedAksesoris.length === 0) {
        alert('Pilih minimal satu aksesoris');
        return;
    }
    
    let addedCount = 0;
    let duplicateCount = 0;
    
    selectedAksesoris.forEach(checkbox => {
        const row = checkbox.closest('tr');
        const qtyInput = row.querySelector('.qty-aksesoris');
        const qty = qtyInput ? parseInt(qtyInput.value) : 1;
        
        // Ambil data diskon jika ada (opsional)
        const diskonPersen = checkbox.dataset.diskonPersen ? parseFloat(checkbox.dataset.diskonPersen) : 0;
        const diskonRupiah = checkbox.dataset.diskonRupiah ? parseFloat(checkbox.dataset.diskonRupiah) : 0;
        
        const aksesorisData = {
            id: checkbox.dataset.id,
            nama: checkbox.dataset.nama,
            kode: checkbox.dataset.kode,
            kategori: checkbox.dataset.kategori || '-',
            unit: checkbox.dataset.unit || '-',
            harga: parseInt(checkbox.dataset.harga),
            hpp: parseInt(checkbox.dataset.hpp) || 0,
            tipe: 'aksesoris',
            qty: qty,
            diskonPersen: diskonPersen,
            diskonRupiah: diskonRupiah
        };
        
        // Cek apakah aksesoris sudah ada
        if (!cekProdukSudahAda(aksesorisData.id)) {
            tambahBarisAksesoris(aksesorisData);
            addedCount++;
        } else {
            duplicateCount++;
        }
    });
    
    modal.remove();
    
    if (addedCount > 0) {
        alert(`${addedCount} aksesoris berhasil ditambahkan${duplicateCount > 0 ? `, ${duplicateCount} aksesoris sudah ada` : ''}`);
        updateGrandTotal();
    } else if (duplicateCount > 0) {
        alert(`${duplicateCount} aksesoris sudah ada di tabel`);
    }
}
    
    
    // Fungsi untuk menambah baris aksesoris
   function tambahBarisAksesoris(data) {
    const tbody = document.getElementById('produk-body');
    const firstRow = tbody.querySelector('.produk-row');
    const newRow = firstRow.cloneNode(true);
    
    // Reset semua nilai
    newRow.querySelectorAll('input').forEach(input => {
        if (input.type === 'number' && input.classList.contains('qty-input')) {
            input.value = data.qty || 1;
        } else if (input.type !== 'hidden') {
            input.value = '';
        }
    });
    
    // Isi data aksesoris dengan lengkap
    newRow.querySelector('.produk-id').value = data.id;
    newRow.querySelector('.kode-produk').value = data.kode || '';
    newRow.querySelector('.produk-nama').value = data.nama;
    newRow.querySelector('.kategori').value = data.kategori || '-';
    newRow.querySelector('.tipe-produk-display').value = 'aksesoris';
    newRow.querySelector('.tipe-produk-item-hidden').value = 'aksesoris';
    newRow.querySelector('.unit-produk').value = data.unit || '-';
    newRow.querySelector('.harga-price-list-display').value = formatRupiah(data.harga);
    newRow.querySelector('.harga-price-list-hidden').value = data.harga;
    newRow.querySelector('.hpp-display').value = formatRupiah(data.hpp || 0);
    newRow.querySelector('.hpp-hidden').value = data.hpp || 0;
    newRow.querySelector('.qty-input').value = data.qty || 1;
    
    // Set diskon ke 0
    newRow.querySelector('.diskon-persen-produk').value = 0;
    newRow.querySelector('.diskon-rupiah-produk-display').value = 'Rp 0';
    newRow.querySelector('.diskon-rupiah-produk-hidden').value = 0;
    
    // Hitung total berdasarkan qty dan harga
    const total = (data.qty || 1) * data.harga;
    newRow.querySelector('.total-display').value = formatRupiah(total);
    newRow.querySelector('.total-hidden').value = total;
    newRow.querySelector('.harga-setelah-diskon-per-unit-hidden').value = data.harga;
    
    // Sembunyikan button generate untuk aksesoris
    const generateBtn = newRow.querySelector('.btn-generate-aksesoris');
    if (generateBtn) generateBtn.style.display = 'none';
    
    // Set warna untuk aksesoris
    const tipeCell = newRow.querySelector('.tipe-produk-display');
    tipeCell.style.color = '#8b5cf6';
    tipeCell.style.fontWeight = '600';
    
    tbody.appendChild(newRow);
}
    // Update fungsi isiDataProduk untuk menampilkan button generate jika tipe main
    function isiDataProduk(row, id, nama, harga, kode, kategori, tipe, unit, hargaPokok) {
        row.querySelector('.produk-id').value = id;
        row.querySelector('.kode-produk').value = kode || '';
        row.querySelector('.produk-nama').value = nama;
        row.querySelector('.kategori').value = kategori || '-';
        row.querySelector('.tipe-produk-display').value = tipe || 'main';
        row.querySelector('.tipe-produk-item-hidden').value = tipe || 'main';
        row.querySelector('.unit-produk').value = unit || '-';
        row.querySelector('.harga-price-list-display').value = formatRupiah(harga);
        row.querySelector('.harga-price-list-hidden').value = harga;
        row.querySelector('.harga-pokok-hidden').value = hargaPokok || 0;
        row.querySelector('.diskon-persen-produk').value = 0;
        row.querySelector('.diskon-rupiah-produk-display').value = 'Rp 0';
        row.querySelector('.diskon-rupiah-produk-hidden').value = 0;
        row.querySelector('.harga-setelah-diskon-per-unit-hidden').value = harga;
        
        // Set warna dan tampilkan button generate untuk tipe main
        const tipeCell = row.querySelector('.tipe-produk-display');
        const generateBtn = row.querySelector('.btn-generate-aksesoris');
        
        if (tipe === 'main' || tipe === null || tipe === '') {
            tipeCell.style.color = '#10b981';
            tipeCell.style.fontWeight = '600';
            if (generateBtn) generateBtn.style.display = 'inline-flex';
        } else if (tipe === 'aksesoris') {
            tipeCell.style.color = '#8b5cf6';
            tipeCell.style.fontWeight = '600';
            if (generateBtn) generateBtn.style.display = 'none';
        } else if (tipe === 'jasa') {
            tipeCell.style.color = '#f59e0b';
            tipeCell.style.fontWeight = '600';
            if (generateBtn) generateBtn.style.display = 'none';
        }
        
        const qty = parseFloat(row.querySelector('.qty-input').value) || 1;
        const total = qty * harga;
        row.querySelector('.total-display').value = formatRupiah(total);
        row.querySelector('.total-hidden').value = total;
        
        updateGrandTotal();
    }
    
    // Event listener untuk button generate
    document.addEventListener('click', function(e) {
        const generateBtn = e.target.closest('.btn-generate-aksesoris');
        if (generateBtn) {
            const row = generateBtn.closest('tr');
            generateAksesoris(generateBtn, row);
        }
    });
    
    // Tambah baris baru harus include button generate
    document.getElementById('tambah-produk')?.addEventListener('click', function() {
        const tbody = document.getElementById('produk-body');
        const firstRow = tbody.querySelector('.produk-row');
        const newRow = firstRow.cloneNode(true);
        
        // Reset values
        newRow.querySelector('.produk-id').value = '';
        newRow.querySelector('.kode-produk').value = '';
        newRow.querySelector('.produk-nama').value = '';
        newRow.querySelector('.kategori').value = '';
        newRow.querySelector('.tipe-produk-display').value = '';
        newRow.querySelector('.tipe-produk-item-hidden').value = '';
        newRow.querySelector('.unit-produk').value = '';
        newRow.querySelector('.harga-price-list-display').value = '';
        newRow.querySelector('.harga-price-list-hidden').value = '';
        newRow.querySelector('.harga-pokok-hidden').value = '0';
        newRow.querySelector('.diskon-persen-produk').value = '0';
        newRow.querySelector('.diskon-rupiah-produk-display').value = 'Rp 0';
        newRow.querySelector('.diskon-rupiah-produk-hidden').value = '0';
        newRow.querySelector('.qty-input').value = '1';
        newRow.querySelector('.total-display').value = '';
        newRow.querySelector('.total-hidden').value = '';
        
        // Sembunyikan button generate untuk baris kosong
        const generateBtn = newRow.querySelector('.btn-generate-aksesoris');
        if (generateBtn) generateBtn.style.display = 'none';
        
        tbody.appendChild(newRow);
    });
    // Hapus event listener yang lama, ganti dengan yang baru
document.addEventListener('DOMContentLoaded', function() {
    // Tambah produk - FIX: hanya 1 baris
    const tambahProdukBtn = document.getElementById('tambah-produk');
    if (tambahProdukBtn) {
        // Hapus event listener lama jika ada
        const newBtn = tambahProdukBtn.cloneNode(true);
        tambahProdukBtn.parentNode.replaceChild(newBtn, tambahProdukBtn);
        
        newBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const tbody = document.getElementById('produk-body');
            const firstRow = tbody.querySelector('.produk-row');
            
            if (!firstRow) return;
            
            const newRow = firstRow.cloneNode(true);
            
            // Reset semua nilai di row baru
            newRow.querySelectorAll('input, select, textarea').forEach(input => {
                if (input.type === 'checkbox' || input.type === 'radio') {
                    input.checked = false;
                } else if (input.type === 'number') {
                    input.value = input.type === 'number' && input.classList.contains('qty-input') ? '1' : '';
                } else {
                    input.value = '';
                }
            });
            
            // Reset khusus untuk field tertentu
            const produkIdInput = newRow.querySelector('.produk-id');
            if (produkIdInput) produkIdInput.value = '';
            
            const kodeProduk = newRow.querySelector('.kode-produk');
            if (kodeProduk) kodeProduk.value = '';
            
            const produkNama = newRow.querySelector('.produk-nama');
            if (produkNama) produkNama.value = '';
            
            const kategori = newRow.querySelector('.kategori');
            if (kategori) kategori.value = '';
            
            const tipeDisplay = newRow.querySelector('.tipe-produk-display');
            if (tipeDisplay) tipeDisplay.value = '';
            
            const tipeHidden = newRow.querySelector('.tipe-produk-item-hidden');
            if (tipeHidden) tipeHidden.value = '';
            
            const unit = newRow.querySelector('.unit-produk');
            if (unit) unit.value = '';
            
            const hargaDisplay = newRow.querySelector('.harga-price-list-display');
            if (hargaDisplay) hargaDisplay.value = '';
            
            const hargaHidden = newRow.querySelector('.harga-price-list-hidden');
            if (hargaHidden) hargaHidden.value = '';
            
            const hppHidden = newRow.querySelector('.harga-pokok-hidden');
            if (hppHidden) hppHidden.value = '0';
            
            const diskonPersen = newRow.querySelector('.diskon-persen-produk');
            if (diskonPersen) diskonPersen.value = '0';
            
            const diskonDisplay = newRow.querySelector('.diskon-rupiah-produk-display');
            if (diskonDisplay) diskonDisplay.value = 'Rp 0';
            
            const diskonHidden = newRow.querySelector('.diskon-rupiah-produk-hidden');
            if (diskonHidden) diskonHidden.value = '0';
            
            const qtyInput = newRow.querySelector('.qty-input');
            if (qtyInput) qtyInput.value = '1';
            
            const totalDisplay = newRow.querySelector('.total-display');
            if (totalDisplay) totalDisplay.value = '';
            
            const totalHidden = newRow.querySelector('.total-hidden');
            if (totalHidden) totalHidden.value = '';
            
            const hargaPerUnit = newRow.querySelector('.harga-setelah-diskon-per-unit-hidden');
            if (hargaPerUnit) hargaPerUnit.value = '';
            
            // Sembunyikan button generate untuk baris baru
            const generateBtn = newRow.querySelector('.btn-generate-aksesoris');
            if (generateBtn) generateBtn.style.display = 'none';
            
            // Reset style tipe
            const tipeCell = newRow.querySelector('.tipe-produk-display');
            if (tipeCell) {
                tipeCell.style.color = '';
                tipeCell.style.fontWeight = '';
            }
            
            tbody.appendChild(newRow);
            updateGrandTotal();
        });
    }
});
// Variabel global untuk menandai sedang mengisi data
let isAddingProduct = false;

function isiDataProduk(row, id, nama, harga, kode, kategori, tipe, unit, hargaPokok) {
    // Cek apakah produk sudah ada (kecuali row yang sedang diisi kosong)
    const produkIdInput = row.querySelector('.produk-id');
    const existingId = produkIdInput.value;
    
    // Jika row ini sudah terisi dan mencoba mengisi lagi, cari row kosong
    if (existingId && existingId != id) {
        // Cari row kosong
        const semuaRows = document.querySelectorAll('.produk-row');
        let emptyRow = null;
        
        for (let r of semuaRows) {
            if (!r.querySelector('.produk-id').value) {
                emptyRow = r;
                break;
            }
        }
        
        if (emptyRow) {
            row = emptyRow;
        } else {
            // Buat row baru
            document.getElementById('tambah-produk').click();
            setTimeout(() => {
                const lastRow = document.querySelector('#produk-body tr:last-child');
                if (lastRow) isiDataProduk(lastRow, id, nama, harga, kode, kategori, tipe, unit, hargaPokok);
            }, 50);
            return;
        }
    }
    
    // Isi data
    row.querySelector('.produk-id').value = id;
    row.querySelector('.kode-produk').value = kode || '';
    row.querySelector('.produk-nama').value = nama;
    row.querySelector('.kategori').value = kategori || '-';
    row.querySelector('.tipe-produk-display').value = tipe || 'main';
    row.querySelector('.tipe-produk-item-hidden').value = tipe || 'main';
    row.querySelector('.unit-produk').value = unit || '-';
    row.querySelector('.harga-price-list-display').value = formatRupiah(harga);
    row.querySelector('.harga-price-list-hidden').value = harga;
    row.querySelector('.hpp-display').value = formatRupiah(hargaPokok || 0);
    row.querySelector('.hpp-hidden').value = hargaPokok || 0;
    row.querySelector('.diskon-persen-produk').value = 0;
    row.querySelector('.diskon-rupiah-produk-display').value = 'Rp 0';
    row.querySelector('.diskon-rupiah-produk-hidden').value = 0;
    row.querySelector('.harga-setelah-diskon-per-unit-hidden').value = harga;
    
    // Tampilkan/sembunyikan button generate berdasarkan tipe
    const generateBtn = row.querySelector('.btn-generate-aksesoris');
    const tipeCell = row.querySelector('.tipe-produk-display');
    
    if (tipe === 'main' || tipe === null || tipe === '') {
        tipeCell.style.color = '#10b981';
        tipeCell.style.fontWeight = '600';
        if (generateBtn) generateBtn.style.display = 'inline-flex';
    } else if (tipe === 'aksesoris') {
        tipeCell.style.color = '#8b5cf6';
        tipeCell.style.fontWeight = '600';
        if (generateBtn) generateBtn.style.display = 'none';
    } else if (tipe === 'jasa') {
        tipeCell.style.color = '#f59e0b';
        tipeCell.style.fontWeight = '600';
        if (generateBtn) generateBtn.style.display = 'none';
    }
    
    const qty = parseFloat(row.querySelector('.qty-input').value) || 1;
    const total = qty * harga;
    row.querySelector('.total-display').value = formatRupiah(total);
    row.querySelector('.total-hidden').value = total;
    
    updateGrandTotal();
}
// Event listener untuk qty berubah
document.addEventListener('input', function(e) {
    if (e.target.classList.contains('qty-input')) {
        const row = e.target.closest('tr');
        // Recalculate diskon based on new qty
        hitungDiskonProduk(row);
    }
    if (e.target.classList.contains('diskon-persen-produk')) {
        hitungDiskonProduk(e.target.closest('tr'));
    }
    if (e.target.classList.contains('diskon-rupiah-produk-display')) {
        let nilai = parseRupiah(e.target.value);
        const hiddenInput = e.target.closest('tr').querySelector('.diskon-rupiah-produk-hidden');
        if (hiddenInput) hiddenInput.value = nilai;
        hitungDiskonProduk(e.target.closest('tr'));
    }
});
    </script>
</x-app-layout>