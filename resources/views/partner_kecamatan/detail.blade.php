<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detail Partner Kecamatan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg overflow-hidden p-6">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- LEFT --}}
                    <div class="space-y-4">

                        <div>
                            <label class="block text-sm font-semibold mb-1">Provinsi</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->provinsi->nama ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Kabupaten</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->kabupaten->nama ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Kecamatan</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->kecamatan->nama ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Nama Perusahaan</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->nama_perusahaan }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Nama PIC</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->nama_pic }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Email</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->email ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">No HP</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->no_hp }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">No KTP</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->no_ktp }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">No NPWP</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->no_npwp }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Tipe</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50 capitalize">
                                {{ $partnerKecamatan->tipe }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Keanggotaan</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50 capitalize">
                                {{ $partnerKecamatan->keanggotaan->kode ?? '-' }}
                            </div>
                        </div>

                    </div>

                    {{-- RIGHT --}}
                    <div class="space-y-4">

                        <div>
                            <label class="block text-sm font-semibold mb-1">Alamat</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->alamat }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Latitude</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->latitude ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Longitude</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50">
                                {{ $partnerKecamatan->longitude ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Status</label>
                            <div class="w-full border rounded px-3 py-2 bg-gray-50 capitalize">
                                {{ $partnerKecamatan->status_partner }}
                            </div>
                        </div>

                        {{-- FOTO --}}
                        <div>
                            <label class="block text-sm font-semibold mb-1">Foto KTP</label>
                            <img src="{{ asset('storage/' . $partnerKecamatan->upload_foto_ktp) }}"
                                 class="w-40 rounded shadow">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Foto NPWP</label>
                            <img src="{{ asset('storage/' . $partnerKecamatan->upload_foto_npwp) }}"
                                 class="w-40 rounded shadow">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Foto Pribadi</label>
                            <img src="{{ asset('storage/' . $partnerKecamatan->upload_foto_pribadi) }}"
                                 class="w-40 rounded shadow">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Foto Kantor</label>
                            <img src="{{ asset('storage/' . $partnerKecamatan->upload_foto_kantor) }}"
                                 class="w-40 rounded shadow">
                        </div>

                    </div>

                </div>

                <div class="mt-6 flex justify-end">
                    <a href="{{ route('admin.partner-kecamatan.index') }}"
                       class="px-6 py-2 bg-gray-500 text-white rounded">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
