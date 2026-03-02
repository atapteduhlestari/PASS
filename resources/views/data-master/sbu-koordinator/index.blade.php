<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data SBU Koordinator
            </h2>
        </div>
    </x-slot>

    {{-- Select2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <style>
        /* ── Select2 reset agar sesuai Tailwind ── */
        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 4px 8px;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 6px;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #374151;
            line-height: 1.5;
        }
        .select2-container { width: 100% !important; }

        /* ── sort icon ── */
        .sort-icon { display: inline-block; margin-left: 4px; opacity: .5; font-size: 11px; }
        .sort-icon.asc  { opacity: 1; }
        .sort-icon.desc { opacity: 1; }

        /* ── active filter badge ── */
        .filter-active-badge {
            display: inline-flex;
            align-items: center;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 2px 8px;
            gap: 4px;
        }

        /* ── row highlight on hover ── */
        tbody tr { transition: background .15s; }
        tbody tr:hover { background: #f0f9ff; }
    </style>

    <div class="py-8 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            @if (session('success'))
                <div class="mb-4 text-green-600 text-sm font-medium bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                    ✓ {{ session('success') }}
                </div>
            @endif

            {{-- ═══════════════════════════════
                 FILTER BAR HORIZONTAL
            ═══════════════════════════════ --}}
            <form method="GET" action="{{ route('admin.sbu.index') }}" id="filterForm">
                <div class="flex flex-wrap gap-3 items-end mb-5 p-4 bg-gray-50 rounded-xl border border-gray-200">

                    {{-- 1. Search Nama SBU / PJ --}}
                    <div class="flex flex-col gap-1 min-w-[200px]">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            Nama SBU / PJ
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-2 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                                </svg>
                            </span>
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="cari nama / PJ..."
                                   id="searchInput"
                                   class="border border-gray-300 pl-8 pr-3 py-2 rounded-lg text-sm w-full focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none">
                        </div>
                    </div>

                    {{-- 2. Dropdown Provinsi --}}
                    <div class="flex flex-col gap-1 min-w-[220px]">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            Provinsi
                        </label>
                        <select name="provinsi_id" id="provinsiSelect" class="border border-gray-300 rounded-lg text-sm">
                            <option value="">-- Semua Provinsi --</option>
                            @foreach ($allProvinsi as $prov)
                                <option value="{{ $prov->id }}"
                                    {{ request('provinsi_id') == $prov->id ? 'selected' : '' }}>
                                    {{ $prov->id }} - {{ $prov->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 3. Filter Jumlah Wilayah --}}
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            Jumlah Wilayah
                        </label>
                        <select name="min_wilayah"
                                class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none">
                            <option value="">-- Semua --</option>
                            <option value="1"  {{ request('min_wilayah') == '1'  ? 'selected' : '' }}>≥ 1 provinsi</option>
                            <option value="3"  {{ request('min_wilayah') == '3'  ? 'selected' : '' }}>≥ 3 provinsi</option>
                            <option value="5"  {{ request('min_wilayah') == '5'  ? 'selected' : '' }}>≥ 5 provinsi</option>
                            <option value="10" {{ request('min_wilayah') == '10' ? 'selected' : '' }}>≥ 10 provinsi</option>
                        </select>
                    </div>

                    {{-- 4. Sort --}}
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            Urutkan
                        </label>
                        <select name="sort"
                                class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-2 focus:ring-blue-300 focus:border-blue-400 outline-none">
                            <option value="latest"      {{ request('sort') == 'latest'      ? 'selected' : '' }}>Terbaru</option>
                            <option value="oldest"      {{ request('sort') == 'oldest'      ? 'selected' : '' }}>Terlama</option>
                            <option value="nama_asc"    {{ request('sort') == 'nama_asc'    ? 'selected' : '' }}>Nama SBU A→Z</option>
                            <option value="nama_desc"   {{ request('sort') == 'nama_desc'   ? 'selected' : '' }}>Nama SBU Z→A</option>
                            <option value="wilayah_asc" {{ request('sort') == 'wilayah_asc' ? 'selected' : '' }}>Wilayah Tersedikit</option>
                            <option value="wilayah_desc"{{ request('sort') == 'wilayah_desc'? 'selected' : '' }}>Wilayah Terbanyak</option>
                        </select>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex gap-2 items-end">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-1 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                            </svg>
                            Filter
                        </button>

                        @if (request()->hasAny(['search','provinsi_id','min_wilayah','sort']))
                            <a href="{{ route('admin.sbu.index') }}"
                               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-1 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Reset
                            </a>
                        @endif
                    </div>

                    {{-- Tombol Tambah (kanan) --}}
                    <div class="ml-auto flex items-end">
                        <a href="{{ route('admin.sbu.create') }}"
                           class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-1 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah SBU
                        </a>
                    </div>
                </div>

                {{-- Active Filter Badges --}}
                @php
                    $activeFilters = array_filter([
                        'search'      => request('search'),
                        'provinsi_id' => request('provinsi_id'),
                        'min_wilayah' => request('min_wilayah'),
                        'sort'        => (request('sort') && request('sort') !== 'latest') ? request('sort') : null,
                    ]);
                @endphp

                @if (count($activeFilters) > 0)
                    <div class="flex flex-wrap gap-2 mb-4 items-center">
                        <span class="text-xs text-gray-500 font-semibold">Filter aktif:</span>

                        @if (request('search'))
                            <span class="filter-active-badge">
                                Keyword: "{{ request('search') }}"
                                <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}">&times;</a>
                            </span>
                        @endif

                        @if (request('provinsi_id'))
                            @php $pNama = $allProvinsi->firstWhere('id', request('provinsi_id'))?->nama ?? request('provinsi_id'); @endphp
                            <span class="filter-active-badge">
                                Provinsi: {{ $pNama }}
                                <a href="{{ request()->fullUrlWithQuery(['provinsi_id' => null, 'page' => null]) }}">&times;</a>
                            </span>
                        @endif

                        @if (request('min_wilayah'))
                            <span class="filter-active-badge">
                                ≥ {{ request('min_wilayah') }} wilayah
                                <a href="{{ request()->fullUrlWithQuery(['min_wilayah' => null, 'page' => null]) }}">&times;</a>
                            </span>
                        @endif

                        @if (request('sort') && request('sort') !== 'latest')
                            <span class="filter-active-badge">
                                Sort: {{ request('sort') }}
                                <a href="{{ request()->fullUrlWithQuery(['sort' => null, 'page' => null]) }}">&times;</a>
                            </span>
                        @endif

                        <span class="text-xs text-gray-500 ml-1">— {{ $sbus->total() }} hasil ditemukan</span>
                    </div>
                @endif
            </form>

            {{-- ═══════════════════════════════
                 TABEL
            ═══════════════════════════════ --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            {{-- ID dengan sort --}}
                            <th class="px-4 py-3 text-left font-medium text-gray-600 uppercase">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => request('sort') === 'id_asc' ? 'id_desc' : 'id_asc', 'page' => null]) }}"
                                   class="flex items-center gap-1 hover:text-blue-600">
                                    ID
                                    <span class="sort-icon {{ in_array(request('sort'), ['id_asc','id_desc']) ? (request('sort') === 'id_asc' ? 'asc' : 'desc') : '' }}">
                                        {{ request('sort') === 'id_asc' ? '↑' : (request('sort') === 'id_desc' ? '↓' : '↕') }}
                                    </span>
                                </a>
                            </th>

                            {{-- Nama SBU dengan sort --}}
                            <th class="px-4 py-3 text-left font-medium text-gray-600 uppercase">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => request('sort') === 'nama_asc' ? 'nama_desc' : 'nama_asc', 'page' => null]) }}"
                                   class="flex items-center gap-1 hover:text-blue-600">
                                    Nama SBU
                                    <span class="sort-icon {{ in_array(request('sort'), ['nama_asc','nama_desc']) ? (request('sort') === 'nama_asc' ? 'asc' : 'desc') : '' }}">
                                        {{ request('sort') === 'nama_asc' ? '↑' : (request('sort') === 'nama_desc' ? '↓' : '↕') }}
                                    </span>
                                </a>
                            </th>

                            <th class="px-4 py-3 text-left font-medium text-gray-600 uppercase">Penanggung Jawab</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600 uppercase">Email</th>

                            {{-- Wilayah dengan sort --}}
                            <th class="px-4 py-3 text-center font-medium text-gray-600 uppercase">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => request('sort') === 'wilayah_desc' ? 'wilayah_asc' : 'wilayah_desc', 'page' => null]) }}"
                                   class="flex items-center justify-center gap-1 hover:text-blue-600">
                                    Wilayah
                                    <span class="sort-icon {{ in_array(request('sort'), ['wilayah_asc','wilayah_desc']) ? (request('sort') === 'wilayah_asc' ? 'asc' : 'desc') : '' }}">
                                        {{ request('sort') === 'wilayah_asc' ? '↑' : (request('sort') === 'wilayah_desc' ? '↓' : '↕') }}
                                    </span>
                                </a>
                            </th>

                            <th class="px-4 py-3 text-left font-medium text-gray-600 uppercase">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse ($sbus as $sbu)
                            <tr>
                                <td class="px-4 py-2 text-gray-500 font-mono">{{ $sbu->id }}</td>

                                <td class="px-4 py-2 font-medium">
                                    {{-- Highlight keyword pada nama --}}
                                    @if (request('search'))
                                        {!! preg_replace('/(' . preg_quote(request('search'), '/') . ')/i',
                                            '<mark class="bg-yellow-200 rounded px-0.5">$1</mark>',
                                            e($sbu->nama_sbu)) !!}
                                    @else
                                        {{ $sbu->nama_sbu }}
                                    @endif
                                </td>

                                <td class="px-4 py-2">
                                    @if (request('search'))
                                        {!! preg_replace('/(' . preg_quote(request('search'), '/') . ')/i',
                                            '<mark class="bg-yellow-200 rounded px-0.5">$1</mark>',
                                            e($sbu->penanggung_jawab)) !!}
                                    @else
                                        {{ $sbu->penanggung_jawab }}
                                    @endif
                                </td>

                                <td class="px-4 py-2">{{ $sbu->email ?? '-' }}</td>

                                <td class="px-4 py-2 text-center">
                                    <div class="flex flex-wrap gap-1 items-center justify-center">
                                        @php
                                            $provinsis = $sbu->provinsis;
                                            $showProv  = $provinsis->take(3);
                                        @endphp

                                        @foreach ($showProv as $p)
                                            <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-700 rounded-full">
                                                {{ $p->id }} - {{ $p->nama }}
                                            </span>
                                        @endforeach

                                        @if ($provinsis->count() > 3)
                                            <button type="button"
                                                    onclick="openModal({{ $sbu->id }})"
                                                    class="text-xs text-blue-600 underline hover:text-blue-800">
                                                +{{ $provinsis->count() - 3 }} lainnya
                                            </button>
                                        @endif

                                        {{-- Badge total --}}
                                        <span class="ml-1 text-xs text-gray-400">({{ $provinsis->count() }})</span>
                                    </div>
                                </td>

                                <td class="px-4 py-2">
                                    <div class="flex items-center gap-3">
                                        <!-- Detail -->
                                        <a href="{{ route('admin.sbu.show', $sbu) }}"
                                           class="text-blue-600 hover:text-blue-800" title="Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('admin.sbu.edit', $sbu) }}"
                                           class="text-yellow-600 hover:text-yellow-800" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                 viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M18.586 2.586a2 2 0 112.828 2.828L11 15l-4 1 1-4 10.586-10.414z"/>
                                            </svg>
                                        </a>

                                        <!-- Hapus -->
                                        <form action="{{ route('admin.sbu.destroy', $sbu) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus data SBU ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M10 11v6M14 11v6M9 7h6m2 0h-10l1-2h8l1 2z"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                                    <svg class="mx-auto mb-2 w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Tidak ada data SBU yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex items-center justify-between">
                <p class="text-sm text-gray-500">
                    Menampilkan {{ $sbus->firstItem() ?? 0 }}–{{ $sbus->lastItem() ?? 0 }}
                    dari {{ $sbus->total() }} data
                </p>
                <div>{{ $sbus->links() }}</div>
            </div>

        </div>
    </div>

    {{-- ═══════════════════════════════
         MODAL PROVINSI
    ═══════════════════════════════ --}}
    <div id="provinsiModal"
         class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Daftar Provinsi</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <ul id="modalProvinsiList" class="divide-y divide-gray-100 max-h-80 overflow-y-auto text-sm text-gray-700">
                <!-- Diisi via JS -->
            </ul>
            <div class="mt-4 text-right">
                <button onclick="closeModal()"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════
         JS
    ═══════════════════════════════ --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // ── Select2 pada provinsi ──
        $(document).ready(function () {
            $('#provinsiSelect').select2({
                placeholder: '-- Semua Provinsi --',
                allowClear: true,
                width: '220px',
            });

            // Auto-submit saat provinsi berubah
            $('#provinsiSelect').on('change', function () {
                $('#filterForm').submit();
            });
        });

        // ── Debounce search input ──
        let searchTimer = null;
        document.getElementById('searchInput').addEventListener('keyup', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                document.getElementById('filterForm').submit();
            }, 500);
        });

        // ── Auto-submit saat dropdown sort/min_wilayah berubah ──
        document.querySelectorAll('select[name="sort"], select[name="min_wilayah"]').forEach(function (el) {
            el.addEventListener('change', function () {
                document.getElementById('filterForm').submit();
            });
        });

        // ── Data provinsi untuk modal ──
        const provinsiData = @json(
            $sbus->mapWithKeys(function ($sbu) {
                return [
                    $sbu->id => $sbu->provinsis->map(
                        fn($p) => ['id' => $p->id, 'nama' => $p->nama]
                    )
                ];
            })
        );

        function openModal(sbuId) {
            const modal = document.getElementById('provinsiModal');
            const list  = document.getElementById('modalProvinsiList');
            list.innerHTML = '';

            provinsiData[sbuId].forEach((p, index) => {
                const li = document.createElement('li');
                li.className = 'py-2 px-1 flex items-center gap-2';
                li.innerHTML = `
                    <span class="text-xs font-mono text-gray-400 w-10 shrink-0">${p.id}</span>
                    <span>${p.nama}</span>
                `;
                list.appendChild(li);
            });

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('provinsiModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Close modal klik backdrop
        document.getElementById('provinsiModal').addEventListener('click', function (e) {
            if (e.target === this) closeModal();
        });
    </script>

</x-app-layout>