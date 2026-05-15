<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Laba/Rugi - {{ $penawaran->no_penawaran }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #1e293b;
            background: white;
            padding: 20px;
        }
        
        .header {
            margin-bottom: 24px;
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }
        
        .header .no-dokumen {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 8px;
        }
        
        .info-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .info-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .info-header h3 {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .info-header p {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 2px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        
        .info-row {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .info-label {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .info-value {
            font-size: 14px;
            color: #1e293b;
            font-weight: 500;
        }
        
        .summary-card {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            border-radius: 12px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
        }
        
        .summary-card.loss {
            background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%);
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }
        
        .summary-row:last-child {
            border-bottom: none;
        }
        
        .summary-total {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 700;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 2px solid rgba(255,255,255,0.3);
        }
        
        .margin-text {
            text-align: right;
            font-size: 12px;
            margin-top: 8px;
            opacity: 0.9;
        }
        
        .table-container {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow-x: auto;
            margin-bottom: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 900px;
        }
        
        th {
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        tbody tr:hover td {
            background: #f8fafc;
        }
        
        tfoot td {
            background: #f8fafc;
            padding: 12px;
            border-top: 2px solid #e2e8f0;
            font-weight: 600;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .profit {
            color: #059669;
            font-weight: 600;
        }
        
        .loss {
            color: #b91c1c;
            font-weight: 600;
        }
        
        .warning {
            background: #fef3c7;
            color: #92400e;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 12px;
            border-left: 4px solid #f59e0b;
        }
        
        .footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }
        
        /* Scrollbar styling */
        .table-container::-webkit-scrollbar {
            height: 8px;
        }
        
        .table-container::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        
        .table-container::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }
        
        .table-container::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        
        @media print {
            body {
                padding: 0.5cm;
            }
            
            .table-container {
                overflow: visible;
                border: 1px solid #e2e8f0;
            }
            
            table {
                min-width: 100%;
            }
            
            th {
                background: #f8fafc !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .summary-card, .summary-card.loss {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                break-inside: avoid;
            }
            
            .info-card {
                break-inside: avoid;
                border: 1px solid #e2e8f0 !important;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>Laporan Laba/Rugi</h1>
        <div class="no-dokumen">{{ $penawaran->no_penawaran }}</div>
        @if($penawaran->revisi_penawaran && $penawaran->revisi_penawaran != '-')
            <span class="badge" style="background: #fef3c7; color: #92400e; margin-top: 8px; display: inline-block;">
                Revisi ke-{{ $penawaran->revisi_penawaran }}
            </span>
        @endif
    </div>

    <!-- Informasi Penawaran Card -->
    <div class="info-card">
        <div class="info-header">
            <div style="width: 32px; height: 32px; background: #e0f2fe; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #0369a1;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h3>Informasi Penawaran</h3>
                <p>Data utama penawaran</p>
            </div>
        </div>
        
        <div class="info-grid">
            <div class="info-row">
                <span class="info-label">No. Penawaran</span>
                <span class="info-value">{{ $penawaran->no_penawaran }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d/m/Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Nama Proyek</span>
                <span class="info-value">{{ $penawaran->nama_proyek ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Customer</span>
                <span class="info-value">
                    @if($customer ?? null)
                        {{ $customer->company_name ?? $customer->customer_name ?? '-' }}
                    @else
                        {{ $penawaran->penawaran_kepada ?? '-' }}
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Contact Person</span>
                <span class="info-value">{{ $penawaran->up ?? ($customer->customer_name ?? '-') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $customer->email ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">No. HP</span>
                <span class="info-value">{{ $penawaran->nomor_hp ?? ($customer->phone ?? '-') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Alamat</span>
                <span class="info-value">{{ $penawaran->alamat ?? ($customer->address ?? '-') }}</span>
            </div>
        </div>
    </div>

    <!-- Ringkasan Laba/Rugi -->
    <div class="summary-card {{ $totalLabaRugi < 0 ? 'loss' : '' }}">
        <div style="font-weight: 600; margin-bottom: 12px; font-size: 14px;">Ringkasan Laba/Rugi</div>
        
        <div class="summary-row">
            <span>Total Penjualan</span>
            <span>Rp {{ number_format($totalHargaJual, 0, ',', '.') }}</span>
        </div>
        
        <div class="summary-row">
            <span>Total HPP</span>
            <span>Rp {{ number_format($totalHpp, 0, ',', '.') }}</span>
        </div>
        
        <div class="summary-row">
            <span>Laba/Rugi Kotor</span>
            <span>Rp {{ number_format(abs($totalLabaRugi), 0, ',', '.') }}</span>
        </div>
        
        <div class="summary-total">
            <span>{{ $totalLabaRugi >= 0 ? 'LABA' : 'RUGI' }}</span>
            <span>Rp {{ number_format(abs($totalLabaRugi), 0, ',', '.') }}</span>
        </div>
        
        @if($totalHargaJual > 0)
        <div class="margin-text">
            Margin: {{ number_format($marginPersen, 2) }}%
        </div>
        @endif
    </div>

    <!-- Warning jika ada produk tanpa HPP -->
    @if($produkTanpaHpp > 0)
    <div class="warning">
        <strong>Perhatian:</strong> Terdapat {{ $produkTanpaHpp }} produk yang tidak memiliki HPP. 
        Perhitungan untuk produk tersebut menggunakan nilai 0.
    </div>
    @endif

    <!-- Tabel Perhitungan Laba/Rugi -->
    <div class="info-card" style="padding: 0; overflow: hidden;">
        <div class="info-header" style="padding: 20px 20px 0 20px;">
            <div style="width: 32px; height: 32px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #334155;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <h3>Perhitungan Laba/Rugi per Item</h3>
                <p>Detail perhitungan berdasarkan produk</p>
            </div>
        </div>
        
        <div class="table-container" style="border: none; border-radius: 0; margin: 0;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Qty</th>
                        <th>Satuan</th>
                        <th>Harga/Unit</th>
                        <th>Total Jual</th>
                        <th>HPP/Unit</th>
                        <th>Total HPP</th>
                        <th>Laba/Rugi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($labaRugiItems as $item)
                    <tr>
                        <td>{{ $item['no'] }}</td>
                        <td>{{ $item['kode_produk'] }}</td>
                        <td>{{ $item['nama_produk'] }}</td>
                        <td class="text-center">{{ $item['qty'] }}</td>
                        <td>{{ $item['satuan'] }}</td>
                        <td class="text-right">Rp {{ number_format($item['harga_jual_unit'], 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($item['harga_jual_total'], 0, ',', '.') }}</td>
                        <td class="text-right">
                            @if($item['hpp_unit'] > 0)
                                Rp {{ number_format($item['hpp_unit'], 0, ',', '.') }}
                            @else
                                <span style="color: #94a3b8;">-</span>
                            @endif
                        </td>
                        <td class="text-right">
                            @if($item['hpp_total'] > 0)
                                Rp {{ number_format($item['hpp_total'], 0, ',', '.') }}
                            @else
                                <span style="color: #94a3b8;">-</span>
                            @endif
                        </td>
                        <td class="text-right {{ $item['laba_rugi'] >= 0 ? 'profit' : 'loss' }}">
                            Rp {{ number_format(abs($item['laba_rugi']), 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center" style="padding: 32px; color: #94a3b8;">
                            Tidak ada data produk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-right">TOTAL</td>
                        <td class="text-right">Rp {{ number_format($totalHargaJual, 0, ',', '.') }}</td>
                        <td></td>
                        <td class="text-right">Rp {{ number_format($totalHpp, 0, ',', '.') }}</td>
                        <td class="text-right {{ $totalLabaRugi >= 0 ? 'profit' : 'loss' }}">
                            Rp {{ number_format(abs($totalLabaRugi), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak pada {{ now()->format('d F Y H:i:s') }}</p>
        <p style="margin-top: 4px;">{{ $penawaran->no_penawaran }}</p>
    </div>

    <script>
    // Munculkan dialog print segera setelah halaman siap
    window.onload = function() {
        window.print();
    }
</script>
</body>
</html>