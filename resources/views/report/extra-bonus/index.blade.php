<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Extra Bonus Report') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-3 px-2">
        <div class="bg-white shadow rounded-lg p-6 max-w-7xl mx-auto">
            @php
                if (auth()->user()->isAdmin()) {
                    $routeIndex = route('admin.reports.extra-bonus.index');
                    $routeExcel = route('admin.reports.extra-bonus.export.excel');
                    $routePdf = route('admin.reports.extra-bonus.export.pdf');
                } elseif (auth()->user()->isSbu()) {
                    $routeIndex = route('sbu.reports.extra-bonus.index');
                    $routeExcel = route('sbu.reports.extra-bonus.export.excel');
                    $routePdf = route('sbu.reports.extra-bonus.export.pdf');
                } else {
                    $routeIndex = route('partnership.reports.extra-bonus.index');
                    $routeExcel = route('partnership.reports.extra-bonus.export.excel');
                    $routePdf = route('partnership.reports.extra-bonus.export.pdf');
                }
            @endphp

            <!-- Filter Section -->
            <div class="mb-6">
                @include('report.extra-bonus.partials.filter-form', [
                    'route' => $routeIndex,
                    'years' => $years,
                    'filters' => $filters,
                    'quarters' => $reportData['quarters'],
                    'sbu_list' => $sbuList,
                    'partner_list' => $partnerList,
                    'partners' => $reportData['partners'] ?? [],
                ])
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-2 mb-4">
              <button type="button" 
            onclick="exportRekapExcel()" 
            class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Excel
    </button>
                <!-- <a href="{{ $routePdf . '?' . http_build_query(request()->all()) }}" 
                   target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    PDF
                </a> -->
            </div>
            <!-- Master Extra Bonus Tiers (Panduan) -->
            <div class="mb-6 border rounded-lg overflow-hidden">
                <div class="bg-gray-100 p-3 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Master Extra Bonus - Panduan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Minimal Penjualan</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Maksimal Penjualan</th>
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Persentase Bonus</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($extraBonusTiers ?? [] as $tier)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-center font-medium text-gray-900">{{ $tier->code }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $tier->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-right text-gray-600">
                                    @if($tier->min_amount)
                                        Rp {{ number_format($tier->min_amount, 2, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-right text-gray-600">
                                    @if($tier->max_amount)
                                        Rp {{ number_format($tier->max_amount, 2, ',', '.') }}
                                    @else
                                        > Rp {{ number_format($tier->min_amount, 2, ',', '.') }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-center font-bold text-indigo-600">{{ number_format($tier->percentage, 1) }}%</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data master extra bonus
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="bg-gray-50 p-2 text-xs text-gray-500 text-center border-t">
                    <strong>Keterangan:</strong> Bonus dihitung berdasarkan rentang nilai penjualan per bulan (Bonus Bulanan) dan akumulasi per kuartal (Bonus Kuartal)
                </div>
            </div>
<!-- TABLE REPORT - LANGSUNG DI SINI -->
<!-- TABLE REPORT - LANGSUNG DI SINI -->
@php
    $hasData = !empty($reportData['data']);
    $displayedQuarters = [];
@endphp

@if($hasData)
    @foreach($reportData['data'] as $quarterNum => $quarter)
        @php
            if(in_array($quarterNum, $displayedQuarters)) {
                continue;
            }
            $displayedQuarters[] = $quarterNum;
        @endphp
        <div class="mb-8 border rounded-lg overflow-hidden">
            <div class="bg-gray-100 p-3 border-b">
                <h3 class="text-lg font-semibold text-gray-800">{{ $quarter['quarter_name'] }}</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                         <tr>
                            <th rowspan="2" class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Bulan</th>
                            <th rowspan="2" class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Penjualan</th>
                            <th colspan="2" class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">Extra Bonus (EB)</th>
                         </tr>
                         <tr>
                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider border-r">%</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Rp</th>
                         </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($quarter['months'] as $month)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-900 border-r">{{ $month['month_name'] }}</td>
                            <td class="px-4 py-3 text-sm text-right text-gray-900 border-r">Rp {{ number_format($month['penjualan'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center text-sm text-gray-900 border-r">{{ number_format($month['percentage'], 1) }}%</td>
                            <td class="px-4 py-3 text-right text-sm text-gray-900">Rp {{ number_format($month['bonus'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-100">
                        <!-- BARIS TOTAL (PENJUMLAHAN SEMUA BULAN) -->
                        <tr class="bg-gray-200 font-bold">
                            <td class="px-4 py-3 text-sm font-bold text-gray-900 border-r">Total EB (Bulanan)</td>
                            <td class="px-4 py-3 text-sm font-bold text-right text-gray-900 border-r">Rp {{ number_format($quarter['total_penjualan_kuartal'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-center text-gray-900 border-r">-</td>
                            <td class="px-4 py-3 text-sm font-bold text-right text-gray-900">Rp {{ number_format($quarter['total_bonus_bulanan'], 0, ',', '.') }}</td>
                        </tr>
                        
                        <!-- BARIS TOTAL KUARTAL (BONUS AKUMULASI) -->
                        <tr class="bg-gray-100">
                            <td class="px-4 py-3 text-sm font-bold text-gray-900 border-r">Akumulasi Bonus Yang Diperoleh</td>
                            <td class="px-4 py-3 text-sm font-bold text-right text-gray-900 border-r">Rp {{ number_format($quarter['total_penjualan_kuartal'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-center text-gray-900 border-r">{{ number_format($quarter['accumulated_percentage'], 1) }}% ({{ $quarter['accumulated_tier_code'] }})</td>
                            <td class="px-4 py-3 text-sm font-bold text-right text-gray-900">Rp {{ number_format($quarter['bonus_akumulasi'], 0, ',', '.') }}</td>
                        </tr>
                        
                        <!-- BARIS SISA EB -->
                        <tr class="bg-blue-50">
                            <td class="px-4 py-3 text-sm font-bold text-gray-900 border-r">Total EBA Yang Diperoleh</td>
                            <td colspan="2" class="px-4 py-3 text-sm text-gray-600">Akumulasi Bonus  - Total EB (Bulanan)</td>
                            <td class="px-4 py-3 text-sm font-bold text-right text-blue-600">Rp {{ number_format($quarter['sisa_eb'], 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @endforeach
@else
<div class="text-center py-12">
    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
    </svg>
    <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada data</h3>
    <p class="mt-1 text-sm text-gray-500">Belum ada transaksi completed untuk periode yang dipilih.</p>
</div>
@endif

            <!-- Summary Section -->
            @if($hasData)
            <!-- <div class="mt-6 p-4 bg-gray-100 rounded-lg">
                <h4 class="font-semibold text-lg mb-3">Rekapitulasi Tahunan</h4>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-white p-3 rounded shadow">
                        <div class="text-sm text-gray-600">Total Penjualan</div>
                        <div class="text-xl font-bold text-blue-600">Rp {{ number_format($reportData['summary']['total_penjualan_tahunan'], 0, ',', '.') }}</div>
                    </div>
                    <div class="bg-white p-3 rounded shadow">
                        <div class="text-sm text-gray-600">Total Bonus Bulanan</div>
                        <div class="text-xl font-bold text-green-600">Rp {{ number_format($reportData['summary']['total_bonus_bulanan_tahunan'], 0, ',', '.') }}</div>
                    </div>
                    <div class="bg-white p-3 rounded shadow">
                        <div class="text-sm text-gray-600">Total Bonus Akumulasi</div>
                        <div class="text-xl font-bold text-orange-600">Rp {{ number_format($reportData['summary']['total_bonus_akumulasi_tahunan'], 0, ',', '.') }}</div>
                    </div>
                    <div class="bg-white p-3 rounded shadow">
                        <div class="text-sm text-gray-600">Total Extra Bonus</div>
                        <div class="text-xl font-bold text-purple-600">Rp {{ number_format($reportData['summary']['total_eb_tahunan'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div> -->

            <!-- AKUMULASI TAHUNAN - EXTRA BONUS -->
            <div class="mt-6 p-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-lg border border-indigo-200">
                <h4 class="font-bold text-lg mb-4 text-indigo-800">Akumulasi Tahunan Extra Bonus (Jan - Des)</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kiri: Informasi Penjualan Tahunan -->
                    <div class="bg-white p-4 rounded-lg shadow">
                        <h5 class="font-semibold text-gray-700 mb-3 border-b pb-2">Total Penjualan Tahunan</h5>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Penjualan (Jan - Des):</span>
                                <span class="font-bold text-blue-600">Rp {{ number_format($reportData['summary']['annual']['total_penjualan'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Kategori Bonus:</span>
                                <span class="font-bold text-indigo-600">{{ $reportData['summary']['annual']['tier_code'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Persentase Bonus:</span>
                                <span class="font-bold text-indigo-600">{{ number_format($reportData['summary']['annual']['percentage'], 1) }}%</span>
                            </div>
                            <div class="flex justify-between border-t pt-2 mt-2">
                                <span class="font-semibold text-gray-700">Bonus Akumulasi Tahunan:</span>
                                <span class="font-bold text-orange-600">Rp {{ number_format($reportData['summary']['annual']['bonus_akumulasi'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kanan: Perhitungan Extra Bonus -->
                    <div class="bg-white p-4 rounded-lg shadow">
                        <h5 class="font-semibold text-gray-700 mb-3 border-b pb-2">Perhitungan Extra Bonus Tahunan</h5>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Bonus Kuartal (Semua Kuartal):</span>
                                <span class="font-bold text-green-600">Rp {{ number_format($reportData['summary']['annual']['total_bonus_kuartal'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Bonus Akumulasi Tahunan:</span>
                                <span class="font-bold text-orange-600">Rp {{ number_format($reportData['summary']['annual']['bonus_akumulasi'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between border-t pt-2 mt-2">
                                <span class="font-semibold text-gray-700">Sisa Akumulasi:</span>
                                <span class="font-bold text-blue-600">Rp {{ number_format($reportData['summary']['annual']['sisa_akumulasi'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between bg-purple-100 p-2 rounded mt-2">
                                <span class="font-bold text-purple-800">TOTAL EXTRA BONUS TAHUNAN:</span>
                                <span class="font-bold text-purple-800 text-lg">Rp {{ number_format($reportData['summary']['annual']['total_extra_bonus'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Formula -->
                <div class="mt-4 text-xs text-gray-500 text-center border-t pt-3">
                    <strong>Formula:</strong> Sisa Akumulasi = Bonus Akumulasi Tahunan - Total Bonus Bulanan | 
                    Total Extra Bonus = Bonus Akumulasi Tahunan + Sisa Akumulasi
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>