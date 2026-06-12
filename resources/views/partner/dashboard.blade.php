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
    $provinsiCode = $kodeWilayah ? substr($kodeWilayah, 0, 2) : null;
    
    // Mapping provinsi ke zona waktu
    $timezone = 'Asia/Jakarta'; // Default WIB
    
    $wibCodes = ['11', '12', '13', '14', '15', '16', '17', '18', '19', '31', '32', '33', '34', '35', '36', '61', '62'];
    $witaCodes = ['64', '65', '71', '72', '73', '74', '75', '76', '51', '52', '53'];
    $witCodes = ['81', '82', '91', '92', '93', '94', '95'];
    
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
        $timezone = 'Asia/Jakarta';
        $zonaLabel = 'WIB';
        $zonaIcon = '🕖';
    }
    
    $now = \Carbon\Carbon::now($timezone);
    $hour = (int) $now->format('H');
    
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

            {{-- Stats Cards - 6 Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                {{-- Card 1: Total Pipeline --}}
<div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 group">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center group-hover:bg-indigo-100 transition">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <span class="text-3xl font-bold text-gray-800">{{ number_format($totalPipeline ?? 0) }}</span>
                <div class="text-sm text-gray-500">Total Pipeline</div>
            </div>
        </div>
         <button type="button" onclick="openPipelineModal()" class="px-3 py-1.5 bg-cyan-100 text-cyan-700 rounded-lg hover:bg-cyan-200 transition text-sm font-medium">
            Detail
        </button>
    </div>
    <!-- <div class="mt-2 text-xs text-gray-400">Seluruh pipeline yang aktif</div> -->
        
</div>

{{-- Modal Detail Pipeline --}}
<div id="pipelineModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">5 Proyek Terakhir</h3>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Proyek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Proyek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pipeline Stage</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pipeline PF</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pipelineDetails ?? [] as $pipeline)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $pipeline->pipeline_code ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $pipeline->pipeline_name ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($pipeline->estimate_value ?? 0, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $stageColors = [
                                    'prospek' => 'bg-yellow-100 text-yellow-800',
                                    'negosiasi' => 'bg-blue-100 text-blue-800',
                                    'win' => 'bg-green-100 text-green-800',
                                    'lose' => 'bg-red-100 text-red-800',
                                ];
                                $stageColor = $stageColors[strtolower($pipeline->pipeline_stage ?? '')] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $stageColor }}">
                                {{ ucfirst($pipeline->pipeline_stage_name ?? '-') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $pipeline->pipeline_pf_name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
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
            <button class="px-4 py-2 bg-blue-200 text-blue-800 rounded-lg hover:bg-blue-300 transition">
                
        <a href="{{ route('pipeline.index') }}" class="text-xs text-black flex items-center gap-1">
            Lihat Semua Proyek
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>

            </button>
        </div>
    </div>
</div>

                {{-- Card 2: Proyek Menang vs Kalah --}}
                <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex gap-2">
                            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center group-hover:bg-green-100 transition">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center group-hover:bg-red-100 transition">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xl font-bold text-green-600">{{ number_format($proyekMenang ?? 0) }}</div>
                            <div class="text-xl font-bold text-red-600">{{ number_format($proyekKalah ?? 0) }}</div>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">Proyek Menang / Kalah</div>
                    <div class="mt-2 flex items-center gap-2">
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            @php
                                $totalProyek = ($proyekMenang ?? 0) + ($proyekKalah ?? 0);
                                $winPercent = $totalProyek > 0 ? ($proyekMenang / $totalProyek) * 100 : 0;
                            @endphp
                            <div class="bg-green-500 rounded-full h-2" style="width: {{ $winPercent }}%"></div>
                        </div>
                        <span class="text-xs text-gray-500">{{ round($winPercent) }}% Win Rate</span>
                    </div>
                </div>

{{-- Card 3: Total Partner Kecamatan --}}
<div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 group">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-teal-50 flex items-center justify-center group-hover:bg-teal-100 transition">
                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <span class="text-3xl font-bold text-gray-800">{{ number_format($totalPartnerKecamatan ?? 0) }}</span>
                <div class="text-sm text-gray-500">Total Partner Kecamatan</div>
            </div>
        </div>
        <button type="button" onclick="openPartnerKecamatanModal()" class="px-3 py-1.5 bg-teal-100 text-teal-700 rounded-lg hover:bg-teal-200 transition text-sm font-medium">
            Detail
        </button>
    </div>
    <div class="mt-2 text-xs text-gray-400">Partner yang terdaftar</div>
</div>
{{-- Modal Detail Partner Kecamatan --}}
<div id="partnerKecamatanModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">Partner Kecamatan</h3>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Partner</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Partner</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Telepon</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($partnerKecamatanDetails ?? [] as $index => $partner)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $partner->kode_partner ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $partner->nama_perusahaan ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $partner->alamat ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $partner->no_hp ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $partner->email ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            Belum ada partner kecamatan yang terdaftar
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
             <button class="px-4 py-2 bg-blue-200 text-blue-800 rounded-lg hover:bg-blue-300 transition">
                
        <a href="{{ route('pipeline.index') }}" class="text-xs text-black flex items-center gap-1">
            Lihat Semua Partner Kecamatan
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>

            </button>
        </div>
    </div>
</div>
</div>

            {{-- Stats Cards - Row 2 (3 Cards) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
               {{-- Card 4: Total Penawaran --}}
<div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 group">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-cyan-50 flex items-center justify-center group-hover:bg-cyan-100 transition">
                <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <span class="text-3xl font-bold text-gray-800">{{ number_format($totalPenawaran ?? 0) }}</span>
                <div class="text-sm text-gray-500">Total Penawaran</div>
            </div>
        </div>
        <button type="button" onclick="openPenawaranModal()" class="px-3 py-1.5 bg-cyan-100 text-cyan-700 rounded-lg hover:bg-cyan-200 transition text-sm font-medium">
            Detail
        </button>
    </div>
    <div class="mt-2 text-xs text-gray-400">Penawaran yang telah dibuat</div>
</div>
{{-- Modal Detail Penawaran --}}
<div id="penawaranModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">5 Penawaran Terakhir</h3>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Proyek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Penawaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Penawaran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Harga</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($penawaranDetails ?? [] as $index => $penawaran)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penawaran->no_proyek ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $penawaran->no_penawaran ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $penawaran->nama_proyek ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ isset($penawaran->tanggal_penawaran) ? \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp {{ number_format($penawaran->harga_diskon ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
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

             {{-- Card 5: Total Sales Order --}}
<div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 group">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <div>
                <span class="text-3xl font-bold text-gray-800">{{ number_format($totalSO ?? 0) }}</span>
                <div class="text-sm text-gray-500">Total Sales Order</div>
            </div>
        </div>
        <button type="button" onclick="openSalesOrderModal()" class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-sm font-medium">
            Detail
        </button>
    </div>
    <div class="mt-2 text-xs text-gray-400">Sales Order yang telah dibuat</div>
</div>

{{-- Modal Detail Sales Order --}}
<div id="salesOrderModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-5xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">5 Last Sales Order</h3>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Proyek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor SO</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal SO</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Proyek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai Penjualan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($salesOrderDetails ?? [] as $index => $so)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $so->no_proyek ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $so->nomor_so ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ isset($so->tanggal_so) ? \Carbon\Carbon::parse($so->tanggal_so)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $so->nama_proyek ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'completed' => 'bg-green-100 text-green-800',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                ];
                                $statusColor = $statusColors[strtolower($so->status ?? '')] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $statusColor }}">
                                {{ ucfirst($so->status ?? '-') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp {{ number_format($so->total_setelah_diskon ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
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
            <a href="{{ route('partnership.sales-orders.index') }}" class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-sm font-medium">
                Lihat Semua Sales Order
            </a>
        </div>
    </div>
</div>

                {{-- Card 6: Total Item Request --}}
                <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 group">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center group-hover:bg-purple-100 transition">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-gray-800">{{ number_format($totalItemRequest ?? 0) }}</span>
                    </div>
                    <div class="text-sm text-gray-500">Total Item Request</div>
                    <div class="mt-2 text-xs text-gray-400">Item Request yang telah diajukan</div>
                </div>
            </div>
            {{-- Card: Laba Rugi --}}
<div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 group mb-3">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-100 transition">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <span class="text-3xl font-bold text-gray-800 @if(($labaRugi ?? 0) < 0) text-red-600 @else text-emerald-600 @endif">
                    Rp {{ number_format($labaRugi ?? 0, 0, ',', '.') }}
                </span>
                <div class="text-sm text-gray-500">Laba / Rugi</div>
            </div>
        </div>
        <button type="button" onclick="openLabaRugiModal()" class="px-3 py-1.5 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 transition text-sm font-medium">
            Detail
        </button>
    </div>
    <div class="mt-2 text-xs text-gray-400">
        @if(($labaRugi ?? 0) >= 0)
            Total pendapatan bersih setelah dikurangi HPP
        @else
            Total kerugian dari penjualan
        @endif
    </div>
</div>
{{-- Modal Detail Laba Rugi --}}
<div id="labaRugiModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-5xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">5 Penjualan Terakhir Laba / Rugi</h3>
            <button onclick="closeLabaRugiModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="bg-gray-50 rounded-lg p-4 mb-4">
            <div class="text-sm text-gray-600 mb-1">Laba / Rugi Bersih</div>
            <div class="text-2xl font-bold @if(($labaRugi ?? 0) >= 0) text-emerald-600 @else text-red-600 @endif">
                Rp {{ number_format($labaRugi ?? 0, 0, ',', '.') }}
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor SO</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal SO</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Penjualan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total HPP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Laba/Rugi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php
    $grandTotalPenjualan = 0;
    $grandTotalHpp = 0;
@endphp
@forelse($salesOrderDetails ?? [] as $index => $so)
    @php
        // Hitung total HPP per SO (hpp_produk * qty)
        $totalHppPerSo = \App\Models\SalesOrderItem::where('sales_order_id', $so->id)
            ->selectRaw('SUM(hpp_produk * qty) as total')
            ->value('total') ?? 0;
        
        $labaRugiPerSo = ($so->total_setelah_diskon ?? 0) - $totalHppPerSo;
        $grandTotalPenjualan += ($so->total_setelah_diskon ?? 0);
        $grandTotalHpp += $totalHppPerSo;
    @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $so->nomor_so ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ isset($so->tanggal_so) ? \Carbon\Carbon::parse($so->tanggal_so)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Rp {{ number_format($so->total_setelah_diskon ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Rp {{ number_format($totalHppPerSo, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold @if($labaRugiPerSo >= 0) text-emerald-600 @else text-red-600 @endif">
                                Rp {{ number_format($labaRugiPerSo, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data sales order completed
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-100">
                    <tr>
                        <td colspan="3" class="px-6 py-3 text-right text-sm font-bold text-gray-700">Grand Total</td>
                        <td class="px-6 py-3 text-sm font-bold text-gray-900">Rp {{ number_format($grandTotalPenjualan, 0, ',', '.') }}</td>
                        <td class="px-6 py-3 text-sm font-bold text-gray-900">Rp {{ number_format($grandTotalHpp, 0, ',', '.') }}</td>
                        <td class="px-6 py-3 text-sm font-bold @if(($grandTotalPenjualan - $grandTotalHpp) >= 0) text-emerald-600 @else text-red-600 @endif">
                            Rp {{ number_format($grandTotalPenjualan - $grandTotalHpp, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="border-t pt-3 mt-3 flex gap-2 justify-end">
            <button onclick="closeLabaRugiModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- Top 5 Customer Terbanyak --}}
<div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 mb-3">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Top 5 Customer</h3>
                <div class="text-xs text-gray-400">Berdasarkan total pembelian</div>
            </div>
        </div>
        <button onclick="openTopCustomerModal()" class="px-3 py-1.5 bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 transition text-sm font-medium">
            Detail
        </button>
    </div>
    
    <div class="space-y-3">
        @forelse($topCustomers ?? [] as $index => $customer)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center">
                        <span class="text-sm font-bold text-purple-600">{{ $index + 1 }}</span>
                    </div>
                    <div>
                        <div class="font-medium text-gray-800">{{ $customer->customer_name ?? $customer->company_name ?? '-' }}</div>
                        <div class="flex gap-2 mt-1">
                            <span class="text-xs text-gray-400">{{ $customer->company_name ?? '-' }}</span>
                            <span class="text-xs px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full capitalize">
                                {{ $customer->customer_type ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-semibold text-gray-800">
                        Rp {{ number_format($customer->total_pembelian ?? 0, 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-gray-400">Total Pembelian</div>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-gray-500">
                Belum ada data customer
            </div>
        @endforelse
    </div>
</div>
{{-- Modal Detail Top Customer --}}
<div id="topCustomerModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-5xl shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800">Detail Top Customer</h3>
            <button onclick="closeTopCustomerModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div id="topCustomerContent">
            {{-- Content akan di-load via AJAX atau langsung --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rank</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No HP</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pembelian</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($topCustomers ?? [] as $index => $customer)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center">
                                    <span class="text-sm font-bold text-purple-600">{{ $index + 1 }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $customer->customer_name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $customer->company_name ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-700 capitalize">
                                    {{ $customer->customer_type ?? '-' }}
                                </span>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $customer->email ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $customer->phone ?? '-' }}</td>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                Rp {{ number_format($customer->total_pembelian ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data customer
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="border-t pt-3 mt-3 flex gap-2 justify-end">
            <button onclick="closeTopCustomerModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                Tutup
            </button>
        </div>
    </div>
</div>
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
                        <div>
                            <canvas id="topProductsChart" height="250"></canvas>
                        </div>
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
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-gray-600">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-800">{{ $label }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-semibold text-blue-600">{{ number_format($topProductsData[$index] ?? 0) }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-left text-sm text-gray-600">{{ $topProductsUnit[$index] ?? 'Unit' }}</td>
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
            const dates30Hari = {!! json_encode($dates ?? []) !!};
            const data30Hari = {!! json_encode($salesData ?? []) !!};
            const monthlyLabels = {!! json_encode($monthlyLabels ?? []) !!};
            const monthlyData = {!! json_encode($monthlyData ?? []) !!};
            const yearlyLabels = {!! json_encode($yearlyLabels ?? []) !!};
            const yearlyData = {!! json_encode($yearlyData ?? []) !!};

            // Line Chart Penjualan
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
                                        if (value >= 1000000000) return 'Rp ' + (value / 1000000000).toFixed(1) + 'M';
                                        if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'JT';
                                        if (value >= 1000) return 'Rp ' + (value / 1000).toFixed(0) + 'RB';
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                },
                                grid: { color: '#e2e8f0' }
                            },
                            x: { grid: { display: false } }
                        }
                    }
                });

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

            // Top 5 Produk Chart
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
                                    labels: { font: { size: 11 } }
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
                                    title: { display: true, text: 'Jumlah Terjual', font: { size: 11 } },
                                    ticks: { callback: function(value) { return value.toLocaleString('id-ID'); } },
                                    grid: { color: '#e2e8f0' }
                                },
                                y: { grid: { display: false }, title: { display: true, text: 'Nama Produk', font: { size: 11 } } }
                            }
                        }
                    });
                }
            }
        } catch (error) {
            console.error('Error loading charts:', error);
        }
    });
</script>
<script>
    // Untuk modal Pipeline (yang sudah ada)
    function openPipelineModal() {
        document.getElementById('pipelineModal').classList.remove('hidden');
    }
    
    function closePipelineModal() {
        document.getElementById('pipelineModal').classList.add('hidden');
    }
    
    // Untuk modal Partner Kecamatan (yang baru)
    function openPartnerKecamatanModal() {
        document.getElementById('partnerKecamatanModal').classList.remove('hidden');
    }
    
    function closePartnerKecamatanModal() {
        document.getElementById('partnerKecamatanModal').classList.add('hidden');
    }
    
    // Tutup modal saat klik di luar area modal
    document.getElementById('pipelineModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closePipelineModal();
        }
    });
    
    document.getElementById('partnerKecamatanModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closePartnerKecamatanModal();
        }
    });
     // Modal Penawaran
    function openPenawaranModal() {
        document.getElementById('penawaranModal').classList.remove('hidden');
    }
    
    function closePenawaranModal() {
        document.getElementById('penawaranModal').classList.add('hidden');
    }
    
    // Tutup modal saat klik di luar area modal
    document.getElementById('penawaranModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closePenawaranModal();
        }
    });

       // Modal Sales Order
    function openSalesOrderModal() {
        document.getElementById('salesOrderModal').classList.remove('hidden');
    }
    
    function closeSalesOrderModal() {
        document.getElementById('salesOrderModal').classList.add('hidden');
    }
    
    // Tutup modal saat klik di luar area modal
    document.getElementById('salesOrderModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeSalesOrderModal();
        }
    });
    // Modal Laba Rugi
function openLabaRugiModal() {
    document.getElementById('labaRugiModal').classList.remove('hidden');
}

function closeLabaRugiModal() {
    document.getElementById('labaRugiModal').classList.add('hidden');
}

// Tutup modal saat klik di luar area modal
document.getElementById('labaRugiModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeLabaRugiModal();
});
  // Modal Top Customer
    function openTopCustomerModal() {
        document.getElementById('topCustomerModal').classList.remove('hidden');
        // Optional: prevent body scroll
        document.body.style.overflow = 'hidden';
    }
    
    function closeTopCustomerModal() {
        document.getElementById('topCustomerModal').classList.add('hidden');
        // Restore body scroll
        document.body.style.overflow = 'auto';
    }
    
    // Tutup modal saat klik di luar area modal
    document.getElementById('topCustomerModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeTopCustomerModal();
        }
    });
    
    // Optional: Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('topCustomerModal');
            if (modal && !modal.classList.contains('hidden')) {
                closeTopCustomerModal();
            }
        }
    });
</script>
</x-app-layout>