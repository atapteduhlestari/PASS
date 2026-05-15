{{-- resources/views/admin/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Admin Pusat') }}
            </h2>
            
            <div class="flex items-center"> 
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </x-slot>

    @php
    // Set timezone ke WIB (Asia/Jakarta)
    $now = \Carbon\Carbon::now('Asia/Jakarta');
    $hour = (int) $now->format('H');

    
    if ($hour >= 5 && $hour < 12) {
        $greeting = 'Selamat pagi';
        $icon = '🌅';
    } elseif ($hour >= 12 && $hour < 15) {
        $greeting = 'Selamat siang';
        $icon = '☀️';
    } elseif ($hour >= 15 && $hour < 18) {
        $greeting = 'Selamat sore';
        $icon = '🌤️';
    } else {
        $greeting = 'Selamat malam';
        $icon = '🌙';
    }
        $userName = Auth::user()->name ?? 'User';
    @endphp

    <div class="py-15">
        <div class="bg-white shadow rounded-lg p-6 max-w-6xl mx-auto">
            {{-- Pesan Login --}}
            <div class="mb-6 text-gray-900 text-lg">
                {{ $greeting }}, {{ $userName }} 👋
            </div>

            {{-- FILTER SECTION --}}
            <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                <form method="GET" action="{{ route('admin.dashboard') }}" id="filterForm">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        {{-- Filter SBU --}}
                        <div>
                            <label for="sbu_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Filter SBU Koordinator
                            </label>
                            <select name="sbu_id" id="sbu_id" 
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="">Semua SBU</option>
                                @foreach($sbuList as $sbu)
                                    <option value="{{ $sbu->id }}" 
                                        {{ ($selectedSbuId ?? '') == $sbu->id ? 'selected' : '' }}>
                                        {{ $sbu->nama_sbu }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter Partner (dependent on SBU) --}}
                        <div>
                            <label for="partner_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Filter Partner
                            </label>
                            <select name="partner_id" id="partner_id" 
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    {{ !$selectedSbuId ? 'disabled' : '' }}>
                                <option value="">Semua Partner di SBU</option>
                                @foreach($partnerList as $partner)
                                    <option value="{{ $partner->id }}" 
                                        {{ ($selectedPartnerId ?? '') == $partner->id ? 'selected' : '' }}>
                                        {{ $partner->nama_perusahaan }} ({{ $partner->kode_partner }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex gap-2">
                            <button type="submit" 
                                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Terapkan Filter
                            </button>
                            @if($selectedSbuId || $selectedPartnerId)
                                <a href="{{ route('admin.dashboard') }}" 
                                   class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            {{-- Info Cards dengan judul dinamis --}}
            <div class="mb-2 text-sm text-gray-600">
                @if($selectedPartnerId)
                    @php $selectedPartner = $partnerList->firstWhere('id', $selectedPartnerId); @endphp
                    Menampilkan data untuk partner: <span class="font-semibold">{{ $selectedPartner->nama_perusahaan ?? '' }}</span>
                @elseif($selectedSbuId)
                    @php $selectedSbu = $sbuList->firstWhere('id', $selectedSbuId); @endphp
                    Menampilkan data untuk SBU: <span class="font-semibold">{{ $selectedSbu->nama_sbu ?? '' }}</span>
                @else
                    Menampilkan data seluruh sistem
                @endif
            </div>

            {{-- Info Card Utama --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-blue-50 shadow rounded-lg p-4 border-l-4 border-blue-500">
                    <div class="text-sm text-blue-600 font-semibold">Total Partner</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">
                        {{ number_format($totalPartner ?? 0) }}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        @if($selectedSbuId) Partner di SBU terpilih @else Semua partner @endif
                    </div>
                </div>
                
                <div class="bg-green-50 shadow rounded-lg p-4 border-l-4 border-green-500">
                    <div class="text-sm text-green-600 font-semibold">Total Sales Order</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">
                        {{ number_format($totalSalesOrder ?? 0) }}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        @if($selectedPartnerId) Transaksi partner terpilih
                        @elseif($selectedSbuId) Transaksi di SBU terpilih
                        @else Semua transaksi @endif
                    </div>
                </div>
                
                <div class="bg-purple-50 shadow rounded-lg p-4 border-l-4 border-purple-500">
                    <div class="text-sm text-purple-600 font-semibold">Total Produk</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">
                        {{ number_format($totalProduk ?? 0) }}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">Produk aktif (seluruh sistem)</div>
                </div>
                
                <div class="bg-amber-50 shadow rounded-lg p-4 border-l-4 border-amber-500">
                    <div class="text-sm text-amber-600 font-semibold">Total Pendapatan (Rp)</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">
                        {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        Tahun {{ date('Y') }} @if($selectedPartnerId) (partner terpilih) 
                        @elseif($selectedSbuId) (SBU terpilih) @endif
                    </div>
                </div>
            </div>

            {{-- Baris kedua: Statistik Tambahan --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-white shadow rounded-lg p-4 border border-gray-200">
                    <div class="text-sm text-gray-500">Total SBU</div>
                    <div class="text-xl font-bold text-gray-800 mt-1">
                        {{ number_format($totalSbu ?? 0) }}
                    </div>
                </div>
                
                <div class="bg-white shadow rounded-lg p-4 border border-gray-200">
                    <div class="text-sm text-gray-500">Total Kategori</div>
                    <div class="text-xl font-bold text-gray-800 mt-1">
                        {{ number_format($totalKategori ?? 0) }}
                    </div>
                </div>
                
                <div class="bg-white shadow rounded-lg p-4 border border-gray-200">
                    <div class="text-sm text-gray-500">Total Unit</div>
                    <div class="text-xl font-bold text-gray-800 mt-1">
                        {{ number_format($totalUnit ?? 0) }}
                    </div>
                </div>
            </div>

            {{-- Grafik Penjualan --}}
            <div class="mb-6">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-md font-semibold text-gray-800">
                        Grafik Penjualan 
                        @if($selectedPartnerId)
                            - {{ $selectedPartner->nama_perusahaan ?? '' }}
                        @elseif($selectedSbuId)
                            - {{ $selectedSbu->nama_sbu ?? '' }}
                        @else
                            Seluruh Partner
                        @endif
                    </h2>
                    <select id="timeFilter" class="border border-gray-300 rounded px-2 py-1 text-xs">
                        <option value="30hari">30 Hari Terakhir</option>
                        <option value="bulanan">Bulanan</option>
                        <option value="tahunan">Tahunan</option>
                    </select>
                </div>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            {{-- Aktivitas Terbaru --}}
            <div>
                <h2 class="text-md font-semibold text-gray-800 mb-3">
                    Aktivitas Terbaru
                    @if($selectedPartnerId)
                        - {{ $selectedPartner->nama_perusahaan ?? '' }}
                    @elseif($selectedSbuId)
                        - {{ $selectedSbu->nama_sbu ?? '' }}
                    @endif
                </h2>
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Sales Order</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pemesan</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentActivities ?? [] as $activity)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">
                                    {{ $activity->tanggal_so ? \Carbon\Carbon::parse($activity->tanggal_so)->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $activity->nomor_so ?? '-' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $activity->pemesan ?? '-' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">Rp {{ number_format($activity->total ?? 0, 0, ',', '.') }}</td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        @if($activity->status == 'selesai') bg-green-100 text-green-800
                                        @elseif($activity->status == 'proses') bg-yellow-100 text-yellow-800
                                        @elseif($activity->status == 'down_payment') bg-blue-100 text-blue-800
                                        @elseif($activity->status == 'full_payment') bg-purple-100 text-purple-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ str_replace('_', ' ', $activity->status ?? '-') }}
                                    </span>
                                </td>
                            </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-sm text-gray-500 text-center">
                                        @if($selectedPartnerId || $selectedSbuId)
                                            Tidak ada transaksi untuk filter yang dipilih
                                        @else
                                            Belum ada aktivitas terbaru
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Script untuk dependent dropdown dan chart --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data dari controller - LANGSUNG dari controller
    const dates30Hari = @json($dates);
    const data30Hari = @json($salesData);
    const monthlyLabels = @json($monthlyLabels);
    const monthlyData = @json($monthlyData);
    const yearlyLabels = @json($yearlyLabels);
    const yearlyData = @json($yearlyData);

    // Cek apakah canvas ada
    const canvas = document.getElementById('salesChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    // Buat chart - LANGSUNG gunakan data dari controller (sudah pasti 30 item, meskipun 0 semua)
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates30Hari,
            datasets: [{
                label: 'Penjualan',
                data: data30Hari,
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 2,
                tension: 0.1,
                fill: true,
                pointRadius: 2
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
                            if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + ' Jt';
                            if (value >= 1000) return 'Rp ' + (value / 1000).toFixed(0) + ' Rb';
                            return 'Rp ' + value;
                        },
                        maxTicksLimit: 6
                    }
                },
                x: {
                    ticks: { maxTicksLimit: 8 }
                }
            }
        }
    });

    // Filter change handler - LANGSUNG gunakan data dari controller
    const timeFilter = document.getElementById('timeFilter');
    if (timeFilter) {
        timeFilter.addEventListener('change', function() {
            const value = this.value;
            
            if (value === 'bulanan') {
                salesChart.data.labels = monthlyLabels;
                salesChart.data.datasets[0].data = monthlyData;
            } else if (value === 'tahunan') {
                salesChart.data.labels = yearlyLabels;
                salesChart.data.datasets[0].data = yearlyData;
            } else {
                salesChart.data.labels = dates30Hari;
                salesChart.data.datasets[0].data = data30Hari;
            }
            salesChart.update();
        });
    }

    // Dependent dropdown untuk partner
    const sbuSelect = document.getElementById('sbu_id');
    const partnerSelect = document.getElementById('partner_id');
    
    if (sbuSelect && partnerSelect) {
        sbuSelect.addEventListener('change', function() {
            const sbuId = this.value;
            
            partnerSelect.innerHTML = '<option value="">Memuat data...</option>';
            partnerSelect.disabled = !sbuId;
            
            if (sbuId) {
                fetch(`/admin/get-partners-by-sbu/${sbuId}`)
                    .then(response => response.json())
                    .then(data => {
                        partnerSelect.innerHTML = '<option value="">Semua Partner di SBU</option>';
                        
                        if (data.length > 0) {
                            data.forEach(partner => {
                                const option = document.createElement('option');
                                option.value = partner.id;
                                option.textContent = partner.nama_perusahaan + ' (' + partner.kode_partner + ')';
                                @if($selectedPartnerId)
                                if (partner.id == {{ $selectedPartnerId ?? 'null' }}) {
                                    option.selected = true;
                                }
                                @endif
                                partnerSelect.appendChild(option);
                            });
                        } else {
                            partnerSelect.innerHTML += '<option value="" disabled>Tidak ada partner</option>';
                        }
                        
                        partnerSelect.disabled = false;
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        partnerSelect.innerHTML = '<option value="">Error memuat data</option>';
                        partnerSelect.disabled = true;
                    });
            } else {
                partnerSelect.innerHTML = '<option value="">Pilih SBU terlebih dahulu</option>';
                partnerSelect.disabled = true;
            }
        });
        
        @if($selectedSbuId)
        sbuSelect.value = '{{ $selectedSbuId }}';
        sbuSelect.dispatchEvent(new Event('change'));
        @endif
    }
});
</script>
</x-app-layout>