<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        /* ============================================================
           BASE
        ============================================================ */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #000;
            line-height: 1.4;
            background: #fff;
        }

        /* ============================================================
           PAGE WRAPPER
           A4 Landscape = 297mm × 210mm, margin 10mm → content 277×190mm
        ============================================================ */
        .page {
            width: 277mm;
            min-height: 190mm;
            margin: 0 auto;
            padding: 0;
        }

        /* ============================================================
           HEADER  — 3 kolom: logo | judul | info box
           Pakai table agar konsisten dengan PDF (DomPDF)
        ============================================================ */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid #000;
        }
        .header-table td {
            vertical-align: middle;
            padding: 0;
        }
        .col-logo  { width: 130px; }
        .col-title { text-align: center; }
        .col-info  { width: 165px; }

        .company-logo img {
            width: 120px;
            height: 90px;
            object-fit: contain;
        }
        .territory-name {
            font-weight: bold;
            font-size: 10px;
            margin-top: 4px;
        }

        .main-title {
            font-weight: bold;
            font-size: 20px;
            text-transform: uppercase;
            color: #1d4ed8;
            margin-bottom: 3px;
        }
        .sub-title {
            font-size: 12px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 3px;
        }
        .periode-info {
            font-size: 10px;
            color: #4b5563;
        }

        .info-box {
            border: 2px solid #000;
            padding: 8px;
            font-size: 9px;
            line-height: 1.6;
        }
        .info-box .info-label {
            font-weight: bold;
            font-size: 10px;
        }

        /* ============================================================
           FILTER BAR
        ============================================================ */
        .filter-bar {
            width: 100%;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 5px 8px;
            margin-bottom: 10px;
            font-size: 9px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .filter-badge {
            background-color: #1d4ed8;
            color: #fff;
            padding: 2px 7px;
            font-size: 8px;
            font-weight: bold;
            margin-right: 7px;
            border-radius: 2px;
        }

        /* ============================================================
           SUMMARY CARDS  — 4 kolom (flex)
        ============================================================ */
        .summary-grid {
            display: flex;
            gap: 8px;
            margin-bottom: 10px;
        }
        .summary-card {
            flex: 1;
            border: 1px solid #000;
            padding: 8px;
            background-color: #f9fafb;
        }
        .s-title {
            font-size: 8px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 4px;
            letter-spacing: 0.3px;
        }
        .s-value { font-size: 13px; font-weight: bold; }
        .s-blue   { color: #1d4ed8; }
        .s-green  { color: #059669; }
        .s-amber  { color: #b45309; }
        .s-purple { color: #7c3aed; }

        /* ============================================================
           DETAIL SUMMARY  — 3 kolom (flex), dashed border
        ============================================================ */
        .detail-outer {
            display: flex;
            gap: 0;
            border: 1px dashed #9ca3af;
            background-color: #f3f4f6;
            padding: 8px;
            margin-bottom: 10px;
        }
        .detail-col {
            flex: 1;
            padding: 0 8px;
            border-right: 1px dashed #d1d5db;
        }
        .detail-col:first-child { padding-left: 0; }
        .detail-col:last-child  { padding-right: 0; border-right: none; }

        .d-inner { width: 100%; border-collapse: collapse; }
        .d-inner td {
            padding: 3px 0;
            border: none;
            border-bottom: 1px dashed #d1d5db;
            background: transparent;
            font-size: 9px;
        }
        .d-inner tr:last-child td { border-bottom: none; }
        .d-inner .dl { font-weight: bold; color: #374151; }
        .d-inner .dv { text-align: right; }

        /* ============================================================
           DATA TABLE
        ============================================================ */
        .data-table-wrap {
            width: 100%;
            border: 1px solid #000;
            margin-bottom: 10px;
            overflow: hidden;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }
        .data-table thead tr th {
            background-color: #1f2937;
            color: #fff;
            padding: 6px 3px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #374151;
            white-space: nowrap;
        }
        .data-table tbody tr td {
            padding: 5px 3px;
            border: 1px solid #d1d5db;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even) td {
            background-color: #f9fafb;
        }
        .data-table tfoot tr td {
            padding: 6px 3px;
            border: 1px solid #9ca3af;
            border-top: 2px solid #374151;
            background-color: #e5e7eb;
            font-weight: bold;
        }

        .tc { text-align: center; }
        .tr { text-align: right; }
        .tl { text-align: left; }
        .fb { font-weight: bold; }
        .cg { color: #059669; }
        .cp { color: #7c3aed; }

        /* ============================================================
           FOOTER
        ============================================================ */
        .doc-footer {
            display: flex;
            justify-content: space-between;
            font-size: 8px;
            color: #4b5563;
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1px solid #9ca3af;
        }

        /* ============================================================
           TOOLBAR  (screen only)
        ============================================================ */
        .toolbar {
            max-width: 277mm;
            margin: 0 auto 14px;
            padding: 10px 14px;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,.12);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-print {
            padding: 8px 18px;
            background: #1d4ed8;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }
        .btn-close {
            padding: 8px 18px;
            background: #dc2626;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }
        .toolbar-hint {
            font-size: 11px;
            color: #6b7280;
            margin-left: 4px;
        }

        /* ============================================================
           PRINT
        ============================================================ */
        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            body {
                background: #fff;
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .page { width: 100%; }
            .toolbar { display: none !important; }

            /* Force background colours */
            .summary-card          { background-color: #f9fafb !important; }
            .detail-outer          { background-color: #f3f4f6 !important; }
            .filter-bar            { background-color: #eff6ff !important; }
            .data-table thead th   { background-color: #1f2937 !important; color: #fff !important; }
            .data-table tbody tr:nth-child(even) td { background-color: #f9fafb !important; }
            .data-table tfoot td   { background-color: #e5e7eb !important; }

            /* Avoid row breaks */
            .data-table tbody tr { page-break-inside: avoid; }

            /* CSS page counter */
            @page {
                @bottom-right {
                    content: "Halaman " counter(page) " dari " counter(pages);
                    font-size: 8px;
                    color: #555;
                }
            }
        }

        /* Screen preview */
        @media screen {
            body { background: #e5e7eb; padding: 20px 10px; }
            .page {
                background: #fff;
                border: 2px solid #9ca3af;
                padding: 14px;
                box-shadow: 0 4px 14px rgba(0,0,0,.15);
                margin: 0 auto 30px;
            }
        }
    </style>
</head>

<body>

@php
    use Carbon\Carbon;
    $now = Carbon::now('Asia/Jakarta');
    $user = Auth::user();

    $monthNames = [
        1 => 'Januari',  2 => 'Februari', 3 => 'Maret',
        4 => 'April',    5 => 'Mei',       6 => 'Juni',
        7 => 'Juli',     8 => 'Agustus',   9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $filterText = 'Semua Data';
    if (!empty($filters['month']) && !empty($filters['year'])) {
        $filterText = $monthNames[(int)$filters['month']] . ' ' . $filters['year'];
    } elseif (!empty($filters['year'])) {
        $filterText = 'Tahun ' . $filters['year'];
    }

    $s = $reportData['summary'];
@endphp

{{-- ── TOOLBAR (screen only) ──────────────────────────────────── --}}
<div class="toolbar">
    <button class="btn-print" onclick="printWithoutTitle()">🖨&nbsp; Print / Save PDF</button>
    <button class="btn-close" onclick="window.close()">✕&nbsp; Tutup</button>
    <span class="toolbar-hint">Preview A4 Landscape — border hanya tampil di layar</span>
</div>

{{-- ── PAGE ───────────────────────────────────────────────────── --}}
<div class="page">

    {{-- HEADER --}}
    <table class="header-table">
        <tr>
            <td class="col-logo">
                <div class="company-logo">
                    <img src="{{ asset('images/logo atl.png') }}" alt="Logo ATL">
                </div>
                <div class="territory-name">{{ strtoupper(str_replace('_', ' ', $user->role)) }}</div>
            </td>
            <td class="col-title">
                <div class="main-title">LAPORAN BONUS</div>
                <div class="sub-title">GROSS PROFIT &amp; BONUS PARTNER</div>
                <div class="periode-info">Periode: {{ $filterText }}</div>
            </td>
            <td class="col-info">
                <div class="info-box">
                    <div class="info-label">Dicetak oleh:</div>
                    <div>{{ $user->name }}</div>
                    <div style="margin-top:4px;font-weight:bold;">Generate:</div>
                    <div>{{ $now->format('d/m/Y H:i:s') }}</div>
                    <div style="margin-top:4px;font-weight:bold;">Role:</div>
                    <div>{{ str_replace('_', ' ', $user->role) }}</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- FILTER BAR --}}
    <div class="filter-bar">
        <div>
            <span class="filter-badge">FILTER AKTIF</span>
            <span>{{ $filterText }}</span>
            @if(!empty($filters['search']))
                &nbsp;&nbsp;| Pencarian: "{{ $filters['search'] }}"
            @endif
        </div>
        <div>Role: {{ str_replace('_', ' ', $user->role) }}</div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="summary-grid">
        <div class="summary-card">
            <div class="s-title">Total Sales Order</div>
            <div class="s-value s-blue">{{ number_format($s['total_so'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="s-title">Total Grand Total</div>
            <div class="s-value s-green">Rp {{ number_format($s['total_grand_total'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="s-title">Total Gross Profit</div>
            <div class="s-value s-amber">Rp {{ number_format($s['total_gp'], 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="s-title">Total Bonus</div>
            <div class="s-value s-purple">Rp {{ number_format($s['total_bonus'], 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- DETAIL SUMMARY --}}
    <div class="detail-outer">
        <div class="detail-col">
            <table class="d-inner">
                <tr>
                    <td class="dl">Total Price List:</td>
                    <td class="dv">Rp {{ number_format($s['total_price_list'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="dl">Total Subtotal:</td>
                    <td class="dv">Rp {{ number_format($s['total_subtotal'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="dl">Total Diskon:</td>
                    <td class="dv">Rp {{ number_format($s['total_setelah_diskon'] - $s['total_subtotal'], 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
        <div class="detail-col">
            <table class="d-inner">
                <tr>
                    <td class="dl">Total Setelah Diskon:</td>
                    <td class="dv">Rp {{ number_format($s['total_setelah_diskon'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="dl">Total PPN:</td>
                    <td class="dv">Rp {{ number_format($s['total_ppn'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="dl">Total Grand Total:</td>
                    <td class="dv"><strong>Rp {{ number_format($s['total_grand_total'], 0, ',', '.') }}</strong></td>
                </tr>
            </table>
        </div>
        <div class="detail-col">
            <table class="d-inner">
                <tr>
                    <td class="dl">Total HPP:</td>
                    <td class="dv">Rp {{ number_format($s['total_hpp'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="dl">Rata-rata GP:</td>
                    <td class="dv">Rp {{ number_format($s['avg_gp'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="dl">Rata-rata Bonus:</td>
                    <td class="dv">Rp {{ number_format($s['avg_bonus'], 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- DATA TABLE --}}
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th width="3%">No</th>
                    <th width="7%">Tgl SO</th>
                    <th width="11%">No. SO</th>
                    <th width="13%">Nama Proyek</th>
                    <th width="8%">Price List</th>
                    <th width="7%">Sub Total</th>
                    <th width="6%">Diskon</th>
                    <th width="8%">After Disc</th>
                    <th width="6%">PPN</th>
                    <th width="8%">Grand Total</th>
                    <th width="7%">HPP</th>
                    <th width="8%">GP</th>
                    <th width="8%">Bonus</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reportData['data'] as $index => $item)
                <tr>
                    <td class="tc">{{ $index + 1 }}</td>
                    <td class="tc">{{ $item['tanggal_so'] }}</td>
                    <td class="tl">{{ $item['nomor_so'] }}</td>
                    <td class="tl">{{ $item['nama_proyek'] }}</td>
                    <td class="tr">Rp {{ number_format($item['total_price_list'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($item['diskon_header'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($item['total_setelah_diskon'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($item['ppn'], 0, ',', '.') }}</td>
                    <td class="tr fb">Rp {{ number_format($item['grand_total'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($item['total_hpp'], 0, ',', '.') }}</td>
                    <td class="tr fb cg">Rp {{ number_format($item['gp'], 0, ',', '.') }}</td>
                    <td class="tr fb cp">Rp {{ number_format($item['bonus'], 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="13" class="tc" style="padding:25px;color:#6b7280;">
                        Tidak ada data untuk ditampilkan
                    </td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="tr">TOTAL:</td>
                    <td class="tr">Rp {{ number_format($s['total_price_list'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($s['total_subtotal'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($s['total_setelah_diskon'] - $s['total_subtotal'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($s['total_setelah_diskon'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($s['total_ppn'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($s['total_grand_total'], 0, ',', '.') }}</td>
                    <td class="tr">Rp {{ number_format($s['total_hpp'], 0, ',', '.') }}</td>
                    <td class="tr cg">Rp {{ number_format($s['total_gp'], 0, ',', '.') }}</td>
                    <td class="tr cp">Rp {{ number_format($s['total_bonus'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- FOOTER --}}
    <div class="doc-footer">
        <div>Dicetak oleh: {{ $user->name }} ({{ str_replace('_', ' ', $user->role) }})</div>
        <div>{{ $now->format('d/m/Y H:i:s') }} WIB</div>
        <div>Halaman 1 dari 1</div>
    </div>

</div>{{-- .page --}}

<script>
    function printWithoutTitle() {
        const orig = document.title;
        document.title = '';
        window.print();
        setTimeout(() => { document.title = orig; }, 600);
    }
    window.addEventListener('beforeprint', () => { document.title = ''; });
    window.addEventListener('afterprint',  () => { document.title = 'Laporan Bonus'; });
</script>

</body>
</html>