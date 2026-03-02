<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detail Partner
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                <div class="flex justify-between mb-6">
                    <h2 class="text-2xl font-bold">Detail Partner</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="text-sm font-medium">SBU Koordinator</label>
                        <input type="text" readonly
                               value="{{ $partner->sbuKoordinator->nama_sbu ?? '-' }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Status Partner</label>
                        <input type="text" readonly
                               value="{{ ucfirst($partner->status_partner) }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    {{-- <div>
                        <label class="text-sm font-medium">Tipe Partner</label>
                        <input type="text" readonly
                               value="{{ $partner->tipe }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div> --}}

                    <div>
                        <label class="text-sm font-medium">Keanggotaan</label>
                        <input type="text" readonly
                            value="{{ $partner->keanggotaan->kode ?? '-' }}"
                            class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Provinsi</label>
                        <input type="text" readonly
                               value="{{ $partner->provinsi->nama ?? '-' }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Kabupaten / Kota</label>
                        <input type="text" readonly
                               value="{{ $partner->kabupaten->nama ?? '-' }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Nama Perusahaan</label>
                        <input type="text" readonly
                               value="{{ $partner->nama_perusahaan }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Email</label>
                        <input type="text" readonly
                               value="{{ $partner->email }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div>
                        <label class="text-sm font-medium">No HP</label>
                        <input type="text" readonly
                               value="{{ $partner->no_hp }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Nama PIC</label>
                        <input type="text" readonly
                               value="{{ $partner->nama_pic }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div>
                        <label class="text-sm font-medium">No KTP</label>
                        <input type="text" readonly
                               value="{{ $partner->no_ktp }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div>
                        <label class="text-sm font-medium">No NPWP</label>
                        <input type="text" readonly
                               value="{{ $partner->no_npwp }}"
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Alamat</label>
                        <textarea readonly rows="3"
                                  class="mt-1 w-full rounded border-gray-300 bg-gray-100">{{ $partner->alamat }}</textarea>
                       {{-- ===========================
                            MAP DETAIL LOKASI PARTNER
                        =========================== --}}
                        @if($partner->latitude && $partner->longitude)
                        <div class="mt-6 border-t pt-6">
                            <h3 class="font-bold text-lg mb-3">Lokasi Partner (Peta)</h3>

                            <div id="map" class="w-full h-80 rounded border"></div>

                            <div class="grid grid-cols-2 gap-4 mt-2">
                                <input type="text"
                                    value="{{ $partner->latitude }}"
                                    readonly
                                    class="rounded border-gray-300 bg-gray-100">

                                <input type="text"
                                    value="{{ $partner->longitude }}"
                                    readonly
                                    class="rounded border-gray-300 bg-gray-100">
                            </div>
                        </div>
                        @endif           
                    </div>

                    {{-- FOTO-FOTO --}}
                    <div>
                        <label class="text-sm font-medium">Foto KTP</label><br>
                        @if($partner->upload_foto_ktp)
                            <img src="{{ asset('storage/'.$partner->upload_foto_ktp) }}"
                                 class="mt-2 w-64 rounded shadow">
                        @else
                            <p class="text-gray-500">Tidak ada foto</p>
                        @endif
                    </div>

                    <div>
                        <label class="text-sm font-medium">Foto NPWP</label><br>
                        @if($partner->upload_foto_npwp)
                            <img src="{{ asset('storage/'.$partner->upload_foto_npwp) }}"
                                 class="mt-2 w-64 rounded shadow">
                        @else
                            <p class="text-gray-500">Tidak ada foto</p>
                        @endif
                    </div>

                    <div>
                        <label class="text-sm font-medium">Foto Pribadi</label><br>
                        @if($partner->upload_foto_pribadi)
                            <img src="{{ asset('storage/'.$partner->upload_foto_pribadi) }}"
                                 class="mt-2 w-64 rounded shadow">
                        @else
                            <p class="text-gray-500">Tidak ada foto</p>
                        @endif
                    </div>

                    <div>
                        <label class="text-sm font-medium">Foto Kantor</label><br>
                        @if($partner->upload_foto_kantor)
                            <img src="{{ asset('storage/'.$partner->upload_foto_kantor) }}"
                                 class="mt-2 w-64 rounded shadow">
                        @else
                            <p class="text-gray-500">Tidak ada foto</p>
                        @endif
                    </div>

                    {{-- DATA KONTRAK --}}
                    @if($partner->status_partner === 'aktif')
                    <div class="md:col-span-2 border-t pt-6 mt-6">
                        <h3 class="font-bold text-lg mb-4">Data Kontrak</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            {{-- NOMOR KONTRAK --}}
                            <div>
                                <label class="text-sm font-medium">Nomor Kontrak</label>
                                <input type="text" readonly
                                    value="{{ $partner->nomor_kontrak ?? '-' }}"
                                    class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                            </div>

                            {{-- MULAI BERGABUNG --}}
                            <div>
                                <label class="text-sm font-medium">Mulai Bergabung</label>
                                <input type="text" readonly
                                    value="{{ $partner->mulai_bergabung 
                                            ? $partner->mulai_bergabung->format('d M Y') 
                                            : '-' }}"
                                    class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                            </div>

                            {{-- MASA BERLAKU DARI --}}
                            <div>
                                <label class="text-sm font-medium">
                                    Masa Berlaku Kontrak (Dari)
                                </label>
                                <input type="text" readonly
                                    value="{{ $partner->masa_berlaku_kontrak_dari 
                                            ? $partner->masa_berlaku_kontrak_dari->format('d M Y') 
                                            : '-' }}"
                                    class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                            </div>

                            {{-- MASA BERLAKU SAMPAI --}}
                            <div>
                                <label class="text-sm font-medium">
                                    Masa Berlaku Kontrak (Sampai)
                                </label>
                                <input type="text" readonly
                                    value="{{ $partner->masa_berlaku_kontrak_sampai 
                                            ? $partner->masa_berlaku_kontrak_sampai->format('d M Y') 
                                            : '-' }}"
                                    class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                            </div>

                        </div>
                    </div>
                    @endif


                </div>
                            <div class="flex justify-end mt-6">
                <a href="{{ route('partners.index') }}"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded">
                    Kembali
                </a>
            </div>
            </div>
        </div>
    </div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</x-app-layout>
<script>
document.addEventListener('DOMContentLoaded', function () {

    @if($partner->latitude && $partner->longitude)

    const lat = parseFloat("{{ $partner->latitude }}");
    const lng = parseFloat("{{ $partner->longitude }}");

    const map = L.map('map').setView([lat, lng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
        .addTo(map);

    L.marker([lat, lng])
        .addTo(map)
        .bindPopup("<b>{{ addslashes($partner->nama_perusahaan) }}</b><br>{{ addslashes($partner->alamat) }}")
        .openPopup();

    @endif

});
</script>
