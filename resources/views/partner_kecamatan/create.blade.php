<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Partner Kecamatan - FORM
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
                      action="{{ route('admin.partner-kecamatan.store') }}"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                        
                        {{-- LEFT COLUMN --}}
                        <div class="p-6 space-y-4 border-r border-gray-200">

                            {{-- PROVINSI --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Provinsi*</label>
                                <select id="provinsi" 
                                        name="provinsi_id" 
                                        class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                        required>
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinsis as $provinsi)
                                        <option value="{{ $provinsi->id }}" {{ old('provinsi_id') == $provinsi->id ? 'selected' : '' }}>
                                            {{ $provinsi->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- KABUPATEN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Kabupaten*</label>
                                <select id="kabupaten" 
                                        name="kabupaten_id" 
                                        class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                        required>
                                    <option value="">-- Pilih Kabupaten --</option>
                                </select>
                            </div>

                            {{-- KECAMATAN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Kecamatan*</label>
                                <select id="kecamatan" 
                                        name="kecamatan_id" 
                                        class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                        required>
                                    <option value="">-- Pilih Kecamatan --</option>
                                </select>
                            </div>

                            {{-- NAMA PERUSAHAAN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Perusahaan*</label>
                                <input type="text"
                                       name="nama_perusahaan"
                                       value="{{ old('nama_perusahaan') }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- NAMA PIC --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama PIC*</label>
                                <input type="text"
                                       name="nama_pic"
                                       value="{{ old('nama_pic') }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- EMAIL --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                                <input type="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700">
                            </div>

                            {{-- NO HP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No HP*</label>
                                <input type="text"
                                       name="no_hp"
                                       value="{{ old('no_hp') }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- NO KTP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No KTP*</label>
                                <input type="text"
                                       name="no_ktp"
                                       value="{{ old('no_ktp') }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- NO NPWP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No NPWP*</label>
                                <input type="text"
                                       name="no_npwp"
                                       value="{{ old('no_npwp') }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- TIPE --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tipe*</label>
                                <select name="tipe"
                                        class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                        required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="individu" {{ old('tipe') == 'individu' ? 'selected' : '' }}>Individu</option>
                                    <option value="perusahaan" {{ old('tipe') == 'perusahaan' ? 'selected' : '' }}>Perusahaan</option>
                                </select>
                            </div>

                            {{-- KEANGGOTAAN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Keanggotaan*
                                </label>

                                <select name="keanggotaan_id"
                                        class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                        required>

                                    <option value="">-- Pilih Keanggotaan --</option>

                                    @foreach($keanggotaans as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('keanggotaan_id', $partnerKecamatan->keanggotaan_id ?? '') == $item->id ? 'selected' : '' }}>
                                            {{ $item->kode }}
                                        </option>
                                    @endforeach

                                </select>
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
                                          required>{{ old('alamat') }}</textarea>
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
                                       value="{{ old('latitude') }}"
                                       readonly
                                       class="px-3 py-2 rounded border border-gray-300 bg-gray-100 text-gray-700 text-sm">

                                <input type="text"
                                       name="longitude"
                                       id="longitude"
                                       value="{{ old('longitude') }}"
                                       readonly
                                       class="px-3 py-2 rounded border border-gray-300 bg-gray-100 text-gray-700 text-sm">
                            </div>

                            {{-- FOTO KTP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Upload Foto KTP <span class="text-red-500">*</span>
                                </label>

                                <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
                                    {{ $errors->has('upload_foto_ktp') ? 'border-red-500' : 'border-gray-300' }}"
                                    id="preview_ktp_container">

                                    <input type="file"
                                        name="upload_foto_ktp"
                                        id="upload_foto_ktp"
                                        class="hidden"
                                        accept="image/*"
                                        required>

                                    <label for="upload_foto_ktp" class="cursor-pointer block">
                                        <div id="preview_ktp_placeholder">
                                            <div class="text-gray-400 mb-2">
                                                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm text-gray-500">Upload foto</p>
                                        </div>

                                        <img id="preview_ktp_image" class="hidden max-h-48 mx-auto rounded" />
                                        <p id="preview_ktp_filename" class="hidden text-sm text-gray-700 mt-2 font-medium"></p>
                                    </label>
                                </div>

                                @error('upload_foto_ktp')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- FOTO NPWP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Upload Foto NPWP <span class="text-red-500">*</span>
                                </label>

                                <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
                                    {{ $errors->has('upload_foto_npwp') ? 'border-red-500' : 'border-gray-300' }}"
                                    id="preview_npwp_container">

                                    <input type="file"
                                        name="upload_foto_npwp"
                                        id="upload_foto_npwp"
                                        class="hidden"
                                        accept="image/*"
                                        required>

                                    <label for="upload_foto_npwp" class="cursor-pointer block">
                                        <div id="preview_npwp_placeholder">
                                            <div class="text-gray-400 mb-2">
                                                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm text-gray-500">Upload foto</p>
                                        </div>

                                        <img id="preview_npwp_image" class="hidden max-h-48 mx-auto rounded" />
                                        <p id="preview_npwp_filename" class="hidden text-sm text-gray-700 mt-2 font-medium"></p>
                                    </label>
                                </div>

                                @error('upload_foto_npwp')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- FOTO PRIBADI --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Upload Foto Pribadi <span class="text-red-500">*</span>
                                </label>

                                <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
                                    {{ $errors->has('upload_foto_pribadi') ? 'border-red-500' : 'border-gray-300' }}"
                                    id="preview_pribadi_container">

                                    <input type="file"
                                        name="upload_foto_pribadi"
                                        id="upload_foto_pribadi"
                                        class="hidden"
                                        accept="image/*"
                                        required>

                                    <label for="upload_foto_pribadi" class="cursor-pointer block">
                                        <div id="preview_pribadi_placeholder">
                                            <div class="text-gray-400 mb-2">
                                                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm text-gray-500">Upload foto</p>
                                        </div>

                                        <img id="preview_pribadi_image" class="hidden max-h-48 mx-auto rounded" />
                                        <p id="preview_pribadi_filename" class="hidden text-sm text-gray-700 mt-2 font-medium"></p>
                                    </label>
                                </div>

                                @error('upload_foto_pribadi')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- FOTO KANTOR --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">
                                    Upload Foto Kantor <span class="text-red-500">*</span>
                                </label>

                                <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
                                    {{ $errors->has('upload_foto_kantor') ? 'border-red-500' : 'border-gray-300' }}"
                                    id="preview_kantor_container">

                                    <input type="file"
                                        name="upload_foto_kantor"
                                        id="upload_foto_kantor"
                                        class="hidden"
                                        accept="image/*"
                                        required>

                                    <label for="upload_foto_kantor" class="cursor-pointer block">
                                        <div id="preview_kantor_placeholder">
                                            <div class="text-gray-400 mb-2">
                                                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-sm text-gray-500">Upload foto</p>
                                        </div>

                                        <img id="preview_kantor_image" class="hidden max-h-48 mx-auto rounded" />
                                        <p id="preview_kantor_filename" class="hidden text-sm text-gray-700 mt-2 font-medium"></p>
                                    </label>
                                </div>

                                @error('upload_foto_kantor')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- STATUS PARTNER --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Status Partner*</label>
                                <select name="status_partner"
                                        id="status_partner"
                                        class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                        required>
                                    <option value="calon" {{ old('status_partner') == 'calon' ? 'selected' : '' }}>
                                        Calon Partner
                                    </option>
                                    <option value="aktif" {{ old('status_partner') == 'aktif' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                </select>
                            </div>

                        </div>

                    </div>

                    {{-- BUTTONS --}}
                    <div class="px-6 py-4 bg-gray-100 border-t border-gray-200 flex justify-end gap-3 relative z-10">
                        <a href="{{ route('admin.partner-kecamatan.index') }}"
                           class="px-6 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded font-medium">
                            Kembali
                        </a>
                        <button type="submit"
                                id="btnSubmit"
                                class="px-6 py-2 bg-green-500 hover:bg-green-600 text-white rounded font-medium">
                            Simpan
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

                const provinsi  = document.getElementById('provinsi');
                const kabupaten = document.getElementById('kabupaten');
                const kecamatan = document.getElementById('kecamatan');
                const alamat    = document.getElementById('alamat');

                function loadKabupaten(provId) {
                    kabupaten.innerHTML = '<option value="">Loading...</option>';
                    kecamatan.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

                    fetch('/admin/ajax/wilayah/kabupaten/' + provId)
                        .then(res => res.json())
                        .then(data => {
                            kabupaten.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';

                            data.forEach(item => {
                                kabupaten.innerHTML += 
                                    `<option value="${item.id}" ${'{{ old('kabupaten_id') }}' == item.id ? 'selected' : ''}>${item.nama}</option>`;
                            });

                            // Auto-trigger kabupaten change if old value exists
                            @if(old('kabupaten_id'))
                                kabupaten.value = '{{ old('kabupaten_id') }}';
                                kabupaten.dispatchEvent(new Event('change'));
                            @endif
                        })
                        .catch(err => {
                            console.error(err);
                            kabupaten.innerHTML = '<option value="">Gagal load</option>';
                        });
                }

                function loadKecamatan(kabId) {
                    kecamatan.innerHTML = '<option value="">Loading...</option>';

                    fetch('/admin/ajax/wilayah/kecamatan/' + kabId)
                        .then(res => res.json())
                        .then(data => {
                            kecamatan.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

                            data.forEach(item => {
                                kecamatan.innerHTML += 
                                    `<option value="${item.id}" ${'{{ old('kecamatan_id') }}' == item.id ? 'selected' : ''}>${item.nama}</option>`;
                            });
                        })
                        .catch(err => {
                            console.error(err);
                            kecamatan.innerHTML = '<option value="">Gagal load</option>';
                        });
                }

                provinsi?.addEventListener('change', function () {
                    if (this.value) {
                        loadKabupaten(this.value);
                        geocodeLocation(this.options[this.selectedIndex].text + ", Indonesia");
                    }
                });

                kabupaten?.addEventListener('change', function () {
                    if (this.value) {
                        loadKecamatan(this.value);
                        
                        const provText = provinsi.options[provinsi.selectedIndex].text;
                        const kabText  = this.options[this.selectedIndex].text;
                        geocodeLocation(kabText + ", " + provText + ", Indonesia");
                    }
                });

                kecamatan?.addEventListener('change', function () {
                    if (this.value) {
                        const provText = provinsi.options[provinsi.selectedIndex].text;
                        const kabText  = kabupaten.options[kabupaten.selectedIndex].text;
                        const kecText  = this.options[this.selectedIndex].text;
                        geocodeLocation(kecText + ", " + kabText + ", " + provText + ", Indonesia");
                    }
                });

                // Auto-load if old values exist
                @if(old('provinsi_id'))
                    provinsi.value = '{{ old('provinsi_id') }}';
                    provinsi.dispatchEvent(new Event('change'));
                @endif

                // Map initialization
                const map = L.map('map', {
                    scrollWheelZoom: 'center'
                }).setView([-2.5489, 118.0149], 5);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
                    .addTo(map);

                let marker;

                const oldLat = "{{ old('latitude') }}";
                const oldLng = "{{ old('longitude') }}";

                if (oldLat && oldLng) {
                    setMarker(parseFloat(oldLat), parseFloat(oldLng));
                }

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

                map.on('click', function(e) {
                    setMarker(e.latlng.lat, e.latlng.lng);
                });

                function geocodeLocation(query) {
                    const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`;

                    fetch(url)
                        .then(res => res.json())
                        .then(data => {
                            if (!data.length) return;

                            setMarker(
                                parseFloat(data[0].lat),
                                parseFloat(data[0].lon)
                            );
                        });
                }

                document.getElementById('btnCariLokasi').addEventListener('click', function () {
                    if (!alamat.value) {
                        alert('Isi alamat terlebih dahulu');
                        return;
                    }

                    const provText = provinsi.value 
                        ? provinsi.options[provinsi.selectedIndex].text 
                        : '';

                    const kabText = kabupaten.value 
                        ? kabupaten.options[kabupaten.selectedIndex].text 
                        : '';

                    const kecText = kecamatan.value 
                        ? kecamatan.options[kecamatan.selectedIndex].text 
                        : '';

                    const query = alamat.value + ", " + kecText + ", " + kabText + ", " + provText + ", Indonesia";

                    geocodeLocation(query);
                });

                // Image Preview for Foto KTP
                document.getElementById('upload_foto_ktp').addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            document.getElementById('preview_ktp_placeholder').classList.add('hidden');
                            document.getElementById('preview_ktp_image').classList.remove('hidden');
                            document.getElementById('preview_ktp_image').src = event.target.result;
                            document.getElementById('preview_ktp_filename').classList.remove('hidden');
                            document.getElementById('preview_ktp_filename').textContent = file.name;
                        };
                        reader.readAsDataURL(file);
                    }
                });

                // Image Preview for Foto NPWP
                document.getElementById('upload_foto_npwp').addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            document.getElementById('preview_npwp_placeholder').classList.add('hidden');
                            document.getElementById('preview_npwp_image').classList.remove('hidden');
                            document.getElementById('preview_npwp_image').src = event.target.result;
                            document.getElementById('preview_npwp_filename').classList.remove('hidden');
                            document.getElementById('preview_npwp_filename').textContent = file.name;
                        };
                        reader.readAsDataURL(file);
                    }
                });

                // Image Preview for Foto Pribadi
                document.getElementById('upload_foto_pribadi').addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            document.getElementById('preview_pribadi_placeholder').classList.add('hidden');
                            document.getElementById('preview_pribadi_image').classList.remove('hidden');
                            document.getElementById('preview_pribadi_image').src = event.target.result;
                            document.getElementById('preview_pribadi_filename').classList.remove('hidden');
                            document.getElementById('preview_pribadi_filename').textContent = file.name;
                        };
                        reader.readAsDataURL(file);
                    }
                });

                // Image Preview for Foto Kantor
                document.getElementById('upload_foto_kantor').addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            document.getElementById('preview_kantor_placeholder').classList.add('hidden');
                            document.getElementById('preview_kantor_image').classList.remove('hidden');
                            document.getElementById('preview_kantor_image').src = event.target.result;
                            document.getElementById('preview_kantor_filename').classList.remove('hidden');
                            document.getElementById('preview_kantor_filename').textContent = file.name;
                        };
                        reader.readAsDataURL(file);
                    }
                });

                // Form submit loading state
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