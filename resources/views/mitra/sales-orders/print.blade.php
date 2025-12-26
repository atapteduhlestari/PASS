<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Order</title>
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
            width: 80px;
            height: 60px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            margin-bottom: 5px;
        }
        .company-name {
            font-weight: bold;
            font-size: 11px;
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
            font-size: 13px;
            margin-bottom: 10px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }
        .info-box {
            border: 1px solid #000;
            padding: 8px;
            min-height: 80px;
        }
        .info-label {
            font-weight: bold;
            margin-bottom: 3px;
        }
        .order-details {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        .detail-left {
            flex: 1;
        }
        .detail-right {
            flex: 1;
        }
        .detail-row {
            display: flex;
            margin-bottom: 3px;
        }
        .detail-label {
            width: 140px;
        }
        .project-info {
            margin-bottom: 15px;
        }
        .project-row {
            display: flex;
            margin-bottom: 3px;
        }
        .project-label {
            width: 120px;
            font-weight: bold;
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
            gap: 10px;
            margin-bottom: 15px;
        }
        .terbilang {
            flex: 1;
            border: 1px solid #000;
            padding: 8px;
        }
        .totals {
            width: 250px;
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
            padding: 5px 8px;
            border-right: 1px solid #000;
        }
        .total-value {
            width: 120px;
            padding: 5px 8px;
            text-align: right;
        }
        .payment-info {
            border: 1px solid #000;
            padding: 8px;
            margin-bottom: 15px;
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
        }
        .notes {
            font-size: 9px;
            margin-top: 10px;
            line-height: 1.6;
        }
        .footer {
            text-align: right;
            font-size: 9px;
            margin-top: 10px;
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
                <div class="company-name">PT. Partner A</div>
            </div>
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
            SALES ORDER
        </div>

        <!-- Customer & Delivery Info -->
        <div class="info-grid">
            <div class="info-box">
                <div class="info-label">Pemesan</div>
                <div>PT. ABCDEFG</div>
                <div>NPWP : 123456789</div>
            </div>
            <div class="info-box">
                <div class="info-label">Kirim Ke</div>
                <div>JAKARTA TIMUR</div>
                <div>021-123456</div>
            </div>
        </div>

        <!-- Order Details -->
        <div class="order-details">
            {{-- <div class="detail-left">
                <div class="detail-row">
                    <div class="detail-label">SBU Kalimalang</div>
                    <div>: J. Raya Kalimalang Blok G17 No. 4D</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label"></div>
                    <div>Pondok Kelapa - Jakarta Timur 13450</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label"></div>
                    <div>Telp. 021-869 050 50 Fax. 021-864 6916</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label"></div>
                    <div>E-mail : cc@roof-online.com</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label"></div>
                    <div>Website : roof-online.com</div>
                </div>
            </div> --}}
            <div class="detail-right">
                <div class="detail-row">
                    <div class="detail-label">Sales Order</div>
                    <div>: SO-0002</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tgl PP/Sales Order</div>
                    <div>: 4 Des 2025</div>
                </div>
                {{-- <div class="detail-row">
                    <div class="detail-label">No. Ref Pelanggan</div>
                    <div>: PO/FAT/001820</div>
                </div> --}}
                {{-- <div class="detail-row">
                    <div class="detail-label">No. Kontrak</div>
                    <div>:</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tgl. Kontrak</div>
                    <div>:</div>
                </div> --}}
                <div class="detail-row">
                    <div class="detail-label"><strong>Syarat Pembayaran</strong></div>
                    <div>: <strong>Transfer</strong></div>
                </div>
            </div>
        </div>

        <!-- Project Info -->
        <div class="project-info">
            <div class="project-row">
                <div class="project-label">Project No.</div>
                <div>: FAT.GD.0000001 Nomor sesuai pada di SAS</div>
            </div>
            <div class="project-row">
                <div class="project-label">Project Name</div>
                <div>: Pembangunan RT Jakarta Timur</div>
            </div>
        </div>

        <!-- Product Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No.</th>
                    <th style="width: 35%;">Nama Barang/Jasa</th>
                    <th style="width: 20%;">Spesifikasi</th>
                    <th style="width: 10%;">Kuantitas</th>
                    <th style="width: 7%;">Unit</th>
                    <th style="width: 11%;">Harga<br>Satuan</th>
                    <th style="width: 12%;">Jumlah Harga</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>IKO Cambridge<br>1.02.3.04.05.06.07</td>
                    <td></td>
                    <td class="text-center">1</td>
                    <td class="text-center">Bundle</td>
                    <td class="text-right">1.120.000</td>
                    <td class="text-right">1.120.000</td>
                </tr>
                {{-- <tr>
                    <td class="text-center">2</td>
                    <td>NOK SPANROOF ECO 0.35 POLOS PLUS INSULASI ATAS WARNA BIRU<br>3.99.2.01.01.01.02</td>
                    <td></td>
                    <td class="text-right">160</td>
                    <td class="text-center">PCS</td>
                    <td class="text-right">60.000</td>
                    <td class="text-right">9.600.000</td>
                </tr>
                <tr>
                    <td class="text-center">3</td>
                    <td>PAKU DRILLING SCREW 5 CM<br>4.99.1.95.02.5B.10</td>
                    <td></td>
                    <td class="text-right">18.800</td>
                    <td class="text-center">DUS</td>
                    <td class="text-right">500</td>
                    <td class="text-right">9.400.000</td>
                </tr> --}}
                <tr>
                    <td class="text-center">2</td>
                    <td>PPN Keluaran</td>
                    <td></td>
                    <td class="text-center">123.200</td>
                    <td class="text-center"></td>
                    <td class="text-right">1</td>
                    <td class="text-right">123.200</td>
                </tr>
            </tbody>
        </table>

        <!-- Totals Section -->
        <div class="totals-section">
            <div class="terbilang">
                <strong>Terbilang :</strong><br>
                # SATU JUTA DUA RATUS EMPAT PULUH TIGA DUA RATUS RUPIAH #
            </div>
            <div class="totals">
                <div class="total-row">
                    <div class="total-label">Sub Total Sebelum PPN</div>
                    <div class="total-value">IDR 1.243.200</div>
                </div>
                <div class="total-row">
                    <div class="total-label">PPN</div>
                    <div class="total-value">IDR 0</div>
                </div>
                <div class="total-row">
                    <div class="total-label"><strong>TOTAL</strong></div>
                    <div class="total-value"><strong>IDR 1.243.200</strong></div>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="payment-info">
            <strong>* Pembayaran ditransfer ke : BANK MANDIRI 1660000656538 an. PT. Atap Teduh Lestari</strong><br>
            * Harap mencantumkan No. PP pada saat pembayaran uang muka
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <strong>PEMESAN</strong>
                <div class="signature-line"></div>
            </div>
            <div class="signature-box">
                <strong>Partner</strong>
                <div class="signature-line">PT. Partner A</div>
            </div>
        </div>

        <!-- Notes -->
        <div class="notes">
            <strong>NB1. * PESANAN PERMINTAAN HUKUM BUKTI PEMBAYARAN YANG SAH</strong><br>
            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* PESANAN PERMINTAAN TIDAK DAPAT DIBATALKAN</strong><br>
            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* BARANG DAPAT DIKIRIM SETELAH ADA PEMBAYARAN UANG MUKA/LUNAS</strong>
        </div>

        <!-- Footer -->
        <div class="footer">
            Printed 19/12/2025 09:59:50 &nbsp; Hal. (1)
        </div>
    </div>
</body>
</html>