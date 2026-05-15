<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Item Request - {{ $itemRequest->nomor_ir }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            width: 210mm;
            background: #e0e0e0;
            font-family: Arial, sans-serif;
            font-size: 10.5px;
            color: #111;
            line-height: 1.45;
        }

        /* ==============================================
           SCREEN: 1 div .page = 1 kertas A4 visual
           ============================================== */
        .page {
            width: 210mm;
            min-height: 297mm;
            background: #fff;
            margin: 0 auto 20px;
            padding: 14mm 14mm 14mm 14mm;
            display: flex;
            flex-direction: column;
        }

        /* Konten atas mengisi ruang yang tersedia */
        .page-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Tabel item tidak stretch */
        .items-wrap { flex-shrink: 0; }

        /* Footer didorong ke bawah oleh spacer */
        .push { flex: 1; }

        /* HEADER */
        .header { text-align: center; margin-bottom: 10px; }
        .header h1 { font-size: 16px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 1px; }
        .header .nomor-ir { font-size: 11px; font-weight: 600; color: #dc2626; letter-spacing: 0.5px; }

        /* TOP INFO */
        .top-info { margin-bottom: 8px; }
        .top-info table { border-collapse: collapse; width: 100%; }
        .top-info td { padding: 1px 2px; font-size: 10px; vertical-align: top; }
        .top-info .lbl { font-weight: 700; width: 105px; white-space: nowrap; }
        .top-info .sep { width: 12px; }

        /* DIVIDER */
        .divider { border-bottom: 2px solid #000; margin: 10px 0 8px 0; }

        /* MID BOX */
        .mid-box { display: table; width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        .mid-left {
            display: table-cell; width: 52%;
            border: 1.8px solid #3b82f6;
            padding: 6px 8px; vertical-align: top;
        }
        .mid-right {
            display: table-cell; width: 48%;
            border: 1px solid #888; border-left: none;
            padding: 6px 8px; vertical-align: top;
        }
        .mid-left .kepada-lbl { font-size: 10px; font-weight: 700; margin-bottom: 4px; }
        .mid-left .company { font-size: 11px; font-weight: 700; margin-bottom: 2px; }
        .mid-left .addr { font-size: 9.5px; line-height: 1.5; color: #222; }
        .mid-right table { border-collapse: collapse; width: 100%; }
        .mid-right td { padding: 1.5px 2px; font-size: 10px; vertical-align: top; }
        .mid-right .lbl { width: 115px; white-space: nowrap; }
        .mid-right .sep { width: 10px; }

        /* ITEMS TABLE */
        .items-table { width: 100%; border-collapse: collapse; font-size: 10px; }
        .items-table thead th {
            background: #c8c8c8;
            border: 1px solid #999;
            padding: 3.5px 5px; font-weight: 700; font-size: 10px;
            text-align: left; white-space: nowrap;
        }
        .items-table thead th.r { text-align: right; }
        .items-table tbody td { border: 1px solid #ccc; padding: 3px 5px; font-size: 10px; vertical-align: top; }
        .items-table tbody tr:nth-child(odd)  td { background: #fff; }
        .items-table tbody tr:nth-child(even) td { background: #d9ead3; }
        .r { text-align: right; }
        .items-table td.r { white-space: nowrap; }

        /* FOOTER SECTION */
        .footer-section { flex-shrink: 0; }

        /* SIGNATURE */
        .sign-wrap { display: table; width: 100%; border: 1px solid #000; border-collapse: collapse; margin-top: 10px; }
        .sign-cell {
            display: table-cell; width: 50%;
            padding: 6px 10px 5px; vertical-align: top;
            border-right: 1px solid #000; text-align: center;
        }
        .sign-cell:last-child { border-right: none; }
        .sign-title { font-size: 10.5px; font-weight: 700; margin-bottom: 3px; }
        .sign-blank { height: 42px; }
        .sign-tgl {
            border-top: 1px solid #000;
            margin-top: 4px;
            padding-top: 3px;
            text-align: left;
            font-size: 10px;
            display: flex;
            justify-content: space-between;
        }
        .sign-tgl .tgl-label { font-weight: normal; color: #555; }
        .sign-tgl .tgl-value { font-weight: 600; }

        /* BOTTOM MEMO */
        .bottom-wrap { display: table; width: 100%; border: 1px solid #000; border-top: none; border-collapse: collapse; }
        .bottom-cell { display: table-cell; width: 50%; padding: 5px 8px; vertical-align: top; border-right: 1px solid #000; }
        .bottom-cell:last-child { border-right: none; }
        .bottom-lbl { font-weight: 700; font-size: 10px; margin-bottom: 3px; }
        .bottom-val { font-size: 10px; min-height: 32px; line-height: 1.5; }

        /* FOOTER LINE */
        .footer-line { text-align: right; font-size: 8px; color: #888; margin-top: 5px; }

        /* PRINT BUTTON */
        .no-print { position: fixed; top: 12px; right: 12px; z-index: 9999; }
        .no-print button { padding: 7px 14px; margin-left: 5px; cursor: pointer; border: none; border-radius: 4px; font-size: 11px; font-family: Arial, sans-serif; }
        .btn-print { background: #2563eb; color: #fff; }
        .btn-print:hover { background: #1d4ed8; }
        .btn-close { background: #6b7280; color: #fff; }
        .btn-close:hover { background: #4b5563; }

        /* ==============================================
           PRINT
           ============================================== */
        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }

            html, body {
                background: #fff;
                width: 210mm;
                margin: 0;
                padding: 0;
            }

            .no-print { display: none !important; }

            /* Setiap .page = tepat 1 lembar A4 */
            .page {
                width: 210mm;
                height: 297mm;       /* Tepat 1 halaman */
                min-height: unset;
                margin: 0;
                padding: 14mm 14mm 14mm 14mm;
                display: flex;
                flex-direction: column;
                page-break-after: always;
                break-after: page;
            }
            .page:last-child {
                page-break-after: avoid;
                break-after: avoid;
            }

            /* push mendorong footer ke dasar halaman */
            .push { flex: 1; }

            /* Footer tidak boleh terpecah */
            .footer-section { page-break-inside: avoid; break-inside: avoid; }
            .sign-wrap { page-break-inside: avoid; break-inside: avoid; }
            .bottom-wrap { page-break-inside: avoid; break-inside: avoid; }

            /* Baris tabel tidak terpotong */
            .items-table tr { page-break-inside: avoid; break-inside: avoid; }

            /* Warna */
            .items-table thead th {
                background: #c8c8c8 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .items-table tbody tr:nth-child(even) td {
                background: #d9ead3 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .mid-left {
                border-color: #3b82f6 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        /* RESPONSIVE */
        @media screen and (max-width: 700px) {
            html, body { width: 100%; }
            .page { width: 100%; padding: 14px 12px; min-height: unset; height: auto; }
            .mid-box, .sign-wrap, .bottom-wrap { display: block; }
            .mid-left, .mid-right, .sign-cell, .bottom-cell {
                display: block; width: 100%; border-right: none !important; border-bottom: 1px solid #aaa;
            }
            .mid-left { border: 1.8px solid #3b82f6; margin-bottom: 6px; }
            .mid-right { border: 1px solid #888; margin-bottom: 6px; border-left: 1px solid #888; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Print</button>
        <button class="btn-close" onclick="window.close()">✖️ Tutup</button>
    </div>

    @php
        $kodeWilayah = '00.00';
        if (preg_match('/\/([\d.]+)\//', $itemRequest->nomor_ir, $matches)) {
            $kodeWilayah = $matches[1];
        } elseif (preg_match('/\/([\d.]+)\//', $itemRequest->nomor_ref_so, $matches)) {
            $kodeWilayah = $matches[1];
        }

        $itemsPerPage = 15;
        $chunks       = $itemRequest->items->chunk($itemsPerPage);
        $totalPages   = $chunks->count();
    @endphp

    @foreach($chunks as $pageIndex => $pageItems)
    @php
        $pageNumber  = $pageIndex + 1;
        $isLastPage  = ($pageNumber === $totalPages);
        $isFirstPage = ($pageNumber === 1);
    @endphp

    <div class="page">
        <div class="page-body">

            {{-- ===== HEADER INFO: hanya halaman pertama ===== --}}
            @if($isFirstPage)

                <div class="header">
                    <h1>ITEM REQUEST</h1>
                    <div class="nomor-ir">No. {{ $itemRequest->nomor_ir }}</div>
                </div>

                <div class="top-info">
                    <table>
                        <tr>
                            <td class="lbl">TERITORI</td>
                            <td class="sep">:</td>
                            <td>{{ $kodeWilayah }}</td>
                        </tr>
                        @if($itemRequest->partner)
                        <tr>
                            <td class="lbl">Nama Perusahaan</td>
                            <td class="sep">:</td>
                            <td>{{ $itemRequest->partner->nama_perusahaan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="lbl">Nama PIC</td>
                            <td class="sep">:</td>
                            <td>{{ $itemRequest->partner->nama_pic ?? $itemRequest->partner->penanggung_jawab ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="lbl">Telp</td>
                            <td class="sep">:</td>
                            <td>{{ $itemRequest->partner->telp ?? $itemRequest->partner->no_hp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="lbl">Email</td>
                            <td class="sep">:</td>
                            <td>{{ $itemRequest->partner->email ?? '-' }}</td>
                        </tr>
                        @endif
                    </table>
                </div>

                <div class="divider"></div>

                <div class="mid-box">
                    <div class="mid-left">
                        <div class="kepada-lbl">Kepada:</div>
                        @if($itemRequest->sbuKoordinator)
                            <div class="company">{{ $itemRequest->sbuKoordinator->nama_sbu ?? '-' }}</div>
                            <div class="addr">
                                {{ $itemRequest->sbuKoordinator->alamat ?? '' }}<br>
                                @if($itemRequest->sbuKoordinator->email ?? '')
                                    email: {{ $itemRequest->sbuKoordinator->email }}<br>
                                @endif
                                @if($itemRequest->sbuKoordinator->telp ?? '')
                                    Telp. {{ $itemRequest->sbuKoordinator->telp }}<br>
                                @endif
                                @if($itemRequest->sbuKoordinator->penanggung_jawab ?? '')
                                    UP &nbsp; {{ $itemRequest->sbuKoordinator->penanggung_jawab }}
                                @endif
                            </div>
                        @else
                            <div>-</div>
                        @endif
                    </div>
                    <div class="mid-right">
                        <table>
                            <tr>
                                <td class="lbl">Tgl IR</td>
                                <td class="sep">:</td>
                                <td>{{ $itemRequest->tanggal_ir->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">No. SO Reff</td>
                                <td class="sep">:</td>
                                <td>{{ $itemRequest->nomor_ref_so }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Syarat Pembayaran</td>
                                <td class="sep">:</td>
                                <td>{{ $itemRequest->syarat_pembayaran ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Nomor Proyek</td>
                                <td class="sep">:</td>
                                <td>{{ $itemRequest->nomor_proyek ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Nama Proyek</td>
                                <td class="sep">:</td>
                                <td>{{ $itemRequest->nama_proyek ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="lbl">Nomor Kwitansi</td>
                                <td class="sep">:</td>
                                <td>{{ $itemRequest->nomor_kwitansi ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

            @else
                {{-- Halaman 2+: header ringkas --}}
                <div style="margin-bottom: 6px;">
                    <strong style="font-size: 12px;">ITEM REQUEST</strong>
                    &nbsp;
                    <span style="color: #dc2626; font-weight: 600; font-size: 11px;">{{ $itemRequest->nomor_ir }}</span>
                    &nbsp;|&nbsp;
                    <span style="color: #555; font-size: 10px;">Lanjutan Hal. {{ $pageNumber }}</span>
                </div>
                <div class="divider" style="margin-top: 0;"></div>
            @endif

            {{-- ===== TABEL ITEM ===== --}}
            <div class="items-wrap">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th style="width:22px;">No.</th>
                            <th>Nama Barang/Jasa - ID</th>
                            <th class="r" style="width:70px;">QTY</th>
                            <th style="width:60px;">Unit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pageItems as $item)
                        @php $globalIndex = $itemRequest->items->search(fn($i) => $i->id === $item->id); @endphp
                        <tr>
                            <td>{{ $globalIndex + 1 }}</td>
                            <td>
                                {{ $item->nama_produk }}<br>
                                <span style="font-size:9px;color:#555;">{{ $item->kode_produk }}</span>
                            </td>
                            <td class="r">{{ number_format($item->qty, 2) }}</td>
                            <td>{{ $item->unit }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mendorong footer ke bawah --}}
            <div class="push"></div>

            {{-- ===== FOOTER: hanya di halaman TERAKHIR ===== --}}
            @if($isLastPage)
            <div class="footer-section">

                <div class="sign-wrap">
                    <div class="sign-cell">
                     <div class="sign-title">
    @php
        $displayName = '-';
        
        if($itemRequest && $itemRequest->salesOrder) {
            $salesOrder = $itemRequest->salesOrder;
            $penawaran = \App\Models\Penawaran::where('no_proyek', $salesOrder->nomor_proyek)->first();
            
            if($penawaran && $penawaran->partner_id) {
                $partner = \App\Models\Partner::find($penawaran->partner_id);
                if($partner && $partner->partner_temporary == 'YES') {
                    // Partner temporary: ambil nama SBU + kode partner temporary
                    if($partner->sbu_koordinator_id) {
                        $sbu = \App\Models\SbuKoordinator::find($partner->sbu_koordinator_id);
                        $sbuName = $sbu->nama_sbu ?? '-';
                        $displayName = $sbuName . ' - ' . $partner->kode_partner;
                    } else {
                        $displayName = $partner->kode_partner ?? '-';
                    }
                } else {
                    // Partner biasa: tampilkan nama perusahaan
                    $displayName = $partner->nama_perusahaan ?? '-';
                }
            }
        }
    @endphp
    
    {{ $displayName }}
</div>
                        <div class="sign-blank"></div>
                        <div class="sign-tgl">
                            <span class="tgl-label">Tgl.</span>
                            <span class="tgl-value">{{ $itemRequest->tanggal_ir->format('d/m/Y') }}</span>
                        </div>
                    </div>
                    <div class="sign-cell">
                        <div class="sign-title">{{ $itemRequest->sbuKoordinator->nama_sbu ?? '-' }}</div>
                        <div class="sign-blank"></div>
                        <div class="sign-tgl">
                            <span class="tgl-label">Tgl.</span>
                            <span class="tgl-value">{{ $itemRequest->tanggal_ir->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="bottom-wrap">
                    <div class="bottom-cell">
                        <div class="bottom-lbl">Harap dikirim ke alamat:</div>
                        <div class="bottom-val">{{ $itemRequest->alamat_proyek ?? '-' }}</div>
                    </div>
                    <div class="bottom-cell">
                        <div class="bottom-lbl">Memo:</div>
                        <div class="bottom-val">{{ $itemRequest->memo ?? '-' }}</div>
                    </div>
                </div>

                <div class="footer-line">
                    Printed {{ now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB
                    &nbsp;|&nbsp; Dibuat: {{ $itemRequest->creator?->name ?? 'System' }}
                    &nbsp;|&nbsp; Hal. {{ $pageNumber }}/{{ $totalPages }}
                    @if($itemRequest->updater)
                        &nbsp;|&nbsp; Diupdate: {{ $itemRequest->updater->name }}
                    @endif
                </div>

            </div>
            @else
            {{-- Halaman bukan terakhir: hanya nomor halaman --}}
            <div class="footer-line" style="margin-top: 5px;">
                Hal. {{ $pageNumber }}/{{ $totalPages }}
                &nbsp;|&nbsp; {{ $itemRequest->nomor_ir }}
            </div>
            @endif

        </div>
        {{-- END page-body --}}
    </div>
    {{-- END .page --}}

    @endforeach

</body>
</html>