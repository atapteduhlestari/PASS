<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard SBU Koordinator') }}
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
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </x-slot>

    <style>
/* Searchable Dropdown untuk Filter Partner */
.searchable-dropdown {
    position: relative;
    width: 100%;
}

.searchable-dropdown-input {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    background-color: white;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.2s;
}

.searchable-dropdown-input:hover { border-color: #cbd5e1; }
.searchable-dropdown-input.active { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1); }
.selected-value { color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.dropdown-arrow { color: #94a3b8; transition: transform 0.2s; }
.searchable-dropdown-input.active .dropdown-arrow { transform: rotate(180deg); }
.searchable-dropdown-menu {
    position: absolute;
    top: calc(100% + 5px);
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    z-index: 9999;
    display: none;
    max-height: 350px;
    overflow: hidden;
}
.searchable-dropdown-menu.open { display: block; }
.dropdown-search { padding: 10px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
.dropdown-search input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13px;
    outline: none;
}
.dropdown-search input:focus { border-color: #6366f1; box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.1); }
.dropdown-options { max-height: 260px; overflow-y: auto; }
.dropdown-option {
    padding: 10px 14px;
    cursor: pointer;
    font-size: 13px;
    color: #334155;
    transition: all 0.15s;
    border-bottom: 1px solid #f1f5f9;
}
.dropdown-option:hover { background-color: #f1f5f9; }
.dropdown-option.selected { background-color: #eef2ff; color: #4f46e5; font-weight: 500; }
.dropdown-option.hidden { display: none; }
.no-results { padding: 20px; text-align: center; color: #94a3b8; font-size: 13px; }

/* Loading Overlay */
#chartLoading {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 99999;
}
.loading-spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #e2e8f0;
    border-top-color: #6366f1;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
.loading-content {
    background: white;
    padding: 20px 30px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 20px 35px -10px rgba(0,0,0,0.2);
}
</style>

    @php
    $now = \Carbon\Carbon::now('Asia/Jakarta');
    $hour = (int) $now->format('H');
    if ($hour >= 5 && $hour < 12) { $greeting = 'Selamat pagi'; $icon = '🌅';
    } elseif ($hour >= 12 && $hour < 15) { $greeting = 'Selamat siang'; $icon = '☀️';
    } elseif ($hour >= 15 && $hour < 18) { $greeting = 'Selamat sore'; $icon = '🌤️';
    } else { $greeting = 'Selamat malam'; $icon = '🌙'; }
    $userName = Auth::user()->name ?? 'User';
    $selectedPartner = null;
    if(isset($selectedPartnerId) && isset($partners)) {
        $selectedPartner = $partners->firstWhere('id', $selectedPartnerId);
    }
    @endphp

    <div class="py-15">
        <div class="bg-white shadow rounded-lg p-6 max-w-6xl mx-auto">
            <div class="mb-6 text-gray-900 text-lg">{{ $greeting }}, {{ $userName }} 👋</div>

            {{-- SEARCHABLE DROPDOWN FILTER PARTNER --}}
            <div class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                <div class="flex items-end gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Filter Berdasarkan Partner
                        </label>
                        <div class="searchable-dropdown" id="partnerFilterDropdown">
                            <div class="searchable-dropdown-input" id="filterDropdownInput">
                                <span class="selected-value" id="filterSelectedLabel">
                                    @if($selectedPartnerId ?? false)
                                        {{ $selectedPartner->nama_perusahaan ?? '' }} ({{ $selectedPartner->kode_partner ?? '' }})
                                    @else
                                        Semua Partner
                                    @endif
                                </span>
                                <svg class="dropdown-arrow w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                            <div class="searchable-dropdown-menu" id="filterDropdownMenu">
                                <div class="dropdown-search">
                                    <input type="text" id="filterSearchInput" placeholder="Cari partner..." autocomplete="off">
                                </div>
                                <div class="dropdown-options" id="filterDropdownOptions">
                                    <div class="dropdown-option {{ empty($selectedPartnerId) ? 'selected' : '' }}" data-value="" data-label="Semua Partner">
                                        📊 Semua Partner
                                    </div>
                                    @foreach($partners ?? [] as $partner)
                                        <div class="dropdown-option {{ ($selectedPartnerId ?? '') == $partner->id ? 'selected' : '' }}" 
                                             data-value="{{ $partner->id }}" 
                                             data-label="{{ $partner->nama_perusahaan }} ({{ $partner->kode_partner }})">
                                            🏢 {{ $partner->nama_perusahaan }} 
                                            <span class="text-gray-400 text-xs">({{ $partner->kode_partner }})</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="selectedPartnerId" value="{{ $selectedPartnerId ?? '' }}">
                    </div>
                    <div>
                        <button type="button" id="applyPartnerFilter" 
                                class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Terapkan Filter
                        </button>
                    </div>
                    @if($selectedPartnerId ?? false)
                    <div>
                        <a href="{{ route('sbu.dashboard') }}" 
                           class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-300 transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Reset
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Info Card Utama --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-indigo-50 shadow rounded-lg p-4 border-l-4 border-indigo-500">
                    <div class="text-sm text-indigo-600 font-semibold">Total Partner</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1" id="totalPartner">{{ number_format($totalPartner ?? 0) }}</div>
                    <div class="text-xs text-gray-500 mt-1">Partner di wilayah SBU</div>
                </div>
                <div class="bg-green-50 shadow rounded-lg p-4 border-l-4 border-green-500">
                    <div class="text-sm text-green-600 font-semibold">Total Sales Order</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1" id="totalSalesOrder">{{ number_format($totalSalesOrder ?? 0) }}</div>
                    <div class="text-xs text-gray-500 mt-1">Transaksi completed</div>
                </div>
                <div class="bg-amber-50 shadow rounded-lg p-4 border-l-4 border-amber-500">
                    <div class="text-sm text-amber-600 font-semibold">Item Request</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1" id="totalItemRequest">{{ number_format($totalItemRequest ?? 0) }}</div>
                    <div class="text-xs text-gray-500 mt-1">Dari partner</div>
                </div>
                <div class="bg-purple-50 shadow rounded-lg p-4 border-l-4 border-purple-500">
                    <div class="text-sm text-purple-600 font-semibold">Total Pendapatan (Rp)</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1" id="totalPendapatan">{{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</div>
                    <div class="text-xs text-gray-500 mt-1">Tahun {{ date('Y') }}</div>
                </div>
            </div>

            {{-- Statistik Tambahan --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div class="bg-white shadow rounded-lg p-4 border border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="text-sm text-gray-500">Partner Aktif</div>
                            <div class="text-xl font-bold text-gray-800 mt-1" id="partnerAktif">{{ number_format($totalPartner ?? 0) }}</div>
                        </div>
                        <div class="h-12 w-12 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white shadow rounded-lg p-4 border border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="text-sm text-gray-500">Rata-rata per Transaksi</div>
                            <div class="text-xl font-bold text-gray-800 mt-1" id="rataRataTransaksi">
                                Rp {{ number_format(($totalSalesOrder ?? 0) > 0 ? ($totalPendapatan ?? 0) / ($totalSalesOrder ?? 1) : 0, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Grafik Penjualan --}}
            <div class="mb-6">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-md font-semibold text-gray-800">Grafik Penjualan</h2>
                    <select id="timeFilter" class="border border-gray-300 rounded px-2 py-1 text-xs">
                        <option value="30hari">30 Hari Terakhir</option>
                        <option value="bulanan">Bulanan</option>
                        <option value="tahunan">Tahunan</option>
                    </select>
                </div>
                <canvas id="salesChart" height="80"></canvas>
            </div>

            {{-- Card Perbandingan Performa --}}
            <div class="bg-white shadow rounded-lg border border-gray-200 mb-8 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Perbandingan Performa</h3>
                            <p class="text-xs text-gray-500 mt-1">Penjualan vs Bonus vs Ekstra Bonus (Tahun {{ date('Y') }})</p>
                        </div>
                        <div class="flex gap-3">
                            <div class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-indigo-500"></span><span class="text-xs text-gray-600">Penjualan</span></div>
                            <div class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-500"></span><span class="text-xs text-gray-600">Bonus</span></div>
                            <div class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-amber-500"></span><span class="text-xs text-gray-600">Ekstra Bonus</span></div>
                        </div>
                    </div>
                </div>
                <div class="p-5">
                    <canvas id="comparisonChart" height="300"></canvas>
                </div>
                <div class="grid grid-cols-3 divide-x divide-gray-200 border-t border-gray-200 bg-gray-50">
                    <div class="p-4 text-center">
                        <div class="text-xs text-gray-400 uppercase tracking-wide">Total Penjualan</div>
                        <div class="text-xl font-bold text-indigo-600 mt-1" id="totalPenjualan">
                            Rp {{ number_format(array_sum($salesData ?? []), 0, ',', '.') }}
                        </div>
                        <div class="text-xs text-gray-500 mt-1" id="rataPenjualan">
                            Rata-rata: Rp {{ number_format((array_sum($salesData ?? []) / max(1, count($salesData ?? []))), 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="p-4 text-center">
                        <div class="text-xs text-gray-400 uppercase tracking-wide">Total Bonus</div>
                        <div class="text-xl font-bold text-green-600 mt-1" id="totalBonus">
                            Rp {{ number_format(array_sum($bonusData ?? []), 0, ',', '.') }}
                        </div>
                        <div class="text-xs text-gray-500 mt-1" id="rataBonus">
                            Rata-rata: Rp {{ number_format((array_sum($bonusData ?? []) / max(1, count($bonusData ?? []))), 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="p-4 text-center">
                        <div class="text-xs text-gray-400 uppercase tracking-wide">Total Ekstra Bonus</div>
                        <div class="text-xl font-bold text-amber-600 mt-1" id="totalEkstraBonus">
                            Rp {{ number_format(array_sum($ekstraBonusData ?? []), 0, ',', '.') }}
                        </div>
                        <div class="text-xs text-gray-500 mt-1" id="rataEkstraBonus">
                            Rata-rata: Rp {{ number_format((array_sum($ekstraBonusData ?? []) / max(1, count($ekstraBonusData ?? []))), 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Aktivitas Terbaru --}}
            <div>
                <h2 class="text-md font-semibold text-gray-800 mb-3">Aktivitas Terbaru</h2>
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
                        <tbody class="bg-white divide-y divide-gray-200" id="activitiesTableBody">
                            @forelse($recentActivities ?? [] as $activity)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $activity->tanggal_so ? \Carbon\Carbon::parse($activity->tanggal_so)->format('d/m/Y') : '-' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $activity->nomor_so ?? '-' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $activity->partner_name ?? '-' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">Rp {{ number_format($activity->total ?? 0, 0, ',', '.') }}</td>
                                <td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">{{ $activity->status ?? '-' }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-4 py-4 text-sm text-gray-500 text-center">Belum ada aktivitas terbaru</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Loading Overlay --}}
    <div id="chartLoading">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <span class="text-gray-700 font-medium">Memuat data dashboard...</span>
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
    // ============ SEARCHABLE DROPDOWN ============
    (function() {
        const dropdown = document.getElementById('partnerFilterDropdown');
        const dropdownInput = document.getElementById('filterDropdownInput');
        const dropdownMenu = document.getElementById('filterDropdownMenu');
        const searchInput = document.getElementById('filterSearchInput');
        const dropdownOptions = document.getElementById('filterDropdownOptions');
        const selectedLabel = document.getElementById('filterSelectedLabel');
        const hiddenPartnerId = document.getElementById('selectedPartnerId');

        function selectOption(option) {
            dropdownOptions.querySelectorAll('.dropdown-option').forEach(opt => opt.classList.remove('selected'));
            option.classList.add('selected');
            const value = option.getAttribute('data-value');
            const label = option.getAttribute('data-label') || option.textContent;
            selectedLabel.textContent = label;
            hiddenPartnerId.value = value;
            dropdownMenu.classList.remove('open');
            dropdownInput.classList.remove('active');
            searchInput.value = '';
            dropdownOptions.querySelectorAll('.dropdown-option').forEach(opt => opt.classList.remove('hidden'));
            const noResultsMsg = dropdownOptions.querySelector('.no-results');
            if (noResultsMsg) noResultsMsg.style.display = 'none';
        }

        dropdownInput.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('open');
            dropdownInput.classList.toggle('active');
            if (dropdownMenu.classList.contains('open')) searchInput.focus();
        });

        searchInput.addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase().trim();
            const options = dropdownOptions.querySelectorAll('.dropdown-option');
            let hasVisible = false;
            options.forEach(opt => {
                const label = opt.textContent.toLowerCase();
                if (label.includes(term)) {
                    opt.classList.remove('hidden');
                    hasVisible = true;
                } else {
                    opt.classList.add('hidden');
                }
            });
            let noResultsMsg = dropdownOptions.querySelector('.no-results');
            if (!hasVisible) {
                if (!noResultsMsg) {
                    noResultsMsg = document.createElement('div');
                    noResultsMsg.className = 'no-results';
                    noResultsMsg.innerHTML = '🔍 Tidak ada partner yang ditemukan';
                    dropdownOptions.appendChild(noResultsMsg);
                }
                noResultsMsg.style.display = 'block';
            } else if (noResultsMsg) {
                noResultsMsg.style.display = 'none';
            }
        });

        dropdownOptions.addEventListener('click', function(e) {
            const option = e.target.closest('.dropdown-option');
            if (option) { e.stopPropagation(); selectOption(option); }
        });

        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target)) {
                dropdownMenu.classList.remove('open');
                dropdownInput.classList.remove('active');
            }
        });
    })();

    // ============ DATA DARI CONTROLLER ============
    // Data untuk line chart
    const dates30Hari = @json($dates ?? []);
    const data30Hari = @json($salesData ?? []);
    const monthlyLabels = @json($monthlyLabels ?? []);
    const monthlyData = @json($monthlyData ?? []);
    const yearlyLabels = @json($yearlyLabels ?? []);
    const yearlyData = @json($yearlyData ?? []);
    
    // Data untuk bar chart perbandingan
    const months = @json($months ?? []);
    const salesData = @json($salesData ?? []);
    const bonusData = @json($bonusData ?? []);
    const ekstraBonusData = @json($ekstraBonusData ?? []);
    
    const defaultMonthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
    const default30DayLabels = Array.from({length: 30}, (_, i) => (i+1).toString());
    const default30DayData = Array(30).fill(0);

    // Line Chart
    const ctx = document.getElementById('salesChart');
    let salesChart = null;
    if (ctx) {
        let initialLabels = dates30Hari.length ? dates30Hari : default30DayLabels;
        let initialData = data30Hari.length ? data30Hari : default30DayData;
        salesChart = new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: { labels: initialLabels, datasets: [{ label: 'Penjualan', data: initialData, borderColor: 'rgb(139, 92, 246)', backgroundColor: 'rgba(139, 92, 246, 0.1)', tension: 0.3, fill: true }] },
            options: {
                responsive: true,
                plugins: { tooltip: { callbacks: { label: (ctx) => 'Penjualan: Rp ' + ctx.parsed.y.toLocaleString('id-ID') } } },
                scales: { y: { beginAtZero: true, ticks: { callback: (v) => v >= 1e9 ? 'Rp ' + (v/1e9).toFixed(1) + 'M' : v >= 1e6 ? 'Rp ' + (v/1e6).toFixed(1) + 'Jt' : 'Rp ' + v.toLocaleString('id-ID') } } }
            }
        });
        
        const timeFilter = document.getElementById('timeFilter');
        if (timeFilter) {
            timeFilter.addEventListener('change', function() {
                const value = this.value;
                if (value === 'bulanan') {
                    salesChart.data.labels = monthlyLabels.length ? monthlyLabels : defaultMonthlyLabels;
                    salesChart.data.datasets[0].data = monthlyData.length ? monthlyData : Array(12).fill(0);
                } else if (value === 'tahunan') {
                    const currentYear = new Date().getFullYear();
                    const defaultYearlyLabels = [currentYear-4, currentYear-3, currentYear-2, currentYear-1, currentYear];
                    salesChart.data.labels = yearlyLabels.length ? yearlyLabels : defaultYearlyLabels;
                    salesChart.data.datasets[0].data = yearlyData.length ? yearlyData : Array(5).fill(0);
                } else {
                    salesChart.data.labels = dates30Hari.length ? dates30Hari : default30DayLabels;
                    salesChart.data.datasets[0].data = data30Hari.length ? data30Hari : default30DayData;
                }
                salesChart.update();
            });
        }
    }

    // Bar Chart Perbandingan
    const comparisonCanvas = document.getElementById('comparisonChart');
    let comparisonChart = null;
    if (comparisonCanvas) {
        comparisonChart = new Chart(comparisonCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    { label: 'Penjualan', data: salesData, backgroundColor: 'rgba(99, 102, 241, 0.7)', borderColor: 'rgb(99, 102, 241)', borderWidth: 1, borderRadius: 6, barPercentage: 0.7, categoryPercentage: 0.8 },
                    { label: 'Bonus', data: bonusData, backgroundColor: 'rgba(34, 197, 94, 0.7)', borderColor: 'rgb(34, 197, 94)', borderWidth: 1, borderRadius: 6, barPercentage: 0.7, categoryPercentage: 0.8 },
                    { label: 'Ekstra Bonus', data: ekstraBonusData, backgroundColor: 'rgba(245, 158, 11, 0.7)', borderColor: 'rgb(245, 158, 11)', borderWidth: 1, borderRadius: 6, barPercentage: 0.7, categoryPercentage: 0.8 }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: true, interaction: { mode: 'index', intersect: false },
                plugins: {
                    tooltip: { callbacks: { label: (ctx) => { let v = ctx.raw; return ctx.dataset.label + ': ' + (v >= 1e9 ? 'Rp ' + (v/1e9).toFixed(2) + ' Miliar' : v >= 1e6 ? 'Rp ' + (v/1e6).toFixed(2) + ' Juta' : 'Rp ' + v.toLocaleString('id-ID')); } } },
                    legend: { position: 'top', labels: { boxWidth: 12, font: { size: 11 } } }
                },
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Nominal (Rp)', font: { size: 11 } }, ticks: { callback: (v) => v >= 1e9 ? 'Rp ' + (v/1e9).toFixed(1) + 'M' : v >= 1e6 ? 'Rp ' + (v/1e6).toFixed(1) + 'Jt' : 'Rp ' + v.toLocaleString('id-ID') } },
                    x: { title: { display: true, text: 'Bulan', font: { size: 11 } } }
                }
            }
        });
    }

    // ============ UPDATE DASHBOARD VIA AJAX ============
    function updateDashboard(partnerId) {
        const loading = document.getElementById('chartLoading');
        loading.style.display = 'flex';
        
        fetch(`{{ route('sbu.dashboard.data') }}?partner_id=${partnerId}`, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cards
                document.getElementById('totalSalesOrder').textContent = data.totalSalesOrder.toLocaleString('id-ID');
                document.getElementById('totalPendapatan').innerHTML = 'Rp ' + data.totalPendapatan.toLocaleString('id-ID');
                document.getElementById('rataRataTransaksi').innerHTML = 'Rp ' + ((data.totalPendapatan / (data.totalSalesOrder || 1)).toLocaleString('id-ID'));
                
                // Update footer perbandingan
                document.getElementById('totalPenjualan').innerHTML = 'Rp ' + data.totalPenjualan.toLocaleString('id-ID');
                document.getElementById('totalBonus').innerHTML = 'Rp ' + data.totalBonus.toLocaleString('id-ID');
                document.getElementById('totalEkstraBonus').innerHTML = 'Rp ' + data.totalEkstraBonus.toLocaleString('id-ID');
                document.getElementById('rataPenjualan').innerHTML = 'Rata-rata: Rp ' + (data.rataPenjualan.toLocaleString('id-ID'));
                document.getElementById('rataBonus').innerHTML = 'Rata-rata: Rp ' + (data.rataBonus.toLocaleString('id-ID'));
                document.getElementById('rataEkstraBonus').innerHTML = 'Rata-rata: Rp ' + (data.rataEkstraBonus.toLocaleString('id-ID'));
                
                // Update line chart (30 hari)
                if (salesChart && data.dates30Hari && data.data30Hari) {
                    salesChart.data.labels = data.dates30Hari;
                    salesChart.data.datasets[0].data = data.data30Hari;
                    salesChart.update();
                }
                
                // Update comparison chart
                if (comparisonChart && data.months && data.salesData && data.bonusData && data.ekstraBonusData) {
                    comparisonChart.data.labels = data.months;
                    comparisonChart.data.datasets[0].data = data.salesData;
                    comparisonChart.data.datasets[1].data = data.bonusData;
                    comparisonChart.data.datasets[2].data = data.ekstraBonusData;
                    comparisonChart.update();
                }
                
                // Update activities table
                const tbody = document.getElementById('activitiesTableBody');
                if (tbody && data.recentActivities) {
                    tbody.innerHTML = '';
                    data.recentActivities.forEach(activity => {
                        tbody.innerHTML += `
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">${activity.tanggal_so || '-'}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">${activity.nomor_so || '-'}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">${activity.partner_name || '-'}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">Rp ${(activity.total || 0).toLocaleString('id-ID')}</td>
                                <td class="px-4 py-2"><span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">${activity.status || '-'}</span></td>
                            </tr>
                        `;
                    });
                    if (data.recentActivities.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-4 text-sm text-gray-500 text-center">Belum ada aktivitas terbaru</td></tr>';
                    }
                }
            }
        })
        .catch(error => console.error('Error:', error))
        .finally(() => loading.style.display = 'none');
    }

    // Event listener tombol filter
    document.getElementById('applyPartnerFilter').addEventListener('click', function() {
        const partnerId = document.getElementById('selectedPartnerId').value;
        updateDashboard(partnerId);
    });
    </script>
</x-app-layout>