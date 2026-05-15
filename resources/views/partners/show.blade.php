{{-- STYLE UNTUK ANIMASI --}}
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fadeInUp {
        animation: fadeInUp 0.3s ease-out forwards;
    }
</style>
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-fadeInUp {
        animation: fadeInUp 0.3s ease-out forwards;
    }
    
    /* Pastikan map container tidak mengganggu modal */
    #map {
        z-index: 1;
    }
    
    /* Leaflet map control lebih rendah dari modal */
    .leaflet-control-container {
        z-index: 1 !important;
    }
    
    .leaflet-top,
    .leaflet-bottom {
        z-index: 1 !important;
    }
</style>
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 tracking-tight">Detail Partner</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Informasi lengkap data partner</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 px-4 max-w-7xl mx-auto">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            
            {{-- Header Card dengan Gradient --}}
            <div class="bg-gradient-to-r from-emerald-600 to-teal-700 px-6 py-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-white">{{ $partner->nama_perusahaan }}    <div class="flex items-center gap-3">
                <span class="px-3 py-1.5 bg-gray-100 rounded-lg text-xs font-mono text-gray-600 mt-1">
                    Kode: {{ $partner->kode_partner ?? '-' }}
                </span>
            </div></h1>
                    </div>
                     @if(auth()->user()->hasRole('admin_pusat'))
                   <div class="flex gap-3">
    <a href="{{ route('partners.index') }}" 
       class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur hover:bg-white/30 text-white rounded-xl text-sm font-semibold transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
    
    {{-- Hanya Admin Pusat yang Bisa Lihat Tombol Edit --}}
   
    <a href="{{ route('partners.edit', $partner) }}" 
       class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-sm font-semibold transition-all shadow-md hover:shadow-lg">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
        </svg>
        Edit
    </a>
    @endif
</div>
                    </div>
                </div>
            </div>

            <div class="p-6">
                
                {{-- STATUS BANNER --}}
                @php
                    $statusColor = $partner->status_partner == 'aktif' 
                        ? 'bg-green-50 border-green-200 text-green-700' 
                        : 'bg-yellow-50 border-yellow-200 text-yellow-700';
                    $statusIcon = $partner->status_partner == 'aktif' 
                        ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                        : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>';
                @endphp
                <div class="rounded-xl border {{ $statusColor }} p-4 mb-6 flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $statusIcon !!}
                    </svg>
                    <span class="text-sm font-medium">Status Partner:</span>
                    <span class="text-sm font-bold uppercase">{{ $partner->status_partner }}</span>
                </div>

                {{-- INFORMASI PARTNER --}}
                <div class="mb-8">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Informasi Partner
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Nama Perusahaan</label>
                            <div class="text-gray-800 font-medium">{{ $partner->nama_perusahaan }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">SBU Koordinator</label>
                            <div class="text-gray-800 font-medium">{{ $partner->sbuKoordinator->nama_sbu ?? '-' }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Keanggotaan</label>
                            <div class="inline-flex px-3 py-1 bg-purple-100 text-purple-700 rounded-lg text-sm font-medium">
                                {{ $partner->keanggotaan->kode ?? '-' }}
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Wilayah</label>
                            <div class="text-gray-800">
                                {{ $partner->provinsi->nama ?? '-' }} / {{ $partner->kabupaten->nama ?? '-' }}
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Email</label>
                            <div class="text-gray-800 flex items-center gap-2">
                                {{ $partner->email }}
                                <button onclick="copyToClipboard('{{ $partner->email }}')" class="text-gray-400 hover:text-blue-500 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">No HP</label>
                            <div class="text-gray-800 flex items-center gap-2">
                                {{ $partner->no_hp }}
                                <button onclick="copyToClipboard('{{ $partner->no_hp }}')" class="text-gray-400 hover:text-blue-500 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="md:col-span-2 bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Alamat</label>
                            <div class="text-gray-800">{{ $partner->alamat }}</div>
                        </div>
                    </div>
                </div>

                {{-- DATA PIC --}}
                <div class="mb-8">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Data PIC
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Nama PIC</label>
                            <div class="text-gray-800 font-medium">{{ $partner->nama_pic }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">No KTP</label>
                            <div class="text-gray-800 font-mono text-sm">{{ $partner->no_ktp }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">No NPWP</label>
                            <div class="text-gray-800 font-mono text-sm">{{ $partner->no_npwp }}</div>
                        </div>
                    </div>
                </div>

                {{-- DATA KONTRAK --}}
                @if($partner->status_partner === 'aktif')
                <div class="mb-8">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Data Kontrak
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Nomor Kontrak</label>
                            <div class="text-gray-800 font-medium">{{ $partner->nomor_kontrak ?? '-' }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Mulai Bergabung</label>
                            <div class="text-gray-800">{{ $partner->mulai_bergabung ? $partner->mulai_bergabung->format('d M Y') : '-' }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Masa Berlaku (Dari)</label>
                            <div class="text-gray-800">{{ $partner->masa_berlaku_kontrak_dari ? $partner->masa_berlaku_kontrak_dari->format('d M Y') : '-' }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Masa Berlaku (Sampai)</label>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-gray-800 font-medium">{{ $partner->masa_berlaku_kontrak_sampai ? $partner->masa_berlaku_kontrak_sampai->format('d M Y') : '-' }}</span>
                                @php
                                    $sisaHari = null;
                                    $warnaBadge = '';
                                    $today = \Carbon\Carbon::today();
                                    $endDate = $partner->masa_berlaku_kontrak_sampai ? \Carbon\Carbon::parse($partner->masa_berlaku_kontrak_sampai) : null;
                                    
                                    if ($endDate) {
                                        if ($today > $endDate) {
                                            $sisaHari = $today->diffInDays($endDate);
                                            $warnaBadge = 'bg-red-100 text-red-700';
                                        } else {
                                            $sisaHari = $today->diffInDays($endDate);
                                            $warnaBadge = $sisaHari <= 30 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700';
                                        }
                                    }
                                @endphp
                                @if($sisaHari !== null)
                                    <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold {{ $warnaBadge }}">
                                        @if($today > $endDate)
                                            Expired -{{ $sisaHari }} hari
                                        @else
                                            Sisa {{ $sisaHari }} hari
                                        @endif
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

               {{-- DOKUMEN FOTO --}}
<div class="mb-8">
    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Dokumen
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @php
            $fotoFields = [
                'upload_foto_ktp' => 'KTP',
                'upload_foto_npwp' => 'NPWP',
                'upload_foto_pribadi' => 'Pribadi',
                'upload_foto_kantor' => 'Kantor',
            ];
        @endphp
        @foreach($fotoFields as $field => $label)
        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-center">
            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">{{ $label }}</label>
            @if($partner->$field)
                <button type="button" 
                        onclick="openImageModal('{{ asset('storage/'.$partner->$field) }}', '{{ $label }}')"
                        class="block w-full focus:outline-none">
                    <img src="{{ asset('storage/'.$partner->$field) }}" 
                         class="w-full h-28 object-cover rounded-lg border hover:opacity-80 transition cursor-pointer">
                </button>
            @else
                <div class="w-full h-28 bg-gray-100 rounded-lg border flex items-center justify-center">
                    <span class="text-xs text-gray-400">-</span>
                </div>
            @endif
        </div>
        @endforeach
    </div>
</div>

{{-- MODAL POPUP GAMBAR --}}
<div id="imageModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm transition-all duration-300" 
     onclick="closeImageModalOnBackdrop(event)">
    <div class="relative max-w-4xl w-full mx-4 animate-fadeInUp">
        {{-- Modal Content --}}
        <div class="relative bg-white rounded-2xl shadow-2xl overflow-hidden">
            {{-- Header Modal --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 id="modalTitle" class="text-lg font-semibold text-gray-800">Dokumen</h3>
                        <p id="modalSubtitle" class="text-xs text-gray-500">Klik di luar gambar untuk menutup</p>
                    </div>
                </div>
                <button onclick="closeImageModal()" 
                        class="p-2 hover:bg-gray-100 rounded-xl transition-all duration-200 group">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            {{-- Body Modal - Gambar --}}
            <div class="p-6 bg-gray-900/5 flex items-center justify-center min-h-[400px]">
                <img id="modalImage" src="" alt="Dokumen" class="max-w-full max-h-[70vh] object-contain rounded-lg shadow-lg">
            </div>
            
            {{-- Footer Modal --}}
            <div class="flex items-center justify-between px-6 py-4 border-t border-gray-100 bg-gray-50">
                <div class="text-xs text-gray-500">
                    <span id="imageLabel" class="font-medium"></span>
                </div>
                <div class="flex gap-2">
                    <a id="downloadLink" href="#" download 
                       class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-all duration-200 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download
                    </a>
                    <button onclick="closeImageModal()" 
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl transition-all duration-200">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

                {{-- MAP --}}
                @if($partner->latitude && $partner->longitude)
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Lokasi
                    </h3>
                    <div class="bg-gray-100 rounded-xl overflow-hidden">
                        <div id="map" class="w-full h-80"></div>
                    </div>
                    <div class="flex gap-4 mt-3 text-xs text-gray-500">
                        <span class="bg-gray-50 px-3 py-1 rounded-lg">Lat: {{ $partner->latitude }}</span>
                        <span class="bg-gray-50 px-3 py-1 rounded-lg">Lng: {{ $partner->longitude }}</span>
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            alert('Berhasil disalin: ' + text);
        }).catch(function(err) {
            console.error('Gagal menyalin: ', err);
            alert('Gagal menyalin. Silakan copy manual.');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        @if($partner->latitude && $partner->longitude)
            const lat = parseFloat("{{ $partner->latitude }}");
            const lng = parseFloat("{{ $partner->longitude }}");

            const map = L.map('map').setView([lat, lng], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            L.marker([lat, lng]).addTo(map)
                .bindPopup(`
                    <div class="text-center">
                        <strong>{{ $partner->nama_perusahaan }}</strong><br>
                        <span class="text-xs">{{ $partner->alamat }}</span>
                    </div>
                `)
                .openPopup();
        @endif
    });
    </script>
    {{-- SCRIPT JAVASCRIPT --}}
<script>
    function openImageModal(imageUrl, label) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const modalTitle = document.getElementById('modalTitle');
        const imageLabel = document.getElementById('imageLabel');
        const downloadLink = document.getElementById('downloadLink');
        
        // Set gambar dan label
        modalImage.src = imageUrl;
        modalTitle.textContent = label;
        imageLabel.textContent = label;
        
        // Set link download
        downloadLink.href = imageUrl;
        
        // Tampilkan modal dengan efek
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
        
        // OPSIONAL: Nonaktifkan interaksi map sementara (biar tidak kebuka)
        const mapElement = document.getElementById('map');
        if (mapElement && mapElement._leaflet_id) {
            mapElement.style.pointerEvents = 'none';
        }
    }
    
    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        
        // Reset gambar
        const modalImage = document.getElementById('modalImage');
        modalImage.src = '';
        
        // Restore body scroll
        document.body.style.overflow = 'auto';
        
        // Aktifkan kembali interaksi map
        const mapElement = document.getElementById('map');
        if (mapElement && mapElement._leaflet_id) {
            mapElement.style.pointerEvents = 'auto';
        }
    }
    
    function closeImageModalOnBackdrop(event) {
        // Tutup modal jika klik pada backdrop (bukan modal content)
        if (event.target === event.currentTarget) {
            closeImageModal();
        }
    }
    
    // Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const modal = document.getElementById('imageModal');
            if (modal && !modal.classList.contains('hidden')) {
                closeImageModal();
            }
        }
    });
</script>
    {{-- SCRIPT JAVASCRIPT --}}
<script>
    function openImageModal(imageUrl, label) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const modalTitle = document.getElementById('modalTitle');
        const modalSubtitle = document.getElementById('modalSubtitle');
        const imageLabel = document.getElementById('imageLabel');
        const downloadLink = document.getElementById('downloadLink');
        
        // Set gambar dan label
        modalImage.src = imageUrl;
        modalTitle.textContent = label;
        imageLabel.textContent = label;
        modalSubtitle.textContent = 'Klik di luar gambar untuk menutup';
        
        // Set link download
        downloadLink.href = imageUrl;
        
        // Tampilkan modal dengan efek
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
    }
    
    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        
        // Reset gambar
        const modalImage = document.getElementById('modalImage');
        modalImage.src = '';
        
        // Restore body scroll
        document.body.style.overflow = 'auto';
    }
    
    function closeImageModalOnBackdrop(event) {
        // Tutup modal jika klik pada backdrop (bukan modal content)
        if (event.target === event.currentTarget) {
            closeImageModal();
        }
    }
    
    // Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const modal = document.getElementById('imageModal');
            if (modal && !modal.classList.contains('hidden')) {
                closeImageModal();
            }
        }
    });
</script>
</x-app-layout>