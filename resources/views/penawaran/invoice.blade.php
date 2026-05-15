<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice · Atap Teduh Lestari</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Reset default margin and padding */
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
        
        /* Style untuk layar */
        @media screen {
            body { 
                display: flex; 
                flex-direction: column;
                align-items: center; 
                min-height: 100vh; 
            }
            .invoice-paper { 
                width: 210mm; /* Lebar A4 */
                min-height: 297mm; /* Tinggi A4 */
                background: white; 
                box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2); 
                border: 1px solid #cbd5e1; 
                margin: 0 auto 20px auto;
                padding: 15mm 10mm; /* Margin dalam untuk A4 */
            }
        }
        
        /* Style untuk print - UKURAN A4 */
        @media print {
            @page {
                size: A4;
                margin: 15mm 20mm; /* Margin kertas untuk print */
            }
            
            body { 
                background: white; 
                padding: 0;
                margin: 0;
                font-size: 10pt;
            }
            
            .invoice-paper { 
                width: 100%;
                min-height: auto;
                box-shadow: none;
                border: none;
                page-break-after: always;
                margin: 0;
                padding: 0; /* Menggunakan margin dari @page */
            }
            
            .no-print-break {
                page-break-inside: avoid;
            }
            
            /* Header tabel muncul di setiap halaman */
            thead {
                display: table-header-group;
            }
            
            /* Hindari pemotongan baris tabel */
            tr {
                page-break-inside: avoid;
            }
            
            /* Elemen yang harus tetap bersama */
            .keep-together {
                page-break-inside: avoid;
            }
        }

        /* Style dasar */
        .invoice-paper { 
            background: white; 
            box-sizing: border-box;
        }
        
        .border-soft { 
            border: 1px solid #d1d5db; 
        }
        
        .table-header { 
            background-color: #f3f4f6; 
            font-weight: 400; 
            text-transform: uppercase; 
            font-size: 7pt; 
            letter-spacing: 0.3px; 
            border-bottom: 1px solid #9ca3af; 
        }
        
        .address-mono { 
            font-family: 'Courier New', monospace; 
            font-size: 9pt; 
            line-height: 1.25; 
            background: #f9fafb; 
            padding: 4px; 
            border-left: 3px solid #9ca3af; 
        }
        
        .signature-area { 
            margin-top: 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: flex-end;
            width: 100%;
        }
        
        .signature-left, .signature-right {
            width: 45%;
        }
        
        .signature-left {
            text-align: left;
        }
        
        .signature-right {
            text-align: right;
        }
        
        .catatan-small { 
            font-size: 9pt; 
            color: #1e293b; 
            background: #fef9c3; 
            padding: 6px; 
            border-radius: 2px; 
            border-left: 3px solid #b45309; 
        }

        /* Utility classes */
        .page-break {
            page-break-before: always;
        }
        
        .keep-together {
            page-break-inside: avoid;
        }

        /* Ukuran font konsisten */
        .text-print {
            font-size: 9pt;
        }

        /* Signature wrapper */
        .signature-wrapper {
            page-break-inside: avoid;
            margin-top: 30px;
        }

        /* Tabel responsive untuk A4 */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
            page-break-inside: auto;
        }

        td, th {
            padding: 4px 2px;
        }

        /* Utility spacing */
        .mt-20 { margin-top: 20px; }
        .mb-10 { margin-bottom: 10px; }
        .pt-10 { padding-top: 10px; }
        .pb-5 { padding-bottom: 5px; }
        
        /* ===== HEADER DENGAN LOGO - DIPERBAIKI ===== */
        .header-container {
            display: flex;
            justify-content: space-between; /* Membuat distribusi merata */
            align-items: center;
            border-bottom: 2px solid #9ca3af;
            padding-bottom: 8px;
            margin-bottom: 15px;
            position: relative;
            width: 100%;
        }
        
        .logo-container {
            width: 100px; /* Ukuran tetap untuk logo */
            flex-shrink: 0; /* Mencegah logo mengecil */
        }
        
        .logo-container img {
            height: 60px;
            width: auto;
            display: block;
        }
        
        .company-address {
            flex: 1; /* Mengambil sisa ruang */
            text-align: center; /* Teks di tengah */
            font-weight: 800;
            font-size: 9pt;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            line-height: 1.4;
            padding: 0 10px; /* Padding kiri-kanan */
        }

        
        /* Alternatif jika spacer tidak bekerja, gunakan ini */
        .header-container::after {
            content: '';
            width: 100px;
            flex-shrink: 0;
        }
        /* ===== END HEADER ===== */

        /* Border dan background */
        .border-left-custom {
            border-left: 4px solid #6b7280;
            padding-left: 12px;
            background: #f9fafb;
            padding: 8px 12px;
        }

        /* Info halaman */
        .page-info {
            font-size: 9pt;
            color: #4b5563;
            text-align: right;
            margin-top: 10px;
            font-style: italic;
        }

        .continuation-header {
            background: #f3f4f6;
            padding: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #6b7280;
            font-weight: 600;
            font-size: 9pt;
        }

        /* Utility tambahan untuk text alignment */
        .text-center {
            text-align: center;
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
        // Hitung total item dan tentukan pembagian halaman untuk A4
        $totalItems = count($penawaran->details);
        $itemsPerPage = 15; // Jumlah item per halaman A4 (sesuaikan)
        $totalPages = ceil($totalItems / $itemsPerPage);
        
        // Data perhitungan
        $subtotal = $penawaran->details->sum('total');
        $diskon = $penawaran->diskon_header ?? 0;
        $totalSetelahDiskon = $subtotal - $diskon;
        $nilaiPPN = $totalSetelahDiskon * 11 / 100;
        $totalAkhir = $totalSetelahDiskon + $nilaiPPN;
    @endphp

    <!-- LOOPING UNTUK SETIAP HALAMAN A4 -->
    @for($page = 0; $page < $totalPages; $page++)
    <div class="invoice-paper {{ $page > 0 ? 'page-break' : '' }}">
        
        <!-- HEADER (Tampil di setiap halaman) - VERSI DIPERBAIKI -->
        <div class="header-container">
            <!-- Logo di kiri -->
            <div class="logo-container">
                <img src="{{ asset('images/atl new logo.png') }}" 
                     alt="Logo Perusahaan">
            </div>
            
            <!-- Alamat perusahaan di tengah -->
            <div class="company-address">
                JL GATOT SUBROTO KAV.53, JDC BUSINESS CENTER LT.6<br>
                PETAMBURAN TANAH ABANG JAKARTA PUSAT DKI JAKARTA
            </div>
            
            <!-- Spacer kosong di kanan untuk keseimbangan -->
            <div class="spacer"></div>
        </div>

        <!-- Data dari database (hanya di halaman 1) -->
        @if($page == 0)
@php
    \Carbon\Carbon::setLocale('id');
@endphp
        <div style="margin-bottom: 8px;">
            <div style="font-weight: bold; font-size: 9pt;">
                {{ $namaWilayah }}, 
                {{ \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->translatedFormat('d F Y') }}
            </div>
            <div style="font-size: 9pt; margin-top: 2px;">
                <div>No. Penawaran: {{ $penawaran->no_penawaran }}</div>
                <div>No. Proyek: {{ $penawaran->no_proyek ?? '-' }}</div>
                <div>Nama Proyek: {{ $penawaran->nama_proyek ?? '-' }}</div>
            </div>
        </div>

        <!-- subyek: HAL (hanya di halaman 1) -->
        <div style="font-weight: 600; font-size: 9pt; margin-bottom: 4px;">
            Hal : {{ $penawaran->perihal_penawaran ?? 'PENAWARAN ATAP SINTETIS PALMEX TYPE RIOHA REGULER ex. CANADA' }}
        </div>

        <!-- kepada yth (hanya di halaman 1) -->
        <div class="border-left-custom" style="margin-bottom: 8px; font-size: 9pt;">
            Kepada Yth:<br>
            <span style="font-weight: bold;">{{ $penawaran->customer->company_name }}</span><br>
            {{ $penawaran->customer->address ?? 'JLN. T. UMAR DESA AIR DINGIN KEC. SMEULUE TIMUR' }}<br>
            @if($penawaran->customer->customer_name)
                UP : {{ $penawaran->customer->customer_name }}<br>
            @endif
            @if($penawaran->customer->phone)
                <span style="font-family: monospace;">{{ $penawaran->customer->phone }}</span>
            @endif
        </div>

        <!-- pembuka (hanya di halaman 1) -->
        <p style="margin-bottom: 8px; font-size: 9pt;">Dengan hormat,<br>Dengan ini kami sampaikan Penawaran Harga produk PT. Atap Teduh Lestari dengan rincian sebagai berikut :</p>
        @else
        <!-- Header untuk halaman lanjutan -->
        <!-- <div class="continuation-header">
            <span style="font-weight: bold;">LANJUTAN PENAWARAN - Halaman {{ $page + 1 }}</span><br>
            No. Penawaran: {{ $penawaran->no_penawaran }}
        </div> -->
        @endif

        <!-- TABEL MATERIAL (Tampil di setiap halaman sesuai pembagian) -->
        <div style="border: 1px solid #d1d5db; margin-bottom: 8px; overflow-x: auto;">
              @php
        $start = $page * $itemsPerPage;
        $end = min($start + $itemsPerPage, $totalItems);
        
        // Cek apakah ada diskon di halaman ini
        $hasDiscount = false;
        for($i = $start; $i < $end; $i++) {
            if(isset($penawaran->details[$i]) && $penawaran->details[$i]->diskon_persen > 0) {
                $hasDiscount = true;
                break;
            }
        }
    @endphp
            <table>
                <thead>
                    <tr class="table-header">
                        <th style="text-align: left; padding: 4px;">No</th>
                        <th style="text-align: left; padding: 4px;">KODE</th>
                        <th style="text-align: left; padding: 4px;">Material</th>
                        <th style="text-align: center; padding: 4px;">Qty</th>
                        <th style="text-align: left; padding: 4px;">Satuan</th>
                          @if($hasDiscount)
                    <th style="text-align: left; padding: 4px;">Diskon</th>
                @endif
                        <th style="text-align: right; padding: 4px;">Harga Unit</th>
                        <th style="text-align: right; padding: 4px;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $start = $page * $itemsPerPage;
                        $end = min($start + $itemsPerPage, $totalItems);
                    @endphp
                    
                    @for($i = $start; $i < $end; $i++)
                        @php $item = $penawaran->details[$i]; @endphp
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 4px;">{{ $i + 1 }}</td>
                            <td style="padding: 4px;">{{ $item->kode_produk }}</td>
                            <td style="padding: 4px;">{{ $item->nama_produk }}</td>
                            <td style="text-align: center; padding: 4px;">{{ number_format($item->qty, 0, ',', '.') }}</td>
                            <td style="padding: 4px;">{{ $item->unit }}</td>
                             @if($hasDiscount)
                        <td style="padding: 4px;">
                            @if($item->diskon_persen > 0)
                                {{ $item->diskon_persen }}%
                            @else
                                -
                            @endif
                        </td>
                    @endif
                            <td style="text-align: right; padding: 4px;">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td style="text-align: right; padding: 4px;">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>

        <!-- INFORMASI TAMBAHAN (Hanya di halaman terakhir) -->
        @if($page == $totalPages - 1)
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 8px;" class="keep-together">
            <!-- KOLOM KIRI: Catatan -->
            <div class="catatan-small">
                <span style="font-weight: 600; font-size: 9pt;">Catatan</span>
                <ul style="list-style-type: disc; padding-left: 16px; margin-top: 4px; font-size: 9pt;">
                    @if($penawaran->catatan)
                        <li>{{ $penawaran->catatan }}</li>
                    @else
                        <li>Ususon tidak mengikut dan dapat berubah sesuai dengan kondisi topografi</li>
                        <li>Sudut kemiringan atap min. 35 derajat, dengan jarak kosa max. 50 cm</li>
                        <li>Accessories diperlukan cipin adalah optional untuk area dengan kecepatan angin hingga 200 km/jam</li>
                        <li>Pengadaan Air Listrik, Dudung dan Schofolding disediakan oleh pemberi tugas</li>
                        <li>Pendanaan harga berlaku sampai dengan Februari 2029</li>
                    @endif
                </ul>
            </div>
            
            <!-- KOLOM KANAN: Perhitungan Sub Total, Diskon, PPN, Total -->
            <div style="border: 1px solid #d1d5db; padding: 12px; background: #f9fafb;">
                <h3 style="font-weight: bold; margin-bottom: 6px; border-bottom: 1px solid #d1d5db; padding-bottom: 4px; font-size: 9pt;">RINCIAN HARGA</h3>
                
                <div style="font-size: 9pt;">
    <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
        <span>Sub Total</span>
        <span>Rp {{ number_format($penawaran->sub_total ?? 0, 0, ',', '.') }}</span>
    </div>
    
   @php
    $hasAnyDiscount = ($penawaran->diskon_header > 0) || $penawaran->details->contains(fn($item) => $item->diskon_produk > 0);
@endphp

@if($hasAnyDiscount)
<div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
    <span>Diskon</span>
    <span>Rp {{ number_format($penawaran->diskon_header ?? 0, 0, ',', '.') }}</span>
</div>
@endif
    
@if($hasAnyDiscount)
    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #d1d5db; padding-bottom: 4px; margin-bottom: 4px;">
        <span>Total setelah Diskon</span>
        <span>Rp {{ number_format(($penawaran->sub_total ?? 0) - ($penawaran->diskon_header ?? 0), 0, ',', '.') }}</span>
    </div>
    @endif
    
    <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
        <span>PPN 11%</span>
        <span>Rp {{ number_format($penawaran->ppn ?? 0, 0, ',', '.') }}</span>
    </div>
    
    <div style="display: flex; justify-content: space-between; font-weight: bold; border-top: 2px solid #9ca3af; padding-top: 4px; margin-top: 4px;">
        <span>TOTAL HARGA</span>
        <span style="color: #1e40af;">Rp {{ number_format($penawaran->total_harga ?? 0, 0, ',', '.') }}</span>
    </div>
</div>
            </div>
            
        </div>

        <!-- sistem pembayaran (hanya di halaman terakhir) -->
        <div class="keep-together" style="margin-top: 16px; border-top: 1px solid #d1d5db; padding-top: 12px;">
            <div style="margin-bottom: 4px;">
                <span style="font-weight: bold; font-size: 9pt;">Sistem Pembayaran</span>
                <ul style="list-style-type: none; margin-top: 4px; font-size: 9pt;">
                    <li>- Material: Cash Before Delivery</li>
                    <li>- Pembayaran melalui Rekening PT. Atap Teduh Lestari : 166.0000.656538, Bank Mandiri Cab Jakarta, Kalimalang</li>
                </ul>
            </div>
        </div>

        <!-- delivery system (hanya di halaman terakhir) -->
        <div class="keep-together" style="margin-bottom: 8px;">
            <div>
                <span style="font-weight: bold; font-size: 9pt;">Delivery System</span>
                <p style="font-size: 9pt;">Harga LOCO gudang jakarta</p>
            </div>
        </div>

        <!-- penutup (hanya di halaman terakhir) -->
        <div class="keep-together" style="margin-top: 16px;">
            <p style="font-size: 9pt;">Demikian kami sampaikan, atas perhatian dan kerjasama kami ucapkan terima kasih.</p>
        </div>

     <!-- TANDA TANGAN (hanya di halaman terakhir) -->
<div class="signature-wrapper">
    <p style="font-weight: 600; margin-top: 20px; font-size: 11pt;">Hormat kami,</p>
    
    <div class="signature-area">
        <!-- KIRI -->
        <div class="signature-left">
            <p style="text-align: center; font-weight: 700; font-size: 9pt; margin-bottom: 2px;">Dibuat oleh,</p>
            <p style="text-align: center; font-size: 7pt; color: #9ca3af; margin-bottom: 2px;">PT. ATAP TEDUH LESTARI</p>
           @php
    $isPartnerTemporary = false;
    
    if($penawaran && $penawaran->partner_id) {
        $partner = \App\Models\Partner::find($penawaran->partner_id);
        if($partner && $partner->partner_temporary == 'YES') {
            $isPartnerTemporary = true;
        }
    }
@endphp

@if(!$isPartnerTemporary)
    <p style="text-align: center; font-size: 7pt; color: #9ca3af; margin-bottom: 15px;">qq. {{ $namaPerusahaan }}</p>
@endif
            <div style="display: flex; align-items: flex-start; gap: 8px; margin-bottom: 20px;">
                <!-- Logo ATL kecil di kiri -->
                <div style="width: 140px; height: 60px;">
                    <img src="{{ asset('images/atl new logo.png') }}" 
                         alt="Logo ATL" 
                         style="width: 100%; height: 100%; object-fit: contain;">
                </div>
            </div>
            
            <!-- Nama PIC -->
             <p style="font-weight: bold; text-align: center; font-size: 9pt; margin-bottom: 4px;">{{ $namaPICPartner }}</p>
            <!-- Garis bawah -->
            <div style="border-bottom: 1px solid #9ca3af; width: 150px; margin: 0 auto 4px;"></div>
            <!-- Nomor telepon -->
            <p style="text-align: center; font-size: 8pt; color: #6b7280;">{{ $noTeleponPartner }}</p>
        </div>
        
        <!-- KANAN -->
        <div class="signature-right">
            <p style="text-align: center; font-weight: 700; font-size: 9pt;">Diterima oleh,</p>
<!-- Nama Perusahaan Customer -->
@php
    $isPartnerTemporary = false;
    $marginBottom = '115px'; // default untuk partner biasa
    
    if($penawaran && $penawaran->partner_id) {
        $partner = \App\Models\Partner::find($penawaran->partner_id);
        if($partner && $partner->partner_temporary == 'YES') {
            $isPartnerTemporary = true;
            $marginBottom = '85px'; // kurangi margin untuk partner temporary
        }
    }
@endphp

<p style="text-align: center; font-size: 7pt; color: #9ca3af; margin-bottom: {{ $marginBottom }};">
    {{ $penawaran->customer->company_name ?? $penawaran->customer->company_name ?? '-' }}
</p>
            
            <!-- Nama PIC Customer -->
            <p style="font-weight: bold; text-align: center; font-size: 9pt; margin-bottom: 4px;">{{ $penawaran->customer->pic_name ?? $penawaran->customer->customer_name ?? '-' }}</p>
            <!-- Garis bawah -->
            <div style="border-bottom: 1px solid #9ca3af; width: 150px; margin: 0 auto 4px;"></div>
            <!-- Nama Perusahaan Customer -->
            <p style="text-align: center; font-size: 8pt; color: #6b7280;">{{ $penawaran->customer->phone ?? $penawaran->customer->customer_name ?? '-' }}</p>
        </div>
    </div>
</div>
        </div>
        
        <!-- Nomor halaman -->
        <div style="text-align: right; font-size: 8pt; color: #6b7280; margin-top: 10px;">
            Halaman {{ $page + 1 }} dari {{ $totalPages }}
        </div>
        @else
        <!-- Informasi "Bersambung" di halaman yang bukan terakhir -->
        <div class="page-info">
            * Bersambung ke halaman {{ $page + 2 }} ...
        </div>
        
        <!-- Nomor halaman -->
        <div style="text-align: right; font-size: 8pt; color: #6b7280; margin-top: 10px;">
            Halaman {{ $page + 1 }} dari {{ $totalPages }}
        </div>
        @endif
    </div>
    @endfor
      <div class="no-print" style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()" style="padding: 10px 20px; background: #3b82f6; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600;">
        Cetak / Print
    </button>
    <a href="{{ route('penawaran.show', $penawaran->slug) }}" style="padding: 10px 20px; background: #6b7280; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; text-decoration: none; margin-left: 10px;">
    Kembali
</a>
</div>
</body>
</html>