<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Laba/Rugi · Atap Teduh Lestari</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body { 
            font-family: 'Poppins', sans-serif;
            background: #e5e7eb; 
            margin: 0;
            padding: 20px;
        }
        
        @media screen {
            body { 
                display: flex; 
                flex-direction: column;
                align-items: center; 
                min-height: 100vh; 
            }
            .report-paper { 
                width: 210mm;
                min-height: 297mm;
                background: white; 
                box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2); 
                border: 1px solid #cbd5e1; 
                margin: 0 auto 20px auto;
                padding: 12mm 10mm;
            }
        }
        
        @media print {
            @page {
                size: A4;
                margin: 10mm 12mm;
            }
            
            body { 
                background: white; 
                padding: 0;
                margin: 0;
            }
            
            .report-paper { 
                width: 100%;
                min-height: auto;
                box-shadow: none;
                border: none;
                page-break-after: always;
                margin: 0;
                padding: 0;
            }
            
            thead {
                display: table-header-group;
            }
            
            tr {
                page-break-inside: avoid;
            }
            
            .no-print {
                display: none;
            }
            
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            
            .summary-card,
            .summary-card.profit,
            .summary-card.loss,
            .table-header {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .text-profit {
                color: #059669 !important;
            }
            
            .text-loss {
                color: #dc2626 !important;
            }
            
            .table-header th {
                background-color: #1e3a5f !important;
                color: white !important;
            }
            
            .warning-box {
                background-color: #fef3c7 !important;
            }
            
            .info-grid {
                background-color: #f8fafc !important;
            }
            
            .summary-card {
                background: #1e3a5f !important;
            }
            
            .summary-card.profit {
                background: #059669 !important;
            }
            
            .summary-card.loss {
                background: #b91c1c !important;
            }
        }

        .report-paper { 
            background: white; 
            box-sizing: border-box;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #1e3a5f;
            padding-bottom: 6px;
            margin-bottom: 12px;
            width: 100%;
        }
        
        .logo-container {
            width: 80px;
            flex-shrink: 0;
        }
        
        .logo-container img {
            height: 50px;
            width: auto;
            display: block;
        }
        
        .company-address {
            flex: 1;
            text-align: center;
            font-weight: 600;
            font-size: 8pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.4;
            padding: 0 10px;
        }
        
        .title-section {
            text-align: center;
            margin: 10px 0;
        }
        
        .title-section h1 {
            font-size: 14pt;
            font-weight: 700;
            color: #1e3a5f;
            margin-bottom: 3px;
        }
        
        .title-section p {
            font-size: 8pt;
            color: #64748b;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 15px;
            background: #f8fafc;
            padding: 10px;
            border-radius: 6px;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
        }
        
        .info-label {
            font-size: 7pt;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-value {
            font-size: 8pt;
            font-weight: 600;
            color: #1e293b;
            margin-top: 2px;
        }
        
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .summary-card {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d4a7a 100%);
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
        }
        
        .summary-card.profit {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        }
        
        .summary-card.loss {
            background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%);
        }
        
        .summary-label {
            font-size: 7pt;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .summary-value {
            font-size: 11pt;
            font-weight: 700;
        }
        
        .summary-sub {
            font-size: 7pt;
            opacity: 0.8;
            margin-top: 3px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7pt;
            margin-bottom: 12px;
        }
        
        th, td {
            padding: 6px 4px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .table-header th {
            background-color: #1e3a5f;
            color: white;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 7pt;
            letter-spacing: 0.5px;
            padding: 6px 4px;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-profit {
            color: #059669;
            font-weight: 600;
        }
        
        .text-loss {
            color: #dc2626;
            font-weight: 600;
        }
        
        .signature-area {
            margin-top: 25px;
            display: flex;
            justify-content: flex-start;
            width: 100%;
        }
        
        .signature-left {
            width: 250px;
            text-align: left;
        }
        
        .signature-left p {
            font-size: 8pt;
        }
        
        .signature-left .signature-name {
            font-weight: bold;
            margin-top: 35px;
            margin-bottom: 3px;
        }
        
        .signature-line {
            border-bottom: 1px solid #9ca3af;
            width: 200px;
            margin-top: 5px;
        }
        
        .page-info {
            text-align: right;
            font-size: 7pt;
            color: #94a3b8;
            margin-top: 10px;
        }
        
        .warning-box {
            background: #fef3c7;
            border-left: 3px solid #f59e0b;
            padding: 8px;
            margin-bottom: 15px;
            font-size: 7pt;
            color: #92400e;
        }
        
        .tfoot-total {
            background: #1e3a5f;
            color: white;
            font-weight: 700;
        }
        
        .tfoot-total td {
            padding: 8px 4px;
        }
        
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    @php
        $totalItems = count($labaRugiItems);
        $itemsPerPage = 25;
        $totalPages = ceil($totalItems / $itemsPerPage);
    @endphp

    @for($page = 0; $page < $totalPages; $page++)
    <div class="report-paper {{ $page > 0 ? 'page-break' : '' }}">
        
        {{-- HEADER --}}
        <div class="header-container">
            <div class="logo-container">
                 <img src="{{ asset('images/atl new logo.png') }}" 
                     alt="Logo Perusahaan">
            </div>
            <div class="company-address">
                PT. ATAP TEDUH LESTARI<br>
                JL GATOT SUBROTO KAV.53, JDC BUSINESS CENTER LT.6<br>
                PETAMBURAN TANAH ABANG JAKARTA PUSAT DKI JAKARTA
            </div>
            <div style="width: 80px;"></div>
        </div>

        {{-- TITLE --}}
        <div class="title-section">
            <h1>LAPORAN LABA / RUGI</h1>
            <p>Penawaran No. {{ $penawaran->no_penawaran }}</p>
        </div>

        {{-- INFORMASI PENAWARAN (hanya halaman 1) --}}
        @if($page == 0)
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">No. Penawaran</span>
                <span class="info-value">{{ $penawaran->no_penawaran }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d/m/Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Customer</span>
                <span class="info-value">{{ $customer->company_name ?? $penawaran->penawaran_kepada ?? '-' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Nama Proyek</span>
                <span class="info-value">{{ $penawaran->nama_proyek ?? '-' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">No. Proyek</span>
                <span class="info-value">{{ $penawaran->no_proyek ?? '-' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Tipe Penawaran</span>
                <span class="info-value">{{ $penawaran->tipe_penawaran ?? '-' }}</span>
            </div>
        </div>

        {{-- WARNING jika ada produk tanpa HPP --}}
        @if($produkTanpaHpp > 0)
        <div class="warning-box">
            <strong>⚠️ Perhatian!</strong> Terdapat {{ $produkTanpaHpp }} produk yang tidak memiliki HPP. Perhitungan laba/rugi untuk produk tersebut menggunakan HPP = 0.
        </div>
        @endif

        {{-- RINGKASAN LABA/RUGI --}}
        <div class="summary-cards">
            <div class="summary-card">
                <div class="summary-label">Total Penjualan</div>
                <div class="summary-value">Rp {{ number_format($totalHargaJual, 0, ',', '.') }}</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Total HPP</div>
                <div class="summary-value">Rp {{ number_format($totalHpp, 0, ',', '.') }}</div>
            </div>
            <div class="summary-card {{ $totalLabaRugi >= 0 ? 'profit' : 'loss' }}">
                <div class="summary-label">{{ $totalLabaRugi >= 0 ? 'LABA KOTOR' : 'RUGI KOTOR' }}</div>
                <div class="summary-value">Rp {{ number_format(abs($totalLabaRugi), 0, ',', '.') }}</div>
                @if($totalLabaRugi >= 0 && $totalHargaJual > 0)
                <div class="summary-sub">Margin: {{ $marginPersen }}%</div>
                @endif
            </div>
        </div>
        @endif

        {{-- TABEL PERHITUNGAN LABA/RUGI --}}
        <table>
            <thead class="table-header">
                <tr>
                    <th width="5%">No</th>
                    <th width="10%">Kode</th>
                    <th width="20%">Nama Produk</th>
                    <th width="5%" class="text-center">Qty</th>
                    <th width="8%">Satuan</th>
                    <th width="10%" class="text-right">Harga/Unit</th>
                    <th width="10%" class="text-right">Total Jual</th>
                    <th width="8%" class="text-right">Diskon</th>
                    <th width="10%" class="text-right">HPP/Unit</th>
                    <th width="10%" class="text-right">Total HPP</th>
                    <th width="10%" class="text-right">Laba/Rugi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $start = $page * $itemsPerPage;
                    $end = min($start + $itemsPerPage, $totalItems);
                @endphp
                
                @for($i = $start; $i < $end; $i++)
                    @php $item = $labaRugiItems[$i]; @endphp
                    <tr>
                        <td>{{ $item['no'] }}</td>
                        <td>{{ $item['kode_produk'] }}</td>
                        <td>{{ $item['nama_produk'] }}</td>
                        <td class="text-center">{{ number_format($item['qty'], 0, ',', '.') }}</td>
                        <td>{{ $item['satuan'] }}</td>
                        <td class="text-right">{{ number_format($item['harga_jual_unit'], 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($item['harga_jual_total'], 0, ',', '.') }}</td>
                        <td class="text-right">
                            @if($item['diskon_persen'] > 0)
                                {{ $item['diskon_persen'] }}%
                            @elseif($item['diskon_nominal'] > 0)
                                {{ number_format($item['diskon_nominal'], 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-right">
                            @if($item['hpp_unit'] > 0)
                                {{ number_format($item['hpp_unit'], 0, ',', '.') }}
                            @else
                                <span class="text-loss">0*</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($item['hpp_total'] > 0)
                                {{ number_format($item['hpp_total'], 0, ',', '.') }}
                            @else
                                <span class="text-loss">0*</span>
                            @endif
                        </td>
                        <td class="text-right {{ $item['laba_rugi'] >= 0 ? 'text-profit' : 'text-loss' }}">
                            {{ number_format(abs($item['laba_rugi']), 0, ',', '.') }}
                            @if($item['hpp_unit'] == 0)<span class="text-loss">*</span>@endif
                        </td>
                    </tr>
                @endfor
            </tbody>
            
            {{-- TOTAL KESELURUHAN (hanya di halaman terakhir) --}}
            <!-- @if($page == $totalPages - 1) -->
           
            <!-- @endif -->
        </table>

        {{-- TOTAL KESELURUHAN & TANDA TANGAN (HANYA DI HALAMAN TERAKHIR) --}}
@if($page == $totalPages - 1)
{{-- TOTAL KESELURUHAN --}}
<div style="background: #1e3a5f; color: white; border-radius: 8px; padding: 15px; margin: 20px 0;">
    <div style="margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid rgba(255,255,255,0.2);">
        <strong style="font-size: 10pt;">RINGKASAN KEUANGAN</strong>
    </div>
    
    <div style="display: flex; flex-direction: column; gap: 8px;">
        {{-- Total Penjualan --}}
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span style="font-size: 8pt; opacity: 0.8;">Total Penjualan</span>
            <span style="font-weight: 700; font-size: 9pt;">Rp {{ number_format($totalHargaJual, 0, ',', '.') }}</span>
        </div>
        
        {{-- Total HPP --}}
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span style="font-size: 8pt; opacity: 0.8;">Total HPP (Harga Pokok Penjualan)</span>
            <span style="font-weight: 700; font-size: 9pt;">Rp {{ number_format($totalHpp, 0, ',', '.') }}</span>
        </div>
        
       {{-- Diskon --}}
<div style="display: flex; justify-content: space-between; align-items: center;">
    <span style="font-size: 8pt; opacity: 0.8;">Diskon</span>
    <span style="font-weight: 700; font-size: 9pt;">Rp {{ number_format($penawaran->diskon_header ?? 0, 0, ',', '.') }}</span>
</div>

{{-- PPN 11% --}}
<div style="display: flex; justify-content: space-between; align-items: center;">
    <span style="font-size: 8pt; opacity: 0.8;">PPN 11%</span>
    <span style="font-weight: 700; font-size: 9pt;">Rp {{ number_format($penawaran->ppn ?? 0, 0, ',', '.') }}</span>
</div>

{{-- Total Akhir --}}
<div style="display: flex; justify-content: space-between; align-items: center; padding-top: 8px; margin-top: 5px; border-top: 2px solid rgba(255,255,255,0.4);">
    <span style="font-size: 9pt; font-weight: 700;">TOTAL AKHIR</span>
    <span style="font-weight: 800; font-size: 11pt;">Rp {{ number_format($penawaran->total_harga ?? 0, 0, ',', '.') }}</span>
</div>
        
        {{-- Laba Kotor (dipisah, tidak masuk total akhir) --}}
        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 8px; margin-top: 5px; border-top: 1px dashed rgba(255,255,255,0.3);">
            <span style="font-size: 8pt; font-weight: 600;">Laba Kotor</span>
            <span style="font-weight: 700; font-size: 10pt; {{ $totalLabaRugi >= 0 ? 'color: #90EE90' : 'color: #FFB6C1' }}">
                Rp {{ number_format(abs($totalLabaRugi), 0, ',', '.') }}
            </span>
        </div>
    </div>
</div>

{{-- TANDA TANGAN --}}
<div class="signature-area">
    <div class="signature-left">
        <p style="font-weight: 500; margin-bottom: 5px;">Dibuat oleh,</p>
        <p class="signature-name">{{ $namaPICPartner ?? 'Admin' }}</p>
        <div class="signature-line"></div>
        <p style="font-size: 7pt; color: #6b7280; margin-top: 3px;">{{ $noTeleponPartner ?? '-' }}</p>
    </div>
</div>
@endif

        {{-- NOMOR HALAMAN --}}
        <div class="page-info">
            Halaman {{ $page + 1 }} dari {{ $totalPages }}
            @if($page < $totalPages - 1)
            <br>* Bersambung ke halaman berikutnya *
            @endif
        </div>
        
        @if($page == $totalPages - 1 && $produkTanpaHpp > 0)
        <div style="font-size: 6pt; color: #94a3b8; margin-top: 8px; text-align: center;">
            * Produk dengan tanda (*) tidak memiliki data HPP di master produk.
        </div>
        @endif
    </div>
    @endfor

    {{-- TOMBOL AKSI (HANYA DI LAYAR) --}}
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #1e3a5f; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; margin-right: 10px;">
            🖨️ Cetak / Print
        </button>
        <a href="{{ route('penawaran.laba-rugi', $penawaran->slug) }}" style="padding: 8px 16px; background: #6b7280; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; text-decoration: none;">
            Kembali
        </a>
    </div>
</body>
</html>