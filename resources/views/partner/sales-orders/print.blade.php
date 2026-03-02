<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sales Order {{ $salesOrder->so_number }}</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .container {
            width: 100%;
            padding: 20px;
        }

        .header {
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
        }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        table th {
            background: #f2f2f2;
            text-align: center;
        }

        .no-border td {
            border: none;
            padding: 3px 0;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .signature {
            margin-top: 60px;
            width: 100%;
        }

        .signature td {
            border: none;
            text-align: center;
        }

        @media print {
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="container">

    {{-- ================= HEADER ================= --}}
    <div class="header">
        <div class="company-name">
            {{ $salesOrder->partner->nama }}
        </div>
        <div>
            {{ $salesOrder->partner->alamat ?? '' }}
        </div>
        <div>
            Telp: {{ $salesOrder->partner->telepon ?? '-' }}
        </div>
    </div>

    {{-- ================= TITLE ================= --}}
    <div class="title">
        SALES ORDER
    </div>

    {{-- ================= INFO ================= --}}
    <table class="no-border" style="margin-bottom: 15px;">
        <tr>
            <td width="15%">No SO</td>
            <td width="35%">: {{ $salesOrder->so_number }}</td>
            <td width="15%">Tanggal</td>
            <td width="35%">: {{ \Carbon\Carbon::parse($salesOrder->so_date)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td>Customer</td>
            <td colspan="3">: {{ $salesOrder->customer->nama }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td colspan="3">: {{ $salesOrder->customer->alamat }}</td>
        </tr>
        <tr>
            <td>Payment</td>
            <td>: {{ $salesOrder->payment_term }}</td>
            <td>Pengiriman</td>
            <td>: {{ $salesOrder->delivery_address }}</td>
        </tr>
    </table>

    {{-- ================= ITEMS ================= --}}
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="45%">Nama Barang / Jasa</th>
                <th width="10%">Qty</th>
                <th width="10%">Unit</th>
                <th width="15%">Harga</th>
                <th width="15%">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($salesOrder->items as $item)
                <tr>
                    <td class="text-center">{{ $item->line_number }}</td>
                    <td>
                        <strong>{{ $item->item_name }}</strong>
                        @if ($item->specification)
                            <br><small>{{ $item->specification }}</small>
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($item->quantity, 2) }}</td>
                    <td class="text-center">{{ $item->unit }}</td>
                    <td class="text-right">
                        {{ number_format($item->unit_price, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        {{ number_format($item->total_price, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ================= TOTAL ================= --}}
    <table class="no-border" style="margin-top: 10px;">
        <tr>
            <td width="70%"></td>
            <td width="15%">Sub Total</td>
            <td width="15%" class="text-right">
                {{ number_format($salesOrder->sub_total, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td></td>
            <td>PPN {{ $salesOrder->ppn_percentage }}%</td>
            <td class="text-right">
                {{ number_format($salesOrder->ppn_amount, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td></td>
            <td><strong>Grand Total</strong></td>
            <td class="text-right">
                <strong>{{ number_format($salesOrder->grand_total, 0, ',', '.') }}</strong>
            </td>
        </tr>
    </table>

    {{-- ================= TERBILANG ================= --}}
    <p style="margin-top: 10px;">
        <strong>Terbilang:</strong><br>
        {{ $salesOrder->terbilang }}
    </p>

    {{-- ================= SIGNATURE ================= --}}
    <table class="signature">
        <tr>
            <td width="50%">
                Menyetujui,<br><br><br><br>
                <strong>{{ $salesOrder->customer->nama }}</strong>
            </td>
            <td width="50%">
                Hormat Kami,<br><br><br><br>
                <strong>{{ $salesOrder->partner->nama }}</strong>
            </td>
        </tr>
    </table>

</div>

</body>
</html>
