<style>
    /* Reuse styles from show.blade.php */
    .show-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 16px;
    }
    .show-section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .show-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .show-title { font-size: 15px; font-weight: 700; color: #1e293b; }
    .show-subtitle { font-size: 12px; color: #94a3b8; margin-top: 1px; }
    
    .info-label {
        font-size: 11px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
    }
    .info-value {
        font-size: 14px;
        color: #1e293b;
        font-weight: 500;
    }
    .info-value.muted { color: #94a3b8; font-style: italic; font-weight: 400; }
    
    /* Items table */
    .items-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .items-table th {
        padding: 8px 12px;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }
    .items-table td {
        padding: 11px 12px;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .items-table tbody tr:last-child td { border-bottom: none; }
    .items-table tbody tr:hover td { background: #f8fafc; }
    
    .items-table tfoot tr td {
        padding: 8px 12px;
        border-top: 1px solid #e2e8f0;
        font-size: 13px;
        border-bottom: none;
    }
    .items-table tfoot tr.total-row td {
        font-size: 15px;
        font-weight: 800;
        padding-top: 12px;
        border-top: 2px solid #bfdbfe;
    }
    
    /* Summary panel */
    .profit-summary {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        border-radius: 14px;
        padding: 20px 24px;
        color: white;
    }
    
    .loss-summary {
        background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%);
        border-radius: 14px;
        padding: 20px 24px;
        color: white;
    }
    
    .sum-row {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
        font-size: 13px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .sum-row:last-child { border: none; }
    .sum-row.total-row {
        font-size: 17px;
        font-weight: 800;
        padding-top: 12px;
        margin-top: 4px;
        border-top: 1.5px solid rgba(255,255,255,0.3);
    }
    .sum-label { opacity: 0.8; }
    
    /* Action buttons */
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s;
        border: none;
        cursor: pointer;
    }
    .btn-back {
        background: #f1f5f9;
        color: #475569;
    }
    .btn-back:hover { background: #e2e8f0; }
    
    .btn-print {
        background: #f0fdf4;
        color: #15803d;
        border: 1.5px solid #bbf7d0;
    }
    .btn-print:hover { background: #dcfce7; }
    
    /* Text colors */
    .text-profit { color: #059669; font-weight: 600; }
    .text-loss { color: #b91c1c; font-weight: 600; }
    
    /* Status styles */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        border: 1.5px solid;
    }
    .status-pill-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    
    .status-invoice      { background:#dbeafe; color:#1e40af; border-color:#bfdbfe; }
    .status-down_payment { background:#fef9c3; color:#854d0e; border-color:#fde68a; }
    .status-full_payment { background:#dcfce7; color:#14532d; border-color:#bbf7d0; }
    .status-packing      { background:#ede9fe; color:#5b21b6; border-color:#ddd6fe; }
    .status-on_shipment  { background:#ffe4e6; color:#9f1239; border-color:#fecdd3; }
    .status-completed    { background:#22c55e; color:#ffffff; border-color:#16a34a; }
    .status-canceled     { background:#fee2e2; color:#7f1d1f; border-color:#fecaca; }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ 
                    Auth::user()->isAdmin() ? route('admin.sales-orders.show', $salesOrder->slug) : 
                    (Auth::user()->isSbu() ? route('sbu.sales-orders.show', $salesOrder->slug) : 
                    route('partnership.sales-orders.show', $salesOrder->slug))
                }}"
                   class="w-8 h-8 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center shadow-sm transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Laporan Laba/Rugi</h2>
                    <div class="flex items-center gap-2 mt-0.5">
                        <p class="text-xs text-gray-400">{{ $salesOrder->nomor_so }}</p>
                        <span class="status-pill status-{{ $salesOrder->status }}">
                            <span class="status-pill-dot"></span>
                            {{ $statusList[$salesOrder->status] ?? $salesOrder->status }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">
         <div class="flex justify-end mb-3">
    <a href="{{ 
        Auth::user()->isAdmin() ? route('admin.sales-orders.profit-loss.print', $salesOrder->slug) : 
        (Auth::user()->isSbu() ? route('sbu.sales-orders.profit-loss.print', $salesOrder->slug) : 
        route('partnership.sales-orders.profit-loss.print', $salesOrder->slug))
    }}" 
       target="_blank" 
       class="action-btn btn-print">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
        </svg>
        Cetak PDF
    </a>
</div>
        
    {{-- Informasi Sales Order (Lebar 3 kolom) --}}
    <div class="lg:col-span-3">
        <div class="show-card">
            <div class="show-section-header">
                <div class="show-icon" style="background: #e0f2fe; color: #0369a1;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="show-title">Informasi Sales Order</h3>
                    <p class="show-subtitle">Data utama transaksi</p>
                </div>
            </div>
            
            {{-- Grid 4 kolom untuk informasi utama --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                <div>
                    <div class="info-label">No. Sales Order</div>
                    <div class="info-value font-mono text-blue-700 font-semibold">{{ $salesOrder->nomor_so }}</div>
                </div>
                <div>
                    <div class="info-label">Tanggal SO</div>
                    <div class="info-value">{{ $salesOrder->tanggal_so->format('d/m/Y') }}</div>
                </div>
                <div>
                    <div class="info-label">Nama Proyek</div>
                    <div class="info-value">{{ $salesOrder->nama_proyek ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">Nomor Penawaran</div>
                    <div class="info-value">{{ $salesOrder->no_penawaran ?? '-' }}</div>
                </div>
            </div>
            
            {{-- Grid 2 kolom untuk NPWP dan Syarat Pembayaran --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                    <div class="info-label">Pemesan</div>
                    <div class="info-value">{{ $salesOrder->customer->customer_name ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">NPWP</div>
                    <div class="info-value">{{ $salesOrder->npwp ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">Syarat Pembayaran</div>
                    <div class="info-value">{{ $salesOrder->syarat_pembayaran ?? '-' }}</div>
                </div>
            </div>
            
            {{-- Alamat Proyek (full width) --}}
            <div>
                <div class="info-label">Alamat Proyek</div>
                <div class="info-value">{{ $salesOrder->alamat_proyek ?? '-' }}</div>
            </div>
            
            {{-- Informasi tambahan jika ada nomor kontrak --}}
            @if($salesOrder->nomor_kontrak || $salesOrder->tanggal_kontrak)
            <div class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-4">
                @if($salesOrder->nomor_kontrak)
                <div>
                    <div class="info-label">Nomor Kontrak</div>
                    <div class="info-value">{{ $salesOrder->nomor_kontrak }}</div>
                </div>
                @endif
                @if($salesOrder->tanggal_kontrak)
                <div>
                    <div class="info-label">Tanggal Kontrak</div>
                    <div class="info-value">{{ $salesOrder->tanggal_kontrak->format('d/m/Y') }}</div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
    
    {{-- Alert jika ada produk tanpa HPP (Lebar 1 kolom) --}}
    @php
        $produkTanpaHpp = collect($profitLoss['items'])->filter(function($item) {
            return $item['hpp'] == 0;
        })->count();
        $totalLabaRugi = $profitLoss['total_laba_rugi'];
        $totalHargaJual = $profitLoss['total_harga_jual'];
        $totalHpp = $profitLoss['total_hpp'];
        $marginPersen = $profitLoss['margin_percent'];
    @endphp
    
    @if($produkTanpaHpp > 0)
    <!-- <div class="lg:col-span-1">
        <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-lg p-4 h-full flex flex-col justify-center">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Perhatian!</h3>
                    <div class="mt-1 text-sm text-yellow-700">
                        <p>Terdapat <strong>{{ $produkTanpaHpp }}</strong> produk yang tidak memiliki HPP. 
                        Perhitungan laba/rugi untuk produk tersebut menggunakan HPP = 0.</p>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    @endif
</div>
        
        {{-- Ringkasan Laba/Rugi --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="lg:col-span-1">
                <div class="{{ $totalLabaRugi >= 0 ? 'profit-summary' : 'loss-summary' }}">
                    <h3 class="text-white font-bold mb-4 text-base">Ringkasan Laba/Rugi</h3>
                    
                    <div class="sum-row">
                        <span class="sum-label">Total Penjualan</span>
                        <span>Rp {{ number_format($totalHargaJual, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="sum-row">
                        <span class="sum-label">Total HPP</span>
                        <span>Rp {{ number_format($totalHpp, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="sum-row">
                        <span class="sum-label">Laba/Rugi Kotor</span>
                        <span class="font-bold">Rp {{ number_format(abs($totalLabaRugi), 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="sum-row total-row">
                        <span class="sum-label">{{ $totalLabaRugi >= 0 ? 'LABA' : 'RUGI' }}</span>
                        <span class="font-bold">Rp {{ number_format(abs($totalLabaRugi), 0, ',', '.') }}</span>
                    </div>
                    
                    @if($totalLabaRugi != 0 && $totalHargaJual > 0)
                    <div class="mt-3 text-xs text-white/80">
                        Margin: {{ $marginPersen }}%
                    </div>
                    @endif
                </div>
            </div>
            
            {{-- Informasi tambahan ringkasan --}}
            <div class="lg:col-span-2">
                <div class="show-card h-full">
                    <div class="show-section-header">
                        <div class="show-icon" style="background: #f1f5f9; color: #334155;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="show-title">Statistik Penjualan</h3>
                            <p class="show-subtitle">Ringkasan transaksi</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="info-label">Total Item Terjual</div>
                            <div class="info-value text-2xl font-bold">{{ count($profitLoss['items']) }}</div>
                        </div>
                        <div>
                            <div class="info-label">Total Quantity</div>
                            <div class="info-value text-2xl font-bold">
                                {{ collect($profitLoss['items'])->sum('qty') }}
                            </div>
                        </div>
                        <div>
                            <div class="info-label">Produk dengan HPP</div>
                            <div class="info-value">{{ count($profitLoss['items']) - $produkTanpaHpp }}</div>
                        </div>
                        <div>
                            <div class="info-label">Produk tanpa HPP</div>
                            <div class="info-value {{ $produkTanpaHpp > 0 ? 'text-loss' : '' }}">
                                {{ $produkTanpaHpp }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Tabel Perhitungan Laba/Rugi per Item --}}
        <div class="show-card">
            <div class="show-section-header">
                <div class="show-icon" style="background: #f1f5f9; color: #334155;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="show-title">Perhitungan Laba/Rugi per Item</h3>
                    <p class="show-subtitle">Detail perhitungan berdasarkan produk</p>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Qty</th>
                            <th>Satuan</th>
                            <th>Harga Jual/Unit</th>
                            <th>Total Jual</th>
                            <th>HPP/Unit</th>
                            <th>Total HPP</th>
                            <th>Laba/Rugi</th>
                            <th>Margin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($profitLoss['items'] as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="font-mono text-xs text-blue-700 font-semibold">{{ $item['kode_produk'] }}</td>
                            <td>{{ $item['nama_produk'] }}</td>
                            <td class="text-center">{{ number_format($item['qty'], 2) }}</td>
                            <td>{{ $item['unit'] ?? '-' }}</td>
                            <td>Rp {{ number_format($item['harga_jual'], 0, ',', '.') }}</td>
                            <td class="font-medium">Rp {{ number_format($item['total_harga_jual'], 0, ',', '.') }}</td>
                            <td>
                                @if($item['hpp'] > 0)
                                    Rp {{ number_format($item['hpp'], 0, ',', '.') }}
                                @else
                                    <span class="text-yellow-600 text-xs" title="HPP tidak tersedia">
                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        0
                                    </span>
                                @endif
                            </td>
                            <td class="font-medium">
                                @if($item['total_hpp'] > 0)
                                    Rp {{ number_format($item['total_hpp'], 0, ',', '.') }}
                                @else
                                    <span class="text-yellow-600">Rp 0</span>
                                @endif
                            </td>
                            <td class="{{ $item['laba_rugi'] >= 0 ? 'text-profit' : 'text-loss' }}">
                                Rp {{ number_format(abs($item['laba_rugi']), 0, ',', '.') }}
                                @if($item['laba_rugi'] >= 0)
                                    <span class="text-xs">(Laba)</span>
                                @else
                                    <span class="text-xs">(Rugi)</span>
                                @endif
                                
                                @if($item['hpp'] == 0)
                                    <span class="text-xs text-yellow-600 block" title="HPP tidak tersedia">
                                        *tanpa HPP
                                    </span>
                                @endif
                            </td>
                            <td class="{{ $item['margin_percent'] >= 0 ? 'text-profit' : 'text-loss' }}">
                                {{ $item['margin_percent'] }}%
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-4 text-gray-500">
                                Tidak ada data produk
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50">
                            <td colspan="6" class="text-right font-bold">TOTAL:</td>
                            <td class="font-bold">Rp {{ number_format($totalHargaJual, 0, ',', '.') }}</td>
                            <td></td>
                            <td class="font-bold">Rp {{ number_format($totalHpp, 0, ',', '.') }}</td>
                            <td class="{{ $totalLabaRugi >= 0 ? 'text-profit' : 'text-loss' }} font-bold" colspan="2">
                                Rp {{ number_format(abs($totalLabaRugi), 0, ',', '.') }}
                                ({{ $totalLabaRugi >= 0 ? 'Laba' : 'Rugi' }})
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        {{-- Catatan --}}
        <div class="show-card mt-6">
            <div class="show-section-header">
                <div class="show-icon" style="background: #f1f5f9; color: #475569;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="show-title">Informasi Perhitungan</h3>
                    <p class="show-subtitle">Detail metode perhitungan</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-gray-50 p-4 rounded-lg text-sm">
                    <h4 class="font-bold text-gray-700 mb-2">Metode Perhitungan:</h4>
                    <ul class="list-disc list-inside space-y-1 text-gray-600">
                        <li>Harga Jual = Harga per unit × Qty (dari Sales Order)</li>
                        <li>HPP = HPP per unit × Qty (dari tabel products)</li>
                        <li>Laba/Rugi = Total Harga Jual - Total HPP</li>
                        <li>Diskon per item sudah termasuk dalam perhitungan</li>
                        <li>Diskon header dan PPN tidak dimasukkan dalam perhitungan</li>
                    </ul>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-lg text-sm">
                    <h4 class="font-bold text-gray-700 mb-2">Statistik:</h4>
                    <ul class="space-y-1 text-gray-600">
                        <li><span class="font-medium">Total Item:</span> {{ count($profitLoss['items']) }} produk</li>
                        <li><span class="font-medium">Produk dengan HPP:</span> {{ count($profitLoss['items']) - $produkTanpaHpp }} produk</li>
                        <li><span class="font-medium">Produk tanpa HPP:</span> {{ $produkTanpaHpp }} produk</li>
                        <li><span class="font-medium">Margin:</span> {{ $marginPersen }}%</li>
                        <li><span class="font-medium">Tanggal Laporan:</span> {{ now()->format('d F Y H:i:s') }}</li>
                    </ul>
                </div>
            </div>
            
            @if($produkTanpaHpp > 0)
            <div class="mt-4 p-3 bg-yellow-50 rounded-lg text-sm text-yellow-800">
                <strong>Catatan:</strong> Terdapat <strong>{{ $produkTanpaHpp }}</strong> produk yang tidak memiliki data HPP. 
                Harap lengkapi data HPP di master produk (field <code>harga_pokok_pembelian</code>) untuk perhitungan yang lebih akurat.
            </div>
            @endif
            
            <div class="mt-4 p-3 bg-blue-50 rounded-lg text-sm text-blue-800">
                <strong>Informasi:</strong> Perhitungan laba/rugi ini menggunakan data HPP dari master produk pada saat laporan dibuat.
            </div>
        </div>
        
        {{-- Footer --}}
        <div class="mt-8 text-center text-xs text-gray-400 border-t border-gray-200 pt-6">
            <p>Dokumen ini dicetak pada {{ now()->format('d F Y H:i:s') }}</p>
            <p class="mt-1">No. Sales Order: {{ $salesOrder->nomor_so }}</p>
        </div>
    </div>
    
    <style>
        @media print {
            body { background: white; }
            .no-print { display: none; }
            .show-card { break-inside: avoid; }
            .profit-summary, .loss-summary { 
                -webkit-print-color-adjust: exact; 
                print-color-adjust: exact; 
            }
        }
    </style>
</x-app-layout>