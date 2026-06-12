<!-- =================== CREATE BLADE =================== -->
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                        {{ __('Tambah Customer Baru') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Formulir pendaftaran customer</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-3 sm:py-6 px-2 sm:px-4">
        <div class="bg-white shadow rounded-lg sm:rounded-xl p-4 sm:p-6 max-w-5xl mx-auto">

            <form action="{{ Auth::user()->role === 'admin_pusat' ? route('admin.customers.store') : (Auth::user()->role === 'sbu_koordinator' ? route('sbu.customers.store') : route('partnership.customers.store')) }}" method="POST">
                @csrf

                <!-- INFORMASI OTOMATIS -->
                @if(Auth::user()->role === 'admin_pusat')
                    {{-- ADMIN PUSAT --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-4 sm:mb-6">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">SBU Koordinator *</label>
                            <select name="sbu_koordinator_id" id="sbu_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3" required>
                                <option value="">-- Pilih SBU --</option>
                                @foreach($sbus as $sbu)
                                    <option value="{{ $sbu->id }}">{{ $sbu->nama_sbu }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Provinsi *</label>
                            <select name="provinsi_id" id="provinsi_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3" required disabled>
                                <option value="">-- Pilih SBU Terlebih Dahulu --</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Kabupaten/Kota *</label>
                            <select name="kabupaten_id" id="kabupaten_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3" required disabled>
                                <option value="">-- Pilih Provinsi Terlebih Dahulu --</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nama Partner *</label>
                            <select name="partner_id" id="partner_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3" required disabled>
                                <option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>
                            </select>
                        </div>
                    </div>

                @elseif(Auth::user()->role === 'sbu_koordinator')
                    {{-- SBU KOORDINATOR --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-4 sm:mb-6">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">SBU Koordinator</label>
                            <input type="text" value="{{ $sbu->nama_sbu ?? '' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 text-sm sm:text-base py-2 px-3" readonly>
                            <input type="hidden" name="sbu_koordinator_id" value="{{ $sbu->id ?? '' }}">
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Provinsi *</label>
                            <select name="provinsi_id" id="provinsi_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3" required>
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach($sbuProvinsis ?? [] as $provinsi)
                                    <option value="{{ $provinsi->id }}">{{ $provinsi->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Kabupaten/Kota *</label>
                            <select name="kabupaten_id" id="kabupaten_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3" required disabled>
                                <option value="">-- Pilih Provinsi Terlebih Dahulu --</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nama Partner *</label>
                            <select name="partner_id" id="partner_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3" required disabled>
                                <option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>
                            </select>
                        </div>
                    </div>

                @else
                    {{-- PARTNER: Otomatis terisi readonly --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-4 sm:mb-6">
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nama Partner</label>
                            <input type="text" value="{{ isset($partner) ? substr($partner->kode_partner, 0, 5) . ' - ' . $partner->nama_perusahaan : '' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 text-sm sm:text-base py-2 px-3" readonly>
                            <input type="hidden" name="partner_id" value="{{ $partner->id ?? '' }}">
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">SBU Koordinator</label>
                            <input type="text" value="{{ $partner->sbuKoordinator->nama_sbu ?? '' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 text-sm sm:text-base py-2 px-3" readonly>
                            <input type="hidden" name="sbu_koordinator_id" value="{{ $partner->sbu_koordinator_id ?? '' }}">
                        </div>
                    </div>
                @endif

                <!-- INPUT CUSTOMER -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nama Perusahaan *</label>
                        <input type="text" name="company_name" value="{{ old('company_name') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nama Customer *</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Tanggal Lahir (Opsional)</label>
                        <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                        <select id="category" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->category }}">{{ $cat->category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Tipe Kategori *</label>
                        <select name="customer_type_id" id="customer_type_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="">-- Pilih Tipe --</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">No. HP *</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">NPWP</label>
                        <input type="text" name="npwp" id="npwp" value="{{ old('npwp') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" placeholder="00.000.000.0-000.000">
                        <small class="text-xs text-gray-500 mt-0.5 block">Format: 00.000.000.0-000.000 (opsional)</small>
                    </div>

                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Alamat *</label>
                        <textarea name="address" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>{{ old('address') }}</textarea>
                    </div>
                </div>

                <!-- LEAFLET MAPS -->
                <div class="col-span-2 mt-4 sm:mt-6">
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Lokasi di Peta (OpenStreetMap)</label>
                    
                    <div class="relative">
                        <input type="text" id="map-search" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" placeholder="Ketik nama tempat...">
                        <div id="search-results" class="hidden bg-white border rounded-md shadow-md mt-1 max-h-40 overflow-y-auto z-10 absolute w-full"></div>
                    </div>
                    
                    <div class="mt-3">
                        <div id="map" style="height: 250px; width: 100%; border-radius: 0.5rem; z-index: 1;"></div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mt-3">
                        <div>
                            <label class="text-xs sm:text-sm text-gray-600 mb-1 block">Latitude</label>
                            <input type="text" name="latitude" id="latitude" class="block w-full border-gray-300 rounded-md shadow-sm bg-gray-50 text-sm sm:text-base py-2 px-3" readonly>
                        </div>
                        <div>
                            <label class="text-xs sm:text-sm text-gray-600 mb-1 block">Longitude</label>
                            <input type="text" name="longitude" id="longitude" class="block w-full border-gray-300 rounded-md shadow-sm bg-gray-50 text-sm sm:text-base py-2 px-3" readonly>
                        </div>
                        <div>
                            <label class="text-xs sm:text-sm text-gray-600 mb-1 block">Alamat Maps</label>
                            <input type="text" name="maps_address" id="maps_address" class="block w-full border-gray-300 rounded-md shadow-sm bg-gray-50 text-sm sm:text-base py-2 px-3" readonly>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-2">
                    <a href="{{ Auth::user()->role === 'admin_pusat' ? route('admin.customers.index') : (Auth::user()->role === 'sbu_koordinator' ? route('sbu.customers.index') : route('partnership.customers.index')) }}" 
                       class="w-full sm:w-auto px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-md text-sm sm:text-base text-center transition">
                        Kembali
                    </a>
                    <button type="submit" 
                            class="w-full sm:w-auto px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-sm sm:text-base transition">
                        Simpan
                    </button>
                </div>
            </form>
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
            select, input, textarea {
                font-size: 16px !important;
            }
        }
        
        /* Better touch targets */
        @media (max-width: 640px) {
            button, 
            a,
            [role="button"],
            select,
            input[type="submit"] {
                min-height: 44px;
            }
        }
    </style>

    <!-- SCRIPT FORMAT NPWP -->
    <script>
    function formatNPWP(input) {
        let value = input.value.replace(/\D/g, '');
        let formatted = '';
        
        if (value.length > 0) {
            if (value.length <= 2) {
                formatted = value;
            } else if (value.length <= 5) {
                formatted = value.substring(0, 2) + '.' + value.substring(2);
            } else if (value.length <= 8) {
                formatted = value.substring(0, 2) + '.' + value.substring(2, 5) + '.' + value.substring(5);
            } else if (value.length <= 9) {
                formatted = value.substring(0, 2) + '.' + value.substring(2, 5) + '.' + value.substring(5, 8) + '.' + value.substring(8);
            } else if (value.length <= 12) {
                formatted = value.substring(0, 2) + '.' + value.substring(2, 5) + '.' + value.substring(5, 8) + '.' + value.substring(8, 9) + '-' + value.substring(9);
            } else {
                formatted = value.substring(0, 2) + '.' + value.substring(2, 5) + '.' + value.substring(5, 8) + '.' + value.substring(8, 9) + '-' + value.substring(9, 12) + '.' + value.substring(12, 15);
            }
        }
        
        input.value = formatted;
    }

    document.getElementById('npwp')?.addEventListener('input', function() {
        formatNPWP(this);
    });
    </script>

    <!-- SCRIPT AJAX DROPDOWN -->
    <script>
    document.getElementById('category').addEventListener('change', function() {
        let category = this.value;
        let typeSelect = document.getElementById('customer_type_id');

        typeSelect.innerHTML = '<option value="">Loading...</option>';

        fetch("{{ route('customer-types.by-category') }}?category=" + encodeURIComponent(category))
            .then(response => response.json())
            .then(data => {
                typeSelect.innerHTML = '<option value="">-- Pilih Tipe --</option>';
                data.forEach(item => {
                    let option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.name;
                    typeSelect.appendChild(option);
                });
            })
            .catch(err => {
                console.error('Error:', err);
                typeSelect.innerHTML = '<option value="">Gagal load tipe</option>';
            });
    });
    </script>

    <!-- SCRIPT LEAFLET -->
    <script>
    let map = L.map('map').setView([-6.2088, 106.8456], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([-6.2088, 106.8456], { draggable: true })
        .addTo(map)
        .bindPopup("Silakan pilih lokasi")
        .openPopup();

    document.getElementById('latitude').value = -6.2088;
    document.getElementById('longitude').value = 106.8456;

    marker.on('dragend', function(e) {
        let latlng = e.target.getLatLng();
        document.getElementById('latitude').value = latlng.lat;
        document.getElementById('longitude').value = latlng.lng;
        map.panTo(latlng);
        getAddress(latlng.lat, latlng.lng);
    });

    map.on('click', function(e) {
        let lat = e.latlng.lat;
        let lng = e.latlng.lng;
        marker.setLatLng([lat, lng]);
        map.panTo([lat, lng]);
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
        getAddress(lat, lng);
    });

    let searchInput = document.getElementById('map-search');
    let dropdown = document.getElementById('search-results');

    searchInput.addEventListener('input', function() {
        let query = this.value;
        if (query.length < 3) {
            dropdown.innerHTML = "";
            dropdown.classList.add('hidden');
            return;
        }
        dropdown.classList.remove('hidden');
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                dropdown.innerHTML = "";
                data.slice(0, 5).forEach(item => {
                    let option = document.createElement('div');
                    option.className = "p-2 hover:bg-gray-100 cursor-pointer text-xs sm:text-sm border-b break-words";
                    option.textContent = item.display_name;
                    option.addEventListener('click', function() {
                        let lat = item.lat;
                        let lon = item.lon;
                        map.setView([lat, lon], 15);
                        marker.setLatLng([lat, lon]);
                        document.getElementById('latitude').value = lat;
                        document.getElementById('longitude').value = lon;
                        document.getElementById('maps_address').value = item.display_name;
                        marker.bindPopup(item.display_name).openPopup();
                        dropdown.innerHTML = "";
                        dropdown.classList.add('hidden');
                        searchInput.value = item.display_name;
                    });
                    dropdown.appendChild(option);
                });
            });
    });

    function getAddress(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {
                let address = data.display_name || '';
                document.getElementById('maps_address').value = address;
                marker.bindPopup(address).openPopup();
            });
    }
    
    // Adjust map on window resize
    window.addEventListener('resize', function() {
        setTimeout(function() {
            map.invalidateSize();
        }, 100);
    });
    </script>

    <!-- SCRIPT FOR ADMIN PUSAT -->
    @if(Auth::user()->role === 'admin_pusat')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const sbuSelect = document.getElementById('sbu_id');
        const provinsiSelect = document.getElementById('provinsi_id');
        const kabupatenSelect = document.getElementById('kabupaten_id');
        const partnerSelect = document.getElementById('partner_id');
        
        sbuSelect.addEventListener('change', function() {
            const sbuId = this.value;
            if (sbuId) {
                provinsiSelect.disabled = false;
                provinsiSelect.innerHTML = '<option value="">Loading...</option>';
                fetch(`/ajax/provinsi/by-sbu/${sbuId}`)
                    .then(response => response.json())
                    .then(data => {
                        provinsiSelect.innerHTML = '<option value="">-- Pilih Provinsi --</option>';
                        data.forEach(provinsi => {
                            provinsiSelect.innerHTML += `<option value="${provinsi.id}">${provinsi.id} - ${provinsi.nama}</option>`;
                        });
                        kabupatenSelect.disabled = true;
                        kabupatenSelect.innerHTML = '<option value="">-- Pilih Provinsi Terlebih Dahulu --</option>';
                        partnerSelect.disabled = true;
                        partnerSelect.innerHTML = '<option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>';
                    });
            }
        });

        provinsiSelect.addEventListener('change', function() {
            const provinsiId = this.value;
            if (provinsiId) {
                kabupatenSelect.disabled = false;
                kabupatenSelect.innerHTML = '<option value="">Loading...</option>';
                fetch(`/ajax/kabupaten/by-provinsi/${provinsiId}`)
                    .then(response => response.json())
                    .then(data => {
                        kabupatenSelect.innerHTML = '<option value="">-- Pilih Kabupaten/Kota --</option>';
                        data.forEach(kabupaten => {
                            kabupatenSelect.innerHTML += `<option value="${kabupaten.id}">${kabupaten.id} - ${kabupaten.nama}</option>`;
                        });
                        partnerSelect.disabled = true;
                        partnerSelect.innerHTML = '<option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>';
                    });
            }
        });

        kabupatenSelect.addEventListener('change', function() {
            const kabupatenId = this.value;
            const sbuId = sbuSelect.value;
            if (kabupatenId && sbuId) {
                partnerSelect.disabled = false;
                partnerSelect.innerHTML = '<option value="">Loading...</option>';
                fetch(`/ajax/partners/by-sbu-and-kabupaten/${sbuId}/${kabupatenId}`)
                    .then(response => response.json())
                    .then(data => {
                        partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
                        data.forEach(partner => {
                            const kode5Digit = partner.kode_partner.substring(0, 5);
                            partnerSelect.innerHTML += `<option value="${partner.id}">${kode5Digit} - ${partner.nama_perusahaan}</option>`;
                        });
                    });
            }
        });
    });
    </script>
    @endif

    <!-- SCRIPT FOR SBU KOORDINATOR -->
    @if(Auth::user()->role === 'sbu_koordinator')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const provinsiSelect = document.getElementById('provinsi_id');
        const kabupatenSelect = document.getElementById('kabupaten_id');
        const partnerSelect = document.getElementById('partner_id');
        
        const allKabupatens = @json($sbuKabupatens ?? []);
        
        provinsiSelect.addEventListener('change', function() {
            const provinsiId = this.value;
            if (provinsiId) {
                kabupatenSelect.disabled = false;
                const filteredKabupatens = allKabupatens.filter(kab => kab.parent_id == provinsiId);
                kabupatenSelect.innerHTML = '<option value="">-- Pilih Kabupaten/Kota --</option>';
                filteredKabupatens.forEach(kabupaten => {
                    kabupatenSelect.innerHTML += `<option value="${kabupaten.id}">${kabupaten.id} - ${kabupaten.nama}</option>`;
                });
                partnerSelect.disabled = true;
                partnerSelect.innerHTML = '<option value="">-- Pilih Kabupaten Terlebih Dahulu --</option>';
            }
        });

        kabupatenSelect.addEventListener('change', function() {
            const kabupatenId = this.value;
            const sbuId = '{{ $sbu->id ?? '' }}';
            if (kabupatenId && sbuId) {
                partnerSelect.disabled = false;
                partnerSelect.innerHTML = '<option value="">Loading...</option>';
                fetch(`/ajax/partners/by-sbu-and-kabupaten/${sbuId}/${kabupatenId}`)
                    .then(response => response.json())
                    .then(data => {
                        partnerSelect.innerHTML = '<option value="">-- Pilih Partner --</option>';
                        data.forEach(partner => {
                            const kode5Digit = partner.kode_partner.substring(0, 5);
                            partnerSelect.innerHTML += `<option value="${partner.id}">${kode5Digit} - ${partner.nama_perusahaan}</option>`;
                        });
                    });
            }
        });
    });
    </script>
    @endif

</x-app-layout>