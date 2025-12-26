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
            margin: 20px;
            line-height: 1.4;
        }
        .container {
            max-width: 210mm;
            margin: 0 auto;
            border: 2px solid #000;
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
            width: 100px;
            height: 70px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            margin-bottom: 5px;
        }
        .company-name {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 3px;
        }
        .title-section {
            flex: 1;
            text-align: center;
        }
        .title {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 10px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 10px;
        }
        table th {
            background: #f5f5f5;
            text-align: center;
            font-weight: bold;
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
            grid-template-columns: 1fr 1fr 1fr 1fr;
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
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="company-info">
                <div class="company-logo logo-placeholder">
                    LOGO<br>PT. MITRA<br>A
                </div>
                <div class="company-name">PT. MITRA A</div>
                <div style="font-size: 10px;">
                    <strong>PT. MITRA A</strong> Jl. Raya Kalimalang<br>
                    Jakarta Timur 13450<br>
                    Telp.   Fax. <br>
                    E-mail : <br>
                    Website : 
                </div>
            </div>
            <div class="title-section">
                <div class="title">Purchase Order</div>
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
                <div class="po-details-row">
                    <div class="po-label">No. PO/Purchase</div>
                    <div class="po-value">: PO/HO1/000001</div>
                </div>
                <div class="po-details-row">
                    <div class="po-label">Tgl PO/Purchase</div>
                    <div class="po-value">: 22 Des 2025</div>
                </div>
                <div class="po-details-row">
                    <div class="po-label">Tanggal Kirim</div>
                    <div class="po-value">: 25 Des 2025</div>
                </div>
                <div class="po-details-row">
                    <div class="po-label">Syarat Pembayaran</div>
                    <div class="po-value">:</div>
                </div>
            </div>
            <div class="vendor-box">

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

                <div style="font-weight: bold; margin-bottom: 6px;">
                    CC: SBU Kalimalang
                </div>
            </div>
        </div>

        <!-- Product Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No.</th>
                    <th style="width: 8%;">Kd/ID</th>
                    <th style="width: 30%;">Nama Barang/Jasa</th>
                    <th style="width: 15%;">Keterangan</th>
                    <th style="width: 10%;">Kuantitas</th>
                    <th style="width: 7%;">Unit</th>
                    <th style="width: 12%;">Harga<br>Satuan</th>
                    <th style="width: 13%;">Total Harga</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>1.02.3.04.05.06.07</td>
                    <td>IKO Cambridge<br></td>
                    <td></td>
                    <td class="text-center">1</td>
                    <td class="text-center">Bundle</td>
                    <td class="text-right">1.120.000</td>
                    <td class="text-right">1.120.000</td>
                </tr>
                {{-- <tr>
                    <td class="text-center">2</td>
                    <td>DI</td>
                    <td>NOK V PANJANG ECOROOF HITAM</td>
                    <td></td>
                    <td class="text-right">35</td>
                    <td class="text-center">PCS</td>
                    <td class="text-right">48.100</td>
                    <td class="text-right">1.683.500</td>
                </tr> --}}
                <tr>
                    <td class="text-center">2</td>
                    <td></td>
                    <td>PPN Masukan</td>
                    <td></td>
                    <td class="text-right">123.200</td>
                    <td class="text-center">1</td>
                    <td class="text-right">1</td>
                    <td class="text-right">123.200</td>
                </tr>
            </tbody>
        </table>

        <!-- Totals Section -->
        <div class="totals-section">
            <div class="additional-info">
                <div class="info-row">
                    <div class="info-label">Pengiriman Dari</div>
                    <div>: Jakarta</div>
                </div>
                <div class="info-row">
                    <div class="info-label">No. SO/PP</div>
                    <div>:</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Project No.</div>
                    <div>:</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Project Name</div>
                    <div>:</div>
                </div>
                <div class="info-row">
                    <div class="info-label">PO Partner</div>
                    <div>: PO/MTR1/000001</div>
                </div>
            </div>
            <div class="totals">
                <div class="total-row">
                    <div>Sub Total</div>
                    <div>IDR 1.243.200</div>
                </div>
                <div class="total-row">
                    <div>Diskon</div>
                    <div>IDR 0</div>
                </div>
                <div class="total-row">
                    <div>Dasar Pengenaan Pajak (DPP)</div>
                    <div>IDR 0</div>
                </div>
                <div class="total-row">
                    <div>PPN</div>
                    <div>IDR 0</div>
                </div>
                <div class="total-row">
                    <div><strong>TOTAL</strong></div>
                    <div><strong>IDR 1.243.200</strong></div>
                </div>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <strong>Purchasing</strong>
                <div class="signature-line">
                    Tanggal:
                </div>
            </div>
            <div class="signature-box">
                <strong>Keuangan</strong>
                <div class="signature-line">
                    Tanggal:
                </div>
            </div>
            <div class="signature-box">
                <strong>Pemilik Partner</strong>
                <div class="signature-line">
                    {{-- <strong>PT. ATAP TEDUH LESTARI</strong><br> --}}
                    Tanggal:
                </div>
            </div>
            <div class="signature-box">
                <strong>SBU Kalimalang</strong>
                <div class="signature-line">
                    Tanggal:
                </div>
            </div>
        </div>

        <!-- Delivery and Memo Section -->
        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
            <div style="flex: 1; border: 1px solid #000; padding: 10px;">
                <div style="font-weight: bold; margin-bottom: 5px;">Harap dikirim ke alamat:</div>
                <div>PT. ABCD Jakarta</div>
            </div>
            <div style="flex: 1; border: 1px solid #000; padding: 10px;">
                <div style="font-weight: bold; margin-bottom: 5px;">Memo:</div>
                <div>Pembangunan RT Jakarta Timur</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            2025.12.19 15:59
        </div>
    </div>
</body>
</html>