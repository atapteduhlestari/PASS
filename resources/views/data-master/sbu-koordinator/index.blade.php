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
                    <h2 class="font-bold text-xl text-gray-800 tracking-tight">Data SBU Koordinator</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Kelola data SBU Koordinator wilayah</p>
                </div>
            </div>
        </div>
    </x-slot>

    {{-- Select2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    
    <style>
        .select2-container--default .select2-selection--single {
            height: 42px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 4px 12px;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            background-color: #f8fafc;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 8px;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #1e293b;
            line-height: 1.5;
        }
        .select2-container { width: 100% !important; }
        
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-fadeIn {
            animation: fadeIn 0.2s ease-out;
        }
    </style>

   {{-- Tombol Tambah SBU --}}
@if(auth()->user()->hasRole('admin_pusat') || auth()->user()->role === 'admin_pusat')
    <div class="px-6 pt-6 flex justify-end">
        <a href="{{ route('admin.sbu.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition-all shadow-md hover:shadow-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah SBU Baru
        </a>
    </div>
@endif

    <div class="py-6 px-4 max-w-7xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            
            {{-- Success Alert --}}
            @if (session('success'))
                <div class="m-6 mb-0 bg-gradient-to-r from-emerald-50 to-green-50 border-l-4 border-emerald-500 rounded-lg px-5 py-4">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-emerald-800 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            
            {{-- FILTER SECTION --}}
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-600 to-blue-800">
                <form method="GET" 
                      action="{{ auth()->user()->hasRole('admin_pusat') ? route('admin.sbu.index') : route('admin-proyek.sbu.index') }}" 
                      id="filterForm">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        {{-- Search --}}
                        <div>
                            <label class="block text-xs font-semibold text-white uppercase tracking-wide mb-1.5">
                                🔍 Cari SBU / PJ
                            </label>
                            <div class="relative">
                                <input type="text"
                                       name="search"
                                       value="{{ request('search') }}"
                                       placeholder="Ketik nama atau penanggung jawab..."
                                       id="searchInput"
                                       class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-300 focus:border-blue-300 outline-none transition-all">
                                <svg class="absolute left-3 top-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Provinsi --}}
                        <div>
                            <label class="block text-xs font-semibold text-white uppercase tracking-wide mb-1.5">
                                📍 Provinsi
                            </label>
                            <select name="provinsi_id" id="provinsiSelect" class="w-full bg-white border border-gray-200 rounded-xl text-sm py-2.5 px-3 focus:ring-2 focus:ring-blue-300">
                                <option value="">-- Semua Provinsi --</option>
                                @foreach ($allProvinsi as $prov)
                                    <option value="{{ $prov->id }}" {{ request('provinsi_id') == $prov->id ? 'selected' : '' }}>
                                        {{ $prov->id }} - {{ $prov->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Sort --}}
                        <div>
                            <label class="block text-xs font-semibold text-white uppercase tracking-wide mb-1.5">
                                📊 Urutkan
                            </label>
                            <select name="sort" class="w-full bg-white border border-gray-200 rounded-xl text-sm py-2.5 px-3 focus:ring-2 focus:ring-blue-300">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>📅 Terbaru</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>📅 Terlama</option>
                                <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>🔤 Nama A→Z</option>
                                <option value="nama_desc" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>🔤 Nama Z→A</option>
                                <option value="wilayah_asc" {{ request('sort') == 'wilayah_asc' ? 'selected' : '' }}>🗺️ Wilayah ↑</option>
                                <option value="wilayah_desc" {{ request('sort') == 'wilayah_desc' ? 'selected' : '' }}>🗺️ Wilayah ↓</option>
                            </select>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex gap-2 items-end">
                            <button type="submit" class="flex-1 bg-white border border-gray-300 hover:bg-gray-100 hover:border-gray-400 text-gray-700 px-4 py-2.5 rounded-xl text-sm font-medium flex items-center justify-center gap-2 transition-all shadow-sm hover:shadow-md">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                                </svg>
                                Filter
                            </button>
                            
                            @if (request()->hasAny(['search','provinsi_id','sort']))
                                <a href="{{ route('admin-proyek.sbu.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-xl text-sm font-medium flex items-center gap-2 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Active Filters Badges --}}
                    @php
                        $hasFilters = request()->hasAny(['search', 'provinsi_id']) || (request('sort') && request('sort') !== 'latest');
                    @endphp

                    @if($hasFilters)
                        <div class="flex flex-wrap gap-2 mt-4 pt-3 border-t border-white/20">
                            <span class="text-xs text-white/70 font-semibold">Filter aktif:</span>
                            
                            @if(request('search'))
                                <span class="inline-flex items-center gap-1.5 bg-blue-200 text-blue-800 rounded-full text-xs font-medium px-2.5 py-1">
                                    🔍 "{{ request('search') }}"
                                    <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}" class="hover:text-blue-900">&times;</a>
                                </span>
                            @endif
                            
                            @if(request('provinsi_id'))
                                @php $pNama = $allProvinsi->firstWhere('id', request('provinsi_id'))?->nama ?? request('provinsi_id'); @endphp
                                <span class="inline-flex items-center gap-1.5 bg-blue-200 text-blue-800 rounded-full text-xs font-medium px-2.5 py-1">
                                    📍 {{ $pNama }}
                                    <a href="{{ request()->fullUrlWithQuery(['provinsi_id' => null, 'page' => null]) }}" class="hover:text-blue-900">&times;</a>
                                </span>
                            @endif
                            
                            @if(request('sort') && request('sort') !== 'latest')
                                <span class="inline-flex items-center gap-1.5 bg-blue-200 text-blue-800 rounded-full text-xs font-medium px-2.5 py-1">
                                    📊 {{ request('sort') }}
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => null, 'page' => null]) }}" class="hover:text-blue-900">&times;</a>
                                </span>
                            @endif
                            
                            <span class="text-xs text-white/50 ml-1">— {{ $sbus->total() }} hasil</span>
                        </div>
                    @endif
                </form>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama SBU</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Penanggung Jawab</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[250px]">Wilayah</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($sbus as $sbu)
                            <tr class="hover:bg-blue-50/50 transition-colors duration-150">
                              <td class="px-6 py-4 text-sm font-mono text-gray-500">
    {{ ($sbus->currentPage() - 1) * $sbus->perPage() + $loop->iteration }}
</td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-gray-800">
                                        @if(request('search'))
                                            {!! preg_replace('/(' . preg_quote(request('search'), '/') . ')/i', '<mark class="bg-yellow-200 rounded px-0.5">$1</mark>', e($sbu->nama_sbu)) !!}
                                        @else
                                            {{ $sbu->nama_sbu }}
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    @if(request('search'))
                                        {!! preg_replace('/(' . preg_quote(request('search'), '/') . ')/i', '<mark class="bg-yellow-200 rounded px-0.5">$1</mark>', e($sbu->penanggung_jawab)) !!}
                                    @else
                                        {{ $sbu->penanggung_jawab }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $sbu->email ?? '-' }}</td>
                                <td class="px-6 py-4">
    <div class="space-y-1">
        @foreach ($sbu->provinsis as $p)
            <div class="text-sm text-gray-700">
                • {{ $p->nama }}
            </div>
        @endforeach
        <div class="text-xs text-gray-400 mt-1">
            Total: {{ $sbu->provinsis->count() }} provinsi
        </div>
    </div>
</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        {{-- Detail --}}
                                        <a href="{{ auth()->user()->hasRole('admin_pusat') ? route('admin.sbu.show', $sbu) : route('admin-proyek.sbu.show', $sbu) }}" 
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-sm font-medium transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Detail
                                        </a>

                                        {{-- Edit & Delete (hanya admin pusat) --}}
                                        @if(auth()->user()->hasRole('admin_pusat') || auth()->user()->role === 'admin_pusat')
                                            <a href="{{ route('admin.sbu.edit', $sbu) }}" 
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg text-sm font-medium transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.586 2.586a2 2 0 112.828 2.828L11 15l-4 1 1-4 10.586-10.414z"/>
                                                </svg>
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.sbu.destroy', $sbu) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus SBU ini? Data yang dihapus tidak dapat dikembalikan.')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg text-sm font-medium transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11v6M14 11v6M9 7h6m2 0h-10l1-2h8l1 2z"/>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <svg class="mx-auto mb-4 w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-gray-400 font-medium">Tidak ada data SBU yang sesuai filter</p>
                                    <p class="text-gray-300 text-sm mt-1">Coba ubah kata kunci atau reset filter</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-sm text-gray-500">
                    Menampilkan <span class="font-medium">{{ $sbus->firstItem() ?? 0 }}</span> - 
                    <span class="font-medium">{{ $sbus->lastItem() ?? 0 }}</span> 
                    dari <span class="font-medium">{{ $sbus->total() }}</span> data
                </p>
                <div>
                    {{ $sbus->links() }}
                </div>
            </div>

        </div>
    </div>

    {{-- MODAL PROVINSI --}}
    <div id="provinsiModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden animate-fadeIn">
            <div class="flex justify-between items-center px-6 py-4 border-b bg-gradient-to-r from-blue-600 to-blue-700">
                <h3 class="text-lg font-semibold text-white">📍 Daftar Provinsi</h3>
                <button onclick="closeModal()" class="text-white/80 hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <ul id="modalProvinsiList" class="divide-y divide-gray-100 max-h-96 overflow-y-auto">
                <!-- Diisi via JS -->
            </ul>
            <div class="px-6 py-4 border-t bg-gray-50 text-right">
                <button onclick="closeModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-xl text-sm font-medium transition-all">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- JS --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#provinsiSelect').select2({
                placeholder: '-- Semua Provinsi --',
                allowClear: true,
                width: '100%',
            });
            
            $('#provinsiSelect').on('change', function() {
                $('#filterForm').submit();
            });
        });

        // Debounce search
        let searchTimer = null;
        document.getElementById('searchInput').addEventListener('keyup', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                document.getElementById('filterForm').submit();
            }, 500);
        });

        // Auto submit sort
        document.querySelectorAll('select[name="sort"]').forEach(function(el) {
            el.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });

        // Data provinsi untuk modal
        const provinsiData = @json(
            $sbus->mapWithKeys(function ($sbu) {
                return [$sbu->id => $sbu->provinsis->map(fn($p) => ['id' => $p->id, 'nama' => $p->nama])];
            })
        );

        function openModal(sbuId) {
            const modal = document.getElementById('provinsiModal');
            const list = document.getElementById('modalProvinsiList');
            list.innerHTML = '';
            
            if (provinsiData[sbuId]) {
                provinsiData[sbuId].forEach((p) => {
                    const li = document.createElement('li');
                    li.className = 'px-6 py-3 flex items-center gap-3 hover:bg-gray-50 transition';
                    li.innerHTML = `
                        <span class="text-xs font-mono text-gray-400 bg-gray-100 px-2 py-1 rounded">${p.id}</span>
                        <span class="text-gray-700">${p.nama}</span>
                    `;
                    list.appendChild(li);
                });
            }
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('provinsiModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('provinsiModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</x-app-layout>