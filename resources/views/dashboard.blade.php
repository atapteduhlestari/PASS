<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-xl sm:text-2xl text-gray-800 leading-tight">
                        {{ __('Dashboard Admin Proyek') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">
                        Kelola dan pantau seluruh data proyek
                    </p>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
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
        
        // Hitung jumlah data
        $totalProjectRegisters = \App\Models\ProjectRegister::count();
        $totalPendingRequests = \App\Models\ProjectRegisterRequest::where('status', 'pending')->count();


// Hitung jumlah UNIQUE (project_id, partner_id) menggunakan query builder
$totalNotSent = DB::table('mst_projectreg')
    ->join('mst_projectreg_sh', 'mst_projectreg.id', '=', 'mst_projectreg_sh.projectreg_id')
    ->join('customers', 'mst_projectreg_sh.customers_id', '=', 'customers.id')
    ->where('mst_projectreg_sh.send_status', 'N')
    ->select('mst_projectreg.id', 'customers.partner_id')
    ->distinct()
    ->get()
    ->count();

  $pendingProjectsDetail = DB::table('mst_projectreg')
    ->join('mst_projectreg_sh', 'mst_projectreg.id', '=', 'mst_projectreg_sh.projectreg_id')
    ->join('customers', 'mst_projectreg_sh.customers_id', '=', 'customers.id')
    ->join('partners', 'customers.partner_id', '=', 'partners.id')
    ->where('mst_projectreg_sh.send_status', 'N')
    ->select(
        'mst_projectreg.slug',
        'mst_projectreg.projectreg_name',
        'mst_projectreg.projectreg_code',
        'mst_projectreg.created_at',
        'partners.nama_perusahaan as partner_name',
        'partners.kode_partner',
        'customers.customer_name',
        'mst_projectreg_sh.send_status'
    )
    ->orderBy('mst_projectreg.created_at', 'DESC')
    ->get()
    ->groupBy('slug')  // 🔥 GROUP BY slug project
    ->map(function($group) {
        return $group->first(); // Ambil 1 baris pertama per project
    })
    ->values(); // Reset index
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
                            <p class="text-blue-100 text-sm mt-2">Selamat datang di dashboard Admin Proyek</p>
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

            {{-- Stats Cards Row 1 --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-5 mb-6">
                {{-- Card: Total Project Register --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Project Register</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalProjectRegisters) }}</p>
                            <p class="text-xs text-gray-400 mt-1">Total seluruh project</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Card: Total Pending Requests --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Request Kolaborasi</p>
                            <p class="text-2xl font-bold text-amber-600 mt-1">{{ number_format($totalPendingRequests) }}</p>
                            <p class="text-xs text-gray-400 mt-1">Menunggu persetujuan</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center group-hover:bg-amber-100 transition">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
</div>
  {{-- Card: Pipeline Belum Terkirim --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-all duration-300 group">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500">Pipeline Belum Terkirim</p>
            <p class="text-2xl font-bold text-rose-600 mt-1">{{ number_format($totalNotSent) }}</p>
            <p class="text-xs text-gray-400 mt-1">Menunggu dikirim</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="openPendingModal()" 
                    class="px-3 py-1.5 bg-rose-100 text-rose-700 rounded-lg hover:bg-rose-200 transition text-xs font-medium">
                Detail
            </button>
            <div class="w-12 h-12 rounded-xl bg-rose-50 flex items-center justify-center group-hover:bg-rose-100 transition">
                <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>
            </div>

           {{-- Recent Pending Requests --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-3">
    <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="font-semibold text-gray-800">Request Kolaborasi</h3>
            <p class="text-xs text-gray-400 mt-0.5">Generate request menjadi project register</p>
        </div>
    </div>
    <div class="divide-y divide-gray-100">
        @php
            $pendingRequests = \App\Models\ProjectRegisterRequest::where('status', 'pending')->latest()->limit(5)->get();
        @endphp
        @forelse($pendingRequests as $request)
        <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
            <div class="flex-1">
                <div class="font-medium text-gray-800 text-sm">{{ $request->projectreg_name ?? '-' }}</div>
                <div class="text-xs text-gray-400 mt-1">
                    Partner: {{ $request->partner->nama_perusahaan ?? '-' }}
                </div>
                <div class="text-xs text-gray-400 mt-0.5">
                    Tgl Request: {{ $request->created_at ? $request->created_at->format('d/m/Y H:i') : '-' }}
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-700">Pending</span>
                
                {{-- Tombol Generate --}}
<a href="{{ route('admin-proyek.projects.create-from-request', $request->id) }}" 
   class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg transition text-xs font-medium"
   title="Generate ke Project Register">
    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
    </svg>
    Generate
</a>
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-gray-500">Tidak ada request pending</div>
        @endforelse
    </div>
</div>
                {{-- Recent Project Registers --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div>
                            <h3 class="font-semibold text-gray-800">Project Register Terbaru</h3>
                            <p class="text-xs text-gray-400 mt-0.5">5 data project terbaru</p>
                        </div>
                        <a href="{{ route('admin-proyek.projects.index') }}" class="text-xs text-blue-600 hover:text-blue-800">
                            Lihat Semua →
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @php
                            $recentProjects = \App\Models\ProjectRegister::latest()->limit(5)->get();
                        @endphp
                        @forelse($recentProjects as $project)
                        <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                            <div>
                                <div class="font-medium text-gray-800 text-sm">{{ $project->projectreg_name ?? '-' }}</div>
                                <div class="text-xs text-gray-400 mt-1">Kode: {{ $project->projectreg_code ?? '-' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs text-gray-500">{{ $project->created_at ? $project->created_at->format('d/m/Y') : '-' }}</div>
                            </div>
                        </div>
                        @empty
                        <div class="p-8 text-center text-gray-500">Belum ada data project</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
{{-- Modal Detail Pipeline Belum Terkirim --}}
<div id="pendingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-6xl shadow-lg rounded-xl bg-white">
        <div class="flex justify-between items-center border-b pb-3 mb-3">
            <h3 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Pipeline Belum Terkirim
            </h3>
            <button onclick="closePendingModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Project</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Project</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Partner</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pendingProjectsDetail ?? [] as $index => $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin-proyek.projects.show', $item->slug) }}" 
                               class="text-rose-600 hover:text-rose-800 hover:underline font-medium text-sm">
                                {{ $item->projectreg_code ?? '-' }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $item->projectreg_name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $item->partner_name ?? '-' }}<br>
                            <span class="text-xs text-gray-400">{{ $item->kode_partner ?? '-' }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $item->customer_name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full bg-rose-100 text-rose-700">Belum Terkirim</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            Tidak ada pipeline yang belum terkirim
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="border-t pt-3 mt-3 flex gap-2 justify-end">
            <button onclick="closePendingModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                Tutup
            </button>
        </div>
    </div>
</div>
<script>
// Modal Pipeline Belum Terkirim
function openPendingModal() {
    document.getElementById('pendingModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closePendingModal() {
    document.getElementById('pendingModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Tutup modal dengan ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('pendingModal');
        if (modal && !modal.classList.contains('hidden')) {
            closePendingModal();
        }
    }
});

// Tutup modal klik di luar area
document.getElementById('pendingModal')?.addEventListener('click', function(e) {
    if (e.target === this) closePendingModal();
});
</script>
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
    </script>
</x-app-layout>