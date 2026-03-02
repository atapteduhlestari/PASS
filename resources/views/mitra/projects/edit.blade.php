<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Proyek') }}
            </h2>

            <div class="flex items-center">
                <x-user-dropdown />
            </div>
        </div>
    </x-slot>

    <div class="py-3 px-2">
        <div class="bg-white shadow rounded-lg p-6 max-w-1xl mx-auto">

            <form action="{{ route('mitra.projects.update', $project->id) }}" method="POST">
                @csrf
                @method('PUT')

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

                <!-- INPUT PROYEK -->
                <div class="grid grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Proyek</label>
                        <input type="text" name="project_name" value="{{ old('project_name', $project->project_name) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Klien</label>
                        <input type="text" name="client_name" value="{{ old('client_name', $project->client_name) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <input type="text" name="category" value="{{ old('category', $project->category) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipe Proyek</label>
                        <input type="text" name="type" value="{{ old('type', $project->type) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $project->email) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">No. HP</label>
                        <input type="text" name="phone" value="{{ old('phone', $project->phone) }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Alamat</label>
                        <textarea name="address" rows="3"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('address', $project->address) }}</textarea>
                    </div>
                </div>

                <!-- =================== PETA (LEAFLET) =================== -->
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Lokasi di Peta (OpenStreetMap)
                    </label>

                    <!-- SEARCH BOX -->
                    <input type="text" id="search-box"
                        class="w-full border-gray-300 rounded-md shadow-sm mb-2"
                        placeholder="Cari lokasi (ketik nama jalan/kota)...">

                    <!-- DROPDOWN HASIL PENCARIAN -->
                    <div id="search-results"
                        class="mb-2 border rounded-md bg-white hidden max-h-40 overflow-y-auto shadow-sm">
                    </div>

                    <!-- MAP -->
                    <div id="map" style="height: 350px; border-radius: 8px;"></div>

                    <div class="grid grid-cols-2 gap-4 mt-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Latitude</label>
                            <input type="text" id="latitude" name="latitude"
                                value="{{ $project->latitude ?? '' }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Longitude</label>
                            <input type="text" id="longitude" name="longitude"
                                value="{{ $project->longitude ?? '' }}"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly>
                        </div>
                    </div>

                    <div class="mt-2">
                        <label class="block text-sm font-medium text-gray-700">Alamat Peta</label>
                        <input type="text" id="maps_address" name="maps_address"
                            value="{{ $project->maps_address ?? '' }}"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-2">
                    <a href="{{ route('mitra.projects.index') }}"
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

<!-- =================== LEAFLET =================== -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let defaultLat = "{{ $project->latitude }}" !== "" 
    ? parseFloat("{{ $project->latitude }}") 
    : -6.2088;

let defaultLng = "{{ $project->longitude }}" !== "" 
    ? parseFloat("{{ $project->longitude }}") 
    : 106.8456;


let map = L.map('map').setView([defaultLat, defaultLng], 14);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

let marker = L.marker([defaultLat, defaultLng], { draggable: true })
    .addTo(map)
    .bindPopup("Lokasi proyek")
    .openPopup();

// DRAG MARKER
marker.on('dragend', function(e) {
    let latlng = e.target.getLatLng();
    document.getElementById('latitude').value = latlng.lat;
    document.getElementById('longitude').value = latlng.lng;
    map.panTo(latlng);
    getAddress(latlng.lat, latlng.lng);
});

// KLIK PETA
map.on('click', function(e) {
    let lat = e.latlng.lat;
    let lng = e.latlng.lng;

    marker.setLatLng([lat, lng]);
    map.panTo([lat, lng]);

    document.getElementById('latitude').value = lat;
    document.getElementById('longitude').value = lng;

    getAddress(lat, lng);
});

// PENCARIAN + DROPDOWN
let searchBox = document.getElementById('search-box');
let resultsBox = document.getElementById('search-results');

searchBox.addEventListener('input', function() {
    let query = this.value;

    if (query.length < 3) {
        resultsBox.classList.add('hidden');
        resultsBox.innerHTML = "";
        return;
    }

    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${query}`)
        .then(res => res.json())
        .then(data => {
            resultsBox.innerHTML = '';
            resultsBox.classList.remove('hidden');

            data.slice(0, 5).forEach(place => {
                let item = document.createElement('div');
                item.className = "p-2 hover:bg-gray-100 cursor-pointer border-b text-sm";
                item.innerText = place.display_name;

                item.addEventListener('click', function() {
                    let lat = parseFloat(place.lat);
                    let lon = parseFloat(place.lon);

                    map.setView([lat, lon], 15);
                    marker.setLatLng([lat, lon]);

                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lon;
                    document.getElementById('maps_address').value = place.display_name;

                    marker.bindPopup(place.display_name).openPopup();

                    resultsBox.classList.add('hidden');
                    searchBox.value = place.display_name;
                });

                resultsBox.appendChild(item);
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
