<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Partner - EDIT: {{ $partner->nama_perusahaan }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="mb-4 bg-red-100 text-red-700 p-3 rounded mx-6 mt-6">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('partners.update', $partner) }}"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                        
                        {{-- LEFT COLUMN --}}
                        <div class="p-6 space-y-4 border-r border-gray-200">

                            {{-- SBU --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">SBU</label>
                                @if(auth()->user()->isSbu())
                                    <input type="hidden"
                                           id="sbu_id"
                                           name="sbu_koordinator_id"
                                           value="{{ auth()->user()->sbu_koordinator_id }}">

                                    <input type="text"
                                           readonly
                                           value="{{ $sbus->first()->nama_sbu }}"
                                           class="w-full px-3 py-2 rounded border border-gray-300 bg-gray-50 text-gray-700">
                                @else
                                    <select name="sbu_koordinator_id"
                                            id="sbu_id"
                                            class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                            required>
                                        <option value="">-- Pilih SBU --</option>
                                        @foreach($sbus as $sbu)
                                            <option value="{{ $sbu->id }}"
                                                {{ old('sbu_koordinator_id', $partner->sbu_koordinator_id) == $sbu->id ? 'selected' : '' }}>
                                                {{ $sbu->nama_sbu }}
                                            </option>
                                        @endforeach
                                    </select>
                                @endif
                            </div>

                            {{-- PROVINSI --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Provinsi*</label>
                                
                                {{-- Hidden input untuk mengirim value --}}
                                <input type="hidden" 
                                    name="provinsi_id" 
                                    value="{{ $partner->provinsi_id }}">
                                
                                {{-- Tampilan readonly --}}
                                <input type="text" 
                                    value="{{ $partner->provinsi->nama ?? '' }}" 
                                    class="w-full px-3 py-2 rounded border border-gray-300 bg-gray-50 text-gray-700"
                                    readonly>
                            </div>

                            {{-- KABUPATEN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Kab/Kota</label>
                                
                                {{-- Hidden input untuk mengirim value --}}
                                <input type="hidden" 
                                    name="kabupaten_id" 
                                    value="{{ $partner->kabupaten_id }}">
                                
                                {{-- Tampilan readonly --}}
                                <input type="text" 
                                    value="{{ $partner->kabupaten->nama ?? '' }}" 
                                    class="w-full px-3 py-2 rounded border border-gray-300 bg-gray-50 text-gray-700"
                                    readonly>
                            </div>

                            {{-- NAMA PERUSAHAAN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Perusahaan*</label>
                                <input type="text"
                                       name="nama_perusahaan"
                                       value="{{ old('nama_perusahaan', $partner->nama_perusahaan) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- NAMA PIC --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama PIC*</label>
                                <input type="text"
                                       name="nama_pic"
                                       value="{{ old('nama_pic', $partner->nama_pic) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700">
                            </div>

                            {{-- EMAIL --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Email*</label>
                                <input type="email"
                                       name="email"
                                       value="{{ old('email', $partner->email) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- NO HP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No HP*</label>
                                <input type="text"
                                       name="no_hp"
                                       value="{{ old('no_hp', $partner->no_hp) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- NO KTP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No KTP*</label>
                                <input type="text"
                                       name="no_ktp"
                                       value="{{ old('no_ktp', $partner->no_ktp) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- FOTO KTP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Upload foto KTP
                                    @if($partner->upload_foto_ktp)
                                        <span class="text-xs text-green-600 ml-2">(File sudah ada)</span>
                                    @endif
                                </label>
                                
                                @if($partner->upload_foto_ktp)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/' . $partner->upload_foto_ktp) }}" 
                                           target="_blank"
                                           class="text-blue-600 hover:text-blue-800 text-sm underline">
                                            Lihat file saat ini
                                        </a>
                                    </div>
                                @endif
                                
                                <input type="file"
                                       name="upload_foto_ktp"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 text-sm"
                                       accept="image/*">
                                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah</p>
                            </div>

                            {{-- NO NPWP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No NPWP*</label>
                                <input type="text"
                                       name="no_npwp"
                                       value="{{ old('no_npwp', $partner->no_npwp) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- FOTO NPWP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Upload foto NPWP
                                    @if($partner->upload_foto_npwp)
                                        <span class="text-xs text-green-600 ml-2">(File sudah ada)</span>
                                    @endif
                                </label>
                                
                                @if($partner->upload_foto_npwp)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/' . $partner->upload_foto_npwp) }}" 
                                           target="_blank"
                                           class="text-blue-600 hover:text-blue-800 text-sm underline">
                                            Lihat file saat ini
                                        </a>
                                    </div>
                                @endif
                                
                                <input type="file"
                                       name="upload_foto_npwp"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 text-sm"
                                       accept="image/*">
                                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah</p>
                            </div>

                            {{-- KEANGGOTAAN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Keanggotaan *
                                </label>

                                <select name="keanggotaan_id"
                                        class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                        required>
                                    <option value="">-- Pilih Keanggotaan --</option>

                                    @foreach($keanggotaans as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('keanggotaan_id', $partner->keanggotaan_id) == $item->id ? 'selected' : '' }}>
                                            {{ $item->kode }} - {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('keanggotaan_id')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- RIGHT COLUMN --}}
                        <div class="p-6 space-y-4 bg-gray-50">

                            {{-- ALAMAT --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat*</label>
                                <textarea name="alamat"
                                          id="alamat"
                                          rows="3"
                                          class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                          required>{{ old('alamat', $partner->alamat) }}</textarea>
                            </div>

                            {{-- MAP --}}
                            <div>
                                <div id="map"
                                     class="w-full h-64 rounded border border-gray-300 mb-2"></div>

                                <button type="button"
                                        id="btnCariLokasi"
                                        class="w-full px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded text-sm font-medium">
                                    Cari Lokasi
                                </button>
                            </div>

                            {{-- LATITUDE & LONGITUDE --}}
                            <div class="grid grid-cols-2 gap-3">
                                <input type="text"
                                    name="latitude"
                                    id="latitude"
                                    value="{{ old('latitude', $partner->latitude) }}"
                                    readonly
                                    class="px-3 py-2 rounded border border-gray-300 bg-gray-100 text-gray-700 text-sm">

                                <input type="text"
                                    name="longitude"
                                    id="longitude"
                                    value="{{ old('longitude', $partner->longitude) }}"
                                    readonly
                                    class="px-3 py-2 rounded border border-gray-300 bg-gray-100 text-gray-700 text-sm">
                            </div>

                            {{-- FOTO PRIBADI --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Upload Foto Pribadi
                                    @if($partner->upload_foto_pribadi)
                                        <span class="text-xs text-green-600 ml-2">(File sudah ada)</span>
                                    @endif
                                </label>

                                <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
                                    {{ $errors->has('upload_foto_pribadi') ? 'border-red-500' : 'border-gray-300' }}"
                                    id="preview_pribadi_container">

                                    <input type="file"
                                        name="upload_foto_pribadi"
                                        id="upload_foto_pribadi"
                                        class="hidden"
                                        accept="image/*">

                                    <label for="upload_foto_pribadi" class="cursor-pointer block">
                                        <div id="preview_pribadi_placeholder" 
                                            class="{{ $partner->upload_foto_pribadi ? 'hidden' : '' }}">
                                            <div class="text-gray-400 mb-2">
                                                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm text-gray-500">Upload foto</p>
                                            @if($partner->upload_foto_pribadi)
                                                <p class="text-xs text-gray-600 mt-2">
                                                    File saat ini: {{ basename($partner->upload_foto_pribadi) }}
                                                </p>
                                            @endif
                                        </div>

                                        <img id="preview_pribadi_image" 
                                             class="{{ $partner->upload_foto_pribadi ? '' : 'hidden' }} max-h-48 mx-auto rounded"
                                             src="{{ $partner->upload_foto_pribadi ? asset('storage/' . $partner->upload_foto_pribadi) : '' }}" />
                                        <p id="preview_pribadi_filename" 
                                           class="{{ $partner->upload_foto_pribadi ? '' : 'hidden' }} text-sm text-gray-700 mt-2 font-medium">
                                            {{ $partner->upload_foto_pribadi ? basename($partner->upload_foto_pribadi) : '' }}
                                        </p>
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah</p>
                                @error('upload_foto_pribadi')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>


                            {{-- FOTO KANTOR --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Upload Foto Kantor
                                    @if($partner->upload_foto_kantor)
                                        <span class="text-xs text-green-600 ml-2">(File sudah ada)</span>
                                    @endif
                                </label>

                                <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
                                    {{ $errors->has('upload_foto_kantor') ? 'border-red-500' : 'border-gray-300' }}"
                                    id="preview_kantor_container">

                                    <input type="file"
                                        name="upload_foto_kantor"
                                        id="upload_foto_kantor"
                                        class="hidden"
                                        accept="image/*">

                                    <label for="upload_foto_kantor" class="cursor-pointer block">
                                        <div id="preview_kantor_placeholder" 
                                            class="{{ $partner->upload_foto_kantor ? 'hidden' : '' }}">
                                            <div class="text-gray-400 mb-2">
                                                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm text-gray-500">Upload foto</p>
                                            @if($partner->upload_foto_kantor)
                                                <p class="text-xs text-gray-600 mt-2">
                                                    File saat ini: {{ basename($partner->upload_foto_kantor) }}
                                                </p>
                                            @endif
                                        </div>

                                        <img id="preview_kantor_image" 
                                             class="{{ $partner->upload_foto_kantor ? '' : 'hidden' }} max-h-48 mx-auto rounded"
                                             src="{{ $partner->upload_foto_kantor ? asset('storage/' . $partner->upload_foto_kantor) : '' }}" />
                                        <p id="preview_kantor_filename" 
                                           class="{{ $partner->upload_foto_kantor ? '' : 'hidden' }} text-sm text-gray-700 mt-2 font-medium">
                                            {{ $partner->upload_foto_kantor ? basename($partner->upload_foto_kantor) : '' }}
                                        </p>
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah</p>
                                @error('upload_foto_kantor')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>


                            {{-- STATUS PARTNER --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Status Partner</label>
                                <select name="status_partner"
                                        id="status_partner"
                                        class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                        required>
                                    <option value="calon" {{ old('status_partner', $partner->status_partner) == 'calon' ? 'selected' : '' }}>
                                        Calon Partner
                                    </option>
                                    <option value="aktif" {{ old('status_partner', $partner->status_partner) == 'aktif' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                </select>
                            </div>

                            {{-- KONTRAK FIELDS --}}
                            <div id="kontrak_fields" class="{{ $partner->status_partner == 'aktif' ? '' : 'hidden' }} space-y-4">
                                
                                {{-- NOMOR KONTRAK --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Kontrak</label>
                                    <input type="text"
                                           name="nomor_kontrak"
                                           value="{{ old('nomor_kontrak', $partner->nomor_kontrak) }}"
                                           class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700">
                                </div>

                                {{-- MASA BERLAKU KONTRAK --}}
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                                            Masa Berlaku Kontrak (Dari)
                                        </label>
                                        <input type="date"
                                            name="masa_berlaku_kontrak_dari"
                                            value="{{ old('masa_berlaku_kontrak_dari', $partner->masa_berlaku_kontrak_dari?->format('Y-m-d')) }}"
                                            class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                                            Masa Berlaku Kontrak (Sampai)
                                        </label>
                                        <input type="date"
                                            name="masa_berlaku_kontrak_sampai"
                                            value="{{ old('masa_berlaku_kontrak_sampai', $partner->masa_berlaku_kontrak_sampai?->format('Y-m-d')) }}"
                                            class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700">
                                    </div>
                                </div>

                                {{-- MULAI BERGABUNG --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Mulai Bergabung</label>
                                    <input type="date"
                                           name="mulai_bergabung"
                                           value="{{ old('mulai_bergabung', $partner->mulai_bergabung?->format('Y-m-d')) }}"
                                           class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700">
                                </div>

                            </div>

                            {{-- KODE PARTNER (Hidden Input) --}}
                            <input type="hidden"
                                   id="kode_partner"
                                   name="kode_partner"
                                   value="{{ $partner->kode_partner }}">

                        </div>

                    </div>

                    {{-- BUTTONS --}}
                    <div class="px-6 py-4 bg-gray-100 border-t border-gray-200 flex justify-end gap-3 relative z-10">
                        <a href="{{ route('partners.index') }}"
                        class="px-6 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded font-medium">
                            Kembali
                        </a>
                        <button type="submit"
                                id="btnSubmit"
                                class="px-6 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded font-medium">
                            Update
                        </button>
                    </div>
                </form>
            </div>

            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

            <style>
                #map {
                    position: relative;
                    z-index: 1;
                }
                
                .leaflet-container {
                    position: relative;
                    z-index: 1;
                }
                
                .leaflet-top,
                .leaflet-bottom {
                    z-index: 10 !important;
                }
                
                .leaflet-control-container {
                    position: relative;
                }
            </style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sbu       = document.getElementById('sbu_id');
    const provinsi  = document.getElementById('provinsi_id');
    const kabupaten = document.getElementById('kabupaten_id');
    const kode      = document.getElementById('kode_partner');
    const status    = document.getElementById('status_partner');
    const kontrak   = document.getElementById('kontrak_fields');
    const alamat    = document.getElementById('alamat');

    // ==================== TOGGLE KONTRAK ====================
    status.addEventListener('change', function () {
        kontrak.classList.toggle('hidden', this.value !== 'aktif');
    });

    // ==================== LOAD KABUPATEN VIA AJAX ====================
    function loadKabupaten(provId) {
        if (!provId) {
            kabupaten.innerHTML = '<option value="">-- Pilih Kabupaten / Kota --</option>';
            return;
        }

        kabupaten.innerHTML = '<option value="">Loading...</option>';
        
        fetch(`/ajax/kabupaten/by-provinsi/${provId}`)
            .then(res => res.json())
            .then(data => {
                kabupaten.innerHTML = '<option value="">-- Pilih Kabupaten / Kota --</option>';
                data.forEach(row => {
                    kabupaten.innerHTML += `<option value="${row.id}">${row.nama}</option>`;
                });
            });
    }

    // ==================== EVENT LISTENERS ====================
    provinsi?.addEventListener('change', function() {
        loadKabupaten(this.value);
        
        // Geocode
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption && selectedOption.text !== '-- Pilih Provinsi --') {
            geocodeLocation(selectedOption.text + ", Indonesia");
        }
    });

    kabupaten?.addEventListener('change', function() {
        kode.value = this.value || '';
        
        const provText = provinsi.options[provinsi.selectedIndex]?.text || '';
        const kabText = this.options[this.selectedIndex]?.text || '';
        
        if (kabText && provText) {
            geocodeLocation(kabText + ", " + provText + ", Indonesia");
        }
    });

    // ==================== MAP & GEOCODING ====================
    const map = L.map('map', {
        scrollWheelZoom: 'center'
    }).setView([-2.5489, 118.0149], 5);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    let marker;
    
    const currentLat = "{{ $partner->latitude }}";
    const currentLng = "{{ $partner->longitude }}";

    function setMarker(lat, lng) {
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng]).addTo(map);
        }
        map.setView([lat, lng], 14);
    }

    if (currentLat && currentLng) {
        setMarker(parseFloat(currentLat), parseFloat(currentLng));
    }

    map.on('click', function(e) {
        setMarker(e.latlng.lat, e.latlng.lng);
    });

    function geocodeLocation(query) {
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`)
            .then(res => res.json())
            .then(data => {
                if (data.length > 0) {
                    setMarker(parseFloat(data[0].lat), parseFloat(data[0].lon));
                }
            })
            .catch(error => console.error('Geocoding error:', error));
    }

    document.getElementById('btnCariLokasi').addEventListener('click', function () {
        if (!alamat.value) {
            alert('Isi alamat terlebih dahulu');
            return;
        }

        const provText = provinsi.value ? provinsi.options[provinsi.selectedIndex]?.text || '' : '';
        const kabText = kabupaten.value ? kabupaten.options[kabupaten.selectedIndex]?.text || '' : '';
        const query = alamat.value + ", " + kabText + ", " + provText + ", Indonesia";
        geocodeLocation(query);
    });

    // ==================== IMAGE PREVIEW ====================
    // ... (code preview foto Anda tetap sama)
    
    // ==================== DISABLE SUBMIT ====================
    document.querySelector('form').addEventListener('submit', function () {
        const btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        btn.innerHTML = 'Menyimpan...';
        btn.classList.add('opacity-50', 'cursor-not-allowed');
    });

});
</script>
        </div>
    </div>
</x-app-layout>