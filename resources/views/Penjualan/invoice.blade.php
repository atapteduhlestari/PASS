<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->invoice_number }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            margin: 0;
            padding: 0;
            width: 100%;
        }

        .receipt {
            width: 240px; /* Approx. 58mm */
            padding: 10px;
            margin: auto;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            vertical-align: top;
        }

        .border-top {
            border-top: 1px dashed #000;
            margin-top: 4px;
            padding-top: 4px;
        }

        .total {
            font-weight: bold;
            font-size: 13px;
        }

        @media print {
            @page {
                margin: 0;
            }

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
    <div class="receipt">
        <div class="center bold">Nama Toko </div>
        <div class="center">Jl. Contoh Alamat No.123</div>
        <div class="center mb-2">Telp: 0812-XXXX-XXXX</div>

        <div class="border-top"></div>

        <div>
            Invoice : <strong>{{ $order->invoice_number }}</strong><br>
            Tanggal : {{ $order->created_at->format('d-m-Y H:i') }}<br>
            Pembayaran: {{ ucfirst($order->payment_method) }}
        </div>

        <div class="border-top"></div>

        <table>
            @foreach ($items as $item)
                <tr>
                    <td colspan="2">{{ $item->menu_name ?? $item->product_name }}</td>
                </tr>
                <tr>
                    <td>{{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td style="text-align:right;">{{ number_format($item->total_price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>

        <div class="border-top"></div>

        <table>
            <tr>
                <td class="total">Total</td>
                <td class="total" style="text-align:right;">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td>Tunai Diterima</td>
                <td style="text-align:right;">
                    Rp {{ number_format($order->uang_tunai ?? 0, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td style="text-align:right;">
                    Rp {{ number_format($order->kembalian ?? 0, 0, ',', '.') }}
                </td>
            </tr>
        </table>        

        <div class="border-top center">
            Terima Kasih 🙏<br>
            Barang yang sudah dibeli<br>
            tidak dapat dikembalikan.
        </div>
    </div>

    <div class="no-print center mt-4">
        <button onclick="window.print()" style="padding: 5px 10px;">🖨 Cetak</button>
    </div>
</body>
</html>
