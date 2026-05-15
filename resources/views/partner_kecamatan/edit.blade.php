<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Partner Kecamatan - EDIT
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
      action="@if(auth()->user()->hasRole('admin_pusat')) 
                {{ route('admin.partner-kecamatan.update', $partnerKecamatan) }}
             @else
                {{ route('partner-kecamatan.update', $partnerKecamatan->id) }}
             @endif"
      enctype="multipart/form-data">
    @csrf
    @method('PUT')
                 

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                        
                        {{-- LEFT COLUMN --}}
                        <div class="p-6 space-y-4 border-r border-gray-200">

                           {{-- PROVINSI --}}
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Provinsi*</label>
    
    @if($isPartner)
        {{-- PARTNER: Provinsi terkunci --}}
        <input type="hidden" name="provinsi_id" value="{{ $partnerKecamatan->provinsi_id }}">
        <input type="text" 
               value="{{ $partnerKecamatan->provinsi->nama ?? '-' }}" 
               disabled
               class="w-full px-3 py-2 rounded border border-gray-300 bg-gray-100 text-gray-500">
    @elseif($isSbu)
        {{-- SBU: Hanya provinsi dalam naungan SBU --}}
        <select id="provinsi" 
                name="provinsi_id" 
                class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                required>
            <option value="">-- Pilih Provinsi --</option>
            @foreach($provinsis as $provinsi)
                <option value="{{ $provinsi->id }}" 
                    {{ old('provinsi_id', $partnerKecamatan->provinsi_id) == $provinsi->id ? 'selected' : '' }}>
                    {{ $provinsi->nama }}
                </option>
            @endforeach
        </select>
    @else
        {{-- ADMIN: Semua provinsi --}}
        <select id="provinsi" 
                name="provinsi_id" 
                class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                required>
            <option value="">-- Pilih Provinsi --</option>
            @foreach($provinsis as $provinsi)
                <option value="{{ $provinsi->id }}" 
                    {{ old('provinsi_id', $partnerKecamatan->provinsi_id) == $provinsi->id ? 'selected' : '' }}>
                    {{ $provinsi->nama }}
                </option>
            @endforeach
        </select>
    @endif
</div>

{{-- KABUPATEN --}}
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Kabupaten*</label>
    
    @if($isPartner)
        {{-- PARTNER: Kabupaten terkunci --}}
        <input type="hidden" name="kabupaten_id" value="{{ $partnerKecamatan->kabupaten_id }}">
        <input type="text" 
               value="{{ $partnerKecamatan->kabupaten->nama ?? '-' }}" 
               disabled
               class="w-full px-3 py-2 rounded border border-gray-300 bg-gray-100 text-gray-500">
    @else
        <select id="kabupaten" 
                name="kabupaten_id" 
                class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                required>
            <option value="">-- Pilih Kabupaten --</option>
            @if($partnerKecamatan->provinsi_id)
                @foreach($kabupatens ?? [] as $kab)
                    <option value="{{ $kab->id }}" 
                        {{ old('kabupaten_id', $partnerKecamatan->kabupaten_id) == $kab->id ? 'selected' : '' }}>
                        {{ $kab->nama }}
                    </option>
                @endforeach
            @endif
        </select>
    @endif
</div>

                            {{-- KECAMATAN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Kecamatan*</label>
                                <select id="kecamatan" 
                                        name="kecamatan_id" 
                                        class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                        required>
                                    <option value="">-- Pilih Kecamatan --</option>
                                    @if($partnerKecamatan->kabupaten_id)
                                        @foreach($kecamatans ?? [] as $kec)
                                            <option value="{{ $kec->id }}" 
                                                {{ old('kecamatan_id', $partnerKecamatan->kecamatan_id) == $kec->id ? 'selected' : '' }}>
                                                {{ $kec->nama }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            {{-- NAMA PERUSAHAAN --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Perusahaan*</label>
                                <input type="text"
                                       name="nama_perusahaan"
                                       value="{{ old('nama_perusahaan', $partnerKecamatan->nama_perusahaan) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- NAMA PIC --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama PIC*</label>
                                <input type="text"
                                       name="nama_pic"
                                       value="{{ old('nama_pic', $partnerKecamatan->nama_pic) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- EMAIL --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                                <input type="email"
                                       name="email"
                                       value="{{ old('email', $partnerKecamatan->email) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700">
                            </div>

                            {{-- NO HP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No HP*</label>
                                <input type="text"
                                       name="no_hp"
                                       value="{{ old('no_hp', $partnerKecamatan->no_hp) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- NO KTP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No KTP*</label>
                                <input type="text"
                                       name="no_ktp"
                                       value="{{ old('no_ktp', $partnerKecamatan->no_ktp) }}"
                                       class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                       required>
                            </div>

                            {{-- NO NPWP --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No NPWP*</label>
                                <input type="text"
                                       name="no_npwp"
                                       value="{{ old('no_npwp', $partnerKecamatan->no_npwp) }}"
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
                                    <option value="individu" {{ old('tipe', $partnerKecamatan->tipe) == 'individu' ? 'selected' : '' }}>Individu</option>
                                    <option value="perusahaan" {{ old('tipe', $partnerKecamatan->tipe) == 'perusahaan' ? 'selected' : '' }}>Perusahaan</option>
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
                                            {{ old('keanggotaan_id', $partnerKecamatan->keanggotaan_id) == $item->id ? 'selected' : '' }}>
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
                                          required>{{ old('alamat', $partnerKecamatan->alamat) }}</textarea>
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
                                       value="{{ old('latitude', $partnerKecamatan->latitude) }}"
                                       readonly
                                       class="px-3 py-2 rounded border border-gray-300 bg-gray-100 text-gray-700 text-sm">

                                <input type="text"
                                       name="longitude"
                                       id="longitude"
                                       value="{{ old('longitude', $partnerKecamatan->longitude) }}"
                                       readonly
                                       class="px-3 py-2 rounded border border-gray-300 bg-gray-100 text-gray-700 text-sm">
                            </div>

{{-- FOTO KTP --}}
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">
        Upload Foto KTP
    </label>

    <!-- @if($partnerKecamatan->upload_foto_ktp)
    <div class="mb-2">
        <img src="{{ Storage::url($partnerKecamatan->upload_foto_ktp) }}" 
             alt="Foto KTP" 
             class="max-h-32 rounded border">
        <p class="text-xs text-gray-500 mt-1">Foto KTP saat ini</p>
    </div>
    @endif -->

    <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
        {{ $errors->has('upload_foto_ktp') ? 'border-red-500' : 'border-gray-300' }}"
        id="preview_ktp_container">

        <input type="file"
            name="upload_foto_ktp"
            id="upload_foto_ktp"
            class="hidden"
            accept="image/*">

        <label for="upload_foto_ktp" class="cursor-pointer block">
            <div id="preview_ktp_placeholder" class="{{ $partnerKecamatan->upload_foto_ktp ? 'hidden' : '' }}">
                <div class="text-gray-400 mb-2">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500">Upload foto baru (kosongkan jika tidak diubah)</p>
            </div>

            <img id="preview_ktp_image" 
                 class="{{ $partnerKecamatan->upload_foto_ktp ? 'max-h-48 mx-auto rounded' : 'hidden' }}" 
                 src="{{ $partnerKecamatan->upload_foto_ktp ? Storage::url($partnerKecamatan->upload_foto_ktp) : '' }}" />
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
        Upload Foto NPWP
    </label>

    <!-- @if($partnerKecamatan->upload_foto_npwp)
    <div class="mb-2">
        <img src="{{ Storage::url($partnerKecamatan->upload_foto_npwp) }}" 
             alt="Foto NPWP" 
             class="max-h-32 rounded border">
        <p class="text-xs text-gray-500 mt-1">Foto NPWP saat ini</p>
    </div>
    @endif -->

    <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
        {{ $errors->has('upload_foto_npwp') ? 'border-red-500' : 'border-gray-300' }}"
        id="preview_npwp_container">

        <input type="file"
            name="upload_foto_npwp"
            id="upload_foto_npwp"
            class="hidden"
            accept="image/*">

        <label for="upload_foto_npwp" class="cursor-pointer block">
            <div id="preview_npwp_placeholder" class="{{ $partnerKecamatan->upload_foto_npwp ? 'hidden' : '' }}">
                <div class="text-gray-400 mb-2">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500">Upload foto baru (kosongkan jika tidak diubah)</p>
            </div>

            <img id="preview_npwp_image" 
                 class="{{ $partnerKecamatan->upload_foto_npwp ? 'max-h-48 mx-auto rounded' : 'hidden' }}" 
                 src="{{ $partnerKecamatan->upload_foto_npwp ? Storage::url($partnerKecamatan->upload_foto_npwp) : '' }}" />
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
        Upload Foto Pribadi
    </label>

    <!-- @if($partnerKecamatan->upload_foto_pribadi)
    <div class="mb-2">
        <img src="{{ Storage::url($partnerKecamatan->upload_foto_pribadi) }}" 
             alt="Foto Pribadi" 
             class="max-h-32 rounded border">
        <p class="text-xs text-gray-500 mt-1">Foto Pribadi saat ini</p>
    </div>
    @endif -->

    <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
        {{ $errors->has('upload_foto_pribadi') ? 'border-red-500' : 'border-gray-300' }}"
        id="preview_pribadi_container">

        <input type="file"
            name="upload_foto_pribadi"
            id="upload_foto_pribadi"
            class="hidden"
            accept="image/*">

        <label for="upload_foto_pribadi" class="cursor-pointer block">
            <div id="preview_pribadi_placeholder" class="{{ $partnerKecamatan->upload_foto_pribadi ? 'hidden' : '' }}">
                <div class="text-gray-400 mb-2">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500">Upload foto baru (kosongkan jika tidak diubah)</p>
            </div>

            <img id="preview_pribadi_image" 
                 class="{{ $partnerKecamatan->upload_foto_pribadi ? 'max-h-48 mx-auto rounded' : 'hidden' }}" 
                 src="{{ $partnerKecamatan->upload_foto_pribadi ? Storage::url($partnerKecamatan->upload_foto_pribadi) : '' }}" />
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
        Upload Foto Kantor
    </label>

    <!-- @if($partnerKecamatan->upload_foto_kantor)
    <div class="mb-2">
        <img src="{{ Storage::url($partnerKecamatan->upload_foto_kantor) }}" 
             alt="Foto Kantor" 
             class="max-h-32 rounded border">
        <p class="text-xs text-gray-500 mt-1">Foto Kantor saat ini</p>
    </div>
    @endif -->

    <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
        {{ $errors->has('upload_foto_kantor') ? 'border-red-500' : 'border-gray-300' }}"
        id="preview_kantor_container">

        <input type="file"
            name="upload_foto_kantor"
            id="upload_foto_kantor"
            class="hidden"
            accept="image/*">

        <label for="upload_foto_kantor" class="cursor-pointer block">
            <div id="preview_kantor_placeholder" class="{{ $partnerKecamatan->upload_foto_kantor ? 'hidden' : '' }}">
                <div class="text-gray-400 mb-2">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500">Upload foto baru (kosongkan jika tidak diubah)</p>
            </div>

            <img id="preview_kantor_image" 
                 class="{{ $partnerKecamatan->upload_foto_kantor ? 'max-h-48 mx-auto rounded' : 'hidden' }}" 
                 src="{{ $partnerKecamatan->upload_foto_kantor ? Storage::url($partnerKecamatan->upload_foto_kantor) : '' }}" />
            <p id="preview_kantor_filename" class="hidden text-sm text-gray-700 mt-2 font-medium"></p>
        </label>
    </div>

    @error('upload_foto_kantor')
        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
    @enderror
</div>

                            <!-- {{-- STATUS PARTNER --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Status Partner*</label>
                                <select name="status_partner"
                                        id="status_partner"
                                        class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
                                        required>
                                    <option value="calon" {{ old('status_partner', $partnerKecamatan->status_partner) == 'calon' ? 'selected' : '' }}>
                                        Calon Partner
                                    </option>
                                    <option value="aktif" {{ old('status_partner', $partnerKecamatan->status_partner) == 'aktif' ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                </select>
                            </div> -->

                        </div>

                    </div>

                    {{-- BUTTONS --}}
                    <div class="px-6 py-4 bg-gray-100 border-t border-gray-200 flex justify-end gap-3 relative z-10">
                        <a href="{{ route('partner-kecamatan.index') }}"
                           class="px-6 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded font-medium">
                            Kembali
                        </a>
                        <button type="submit"
                                id="btnSubmit"
                                class="px-6 py-2 bg-green-500 hover:bg-green-600 text-white rounded font-medium">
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

                const provinsi  = document.getElementById('provinsi');
                const kabupaten = document.getElementById('kabupaten');
                const kecamatan = document.getElementById('kecamatan');
                const alamat    = document.getElementById('alamat');

                // Simpan data yang sudah dipilih
                const selectedProvinsi = '{{ $partnerKecamatan->provinsi_id }}';
                const selectedKabupaten = '{{ $partnerKecamatan->kabupaten_id }}';
                const selectedKecamatan = '{{ $partnerKecamatan->kecamatan_id }}';

                function loadKabupaten(provId, selectedKab = null) {
                    kabupaten.innerHTML = '<option value="">Loading...</option>';
                    kecamatan.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

                    fetch('/ajax/wilayah/kabupaten/' + provId)
                        .then(res => res.json())
                        .then(data => {
                            kabupaten.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';

                            data.forEach(item => {
                                const selected = (selectedKab && selectedKab == item.id) ? 'selected' : '';
                                kabupaten.innerHTML += 
                                    `<option value="${item.id}" ${selected}>${item.nama}</option>`;
                            });

                            if (selectedKab) {
                                loadKecamatan(selectedKab, selectedKecamatan);
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            kabupaten.innerHTML = '<option value="">Gagal load</option>';
                        });
                }

                function loadKecamatan(kabId, selectedKec = null) {
                    kecamatan.innerHTML = '<option value="">Loading...</option>';

                    fetch('/ajax/wilayah/kecamatan/' + kabId)
                        .then(res => res.json())
                        .then(data => {
                            kecamatan.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';

                            data.forEach(item => {
                                const selected = (selectedKec && selectedKec == item.id) ? 'selected' : '';
                                kecamatan.innerHTML += 
                                    `<option value="${item.id}" ${selected}>${item.nama}</option>`;
                            });
                        })
                        .catch(err => {
                            console.error(err);
                            kecamatan.innerHTML = '<option value="">Gagal load</option>';
                        });
                }

                // Load initial data
                if (selectedProvinsi) {
                    loadKabupaten(selectedProvinsi, selectedKabupaten);
                }

                provinsi?.addEventListener('change', function () {
                    if (this.value) {
                        loadKabupaten(this.value);
                        geocodeLocation(this.options[this.selectedIndex].text + ", Indonesia");
                    } else {
                        kabupaten.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';
                        kecamatan.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                    }
                });

                kabupaten?.addEventListener('change', function () {
                    if (this.value) {
                        loadKecamatan(this.value);
                        
                        const provText = provinsi.options[provinsi.selectedIndex].text;
                        const kabText  = this.options[this.selectedIndex].text;
                        geocodeLocation(kabText + ", " + provText + ", Indonesia");
                    } else {
                        kecamatan.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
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

                // Map initialization
                const map = L.map('map', {
                    scrollWheelZoom: 'center'
                }).setView([-2.5489, 118.0149], 5);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
                    .addTo(map);

                let marker;

                const existingLat = "{{ $partnerKecamatan->latitude }}";
                const existingLng = "{{ $partnerKecamatan->longitude }}";

                if (existingLat && existingLng) {
                    setMarker(parseFloat(existingLat), parseFloat(existingLng));
                    map.setView([parseFloat(existingLat), parseFloat(existingLng)], 14);
                }

                function setMarker(lat, lng) {
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;

                    if (marker) {
                        marker.setLatLng([lat, lng]);
                    } else {
                        marker = L.marker([lat, lng]).addTo(map);
                    }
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

               // Image Preview functions
// Preview Foto KTP
document.getElementById('upload_foto_ktp')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = document.getElementById('preview_ktp_image');
            img.src = event.target.result;
            img.classList.remove('hidden');
            document.getElementById('preview_ktp_placeholder')?.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Preview Foto NPWP
document.getElementById('upload_foto_npwp')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = document.getElementById('preview_npwp_image');
            img.src = event.target.result;
            img.classList.remove('hidden');
            document.getElementById('preview_npwp_placeholder')?.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Preview Foto Pribadi
document.getElementById('upload_foto_pribadi')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = document.getElementById('preview_pribadi_image');
            img.src = event.target.result;
            img.classList.remove('hidden');
            document.getElementById('preview_pribadi_placeholder')?.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Preview Foto Kantor
document.getElementById('upload_foto_kantor')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = document.getElementById('preview_kantor_image');
            img.src = event.target.result;
            img.classList.remove('hidden');
            document.getElementById('preview_kantor_placeholder')?.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Setup preview for all file inputs
setupImagePreview('upload_foto_ktp', 'preview_ktp_placeholder', 'preview_ktp_image', 'preview_ktp_filename');
setupImagePreview('upload_foto_npwp', 'preview_npwp_placeholder', 'preview_npwp_image', 'preview_npwp_filename');
setupImagePreview('upload_foto_pribadi', 'preview_pribadi_placeholder', 'preview_pribadi_image', 'preview_pribadi_filename');
setupImagePreview('upload_foto_kantor', 'preview_kantor_placeholder', 'preview_kantor_image', 'preview_kantor_filename');

                // Form submit loading state
                document.querySelector('form').addEventListener('submit', function () {
                    const btn = document.getElementById('btnSubmit');
                    btn.disabled = true;
                    btn.innerHTML = 'Menyimpan...';
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                });

            });
            // Preview Foto KTP
const ktpInput = document.getElementById('upload_foto_ktp');
const ktpImg = document.getElementById('preview_ktp_image');
const ktpPlaceholder = document.getElementById('preview_ktp_placeholder');

if (ktpInput) {
    ktpInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                if (ktpImg) {
                    ktpImg.src = event.target.result;
                    ktpImg.classList.remove('hidden');
                }
                if (ktpPlaceholder) {
                    ktpPlaceholder.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        }
    });
}

// Preview Foto NPWP
const npwpInput = document.getElementById('upload_foto_npwp');
const npwpImg = document.getElementById('preview_npwp_image');
const npwpPlaceholder = document.getElementById('preview_npwp_placeholder');

if (npwpInput) {
    npwpInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                if (npwpImg) {
                    npwpImg.src = event.target.result;
                    npwpImg.classList.remove('hidden');
                }
                if (npwpPlaceholder) {
                    npwpPlaceholder.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        }
    });
}

// Preview Foto Pribadi
const pribadiInput = document.getElementById('upload_foto_pribadi');
const pribadiImg = document.getElementById('preview_pribadi_image');
const pribadiPlaceholder = document.getElementById('preview_pribadi_placeholder');

if (pribadiInput) {
    pribadiInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                if (pribadiImg) {
                    pribadiImg.src = event.target.result;
                    pribadiImg.classList.remove('hidden');
                }
                if (pribadiPlaceholder) {
                    pribadiPlaceholder.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        }
    });
}

// Preview Foto Kantor
const kantorInput = document.getElementById('upload_foto_kantor');
const kantorImg = document.getElementById('preview_kantor_image');
const kantorPlaceholder = document.getElementById('preview_kantor_placeholder');

if (kantorInput) {
    kantorInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                if (kantorImg) {
                    kantorImg.src = event.target.result;
                    kantorImg.classList.remove('hidden');
                }
                if (kantorPlaceholder) {
                    kantorPlaceholder.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        }
    });
}
            </script>

        </div>
    </div>
</x-app-layout>