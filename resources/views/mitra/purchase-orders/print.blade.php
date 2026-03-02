<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            line-height: 1.4;
        }
        .container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 15px;
        }
        .header-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #000;
        }
        .company-info {
            flex: 1;
        }

        .company-logo {
            width: 140px;
            height: 120px;
            /* Hapus border: 1px solid #000; jika tidak ingin border */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            margin-bottom: 5px;
            overflow: hidden; /* Tambahkan ini */
        }

        .company-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* Agar logo proporsional */
        }

        .company-name {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 3px;
        }
        .title-section {
            flex: 1;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center; /* Pusatkan vertikal */
            padding: 0 20px; /* Beri jarak kiri-kanan */
        }

        .title {
            font-weight: bold;
            font-size: 20px; /* Perbesar sedikit */
            margin-bottom: 10px;
            text-transform: uppercase; /* Buat semua huruf kapital */
            letter-spacing: 1px; /* Beri jarak antar huruf */
        }
        .ppn-info {
            text-align: right;
            flex: 1;
        }
        .ppn-box {
            border: 2px solid #000;
            padding: 8px;
            display: inline-block;
            font-size: 10px;
        }
        .vendor-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }
        .vendor-box {
            border: 1px solid #000;
            padding: 10px;
            min-height: 100px;
        }
        .vendor-label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .po-details-row {
            display: flex;
            margin-bottom: 3px;
        }
        .po-label {
            width: 140px;
        }
        .po-value {
            flex: 1;
        }
        
        /* Gaya tabel seperti di SO dengan kolom Spesifikasi */
        .item-list {
            margin-bottom: 15px;
        }
        .item-row {
            display: flex;
            border-bottom: 1px solid #000;
            padding: 5px 0;
            font-size: 11px;
            page-break-inside: avoid; /* Hindari terpotong saat print */
        }
        .item-row:first-child {
            border-top: 1px solid #000;
        }
        .item-no {
            width: 35px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .item-name-id {
            width: 200px;
            padding-right: 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .item-spec-col {
            width: 120px;
            padding-right: 10px;
            display: flex;
            align-items: center;
        }
        .item-qty {
            width: 50px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .item-unit {
            width: 50px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .item-price {
            width: 90px;
            text-align: right;
            padding-right: 10px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }
        .item-total {
            width: 100px;
            text-align: right;
            padding-right: 10px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }
        .item-header {
            font-weight: bold;
            background: #f5f5f5;
            font-size: 11px;
        }
        .item-name {
            font-weight: bold;
            margin-bottom: 2px;
        }
        .item-spec {
            font-size: 10px;
            color: #444;
            margin-bottom: 2px;
            line-height: 1.2;
        }
        .item-id {
            font-size: 10px;
            color: #666;
        }
        
        /* Page break untuk multi halaman */
        .page-break {
            page-break-before: always;
        }
        
        /* Footer untuk halaman berikutnya */
        .continued-footer {
            text-align: center;
            font-size: 10px;
            font-style: italic;
            margin: 10px 0;
            padding: 5px;
            border-top: 1px dashed #999;
        }
        
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .totals-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .additional-info {
            flex: 1;
            padding-right: 20px;
        }
        .info-row {
            display: flex;
            margin-bottom: 5px;
        }
        .info-label {
            width: 100px;
            font-weight: bold;
        }
        .totals {
            width: 300px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 5px;
            border-bottom: 1px solid #ccc;
        }
        .total-row:last-child {
            border-bottom: 2px solid #000;
            font-weight: bold;
        }
        .signature-section {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Ubah dari 4 kolom ke 2 kolom */
            gap: 10px;
            margin-top: 30px;
            margin-bottom: 15px;
            border: 1px solid #000;
        }

        .signature-box {
            text-align: center;
            padding: 10px;
            border-right: 1px solid #000;
            min-height: 100px;
        }

        .signature-box:last-child {
            border-right: none;
        }

        .signature-box strong {
            display: block;
            margin-bottom: 10px;
        }

        .signature-line {
            margin-top: 50px;
            padding-top: 5px;
            font-size: 9px;
        }
        .memo-section {
            margin-top: 15px;
            border: 1px solid #000;
            padding: 10px;
        }
        .memo-label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .footer {
            text-align: right;
            font-size: 9px;
            margin-top: 10px;
            color: #666;
        }
        .logo-placeholder {
            background: #e0e0e0;
            color: #666;
        }
        
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }
            
            body {
                margin: 0;
                padding: 0;
            }
            
            .container {
                border: none !important;
                padding: 0;
                margin: 0;
                max-width: 100%;
            }
            
            .no-print {
                display: none !important;
            }
            
            /* Header yang berulang di setiap halaman */
            .header-section {
                position: running(header);
            }
            
            /* Nomor halaman */
            @page {
                @bottom-right {
                    content: "Halaman " counter(page) " dari " counter(pages);
                    font-size: 9px;
                    color: #666;
                }
            }
            
            /* Pastikan konten utama tidak overlap dengan header/footer */
            .main-content {
                margin-top: 20mm;
                margin-bottom: 15mm;
            }
            
            /* Item tidak terpotong */
            .item-row {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            
            .page-break {
                page-break-before: always;
            }
        }
        
        @media screen {
            .container {
                border: 2px solid #ccc;
                padding: 15px;
                margin: 20px auto;
            }
        }
    </style>
</head>
<body>
<div class="no-print" style="margin-bottom:10px; padding: 10px;">
    <button onclick="window.print()">🖨 Print / Save PDF</button>
    <span style="margin-left: 10px; color: #666;">Mode preview: border hanya tampil di layar, hilang saat print</span>
</div>

    <div class="container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="company-info">
                <div class="company-logo">
                    <img src="{{ asset('images/logo atl.png') }}" alt="Logo ATL">
                </div>
                <div class="company-name">Teritori : 01.02</div>
                <div class="company-details">
                    <div class="location"><strong>Aceh - Kab. Aceh Tenggara</strong></div>
                    <div class="contact">
                        <div>Telp: 021-869 050 50</div>
                        <div>Email: info@atl.com</div>
                    </div>
                </div>
            </div>
            <div class="title-section">
                <div class="title">Purchase Order</div>
                <div style="font-size: 12px; margin-top: 5px;">No. PO-12345</div>
            </div>
            <div class="ppn-info">
                <div class="ppn-box">
                    <div><strong>Pengusaha Kena Pajak :</strong></div>
                    <div><strong>Nama</strong> PT. ATAP TEDUH LESTARI</div>
                    <div><strong>Alamat</strong> Jl. Gatot Subroto Kav. 53 Gedung JDC 4 SR 1</div>
                    <div>Petamburan, Tanah Abang - Jakarta Pusat</div>
                    <div><strong>NPWP</strong> 02.399.400.7-072.000</div>
                </div>
            </div>
        </div>

        <!-- PO Details and Vendor Section -->
        <div class="vendor-section">
            <div class="vendor-box">
                {{-- <div class="po-details-row">
                    <div class="po-label">No. PO/Purchase</div>
                    <div class="po-value">: PO/HO1/000001</div>
                </div> --}}
                <div class="po-details-row">
                    <div class="po-label">Tgl PO/Purchase Order</div>
                    <div class="po-value">: 22 Des 2025</div>
                </div>
                <div class="po-details-row">
                    <div class="po-label">Tanggal Kirim</div>
                    <div class="po-value">: 25 Des 2025</div>
                </div>
                <div class="po-details-row">
                    <div class="po-label">Syarat Pembayaran</div>
                    <div class="po-value">: Cash Before Delivery</div>
                </div>
            </div>
            <div class="vendor-box">
                <div style="margin-bottom: 6px;">
                    <strong>Kepada:</strong>
                </div>
                <div style="margin-bottom: 6px;">
                    <strong>PT. Atap Teduh Lestari</strong>
                </div>
                <div style="margin-bottom: 6px; line-height: 1.5;">
                    Jl Raya Kalimalang Kav. PTB DKI Blok G17 No. 4A-D<br>
                    Pondok Kelapa, Jakarta Timur 13450
                </div>
                <div style="line-height: 1.5;">
                    email: dummy@roof-online.com<br>
                    Telp. 021-1234567
                </div>
            </div>
        </div>

        <!-- Halaman 1: Item 1-10 -->
        <div class="item-list">
            <div class="item-row item-header">
                <div class="item-no">No.</div>
                <div class="item-name-id">Nama Barang/Jasa - ID</div>
                <div class="item-spec-col">Spesifikasi</div>
                <div class="item-qty">QTY</div>
                <div class="item-unit">Unit</div>
                <div class="item-price">Harga Satuan</div>
                <div class="item-total">Jumlah</div>
            </div>
            
            <!-- Item 1-5 dari data asli -->
            <div class="item-row">
                <div class="item-no">1</div>
                <div class="item-name-id">
                    <div class="item-name">IKO Cambridge Shingles</div>
                    <div class="item-id">ID: 1.02.3.04.05.06.07</div>
                </div>
                <div class="item-spec-col">Material atap berkualitas tinggi</div>
                <div class="item-qty">25</div>
                <div class="item-unit">Bundle</div>
                <div class="item-price">Rp 1.120.000</div>
                <div class="item-total">Rp 28.000.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">2</div>
                <div class="item-name-id">
                    <div class="item-name">Paku Screw IKO</div>
                    <div class="item-id">ID: 4.99.1.95.02.58.10</div>
                </div>
                <div class="item-spec-col">Drilling Screw 5 cm anti karat</div>
                <div class="item-qty">12</div>
                <div class="item-unit">Dus</div>
                <div class="item-price">Rp 350.000</div>
                <div class="item-total">Rp 4.200.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">3</div>
                <div class="item-name-id">
                    <div class="item-name">Shingle Stick IKO</div>
                    <div class="item-id">ID: 4.99.1.95.03.01.01</div>
                </div>
                <div class="item-spec-col">Adhesive Sealant waterproof</div>
                <div class="item-qty">8</div>
                <div class="item-unit">Tube</div>
                <div class="item-price">Rp 85.000</div>
                <div class="item-total">Rp 680.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">4</div>
                <div class="item-name-id">
                    <div class="item-name">Quarick Ridge Vent Roll</div>
                    <div class="item-id">ID: 3.99.2.05.01.02.01</div>
                </div>
                <div class="item-spec-col">Ridge Ventilation 6m</div>
                <div class="item-qty">15</div>
                <div class="item-unit">Roll</div>
                <div class="item-price">Rp 450.000</div>
                <div class="item-total">Rp 6.750.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">5</div>
                <div class="item-name-id">
                    <div class="item-name">Quarix Ridge Leading Edge</div>
                    <div class="item-id">ID: 3.99.2.05.02.01.01</div>
                </div>
                <div class="item-spec-col">Edge protection material</div>
                <div class="item-qty">46</div>
                <div class="item-unit">Rex</div>
                <div class="item-price">Rp 300.000</div>
                <div class="item-total">Rp 13.800.000</div>
            </div>

            <!-- Detail A-E (item 6-10) -->
            <div class="item-row">
                <div class="item-no">6</div>
                <div class="item-name-id">
                    <div class="item-name">Detail A - Material Tambahan</div>
                    <div class="item-id">ID: A.01.2.03.04.05.06</div>
                </div>
                <div class="item-spec-col">Material tambahan untuk atap</div>
                <div class="item-qty">5</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 150.000</div>
                <div class="item-total">Rp 750.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">7</div>
                <div class="item-name-id">
                    <div class="item-name">Detail B - Baut Khusus</div>
                    <div class="item-id">ID: B.02.3.04.05.06.07</div>
                </div>
                <div class="item-spec-col">Baut khusus anti karat</div>
                <div class="item-qty">50</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 25.000</div>
                <div class="item-total">Rp 1.250.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">8</div>
                <div class="item-name-id">
                    <div class="item-name">Detail C - Sealant Premium</div>
                    <div class="item-id">ID: C.03.4.05.06.07.08</div>
                </div>
                <div class="item-spec-col">Sealant premium tahan air</div>
                <div class="item-qty">12</div>
                <div class="item-unit">Tube</div>
                <div class="item-price">Rp 75.000</div>
                <div class="item-total">Rp 900.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">9</div>
                <div class="item-name-id">
                    <div class="item-name">Detail D - Flashing Aluminum</div>
                    <div class="item-id">ID: D.04.5.06.07.08.09</div>
                </div>
                <div class="item-spec-col">Flashing aluminum 0.8mm</div>
                <div class="item-qty">8</div>
                <div class="item-unit">Lbr</div>
                <div class="item-price">Rp 125.000</div>
                <div class="item-total">Rp 1.000.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">10</div>
                <div class="item-name-id">
                    <div class="item-name">Detail E - Vent Pipe</div>
                    <div class="item-id">ID: E.05.6.07.08.09.10</div>
                </div>
                <div class="item-spec-col">PVC vent pipe 4 inch</div>
                <div class="item-qty">6</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 85.000</div>
                <div class="item-total">Rp 510.000</div>
            </div>
            <!-- Catatan lanjutan untuk halaman 1 -->
            <div class="continued-footer">Dilanjutkan ke halaman berikutnya...</div>
        </div>
        
        <!-- Halaman 2: Item 11-20 -->
        <div class="page-break"></div>
        
        <!-- Header untuk halaman 2 -->
        {{-- <div class="header-section" style="margin-top: 0;">
            <div class="company-info">
                <div class="company-logo logo-placeholder">
                    LOGO<br>PT. MITRA<br>A
                </div>
                <div class="company-name">PT. MITRA A</div>
                <div style="font-size: 10px;">
                    <strong>PT. MITRA A</strong> Jl. Raya Kalimalang<br>
                    Jakarta Timur 13450
                </div>
            </div>
            <div class="title-section">
                <div class="title" style="margin-bottom: 5px; font-size: 16px;">
                    Purchase Order (Lanjutan)
                </div>
                <div style="font-size: 10px;">
                    PO/HO1/000001 | 22 Des 2025
                </div>
            </div>
            <div class="ppn-info">
                <div class="ppn-box" style="font-size: 9px;">
                    <div><strong>Vendor:</strong></div>
                    <div>PT. Atap Teduh Lestari</div>
                    <div>NPWP: 02.399.400.7-072.000</div>
                </div>
            </div>
        </div> --}}

        <!-- Lanjutan item list di halaman 2 -->
        <div class="item-list">
            <div class="item-row item-header">
                <div class="item-no">No.</div>
                <div class="item-name-id">Nama Barang/Jasa - ID</div>
                <div class="item-spec-col">Spesifikasi</div>
                <div class="item-qty">QTY</div>
                <div class="item-unit">Unit</div>
                <div class="item-price">Harga Satuan</div>
                <div class="item-total">Jumlah</div>
            </div>
            
            <!-- Detail F-O (item 11-20) -->
            <div class="item-row">
                <div class="item-no">11</div>
                <div class="item-name-id">
                    <div class="item-name">Detail F - Roof Insulation</div>
                    <div class="item-id">ID: F.06.7.08.09.10.11</div>
                </div>
                <div class="item-spec-col">Insulation material R-30</div>
                <div class="item-qty">15</div>
                <div class="item-unit">Roll</div>
                <div class="item-price">Rp 200.000</div>
                <div class="item-total">Rp 3.000.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">12</div>
                <div class="item-name-id">
                    <div class="item-name">Detail G - Gutter System</div>
                    <div class="item-id">ID: G.07.8.09.10.11.12</div>
                </div>
                <div class="item-spec-col">PVC gutter system 6m</div>
                <div class="item-qty">4</div>
                <div class="item-unit">Set</div>
                <div class="item-price">Rp 450.000</div>
                <div class="item-total">Rp 1.800.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">13</div>
                <div class="item-name-id">
                    <div class="item-name">Detail H - Downspout</div>
                    <div class="item-id">ID: H.08.9.10.11.12.13</div>
                </div>
                <div class="item-spec-col">Downspout 3x4 inch</div>
                <div class="item-qty">10</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 95.000</div>
                <div class="item-total">Rp 950.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">14</div>
                <div class="item-name-id">
                    <div class="item-name">Detail I - Roof Underlayment</div>
                    <div class="item-id">ID: I.09.10.11.12.13.14</div>
                </div>
                <div class="item-spec-col">Underlayment sintetik</div>
                <div class="item-qty">20</div>
                <div class="item-unit">Roll</div>
                <div class="item-price">Rp 175.000</div>
                <div class="item-total">Rp 3.500.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">15</div>
                <div class="item-name-id">
                    <div class="item-name">Detail J - Ice & Water Shield</div>
                    <div class="item-id">ID: J.10.11.12.13.14.15</div>
                </div>
                <div class="item-spec-col">Ice and water barrier</div>
                <div class="item-qty">12</div>
                <div class="item-unit">Roll</div>
                <div class="item-price">Rp 225.000</div>
                <div class="item-total">Rp 2.700.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">16</div>
                <div class="item-name-id">
                    <div class="item-name">Detail K - Drip Edge</div>
                    <div class="item-id">ID: K.11.12.13.14.15.16</div>
                </div>
                <div class="item-spec-col">Aluminum drip edge</div>
                <div class="item-qty">30</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 45.000</div>
                <div class="item-total">Rp 1.350.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">17</div>
                <div class="item-name-id">
                    <div class="item-name">Detail L - Roofing Felt</div>
                    <div class="item-id">ID: L.12.13.14.15.16.17</div>
                </div>
                <div class="item-spec-col">#15 roofing felt</div>
                <div class="item-qty">25</div>
                <div class="item-unit">Roll</div>
                <div class="item-price">Rp 120.000</div>
                <div class="item-total">Rp 3.000.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">18</div>
                <div class="item-name-id">
                    <div class="item-name">Detail M - Step Flashing</div>
                    <div class="item-id">ID: M.13.14.15.16.17.18</div>
                </div>
                <div class="item-spec-col">Step flashing 10x10 inch</div>
                <div class="item-qty">40</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 35.000</div>
                <div class="item-total">Rp 1.400.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">19</div>
                <div class="item-name-id">
                    <div class="item-name">Detail N - Valley Flashing</div>
                    <div class="item-id">ID: N.14.15.16.17.18.19</div>
                </div>
                <div class="item-spec-col">Valley flashing 36 inch</div>
                <div class="item-qty">8</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 185.000</div>
                <div class="item-total">Rp 1.480.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">20</div>
                <div class="item-name-id">
                    <div class="item-name">Detail O - Roof Vent</div>
                    <div class="item-id">ID: O.15.16.17.18.19.20</div>
                </div>
                <div class="item-spec-col">Static roof vent 12 inch</div>
                <div class="item-qty">6</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 125.000</div>
                <div class="item-total">Rp 750.000</div>
            </div>
            
            <div class="continued-footer">Dilanjutkan ke halaman berikutnya...</div>
        </div>
        
        <!-- Halaman 3: Item 21-23 + PPN + Total -->
        <div class="page-break"></div>
        
        <!-- Header untuk halaman 3 -->
        {{-- <div class="header-section" style="margin-top: 0;">
            <div class="company-info">
                <div class="company-logo logo-placeholder">
                    LOGO<br>PT. MITRA<br>A
                </div>
                <div class="company-name">PT. MITRA A</div>
                <div style="font-size: 10px;">
                    <strong>PT. MITRA A</strong> Jl. Raya Kalimalang<br>
                    Jakarta Timur 13450
                </div>
            </div>
            <div class="title-section">
                <div class="title" style="margin-bottom: 5px; font-size: 16px;">
                    Purchase Order (Lanjutan)
                </div>
                <div style="font-size: 10px;">
                    PO/HO1/000001 | 22 Des 2025
                </div>
            </div>
            <div class="ppn-info">
                <div class="ppn-box" style="font-size: 9px;">
                    <div><strong>Vendor:</strong></div>
                    <div>PT. Atap Teduh Lestari</div>
                    <div>NPWP: 02.399.400.7-072.000</div>
                </div>
            </div>
        </div> --}}

        <!-- Lanjutan item list di halaman 3 -->
        <div class="item-list">
            <div class="item-row item-header">
                <div class="item-no">No.</div>
                <div class="item-name-id">Nama Barang/Jasa - ID</div>
                <div class="item-spec-col">Spesifikasi</div>
                <div class="item-qty">QTY</div>
                <div class="item-unit">Unit</div>
                <div class="item-price">Harga Satuan</div>
                <div class="item-total">Jumlah</div>
            </div>
            
            <!-- Jasa dan PPN -->
            <div class="item-row">
                <div class="item-no">21</div>
                <div class="item-name-id">
                    <div class="item-name">Jasa Pasang Rangka Atap</div>
                    <div class="item-id"></div>
                </div>
                <div class="item-spec-col">Pemasangan rangka atap baja ringan</div>
                <div class="item-qty">1</div>
                <div class="item-unit">M2</div>
                <div class="item-price">Rp 4.500.000</div>
                <div class="item-total">Rp 4.500.000</div>
            </div>

            <div class="item-row">
                <div class="item-no">22</div>
                <div class="item-name-id">
                    <div class="item-name">Jasa Transport Material</div>
                    <div class="item-id"></div>
                </div>
                <div class="item-spec-col">Transportasi material ke lokasi</div>
                <div class="item-qty">1</div>
                <div class="item-unit">Rit</div>
                <div class="item-price">Rp 400.000</div>
                <div class="item-total">Rp 400.000</div>
            </div>

            
            {{-- <div class="item-row">
                <div class="item-no">23</div>
                <div class="item-name-id">
                    <div class="item-name">PPN Masukan</div>
                    <div class="item-id"></div>
                </div>
                <div class="item-spec-col">Pajak Pertambahan Nilai 11%</div>
                <div class="item-qty">1</div>
                <div class="item-unit"></div>
                <div class="item-price">9.221.800</div>
                <div class="item-total">9.221.800</div>
            </div> --}}
            
            <div class="item-row" style="border-top: 2px solid #000; font-weight: bold;">
                <div class="item-no"></div>
                <div class="item-name-id" style="text-align: right;">TOTAL</div>
                <div class="item-spec-col"></div>
                <div class="item-qty"></div>
                <div class="item-unit"></div>
                <div class="item-price"></div>
                <div class="item-total">93.841.800</div>
            </div>
        </div>

        <!-- Totals Section untuk halaman 3 -->
        <div class="totals-section">
            <div class="additional-info">
                <div class="info-row">
                    <div class="info-label">Pengiriman Dari</div>
                    <div>: Jakarta Timur</div>
                </div>
                <div class="info-row">
                    <div class="info-label">No. SO</div>
                    <div>: SO-0002</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Project No.</div>
                    <div>: SWY.RT.000464</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Project Name</div>
                    <div>: Pembangunan Rumah YS House Jakarta Timur</div>
                </div>
                {{-- <div class="info-row">
                    <div class="info-label">PO Partner</div>
                    <div>: PO/MTR1/000001</div>
                </div> --}}
            </div>
            <div class="totals">
                <div class="total-row">
                    <div>Sub Total</div>
                    <div>Rp 84.620.000</div>
                </div>
                <div class="total-row">
                    <div>PPN 11%</div>
                    <div>Rp 9.221.800</div>
                </div>
                <div class="total-row">
                    <div><strong>TOTAL</strong></div>
                    <div><strong>Rp 93.841.800</strong></div>
                </div>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <strong>PIC 01.02</strong>
                <div class="signature-line">
                    Tanggal:
                </div>
            </div>
            <div class="signature-box">
                <strong>SBU Koordinator Kalimalang</strong>
                <div class="signature-line">
                    Tanggal:
                </div>
            </div>
        </div>

        <!-- Delivery and Memo Section -->
        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
            <div style="flex: 1; border: 1px solid #000; padding: 10px;">
                <div style="font-weight: bold; margin-bottom: 5px;">Harap dikirim ke alamat:</div>
                <div>PT. MITRA A</div>
                <div>Jl. Raya Kalimalang Blok G17 No. 4D</div>
                <div>Pondok Kelapa, Jakarta Timur 13450</div>
            </div>
            <div style="flex: 1; border: 1px solid #000; padding: 10px;">
                <div style="font-weight: bold; margin-bottom: 5px;">Memo:</div>
                <div>Untuk Project Pembangunan Rumah YS House</div>
                <div>Harap dikirim sesuai jadwal yang telah disepakati</div>
                <div>Semua material harus sesuai spesifikasi</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            Printed 22/12/2025 10:00:00 &nbsp; Hal. (3)
        </div>
    </div>
</body>
</html>