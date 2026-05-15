<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laba/Rugi - {{ $salesOrder->nomor_so }}</title>
    <style>
        @media print {
            head title {
                display: none !important;
            }
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #000;
            margin: 20px 0 0 0;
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
            flex: 1;
            margin: 0 20px;
            text-align: center;
        }
        .main-title {
            font-weight: bold;
            font-size: 22px;
            margin-bottom: 2px;
            color: #1e40af;
        }
        .sub-title {
            font-size: 12px;
            font-weight: bold;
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
            text-align: left;
        }
        .ppn-label {
            font-weight: bold;
            font-size: 12px;
        }
        
        /* Info Box */
        .info-box {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 15px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .info-item {
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
            font-size: 11px;
            color: #555;
        }
        .info-value {
            font-size: 12px;
            font-weight: 500;
        }
        
        /* Summary Cards */
        .summary-section {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }
        .summary-card {
            flex: 1;
            border: 1px solid #000;
            padding: 12px;
            border-radius: 4px;
        }
        .summary-card.profit {
            background: #f0fdf4;
            border-color: #059669;
        }
        .summary-card.loss {
            background: #fef2f2;
            border-color: #b91c1c;
        }
        .summary-card.blue {
            background: #eff6ff;
            border-color: #1e40af;
        }
        .summary-card.yellow {
            background: #fef9e7;
            border-color: #b45309;
        }
        .summary-card.purple {
            background: #f5f3ff;
            border-color: #6d28d9;
        }
        .summary-label {
            font-size: 11px;
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
        }
        .summary-value {
            font-size: 18px;
            font-weight: bold;
        }
        .summary-value.profit { color: #059669; }
        .summary-value.loss { color: #b91c1c; }
        .summary-value.blue { color: #1e40af; }
        .summary-value.yellow { color: #b45309; }
        .summary-value.purple { color: #6d28d9; }
        
        /* Item List */
        .item-list {
            margin-bottom: 15px;
        }
        .item-row {
            display: flex;
            border-bottom: 1px solid #000;
            padding: 5px 0;
            font-size: 11px;
            page-break-inside: avoid;
        }
        .item-row:first-child {
            border-top: 1px solid #000;
        }
        .item-header {
            font-weight: bold;
            background: #f5f5f5;
            font-size: 11px;
        }
        .item-no { width: 35px; text-align: center; }
        .item-code { width: 80px; text-align: left; }
        .item-name { width: 200px; text-align: left; }
        .item-qty { width: 50px; text-align: center; }
        .item-unit { width: 50px; text-align: center; }
        .item-price { width: 100px; text-align: right; padding-right: 8px; }
        .item-total-jual { width: 110px; text-align: right; padding-right: 8px; }
        .item-hpp-unit { width: 100px; text-align: right; padding-right: 8px; }
        .item-total-hpp { width: 110px; text-align: right; padding-right: 8px; }
        .item-profit { width: 120px; text-align: right; padding-right: 8px; }
        .item-margin { width: 60px; text-align: right; padding-right: 8px; }
        
        .product-name {
            font-weight: bold;
            margin-bottom: 2px;
        }
        .product-code {
            font-size: 10px;
            color: #666;
        }
        
        .text-profit { color: #059669; font-weight: bold; }
        .text-loss { color: #b91c1c; font-weight: bold; }
        
        /* Totals Section */
        .totals-section {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
            margin-top: 20px;
        }
        .terbilang {
            flex: 1;
            border: 1px solid #000;
            padding: 10px;
            font-size: 11px;
            line-height: 1.3;
        }
        .totals {
            width: 350px;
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
            width: 150px;
            padding: 6px 10px;
            text-align: right;
            font-size: 11px;
        }
        
        /* Notes & Footer */
        .notes {
            font-size: 10px;
            margin-top: 15px;
            line-height: 1.5;
        }
        .footer {
            text-align: right;
            font-size: 10px;
            margin-top: 15px;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }
        
        /* Warning Box */
        .warning-box {
            background: #fef9e7;
            border: 1px solid #fbbf24;
            padding: 8px 12px;
            margin-bottom: 15px;
            font-size: 11px;
            border-radius: 4px;
        }
        
        /* Page break */
        .page-break {
            page-break-before: always;
        }
        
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
            
            .summary-card.profit,
            .summary-card.loss,
            .summary-card.blue,
            .summary-card.yellow,
            .summary-card.purple {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            @page {
                @bottom-right {
                    content: "Halaman " counter(page) " dari " counter(pages);
                    font-size: 9px;
                    color: #666;
                }
            }
            
            .item-row {
                page-break-inside: avoid;
                page-break-after: auto;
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
    <button onclick="printWithoutTitle()" style="padding: 8px 16px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">🖨 Print / Save PDF</button>
    <button onclick="window.close()" style="padding: 8px 16px; background-color: #f44336; color: white; border: none; border-radius: 4px; cursor: pointer;">Tutup</button>
    <span style="margin-left: 10px; color: #666;">Mode preview: border hanya tampil di layar, hilang saat print</span>
</div>

@php
    use Carbon\Carbon;
    $now = Carbon::now('Asia/Jakarta');
    
    // Data laba rugi
    $profitLoss = $salesOrder->profit_loss;
    $profitLossSummary = $salesOrder->profit_loss_summary;
    
    // Hitung produk tanpa HPP
    $produkTanpaHpp = collect($profitLoss['items'])->filter(function($item) {
        return $item['hpp'] == 0;
    })->count();
    
    // Kode wilayah
    $kodeWilayah = '00.00';
    if (preg_match('/SO\/ATL\/([\d.]+)\//', $salesOrder->nomor_so, $matches)) {
        $kodeWilayah = $matches[1];
    }
    
    // Untuk pagination
    $items = $profitLoss['items'];
    $itemsPerPage = 12;
    $itemChunks = array_chunk($items, $itemsPerPage);
    $totalPages = count($itemChunks);
@endphp

<div class="container">
    <!-- Header Section -->
    <div class="header-section">
        <div class="company-info">
            <div class="company-logo">
                <img src="{{ asset('images/logo atl.png') }}" alt="Logo ATL">
            </div>
            <div class="territory-name">Teritori: {{ $kodeWilayah }}</div>
        </div>
        
        <!-- Title Section -->
        <div class="title-section">
            <div class="main-title">LAPORAN LABA / RUGI</div>
            <div class="sub-title">No. SO: {{ $salesOrder->nomor_so }}</div>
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

    <!-- Informasi Sales Order -->
    <div class="info-box">
        <div style="display: flex; gap: 20px; margin-bottom: 10px;">
            <div style="flex: 2;">
                <div class="info-item">
                    <span class="info-label">No. Sales Order</span>
                    <div class="info-value">{{ $salesOrder->nomor_so }}</div>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal SO</span>
                    <div class="info-value">{{ $salesOrder->tanggal_so->format('d/m/Y') }}</div>
                </div>
                <div class="info-item">
                    <span class="info-label">Pemesan</span>
                    <div class="info-value">{{ $salesOrder->customer->customer_name }}</div>
                </div>
            </div>
            <div style="flex: 3;">
                <div class="info-item">
                    <span class="info-label">Nama Proyek</span>
                    <div class="info-value">{{ $salesOrder->nama_proyek ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <span class="info-label">Alamat Proyek</span>
                    <div class="info-value">{{ $salesOrder->alamat_proyek ?? '-' }}</div>
                </div>
                @if($salesOrder->npwp)
                <div class="info-item">
                    <span class="info-label">NPWP</span>
                    <div class="info-value">{{ $salesOrder->npwp }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Warning jika ada produk tanpa HPP -->
    @if($produkTanpaHpp > 0)
    <div class="warning-box">
        <strong>⚠️ Perhatian:</strong> Terdapat {{ $produkTanpaHpp }} produk yang tidak memiliki data HPP. 
        Perhitungan laba/rugi untuk produk tersebut menggunakan HPP = 0.
    </div>
    @endif

    <!-- Summary Cards -->
    <div class="summary-section">
        <div class="summary-card blue">
            <div class="summary-label">Total Penjualan</div>
            <div class="summary-value blue">Rp {{ number_format($profitLossSummary['total_harga_jual'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card yellow">
            <div class="summary-label">Total HPP</div>
            <div class="summary-value yellow">Rp {{ number_format($profitLossSummary['total_hpp'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card {{ $profitLossSummary['total_laba_rugi'] >= 0 ? 'profit' : 'loss' }}">
            <div class="summary-label">{{ $profitLossSummary['total_laba_rugi'] >= 0 ? 'Laba' : 'Rugi' }} Kotor</div>
            <div class="summary-value {{ $profitLossSummary['total_laba_rugi'] >= 0 ? 'profit' : 'loss' }}">
                Rp {{ number_format(abs($profitLossSummary['total_laba_rugi']), 0, ',', '.') }}
            </div>
        </div>
        <div class="summary-card purple">
            <div class="summary-label">Margin</div>
            <div class="summary-value purple">{{ $profitLossSummary['margin_percent'] }}%</div>
        </div>
    </div>

    <!-- Tabel Perhitungan Laba/Rugi per Item -->
    <div class="item-list">
        <div class="item-row item-header">
            <div class="item-no">No.</div>
            <div class="item-code">Kode</div>
            <div class="item-name">Nama Produk</div>
            <div class="item-qty">Qty</div>
            <div class="item-unit">Unit</div>
            <div class="item-price">Harga/Unit</div>
            <div class="item-total-jual">Total Jual</div>
            <div class="item-hpp-unit">HPP/Unit</div>
            <div class="item-total-hpp">Total HPP</div>
            <div class="item-profit">Laba/Rugi</div>
            <div class="item-margin">Margin</div>
        </div>
        
        @foreach($itemChunks as $chunkIndex => $chunkItems)
            @foreach($chunkItems as $index => $item)
                @php
                    $itemNumber = ($chunkIndex * $itemsPerPage) + $loop->iteration;
                @endphp
                <div class="item-row">
                    <div class="item-no">{{ $itemNumber }}</div>
                    <div class="item-code">{{ $item['kode_produk'] }}</div>
                    <div class="item-name">
                        <div class="product-name">{{ $item['nama_produk'] }}</div>
                    </div>
                    <div class="item-qty">{{ number_format($item['qty'], 2) }}</div>
                    <div class="item-unit">{{ $item['unit'] ?? '-' }}</div>
                    <div class="item-price">Rp {{ number_format($item['harga_jual'], 0, ',', '.') }}</div>
                    <div class="item-total-jual">Rp {{ number_format($item['total_harga_jual'], 0, ',', '.') }}</div>
                    <div class="item-hpp-unit">
                        @if($item['hpp'] > 0)
                            Rp {{ number_format($item['hpp'], 0, ',', '.') }}
                        @else
                            <span style="color: #b45309;">0</span>
                        @endif
                    </div>
                    <div class="item-total-hpp">
                        @if($item['total_hpp'] > 0)
                            Rp {{ number_format($item['total_hpp'], 0, ',', '.') }}
                        @else
                            <span style="color: #b45309;">Rp 0</span>
                        @endif
                    </div>
                    <div class="item-profit {{ $item['laba_rugi'] >= 0 ? 'text-profit' : 'text-loss' }}">
                        Rp {{ number_format(abs($item['laba_rugi']), 0, ',', '.') }}
                        @if($item['laba_rugi'] >= 0)
                            <span style="font-size: 9px;">(L)</span>
                        @else
                            <span style="font-size: 9px;">(R)</span>
                        @endif
                        @if($item['hpp'] == 0)
                            <span style="font-size: 8px; color: #b45309; display: block;">*tanpa HPP</span>
                        @endif
                    </div>
                    <div class="item-margin {{ $item['margin_percent'] >= 0 ? 'text-profit' : 'text-loss' }}">
                        {{ $item['margin_percent'] }}%
                    </div>
                </div>
            @endforeach

            @if(!$loop->last)
                <div class="continued-footer">Dilanjutkan ke halaman berikutnya...</div>
                <div class="page-break"></div>
            @endif
        @endforeach
    </div>

    <!-- Totals Section -->
    <div class="totals-section">
        <div class="terbilang">
            <strong>Ringkasan :</strong><br>
            • Total Item: {{ count($items) }} produk<br>
            • Produk dengan HPP: {{ count($items) - $produkTanpaHpp }}<br>
            • Produk tanpa HPP: {{ $produkTanpaHpp }}<br>
            • Margin: {{ $profitLossSummary['margin_percent'] }}%
        </div>
        <div class="totals">
            <div class="total-row">
                <div class="total-label">Total Penjualan</div>
                <div class="total-value">Rp {{ number_format($profitLossSummary['total_harga_jual'], 0, ',', '.') }}</div>
            </div>
            <div class="total-row">
                <div class="total-label">Total HPP</div>
                <div class="total-value">Rp {{ number_format($profitLossSummary['total_hpp'], 0, ',', '.') }}</div>
            </div>
            <div class="total-row">
                <div class="total-label"><strong>LABA / RUGI</strong></div>
                <div class="total-value" style="{{ $profitLossSummary['total_laba_rugi'] >= 0 ? 'color: #059669;' : 'color: #b91c1c;' }} font-weight: bold;">
                    Rp {{ number_format(abs($profitLossSummary['total_laba_rugi']), 0, ',', '.') }}
                    ({{ $profitLossSummary['total_laba_rugi'] >= 0 ? 'Laba' : 'Rugi' }})
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Perhitungan -->
    <div class="info-box" style="margin-top: 15px; background: #f9fafb;">
        <div style="display: flex; gap: 20px;">
            <div style="flex: 1;">
                <strong>Metode Perhitungan:</strong><br>
                • Harga Jual = Harga per unit × Qty<br>
                • HPP = HPP per unit × Qty<br>
                • Laba/Rugi = Total Jual - Total HPP<br>
                • Diskon per item sudah termasuk<br>
                • Diskon header & PPN tidak termasuk
            </div>
            <div style="flex: 1;">
                <strong>Statistik:</strong><br>
                • Total Item: {{ count($items) }} produk<br>
                • Total Quantity: {{ collect($items)->sum('qty') }}<br>
                • Tanggal Laporan: {{ $now->format('d/m/Y H:i:s') }}
            </div>
        </div>
    </div>

    <!-- Notes -->
    <div class="notes">
        <strong>Catatan:</strong> * Perhitungan laba/rugi menggunakan data HPP dari master produk pada saat laporan dibuat.<br>
        @if($produkTanpaHpp > 0)
        <strong style="color: #b45309;">* Terdapat {{ $produkTanpaHpp }} produk tanpa HPP, harap lengkapi data master produk.</strong><br>
        @endif
        * Laporan ini bukan merupakan bukti keuangan yang sah, hanya untuk analisis internal.
    </div>

    <!-- Signature Section -->
    <div class="signature-section" style="display: flex; justify-content: space-around; margin-top: 30px; margin-bottom: 15px;">
        <div style="text-align: center; width: 200px;">
            <strong>Dibuat Oleh,</strong>
            <div style="margin-top: 60px; padding-top: 5px; border-top: 1px solid #000; font-size: 10px;"></div>
            <div style="font-size: 10px;">{{ $salesOrder->creator->name ?? 'System' }}</div>
        </div>
        <div style="text-align: center; width: 200px;">
            <strong>Mengetahui,</strong>
            <div style="margin-top: 60px; padding-top: 5px; border-top: 1px solid #000; font-size: 10px;"></div>
            <div style="font-size: 10px;">{{ $kodeWilayah }}</div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        Printed {{ $now->format('d/m/Y H:i:s') }} &nbsp; Hal. ({{ $page ?? 1 }})
    </div>
</div>

<!-- JavaScript untuk menghilangkan title saat print -->
<script>
    function printWithoutTitle() {
        const originalTitle = document.title;
        document.title = '';
        window.print();
        setTimeout(() => {
            document.title = originalTitle;
        }, 500);
    }
    
    window.addEventListener('beforeprint', () => {
        document.title = '';
    });
    
    window.addEventListener('afterprint', () => {
        document.title = 'Laba/Rugi - {{ $salesOrder->nomor_so }}';
    });
</script>
</body>
</html>