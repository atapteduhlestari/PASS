<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-lg sm:text-xl text-gray-800 tracking-tight">Detail Customer</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Informasi lengkap data customer</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6 px-3 sm:px-4 max-w-5xl mx-auto">
        <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl overflow-hidden">

            <div id="activeSoWarning" class="bg-red-50 border-l-4 border-red-400 p-2 sm:p-3 mb-3 sm:mb-4 rounded hidden mx-3 sm:mx-0">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-xs sm:text-sm text-red-700">Customer memiliki Sales Order aktif!</span>
                </div>
                <p class="text-xs text-red-600 mt-1" id="activeSoList"></p>
                <p class="text-xs text-red-600 mt-1">Tidak dapat transfer sampai SO selesai atau dibatalkan.</p>
            </div>
            
            {{-- Header Card dengan Gradient --}}
            <div class="bg-gradient-to-r from-gray-50 to-white px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="text-xs sm:text-sm font-semibold text-gray-600">Customer Information</span>
                </div>
                
                <div class="flex gap-2 w-full sm:w-auto">
                    @if(auth()->user()->hasRole('admin_pusat') || auth()->user()->hasRole('sbu_koordinator'))
                        <button type="button" 
                                onclick="openTransferModal()"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                            <span class="hidden sm:inline">Transfer Customer</span>
                            <span class="sm:hidden">Transfer</span>
                        </button>
                    @endif
                    
                    <a href="{{ route('customers.edit', $customer) }}"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                        </svg>
                        <span class="hidden sm:inline">Edit</span>
                        <span class="sm:hidden">Edit</span>
                    </a>
                    
                    <a href="{{ route('customers.index') }}"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold transition-all shadow-md hover:shadow-lg">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span class="hidden sm:inline">Kembali</span>
                        <span class="sm:hidden">Back</span>
                    </a>
                </div>
            </div>

            <div class="p-3 sm:p-6">
                
                {{-- INFORMASI PARTNER --}}
                <div class="mb-4 sm:mb-6">
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2 sm:mb-3 flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Informasi Partner
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Nama Partner
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 font-medium break-words">{{ $customer->partner->nama_perusahaan }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                SBU Koordinator
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 font-medium break-words">{{ $customer->sbuKoordinator->nama_sbu }}</div>
                        </div>
                    </div>
                </div>

                {{-- INFORMASI CUSTOMER --}}
                <div class="mb-4 sm:mb-6">
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2 sm:mb-3 flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Data Customer
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Nama Perusahaan
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 font-medium break-words">{{ $customer->company_name }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Nama Customer
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 font-medium break-words">{{ $customer->customer_name }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Tanggal Lahir
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 font-medium break-words">{{ $customer->tgl_lahir }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Kategori
                            </label>
                            <div class="inline-flex px-2 sm:px-3 py-0.5 sm:py-1 bg-blue-100 text-blue-700 rounded-lg text-xs sm:text-sm font-medium">
                                {{ $customer->customerType->category }}
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Tipe Kategori
                            </label>
                            <div class="inline-flex px-2 sm:px-3 py-0.5 sm:py-1 bg-purple-100 text-purple-700 rounded-lg text-xs sm:text-sm font-medium">
                                {{ $customer->customerType->name }}
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Email
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 flex items-center gap-2 break-all">
                                <span class="break-words">{{ $customer->email }}</span>
                                <button onclick="copyToClipboard('{{ $customer->email }}')" class="text-gray-400 hover:text-blue-500 transition flex-shrink-0">
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                No. HP
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 flex items-center gap-2">
                                <span class="break-words">{{ $customer->phone }}</span>
                                <button onclick="copyToClipboard('{{ $customer->phone }}')" class="text-gray-400 hover:text-blue-500 transition flex-shrink-0">
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                NPWP
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 flex items-center gap-2">
                                <span class="font-mono break-words">{{ $customer->npwp ?: '-' }}</span>
                                @if($customer->npwp)
                                <button onclick="copyToClipboard('{{ $customer->npwp }}')" class="text-gray-400 hover:text-blue-500 transition flex-shrink-0">
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </div>
                        <div class="sm:col-span-2 bg-gray-50 rounded-lg sm:rounded-xl p-3 sm:p-4 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                                Alamat
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 break-words">{{ $customer->address }}</div>
                        </div>
                    </div>
                </div>

                {{-- PETA LOKASI --}}
                <div>
                    <h3 class="text-xs sm:text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2 sm:mb-3 flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Lokasi Customer
                    </h3>
                    <div class="bg-gray-100 rounded-lg sm:rounded-xl overflow-hidden">
                        <div id="map" style="height: 250px; width: 100%;"></div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-4 mt-3 sm:mt-4">
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-2 sm:p-3 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-0.5 sm:mb-1">
                                Latitude
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 font-mono break-words">{{ $customer->latitude ?? '-' }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-2 sm:p-3 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-0.5 sm:mb-1">
                                Longitude
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 font-mono break-words">{{ $customer->longitude ?? '-' }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg sm:rounded-xl p-2 sm:p-3 border border-gray-100">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-0.5 sm:mb-1">
                                Alamat Maps
                            </label>
                            <div class="text-xs sm:text-sm text-gray-800 break-words">{{ $customer->maps_address ?? '-' }}</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Modal Transfer Customer --}}
    <div id="transferModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-xl sm:rounded-2xl w-full max-w-md mx-4 overflow-hidden shadow-2xl">
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-4 sm:px-6 py-3 sm:py-4 flex justify-between items-center">
                <h3 class="text-white font-semibold text-base sm:text-lg">Transfer Customer</h3>
                <button onclick="closeTransferModal()" class="text-white hover:text-gray-200">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <div class="p-4 sm:p-6">
                <form id="transferForm">
                    <div class="mb-3 sm:mb-4">
                        <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1 sm:mb-2">
                            Pilih Partner Tujuan
                        </label>
                        <select id="target_partner_id" class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="">-- Loading partner --</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1 sm:mt-2">
                            * Hanya menampilkan partner yang berada di wilayah yang sama
                        </p>
                    </div>
                    
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-2 sm:p-3 mb-3 sm:mb-4 rounded">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span class="text-xs sm:text-sm text-yellow-700">Informasi</span>
                        </div>
                        <p class="text-xs text-yellow-600 mt-1">
                            Customer akan dipindahkan ke partner baru. Semua data customer akan tetap sama.
                        </p>
                    </div>
                    
                    <div class="flex justify-end gap-2 sm:gap-3 mt-4 sm:mt-6">
                        <button type="button" onclick="closeTransferModal()" 
                                class="px-3 sm:px-4 py-1.5 sm:py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-xs sm:text-sm transition">
                            Batal
                        </button>
                        <button type="button" onclick="submitTransfer()" 
                                class="px-3 sm:px-4 py-1.5 sm:py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs sm:text-sm transition">
                            Transfer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- LEAFLET CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        /* Mobile optimizations */
        @media (max-width: 640px) {
            .leaflet-control-zoom {
                bottom: 10px;
                right: 10px;
                top: auto;
            }
            .leaflet-popup-content {
                font-size: 12px;
            }
            .break-words {
                word-break: break-word;
                overflow-wrap: break-word;
            }
        }
        
        /* Better touch targets */
        @media (max-width: 640px) {
            button, 
            a,
            [role="button"],
            select,
            input[type="submit"],
            .leaflet-control-zoom a {
                min-height: 44px;
            }
            
            select,
            input,
            textarea {
                font-size: 16px !important;
            }
        }
    </style>

    <script>
    // Fungsi copy ke clipboard dengan fallback
    function copyToClipboard(text) {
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
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-4 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white px-3 py-2 rounded-lg text-xs sm:text-sm z-50 animate-fade-in';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.remove();
        }, 2000);
    }

    // Leaflet Map dengan kontrol responsif
    let lat = {{ $customer->latitude ?? -6.2088 }};
    let lng = {{ $customer->longitude ?? 106.8456 }};

    let map = L.map('map').setView([lat, lng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Marker dengan popup
    let marker = L.marker([lat, lng]).addTo(map);
    
    let popupContent = `<div class="text-center">
        <strong class="text-xs sm:text-sm">📍 Lokasi Customer</strong><br>
        <span class="text-xs text-gray-600">{{ $customer->company_name }}</span><br>
        @if($customer->maps_address)
            <span class="text-xs text-gray-500">{{ $customer->maps_address }}</span>
        @endif
    </div>`;
    
    marker.bindPopup(popupContent).openPopup();
    
    // Adjust map on window resize
    window.addEventListener('resize', function() {
        setTimeout(function() {
            map.invalidateSize();
        }, 100);
    });
    </script>
    
    <script>
    let currentCustomerId = {{ $customer->id }};
    let currentPartnerId = {{ $customer->partner_id }};
    let currentWilayahId = '{{ $customer->partner->kabupaten_id ?? '' }}';
    
    // Buka modal transfer
    async function openTransferModal() {
        const modal = document.getElementById('transferModal');
        if (modal) {
            // 🔥 CEK DULU APAKAH CUSTOMER MEMILIKI SO AKTIF
            const checkResponse = await fetch(`/api/customer/${currentCustomerId}/has-active-so`);
            const checkResult = await checkResponse.json();
            
            if (checkResult.has_active_so) {
                document.getElementById('activeSoWarning').classList.remove('hidden');
                document.getElementById('activeSoList').innerHTML = `SO: ${checkResult.so_numbers.join(', ')}`;
                // Nonaktifkan tombol transfer
                const transferBtn = document.querySelector('#transferModal .bg-blue-600');
                if (transferBtn) {
                    transferBtn.disabled = true;
                    transferBtn.classList.add('opacity-50', 'cursor-not-allowed');
                }
            } else {
                document.getElementById('activeSoWarning').classList.add('hidden');
                const transferBtn = document.querySelector('#transferModal .bg-blue-600');
                if (transferBtn) {
                    transferBtn.disabled = false;
                    transferBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
                loadTargetPartners();
            }
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }
    
    // Tutup modal transfer
    function closeTransferModal() {
        const modal = document.getElementById('transferModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
    
    // Load partner yang satu wilayah
    async function loadTargetPartners() {
        const select = document.getElementById('target_partner_id');
        select.innerHTML = '<option value="">-- Memuat data --</option>';
        
        try {
            const response = await fetch(`/api/partners-by-wilayah/${currentWilayahId}?exclude_partner=${currentPartnerId}`);
            const result = await response.json();
            
            select.innerHTML = '<option value="">-- Pilih Partner Tujuan --</option>';
            
            if (result.success && result.data.length > 0) {
                result.data.forEach(partner => {
                    const option = document.createElement('option');
                    option.value = partner.id;
                    option.textContent = `${partner.kode_partner || ''} - ${partner.nama_perusahaan}`;
                    select.appendChild(option);
                });
            } else {
                select.innerHTML = '<option value="">Tidak ada partner di wilayah yang sama</option>';
                select.disabled = true;
            }
        } catch (error) {
            console.error('Error loading partners:', error);
            select.innerHTML = '<option value="">Gagal memuat data</option>';
        }
    }
    
    // Submit transfer
    async function submitTransfer() {
        const targetPartnerId = document.getElementById('target_partner_id').value;
        
        if (!targetPartnerId) {
            showToast('Pilih partner tujuan terlebih dahulu!');
            return;
        }
        
        if (!confirm('Yakin ingin memindahkan customer ini ke partner lain?')) {
            return;
        }
        
        // 🔥 CEK APAKAH CUSTOMER MEMILIKI SALES ORDER YANG AKTIF
        try {
            const checkResponse = await fetch(`/api/customer/${currentCustomerId}/has-active-so`);
            const checkResult = await checkResponse.json();
            
            if (checkResult.has_active_so) {
                showToast(`Tidak dapat transfer. Customer masih memiliki Sales Order aktif: ${checkResult.so_numbers.join(', ')}`);
                return;
            }
        } catch (error) {
            console.error('Error checking active SO:', error);
            showToast('Gagal mengecek status Sales Order. Silakan coba lagi.');
            return;
        }
        
        // Proses transfer
        try {
            const response = await fetch('/customers/transfer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    customer_id: currentCustomerId,
                    target_partner_id: targetPartnerId
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                showToast('Customer berhasil ditransfer!');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showToast(result.message || 'Gagal transfer customer');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Terjadi kesalahan saat transfer');
        }
    }

    // Animation styles
    const style = document.createElement('style');
    style.textContent = `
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
    `;
    document.head.appendChild(style);
    </script>
</x-app-layout>