<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Master Customer') }}
            </h2>
            
            <div class="flex items-center"> 
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </x-slot>

    <div class="py-3 px-2">
        <div class="bg-white shadow rounded-lg p-6 max-w-1xl mx-auto">

            <form action="{{ route('mitra.customers.store') }}" method="POST">
                @csrf

                <!-- INFORMASI OTOMATIS -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Partner</label>
                        <input type="text"
                            value="{{ $partner->nama_perusahaan }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                            readonly>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">SBU Koordinator</label>
                        <input type="text"
                            value="{{ $partner->sbuKoordinator->nama_sbu }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                            readonly>
                    </div>
                </div>

                <!-- INPUT CUSTOMER -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Perusahaan</label>
                        <input type="text" name="company_name" value="{{ old('company_name') }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Customer</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select id="category" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->category }}">{{ $cat->category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipe Kategori</label>
                        <select name="customer_type_id" id="customer_type_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Pilih Tipe --</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">No. HP</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Alamat</label>
                        <textarea name="address" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('address') }}</textarea>
                    </div>
                </div>

                <!-- =================== LEAFLET MAPS =================== -->
                <div class="col-span-2 mt-4 relative">
                    <label class="block text-sm font-medium text-gray-700">
                        Lokasi di Peta (OpenStreetMap)
                    </label>

                    <input type="text" id="map-search"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        placeholder="Ketik nama tempat...">

                    <!-- DROPDOWN HASIL PENCARIAN (POSISI SUDAH BENAR) -->
                    <div id="search-results"
                        class="hidden bg-white border rounded-md shadow-md mt-1 max-h-40 overflow-y-auto">
                    </div>

                    <div id="map" class="mt-3" style="height: 350px; width: 100%;"></div>

                    <div class="grid grid-cols-3 gap-4 mt-3">
                        <div>
                            <label class="text-sm text-gray-600">Latitude</label>
                            <input type="text" name="latitude" id="latitude"
                                class="block w-full border-gray-300 rounded-md shadow-sm" readonly>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Longitude</label>
                            <input type="text" name="longitude" id="longitude"
                                class="block w-full border-gray-300 rounded-md shadow-sm" readonly>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Alamat Maps</label>
                            <input type="text" name="maps_address" id="maps_address"
                                class="block w-full border-gray-300 rounded-md shadow-sm" readonly>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-2">
                    <a href="{{ route('mitra.customers.index') }}"
                        class="px-4 py-2 bg-gray-500 text-white rounded-md">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

<!-- =================== LEAFLET CSS & JS =================== -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- =================== SCRIPT AJAX DROPDOWN =================== -->
<script>
document.getElementById('category').addEventListener('change', function() {
    let category = this.value;
    let typeSelect = document.getElementById('customer_type_id');

    typeSelect.innerHTML = '<option value="">Loading...</option>';

    fetch("{{ route('mitra.customer-types.by-category') }}?category=" + encodeURIComponent(category))
        .then(response => response.json())
        .then(data => {
            typeSelect.innerHTML = '<option value="">-- Pilih Tipe --</option>';

            data.forEach(item => {
                let option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.name;
                typeSelect.appendChild(option);
            });
        });
});
</script>

<!-- =================== SCRIPT LEAFLET (FINAL FIXED) =================== -->
<script>
let map = L.map('map').setView([-6.2088, 106.8456], 12);

// Tile OSM (gratis)
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Marker draggable + popup
let marker = L.marker([-6.2088, 106.8456], { draggable: true })
    .addTo(map)
    .bindPopup("Silakan pilih lokasi")
    .openPopup();

document.getElementById('latitude').value = -6.2088;
document.getElementById('longitude').value = 106.8456;

// DRAG MARKER
marker.on('dragend', function(e) {
    let latlng = e.target.getLatLng();
    let lat = latlng.lat;
    let lng = latlng.lng;

    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    map.panTo(latlng);
    getAddress(lat, lng);
});

// KLIK PETA PINDAH MARKER
map.on('click', function(e) {
    let lat = e.latlng.lat;
    let lng = e.latlng.lng;

    marker.setLatLng([lat, lng]);
    map.panTo([lat, lng]);

    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    getAddress(lat, lng);
});

// PENCARIAN + DROPDOWN (POSISI SUDAH BENAR)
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
                option.className = "p-2 hover:bg-gray-100 cursor-pointer text-sm border-b";
                option.textContent = item.display_name;

                option.addEventListener('click', function() {
                    let lat = item.lat;
                    let lon = item.lon;
                    let newLatLng = [lat, lon];

                    map.setView(newLatLng, 15);
                    marker.setLatLng(newLatLng);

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

// REVERSE GEOCODING
function getAddress(lat, lng) {
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {
            let address = data.display_name || '';
            document.getElementById('maps_address').value = address;
            marker.bindPopup(address).openPopup();
        });
}
</script>

</x-app-layout>
