<!-- =================== EDIT BLADE =================== -->
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                        {{ __('Edit Data Customer') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Perbaharui informasi customer</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-3 sm:py-6 px-2 sm:px-4">
        <div class="bg-white shadow rounded-lg sm:rounded-xl p-4 sm:p-6 max-w-5xl mx-auto">

            <form action="{{ 
                Auth::user()->role === 'admin_pusat' ? route('admin.customers.update', $customer) : 
                (Auth::user()->role === 'sbu_koordinator' ? route('sbu.customers.update', $customer->slug) : 
                route('partnership.customers.update', $customer->slug)) 
            }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Tampilkan error validasi --}}
                @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li class="text-xs sm:text-sm">• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- INFORMASI OTOMATIS -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-4 sm:mb-6">
                    @if(Auth::user()->role === 'admin_pusat')
                        {{-- ADMIN PUSAT --}}
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">SBU Koordinator *</label>
                            <select name="sbu_koordinator_id" 
                                    id="sbu_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">-- Pilih SBU --</option>
                                @foreach($sbus as $sbu)
                                    <option value="{{ $sbu->id }}" {{ $customer->sbu_koordinator_id == $sbu->id ? 'selected' : '' }}>
                                        {{ $sbu->nama_sbu }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nama Partner *</label>
                            <select name="partner_id" 
                                    id="partner_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">-- Pilih Partner --</option>
                                @foreach($partners as $partner)
                                    <option value="{{ $partner->id }}" {{ $customer->partner_id == $partner->id ? 'selected' : '' }}>
                                        {{ substr($partner->kode_partner, 0, 5) }} - {{ $partner->nama_perusahaan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    @elseif(Auth::user()->role === 'sbu_koordinator')
                        {{-- SBU KOORDINATOR --}}
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">SBU Koordinator</label>
                            <input type="text"
                                value="{{ $sbu->nama_sbu ?? '' }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 text-sm sm:text-base py-2 px-3"
                                readonly>
                            <input type="hidden" name="sbu_koordinator_id" value="{{ $sbu->id ?? '' }}">
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                            <input type="text"
                                id="provinsi_text"
                                value="{{ $customer->partner->provinsi->nama ?? '' }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 text-sm sm:text-base py-2 px-3"
                                readonly>
                            <input type="hidden" name="provinsi_id" id="provinsi_id" value="{{ $customer->partner->provinsi_id ?? '' }}">
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Kabupaten/Kota</label>
                            <input type="text"
                                id="kabupaten_text"
                                value="{{ $customer->partner->kabupaten->nama ?? '' }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 text-sm sm:text-base py-2 px-3"
                                readonly>
                            <input type="hidden" name="kabupaten_id" id="kabupaten_id" value="{{ $customer->partner->kabupaten_id ?? '' }}">
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nama Partner *</label>
                            <select name="partner_id" 
                                    id="partner_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">-- Pilih Partner --</option>
                                @foreach($partners as $partner)
                                    <option value="{{ $partner->id }}" 
                                        data-provinsi-id="{{ $partner->provinsi_id }}"
                                        data-provinsi-nama="{{ $partner->provinsi->nama ?? '' }}"
                                        data-kabupaten-id="{{ $partner->kabupaten_id }}"
                                        data-kabupaten-nama="{{ $partner->kabupaten->nama ?? '' }}"
                                        {{ $customer->partner_id == $partner->id ? 'selected' : '' }}>
                                        {{ substr($partner->kode_partner, 0, 5) }} - {{ $partner->nama_perusahaan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    @else
                        {{-- PARTNER --}}
                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nama Partner</label>
                            <input type="text"
                                value="{{ isset($partner) ? substr($partner->kode_partner, 0, 5) . ' - ' . $partner->nama_perusahaan : '' }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 text-sm sm:text-base py-2 px-3"
                                readonly>
                            <input type="hidden" name="partner_id" value="{{ isset($partner) ? $partner->id : '' }}">
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">SBU Koordinator</label>
                            <input type="text"
                                value="{{ isset($partner) ? $partner->sbuKoordinator->nama_sbu : '' }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 text-sm sm:text-base py-2 px-3"
                                readonly>
                            <input type="hidden" name="sbu_koordinator_id" value="{{ isset($partner) ? $partner->sbu_koordinator_id : '' }}">
                        </div>
                    @endif
                </div>

                <!-- INPUT CUSTOMER -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nama Perusahaan <span class="text-red-500">*</span></label>
                        <input type="text" name="company_name"
                            value="{{ old('company_name', $customer->company_name) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Nama Customer <span class="text-red-500">*</span></label>
                        <input type="text" name="customer_name"
                            value="{{ old('customer_name', $customer->customer_name) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Tanggal Lahir ( Opsional )</label>
                        <input type="date" name="tgl_lahir"
                            value="{{ old('tgl_lahir', $customer->tgl_lahir) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <!-- DROPDOWN KATEGORI -->
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                        <select id="category"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->category }}"
                                    {{ $customer->customerType->category == $cat->category ? 'selected' : '' }}>
                                    {{ $cat->category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- DROPDOWN TIPE -->
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Tipe Kategori <span class="text-red-500">*</span></label>
                        <select name="customer_type_id" id="customer_type_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}"
                                    {{ $customer->customer_type_id == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email"
                            value="{{ old('email', $customer->email) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">No. HP <span class="text-red-500">*</span></label>
                        <input type="tel" name="phone"
                            value="{{ old('phone', $customer->phone) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <!-- NPWP -->
                    <div>
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">NPWP</label>
                        <input type="text" name="npwp" id="npwp" 
                            value="{{ old('npwp', $customer->npwp) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="00.000.000.0-000.000">
                        <small class="text-xs text-gray-500 mt-0.5 block">Format: 00.000.000.0-000.000 (opsional)</small>
                    </div>

                    <div class="col-span-1 sm:col-span-2">
                        <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-red-500">*</span></label>
                        <textarea name="address" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500" required>{{ old('address', $customer->address) }}</textarea>
                    </div>
                </div>

                <!-- LEAFLET MAPS -->
                <div class="col-span-2 mt-4 sm:mt-6">
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">
                        Lokasi di Peta (OpenStreetMap)
                    </label>

                    <div class="relative">
                        <input type="text" id="map-search"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm sm:text-base py-2 px-3 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Ketik nama tempat...">
                    </div>

                    <div id="search-results"
                        class="hidden bg-white border rounded-md shadow-md mt-1 max-h-40 overflow-y-auto absolute w-full z-10">
                    </div>

                    <div class="mt-3">
                        <div id="map" class="rounded-lg" style="height: 250px; width: 100%;"></div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mt-3">
                        <div>
                            <label class="text-xs sm:text-sm text-gray-600 mb-1 block">Latitude</label>
                            <input type="text" name="latitude" id="latitude"
                                value="{{ old('latitude', $customer->latitude) }}"
                                class="block w-full border-gray-300 rounded-md shadow-sm bg-gray-50 text-sm sm:text-base py-2 px-3" readonly>
                        </div>
                        <div>
                            <label class="text-xs sm:text-sm text-gray-600 mb-1 block">Longitude</label>
                            <input type="text" name="longitude" id="longitude"
                                value="{{ old('longitude', $customer->longitude) }}"
                                class="block w-full border-gray-300 rounded-md shadow-sm bg-gray-50 text-sm sm:text-base py-2 px-3" readonly>
                        </div>
                        <div>
                            <label class="text-xs sm:text-sm text-gray-600 mb-1 block">Alamat Maps</label>
                            <input type="text" name="maps_address" id="maps_address"
                                value="{{ old('maps_address', $customer->maps_address) }}"
                                class="block w-full border-gray-300 rounded-md shadow-sm bg-gray-50 text-sm sm:text-base py-2 px-3" readonly>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-2">
                    <a href="{{ 
                        Auth::user()->role === 'admin_pusat' ? route('admin.customers.index') : 
                        (Auth::user()->role === 'sbu_koordinator' ? route('sbu.customers.index') : 
                        route('partnership.customers.index')) 
                    }}" class="w-full sm:w-auto px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-md text-sm sm:text-base text-center transition">
                        Kembali
                    </a>

                    <button type="submit"
                        class="w-full sm:w-auto px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-sm sm:text-base transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- LEAFLET -->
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
        
        /* Break words for long text */
        .break-words {
            word-break: break-word;
            overflow-wrap: break-word;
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

    document.addEventListener('DOMContentLoaded', function() {
        let npwpInput = document.getElementById('npwp');
        if (npwpInput) {
            if (npwpInput.value) {
                formatNPWP(npwpInput);
            }
            npwpInput.addEventListener('input', function() {
                formatNPWP(this);
            });
        }
    });
    </script>

    <!-- SCRIPT DROPDOWN KATEGORI -->
    <script>
    document.getElementById('category').addEventListener('change', function() {
        let category = this.value;
        let typeSelect = document.getElementById('customer_type_id');

        typeSelect.innerHTML = '<option value="">Loading...</option>';

        fetch("{{ route('customer-types.by-category') }}?category=" + encodeURIComponent(category))
            .then(response => response.json())
            .then(data => {
                typeSelect.innerHTML = '';
                data.forEach(item => {
                    let option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.name;
                    typeSelect.appendChild(option);
                });
            });
    });
    </script>

    <!-- SCRIPT LEAFLET -->
    <script>
    let lat = {{ $customer->latitude ?? -6.2088 }};
    let lng = {{ $customer->longitude ?? 106.8456 }};

    let map = L.map('map').setView([lat, lng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([lat, lng], { draggable: true })
        .addTo(map)
        .bindPopup("{{ addslashes($customer->maps_address ?? 'Lokasi customer') }}")
        .openPopup();

    marker.on('dragend', function(e) {
        let latlng = e.target.getLatLng();
        document.getElementById('latitude').value = latlng.lat;
        document.getElementById('longitude').value = latlng.lng;
        map.panTo(latlng);
        getAddress(latlng.lat, latlng.lng);
    });

    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        map.panTo(e.latlng);
        document.getElementById('latitude').value = e.latlng.lat;
        document.getElementById('longitude').value = e.latlng.lng;
        getAddress(e.latlng.lat, e.latlng.lng);
    });

    let searchInput = document.getElementById('map-search');
    let dropdown = document.getElementById('search-results');

    searchInput.addEventListener('input', function() {
        let query = this.value;

        if (query.length < 3) {
            dropdown.classList.add('hidden');
            dropdown.innerHTML = "";
            return;
        }

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                dropdown.innerHTML = "";
                dropdown.classList.remove('hidden');

                data.slice(0, 5).forEach(item => {
                    let option = document.createElement('div');
                    option.className = "p-2 hover:bg-gray-100 cursor-pointer text-xs sm:text-sm border-b break-words";
                    option.textContent = item.display_name;

                    option.addEventListener('click', function() {
                        let newLatLng = [item.lat, item.lon];

                        map.setView(newLatLng, 15);
                        marker.setLatLng(newLatLng);

                        document.getElementById('latitude').value = item.lat;
                        document.getElementById('longitude').value = item.lon;
                        document.getElementById('maps_address').value = item.display_name;

                        marker.bindPopup(item.display_name).openPopup();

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

    <!-- SCRIPT CASCADE UNTUK SBU (update provinsi & kabupaten saat partner berubah) -->
    @if(Auth::user()->role === 'sbu_koordinator')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const partnerSelect = document.getElementById('partner_id');
        const provinsiText = document.getElementById('provinsi_text');
        const provinsiHidden = document.getElementById('provinsi_id');
        const kabupatenText = document.getElementById('kabupaten_text');
        const kabupatenHidden = document.getElementById('kabupaten_id');
        
        function updateWilayah(selectedOption) {
            if (selectedOption) {
                const provinsiId = selectedOption.getAttribute('data-provinsi-id');
                const provinsiNama = selectedOption.getAttribute('data-provinsi-nama');
                const kabupatenId = selectedOption.getAttribute('data-kabupaten-id');
                const kabupatenNama = selectedOption.getAttribute('data-kabupaten-nama');
                
                provinsiText.value = provinsiNama || '';
                provinsiHidden.value = provinsiId || '';
                kabupatenText.value = kabupatenNama || '';
                kabupatenHidden.value = kabupatenId || '';
            }
        }
        
        const selectedOption = partnerSelect.options[partnerSelect.selectedIndex];
        updateWilayah(selectedOption);
        
        partnerSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            updateWilayah(selectedOption);
        });
    });
    </script>
    @endif
</x-app-layout>