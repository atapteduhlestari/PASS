<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Data Partner') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            <!-- Header Card -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">Data Partner</h2>
                <a href="{{ route('partners.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    + Tambah Partner
                </a>
            </div>

            <!-- Alert -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filter Section -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-lg font-semibold text-gray-700">Filter Data Partner</h3>
                    <button type="button" 
                            onclick="toggleFilter()" 
                            class="text-sm text-blue-600 hover:text-blue-800 flex items-center gap-1">
                        <svg id="filterIcon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                        <span id="filterText">Sembunyikan Filter</span>
                    </button>
                </div>

                <form method="GET" action="{{ route('partners.index') }}" id="filterForm" class="space-y-4">
                    <!-- Baris 1: Pencarian & Status -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
                            <div class="relative">
                                <input type="text" 
                                       name="search" 
                                       value="{{ request('search') }}"
                                       placeholder="Cari kode, nama, email, no HP..."
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 pl-10 focus:ring-blue-500 focus:border-blue-500">
                                <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        <!-- Status Partner -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Partner</label>
                            <select name="status_partner" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Status</option>
                                @foreach($statusOptions as $value => $label)
                                    <option value="{{ $value }}" {{ request('status_partner') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Aktif/Nonaktif -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Aktif</label>
                            <select name="is_active" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua</option>
                                <option value="aktif" {{ request('is_active') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ request('is_active') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <!-- Baris 2: Filter Wilayah (untuk Admin) -->
                    @if(auth()->user()->isAdmin())
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Filter SBU -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">SBU</label>
                            <select name="sbu_koordinator_id" 
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua SBU</option>
                                @foreach($sbus as $sbu)
                                    <option value="{{ $sbu->id }}" {{ request('sbu_koordinator_id') == $sbu->id ? 'selected' : '' }}>
                                        {{ $sbu->nama_sbu }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Provinsi -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                            <select name="provinsi_id" 
                                    id="provinsi_filter"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Provinsi</option>
                                @foreach($provinsis as $provinsi)
                                    <option value="{{ $provinsi->id }}" {{ request('provinsi_id') == $provinsi->id ? 'selected' : '' }}>
                                        {{ $provinsi->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Kabupaten -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kabupaten/Kota</label>
                            <select name="kabupaten_id" 
                                    id="kabupaten_filter"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Kabupaten/Kota</option>
                                @foreach($kabupatens as $kabupaten)
                                    <option value="{{ $kabupaten->id }}" {{ request('kabupaten_id') == $kabupaten->id ? 'selected' : '' }}>
                                        {{ $kabupaten->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif

                    <!-- Baris 3: Tipe & Keanggotaan -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Tipe -->
                        {{-- <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Partner</label>
                            <select name="tipe" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Tipe</option>
                                @foreach($tipeOptions as $value => $label)
                                    <option value="{{ $value }}" {{ request('tipe') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div> --}}

                        <!-- Keanggotaan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Keanggotaan</label>
                            <select name="keanggotaan" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Keanggotaan</option>
                                @foreach($keanggotaans as $value => $label)
                                    <option value="{{ $value }}" {{ request('keanggotaan') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Baris 4: Filter Tanggal -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Mulai Bergabung -->
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bergabung Dari</label>
                                <input type="date" 
                                       name="mulai_bergabung_from" 
                                       value="{{ request('mulai_bergabung_from') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bergabung Sampai</label>
                                <input type="date" 
                                       name="mulai_bergabung_to" 
                                       value="{{ request('mulai_bergabung_to') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <!-- Masa Berlaku Kontrak -->
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kontrak Berlaku</label>
                                <input type="date" 
                                       name="masa_berlaku_from" 
                                       value="{{ request('masa_berlaku_from') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Hingga</label>
                                <input type="date" 
                                       name="masa_berlaku_to" 
                                       value="{{ request('masa_berlaku_to') }}"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Baris 5: Quick Filters & Actions -->
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <div class="flex flex-wrap items-center gap-3">
                            <!-- Kontrak Hampir Habis -->
                            <label class="inline-flex items-center">
                                <input type="checkbox" 
                                       name="kontrak_hampir_habis" 
                                       value="1" 
                                       {{ request('kontrak_hampir_habis') ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Kontrak Hampir Habis (30 hari)</span>
                            </label>

                            <!-- Kontrak Expired -->
                            <label class="inline-flex items-center">
                                <input type="checkbox" 
                                       name="kontrak_expired" 
                                       value="1" 
                                       {{ request('kontrak_expired') ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                <span class="ml-2 text-sm text-gray-700">Kontrak Expired</span>
                            </label>
                        </div>

                        <div class="flex items-center gap-2">
                            <!-- Items per page -->
                            <select name="per_page" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>

                            <!-- Action Buttons -->
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-1">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Terapkan Filter
                            </button>

                            <a href="{{ route('partners.index') }}" 
                               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-1">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Info Filter Aktif -->
            @php
                $hasFilters = request()->anyFilled([
                    'search', 'status_partner', 'is_active', 'sbu_koordinator_id', 
                    'provinsi_id', 'kabupaten_id', 'tipe', 'keanggotaan', 
                    'mulai_bergabung_from', 'mulai_bergabung_to', 
                    'masa_berlaku_from', 'masa_berlaku_to', 
                    'kontrak_hampir_habis', 'kontrak_expired'
                ]);
            @endphp

            @if($hasFilters)
            <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded-lg flex items-center justify-between">
                <div class="flex items-center gap-2 text-sm text-blue-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Filter aktif diterapkan</span>
                </div>
                <a href="{{ route('partners.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                    Hapus semua filter
                </a>
            </div>
            @endif

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">
                                <a href="{{ request()->fullUrlWithQuery(['sort_field' => 'kode_partner', 'sort_direction' => request('sort_direction') == 'asc' ? 'desc' : 'asc']) }}" 
                                   class="flex items-center gap-1 hover:text-blue-600">
                                    Kode
                                    @if(request('sort_field') == 'kode_partner')
                                        <span>{{ request('sort_direction') == 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">
                                <a href="{{ request()->fullUrlWithQuery(['sort_field' => 'nama_perusahaan', 'sort_direction' => request('sort_direction') == 'asc' ? 'desc' : 'asc']) }}"
                                   class="flex items-center gap-1 hover:text-blue-600">
                                    Nama Partner
                                    @if(request('sort_field') == 'nama_perusahaan')
                                        <span>{{ request('sort_direction') == 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">Wilayah</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">SBU</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">
                                <a href="{{ request()->fullUrlWithQuery(['sort_field' => 'masa_berlaku_kontrak_dari', 'sort_direction' => request('sort_direction') == 'asc' ? 'desc' : 'asc']) }}"
                                   class="flex items-center gap-1 hover:text-blue-600">
                                    Masa Berlaku (Dari)
                                    @if(request('sort_field') == 'masa_berlaku_kontrak_dari')
                                        <span>{{ request('sort_direction') == 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">
                                <a href="{{ request()->fullUrlWithQuery(['sort_field' => 'masa_berlaku_kontrak_sampai', 'sort_direction' => request('sort_direction') == 'asc' ? 'desc' : 'asc']) }}"
                                   class="flex items-center gap-1 hover:text-blue-600">
                                    Masa Berlaku (Sampai)
                                    @if(request('sort_field') == 'masa_berlaku_kontrak_sampai')
                                        <span>{{ request('sort_direction') == 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">
                                <a href="{{ request()->fullUrlWithQuery(['sort_field' => 'is_active', 'sort_direction' => request('sort_direction') == 'asc' ? 'desc' : 'asc']) }}"
                                   class="flex items-center gap-1 hover:text-blue-600">
                                    Status
                                    @if(request('sort_field') == 'is_active')
                                        <span>{{ request('sort_direction') == 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-2 text-center font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($partners as $partner)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 font-medium">
                                    {{ $partner->kode_partner }}
                                </td>
                                <td class="px-4 py-2">
                                    <div class="font-medium">{{ $partner->nama_perusahaan }}</div>
                                    <div class="text-xs text-gray-500">{{ $partner->email }}</div>
                                </td>
                                <td class="px-4 py-2">
                                    {{ $partner->kabupaten->nama ?? '-' }},
                                    {{ $partner->provinsi->nama ?? '-' }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ $partner->sbuKoordinator->nama_sbu ?? '-' }}
                                </td>
                                <td class="px-4 py-2">
                                    {{ $partner->masa_berlaku_kontrak_dari 
                                        ? \Carbon\Carbon::parse($partner->masa_berlaku_kontrak_dari)->format('d M Y') 
                                        : '-' }}
                                </td>
                                <td class="px-4 py-2">
                                    @if($partner->masa_berlaku_kontrak_sampai)
                                        @php
                                            $now = now();
                                            $expiry = \Carbon\Carbon::parse($partner->masa_berlaku_kontrak_sampai);
                                            $daysLeft = $now->diffInDays($expiry, false);
                                        @endphp
                                        
                                        <span class="{{ $daysLeft < 0 ? 'text-red-600 font-bold' : ($daysLeft <= 30 ? 'text-yellow-600' : '') }}">
                                            {{ $expiry->format('d M Y') }}
                                            @if($daysLeft < 0)
                                                <span class="text-xs">(Expired)</span>
                                            @elseif($daysLeft <= 30)
                                                <span class="text-xs">(Sisa {{ round($daysLeft) }} hari)</span>
                                            @endif
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-4 py-2">
                                    @if($partner->is_active)
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                                            Nonaktif
                                        </span>
                                    @endif
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ ucfirst($partner->status_partner) }}
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="flex justify-center space-x-2">
                                        <!-- Show -->
                                        <a href="{{ route('partners.show', $partner) }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded"
                                           title="Lihat Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('partners.edit', $partner) }}"
                                           class="bg-green-500 hover:bg-green-600 text-white p-2 rounded"
                                           title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                                            </svg>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('partners.destroy', $partner) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus partner ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white p-2 rounded"
                                                    title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M19 7H5M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M10 11v6M14 11v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <p class="mt-2">Belum ada data partner.</p>
                                    @if($hasFilters)
                                        <p class="text-sm">Coba hapus filter atau <a href="{{ route('partners.index') }}" class="text-blue-500">reset semua filter</a></p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Summary & Pagination -->
            <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-sm text-gray-600">
                    Menampilkan {{ $partners->firstItem() ?? 0 }} - {{ $partners->lastItem() ?? 0 }} 
                    dari {{ $partners->total() }} data partner
                </div>
                
                <div class="flex items-center gap-4">
                    @if($partners->total() > 0)
                        @php
                            $aktifCount = $partners->where('is_active', true)->count();
                            $nonaktifCount = $partners->where('is_active', false)->count();
                        @endphp
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                            Aktif: {{ $aktifCount }}
                        </span>
                        <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                            Nonaktif: {{ $nonaktifCount }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $partners->links() }}
            </div>

        </div>
    </div>

    <!-- JavaScript -->
    <script>
    // Toggle filter visibility
    function toggleFilter() {
        const filterForm = document.getElementById('filterForm');
        const filterIcon = document.getElementById('filterIcon');
        const filterText = document.getElementById('filterText');
        
        if (filterForm.style.display === 'none' || filterForm.style.display === '') {
            filterForm.style.display = 'block';
            filterIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />';
            filterText.textContent = 'Sembunyikan Filter';
        } else {
            filterForm.style.display = 'none';
            filterIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />';
            filterText.textContent = 'Tampilkan Filter';
        }
    }

    // Auto-load kabupaten when provinsi changes
    document.getElementById('provinsi_filter')?.addEventListener('change', function() {
        const provinsiId = this.value;
        const kabupatenSelect = document.getElementById('kabupaten_filter');
        
        if (provinsiId) {
            // You can implement AJAX here if needed
            // For now, we'll submit the form to reload with new provinsi
            document.getElementById('filterForm').submit();
        }
    });

    // Initialize filter visibility based on URL parameters
    document.addEventListener('DOMContentLoaded', function() {
        @if(!$hasFilters)
            document.getElementById('filterForm').style.display = 'none';
            document.getElementById('filterIcon').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />';
            document.getElementById('filterText').textContent = 'Tampilkan Filter';
        @endif
    });
    </script>
</x-app-layout>