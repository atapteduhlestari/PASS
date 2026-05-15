<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extra Bonus Report</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 10px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #2563eb;
        }
        .header p {
            margin: 5px 0;
            font-size: 10px;
            color: #666;
        }
        .quarter-section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .quarter-title {
            background-color: #1f2937;
            color: white;
            padding: 8px;
            font-weight: bold;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th {
            background-color: #e5e7eb;
            border: 1px solid #9ca3af;
            padding: 6px;
            text-align: center;
            font-size: 9px;
        }
        td {
            border: 1px solid #9ca3af;
            padding: 5px;
            font-size: 9px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .text-left {
            text-align: left;
        }
        .font-bold {
            font-weight: bold;
        }
        .bg-total {
            background-color: #f3f4f6;
        }
        .bg-sisa {
            background-color: #dbeafe;
        }
        .bg-total-eb {
            background-color: #ede9fe;
        }
        .summary {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #9ca3af;
            background-color: #f9fafb;
        }
        .summary h4 {
            margin: 0 0 10px 0;
            font-size: 12px;
        }
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        .summary-item {
            text-align: center;
        }
        .summary-value {
            font-size: 12px;
            font-weight: bold;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 8px;
            border-top: 1px solid #9ca3af;
            padding-top: 5px;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>EXTRA BONUS REPORT</h1>
        <p>Periode: {{ $filters['year'] ?? now()->year }}</p>
        <p>Dicetak: {{ $generated_at }} WIB</p>
        <p>Role: {{ str_replace('_', ' ', auth()->user()->role) }}</p>
    </div>

    @forelse($reportData['data'] as $quarterNum => $quarter)
    <div class="quarter-section">
        <div class="quarter-title">{{ $quarter['quarter_name'] }}</div>
        
        <table>
            <thead>
                <tr>
                    <th width="20%">Bulan</th>
                    <th width="30%">Penjualan (Rp)</th>
                    <th width="20%">Extra Bonus %</th>
                    <th width="30%">Extra Bonus (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quarter['months'] as $month)
                <tr>
                    <td>{{ $month['month_name'] }}</td>
                    <td class="text-right">Rp {{ number_format($month['penjualan'], 0, ',', '.') }}</td>
                    <td class="text-center">{{ number_format($month['percentage'], 1) }}%</td>
                    <td class="text-right">Rp {{ number_format($month['bonus'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-total">
                    <td class="font-bold text-left">Total EB (Bulanan)</td>
                    <td class="font-bold text-right"></td>
                    <td class="font-bold text-center"></td>
                    <td class="font-bold text-right">Rp {{ number_format($quarter['total_bonus_bulanan'], 0, ',', '.') }}</td>
                </tr>
                <tr class="bg-total">
                    <td class="font-bold text-left">Akumulasi Bonus Yang Diperoleh</td>
                    <td class="font-bold text-right">Rp {{ number_format($quarter['total_penjualan_kuartal'], 0, ',', '.') }}</td>
                    <td class="font-bold text-center">{{ number_format($quarter['accumulated_percentage'], 1) }}% ({{ $quarter['accumulated_tier_code'] }})</td>
                    <td class="font-bold text-right">Rp {{ number_format($quarter['bonus_akumulasi'], 0, ',', '.') }}</td>
                </tr>
                <tr class="bg-sisa">
                    <td colspan="3" class="font-bold">Total EBA Yang Diperoleh ( Akumulasi Bonus  - Total EB )</td>
                    <td class="font-bold text-right">Rp {{ number_format($quarter['sisa_eb'], 0, ',', '.') }}</td>
</tr>
            </tfoot>
        </table>
    </div>
    @empty
    <div class="text-center">
        <p>Tidak ada data untuk ditampilkan</p>
    </div>
    @endforelse

    <!-- Summary Section -->
    @if(!empty($reportData['data']))
    <div class="summary">
        <h4>REKAPITULASI TAHUNAN</h4>
        <div class="summary-grid">
            <div class="summary-item">
                <div>Total Penjualan</div>
                <div class="summary-value">Rp {{ number_format($reportData['summary']['total_penjualan_tahunan'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div>Total Bonus Bulanan</div>
                <div class="summary-value">Rp {{ number_format($reportData['summary']['total_bonus_bulanan_tahunan'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div>Total Bonus Akumulasi</div>
                <div class="summary-value">Rp {{ number_format($reportData['summary']['total_bonus_akumulasi_tahunan'], 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div>Total Extra Bonus</div>
                <div class="summary-value">Rp {{ number_format($reportData['summary']['total_eb_tahunan'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    @endif

    <div class="footer">
        <div>Dicetak oleh: {{ auth()->user()->name }}</div>
        <div>{{ $generated_at }} WIB</div>
    </div>
</body>
</html>