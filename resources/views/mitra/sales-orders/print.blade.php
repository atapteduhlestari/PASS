<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Order</title>
    <style>
        /* Tambahkan di awal style untuk menghilangkan title saat print */
        @media print {
            /* Solusi 1: Sembunyikan elemen title */
            head title {
                display: none !important;
            }
            
            /* Solusi 2: Atur content title menjadi kosong */
            @page {
                /* Browser biasanya mengambil title dari tag <title> */
                /* Ini akan mengosongkannya untuk print */
            }
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #000;
            margin: 20px 0 0 0; /* Tambahkan margin-top 20px */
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
            width: 140px; /* Lebih besar lagi */
            height: 120px; /* Lebih besar lagi */
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 5px;
            overflow: hidden;
        }

        .company-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .territory-name {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 3px;

        }
        .company-detail {
            font-size: 11px;
            line-height: 1.3;
        }
        .title-section {
            text-align: center;
            flex: 1;
            margin: 0 20px;
        }
        .main-title {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 5px;
        }
        .sub-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .ppn-info {
            text-align: right;
            flex: 1;
        }
        .ppn-box {
            border: 2px solid #000;
            padding: 8px;
            display: inline-block;
            margin-bottom: 5px;
            font-size: 11px;
        }
        .ppn-label {
            font-weight: bold;
            font-size: 12px;
        }
        .title-box {
            border: 2px solid #000;
            padding: 5px;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 12px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 15px;
        }
        .info-box {
            border: 1px solid #000;
            padding: 10px;
            min-height: 85px;
            font-size: 11px;
        }
        .info-label {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 11px;
        }
        .info-content {
            line-height: 1.3;
        }
        .order-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .detail-left, .detail-right {
            width: 48%;
        }
        .detail-row {
            display: flex;
            margin-bottom: 4px;
            font-size: 11px;
        }
        .detail-label {
            width: 130px;
            font-weight: bold;
        }
        .detail-value {
            flex: 1;
        }
        .project-info {
            margin-bottom: 15px;
        }
        .project-row {
            display: flex;
            margin-bottom: 4px;
            font-size: 11px;
        }
        .project-label {
            width: 110px;
            font-weight: bold;
        }
        .project-value {
            flex: 1;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .totals-section {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
        }
        .terbilang {
            flex: 1;
            border: 1px solid #000;
            padding: 10px;
            font-size: 11px;
            line-height: 1.3;
        }
        .totals {
            width: 260px;
        }
        .total-row {
            display: flex;
            border: 1px solid #000;
            border-bottom: none;
        }
        .total-row:last-child {
            border-bottom: 1px solid #000;
        }
        .total-label {
            flex: 1;
            padding: 6px 10px;
            border-right: 1px solid #000;
            font-size: 11px;
        }
        .total-value {
            width: 130px;
            padding: 6px 10px;
            text-align: right;
            font-size: 11px;
        }
        .payment-info {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 11px;
            line-height: 1.3;
        }
        .signature-section {
            display: flex;
            justify-content: space-around;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            margin-top: 60px;
            padding-top: 5px;
            border-top: 1px solid #000;
            font-size: 10px;
        }
        .notes {
            font-size: 10px;
            margin-top: 12px;
            line-height: 1.5;
        }
        .footer {
            text-align: right;
            font-size: 10px;
            margin-top: 10px;
        }
        
        /* Simple item list style (tanpa tabel) - DIUBAH */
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
        
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }
            
            body {
                margin: 0;
                padding: 0;
                font-size: 11px;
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
            
            /* Footer yang berulang di setiap halaman */
            .print-footer {
                position: running(footer);
                text-align: right;
                font-size: 9px;
                color: #666;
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
            
            /* Tambahan untuk Chrome/Edge yang sering menampilkan title */
            @page {
                margin-top: 0;
                margin-bottom: 0;
            }
            
            /* Untuk beberapa browser */
            body {
                -webkit-print-color-adjust: exact;
            }
        }
        
        @media screen {
            .container {
                border: 2px solid #ccc;
                padding: 15px;
                margin: 20px auto;
            }
            
            .print-footer {
                display: none;
            }
        }
        
    </style>
</head>

<body>
<div class="no-print" style="margin-bottom:10px; padding: 10px;">
    <!-- Ganti dengan fungsi khusus untuk print -->
    <button onclick="printWithoutTitle()">🖨 Print / Save PDF</button>
    <span style="margin-left: 10px; color: #666;">Mode preview: border hanya tampil di layar, hilang saat print</span>
</div>

    <div class="container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="company-info">
                <div class="company-logo">
                    <img src="{{ asset('images/logo atl.png') }}" alt="Logo ATL">
                </div>
                <div class="territory-name">Teritori: 01.02</div>
                {{-- <div class="company-detail">
                    SBU Kalimalang<br>
                    Jl. Raya Kalimalang Blok G17 No. 4D<br>
                    Pondok Kelapa - Jakarta Timur 13450<br>
                    Telp. 021-869 050 50 Fax. 021-864 6916
                </div> --}}
            </div>
            {{-- <div class="title-section">
                <div class="main-title">SALES ORDER</div>
                <div class="sub-title">Nomor Sales Order</div>
                <div style="font-size: 12px; font-weight: bold;">SO-0002</div>
            </div> --}}
            <div class="ppn-info">
                <div class="ppn-box">
                    <div class="ppn-label">Pengusaha Kena Pajak :</div>
                    <div><strong>Nama</strong> PT. ATAP TEDUH LESTARI</div>
                    <div><strong>Alamat</strong> Jl. Gatot Subroto Kav. 53 Gedung JDC 4 SR 1</div>
                    <div>Petamburan, Tanah Abang - Jakarta Pusat</div>
                    <div><strong>NPWP:</strong> 02.399.400.7-072.000</div>
                </div>
            </div>
        </div>

        <!-- Title -->
        <div class="title-box">
            <div>SALES ORDER</div>
            <div>No SO-002</div>
        </div>

        <!-- Customer & Delivery Info -->
        <div class="info-grid">
            <div class="info-box">
                <div class="info-label">Pemesan</div>
                <div class="info-content">
                    PT. ABCDEFG<br>
                    {{-- Jl. Sudirman No. 123<br>
                    Jakarta Selatan<br> --}}
                    NPWP : 123456789
                </div>
            </div>
            <div class="info-box">
                <div class="info-label">Kirim Ke</div>
                <div class="info-content">
                    JAKARTA TIMUR<br>
                    Jl. Pemuda No. 45<br>
                    Telp: 021-123456
                </div>
            </div>
        </div>

        <!-- Order Details -->
        <div class="order-details">
            <div class="detail-left">
                <div class="detail-row">
                    <div class="detail-label">No Proyek</div>
                    <div class="detail-value">: SWY.RT.000464</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Nama Proyek</div>
                    <div class="detail-value">: Pembangunan Rumah YS House Jakarta Timur</div>
                </div>
            </div>
            <div class="detail-right">
                {{-- <div class="detail-row">
                    <div class="detail-label">Sales Order</div>
                    <div class="detail-value">: SO-0002</div>
                </div> --}}
                <div class="detail-row">
                    <div class="detail-label">Tgl. Sales Order</div>
                    <div class="detail-value">: 4 Des 2025</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">No Reff. Penawaran</div>
                    <div class="detail-value">: 222222</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label"><strong>Syarat Pembayaran</strong></div>
                    <div class="detail-value">: <strong>Cash Before Delivery </strong></div>
                </div>
            </div>
        </div>

        <!-- Project Info -->
        {{-- <div class="project-info">
            <div class="project-row">
                <div class="project-label">Project No.</div>
                <div class="project-value">: SWY.RT.000464</div>
            </div>
            <div class="project-row">
                <div class="project-label">Project Name</div>
                <div class="project-value">: Pembangunan Rumah YS House Jakarta Timur</div>
            </div>
        </div> --}}

        <!-- Simple Item List dengan kolom baru -->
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
            
            <!-- Halaman 1: Item 1-10 -->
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
                    <div class="item-id">ID: 4.99.1.95.02.5B.10</div>
                </div>
                <div class="item-spec-col">Drilling Screw 5 cm</div>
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
                <div class="item-spec-col">Adhesive Sealant</div>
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
                <div class="item-qty">10</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 320.000</div>
                <div class="item-total">Rp 3.200.000</div>
            </div>
            
            <div class="item-row">
                <div class="item-no">6</div>
                <div class="item-name-id">
                    <div class="item-name">Plus Starter Strip</div>
                    <div class="item-id">ID: 3.99.2.05.03.01.01</div>
                </div>
                <div class="item-spec-col">Starter strip for roofing</div>
                <div class="item-qty">20</div>
                <div class="item-unit">Roll</div>
                <div class="item-price">Rp 275.000</div>
                <div class="item-total">Rp 5.500.000</div>
            </div>
            
            <div class="item-row">
                <div class="item-no">7</div>
                <div class="item-name-id">
                    <div class="item-name">Hip and Ridge AR</div>
                    <div class="item-id">ID: 3.99.2.05.04.01.01</div>
                </div>
                <div class="item-spec-col">Hip and ridge material</div>
                <div class="item-qty">18</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 185.000</div>
                <div class="item-total">Rp 3.330.000</div>
            </div>
            
            <div class="item-row">
                <div class="item-no">8</div>
                <div class="item-name-id">
                    <div class="item-name">Detail A - Material Tambahan</div>
                    <div class="item-id">ID: 8.01.2.03.04.05.06</div>
                </div>
                <div class="item-spec-col">Material tambahan untuk atap</div>
                <div class="item-qty">5</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 150.000</div>
                <div class="item-total">Rp 750.000</div>
            </div>
            
            <div class="item-row">
                <div class="item-no">9</div>
                <div class="item-name-id">
                    <div class="item-name">Detail B - Baut Khusus</div>
                    <div class="item-id">ID: 9.02.3.04.05.06.07</div>
                </div>
                <div class="item-spec-col">Baut khusus anti karat</div>
                <div class="item-qty">50</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 25.000</div>
                <div class="item-total">Rp 1.250.000</div>
            </div>
            
            <div class="item-row">
                <div class="item-no">10</div>
                <div class="item-name-id">
                    <div class="item-name">Detail C - Sealant Premium</div>
                    <div class="item-id">ID: 10.03.4.05.06.07.08</div>
                </div>
                <div class="item-spec-col">Sealant premium tahan air</div>
                <div class="item-qty">12</div>
                <div class="item-unit">Tube</div>
                <div class="item-price">Rp 75.000</div>
                <div class="item-total">Rp 900.000</div>
            </div>
            
            <!-- Halaman 2 dimulai di sini -->
            <div class="continued-footer">Dilanjutkan ke halaman berikutnya...</div>
        </div>
        
        <!-- Halaman 2 (akan tampil di print) -->
        <div class="page-break"></div>
        
        <!-- Header untuk halaman 2 -->
        {{-- <div class="header-section" style="margin-top: 0;">
            <div class="company-info">
                <div class="company-logo">
                    <img src="{{ asset('images/logo atl.png') }}" alt="Logo ATL">
                </div>
                <div class="territory-name">Teritori: 01.02</div>
                <div class="company-detail">
                    SBU Kalimalang<br>
                    Jl. Raya Kalimalang Blok G17 No. 4D<br>
                    Pondok Kelapa - Jakarta Timur 13450
                </div>
            </div>
            <div class="title-section">
                <div class="main-title">SALES ORDER</div>
                <div class="sub-title">(Lanjutan)</div>
                <div style="font-size: 12px; font-weight: bold;">SO-0002</div>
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
            
            <!-- Lanjutan dari halaman 1 -->
            <div class="item-row">
                <div class="item-no">11</div>
                <div class="item-name-id">
                    <div class="item-name">Detail D - Flashing Aluminum</div>
                    <div class="item-id">ID: 11.04.5.06.07.08.09</div>
                </div>
                <div class="item-spec-col">Flashing aluminum 0.8mm</div>
                <div class="item-qty">8</div>
                <div class="item-unit">Lbr</div>
                <div class="item-price">Rp 125.000</div>
                <div class="item-total">Rp 1.000.000</div>
            </div>
            
            <div class="item-row">
                <div class="item-no">12</div>
                <div class="item-name-id">
                    <div class="item-name">Detail E - Vent Pipe</div>
                    <div class="item-id">ID: 12.05.6.07.08.09.10</div>
                </div>
                <div class="item-spec-col">PVC vent pipe 4 inch</div>
                <div class="item-qty">6</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 85.000</div>
                <div class="item-total">Rp 510.000</div>
            </div>
            
            <div class="item-row">
                <div class="item-no">13</div>
                <div class="item-name-id">
                    <div class="item-name">Detail F - Roof Insulation</div>
                    <div class="item-id">ID: 13.06.7.08.09.10.11</div>
                </div>
                <div class="item-spec-col">Insulation material R-30</div>
                <div class="item-qty">15</div>
                <div class="item-unit">Roll</div>
                <div class="item-price">Rp 200.000</div>
                <div class="item-total">Rp 3.000.000</div>
            </div>
            
            <div class="item-row">
                <div class="item-no">14</div>
                <div class="item-name-id">
                    <div class="item-name">Detail G - Gutter System</div>
                    <div class="item-id">ID: 14.07.8.09.10.11.12</div>
                </div>
                <div class="item-spec-col">PVC gutter system 6m</div>
                <div class="item-qty">4</div>
                <div class="item-unit">Set</div>
                <div class="item-price">Rp 450.000</div>
                <div class="item-total">Rp 1.800.000</div>
            </div>
            
            <div class="item-row">
                <div class="item-no">15</div>
                <div class="item-name-id">
                    <div class="item-name">Detail H - Downspout</div>
                    <div class="item-id">ID: 15.08.9.10.11.12.13</div>
                </div>
                <div class="item-spec-col">Downspout 3x4 inch</div>
                <div class="item-qty">10</div>
                <div class="item-unit">Pcs</div>
                <div class="item-price">Rp 95.000</div>
                <div class="item-total">Rp 950.000</div>
            </div>
            
            <!-- Jasa dan PPN -->
            <div class="item-row">
                <div class="item-no">16</div>
                <div class="item-name-id">
                    <div class="item-name">Jasa Pasang Rangka Atap</div>
                    <div class="item-id"></div>
                </div>
                <div class="item-spec-col">Pemasangan rangka atap baja ringan</div>
                <div class="item-qty">1</div>
                <div class="item-unit">M2</div>
                <div class="item-price">Rp 5.000.000</div>
                <div class="item-total">Rp 5.000.000</div>
            </div>
            
            <div class="item-row">
                <div class="item-no">17</div>
                <div class="item-name-id">
                    <div class="item-name">Jasa Transport Material</div>
                    <div class="item-id"></div>
                </div>
                <div class="item-spec-col">Transportasi material ke lokasi</div>
                <div class="item-qty">1</div>
                <div class="item-unit">Rit</div>
                <div class="item-price">Rp 500.000</div>
                <div class="item-total">Rp 500.000</div>
            </div>
            
            {{-- <div class="item-row">
                <div class="item-no">18</div>
                <div class="item-name-id">
                    <div class="item-name">PPN Keluaran</div>
                    <div class="item-id"></div>
                </div>
                <div class="item-spec-col">Pajak Pertambahan Nilai 11%</div>
                <div class="item-qty">1</div>
                <div class="item-unit"></div>
                <div class="item-price">7.038.400</div>
                <div class="item-total">7.038.400</div>
            </div> --}}
            
            <div class="item-row" style="border-top: 2px solid #000; font-weight: bold;">
                <div class="item-no"></div>
                <div class="item-name-id" style="text-align: right;">TOTAL</div>
                <div class="item-spec-col"></div>
                <div class="item-qty"></div>
                <div class="item-unit"></div>
                <div class="item-price"></div>
                <div class="item-total">Rp 73.108.400</div>
            </div>
        </div>

        <!-- Totals Section untuk halaman 2 -->
        <div class="totals-section">
            <div class="terbilang">
                <strong>Terbilang :</strong><br>
                # TUJUH PULUH TIGA JUTA SERATUS DELAPAN RIBU EMPAT RATUS RUPIAH #
            </div>
            <div class="totals">
                <div class="total-row">
                    <div class="total-label">Sub Total</div>
                    <div class="total-value">Rp 66.070.000</div>
                </div>
                <div class="total-row">
                    <div class="total-label">PPN 11%</div>
                    <div class="total-value">Rp 7.038.400</div>
                </div>
                <div class="total-row">
                    <div class="total-label"><strong>TOTAL</strong></div>
                    <div class="total-value"><strong>Rp 73.108.400</strong></div>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="payment-info">
            <strong>* Pembayaran ditransfer ke : BANK MANDIRI 1660000656538 an. PT. Atap Teduh Lestari</strong>
            {{-- <br>
            * Harap mencantumkan No. SO pada saat pembayaran --}}
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <strong>PEMESAN</strong>
                <div class="signature-line"></div>
                <div>PT. ABCDEFG</div>
            </div>
            <div class="signature-box">
                <strong>PT. Atap Teduh Lestari</strong>
                <div class="signature-line"></div>
                <div>01.02</div>
            </div>
        </div>

        <!-- Notes -->
        <div class="notes">
            <strong>Note: * Sales Order bukan bukti pembayaran yang sah</strong><br>
            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* Sales Order tidak dapat dibatalkan</strong><br>
            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* Barang dapat dikirim setelah ada pembayaran uang muka/lunas</strong>
        </div>

        <!-- Footer -->
        <div class="footer">
            Printed 4/12/2025 14:30:00 &nbsp; Hal. (2)
        </div>
    </div>

    <!-- JavaScript untuk menghilangkan title saat print -->
    <script>
        // Fungsi untuk print tanpa title
        function printWithoutTitle() {
            // Simpan title asli
            const originalTitle = document.title;
            
            // Kosongkan title
            document.title = '';
            
            // Trigger print
            window.print();
            
            // Kembalikan title setelah delay
            setTimeout(() => {
                document.title = originalTitle;
            }, 500);
        }
        
        // Event listener untuk beforeprint
        window.addEventListener('beforeprint', () => {
            document.title = '';
        });
        
        // Event listener untuk afterprint
        window.addEventListener('afterprint', () => {
            document.title = 'Sales Order';
        });
    </script>
</body>
</html>