{{-- resources/views/admin/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Admin Pusat') }}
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
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 flex items-center justify-center text-white text-sm font-bold">
                                {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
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
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div>
                            <p class="text-blue-100 text-sm">{{ $greeting }}</p>
                            <h1 class="text-2xl font-bold mt-1">{{ $userName }} 👋</h1>
                            <p class="text-blue-100 text-sm mt-2">Selamat datang di dashboard Admin Pusat</p>
                        </div>
                        <div class="hidden md:block">
                            <div class="bg-white/10 rounded-xl p-3 backdrop-blur-sm">
                                <div class="text-sm text-blue-100">Hari ini</div>
                                <div class="text-lg font-semibold">{{ $now->format('l, d F Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filter Section --}}
            <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <form method="GET" action="{{ route('admin.dashboard') }}" id="filterForm">
                    <div class="flex flex-wrap items-end gap-4">
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <svg class="inline w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                Filter SBU Koordinator
                            </label>
                            <select name="sbu_id" id="sbu_id" 
                                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                                <option value="">Semua SBU</option>
                                @foreach($sbuList ?? [] as $sbu)
                                    <option value="{{ $sbu->id }}" 
                                        {{ ($selectedSbuId ?? '') == $sbu->id ? 'selected' : '' }}>
                                        {{ $sbu->nama_sbu }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <svg class="inline w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Filter Partner
                            </label>
                            <select name="partner_id" id="partner_id" 
                                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                    {{ !$selectedSbuId ? 'disabled' : '' }}>
                                <option value="">Semua Partner di SBU</option>
                                @foreach($partnerList ?? [] as $partner)
                                    <option value="{{ $partner->id }}" 
                                        {{ ($selectedPartnerId ?? '') == $partner->id ? 'selected' : '' }}>
                                        {{ $partner->nama_perusahaan }} ({{ $partner->kode_partner }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <button type="submit" 
                                    class="px-5 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-sm font-medium rounded-lg hover:from-blue-700 hover:to-blue-800 transition shadow-sm hover:shadow-md flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Terapkan Filter
                            </button>
                        </div>
                        
                        @if(($selectedSbuId ?? false) || ($selectedPartnerId ?? false))
                        <div>
                            <a href="{{ route('admin.dashboard') }}" 
                               class="px-5 py-2 bg-gray-100 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-200 transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Reset
                            </a>
                        </div>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Info Filter Status --}}
            @if(($selectedPartnerId ?? false) || ($selectedSbuId ?? false))
            <div class="mb-6 bg-blue-50 rounded-xl p-3 border border-blue-100">
                <div class="text-sm text-blue-700">
                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    @if($selectedPartnerId)
                        @php $selectedPartner = ($partnerList ?? collect())->firstWhere('id', $selectedPartnerId); @endphp
                        Menampilkan data untuk partner: <span class="font-semibold">{{ $selectedPartner->nama_perusahaan ?? '' }}</span>
                    @elseif($selectedSbuId)
                        @php $selectedSbu = ($sbuList ?? collect())->firstWhere('id', $selectedSbuId); @endphp
                        Menampilkan data untuk SBU: <span class="font-semibold">{{ $selectedSbu->nama_sbu ?? '' }}</span>
                    @endif
                </div>
            </div>
            @endif

            {{-- Stats Cards Row 1 --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                  {{-- Card: Total Produk --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Produk</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalProduk ?? 0) }}</p>
                            <p class="text-xs text-gray-400 mt-1">Produk aktif (seluruh sistem)</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center group-hover:bg-purple-100 transition">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                {{-- Card: Total SBU --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Total SBU</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalSbu ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">SBU Koordinator aktif</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center group-hover:bg-indigo-100 transition">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
        </div>
    </div>
</div>
             {{-- Card: Total Partner --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Total Partner</p>
            <p class="text-2xl font-bold text-gray-800 mt-1" id="totalPartnerValue">{{ number_format($totalPartner ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">
                @if($selectedSbuId) Partner di SBU terpilih @else Semua partner @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="openPartnerModal()" 
                    class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-xs font-medium">
                Detail
            </button>
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>
{{-- Modal Detail Partner --}}
<div id="partnerModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-5xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">Daftar Partner</h3>
            <button onclick="closePartnerModal()" class="text-gray-400 hover:text-gray-600">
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
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Perusahaan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PIC</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SBU</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Wilayah</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($partnerDetails ?? [] as $index => $partner)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('partners.show', $partner->slug) }}" 
                               class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                                {{ $partner->kode_partner ?? '-' }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $partner->nama_perusahaan ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $partner->nama_pic ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $partner->nama_sbu ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $partner->wilayah_name ?? '-' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'aktif' => 'bg-green-100 text-green-800',
                                    'nonaktif' => 'bg-red-100 text-red-800',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                ];
                                $statusColor = $statusColors[strtolower($partner->status_partner ?? '')] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $statusColor }}">
                                {{ ucfirst($partner->status_partner ?? '-') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            Belum ada data partner
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="border-t pt-3 mt-3 flex gap-2 justify-end">
            <button onclick="closePartnerModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                Tutup
            </button>
            <a href="{{ route('partners.index') }}" class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-sm font-medium">
                Lihat Semua Partner
            </a>
        </div>
    </div>
</div>
             {{-- Card: Total Project Register --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Project Register</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1" id="totalProjectRegisterValue">{{ number_format($totalProjectRegister ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">Total seluruh project</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="openProjectRegisterModal()" 
                    class="px-3 py-1.5 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 transition text-xs font-medium">
                Detail
            </button>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>
{{-- Modal Detail Project Register --}}
<div id="projectRegisterModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-5xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">Detail Project Register</h3>
            <button onclick="closeProjectRegisterModal()" class="text-gray-400 hover:text-gray-600">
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
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ATL Kode Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estimasi Nilai</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Wilayah</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Send Status</th>
                    </tr>
                </thead>
              <tbody class="bg-white divide-y divide-gray-200">
    @forelse($projectRegisterDetails ?? [] as $index => $project)
    <tr class="hover:bg-gray-50 transition">
        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">{{ $index + 1 }}</td>
        <td class="px-4 py-3 whitespace-nowrap">
            <a href="{{ route('admin.projects.show', $project->slug) }}" 
               class="text-emerald-600 hover:text-emerald-800 hover:underline font-medium">
                {{ $project->atl_kode_proyek ?? '-' }}
            </a>
        </td>
        <td class="px-4 py-3 text-sm text-gray-800">{{ $project->nama_proyek ?? '-' }}</td>
        <td class="px-4 py-3 text-sm font-semibold text-gray-800">
            Rp {{ number_format($project->estimasi_nilai ?? 0, 0, ',', '.') }}
        </td>
        <td class="px-4 py-3 text-sm text-gray-600">{{ $project->wilayah_name ?? '-' }}</td>
        <td class="px-4 py-3 whitespace-nowrap">
            @php
                $sendStatus = $project->send_status ?? null;
                if ($sendStatus == 'S') {
                    $statusText = 'Terkirim';
                    $statusColor = 'bg-green-100 text-green-800';
                } elseif ($sendStatus == 'N') {
                    $statusText = 'Belum Terkirim';
                    $statusColor = 'bg-yellow-100 text-yellow-800';
                } else {
                    $statusText = '-';
                    $statusColor = 'bg-gray-100 text-gray-800';
                }
            @endphp
            <span class="px-2 py-1 text-xs rounded-full {{ $statusColor }}">
                {{ $statusText }}
            </span>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
            Belum ada data project register
        </td>
    </tr>
    @endforelse
</tbody>
            </table>
        </div>
        
        <div class="border-t pt-3 mt-3 flex gap-2 justify-end">
            <button onclick="closeProjectRegisterModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                Tutup
            </button>
            <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 transition text-sm font-medium">
                Lihat Semua Project
            </a>
        </div>
    </div>
</div>
 {{-- Card: Total Pipeline --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Total Pipeline</p>
            <p class="text-2xl font-bold text-rose-600 mt-1" id="totalPipelineValue">{{ number_format($totalPipeline ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">
                @if($selectedPartnerId) Pipeline partner terpilih
                @elseif($selectedSbuId) Pipeline di SBU terpilih
                @else Semua pipeline @endif
            </p>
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
            <h3 class="text-xl font-semibold text-gray-800">5 Last Pipeline</h3>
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
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SBU</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Partner</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estimate Value</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pipeline Stage</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pipeline PF</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pipelineDetails ?? [] as $index => $pipeline)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('admin.pipeline.show', $pipeline->slug) }}" 
                               class="text-rose-600 hover:text-rose-800 hover:underline font-medium">
                                {{ $pipeline->kode_proyek ?? '-' }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $pipeline->nama_proyek ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $pipeline->sbu_name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $pipeline->partner_name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm font-semibold text-gray-800">{{ number_format($pipeline->estimate_value ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @php
                                $stageColors = [
                                    'prospek' => 'bg-yellow-100 text-yellow-800',
                                    'negosiasi' => 'bg-blue-100 text-blue-800',
                                    'win' => 'bg-green-100 text-green-800',
                                    'lose' => 'bg-red-100 text-red-800',
                                ];
                                $stageName = $pipeline->pipeline_stage ?? '-';
                                $stageColor = $stageColors[strtolower($stageName)] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $stageColor }}">
                                {{ ucfirst($stageName) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $pipeline->pipeline_pf ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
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
            <a href="{{ route('admin.pipeline.index') }}" class="px-4 py-2 bg-rose-100 text-rose-700 rounded-lg hover:bg-rose-200 transition text-sm font-medium">
                Lihat Semua Pipeline
            </a>
        </div>
    </div>
</div>
    {{-- Card: Win / Lose Project --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Project Pipeline</p>
                <div class="flex items-center gap-3 mt-1">
                    <div>
                        <span  id="projectWinValue" class="text-2xl font-bold text-green-600">{{ number_format($projectWin ?? 0) }}</span>
                        <span id="projectLoseValue"  class="text-xs text-gray-400 ml-1">Win</span>
                    </div>
                    <div class="text-gray-300">/</div>
                    <div>
                        <span class="text-2xl font-bold text-red-600">{{ number_format($projectLose ?? 0) }}</span>
                        <span class="text-xs text-gray-400 ml-1">Lose</span>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-1">
                    @if($selectedPartnerId) Project partner terpilih
                    @elseif($selectedSbuId) Project di SBU terpilih
                    @else Semua project @endif
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center group-hover:bg-orange-100 transition">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"></path>
                </svg>
            </div>
        </div>
        {{-- Progress Bar --}}
        <div class="mt-3">
            <div class="flex justify-between text-xs text-gray-500 mb-1">
                <span>Win Rate</span>
                <span id="winRateValue">{{ $totalProjectPipeline > 0 ? round(($projectWin / $totalProjectPipeline) * 100) : 0 }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div id="winRateBar"  class="bg-green-500 rounded-full h-2" style="width: {{ $totalProjectPipeline > 0 ? ($projectWin / $totalProjectPipeline) * 100 : 0 }}%"></div>
            </div>
        </div>
    </div>

{{-- Card: Total Penawaran --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Total Penawaran</p>
            <p class="text-2xl font-bold text-cyan-600 mt-1" id="totalPenawaranValue">{{ number_format($totalPenawaran ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">
                @if($selectedPartnerId) Penawaran partner terpilih
                @elseif($selectedSbuId) Penawaran di SBU terpilih
                @else Semua penawaran @endif
            </p>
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
    <div class="relative top-20 mx-auto p-5 border w-full max-w-5xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">Detail Penawaran</h3>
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
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Penawaran</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Penawaran</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Penawaran</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($penawaranDetails ?? [] as $index => $penawaran)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('admin.penawaran.show', $penawaran->slug) }}" 
                               class="text-cyan-600 hover:text-cyan-800 hover:underline font-medium">
                                {{ $penawaran->no_penawaran ?? '-' }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $penawaran->no_proyek ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $penawaran->nama_proyek ?? '-' }}</td>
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
            <a href="{{ route('admin.penawaran.index') }}" class="px-4 py-2 bg-cyan-100 text-cyan-700 rounded-lg hover:bg-cyan-200 transition text-sm font-medium">
                Lihat Semua Penawaran
            </a>
        </div>
    </div>
</div>

              {{-- Card: Total Sales Order --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Total Sales Order</p>
            <p class="text-2xl font-bold text-gray-800 mt-1" id="totalSalesOrderValue">{{ number_format($totalSalesOrder ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">
                @if($selectedPartnerId) Transaksi partner terpilih
                @elseif($selectedSbuId) Transaksi di SBU terpilih
                @else Semua transaksi @endif
            </p>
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
            <h3 class="text-xl font-semibold text-gray-800">Detail Sales Order</h3>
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
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor SO</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal SO</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Proyek</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SBU</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Partner</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Penjualan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($salesOrderDetails ?? [] as $index => $so)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-600">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('admin.sales-orders.show', $so->slug) }}" 
                               class="text-green-600 hover:text-green-800 hover:underline font-medium">
                                {{ $so->nomor_so ?? '-' }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $so->tanggal_so ? \Carbon\Carbon::parse($so->tanggal_so)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $so->nama_proyek ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $so->no_proyek ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $so->sbu_name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <span class="px-2 py-1 text-xs rounded-full bg-green-50 text-green-700">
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
                        <td colspan="9" class="px-4 py-8 text-center text-gray-500">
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
            <a href="{{ route('admin.sales-orders.index') }}" class="px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition text-sm font-medium">
                Lihat Semua Sales Order
            </a>
        </div>
    </div>
</div>
  {{-- Card: Total Item Request --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Item Request</p>
            <p class="text-2xl font-bold text-orange-600 mt-1" id="totalItemRequestValue">{{ number_format($totalItemRequest ?? 0) }}</p>
            <p class="text-xs text-gray-400 mt-1">
                @if($selectedPartnerId) Request partner terpilih
                @elseif($selectedSbuId) Request di SBU terpilih
                @else Semua request @endif
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center group-hover:bg-orange-100 transition">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
        </div>
    </div>
</div>
              

               
            </div>

            {{-- Top 5 SBU Berdasarkan Penjualan --}}
<div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" >
    <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="font-semibold text-gray-800">🏆 Top 5 SBU</h3>
            <p class="text-xs text-gray-400 mt-0.5">Berdasarkan total penjualan (Sales Order Completed)</p>
        </div>
        <div class="flex gap-2">
            <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded">Tahun {{ date('Y') }}</span>
        </div>
    </div>
    <div class="divide-y divide-gray-100" id="topSbuContainer">
        @forelse($topSbu ?? [] as $index => $sbu)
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
                    <div class="font-medium text-gray-800">{{ $sbu->nama_sbu ?? '-' }}</div>
                </div>
            </div>
            <div class="text-right">
                <div class="font-bold text-indigo-600">
                    Rp {{ number_format($sbu->total_penjualan ?? 0, 0, ',', '.') }}
                </div>
                <div class="text-xs text-gray-400">Total Penjualan</div>
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-gray-500">
            Belum ada data penjualan dari SBU
        </div>
        @endforelse
    </div>
</div>

  {{-- Top 5 Partner --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-3">
        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="font-semibold text-gray-800">🏆 Top 5 Partner</h3>
                <p class="text-xs text-gray-400 mt-0.5">Berdasarkan total penjualan (Sales Order Completed)</p>
            </div>
            <div class="flex gap-2">
                <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded">Tahun {{ date('Y') }}</span>
            </div>
        </div>
        <div class="divide-y divide-gray-100" id="topPartnersContainer">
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
 {{-- Top 5 Customer --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-3">
        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="font-semibold text-gray-800">🏆 Top 5 Customer</h3>
                <p class="text-xs text-gray-400 mt-0.5">Berdasarkan total pembelian</p>
            </div>
            <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded">Tahun {{ date('Y') }}</span>
        </div>
        <div class="divide-y divide-gray-100" id="topCustomersContainer">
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
                                {{ $customer->nama_perusahaan ?? '-' }}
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
            <div class="p-8 text-center text-gray-500">Belum ada data</div>
            @endforelse
        </div>
    </div>
      {{-- Top 5 Produk Terlaris --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-3">
        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="font-semibold text-gray-800">🔥 Top 5 Produk</h3>
                <p class="text-xs text-gray-400 mt-0.5">Berdasarkan quantity terjual</p>
            </div>
            <span class="text-xs text-gray-400 bg-gray-50 px-2 py-1 rounded">Tahun {{ date('Y') }}</span>
        </div>
        <div class="divide-y divide-gray-100"  id="topProductsContainer">
            @forelse($topProducts ?? [] as $index => $product)
            <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center 
                        @if($index == 0) bg-yellow-100 text-yellow-700
                        @elseif($index == 1) bg-gray-100 text-gray-600
                        @elseif($index == 2) bg-amber-100 text-amber-700
                        @else bg-blue-100 text-blue-600
                        @endif">
                        <span class="text-sm font-bold">{{ $index + 1 }}</span>
                    </div>
                    <div>
                        <div class="font-medium text-gray-800 text-sm">{{ Str::limit($product->nama_produk ?? '-', 20) }}</div>
                        <div class="flex gap-2 mt-1">
                            <span class="text-xs text-gray-400">{{ $product->kode_produk ?? '-' }}</span>
                            <span class="text-xs text-gray-400">|</span>
                            <span class="text-xs text-gray-400">Satuan: {{ $product->satuan ?? '-' }}</span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-indigo-600 text-sm">
                        {{ number_format($product->total_qty_terjual ?? 0, 0, ',', '.') }} {{ $product->satuan ?? '' }}
                    </div>
                    <div class="text-xs text-gray-400">Terjual</div>
                    <div class="text-xs text-gray-500 mt-0.5">
                        Rp {{ number_format($product->total_nilai_penjualan ?? 0, 0, ',', '.') }}
                    </div>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500 text-sm">Belum ada data</div>
            @endforelse
        </div>
    </div>
</div>
</div>

        </div>
    </div>

    <style>
        /* Custom select styling */
        select:disabled {
            background-color: #f3f4f6;
            cursor: not-allowed;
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

    // Dependent dropdown untuk partner
    document.addEventListener('DOMContentLoaded', function() {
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
                                    @if($selectedPartnerId ?? false)
                                    if (partner.id == {{ $selectedPartnerId }}) {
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
            
            @if($selectedSbuId ?? false)
            sbuSelect.value = '{{ $selectedSbuId }}';
            sbuSelect.dispatchEvent(new Event('change'));
            @endif
        }
    });
    </script>
    <script>
// Update Dashboard via AJAX
function updateDashboard() {
    const sbuId = document.getElementById('sbu_id').value;
    const partnerId = document.getElementById('partner_id').value;
    
    fetch(`{{ route('admin.dashboard.data') }}?sbu_id=${sbuId}&partner_id=${partnerId}`, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cards
            document.getElementById('totalPartnerValue').textContent = data.totalPartner?.toLocaleString('id-ID') || '0';
            document.getElementById('totalSalesOrderValue').textContent = data.totalSalesOrder?.toLocaleString('id-ID') || '0';
            document.getElementById('totalPenawaranValue').textContent = data.totalPenawaran?.toLocaleString('id-ID') || '0';
            document.getElementById('totalPipelineValue').textContent = data.totalPipeline?.toLocaleString('id-ID') || '0';
            document.getElementById('totalProjectRegisterValue').textContent = data.totalProjectRegister?.toLocaleString('id-ID') || '0';
            document.getElementById('totalItemRequestValue').textContent = data.totalItemRequest?.toLocaleString('id-ID') || '0';
            
            // Update Win/Lose
            document.getElementById('projectWinValue').textContent = data.projectWin?.toLocaleString('id-ID') || '0';
            document.getElementById('projectLoseValue').textContent = data.projectLose?.toLocaleString('id-ID') || '0';
            
            const totalProject = (data.projectWin || 0) + (data.projectLose || 0);
            const winRate = totalProject > 0 ? (data.projectWin / totalProject) * 100 : 0;
            document.getElementById('winRateValue').textContent = Math.round(winRate) + '%';
            document.getElementById('winRateBar').style.width = winRate + '%';
            
            // Update Top 5
            renderTopSbu(data.topSbu);
            renderTopPartners(data.topPartners);
            renderTopCustomers(data.topCustomers);
            renderTopProducts(data.topProducts);
        }
    })
    .catch(error => console.error('Error:', error));
}

function renderTopSbu(sbuList) {
    const container = document.getElementById('topSbuContainer');
    if (!container) return;
    
    if (!sbuList || sbuList.length === 0) {
        container.innerHTML = '<div class="p-8 text-center text-gray-500">Belum ada data penjualan dari SBU</div>';
        return;
    }
    
    let html = '';
    sbuList.forEach((sbu, index) => {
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
                        <div class="font-medium text-gray-800">${sbu.nama_sbu || '-'}</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-indigo-600">
                        Rp ${(sbu.total_penjualan || 0).toLocaleString('id-ID')}
                    </div>
                    <div class="text-xs text-gray-400">Total Penjualan</div>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
}

function renderTopPartners(partners) {
    const container = document.getElementById('topPartnersContainer');
    if (!container) return;
    
    if (!partners || partners.length === 0) {
        container.innerHTML = '<div class="p-8 text-center text-gray-500">Belum ada data penjualan dari partner</div>';
        return;
    }
    
    let html = '';
    partners.forEach((partner, index) => {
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
                        <div class="font-medium text-gray-800">${partner.nama_perusahaan || '-'}</div>
                        <div class="flex gap-3 mt-1">
                            <span class="text-xs text-gray-400">${partner.kode_partner || '-'}</span>
                            <span class="text-xs text-gray-400">📍 ${partner.kabupaten_nama || '-'}</span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-indigo-600">
                        Rp ${(partner.total_penjualan || 0).toLocaleString('id-ID')}
                    </div>
                    <div class="text-xs text-gray-400">Total Penjualan</div>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
}

function renderTopCustomers(customers) {
    const container = document.getElementById('topCustomersContainer');
    if (!container) return;
    
    if (!customers || customers.length === 0) {
        container.innerHTML = '<div class="p-8 text-center text-gray-500">Belum ada data pembelian dari customer</div>';
        return;
    }
    
    let html = '';
    customers.forEach((customer, index) => {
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
                        <div class="font-medium text-gray-800">${customer.customer_name || '-'}</div>
                        <div class="flex flex-wrap gap-2 mt-1">
                            <span class="text-xs text-gray-400">${customer.company_name || '-'}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-purple-100 text-purple-700">${customer.customer_type || '-'}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-teal-100 text-teal-700">${customer.nama_perusahaan || '-'}</span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-indigo-600">
                        Rp ${(customer.total_pembelian || 0).toLocaleString('id-ID')}
                    </div>
                    <div class="text-xs text-gray-400">Total Pembelian</div>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
}

function renderTopProducts(products) {
    const container = document.getElementById('topProductsContainer');
    if (!container) return;
    
    if (!products || products.length === 0) {
        container.innerHTML = '<div class="p-6 text-center text-gray-500">Belum ada data</div>';
        return;
    }
    
    let html = '';
    products.forEach((product, index) => {
        html += `
            <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center 
                        ${index == 0 ? 'bg-yellow-100 text-yellow-700' : 
                          index == 1 ? 'bg-gray-100 text-gray-600' : 
                          index == 2 ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-600'}">
                        <span class="text-sm font-bold">${index + 1}</span>
                    </div>
                    <div>
                        <div class="font-medium text-gray-800 text-sm">${product.nama_produk || '-'}</div>
                        <div class="flex gap-2 mt-1">
                            <span class="text-xs text-gray-400">${product.kode_produk || '-'}</span>
                            <span class="text-xs text-gray-400">Satuan: ${product.satuan || '-'}</span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-indigo-600 text-sm">
                        ${(product.total_qty_terjual || 0).toLocaleString('id-ID')} ${product.satuan || ''}
                    </div>
                    <div class="text-xs text-gray-400">Terjual</div>
                    <div class="text-xs text-gray-500 mt-0.5">
                        Rp ${(product.total_nilai_penjualan || 0).toLocaleString('id-ID')}
                    </div>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
}

// Submit filter via AJAX
const filterForm = document.getElementById('filterForm');
if (filterForm) {
    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        updateDashboard();
    });
}
</script>
<script>
// Modal Partner
function openPartnerModal() {
    document.getElementById('partnerModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closePartnerModal() {
    document.getElementById('partnerModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Tutup modal dengan ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modalPartner = document.getElementById('partnerModal');
        if (modalPartner && !modalPartner.classList.contains('hidden')) {
            closePartnerModal();
        }
    }
});

// Tutup modal klik di luar area
document.getElementById('partnerModal')?.addEventListener('click', function(e) {
    if (e.target === this) closePartnerModal();
});
// Modal Project Register
function openProjectRegisterModal() {
    document.getElementById('projectRegisterModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeProjectRegisterModal() {
    document.getElementById('projectRegisterModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Tutup modal dengan ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modalProjectRegister = document.getElementById('projectRegisterModal');
        if (modalProjectRegister && !modalProjectRegister.classList.contains('hidden')) {
            closeProjectRegisterModal();
        }
    }
});

// Tutup modal klik di luar area
document.getElementById('projectRegisterModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeProjectRegisterModal();
});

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
        const modalPipeline = document.getElementById('pipelineModal');
        if (modalPipeline && !modalPipeline.classList.contains('hidden')) {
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
        const modalPenawaran = document.getElementById('penawaranModal');
        if (modalPenawaran && !modalPenawaran.classList.contains('hidden')) {
            closePenawaranModal();
        }
    }
});

// Tutup modal klik di luar area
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
        const modalSalesOrder = document.getElementById('salesOrderModal');
        if (modalSalesOrder && !modalSalesOrder.classList.contains('hidden')) {
            closeSalesOrderModal();
        }
    }
});

// Tutup modal klik di luar area
document.getElementById('salesOrderModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeSalesOrderModal();
});
</script>
</x-app-layout>