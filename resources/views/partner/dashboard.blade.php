<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 tracking-tight">Dashboard Partner</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Kelola dan pantau performa bisnis Anda</p>
                </div>
            </div>
            
            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 shadow-sm">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 flex items-center justify-center text-white text-sm font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </x-slot>

   @php
    $user = Auth::user();
    $userName = $user->name ?? 'Partner';
    
    // Ambil kode wilayah dari partner (5 digit pertama)
    $kodeWilayah = null;
    if ($user->hasRole('partner') && $user->partner) {
        $kodeWilayah = substr($user->partner->kode_partner ?? '', 0, 5);
    }
    
    // Tentukan zona waktu berdasarkan kode wilayah
    // Kode wilayah Indonesia: 2 digit pertama = provinsi
    $provinsiCode = $kodeWilayah ? substr($kodeWilayah, 0, 2) : null;
    
    // Mapping provinsi ke zona waktu
    $timezone = 'Asia/Jakarta'; // Default WIB
    
    // WIB (UTC+7): Sumatera, Jawa, Kalimantan Barat, Kalimantan Tengah
    $wibCodes = ['11', '12', '13', '14', '15', '16', '17', '18', '19', // Sumatera
                 '31', '32', '33', '34', '35', '36', // Jawa
                 '61', '62']; // Kalbar, Kalteng
    
    // WITA (UTC+8): Kalimantan Timur, Kalimantan Utara, Sulawesi, Bali, NTB, NTT
    $witaCodes = ['64', '65', // Kaltim, Kaltara
                  '71', '72', '73', '74', '75', '76', // Sulawesi
                  '51', '52', '53']; // Bali, NTB, NTT
    
    // WIT (UTC+9): Maluku, Papua
    $witCodes = ['81', '82', // Maluku
                 '91', '92', '93', '94', '95']; // Papua
    
    if (in_array($provinsiCode, $wibCodes)) {
        $timezone = 'Asia/Jakarta';
        $zonaLabel = 'WIB';
        $zonaIcon = '🕖';
    } elseif (in_array($provinsiCode, $witaCodes)) {
        $timezone = 'Asia/Makassar';
        $zonaLabel = 'WITA';
        $zonaIcon = '🕗';
    } elseif (in_array($provinsiCode, $witCodes)) {
        $timezone = 'Asia/Jayapura';
        $zonaLabel = 'WIT';
        $zonaIcon = '🕘';
    } else {
        $timezone = 'Asia/Jakarta'; // Default
        $zonaLabel = 'WIB';
        $zonaIcon = '🕖';
    }
    
    // Gunakan waktu berdasarkan zona wilayah partner
    $now = \Carbon\Carbon::now($timezone);
    $hour = (int) $now->format('H');
    
    // Tentukan salam berdasarkan jam di zona waktu partner
    if ($hour >= 5 && $hour < 12) {
        $greeting = 'Selamat pagi';
        $greetingIcon = '🌅';
        $bgGradient = 'from-amber-500 to-orange-500';
    } elseif ($hour >= 12 && $hour < 15) {
        $greeting = 'Selamat siang';
        $greetingIcon = '☀️';
        $bgGradient = 'from-yellow-500 to-orange-500';
    } elseif ($hour >= 15 && $hour < 18) {
        $greeting = 'Selamat sore';
        $greetingIcon = '🌤️';
        $bgGradient = 'from-orange-500 to-red-500';
    } else {
        $greeting = 'Selamat malam';
        $greetingIcon = '🌙';
        $bgGradient = 'from-indigo-600 to-purple-600';
    }
@endphp
    <div class="py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            
            {{-- Welcome Banner --}}
            <div class="mb-8 bg-gradient-to-r {{ $bgGradient }} rounded-2xl shadow-lg overflow-hidden">
                <div class="px-8 py-8 text-white">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-3xl">{{ $greetingIcon }}</span>
                                <span class="text-sm font-medium bg-white/20 px-3 py-1 rounded-full">{{ $now->format('l, d F Y') }}</span>
                            </div>
                            <h1 class="text-3xl font-bold mb-2">{{ $greeting }}, {{ $userName }}! 👋</h1>
                            <p class="text-white/80 text-sm">Selamat datang kembali! Berikut ringkasan performa bisnis Anda hari ini.</p>
                        </div>
                        <div class="bg-white/10 rounded-xl px-4 py-3 backdrop-blur-sm">
                            <div class="text-lg font-semibold">{{ $now->format('H:i:s') }} {{ $zonaLabel }} {{ $zonaIcon }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6 mb-8">
                {{-- Card Total Penjualan --}}
                <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-800">Rp {{ number_format($totalPenjualan ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-sm text-gray-500">Total Penjualan</div>
                    <div class="mt-2 flex items-center gap-1">
                        @if(($growthPercent ?? 0) > 0)
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                            </svg>
                            <span class="text-xs text-green-600 font-medium">+{{ number_format($growthPercent ?? 0, 1) }}%</span>
                            <span class="text-xs text-gray-400">dari periode sebelumnya</span>
                        @elseif(($growthPercent ?? 0) < 0)
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"/>
                            </svg>
                            <span class="text-xs text-red-600 font-medium">{{ number_format($growthPercent ?? 0, 1) }}%</span>
                            <span class="text-xs text-gray-400">dari periode sebelumnya</span>
                        @endif
                    </div>
                </div>

                {{-- Card Transaksi --}}
                <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center group-hover:bg-green-100 transition">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-800">{{ number_format($totalTransaksi ?? 0) }}</span>
                    </div>
                    <div class="text-sm text-gray-500">Total Transaksi</div>
                    <div class="mt-2 text-xs text-gray-400">Seluruh transaksi yang tercatat</div>
                </div>
            </div>

            {{-- Charts Section --}}
            <div class="grid lg:grid-cols-3 gap-6 mb-8">
                {{-- Grafik Penjualan --}}
                <div class="lg:col-span-3 bg-white rounded-2xl shadow-md border border-gray-100 p-6">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Grafik Penjualan</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Tren penjualan dari waktu ke waktu</p>
                        </div>
                        <div class="flex gap-2">
                            <select id="timeFilter" class="border border-gray-200 rounded-xl px-3 py-2 text-xs font-medium bg-white text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="30hari">📅 30 Hari Terakhir</option>
                                <option value="bulanan">📊 Bulanan</option>
                                <option value="tahunan">📈 Tahunan</option>
                            </select>
                        </div>
                    </div>
                    <canvas id="salesChart" height="200"></canvas>
                </div>
            </div>

           <!-- {{-- BAR CHARTS: Perbandingan Penjualan, Bonus, Extra Bonus dalam Satu Card --}}
<div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 mb-8">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <div>
            <h3 class="text-lg font-semibold text-gray-800">Perbandingan Performa</h3>
            <p class="text-xs text-gray-400 mt-0.5">Penjualan vs Bonus vs Extra Bonus (6 bulan terakhir)</p>
        </div>
    </div>
    <canvas id="comparisonBarChart" height="300"></canvas>
</div> -->
       {{-- Top 5 Produk Terlaris --}}
<div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 mb-8">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
        </div>
        <div>
            <h3 class="text-lg font-semibold text-gray-800">Top 5 Produk Terlaris</h3>
            <p class="text-xs text-gray-400 mt-0.5">Berdasarkan quantity terbanyak (Status SO: Completed)</p>
        </div>
    </div>
    
    @if(count($topProductsLabels) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Bar Chart --}}
            <div>
                <canvas id="topProductsChart" height="250"></canvas>
            </div>
            
            {{-- Table List --}}
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50 rounded-xl">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Produk</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Terjual</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Satuan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($topProductsLabels as $index => $label)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-gray-600">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-800">
                                {{ $label }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-semibold text-blue-600">
                                {{ number_format($topProductsData[$index] ?? 0) }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-left text-sm text-gray-600">
                                {{ $topProductsUnit[$index] ?? 'Unit' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="text-center py-12 text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
            <p>Belum ada data produk terjual</p>
        </div>
    @endif
</div> 
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        try {
            // Data dari controller untuk line chart penjualan
            const dates30Hari = {!! json_encode($dates ?? []) !!};
            const data30Hari = {!! json_encode($salesData ?? []) !!};
            const monthlyLabels = {!! json_encode($monthlyLabels ?? []) !!};
            const monthlyData = {!! json_encode($monthlyData ?? []) !!};
            const yearlyLabels = {!! json_encode($yearlyLabels ?? []) !!};
            const yearlyData = {!! json_encode($yearlyData ?? []) !!};

            // Data untuk bar charts (6 bulan terakhir)
            const barLabels = {!! json_encode($barLabels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']) !!};
            const penjualanData = {!! json_encode($penjualanBarData ?? [0, 0, 0, 0, 0, 0]) !!};
            const bonusData = {!! json_encode($bonusBarData ?? [0, 0, 0, 0, 0, 0]) !!};
            const extraBonusData = {!! json_encode($extraBonusBarData ?? [0, 0, 0, 0, 0, 0]) !!};

            // ========== LINE CHART (Penjualan) ==========
            const salesChartCanvas = document.getElementById('salesChart');
            if (salesChartCanvas) {
                const ctx = salesChartCanvas.getContext('2d');
                const defaultLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                const defaultData = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
                
                const salesChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: (dates30Hari && dates30Hari.length) ? dates30Hari : defaultLabels,
                        datasets: [{
                            label: 'Penjualan',
                            data: (data30Hari && data30Hari.length) ? data30Hari : defaultData,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                },
                                grid: { color: '#e2e8f0' }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });

                // Filter untuk line chart
                const timeFilter = document.getElementById('timeFilter');
                if (timeFilter) {
                    timeFilter.addEventListener('change', function() {
                        const value = this.value;
                        if (value === 'bulanan' && monthlyLabels && monthlyLabels.length) {
                            salesChart.data.labels = monthlyLabels;
                            salesChart.data.datasets[0].data = monthlyData;
                        } else if (value === 'tahunan' && yearlyLabels && yearlyLabels.length) {
                            salesChart.data.labels = yearlyLabels;
                            salesChart.data.datasets[0].data = yearlyData;
                        } else {
                            salesChart.data.labels = (dates30Hari && dates30Hari.length) ? dates30Hari : defaultLabels;
                            salesChart.data.datasets[0].data = (data30Hari && data30Hari.length) ? data30Hari : defaultData;
                        }
                        salesChart.update();
                    });
                }
            }

            // ========== BAR CHART PERBANDINGAN (Grouped Bar Chart) ==========
            const comparisonChartElement = document.getElementById('comparisonBarChart');
            if (comparisonChartElement && barLabels && barLabels.length) {
                const comparisonCtx = comparisonChartElement.getContext('2d');
                new Chart(comparisonCtx, {
                    type: 'bar',
                    data: {
                        labels: barLabels,
                        datasets: [
                            {
                                label: 'Penjualan (Setelah Diskon)',
                                data: penjualanData,
                                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                                borderColor: '#3b82f6',
                                borderWidth: 1,
                                borderRadius: 6,
                                barPercentage: 0.7,
                                categoryPercentage: 0.8
                            },
                            {
                                label: 'Bonus',
                                data: bonusData,
                                backgroundColor: 'rgba(34, 197, 94, 0.8)',
                                borderColor: '#22c55e',
                                borderWidth: 1,
                                borderRadius: 6,
                                barPercentage: 0.7,
                                categoryPercentage: 0.8
                            },
                            {
                                label: 'Extra Bonus',
                                data: extraBonusData,
                                backgroundColor: 'rgba(168, 85, 247, 0.8)',
                                borderColor: '#a855f7',
                                borderWidth: 1,
                                borderRadius: 6,
                                barPercentage: 0.7,
                                categoryPercentage: 0.8
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 10,
                                    font: {
                                        size: 11
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let label = context.dataset.label || '';
                                        let value = context.parsed.y;
                                        return label + ': Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Nominal (Rp)',
                                    font: {
                                        size: 11
                                    }
                                },
                                ticks: {
                                    callback: function(value) {
                                        if (value >= 1000000000) {
                                            return 'Rp ' + (value / 1000000000).toFixed(1) + 'M';
                                        } else if (value >= 1000000) {
                                            return 'Rp ' + (value / 1000000).toFixed(1) + 'JT';
                                        } else if (value >= 1000) {
                                            return 'Rp ' + (value / 1000).toFixed(0) + 'RB';
                                        }
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                },
                                grid: { color: '#e2e8f0' }
                            },
                            x: { 
                                grid: { display: false },
                                title: {
                                    display: true,
                                    text: 'Bulan',
                                    font: {
                                        size: 11
                                    }
                                }
                            }
                        }
                    }
                });
            }
        } catch (error) {
            console.error('Error loading charts:', error);
        }
    });

   // ========== TOP 5 PRODUK CHART (Horizontal Bar Chart) ==========
const topProductsElement = document.getElementById('topProductsChart');
if (topProductsElement) {
    const topProductsLabels = {!! json_encode($topProductsLabels ?? []) !!};
    const topProductsData = {!! json_encode($topProductsData ?? []) !!};
    const topProductsUnit = {!! json_encode($topProductsUnit ?? []) !!};
    
    if (topProductsLabels.length > 0) {
        const topProductsCtx = topProductsElement.getContext('2d');
        new Chart(topProductsCtx, {
            type: 'bar',
            data: {
                labels: topProductsLabels,
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: topProductsData,
                    backgroundColor: 'rgba(249, 115, 22, 0.8)',
                    borderColor: '#f97316',
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.7,
                    categoryPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: { size: 11 }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const index = context.dataIndex;
                                const unit = topProductsUnit[index] || 'Unit';
                                return context.dataset.label + ': ' + context.parsed.x.toLocaleString('id-ID') + ' ' + unit;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Terjual',
                            font: { size: 11 }
                        },
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('id-ID');
                            }
                        },
                        grid: { color: '#e2e8f0' }
                    },
                    y: {
                        grid: { display: false },
                        title: {
                            display: true,
                            text: 'Nama Produk',
                            font: { size: 11 }
                        }
                    }
                }
            }
        });
    }
}
</script>
</x-app-layout>