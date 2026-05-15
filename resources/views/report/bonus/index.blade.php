<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Laporan Bonus') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-3 px-2">
        <div class="bg-white shadow rounded-lg p-6 max-w-1xl mx-auto">
            @php
                // Tentukan route berdasarkan role
                if (auth()->user()->isAdmin()) {
                    $routeIndex = route('admin.reports.bonus.index');
                    $routeExcel = route('admin.reports.bonus.export.excel');
                    $routePdf = route('admin.reports.bonus.export.pdf');
                    $routePrint = route('admin.reports.bonus.print');
                } elseif (auth()->user()->isSbu()) {
                    $routeIndex = route('sbu.reports.bonus.index');
                    $routeExcel = route('sbu.reports.bonus.export.excel');
                    $routePdf = route('sbu.reports.bonus.export.pdf');
                    $routePrint = route('sbu.reports.bonus.print');
                } elseif (auth()->user()->isPartner()) {
                    $routeIndex = route('partnership.reports.bonus.index');
                    $routeExcel = route('partnership.reports.bonus.export.excel');
                    $routePdf = route('partnership.reports.bonus.export.pdf');
                    $routePrint = route('partnership.reports.bonus.print');
                } else {
                    $routeIndex = '#';
                    $routeExcel = '#';
                    $routePdf = '#';
                    $routePrint = '#';
                }
            @endphp

            <!-- Filter Section -->
            <div class="mb-6">
                @include('report.bonus.partials.filter-form', [
                    'route' => $routeIndex,
                    'filters' => $filters,
                    'years' => $years,
                    'months' => $months
                ])
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-2 mb-4">
                <a href="{{ $routeExcel . '?' . http_build_query(request()->all()) }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Excel
                </a>
                <a href="{{ $routePdf . '?' . http_build_query(request()->all()) }}" 
                   class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    PDF
                </a>
                <a href="{{ $routePrint . '?' . http_build_query(request()->all()) }}" 
                   target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Print
                </a>
            </div>

            <!-- Summary Cards -->
            <div class="mb-6">
                @include('report.bonus.partials.summary-cards')
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 md:grid-cols-{{ auth()->user()->isAdmin() ? '3' : '1' }} gap-4 mb-6">
                <!-- Grafik GP & Bonus per Bulan -->
                <div class="{{ auth()->user()->isAdmin() ? 'md:col-span-2' : 'md:col-span-1' }} bg-gray-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold mb-4">
                        @if(auth()->user()->isPartner())
                            Grafik GP & Bonus Saya per Bulan
                        @elseif(auth()->user()->isSbu())
                            Grafik GP & Bonus Partner per Bulan
                        @else
                            Grafik GP & Bonus per Bulan
                        @endif
                    </h3>
                    <div class="relative h-80 w-full">
                        <canvas id="monthlyChart" class="absolute inset-0 w-full h-full"></canvas>
                    </div>
                </div>

                <!-- Chart Kedua -->
                @if(auth()->user()->isAdmin())
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-4">Top 5 Wilayah</h3>
                        <div class="relative h-80 w-full">
                            <canvas id="wilayahChart" class="absolute inset-0 w-full h-full"></canvas>
                        </div>
                    </div>
                @elseif(auth()->user()->isSbu())
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-4">Top 5 Partner</h3>
                        <div class="relative h-80 w-full">
                            <canvas id="partnerChart" class="absolute inset-0 w-full h-full"></canvas>
                        </div>
                    </div>
                @elseif(auth()->user()->isPartner())
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-4">Top 5 Produk</h3>
                        <div class="relative h-80 w-full">
                            <canvas id="productChart" class="absolute inset-0 w-full h-full"></canvas>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Table Report -->
            <div class="overflow-x-auto">
                @include('report.bonus.partials.table-report')
            </div>

        </div>
    </div>

    @include('report.bonus.partials.chart-scripts')
</x-app-layout>