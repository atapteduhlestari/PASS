<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Order - {{ $salesOrder->nomor_so }}</title>
    <style>
        /* Tambahkan di awal style untuk menghilangkan title saat print */
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            color: #000;
            margin: 20px 0 0 0; /* Tambahkan margin-top 20px */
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
            width: 140px; /* Lebih besar lagi */
            height: 120px; /* Lebih besar lagi */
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
        }
        .main-title {
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 2px;
        }
        .sub-title {
            font-size: 12px;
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
            font-size: 14px;
            margin-bottom: 12px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 15px;
        }
        .info-box {
            border: 1px solid #000;
            padding: 10px;
            min-height: 85px;
            font-size: 11px;
        }
        .info-label {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 11px;
        }
        .info-content {
            line-height: 1.3;
        }
        .order-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .detail-left, .detail-right {
            width: 48%;
        }
        .detail-row {
            display: flex;
            margin-bottom: 4px;
            font-size: 11px;
        }
        .detail-label {
            width: 130px;
            font-weight: bold;
        }
        .detail-value {
            flex: 1;
        }
        .project-info {
            margin-bottom: 15px;
            margin-top: 5px;
        }
        .project-row {
            display: flex;
            margin-bottom: 4px;
            font-size: 11px;
        }
        .project-label {
            width: 110px;
            font-weight: bold;
        }
        .project-value {
            flex: 1;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .totals-section {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
        }
        .terbilang {
            flex: 1;
            border: 1px solid #000;
            padding: 10px;
            font-size: 11px;
            line-height: 1.3;
        }
        .totals {
            width: 260px;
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
            width: 130px;
            padding: 6px 10px;
            text-align: right;
            font-size: 11px;
        }
        .payment-info {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 11px;
            line-height: 1.3;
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
            font-size: 10px;
        }
        .notes {
            font-size: 10px;
            margin-top: 12px;
            line-height: 1.5;
        }
        .footer {
            text-align: right;
            font-size: 10px;
            margin-top: 10px;
        }
        
        /* Simple item list style (tanpa tabel) - TANPA SPESIFIKASI */
        .item-list {
            margin-bottom: 15px;
        }
        .item-row {
            display: flex;
            border-bottom: 1px solid #000;
            padding: 5px 0;
            font-size: 11px;
            page-break-inside: avoid; /* Hindari terpotong saat print */
        }
        .item-row:first-child {
            border-top: 1px solid #000;
        }
        .item-no {
            width: 35px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .item-name-id {
            width: 280px; /* Diperbesar karena spesifikasi dihapus */
            padding-right: 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .item-qty {
            width: 60px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .item-unit {
            width: 60px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .item-price {
            width: 110px; /* Diperbesar */
            text-align: right;
            padding-right: 10px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }
        .item-total {
            width: 120px; /* Diperbesar */
            text-align: right;
            padding-right: 10px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }
        .item-header {
            font-weight: bold;
            background: #f5f5f5;
            font-size: 11px;
        }
        .item-name {
            font-weight: bold;
            margin-bottom: 2px;
        }
        .item-id {
            font-size: 10px;
            color: #666;
        }
        
        /* Page break untuk multi halaman */
        .page-break {
            page-break-before: always;
        }
        
        /* Footer untuk halaman berikutnya */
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
                margin: 300mm;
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
            
            /* Header yang berulang di setiap halaman */
            .header-section {
                position: running(header);
            }
            
            /* Footer yang berulang di setiap halaman */
            .print-footer {
                position: running(footer);
                text-align: right;
                font-size: 9px;
                color: #666;
            }
            
            /* Nomor halaman */
            @page {
                @bottom-right {
                    content: "Halaman " counter(page) " dari " counter(pages);
                    font-size: 9px;
                    color: #666;
                }
            }
            
            /* Pastikan konten utama tidak overlap dengan header/footer */
            .main-content {
                margin-top: 20mm;
                margin-bottom: 15mm;
            }
            
            /* Item tidak terpotong */
            .item-row {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            
            .page-break {
                page-break-before: always;
            }
            
            /* Tambahan untuk Chrome/Edge yang sering menampilkan title */
            @page {
                margin-top: 0;
                margin-bottom: 0;
            }
            
            /* Untuk beberapa browser */
            body {
                -webkit-print-color-adjust: exact;
            }
        }
        
        @media screen {
            .container {
                border: 2px solid #ccc;
                padding: 15px;
                margin: 20px auto;
            }
            
            .print-footer {
                display: none;
            }
        }
        
    </style>
</head>

<body>
<div class="no-print" style="margin-bottom:10px; padding: 10px;">
    <!-- Ganti dengan fungsi khusus untuk print -->
    <button onclick="printWithoutTitle()" style="padding: 8px 16px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;">🖨 Print / Save PDF</button>
    <button onclick="window.close()" style="padding: 8px 16px; background-color: #f44336; color: white; border: none; border-radius: 4px; cursor: pointer;">Tutup</button>
    <span style="margin-left: 10px; color: #666;">Mode preview: border hanya tampil di layar, hilang saat print</span>
</div>
    @php
        use Carbon\Carbon;
        $now = Carbon::now('Asia/Jakarta');
    @endphp
    <div class="container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="company-info">
                <div class="company-logo">
                    <img src="{{ asset('images/logo atl.png') }}" alt="Logo ATL">
                </div>
                @php
                    // Ambil kode wilayah dari nomor SO (format: SO/ATL/36.72/00001)
                    $kodeWilayah = '00.00';
                    if (preg_match('/SO\/ATL\/([\d.]+)\//', $salesOrder->nomor_so, $matches)) {
                        $kodeWilayah = $matches[1];
                    }
                @endphp
                <div class="territory-name">Teritori: {{ $kodeWilayah }}</div>
            </div>
            
            <!-- Title Section (sebelah logo) -->
            <div class="title-section">
                <div class="main-title">SALES ORDER</div>
                <div class="sub-title">No. {{ $salesOrder->nomor_so }}</div>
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

        <!-- Customer Info - SATU KOTAK UNTUK PEMESAN DAN KIRIM KE -->
        <div style="display: flex; gap: 12px; margin-bottom: 15px;">
            <!-- Kotak Pemesan (Kiri) -->
            <div style="flex: 1; border: 1px solid #000; padding: 10px; min-height: 85px;">
                <div style="font-weight: bold; margin-bottom: 5px;">Pemesan</div>
                <div>
                    {{ $salesOrder->customer->customer_name }}<br>
                    @if($salesOrder->npwp)
                    NPWP : {{ $salesOrder->npwp }}<br>
                    @endif
                    Alamat Kirim : {{ $salesOrder->alamat_proyek ?? '-' }}
                </div>
            </div>
            
            <!-- Detail Order (Kanan) - Tanpa Border -->
            <div style="flex: 1; padding: 10px;">
                <div style="display: flex; margin-bottom: 4px;">
                    <div style="width: 130px; font-weight: bold;">Tgl. Sales Order</div>
                    <div>: {{ $salesOrder->tanggal_so->format('d M Y') }}</div>
                </div>
                @if($salesOrder->nomor_ref_pelanggan)
                <div style="display: flex; margin-bottom: 4px;">
                    <div style="width: 130px; font-weight: bold;">No Reff. Penawaran</div>
                    <div>: {{ $salesOrder->nomor_ref_pelanggan }}</div>
                </div>
                @endif
                @if($salesOrder->nomor_kontrak)
                <div style="display: flex; margin-bottom: 4px;">
                    <div style="width: 130px; font-weight: bold;">No. Kontrak</div>
                    <div>: {{ $salesOrder->nomor_kontrak }}</div>
                </div>
                @endif
                @if($salesOrder->tanggal_kontrak)
                <div style="display: flex; margin-bottom: 4px;">
                    <div style="width: 130px; font-weight: bold;">Tgl. Kontrak</div>
                    <div>: {{ $salesOrder->tanggal_kontrak->format('d M Y') }}</div>
                </div>
                @endif
                @if($salesOrder->syarat_pembayaran)
                <div style="display: flex; margin-bottom: 4px;">
                    <div style="width: 130px; font-weight: bold;"><strong>Syarat Pembayaran</strong></div>
                    <div>: <strong>{{ $salesOrder->syarat_pembayaran }}</strong></div>
                </div>
                @endif
                @php
    // Ambil yang PERTAMA KALI dibuat (oldest)
    $firstTracking = \App\Models\SalesOrderTracking::where('sales_order_id', $salesOrder->id)
                        ->whereNotNull('rencana_tanggal_kirim')
                        ->orderBy('created_at', 'asc')
                        ->first();
    
    // Atau ambil yang TERBARU (latest)
    $latestTracking = \App\Models\SalesOrderTracking::where('sales_order_id', $salesOrder->id)
                        ->whereNotNull('rencana_tanggal_kirim')
                        ->orderBy('created_at', 'desc')
                        ->first();
@endphp

<div style="display: flex; margin-bottom: 4px;">
    <div style="width: 140px; font-weight: bold;">Rencana Tanggal Kirim :</div>
        @if($firstTracking && $firstTracking->rencana_tanggal_kirim)
            {{ \Carbon\Carbon::parse($firstTracking->rencana_tanggal_kirim)->format('d/m/Y') }}
        @else
            -
        @endif
</div>

            </div>
        </div>

        <!-- Project Info - Dibawah Kotak Pemesan (Tanpa Kotak) -->
        <div class="project-info" style="margin-bottom: 15px; padding-left: 10px;">
            <div class="project-row">
                <div class="project-label">Nomor Proyek:</div>
                <div class="project-value">{{ $salesOrder->nomor_proyek ?? '-' }}</div>
            </div>
            <div class="project-row">
                <div class="project-label">Nama Proyek:</div>
                <div class="project-value">{{ $salesOrder->nama_proyek ?? '-' }}</div>
            </div>
        </div>

        <!-- Simple Item List - TANPA SPESIFIKASI -->
        <div class="item-list">
            <div class="item-row item-header">
                <div class="item-no">No.</div>
                <div class="item-name-id">Nama Barang/Jasa - ID</div>
                <div class="item-qty">QTY</div>
                <div class="item-unit">Unit</div>
                <div class="item-price">Harga Satuan</div>
                <div class="item-total">Jumlah</div>
            </div>
            
            @php
                $items = $salesOrder->items;
                $itemsPerPage = 15; // Jumlah item per halaman
                $itemChunks = $items->chunk($itemsPerPage);
                $page = 1;
                $totalPages = $itemChunks->count();
            @endphp

            @foreach($itemChunks as $chunkIndex => $chunkItems)
                @foreach($chunkItems as $index => $item)
                @php
                    $itemNumber = ($chunkIndex * $itemsPerPage) + $loop->iteration;
                @endphp
                <div class="item-row">
                    <div class="item-no">{{ $itemNumber }}</div>
                    <div class="item-name-id">
                        <div class="item-name">{{ $item->nama_produk }}</div>
                        <div class="item-id">ID: {{ $item->kode_produk }}</div>
                    </div>
                    <div class="item-qty">{{ number_format($item->qty, 2) }}</div>
                    <div class="item-unit">{{ $item->unit }}</div>
                    <div class="item-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                    <div class="item-total">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</div>
                </div>
                @endforeach

                @if(!$loop->last)
                <!-- Halaman berikutnya dimulai di sini -->
                <div class="continued-footer">Dilanjutkan ke halaman berikutnya...</div>
                <div class="page-break"></div>
                @endif
            @endforeach
        </div>

        <!-- Totals Section -->
        <div class="totals-section">
            <div class="terbilang">
                <strong>Terbilang :</strong><br>
                # {{ $salesOrder->total_terbilang ?? strtoupper(terbilang($salesOrder->total)) }} #
            </div>
            <div class="totals">
                <div class="total-row">
                    <div class="total-label">Sub Total</div>
                    <div class="total-value">Rp {{ number_format($salesOrder->subtotal, 0, ',', '.') }}</div>
                </div>
                @if($salesOrder->diskon > 0)
                <div class="total-row">
                    <div class="total-label">Diskon</div>
                    <div class="total-value">Rp {{ number_format($salesOrder->diskon, 0, ',', '.') }}</div>
                </div>
                <div class="total-row">
                    <div class="total-label">Total Setelah Diskon</div>
                    <div class="total-value">Rp {{ number_format($salesOrder->total_setelah_diskon, 0, ',', '.') }}</div>
                </div>
                @endif
                <div class="total-row">
                    <div class="total-label">PPN {{ $salesOrder->ppn_persen }}%</div>
                    <div class="total-value">Rp {{ number_format($salesOrder->ppn, 0, ',', '.') }}</div>
                </div>
                <div class="total-row">
                    <div class="total-label"><strong>TOTAL</strong></div>
                    <div class="total-value"><strong>Rp {{ number_format($salesOrder->total, 0, ',', '.') }}</strong></div>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="payment-info">
            <strong>* Pembayaran ditransfer ke : BANK MANDIRI 1660000656538 an. PT. Atap Teduh Lestari</strong>
        </div>

      <!-- Signature Section -->
<div class="signature-section">
    <div class="signature-box">
        <strong>Diterima Oleh</strong>
        <div class="text-sm font-semibold" style="font-size:9px; margin-bottom: 70px;">{{ $salesOrder->customer->company_name ?? $salesOrder->pemesan ?? '-' }}</div>
        <div class="signature-line"></div>
        <div class="text-xs text-gray-500 mt-1">{{ $salesOrder->customer->customer_name }}</div>
    </div>
    
    <div class="signature-box">
        <strong>Dibuat Oleh</strong>
        <div class="text-sm font-semibold" style="font-size:9px">PT. ATAP TEDUH LESTARI</div>
       @php
    $penawaran = \App\Models\Penawaran::where('no_proyek', $salesOrder->nomor_proyek)->first();
    $isPartnerTemporary = false;
    
    if($penawaran && $penawaran->partner_id) {
        $partner = \App\Models\Partner::find($penawaran->partner_id);
        if($partner && $partner->partner_temporary == 'YES') {
            $isPartnerTemporary = true;
        }
    }
@endphp

@if(!$isPartnerTemporary)
    <div class="text-xs text-gray-500 mt-1" style="font-size:9px">q.q. {{ $partner->nama_perusahaan ?? ($salesOrder->creator->partner->nama_perusahaan ?? '-') }}</div>
    @endif
    <div class="signature-line"></div>
      <div class="text-xs text-gray-400 mt-0.5">
    @php
        $penawaran = \App\Models\Penawaran::where('no_proyek', $salesOrder->nomor_proyek)->first();
        $displayName = '-';
        
        if($penawaran && $penawaran->partner_id) {
            $partner = \App\Models\Partner::find($penawaran->partner_id);
            if($partner && $partner->partner_temporary == 'YES') {
                // Partner temporary: ambil nama PIC dari SBU
                if($partner->sbu_koordinator_id) {
                    $sbu = \App\Models\SbuKoordinator::find($partner->sbu_koordinator_id);
                    $displayName = $sbu->penanggung_jawab ?? $sbu->nama_pic ?? $sbu->nama_sbu ?? '-';
                }
            } else {
                // Partner biasa: ambil nama_pic dari partner
                $displayName = $partner->nama_pic ?? '-';
            }
        }
    @endphp
    
    {{ $displayName }}
</div>
    </div>
</div>

        <!-- Notes -->
        <div class="notes">
            <strong>Note:</strong><br>
            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* Sales Order bukan bukti penerimaan uang</strong><br>
            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* Sales Order berlaku untuk 7 Hari</strong><br>
            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* Sales Order tidak dapat dibatalkan</strong><br>
            <strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* Barang dapat dikirim setelah pembayaran lunas</strong>
        </div>

        <!-- Footer -->
        <div class="footer">
            Printed {{ $now->format('d/m/Y H:i:s') }} &nbsp; Hal. ({{ $page }})
        </div>
    </div>

    <!-- JavaScript untuk menghilangkan title saat print -->
    <script>
        // Fungsi untuk print tanpa title
        function printWithoutTitle() {
            // Simpan title asli
            const originalTitle = document.title;
            
            // Kosongkan title
            document.title = '';
            
            // Trigger print
            window.print();
            
            // Kembalikan title setelah delay
            setTimeout(() => {
                document.title = originalTitle;
            }, 500);
        }
        
        // Event listener untuk beforeprint
        window.addEventListener('beforeprint', () => {
            document.title = '';
        });
        
        // Event listener untuk afterprint
        window.addEventListener('afterprint', () => {
            document.title = 'Sales Order - {{ $salesOrder->nomor_so }}';
        });
    </script>
</body>
</html>