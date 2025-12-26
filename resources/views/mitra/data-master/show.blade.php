<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detail Partner
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6 space-y-4">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div><strong>ID Partner:</strong> 0221</div>
                    <div><strong>Nama Partner:</strong> PT. Partner A</div>
                    <div><strong>Jenis Partner:</strong> Distributor</div>
                    <div><strong>NPWP:</strong> 01.234.567.8-999.000</div>
                    <div><strong>PIC:</strong> Budi Santoso</div>
                    <div><strong>SBU Default:</strong> Kalimalang</div>
                    <div><strong>Email:</strong> mitra@dummy.com</div>
                    <div><strong>No. HP:</strong> 081234567890</div>
                    <div class="md:col-span-2">
                        <strong>Alamat:</strong><br>
                        Jl. Jakarta Timur No. 10, Jakarta Timur, DKI Jakarta 13450
                    </div>
                    <div><strong>Syarat Pembayaran:</strong> Termin 30 Hari</div>
                    <div><strong>Status:</strong>
                        <span class="text-green-600 font-semibold">Aktif</span>
                    </div>
                    <div class="md:col-span-2">
                        <strong>Kontrak Kerjasama:</strong>
                        <a href="#" class="text-blue-600 underline">
                            kontrak_mitra_a.pdf
                        </a>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <a href="{{ route('mitra.data-master.index') }}"
                       class="px-4 py-2 bg-gray-200 rounded">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
