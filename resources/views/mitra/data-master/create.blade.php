<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Data Partner
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6 space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="text-sm font-medium">ID Partner</label>
                        <input type="text" value="0221" readonly
                               class="mt-1 w-full rounded border-gray-300 bg-gray-100">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Nama Partner</label>
                        <input type="text" value="PT. Partner A - DKI Jakarta"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    {{-- <div>
                        <label class="text-sm font-medium">Jenis Mitra</label>
                        <select class="mt-1 w-full rounded border-gray-300">
                            <option>Distributor</option>
                            <option>Reseller</option>
                            <option>Kontraktor</option>
                        </select>
                    </div> --}}

                    <div>
                        <label class="text-sm font-medium">NPWP</label>
                        <input type="text" value="01.234.567.8-999.000"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Nama PIC</label>
                        <input type="text" value="Pak Sammy"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">SBU Koordinator</label>
                        <input type="text" value="DKI Jakarta"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Email</label>
                        <input type="email" value="mitra@roof-online.com"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">No. HP</label>
                        <input type="text" value="081234567890"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Alamat</label>
                        <textarea rows="2"
                                  class="mt-1 w-full rounded border-gray-300">
Jl. Jakarta Timur No. 10
                        </textarea>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Kota</label>
                        <input type="text" value="Jakarta Timur"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Provinsi</label>
                        <input type="text" value="DKI Jakarta"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Kode Pos</label>
                        <input type="text" value="13450"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">Syarat Pembayaran</label>
                        <select class="mt-1 w-full rounded border-gray-300">
                            <option selected>Cash</option>
                            <option>Termin 30 Hari</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Status</label>
                        <select class="mt-1 w-full rounded border-gray-300">
                            <option selected>Aktif</option>
                            <option>Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Password</label>
                        <input type="password" value="password123"
                               class="mt-1 w-full rounded border-gray-300">
                    </div>

                    <div>
                        <label class="text-sm font-medium">
                            Kontrak Kerjasama (PDF max 1MB)
                        </label>
                        <input type="file"
                               class="mt-1 w-full text-sm">
                    </div>

                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('mitra.data-master.index') }}"
                       class="px-4 py-2 bg-gray-200 rounded">
                        Batal
                    </a>
                    <button class="px-4 py-2 bg-blue-600 text-white rounded">
                        Simpan
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
