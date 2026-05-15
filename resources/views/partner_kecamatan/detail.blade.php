<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-lg sm:text-xl text-gray-800 tracking-tight">Detail Partner Kecamatan</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Informasi lengkap data partner</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6 px-3 sm:px-4 max-w-7xl mx-auto">
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl overflow-hidden">
            
            {{-- Header Card dengan Gradient --}}
            <div class="bg-gradient-to-r from-emerald-50 to-teal-50 px-4 sm:px-6 py-3 sm:py-4 border-b border-emerald-100 flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="text-xs sm:text-sm font-semibold text-emerald-700">Partner Information</span>
                </div>
                
                <div class="flex gap-2 w-full sm:w-auto">
                    <a href="{{ route('partner-kecamatan.edit', $partnerKecamatan) }}"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                        </svg>
                        Edit
                    </a>
                    <a href="{{ route('partner-kecamatan.index') }}"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>

            <div class="p-3 sm:p-6">
                
                {{-- Status Banner --}}
                <div class="mb-4 sm:mb-6">
                    @if($partnerKecamatan->status_partner === 'aktif')
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-green-500 rounded-full"></span>
                                <span class="text-xs sm:text-sm font-semibold text-green-700">Status Partner: Aktif</span>
                            </div>
                        </div>
                    @else
                        <div class="bg-gradient-to-r from-yellow-50 to-amber-50 border-l-4 border-yellow-500 rounded-lg sm:rounded-xl p-3 sm:p-4">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-yellow-500 rounded-full"></span>
                                <span class="text-xs sm:text-sm font-semibold text-yellow-700">Status Partner: Calon</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                    
                    {{-- LEFT COLUMN --}}
                    <div class="space-y-4">
                        {{-- Kode Partner --}}
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2 sm:mb-3 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Kode Partner Kecamatan
                            </h3>
                            <div class="text-gray-800 font-mono text-xs sm:text-sm break-all">{{ $partnerKecamatan->kode_partner ?? '-' }}</div>
                        </div>
                        
                        {{-- Wilayah --}}
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-blue-100">
                            <h3 class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-2 sm:mb-3 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Wilayah Operasional
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-3">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Provinsi</label>
                                    <div class="text-xs sm:text-sm font-semibold text-gray-800 break-words">{{ $partnerKecamatan->provinsi->nama ?? '-' }}</div>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Kabupaten</label>
                                    <div class="text-xs sm:text-sm font-semibold text-gray-800 break-words">{{ $partnerKecamatan->kabupaten->nama ?? '-' }}</div>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Kecamatan</label>
                                    <div class="text-xs sm:text-sm font-semibold text-gray-800 break-words">{{ $partnerKecamatan->kecamatan->nama ?? '-' }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- Informasi Perusahaan --}}
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2 sm:mb-3 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                Informasi Perusahaan
                            </h3>
                            <div class="space-y-2 sm:space-y-3">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Nama Perusahaan</label>
                                    <div class="text-xs sm:text-sm text-gray-800 font-medium break-words">{{ $partnerKecamatan->nama_perusahaan }}</div>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Tipe Partner</label>
                                    <div class="inline-flex px-2 sm:px-3 py-1 bg-purple-100 text-purple-700 rounded-lg text-xs font-medium">
                                        {{ ucfirst($partnerKecamatan->tipe) }}
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Keanggotaan</label>
                                    <div class="inline-flex px-2 sm:px-3 py-1 bg-indigo-100 text-indigo-700 rounded-lg text-xs font-medium">
                                        {{ $partnerKecamatan->keanggotaan->kode ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Informasi PIC --}}
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2 sm:mb-3 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Informasi PIC
                            </h3>
                            <div class="space-y-2 sm:space-y-3">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Nama PIC</label>
                                    <div class="text-xs sm:text-sm text-gray-800 font-medium break-words">{{ $partnerKecamatan->nama_pic }}</div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3">
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Email</label>
                                        <div class="text-xs sm:text-sm text-gray-800 flex items-center gap-1 break-all">
                                            <span class="break-words">{{ $partnerKecamatan->email ?? '-' }}</span>
                                            @if($partnerKecamatan->email)
                                            <button onclick="copyToClipboard('{{ $partnerKecamatan->email }}')" class="text-gray-400 hover:text-blue-500 transition flex-shrink-0">
                                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                                </svg>
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">No HP</label>
                                        <div class="text-xs sm:text-sm text-gray-800 flex items-center gap-1">
                                            <span class="break-words">{{ $partnerKecamatan->no_hp }}</span>
                                            <button onclick="copyToClipboard('{{ $partnerKecamatan->no_hp }}')" class="text-gray-400 hover:text-blue-500 transition flex-shrink-0">
                                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3">
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">No KTP</label>
                                        <div class="text-xs sm:text-sm text-gray-800 font-mono break-words">{{ $partnerKecamatan->no_ktp }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">No NPWP</label>
                                        <div class="text-xs sm:text-sm text-gray-800 font-mono break-words">{{ $partnerKecamatan->no_npwp }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- RIGHT COLUMN --}}
                    <div class="space-y-4">

                        {{-- Alamat & Lokasi --}}
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2 sm:mb-3 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Alamat & Lokasi
                            </h3>
                            <div class="space-y-2 sm:space-y-3">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Alamat Lengkap</label>
                                    <div class="text-xs sm:text-sm text-gray-800 break-words">{{ $partnerKecamatan->alamat }}</div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3">
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Latitude</label>
                                        <div class="text-xs sm:text-sm text-gray-800 font-mono break-words">{{ $partnerKecamatan->latitude ?? '-' }}</div>
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-0.5 sm:mb-1">Longitude</label>
                                        <div class="text-xs sm:text-sm text-gray-800 font-mono break-words">{{ $partnerKecamatan->longitude ?? '-' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Dokumentasi Foto --}}
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2 sm:mb-3 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Dokumentasi
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                @if($partnerKecamatan->upload_foto_ktp)
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Foto KTP</label>
                                    <div class="relative group">
                                        <img src="{{ asset('storage/' . $partnerKecamatan->upload_foto_ktp) }}"
                                             class="w-full h-32 sm:h-40 object-cover rounded-lg sm:rounded-xl shadow-md cursor-pointer hover:opacity-90 transition"
                                             onclick="showImageModal(this.src)"
                                             loading="lazy">
                                    </div>
                                </div>
                                @endif
                                
                                @if($partnerKecamatan->upload_foto_npwp)
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Foto NPWP</label>
                                    <img src="{{ asset('storage/' . $partnerKecamatan->upload_foto_npwp) }}"
                                         class="w-full h-32 sm:h-40 object-cover rounded-lg sm:rounded-xl shadow-md cursor-pointer hover:opacity-90 transition"
                                         onclick="showImageModal(this.src)"
                                         loading="lazy">
                                </div>
                                @endif
                                
                                @if($partnerKecamatan->upload_foto_pribadi)
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Foto Pribadi</label>
                                    <img src="{{ asset('storage/' . $partnerKecamatan->upload_foto_pribadi) }}"
                                         class="w-full h-32 sm:h-40 object-cover rounded-lg sm:rounded-xl shadow-md cursor-pointer hover:opacity-90 transition"
                                         onclick="showImageModal(this.src)"
                                         loading="lazy">
                                </div>
                                @endif
                                
                                @if($partnerKecamatan->upload_foto_kantor)
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Foto Kantor</label>
                                    <img src="{{ asset('storage/' . $partnerKecamatan->upload_foto_kantor) }}"
                                         class="w-full h-32 sm:h-40 object-cover rounded-lg sm:rounded-xl shadow-md cursor-pointer hover:opacity-90 transition"
                                         onclick="showImageModal(this.src)"
                                         loading="lazy">
                                </div>
                                @endif
                            </div>
                            
                            @if(!$partnerKecamatan->upload_foto_ktp && !$partnerKecamatan->upload_foto_npwp && !$partnerKecamatan->upload_foto_pribadi && !$partnerKecamatan->upload_foto_kantor)
                            <div class="text-center py-6 text-gray-400">
                                <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-xs sm:text-sm">Belum ada dokumentasi foto</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Modal untuk preview gambar --}}
    <div id="imageModal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50 p-4" onclick="closeImageModal()">
        <div class="relative max-w-4xl max-h-full" onclick="event.stopPropagation()">
            <img id="modalImage" src="" class="max-w-full max-h-[90vh] sm:max-h-screen rounded-xl shadow-2xl">
            <button onclick="closeImageModal()" class="absolute -top-10 sm:-top-12 right-0 sm:right-4 text-white bg-black/50 rounded-full p-2 hover:bg-black/70 transition">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <style>
        @media (max-width: 640px) {
            .break-words {
                word-break: break-word;
                overflow-wrap: break-word;
            }
        }
    </style>

    <script>
    function copyToClipboard(text) {
        // Fallback untuk mobile
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function() {
                showToast('Berhasil disalin: ' + text);
            }).catch(function(err) {
                fallbackCopy(text);
            });
        } else {
            fallbackCopy(text);
        }
    }

    function fallbackCopy(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.top = '0';
        textarea.style.left = '0';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        try {
            document.execCommand('copy');
            showToast('Berhasil disalin: ' + text);
        } catch (err) {
            alert('Gagal menyalin. Silakan copy manual: ' + text);
        }
        document.body.removeChild(textarea);
    }

    function showToast(message) {
        // Buat toast notification
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-4 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white px-4 py-2 rounded-lg text-sm z-50 animate-fade-in';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.remove();
        }, 2000);
    }

    function showImageModal(src) {
        const modal = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        modalImage.src = src;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeImageModal() {
        const modal = document.getElementById('imageModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });
    </script>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translate(-50%, 20px);
            }
            to {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }
        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }
    </style>
</x-app-layout>