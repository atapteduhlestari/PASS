<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Order - {{ $salesOrder->nomor_so }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header h3 {
            margin: 5px 0;
            font-weight: normal;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 5px;
            vertical-align: top;
        }
        .info-table td:first-child {
            width: 150px;
            font-weight: bold;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .items-table th {
            background-color: #f2f2f2;
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        .items-table td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .items-table tfoot {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        .signature {
            margin-top: 30px;
        }
        .signature-line {
            margin-top: 50px;
            width: 200px;
            border-top: 1px solid #000;
            text-align: center;
        }
        @media print {
            body {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Print / Simpan PDF
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background-color: #f44336; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Tutup
        </button>
    </div>

    <div class="header">
        <h1>SALES ORDER</h1>
        <h3>{{ $salesOrder->nomor_so }}</h3>
    </div>

    <div class="info-section">
        <table class="info-table">
            <tr>
                <td>Tanggal SO</td>
                <td>: {{ $salesOrder->tanggal_so->format('d/m/Y') }}</td>
                <td>Pemesan</td>
                <td>: {{ $salesOrder->pemesan }}</td>
            </tr>
            <tr>
                <td>Nomor Ref Pelanggan</td>
                <td>: {{ $salesOrder->nomor_ref_pelanggan ?? '-' }}</td>
                <td>NPWP</td>
                <td>: {{ $salesOrder->npwp ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nomor Kontrak</td>
                <td>: {{ $salesOrder->nomor_kontrak ?? '-' }}</td>
                <td>Syarat Pembayaran</td>
                <td>: {{ $salesOrder->syarat_pembayaran ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tanggal Kontrak</td>
                <td>: {{ $salesOrder->tanggal_kontrak ? $salesOrder->tanggal_kontrak->format('d/m/Y') : '-' }}</td>
                <td>Nomor Proyek</td>
                <td>: {{ $salesOrder->nomor_proyek ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nama Proyek</td>
                <td colspan="3">: {{ $salesOrder->nama_proyek ?? '-' }}</td>
            </tr>
            <tr>
                <td>Alamat Proyek</td>
                <td colspan="3">: {{ $salesOrder->alamat_proyek ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <h3>Detail Item</h3>
    <table class="items-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Unit</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Diskon %</th>
                <th class="text-right">Diskon Rp</th>
                <th class="text-right">Harga Setelah Diskon</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salesOrder->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode_produk }}</td>
                <td>{{ $item->nama_produk }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->unit }}</td>
                <td class="text-right">{{ number_format($item->qty, 2) }}</td>
                <td class="text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="text-right">{{ $item->diskon_persen }}%</td>
                <td class="text-right">Rp {{ number_format($item->diskon_nominal, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->harga_setelah_diskon, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="10" class="text-right"><strong>Subtotal</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($salesOrder->subtotal, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td colspan="10" class="text-right"><strong>Diskon</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($salesOrder->diskon, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td colspan="10" class="text-right"><strong>Total Setelah Diskon</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($salesOrder->total_setelah_diskon, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td colspan="10" class="text-right"><strong>PPN ({{ $salesOrder->ppn_persen }}%)</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($salesOrder->ppn, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td colspan="10" class="text-right"><strong>Total</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($salesOrder->total, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dibuat oleh: {{ $salesOrder->creator->name ?? 'System' }}</p>
        <p>Tanggal: {{ $salesOrder->created_at ? $salesOrder->created_at->format('d/m/Y H:i') : '' }}</p>
    </div>

    <div class="signature">
        <table style="width: 100%; margin-top: 50px;">
            <tr>
                <td style="text-align: center;">
                    <p>Pemesan,</p>
                    <div style="height: 50px;"></div>
                    <p>(_____________________)</p>
                    <p>{{ $salesOrder->pemesan }}</p>
                </td>
                <td style="text-align: center;">
                    <p>Mengetahui,</p>
                    <div style="height: 50px;"></div>
                    <p>(_____________________)</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>