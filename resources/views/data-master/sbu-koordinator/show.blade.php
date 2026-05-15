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
                    <h2 class="font-bold text-xl text-gray-800 tracking-tight">Detail SBU Koordinator</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Informasi lengkap data SBU Koordinator</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 px-4 max-w-5xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            
            {{-- Header Card dengan Gradient --}}
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-white">{{ $sbu->nama_sbu }}</h1>
                    </div>
                    @if(auth()->user()->hasRole('admin_pusat') || auth()->user()->isAdmin())
                    <div class="flex gap-3">
                        <a href="{{ route('admin.sbu.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur hover:bg-white/30 text-white rounded-xl text-sm font-semibold transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Kembali
                        </a>
                        <a href="{{ route('admin.sbu.edit', $sbu) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                            </svg>
                            Edit
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <div class="p-6">
                
                {{-- INFORMASI SBU --}}
                <div class="mb-8">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Informasi SBU
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Penanggung Jawab</label>
                            <div class="text-gray-800 font-medium">{{ $sbu->penanggung_jawab }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Email</label>
                            <div class="text-gray-800 flex items-center gap-2">
                                {{ $sbu->email ?? '-' }}
                                @if($sbu->email)
                                <button onclick="copyToClipboard('{{ $sbu->email }}')" class="text-gray-400 hover:text-blue-500 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">No. Telp</label>
                            <div class="text-gray-800 flex items-center gap-2">
                                {{ $sbu->telp ?? '-' }}
                                @if($sbu->telp)
                                <button onclick="copyToClipboard('{{ $sbu->telp }}')" class="text-gray-400 hover:text-blue-500 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </div>
                        <div class="md:col-span-2 bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Alamat</label>
                            <div class="text-gray-800">{{ $sbu->alamat ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                {{-- WILAYAH KOORDINATOR --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Wilayah Koordinator
                    </h3>

                    <div class="space-y-4">
                        @forelse ($sbu->provinsis as $provinsi)
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100 overflow-hidden">
                                {{-- Provinsi Header --}}
                                <div class="px-5 py-3 bg-blue-100/50 border-b border-blue-100 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <h4 class="font-bold text-blue-800">
                                            {{ $provinsi->nama }}
                                            <span class="text-xs text-gray-500 font-normal ml-1">(ID: {{ $provinsi->id }})</span>
                                        </h4>
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-blue-200 text-blue-800 rounded-full text-xs font-semibold">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        Total Partner: {{ $provinsi->partners_count ?? 0 }}
                                    </span>
                                </div>

                                {{-- Kabupaten List --}}
                                <div class="p-4">
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                                        @forelse ($provinsi->kabupatens as $kabupaten)
                                            @php
                                                $hasPartner = isset($kabupaten->partners_count) && $kabupaten->partners_count > 0;
                                                $user = auth()->user();
                                                $isAuthorized = $user && ($user->hasRole('admin_pusat') || $user->hasRole('sbu_koordinator') || $user->role === 'admin_pusat' || $user->role === 'sbu_koordinator');
                                                
                                                $filterUrl = route('partners.index', [
                                                    'sbu_id' => $sbu->id,
                                                    'provinsi_id' => $provinsi->id,
                                                    'kabupaten_id' => $kabupaten->id
                                                ]);
                                            @endphp

                                            @if($isAuthorized)
                                                <a href="{{ $filterUrl }}" 
                                                   class="group flex items-center justify-between p-3 rounded-xl border {{ $hasPartner ? 'bg-green-50 border-green-200 hover:bg-green-100' : 'bg-white border-gray-200 hover:bg-gray-50' }} transition-all duration-200 hover:shadow-md">
                                                    <span class="text-sm font-medium {{ $hasPartner ? 'text-green-800' : 'text-gray-700' }}">
                                                        {{ $kabupaten->nama }}
                                                    </span>
                                                    @if($hasPartner)
                                                        <span class="flex items-center gap-1 text-xs font-semibold text-green-700 bg-green-200 px-2 py-1 rounded-lg">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            </svg>
                                                            {{ $kabupaten->partners_count }}
                                                        </span>
                                                    @else
                                                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-lg">
                                                            Belum ada partner
                                                        </span>
                                                    @endif
                                                </a>
                                            @else
                                                <div class="flex items-center justify-between p-3 rounded-xl border {{ $hasPartner ? 'bg-green-50 border-green-200' : 'bg-white border-gray-200' }} opacity-60 cursor-not-allowed">
                                                    <span class="text-sm font-medium {{ $hasPartner ? 'text-green-800' : 'text-gray-700' }}">
                                                        {{ $kabupaten->nama }}
                                                    </span>
                                                    @if($hasPartner)
                                                        <span class="flex items-center gap-1 text-xs font-semibold text-green-700 bg-green-200 px-2 py-1 rounded-lg">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            </svg>
                                                            {{ $kabupaten->partners_count }}
                                                        </span>
                                                    @else
                                                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-lg">
                                                            Belum ada partner
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        @empty
                                            <div class="text-gray-500 italic text-sm col-span-full py-4 text-center">
                                                Belum ada data kabupaten/kota
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <svg class="mx-auto w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p>Belum ada data provinsi</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            alert('Berhasil disalin: ' + text);
        }).catch(function(err) {
            console.error('Gagal menyalin: ', err);
            alert('Gagal menyalin. Silakan copy manual.');
        });
    }
    </script>
</x-app-layout>