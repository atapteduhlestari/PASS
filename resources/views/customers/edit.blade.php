<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Master Customer') }}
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
                                onclick="event.preventDefault(); this.closest('form').submit();">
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

            <form action="{{ route('mitra.customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Tampilkan error validasi --}}
                @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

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
                        <input type="text" name="company_name"
                            value="{{ old('company_name', $customer->company_name) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Customer</label>
                        <input type="text" name="customer_name"
                            value="{{ old('customer_name', $customer->customer_name) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <!-- DROPDOWN KATEGORI -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select id="category"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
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
                        <label class="block text-sm font-medium text-gray-700">Tipe Kategori</label>
                        <select name="customer_type_id" id="customer_type_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}"
                                    {{ $customer->customer_type_id == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $customer->email) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">No. HP</label>
                        <input type="text" name="phone"
                            value="{{ old('phone', $customer->phone) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Alamat</label>
                        <textarea name="address" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('address', $customer->address) }}</textarea>
                    </div>
                </div>

                <!-- =================== LEAFLET MAPS =================== -->
                <div class="col-span-2 mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Lokasi di Peta (OpenStreetMap)
                    </label>

                    <input type="text" id="map-search"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        placeholder="Ketik nama tempat...">

                    <div id="search-results"
                        class="hidden bg-white border rounded-md shadow-md mt-1 max-h-40 overflow-y-auto">
                    </div>

                    <div id="map" class="mt-3" style="height: 350px; width: 100%;"></div>

                    <div class="grid grid-cols-3 gap-4 mt-3">
                        <div>
                            <label class="text-sm text-gray-600">Latitude</label>
                            <input type="text" name="latitude" id="latitude"
                                value="{{ old('latitude', $customer->latitude) }}"
                                class="block w-full border-gray-300 rounded-md shadow-sm" readonly>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Longitude</label>
                            <input type="text" name="longitude" id="longitude"
                                value="{{ old('longitude', $customer->longitude) }}"
                                class="block w-full border-gray-300 rounded-md shadow-sm" readonly>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Alamat Maps</label>
                            <input type="text" name="maps_address" id="maps_address"
                                value="{{ old('maps_address', $customer->maps_address) }}"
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
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

<!-- =================== LEAFLET =================== -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.getElementById('category').addEventListener('change', function() {
    let category = this.value;
    let typeSelect = document.getElementById('customer_type_id');

    fetch("{{ route('mitra.customer-types.by-category') }}?category=" + encodeURIComponent(category))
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

// Drag marker
marker.on('dragend', function(e) {
    let latlng = e.target.getLatLng();
    document.getElementById('latitude').value = latlng.lat;
    document.getElementById('longitude').value = latlng.lng;
    map.panTo(latlng);
    getAddress(latlng.lat, latlng.lng);
});

// Klik peta
map.on('click', function(e) {
    marker.setLatLng(e.latlng);
    map.panTo(e.latlng);
    document.getElementById('latitude').value = e.latlng.lat;
    document.getElementById('longitude').value = e.latlng.lng;
    getAddress(e.latlng.lat, e.latlng.lng);
});

// Pencarian lokasi (dropdown di bawah input)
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
                option.className = "p-2 hover:bg-gray-100 cursor-pointer text-sm border-b";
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
</script>

</x-app-layout>
