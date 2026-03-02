<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Data Partner Kecamatan') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            <!-- Header Card -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">Data Partner Kecamatan</h2>
                <a href="{{ route('admin.partner-kecamatan.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    + Tambah Partner Kecamatan
                </a>
            </div>

            <!-- Alert -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Filter Section -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-lg font-semibold text-gray-700">Filter Data Partner Kecamatan</h3>
                    <button type="button" 
                            onclick="toggleFilter()" 
                            class="text-sm text-blue-600 hover:text-blue-800 flex items-center gap-1">
                        <svg id="filterIcon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                        <span id="filterText">Sembunyikan Filter</span>
                    </button>
                </div>

                <form method="GET" action="{{ route('admin.partner-kecamatan.index') }}" id="filterForm" class="space-y-4">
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

                    <!-- Baris 2: Filter Wilayah -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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

                        <!-- Filter Kecamatan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                            <select name="kecamatan_id" 
                                    id="kecamatan_filter"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Kecamatan</option>
                                @foreach($kecamatans as $kecamatan)
                                    <option value="{{ $kecamatan->id }}" {{ request('kecamatan_id') == $kecamatan->id ? 'selected' : '' }}>
                                        {{ $kecamatan->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Baris 3: Tipe & Keanggotaan -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Tipe -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Partner</label>
                            <select name="tipe" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Tipe</option>
                                @foreach($tipeOptions as $value => $label)
                                    <option value="{{ $value }}" {{ request('tipe') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Keanggotaan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Keanggotaan</label>
                            <select name="keanggotaan_id"class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Keanggotaan</option>
                                    @foreach($keanggotaans as $item)
                                        <option value="{{ $item->id }}"
                                            {{ request('keanggotaan_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->kode }}
                                        </option>
                                    @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Baris 4: Actions -->
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <div class="flex items-center gap-2">
                            <!-- Items per page -->
                            <select name="per_page" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>

                        <div class="flex items-center gap-2">
                            <!-- Action Buttons -->
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-1">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Terapkan Filter
                            </button>

                            <a href="{{ route('admin.partner-kecamatan.index') }}" 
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
                    'search', 'status_partner', 'is_active', 
                    'provinsi_id', 'kabupaten_id', 'kecamatan_id',
                    'tipe', 'keanggotaan_id'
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
                <a href="{{ route('admin.partner-kecamatan.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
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
                                    Nama Perusahaan
                                    @if(request('sort_field') == 'nama_perusahaan')
                                        <span>{{ request('sort_direction') == 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">Kecamatan</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">Wilayah</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">
                                <a href="{{ request()->fullUrlWithQuery(['sort_field' => 'status_partner', 'sort_direction' => request('sort_direction') == 'asc' ? 'desc' : 'asc']) }}"
                                   class="flex items-center gap-1 hover:text-blue-600">
                                    Status
                                    @if(request('sort_field') == 'status_partner')
                                        <span>{{ request('sort_direction') == 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-4 py-2 text-center font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($partnerKecamatans as $partner)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 font-medium">
                                    {{ $partner->kode_partner }}
                                </td>

                                <td class="px-4 py-2">
                                    <div class="font-medium">{{ $partner->nama_perusahaan }}</div>
                                    <div class="text-xs text-gray-500">{{ $partner->nama_pic }}</div>
                                </td>

                                <td class="px-4 py-2">
                                    {{ $partner->kecamatan->nama ?? '-' }}
                                </td>

                                <td class="px-4 py-2">
                                    {{ $partner->kabupaten->nama ?? '-' }},
                                    {{ $partner->provinsi->nama ?? '-' }}
                                </td>

                                <td class="px-4 py-2">
                                    @if($partner->status_partner === 'aktif')
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                                            Calon
                                        </span>
                                    @endif
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ ucfirst($partner->tipe) }} | {{ $partner->keanggotaan->kode ?? '-' }}
                                    </div>
                                </td>

                                <td class="px-4 py-2">
                                    <div class="flex justify-center space-x-2">
                                        <!-- Show -->
                                        <a href="{{ route('admin.partner-kecamatan.show', $partner->id) }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded"
                                           title="Lihat Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('admin.partner-kecamatan.edit', $partner->id) }}"
                                           class="bg-green-500 hover:bg-green-600 text-white p-2 rounded"
                                           title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                                            </svg>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('admin.partner-kecamatan.destroy', $partner->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus partner kecamatan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white p-2 rounded"
                                                    title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7H5M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M10 11v6M14 11v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <p class="mt-2">Belum ada data partner kecamatan.</p>
                                    @if($hasFilters)
                                        <p class="text-sm">Coba hapus filter atau <a href="{{ route('admin.partner-kecamatan.index') }}" class="text-blue-500">reset semua filter</a></p>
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
                    Menampilkan {{ $partnerKecamatans->firstItem() ?? 0 }} - {{ $partnerKecamatans->lastItem() ?? 0 }} 
                    dari {{ $partnerKecamatans->total() }} data partner kecamatan
                </div>
                
                <div class="flex items-center gap-4">
                    @if($partnerKecamatans->total() > 0)
                        @php
                            $aktifCount = $partnerKecamatans->where('status_partner', 'aktif')->count();
                            $calonCount = $partnerKecamatans->where('status_partner', 'calon')->count();
                        @endphp
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                            Aktif: {{ $aktifCount }}
                        </span>
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                            Calon: {{ $calonCount }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $partnerKecamatans->links() }}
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
        const kecamatanSelect = document.getElementById('kecamatan_filter');
        
        if (provinsiId) {
            // Tampilkan loading
            kabupatenSelect.innerHTML = '<option value="">Loading...</option>';
            kecamatanSelect.innerHTML = '<option value="">Semua Kecamatan</option>';
            
            // Fetch kabupaten via AJAX (sesuai endpoint form create)
            fetch(`/admin/ajax/wilayah/kabupaten/${provinsiId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    kabupatenSelect.innerHTML = '<option value="">Semua Kabupaten/Kota</option>';
                    data.forEach(kab => {
                        kabupatenSelect.innerHTML += `<option value="${kab.id}">${kab.nama}</option>`;
                    });
                    
                    // Set selected value if exists in URL
                    const urlParams = new URLSearchParams(window.location.search);
                    const kabupatenId = urlParams.get('kabupaten_id');
                    if (kabupatenId) {
                        kabupatenSelect.value = kabupatenId;
                        // Trigger change to load kecamatan
                        kabupatenSelect.dispatchEvent(new Event('change'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    kabupatenSelect.innerHTML = '<option value="">Gagal load data</option>';
                });
        } else {
            kabupatenSelect.innerHTML = '<option value="">Semua Kabupaten/Kota</option>';
            kecamatanSelect.innerHTML = '<option value="">Semua Kecamatan</option>';
        }
    });

    // Auto-load kecamatan when kabupaten changes
    document.getElementById('kabupaten_filter')?.addEventListener('change', function() {
        const kabupatenId = this.value;
        const kecamatanSelect = document.getElementById('kecamatan_filter');
        
        if (kabupatenId) {
            // Tampilkan loading
            kecamatanSelect.innerHTML = '<option value="">Loading...</option>';
            
            // Fetch kecamatan via AJAX (sesuai endpoint form create)
            fetch(`/admin/ajax/wilayah/kecamatan/${kabupatenId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    kecamatanSelect.innerHTML = '<option value="">Semua Kecamatan</option>';
                    data.forEach(kec => {
                        kecamatanSelect.innerHTML += `<option value="${kec.id}">${kec.nama}</option>`;
                    });
                    
                    // Set selected value if exists in URL
                    const urlParams = new URLSearchParams(window.location.search);
                    const kecamatanId = urlParams.get('kecamatan_id');
                    if (kecamatanId) {
                        kecamatanSelect.value = kecamatanId;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    kecamatanSelect.innerHTML = '<option value="">Gagal load data</option>';
                });
        } else {
            kecamatanSelect.innerHTML = '<option value="">Semua Kecamatan</option>';
        }
    });

    // Initialize filter visibility based on URL parameters
    document.addEventListener('DOMContentLoaded', function() {
        @if(!$hasFilters)
            document.getElementById('filterForm').style.display = 'none';
            document.getElementById('filterIcon').innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />';
            document.getElementById('filterText').textContent = 'Tampilkan Filter';
        @endif
        
        // Trigger provinsi change if provinsi_id is selected
        const provinsiFilter = document.getElementById('provinsi_filter');
        const provinsiId = '{{ request('provinsi_id') }}';
        
        if (provinsiFilter && provinsiId) {
            provinsiFilter.value = provinsiId;
            provinsiFilter.dispatchEvent(new Event('change'));
        }
    });
    </script>
</x-app-layout>