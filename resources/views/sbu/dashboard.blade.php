<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard SBU Koordinator') }}
            </h2>
            
            <div class="flex items-center gap-3">
                {{-- Date & Time --}}
                <div class="hidden md:flex items-center gap-2 text-sm text-gray-500 bg-gray-100 px-3 py-1.5 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span id="currentDateTime"></span>
                </div>
                
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white text-sm font-bold">
                                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                            </div>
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

    @php
    $now = \Carbon\Carbon::now('Asia/Jakarta');
    $hour = (int) $now->format('H');
    if ($hour >= 5 && $hour < 12) { $greeting = 'Selamat pagi'; $icon = '🌅';
    } elseif ($hour >= 12 && $hour < 15) { $greeting = 'Selamat siang'; $icon = '☀️';
    } elseif ($hour >= 15 && $hour < 18) { $greeting = 'Selamat sore'; $icon = '🌤️';
    } else { $greeting = 'Selamat malam'; $icon = '🌙'; }
    $userName = Auth::user()->name ?? 'User';
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Greeting --}}
            <div class="mb-6">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div>
                            <p class="text-indigo-100 text-sm">{{ $greeting }}</p>
                            <h1 class="text-2xl font-bold mt-1">{{ $userName }} 👋</h1>
                            <p class="text-indigo-100 text-sm mt-2">Selamat datang di dashboard SBU Koordinator</p>
                        </div>
                        <div class="hidden md:block">
                            <div class="bg-white/10 rounded-xl p-3 backdrop-blur-sm">
                                <div class="text-sm text-indigo-100">Hari ini</div>
                                <div class="text-lg font-semibold">{{ $now->format('l, d F Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filter Partner --}}
            <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <div class="flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-[250px]">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <svg class="inline w-4 h-4 mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                class="px-5 py-2 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white text-sm font-medium rounded-lg hover:from-indigo-700 hover:to-indigo-800 transition shadow-sm hover:shadow-md flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Terapkan Filter
                        </button>
                    </div>
                    @if($selectedPartnerId ?? false)
                    <div>
                        <a href="{{ route('sbu.dashboard') }}" 
                           class="px-5 py-2 bg-gray-100 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-200 transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Reset
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
                 {{-- Card 5: Total Pipeline --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Total Pipeline</p>
            <p class="text-2xl font-bold text-gray-800 mt-1" id="totalPipeline">{{ number_format($totalPipeline ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">Pipeline dari semua partner</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="openPipelineModal()" 
                    class="px-3 py-1.5 bg-rose-100 text-rose-700 rounded-lg hover:bg-rose-200 transition text-xs font-medium">
                Detail
            </button>
            <div class="w-12 h-12 rounded-xl bg-rose-50 flex items-center justify-center group-hover:bg-rose-100 transition">
                <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>
{{-- Modal Detail Pipeline --}}
<div id="pipelineModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-6xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">Detail Pipeline Partner</h3>
            <button onclick="closePipelineModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pipeline</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Partner</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estimate Value</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pipeline Stage</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pipeline PF</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pipelineDetails ?? [] as $pipeline)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('pipeline.show', $pipeline->slug) }}" 
                               class="text-rose-600 hover:text-rose-800 hover:underline font-medium">
                                {{ $pipeline->pipeline_code ?? '-' }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $pipeline->pipeline_name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $pipeline->partner_name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800">
                            Rp {{ number_format($pipeline->estimate_value ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @php
                                $stageColors = [
                                    'prospek' => 'bg-yellow-100 text-yellow-800',
                                    'negosiasi' => 'bg-blue-100 text-blue-800',
                                    'win' => 'bg-green-100 text-green-800',
                                    'lose' => 'bg-red-100 text-red-800',
                                ];
                                $stageName = $pipeline->pipeline_stage_name ?? '-';
                                $stageColor = $stageColors[strtolower($stageName)] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $stageColor }}">
                                {{ ucfirst($stageName) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $pipeline->pipeline_pf_name ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            Belum ada data pipeline
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="border-t pt-3 mt-3 flex gap-2 justify-end">
            <button onclick="closePipelineModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                Tutup
            </button>
            <a href="{{ route('pipeline.index') }}" class="px-4 py-2 bg-rose-100 text-rose-700 rounded-lg hover:bg-rose-200 transition text-sm font-medium">
                Lihat Semua Pipeline
            </a>
        </div>
    </div>
</div>

{{-- Card 7: Project Win / Lose --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Project Pipeline</p>
            <div class="flex items-center gap-3 mt-1">
                <div>
                    <span class="text-2xl font-bold text-green-600" id="projectWin">{{ number_format($projectWin ?? 0) }}</span>
                    <span class="text-xs text-gray-400 ml-1">Win</span>
                </div>
                <div class="text-gray-300">/</div>
                <div>
                    <span class="text-2xl font-bold text-red-600" id="projectLose">{{ number_format($projectLose ?? 0) }}</span>
                    <span class="text-xs text-gray-400 ml-1">Lose</span>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-1">Total project pipeline</p>
        </div>
        <div class="flex items-center ">
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center group-hover:bg-orange-100 transition">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"></path>
                </svg>
            </div>
        </div>
    </div>
    {{-- Progress Bar --}}
    <div class="mt-3">
        <div class="flex justify-between text-xs text-gray-500 mb-1">
            <span>Win Rate</span>
            <span id="winRate">{{ $totalProjectPipeline > 0 ? round(($projectWin / $totalProjectPipeline) * 100) : 0 }}%</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-green-500 rounded-full h-2" id="winRateBar" style="width: {{ $totalProjectPipeline > 0 ? ($projectWin / $totalProjectPipeline) * 100 : 0 }}%"></div>
        </div>
    </div>
</div>
{{-- Card 6: Total Penawaran --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Total Penawaran</p>
            <p class="text-2xl font-bold text-cyan-600 mt-1" id="totalPenawaran">{{ number_format($totalPenawaran ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">Penawaran dari partner</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="openPenawaranModal()" 
                    class="px-3 py-1.5 bg-cyan-100 text-cyan-700 rounded-lg hover:bg-cyan-200 transition text-xs font-medium">
                Detail
            </button>
            <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center group-hover:bg-cyan-100 transition">
                <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>
{{-- Modal Detail Penawaran --}}
<div id="penawaranModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-6xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">Detail Penawaran Partner</h3>
            <button onclick="closePenawaranModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Penawaran</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Partner</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Penawaran</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Penawaran</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($penawaranDetails ?? [] as $penawaran)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('penawaran.show', $penawaran->slug) }}" 
                               class="text-cyan-600 hover:text-cyan-800 hover:underline font-medium">
                                {{ $penawaran->no_penawaran ?? '-' }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $penawaran->no_proyek ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $penawaran->nama_proyek ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <span class="px-2 py-1 text-xs rounded-full bg-cyan-50 text-cyan-700">
                                {{ $penawaran->partner_name ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $penawaran->tanggal_penawaran ? \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800">
                            Rp {{ number_format($penawaran->harga_diskon ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            Belum ada data penawaran
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="border-t pt-3 mt-3 flex gap-2 justify-end">
            <button onclick="closePenawaranModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                Tutup
            </button>
            <a href="{{ route('penawaran.index') }}" class="px-4 py-2 bg-cyan-100 text-cyan-700 rounded-lg hover:bg-cyan-200 transition text-sm font-medium">
                Lihat Semua Penawaran
            </a>
        </div>
    </div>
</div>
     {{-- Card 2: Total Sales Order --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Total Sales Order</p>
            <p class="text-2xl font-bold text-gray-800 mt-1" id="totalSalesOrder">{{ number_format($totalSalesOrder ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">Transaksi completed</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="openSalesOrderModal()" 
                    class="px-3 py-1.5 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition text-xs font-medium">
                Detail
            </button>
            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center group-hover:bg-green-100 transition">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>
{{-- Modal Detail Sales Order --}}
<div id="salesOrderModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-6xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">5 Sales Order Terakhir</h3>
            <button onclick="closeSalesOrderModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor SO</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal SO</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Partner</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Setelah Diskon</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($salesOrderDetails ?? [] as $so)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 whitespace-nowrap">
                             <a href="{{ route('sbu.sales-orders.show', $so->slug) }}"
                               class="text-green-600 hover:text-green-800 hover:underline font-medium">
                                {{ $so->nomor_so ?? '-' }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $so->tanggal_so ? \Carbon\Carbon::parse($so->tanggal_so)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $so->nama_proyek ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $so->no_proyek ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <span class="px-2 py-1 text-xs text-green-700">
                                {{ $so->nama_perusahaan ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'completed' => 'bg-green-100 text-green-800',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];
                                $statusColor = $statusColors[strtolower($so->status ?? '')] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $statusColor }}">
                                {{ ucfirst($so->status ?? '-') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800">
                            Rp {{ number_format($so->total_setelah_diskon ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            Belum ada data sales order
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="border-t pt-3 mt-3 flex gap-2 justify-end">
            <button onclick="closeSalesOrderModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                Tutup
            </button>
            <a href="{{ route('sbu.sales-orders.index') }}" class="px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition text-sm font-medium">
                Lihat Semua Sales Order
            </a>
        </div>
    </div>
</div>

 {{-- Card 3: Item Request --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Item Request</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1" id="totalItemRequest">{{ number_format($totalItemRequest ?? 0) }}</p>
                            <p class="text-xs text-gray-400 mt-1">Dari partner</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center group-hover:bg-amber-100 transition">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Card 1: Total Partner --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Partner</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1" id="totalPartner">{{ number_format($totalPartner ?? 0) }}</p>
                            <p class="text-xs text-gray-400 mt-1">Partner di wilayah SBU</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center group-hover:bg-indigo-100 transition">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                {{-- Card 8: Total Partner Kecamatan --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Partner Kecamatan</p>
            <p class="text-2xl font-bold text-teal-600 mt-1" id="totalPartnerKecamatan">{{ number_format($totalPartnerKecamatan ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">Partner di bawah naungan</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="openPartnerKecamatanModal()" 
                    class="px-3 py-1.5 bg-teal-100 text-teal-700 rounded-lg hover:bg-teal-200 transition text-xs font-medium">
                Detail
            </button>
            <div class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center group-hover:bg-teal-100 transition">
                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>
{{-- Modal Detail Partner Kecamatan --}}
<div id="partnerKecamatanModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-5xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">Detail Partner Kecamatan</h3>
            <button onclick="closePartnerKecamatanModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Partner</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Partner Kecamatan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Upline</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PIC</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Telepon</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($partnerKecamatanDetails ?? [] as $index => $partner)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('sbu.partner-kecamatan.show', $partner->id) }}" 
                               class="text-teal-600 hover:text-teal-800 hover:underline font-medium">
                                {{ $partner->kode_partner ?? '-' }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $partner->nama_perusahaan ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <span class="px-2 py-1 text-xs text-indigo-700">
                                {{ $partner->kabupaten_name ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $partner->nama_pic ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $partner->alamat ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $partner->no_hp ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $partner->email ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            Belum ada data partner kecamatan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="border-t pt-3 mt-3 flex gap-2 justify-end">
            <button onclick="closePartnerKecamatanModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                Tutup
            </button>
            <a href="{{ route('sbu.partner-kecamatan.index') }}" class="px-4 py-2 bg-teal-100 text-teal-700 rounded-lg hover:bg-teal-200 transition text-sm font-medium">
                Lihat Semua Partner Kecamatan
            </a>
        </div>
    </div>
</div>


</div>
{{-- Top 5 Partner Berdasarkan Penjualan --}}
<div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="font-semibold text-gray-800">🏆 Top 5 Partner</h3>
            <p class="text-xs text-gray-400 mt-0.5">Berdasarkan total penjualan (Sales Order Completed)</p>
        </div>
        <div class="flex gap-2">
            <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded">Tahun {{ date('Y') }}</span>
        </div>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($topPartners ?? [] as $index => $partner)
        <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center 
                    @if($index == 0) bg-yellow-100 text-yellow-700
                    @elseif($index == 1) bg-gray-100 text-gray-600
                    @elseif($index == 2) bg-amber-100 text-amber-700
                    @else bg-blue-100 text-blue-600
                    @endif">
                    <span class="text-sm font-bold">{{ $index + 1 }}</span>
                </div>
                <div>
                    <div class="font-medium text-gray-800">{{ $partner->nama_perusahaan ?? '-' }}</div>
                    <div class="flex gap-3 mt-1">
                        <span class="text-xs text-gray-400">{{ $partner->kode_partner ?? '-' }}</span>
                        <span class="text-xs text-gray-400">|</span>
                        <span class="text-xs text-gray-400">
                            📍 {{ $partner->kabupaten_nama ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <div class="font-bold text-indigo-600">
                    Rp {{ number_format($partner->total_penjualan ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-xs text-gray-400">Total Penjualan</div>
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-gray-500">
            Belum ada data penjualan dari partner
        </div>
        @endforelse
    </div>
</div>
{{-- Top 5 Customer Berdasarkan Pembelian --}}
<div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" id="topCustomerContainer">
    <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="font-semibold text-gray-800">🏆 Top 5 Customer</h3>
            <p class="text-xs text-gray-400 mt-0.5">Berdasarkan total pembelian (Sales Order Completed)</p>
        </div>
        <div class="flex gap-2">
            <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded">Tahun {{ date('Y') }}</span>
        </div>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($topCustomers ?? [] as $index => $customer)
        <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center 
                    @if($index == 0) bg-yellow-100 text-yellow-700
                    @elseif($index == 1) bg-gray-100 text-gray-600
                    @elseif($index == 2) bg-amber-100 text-amber-700
                    @else bg-blue-100 text-blue-600
                    @endif">
                    <span class="text-sm font-bold">{{ $index + 1 }}</span>
                </div>
                <div>
                    <div class="font-medium text-gray-800">{{ $customer->customer_name ?? '-' }}</div>
                    <div class="flex flex-wrap gap-2 mt-1">
                        <span class="text-xs text-gray-400">{{ $customer->company_name ?? '-' }}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-purple-100 text-purple-700">
                            {{ $customer->customer_type ?? '-' }}
                        </span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-teal-100 text-teal-700">
                            Partner: {{ $customer->nama_perusahaan ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <div class="font-bold text-indigo-600">
                    Rp {{ number_format($customer->total_pembelian ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-xs text-gray-400">Total Pembelian</div>
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-gray-500">
            Belum ada data pembelian dari customer
        </div>
        @endforelse
    </div>
</div>
{{-- Top 5 Produk Terlaris --}}
<div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" id="topProductContainer">
    <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="font-semibold text-gray-800">🔥 Top 5 Produk Terlaris</h3>
            <p class="text-xs text-gray-400 mt-0.5">Berdasarkan quantity terjual (Sales Order Completed)</p>
        </div>
        <div class="flex gap-2">
            <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded">Tahun {{ date('Y') }}</span>
        </div>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($topProducts ?? [] as $index => $product)
        <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center 
                    @if($index == 0) bg-yellow-100 text-yellow-700
                    @elseif($index == 1) bg-gray-100 text-gray-600
                    @elseif($index == 2) bg-amber-100 text-amber-700
                    @else bg-blue-100 text-blue-600
                    @endif">
                    <span class="text-sm font-bold">{{ $index + 1 }}</span>
                </div>
                <div>
                    <div class="font-medium text-gray-800">{{ $product->nama_produk ?? '-' }}</div>
                    <div class="flex gap-3 mt-1">
                        <span class="text-xs text-gray-400">{{ $product->kode_produk ?? '-' }}</span>
                        <span class="text-xs text-gray-400">|</span>
                        <span class="text-xs text-gray-400">Satuan: {{ $product->satuan ?? '-' }}</span>
                    </div>
                </div>
            </div>
            <div class="text-right">
                <div class="font-bold text-indigo-600">
                    {{ number_format($product->total_qty_terjual ?? 0, 0, ',', '.') }} {{ $product->satuan ?? '' }}
                </div>
                <div class="text-xs text-gray-400">Total Terjual</div>
                <div class="text-xs text-gray-500 mt-1">
                    Rp {{ number_format($product->total_nilai_penjualan ?? 0, 0, ',', '.') }}
                </div>
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-gray-500">
            Belum ada data penjualan produk
        </div>
        @endforelse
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

    <script>
    // Update current date time
    function updateDateTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const dateTimeElement = document.getElementById('currentDateTime');
        if (dateTimeElement) {
            dateTimeElement.textContent = now.toLocaleDateString('id-ID', options);
        }
    }
    updateDateTime();

    // Searchable Dropdown
    (function() {
        const dropdown = document.getElementById('partnerFilterDropdown');
        if (!dropdown) return;
        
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

    // Update Dashboard via AJAX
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
            // ========== DATA YANG BERUBAH ==========
            // Total Pipeline
            if (document.getElementById('totalPipeline')) {
                document.getElementById('totalPipeline').textContent = data.totalPipeline?.toLocaleString('id-ID') || '0';
            }
            // Project Win/Lose
const projectWinElem = document.getElementById('projectWin');
const projectLoseElem = document.getElementById('projectLose');
if (projectWinElem && projectLoseElem) {
    projectWinElem.textContent = data.projectWin?.toLocaleString('id-ID') || '0';
    projectLoseElem.textContent = data.projectLose?.toLocaleString('id-ID') || '0';
}

// Update Win Rate
const totalProject = (data.projectWin || 0) + (data.projectLose || 0);
const winRate = totalProject > 0 ? (data.projectWin / totalProject) * 100 : 0;
const winRateElem = document.getElementById('winRate');
const winRateBar = document.getElementById('winRateBar');
if (winRateElem) winRateElem.textContent = Math.round(winRate) + '%';
if (winRateBar) winRateBar.style.width = winRate + '%';
            
            // Project Win/Lose
            if (document.getElementById('projectWin')) {
                document.getElementById('projectWin').textContent = data.projectWin?.toLocaleString('id-ID') || '0';
            }
            if (document.getElementById('projectLose')) {
                document.getElementById('projectLose').textContent = data.projectLose?.toLocaleString('id-ID') || '0';
            }
            
            // Total Penawaran
            if (document.getElementById('totalPenawaran')) {
                document.getElementById('totalPenawaran').textContent = data.totalPenawaran?.toLocaleString('id-ID') || '0';
            }
            
            // Total Sales Order
            if (document.getElementById('totalSalesOrder')) {
                document.getElementById('totalSalesOrder').textContent = data.totalSalesOrder?.toLocaleString('id-ID') || '0';
            }
            
            // Total Item Request
            if (document.getElementById('totalItemRequest')) {
                document.getElementById('totalItemRequest').textContent = data.totalItemRequest?.toLocaleString('id-ID') || '0';
            }
            
            // Total Partner Kecamatan
            if (document.getElementById('totalPartnerKecamatan')) {
                document.getElementById('totalPartnerKecamatan').textContent = data.totalPartnerKecamatan?.toLocaleString('id-ID') || '0';
            }
            
            // Top 5 Customer - render ulang
            if (data.topCustomers && document.getElementById('topCustomerContainer')) {
                renderTopCustomers(data.topCustomers);
            }
            
            // Top 5 Produk - render ulang
            if (data.topProducts && document.getElementById('topProductContainer')) {
                renderTopProducts(data.topProducts);
            }
            
            // ========== DATA YANG TIDAK BERUBAH ==========
            // Total Partner (tetap, tidak perlu update)
            // Top 5 Partner (tetap, tidak perlu update)
        }
    })
    .catch(error => console.error('Error:', error))
    .finally(() => loading.style.display = 'none');
}

// Function render Top Customers
function renderTopCustomers(customers) {
    const container = document.getElementById('topCustomerContainer');
    if (!container) return;
    
    if (!customers || customers.length === 0) {
        container.innerHTML = '<div class="divide-y divide-gray-100"><div class="p-8 text-center text-gray-500">Belum ada data pembelian dari customer</div></div>';
        return;
    }
    
    // Header
    let html = `<div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="font-semibold text-gray-800">🏆 Top 5 Customer</h3>
            <p class="text-xs text-gray-400 mt-0.5">Berdasarkan total pembelian (Sales Order Completed)</p>
        </div>
        <div class="flex gap-2">
            <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded">Tahun ${new Date().getFullYear()}</span>
        </div>
    </div>
    <div class="divide-y divide-gray-100">`;
    
    customers.forEach((customer, index) => {
        // Format Rupiah
        const totalPembelian = new Intl.NumberFormat('id-ID', { 
            style: 'currency', 
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(customer.total_pembelian || 0);
        
        html += `
            <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center 
                        ${index == 0 ? 'bg-yellow-100 text-yellow-700' : 
                          index == 1 ? 'bg-gray-100 text-gray-600' : 
                          index == 2 ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-600'}">
                        <span class="text-sm font-bold">${index + 1}</span>
                    </div>
                    <div>
                        <div class="font-medium text-gray-800">${escapeHtml(customer.customer_name || '-')}</div>
                        <div class="flex flex-wrap gap-2 mt-1">
                            <span class="text-xs text-gray-400">${escapeHtml(customer.company_name || '-')}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-purple-100 text-purple-700">
                                ${escapeHtml(customer.customer_type || '-')}
                            </span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-teal-100 text-teal-700">
                                Partner: ${escapeHtml(customer.nama_perusahaan || '-')}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-indigo-600">
                        ${totalPembelian}
                    </div>
                    <div class="text-xs text-gray-400">Total Pembelian</div>
                </div>
            </div>
        `;
    });
    
    html += `</div>`;
    container.innerHTML = html;
}
// Function render Top Products
function renderTopProducts(products) {
    const container = document.getElementById('topProductContainer');
    if (!container) return;
    
    if (!products || products.length === 0) {
        container.innerHTML = '<div class="divide-y divide-gray-100"><div class="p-8 text-center text-gray-500">Belum ada data penjualan produk</div></div>';
        return;
    }
    
    // Header
    let html = `<div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="font-semibold text-gray-800">🔥 Top 5 Produk Terlaris</h3>
            <p class="text-xs text-gray-400 mt-0.5">Berdasarkan quantity terjual (Sales Order Completed)</p>
        </div>
        <div class="flex gap-2">
            <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded">Tahun ${new Date().getFullYear()}</span>
        </div>
    </div>
    <div class="divide-y divide-gray-100">`;
    
    products.forEach((product, index) => {
        // Format Rupiah
        const totalNilai = new Intl.NumberFormat('id-ID', { 
            style: 'currency', 
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(product.total_nilai_penjualan || 0);
        
        // Format quantity dengan pemisah ribuan
        const totalQty = new Intl.NumberFormat('id-ID').format(product.total_qty_terjual || 0);
        
        html += `
            <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center 
                        ${index == 0 ? 'bg-yellow-100 text-yellow-700' : 
                          index == 1 ? 'bg-gray-100 text-gray-600' : 
                          index == 2 ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-600'}">
                        <span class="text-sm font-bold">${index + 1}</span>
                    </div>
                    <div>
                        <div class="font-medium text-gray-800">${escapeHtml(product.nama_produk || '-')}</div>
                        <div class="flex gap-3 mt-1">
                            <span class="text-xs text-gray-400">${escapeHtml(product.kode_produk || '-')}</span>
                            <span class="text-xs text-gray-400">|</span>
                            <span class="text-xs text-gray-400">Satuan: ${escapeHtml(product.satuan || '-')}</span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-indigo-600">
                        ${totalQty} ${escapeHtml(product.satuan || '')}
                    </div>
                    <div class="text-xs text-gray-400">Total Terjual</div>
                    <div class="text-xs text-gray-500 mt-1">
                        ${totalNilai}
                    </div>
                </div>
            </div>
        `;
    });
    
    html += `</div>`;
    container.innerHTML = html;
}

// Function escape HTML untuk keamanan
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
const applyBtn = document.getElementById('applyPartnerFilter');
if (applyBtn) {
    applyBtn.addEventListener('click', function() {
        const partnerId = document.getElementById('selectedPartnerId').value;
        console.log('Filter clicked, partnerId:', partnerId); // Debug
        updateDashboard(partnerId);
    });
}
    </script>
    <script>
    // Modal Pipeline
    function openPipelineModal() {
        document.getElementById('pipelineModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closePipelineModal() {
        document.getElementById('pipelineModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    // Tutup modal dengan ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('pipelineModal');
            if (modal && !modal.classList.contains('hidden')) {
                closePipelineModal();
            }
        }
    });
    
    // Tutup modal klik di luar area
    document.getElementById('pipelineModal')?.addEventListener('click', function(e) {
        if (e.target === this) closePipelineModal();
    });
     // Modal Penawaran
    function openPenawaranModal() {
        document.getElementById('penawaranModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closePenawaranModal() {
        document.getElementById('penawaranModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    // Tutup modal dengan ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modalPipeline = document.getElementById('pipelineModal');
            const modalPenawaran = document.getElementById('penawaranModal');
            if (modalPipeline && !modalPipeline.classList.contains('hidden')) {
                closePipelineModal();
            }
            if (modalPenawaran && !modalPenawaran.classList.contains('hidden')) {
                closePenawaranModal();
            }
        }
    });
    
    // Tutup modal pipeline klik di luar area
    document.getElementById('pipelineModal')?.addEventListener('click', function(e) {
        if (e.target === this) closePipelineModal();
    });
    
    // Tutup modal penawaran klik di luar area
    document.getElementById('penawaranModal')?.addEventListener('click', function(e) {
        if (e.target === this) closePenawaranModal();
    });
        // Modal Sales Order
    function openSalesOrderModal() {
        document.getElementById('salesOrderModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeSalesOrderModal() {
        document.getElementById('salesOrderModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    // Tutup modal dengan ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modalPipeline = document.getElementById('pipelineModal');
            const modalPenawaran = document.getElementById('penawaranModal');
            const modalSalesOrder = document.getElementById('salesOrderModal');
            
            if (modalPipeline && !modalPipeline.classList.contains('hidden')) {
                closePipelineModal();
            }
            if (modalPenawaran && !modalPenawaran.classList.contains('hidden')) {
                closePenawaranModal();
            }
            if (modalSalesOrder && !modalSalesOrder.classList.contains('hidden')) {
                closeSalesOrderModal();
            }
        }
    });
    
    // Tutup modal klik di luar area
    document.getElementById('pipelineModal')?.addEventListener('click', function(e) {
        if (e.target === this) closePipelineModal();
    });
    
    document.getElementById('penawaranModal')?.addEventListener('click', function(e) {
        if (e.target === this) closePenawaranModal();
    });
    
    document.getElementById('salesOrderModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeSalesOrderModal();
    });
      // Modal Partner Kecamatan
    function openPartnerKecamatanModal() {
        document.getElementById('partnerKecamatanModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closePartnerKecamatanModal() {
        document.getElementById('partnerKecamatanModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    
    // Tutup modal dengan ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('partnerKecamatanModal');
            if (modal && !modal.classList.contains('hidden')) {
                closePartnerKecamatanModal();
            }
        }
    });
</script>
</x-app-layout>