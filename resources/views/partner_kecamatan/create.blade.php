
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
                      action="{{ route('partner-kecamatan.store') }}"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                        
                        {{-- LEFT COLUMN --}}
                        <div class="p-6 space-y-4 border-r border-gray-200">

                            @php
    $user = auth()->user();
    $isAdmin = $user->hasRole('admin_pusat');
    $isPartner = $user->hasRole('partner');
    $isSbu = $user->hasRole('sbu_koordinator');
    
    // Data untuk partner (terkunci)
    $partnerProvinsiId = null;
    $partnerProvinsiNama = '-';
    
    if ($isPartner) {
        $partnerData = \App\Models\Partner::with('provinsi')->find($user->partner_id);
        if ($partnerData) {
            $partnerProvinsiId = $partnerData->provinsi_id;
            $partnerProvinsiNama = $partnerData->provinsi->nama ?? '-';
        }
    }
    
    // Data untuk SBU (provinsi dalam naungan)
    $sbuProvinsiIds = [];
    if ($isSbu) {
        $sbu = \App\Models\SbuKoordinator::with('provinsis')->find($user->sbu_id);
        if ($sbu) {
            $sbuProvinsiIds = $sbu->provinsis->pluck('id')->toArray();
        }
    }
@endphp
{{-- PILIH SBU (khusus admin pusat) --}}
@if($isAdmin)
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih SBU*</label>
    <select id="sbu_filter" 
            name="sbu_filter"
            class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 focus:ring-blue-500 focus:border-blue-500">
        <option value="">-- Pilih SBU --</option>
        @foreach($allSbus as $sbu)
            <option value="{{ $sbu->id }}" 
                    data-provinsi-ids="{{ json_encode($sbu->provinsis->pluck('id')) }}"
                    {{ old('sbu_filter', $selectedSbuId ?? '') == $sbu->id ? 'selected' : '' }}>
                {{ $sbu->nama_sbu }}
            </option>
        @endforeach
    </select>
</div>
@endif
{{-- PROVINSI --}}
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Provinsi*</label>
    
    @if($isPartner)
        <input type="hidden" name="provinsi_id" value="{{ $partnerProvinsiId }}">
        <input type="text" value="{{ $partnerProvinsiNama }}" disabled
               class="w-full px-3 py-2 rounded border border-gray-300 bg-gray-100 text-gray-500">
    @elseif($isAdmin)
        {{-- ADMIN: provinsi tergantung SBU yang dipilih --}}
        <select id="provinsi" 
                name="provinsi_id" 
                class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 focus:ring-blue-500 focus:border-blue-500"
                required>
            <option value="">-- Pilih Provinsi --</option>
            @foreach($provinsis as $provinsi)
                <option value="{{ $provinsi->id }}" {{ old('provinsi_id', $selectedProvinsiId ?? '') == $provinsi->id ? 'selected' : '' }}>
                    {{ $provinsi->nama }}
                </option>
            @endforeach
        </select>
    @elseif($isSbu)
        {{-- SBU: provinsi terbatas --}}
        <select id="provinsi" 
                name="provinsi_id" 
                class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 focus:ring-blue-500 focus:border-blue-500"
                required>
            <option value="">-- Pilih Provinsi --</option>
            @foreach($provinsis as $provinsi)
                <option value="{{ $provinsi->id }}" {{ old('provinsi_id', $selectedProvinsiId ?? '') == $provinsi->id ? 'selected' : '' }}>
                    {{ $provinsi->nama }}
                </option>
            @endforeach
        </select>
    @endif
</div>

{{-- KABUPATEN --}}
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Kabupaten/Kota*</label>
    
    @if($isPartner)
        {{-- PARTNER: Kabupaten terkunci --}}
        @php
            $partnerKabupatenId = null;
            $partnerKabupatenNama = '-';
            if ($partnerData) {
                $partnerKabupatenId = $partnerData->kabupaten_id;
                $partnerKabupatenNama = $partnerData->kabupaten->nama ?? '-';
            }
        @endphp
        <input type="hidden" name="kabupaten_id" value="{{ $partnerKabupatenId }}">
        <input type="text" 
               value="{{ $partnerKabupatenNama }}" 
               disabled
               class="w-full px-3 py-2 rounded border border-gray-300 bg-gray-100 text-gray-500">
    @else
        <select id="kabupaten" 
                name="kabupaten_id" 
                class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 focus:ring-blue-500 focus:border-blue-500"
                required>
            <option value="">-- Pilih Kabupaten --</option>
        </select>
    @endif
</div>

{{-- PILIH PARTNER INDUK (untuk Admin & SBU) --}}
@if($isAdmin || $isSbu)
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Partner Induk*</label>
    <select name="partner_induk_id" 
            id="partner_induk_id"
            class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700"
            required>
        <option value="">-- Pilih Partner Induk --</option>
        @foreach($partners as $partner)
            <option value="{{ $partner->id }}" 
                    data-kabupaten-id="{{ $partner->kabupaten_id }}"
                    {{ old('partner_induk_id') == $partner->id ? 'selected' : '' }}>
                {{ $partner->kode_partner }} - {{ $partner->nama_perusahaan }}
            </option>
        @endforeach
    </select>
</div>
@endif

{{-- KECAMATAN --}}
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Kecamatan*</label>
    <select id="kecamatan" 
            name="kecamatan_id" 
            class="w-full px-3 py-2 rounded border border-gray-300 bg-white text-gray-700 focus:ring-blue-500 focus:border-blue-500"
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

    <!-- @if(session('temp_files.temp_ktp'))
    <div class="mb-2">
        <img src="{{ asset('storage/' . session('temp_files.temp_ktp')) }}" 
             class="max-h-32 rounded border">
        <p class="text-xs text-green-600 mt-1">Foto sudah dipilih</p>
    </div>
    @endif -->

    <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
        {{ $errors->has('upload_foto_ktp') ? 'border-red-500' : 'border-gray-300' }}"
        id="preview_ktp_container">

        <input type="file"
            name="upload_foto_ktp"
            id="upload_foto_ktp"
            class="hidden"
            accept="image/*"
          >

        <label for="upload_foto_ktp" class="cursor-pointer block">
            <div id="preview_ktp_placeholder" class="{{ session('temp_files.temp_ktp') ? 'hidden' : '' }}">
                <div class="text-gray-400 mb-2">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500">Upload foto</p>
            </div>

            <img id="preview_ktp_image" 
                 class="max-h-48 mx-auto rounded {{ session('temp_files.temp_ktp') ? '' : 'hidden' }}" 
                 src="{{ session('temp_files.temp_ktp') ? asset('storage/' . session('temp_files.temp_ktp')) : '' }}" />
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

    <!-- @if(session('temp_files.temp_npwp'))
    <div class="mb-2">
        <img src="{{ asset('storage/' . session('temp_files.temp_npwp')) }}" 
             class="max-h-32 rounded border">
        <p class="text-xs text-green-600 mt-1">Foto sudah dipilih</p>
    </div>
    @endif -->

    <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
        {{ $errors->has('upload_foto_npwp') ? 'border-red-500' : 'border-gray-300' }}"
        id="preview_npwp_container">

        <input type="file"
            name="upload_foto_npwp"
            id="upload_foto_npwp"
            class="hidden"
            accept="image/*"
           >

        <label for="upload_foto_npwp" class="cursor-pointer block">
            <div id="preview_npwp_placeholder" class="{{ session('temp_files.temp_npwp') ? 'hidden' : '' }}">
                <div class="text-gray-400 mb-2">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500">Upload foto</p>
            </div>

            <img id="preview_npwp_image" 
                 class="max-h-48 mx-auto rounded {{ session('temp_files.temp_npwp') ? '' : 'hidden' }}" 
                 src="{{ session('temp_files.temp_npwp') ? asset('storage/' . session('temp_files.temp_npwp')) : '' }}" />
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

    <!-- @if(session('temp_files.temp_pribadi'))
    <div class="mb-2">
        <img src="{{ asset('storage/' . session('temp_files.temp_pribadi')) }}" 
             class="max-h-32 rounded border">
        <p class="text-xs text-green-600 mt-1">Foto sudah dipilih</p>
    </div>
    @endif -->

    <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
        {{ $errors->has('upload_foto_pribadi') ? 'border-red-500' : 'border-gray-300' }}"
        id="preview_pribadi_container">

        <input type="file"
            name="upload_foto_pribadi"
            id="upload_foto_pribadi"
            class="hidden"
            accept="image/*"
           >

        <label for="upload_foto_pribadi" class="cursor-pointer block">
            <div id="preview_pribadi_placeholder" class="{{ session('temp_files.temp_pribadi') ? 'hidden' : '' }}">
                <div class="text-gray-400 mb-2">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500">Upload foto</p>
            </div>

            <img id="preview_pribadi_image" 
                 class="max-h-48 mx-auto rounded {{ session('temp_files.temp_pribadi') ? '' : 'hidden' }}" 
                 src="{{ session('temp_files.temp_pribadi') ? asset('storage/' . session('temp_files.temp_pribadi')) : '' }}" />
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

    <!-- @if(session('temp_files.temp_kantor'))
    <div class="mb-2">
        <img src="{{ asset('storage/' . session('temp_files.temp_kantor')) }}" 
             class="max-h-32 rounded border">
        <p class="text-xs text-green-600 mt-1">Foto sudah dipilih</p>
    </div>
    @endif -->

    <div class="border-2 border-dashed rounded-lg p-8 text-center bg-white
        {{ $errors->has('upload_foto_kantor') ? 'border-red-500' : 'border-gray-300' }}"
        id="preview_kantor_container">

        <input type="file"
            name="upload_foto_kantor"
            id="upload_foto_kantor"
            class="hidden"
            accept="image/*"
            >

        <label for="upload_foto_kantor" class="cursor-pointer block">
            <div id="preview_kantor_placeholder" class="{{ session('temp_files.temp_kantor') ? 'hidden' : '' }}">
                <div class="text-gray-400 mb-2">
                    <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500">Upload foto</p>
            </div>

            <img id="preview_kantor_image" 
                 class="max-h-48 mx-auto rounded {{ session('temp_files.temp_kantor') ? '' : 'hidden' }}" 
                 src="{{ session('temp_files.temp_kantor') ? asset('storage/' . session('temp_files.temp_kantor')) : '' }}" />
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
                                    <option value="calon" {{ old('status_partner') == 'calon' ? 'selected' : '' }}>
                                        Calon Partner
                                    </option>
                                    <option value="aktif" {{ old('status_partner') == 'aktif' ? 'selected' : '' }}>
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

                    fetch('/ajax/wilayah/kabupaten/' + provId)
                        .then(res => res.json())
                        .then(data => {
                            kabupaten.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';

                            data.forEach(item => {
                                kabupaten.innerHTML += 
                                    `<option value="${item.id}" ${'{{ old('kabupaten_id') }}' == item.id ? 'selected' : ''}>${item.id} - ${item.nama}</option>`;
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

                    fetch('/ajax/wilayah/kecamatan/' + kabId)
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

                // Form submit loading state
                document.querySelector('form').addEventListener('submit', function () {
                    const btn = document.getElementById('btnSubmit');
                    btn.disabled = true;
                    btn.innerHTML = 'Menyimpan...';
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                });

            });
            // Preview Image Functions - CLEAN VERSION
document.addEventListener('DOMContentLoaded', function() {
    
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
    
    // Validasi sebelum submit
    // Ganti bagian validasi submit dengan ini
form.addEventListener('submit', function(e) {
    const ktpFile = document.getElementById('upload_foto_ktp');
    const npwpFile = document.getElementById('upload_foto_npwp');
    const pribadiFile = document.getElementById('upload_foto_pribadi');
    const kantorFile = document.getElementById('upload_foto_kantor');
    
    let hasError = false;
    let errorMessage = '';
    
    // Cek apakah file sudah dipilih ATAU sudah ada temporary
    const hasTempKtp = document.getElementById('preview_ktp_image').src && 
                       !document.getElementById('preview_ktp_image').classList.contains('hidden');
    const hasTempNpwp = document.getElementById('preview_npwp_image').src && 
                        !document.getElementById('preview_npwp_image').classList.contains('hidden');
    const hasTempPribadi = document.getElementById('preview_pribadi_image').src && 
                           !document.getElementById('preview_pribadi_image').classList.contains('hidden');
    const hasTempKantor = document.getElementById('preview_kantor_image').src && 
                          !document.getElementById('preview_kantor_image').classList.contains('hidden');
    
    if (!ktpFile.files.length && !hasTempKtp) {
        document.getElementById('preview_ktp_container').classList.add('border-red-500');
        errorMessage += 'Foto KTP, ';
        hasError = true;
    } else {
        document.getElementById('preview_ktp_container').classList.remove('border-red-500');
    }
    
    if (!npwpFile.files.length && !hasTempNpwp) {
        document.getElementById('preview_npwp_container').classList.add('border-red-500');
        errorMessage += 'Foto NPWP, ';
        hasError = true;
    } else {
        document.getElementById('preview_npwp_container').classList.remove('border-red-500');
    }
    
    if (!pribadiFile.files.length && !hasTempPribadi) {
        document.getElementById('preview_pribadi_container').classList.add('border-red-500');
        errorMessage += 'Foto Pribadi, ';
        hasError = true;
    } else {
        document.getElementById('preview_pribadi_container').classList.remove('border-red-500');
    }
    
    if (!kantorFile.files.length && !hasTempKantor) {
        document.getElementById('preview_kantor_container').classList.add('border-red-500');
        errorMessage += 'Foto Kantor, ';
        hasError = true;
    } else {
        document.getElementById('preview_kantor_container').classList.remove('border-red-500');
    }
    
    if (hasError) {
        e.preventDefault();
        errorMessage = errorMessage.slice(0, -2);
        alert('⚠️ Mohon upload: ' + errorMessage);
        
        const firstError = document.querySelector('.border-red-500');
        if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
        
        // Hapus border merah saat user memilih file
        const fileInputs = ['upload_foto_ktp', 'upload_foto_npwp', 'upload_foto_pribadi', 'upload_foto_kantor'];
        fileInputs.forEach(id => {
            const input = document.getElementById(id);
            if (input) {
                input.addEventListener('change', function() {
                    const containerId = 'preview_' + this.id.replace('upload_foto_', '') + '_container';
                    const container = document.getElementById(containerId);
                    if (container) container.classList.remove('border-red-500');
                });
            }
        });
    }
});
            </script>

        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const provinsiSelect = document.getElementById('provinsi');
    const kabupatenSelect = document.getElementById('kabupaten');
    const kecamatanSelect = document.getElementById('kecamatan');
    
    @php
        $isPartner = $isPartner ?? false;
        $isSbu = $isSbu ?? false;
        $isAdmin = $isAdmin ?? true;
        
        $selectedProvinsiId = old('provinsi_id', $partnerProvinsiId ?? '');
        $selectedKabupatenId = old('kabupaten_id', $partnerKabupatenId ?? '');
        $selectedKecamatanId = old('kecamatan_id', '');
    @endphp
    
    const isPartner = {{ $isPartner ? 'true' : 'false' }};
    const selectedProvinsiId = "{{ $selectedProvinsiId }}";
    const selectedKabupatenId = "{{ $selectedKabupatenId }}";
    const selectedKecamatanId = "{{ $selectedKecamatanId }}";
    
    // Data dari server (SEMUA DATA WILAYAH)
    const allKabupatens = @json($allKabupatens ?? collect());
    const allKecamatans = @json($allKecamatans ?? collect());
    
    function loadKabupaten(provinsiId) {
        if (isPartner) return;
        
        kabupatenSelect.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';
        
        if (provinsiId && allKabupatens.length > 0) {
            const filteredKabupatens = allKabupatens.filter(kab => kab.parent_id == provinsiId);
            
            filteredKabupatens.forEach(kab => {
                const option = document.createElement('option');
                option.value = kab.id;
                option.textContent = kab.nama;
                if (kab.id == selectedKabupatenId) {
                    option.selected = true;
                }
                kabupatenSelect.appendChild(option);
            });
        }
        
        // Reset kecamatan
        kecamatanSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
        
        // Load kecamatan jika ada kabupaten terpilih
        if (selectedKabupatenId && !isPartner) {
            loadKecamatan(selectedKabupatenId);
        }
    }
    
    function loadKecamatan(kabupatenId) {
        kecamatanSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
        
        if (kabupatenId && allKecamatans.length > 0) {
            const filteredKecamatans = allKecamatans.filter(kec => kec.parent_id == kabupatenId);
            
            filteredKecamatans.forEach(kec => {
                const option = document.createElement('option');
                option.value = kec.id;
                option.textContent = kec.nama;
                if (kec.id == selectedKecamatanId) {
                    option.selected = true;
                }
                kecamatanSelect.appendChild(option);
            });
        }
    }
    
    // Event listener untuk provinsi (hanya jika bukan partner)
    if (provinsiSelect && !isPartner) {
        provinsiSelect.addEventListener('change', function() {
            loadKabupaten(this.value);
        });
        
        // Load initial kabupaten
        if (selectedProvinsiId) {
            loadKabupaten(selectedProvinsiId);
        } else if (provinsiSelect.value) {
            loadKabupaten(provinsiSelect.value);
        }
    }
    
    // Event listener untuk kabupaten
    if (kabupatenSelect && !isPartner) {
        kabupatenSelect.addEventListener('change', function() {
            loadKecamatan(this.value);
        });
    }
    
    // Untuk PARTNER: load kecamatan langsung
    if (isPartner && selectedKabupatenId) {
        loadKecamatan(selectedKabupatenId);
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const kabupatenSelect = document.getElementById('kabupaten');
    const partnerSelect = document.getElementById('partner_induk_id');
    
    if (kabupatenSelect && partnerSelect) {
        function filterPartnerByKabupaten() {
            const selectedKabupatenId = kabupatenSelect.value;
            const options = partnerSelect.querySelectorAll('option');
            
            options.forEach(option => {
                if (option.value === '') return;
                
                const kabupatenId = option.getAttribute('data-kabupaten-id');
                
                if (!selectedKabupatenId || kabupatenId == selectedKabupatenId) {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });
            
            // Reset pilihan jika partner yang dipilih tidak tersedia
            if (partnerSelect.value) {
                const selectedOption = partnerSelect.options[partnerSelect.selectedIndex];
                if (selectedOption && selectedOption.style.display === 'none') {
                    partnerSelect.value = '';
                }
            }
        }
        
        kabupatenSelect.addEventListener('change', filterPartnerByKabupaten);
        filterPartnerByKabupaten();
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter provinsi berdasarkan SBU yang dipilih (khusus admin)
    const sbuFilter = document.getElementById('sbu_filter');
    const provinsiSelect = document.getElementById('provinsi');
    
    if (sbuFilter && provinsiSelect) {
        // Data provinsi per SBU dari server
        const sbuProvinsiMap = @json($sbuProvinsiMap ?? []);
        
        // Data semua provinsi dari server
        const allProvinsisData = @json($allProvinsis ?? collect());
        
        function loadProvinsiBySbu(selectedSbuId) {
            // Kosongkan dulu select provinsi
            provinsiSelect.innerHTML = '<option value="">-- Pilih Provinsi --</option>';
            
            if (!selectedSbuId) {
                // Jika tidak ada SBU dipilih, tampilkan semua provinsi
                allProvinsisData.forEach(provinsi => {
                    const option = document.createElement('option');
                    option.value = provinsi.id;
                    option.textContent = provinsi.nama;
                    if (provinsi.id == "{{ old('provinsi_id', $selectedProvinsiId ?? '') }}") {
                        option.selected = true;
                    }
                    provinsiSelect.appendChild(option);
                });
            } else {
                // Filter provinsi berdasarkan SBU yang dipilih
                const allowedProvinsiIds = sbuProvinsiMap[selectedSbuId] || [];
                const filteredProvinsis = allProvinsisData.filter(p => allowedProvinsiIds.includes(p.id));
                
                filteredProvinsis.forEach(provinsi => {
                    const option = document.createElement('option');
                    option.value = provinsi.id;
                    option.textContent = provinsi.nama;
                    if (provinsi.id == "{{ old('provinsi_id', $selectedProvinsiId ?? '') }}") {
                        option.selected = true;
                    }
                    provinsiSelect.appendChild(option);
                });
            }
            
            // Trigger change untuk load kabupaten
            if (provinsiSelect.value) {
                const event = new Event('change');
                provinsiSelect.dispatchEvent(event);
            }
        }
        
        sbuFilter.addEventListener('change', function() {
            loadProvinsiBySbu(this.value);
            // Reset kabupaten & kecamatan
            const kabupatenSelect = document.getElementById('kabupaten');
            const kecamatanSelect = document.getElementById('kecamatan');
            if (kabupatenSelect) kabupatenSelect.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';
            if (kecamatanSelect) kecamatanSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
        });
        
        // Load initial provinsi berdasarkan SBU yang sudah dipilih
        const initialSbuId = sbuFilter.value;
        loadProvinsiBySbu(initialSbuId);
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    form.addEventListener('submit', function(e) {
        const fotoKtp = document.getElementById('upload_foto_ktp');
        const fotoNpwp = document.getElementById('upload_foto_npwp');
        const fotoPribadi = document.getElementById('upload_foto_pribadi');
        const fotoKantor = document.getElementById('upload_foto_kantor');
        
        let hasError = false;
        let errorMessage = '';
        
        // Cek apakah file sudah dipilih
        if (!fotoKtp.files.length) {
            document.getElementById('preview_ktp_container').classList.add('border-red-500');
            errorMessage += 'Foto KTP, ';
            hasError = true;
        } else {
            document.getElementById('preview_ktp_container').classList.remove('border-red-500');
        }
        
        if (!fotoNpwp.files.length) {
            document.getElementById('preview_npwp_container').classList.add('border-red-500');
            errorMessage += 'Foto NPWP, ';
            hasError = true;
        } else {
            document.getElementById('preview_npwp_container').classList.remove('border-red-500');
        }
        
        if (!fotoPribadi.files.length) {
            document.getElementById('preview_pribadi_container').classList.add('border-red-500');
            errorMessage += 'Foto Pribadi, ';
            hasError = true;
        } else {
            document.getElementById('preview_pribadi_container').classList.remove('border-red-500');
        }
        
        if (!fotoKantor.files.length) {
            document.getElementById('preview_kantor_container').classList.add('border-red-500');
            errorMessage += 'Foto Kantor, ';
            hasError = true;
        } else {
            document.getElementById('preview_kantor_container').classList.remove('border-red-500');
        }
        
        if (hasError) {
            e.preventDefault();
            errorMessage = errorMessage.slice(0, -2);
            alert('⚠️ Mohon upload: ' + errorMessage);
            
            // Scroll ke foto pertama yang bermasalah
            const firstError = document.querySelector('.border-red-500');
            if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
    
    // Hapus border merah saat user memilih file
    const fileInputs = ['upload_foto_ktp', 'upload_foto_npwp', 'upload_foto_pribadi', 'upload_foto_kantor'];
    fileInputs.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener('change', function() {
                const containerId = this.id.replace('upload_foto', 'preview') + '_container';
                const container = document.getElementById(containerId);
                if (container) container.classList.remove('border-red-500');
            });
        }
    });
});
</script>
<script>
// Preview Foto KTP
document.getElementById('upload_foto_ktp').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = document.getElementById('preview_ktp_image');
            img.src = event.target.result;
            img.classList.remove('hidden');
            document.getElementById('preview_ktp_placeholder').classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Preview Foto NPWP
document.getElementById('upload_foto_npwp').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = document.getElementById('preview_npwp_image');
            img.src = event.target.result;
            img.classList.remove('hidden');
            document.getElementById('preview_npwp_placeholder').classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Preview Foto Pribadi
document.getElementById('upload_foto_pribadi').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = document.getElementById('preview_pribadi_image');
            img.src = event.target.result;
            img.classList.remove('hidden');
            document.getElementById('preview_pribadi_placeholder').classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});

// Preview Foto Kantor
document.getElementById('upload_foto_kantor').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = document.getElementById('preview_kantor_image');
            img.src = event.target.result;
            img.classList.remove('hidden');
            document.getElementById('preview_kantor_placeholder').classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>
</x-app-layout>