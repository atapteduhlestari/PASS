<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Customer') }}
            </h2>
            
            <div class="flex items-center"> 
                <x-user-dropdown />
            </div>
        </div>
    </x-slot>

    <div class="py-3 px-2">
        <div class="bg-white shadow rounded-lg p-6 max-w-2xl mx-auto">

            <!-- INFORMASI PARTNER -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Partner</label>
                    <input type="text"
                        value="{{ $customer->partner->nama_perusahaan }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">SBU Koordinator</label>
                    <input type="text"
                        value="{{ $customer->sbuKoordinator->nama_sbu }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                        readonly>
                </div>
            </div>

            <!-- INFORMASI CUSTOMER -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Perusahaan</label>
                    <input type="text" value="{{ $customer->company_name }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Customer</label>
                    <input type="text" value="{{ $customer->customer_name }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kategori</label>
                    <input type="text" value="{{ $customer->customerType->category }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tipe Kategori</label>
                    <input type="text" value="{{ $customer->customerType->name }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="text" value="{{ $customer->email }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">No. HP</label>
                    <input type="text" value="{{ $customer->phone }}"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <textarea rows="3"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly>{{ $customer->address }}</textarea>
                </div>
            </div>

            <!-- =================== PETA LOKASI (READ-ONLY) =================== -->
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Lokasi Customer (OpenStreetMap)
                </label>

                <div id="map" style="height: 350px; width: 100%; border-radius: 8px;"></div>

                <div class="grid grid-cols-3 gap-4 mt-3">
                    <div>
                        <label class="text-sm text-gray-600">Latitude</label>
                        <input type="text"
                            value="{{ $customer->latitude }}"
                            class="block w-full border-gray-300 rounded-md shadow-sm"
                            readonly>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Longitude</label>
                        <input type="text"
                            value="{{ $customer->longitude }}"
                            class="block w-full border-gray-300 rounded-md shadow-sm"
                            readonly>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Alamat Maps</label>
                        <input type="text"
                            value="{{ $customer->maps_address }}"
                            class="block w-full border-gray-300 rounded-md shadow-sm"
                            readonly>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <a href="{{ route('mitra.customers.index') }}"
                    class="px-4 py-2 bg-gray-500 text-white rounded-md">
                    Kembali
                </a>
            </div>

        </div>
    </div>

<!-- =================== LEAFLET =================== -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let lat = {{ $customer->latitude ?? -6.2088 }};
let lng = {{ $customer->longitude ?? 106.8456 }};

let map = L.map('map').setView([lat, lng], 15);

// Tile OpenStreetMap (gratis)
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Marker (TIDAK DRAGGABLE - READ ONLY)
let marker = L.marker([lat, lng]).addTo(map);

// Popup berisi alamat/maps address
marker.bindPopup(
    `<strong>Lokasi Customer</strong><br>{{ addslashes($customer->maps_address ?? 'Tidak ada alamat maps') }}`
).openPopup();
</script>

</x-app-layout>
