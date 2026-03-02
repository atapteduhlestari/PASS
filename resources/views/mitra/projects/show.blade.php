<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Proyek') }}
            </h2>
            
            <div class="flex items-center"> 
                <x-user-dropdown />
            </div>
        </div>
    </x-slot>

    <div class="py-3 px-2">
        <div class="bg-white shadow rounded-lg p-6 max-w-2xl mx-auto">

            <!-- INFORMASI OTOMATIS -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Partner</label>
                    <input type="text"
                        value="{{ $project->partner->nama_perusahaan }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">SBU Koordinator</label>
                    <input type="text"
                        value="{{ optional($project->sbuKoordinator)->nama_sbu }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>
                </div>
            </div>

            <!-- INFORMASI PROYEK -->
            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Proyek</label>
                    <input type="text"
                        value="{{ $project->project_name }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Klien</label>
                    <input type="text"
                        value="{{ $project->client_name }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kategori</label>
                    <input type="text"
                        value="{{ $project->category }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tipe Proyek</label>
                    <input type="text"
                        value="{{ $project->type }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="text"
                        value="{{ $project->email }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">No. HP</label>
                    <input type="text"
                        value="{{ $project->phone }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <textarea rows="3"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>{{ $project->address }}</textarea>
                </div>
            </div>

            <!-- =================== PETA (READ ONLY) =================== -->
            <div class="col-span-2 mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Lokasi Proyek (OpenStreetMap)
                </label>

                <div id="map" style="height: 350px; width: 100%; border-radius: 8px;"></div>

                <div class="grid grid-cols-3 gap-4 mt-3">
                    <div>
                        <label class="text-sm text-gray-600">Latitude</label>
                        <input type="text"
                            value="{{ $project->latitude }}"
                            class="block w-full border-gray-300 rounded-md shadow-sm"
                            readonly>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Longitude</label>
                        <input type="text"
                            value="{{ $project->longitude }}"
                            class="block w-full border-gray-300 rounded-md shadow-sm"
                            readonly>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Alamat Maps</label>
                        <input type="text"
                            value="{{ $project->maps_address }}"
                            class="block w-full border-gray-300 rounded-md shadow-sm"
                            readonly>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-2">
                <a href="{{ route('mitra.projects.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded-md">
                    Kembali
                </a>

                <a href="{{ route('mitra.projects.edit', $project->id) }}"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-md">
                    Edit
                </a>
            </div>

        </div>
    </div>

<!-- =================== LEAFLET CSS & JS =================== -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {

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

    let popupText = `
        <strong>{{ $project->project_name }}</strong><br>
        {{ $project->maps_address ?? $project->address }}
    `;

    L.marker([defaultLat, defaultLng])
        .addTo(map)
        .bindPopup(popupText)
        .openPopup();
});
</script>

</x-app-layout>
