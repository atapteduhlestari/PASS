<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Sales Order - Buat Baru
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6 space-y-6">

                {{-- Informasi Sales Order --}}
                <div>
                    <h3 class="text-lg font-semibold mb-4">Informasi Sales Order</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nomor SO</label>
                            <input type="text" disabled value="SO-0002"
                                   class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                            <input type="date"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Customer</label>
                            <input type="text" placeholder="Nama Customer"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>
                </div>
                <hr>

                {{-- Informasi Mitra & Proyek --}}
                <div>
                    <h3 class="text-lg font-semibold mb-4">Informasi Partner & Proyek</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        {{-- Mitra --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Partner
                            </label>
                            <input type="text"
                                value="PT. Partner A - 0221"
                                readonly
                                class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm cursor-not-allowed">
                        </div>

                        {{-- No Proyek --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                No Proyek
                            </label>
                            <input type="text"
                                value="FAT.GD.0000001"
                                readonly
                                class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm cursor-not-allowed">
                        </div>

                        {{-- Nama Proyek --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Nama Proyek
                            </label>
                            <input type="text"
                                placeholder="Nama proyek"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>

                        {{-- Alamat Pengiriman --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">
                                Alamat Pengiriman ke Customer
                            </label>
                            <textarea rows="3"
                                    placeholder="Alamat lengkap pengiriman"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        </div>

                        {{-- Syarat Pembayaran --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Syarat Pembayaran
                            </label>
                            <select class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Pilih --</option>
                                <option>Cash</option>
                                <option>COD</option>
                                <option>Termin 7 Hari</option>
                                <option>Termin 14 Hari</option>
                                <option>Termin 30 Hari</option>
                            </select>
                        </div>

                    </div>
                </div>

                <hr>

                {{-- Detail Produk --}}
                <div>
                    <h3 class="text-lg font-semibold mb-4">Detail Produk</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200 rounded-lg">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 text-left text-sm">Produk</th>
                                    <th class="px-4 py-2 text-center text-sm">Qty</th>
                                    <th class="px-4 py-2 text-center text-sm">Satuan</th>
                                    <th class="px-4 py-2 text-right text-sm">Harga</th>
                                    <th class="px-4 py-2 text-right text-sm">Subtotal</th>
                                    <th class="px-4 py-2"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr>
                                    <td class="px-4 py-2">
                                        <input type="text"
                                            value="Iko Cambridge"
                                            readonly
                                            class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm cursor-not-allowed">
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        <input type="number" value="1"
                                               class="w-20 text-center rounded-md border-gray-300 shadow-sm">
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        <input type="text" value="Bundle" readonly
                                               class="w-24 text-center rounded-md border-gray-300 bg-gray-100 shadow-sm">
                                    </td>
                                    <td class="px-4 py-2 text-right">
                                        <input type="text" value="1.120.000"
                                               class="w-32 text-right rounded-md border-gray-300 shadow-sm">
                                    </td>
                                    <td class="px-4 py-2 text-right font-medium">
                                        1.120.000
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        <button class="text-red-600 hover:text-red-800">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                            <button onclick="openModal()"
                                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                + Tambah Produk
                            </button>
                    </div>
                </div>

                <hr>

                {{-- Summary --}}
                <div class="flex justify-end">
                    <div class="w-full md:w-1/3">
                        <div class="flex justify-between text-lg font-semibold">
                            <span>Total</span>
                            <span>Rp 1.120.000</span>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex justify-between">
                    <a href="{{ route('mitra.sales-orders.index') }}"
                       class="px-6 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                        Kembali
                    </a>

                    <div class="space-x-3">
                        <button class="px-6 py-2 bg-gray-300 rounded hover:bg-gray-400">
                            Simpan Draft
                        </button>
                        <button class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Konfirmasi Sales Order
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

{{-- Modal Produk --}}
<div id="productModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-lg shadow-lg w-full max-w-3xl p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Pilih Produk</h3>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>

        {{-- Filter --}}
        <div class="flex gap-3 mb-4">
            <select id="categoryFilter"
                    class="rounded-md border-gray-300 shadow-sm w-1/3"
                    onchange="filterProducts()">
                <option value="">Semua Kategori</option>
                <option value="atap">Atap / Genteng</option>
                <option value="waterproofing">Waterproofing</option>
                <option value="insulasi">Insulasi</option>
                <option value="struktur">Struktur Rangka</option>
                <option value="plafon">Plafon & Dinding</option>
                <option value="pintu">Pintu & Jendela</option>
            </select>

            <input type="text"
                   id="searchProduct"
                   placeholder="Cari produk..."
                   onkeyup="filterProducts()"
                   class="rounded-md border-gray-300 shadow-sm w-full">
        </div>

        {{-- List Produk --}}
        <div class="border rounded-md max-h-80 overflow-y-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Produk</th>
                        <th class="px-4 py-2 text-center">Kategori</th>
                        <th class="px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="productTable">

                    {{-- Atap --}}
                    <tr data-category="atap">
                        <td class="px-4 py-2">Iko Cambridge</td>
                        <td class="px-4 py-2 text-center">Atap / Genteng</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>
                    <tr data-category="atap">
                        <td class="px-4 py-2">Iko Marathon Plus AR</td>
                        <td class="px-4 py-2 text-center">Atap / Genteng</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>

                    {{-- Waterproofing --}}
                    <tr data-category="waterproofing">
                        <td class="px-4 py-2">Polygum</td>
                        <td class="px-4 py-2 text-center">Waterproofing</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>
                    <tr data-category="waterproofing">
                        <td class="px-4 py-2">DuO Composite Membrane</td>
                        <td class="px-4 py-2 text-center">Waterproofing</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>
                    <tr data-category="waterproofing">
                        <td class="px-4 py-2">Soprasun P3</td>
                        <td class="px-4 py-2 text-center">Waterproofing</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>

                    {{-- Insulasi --}}
                    <tr data-category="insulasi">
                        <td class="px-4 py-2">Enertherm ALU Insulation</td>
                        <td class="px-4 py-2 text-center">Insulasi</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>

                    {{-- Struktur --}}
                    <tr data-category="struktur">
                        <td class="px-4 py-2">1.2 Truss Rangka Baja Ringan</td>
                        <td class="px-4 py-2 text-center">Struktur Rangka</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>
                    <tr data-category="struktur">
                        <td class="px-4 py-2">SpaceTech Space Frame</td>
                        <td class="px-4 py-2 text-center">Struktur Rangka</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>

                    {{-- Plafon --}}
                    <tr data-category="plafon">
                        <td class="px-4 py-2">Aquapanel Cement Board Indoor</td>
                        <td class="px-4 py-2 text-center">Plafon & Dinding</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>
                    <tr data-category="plafon">
                        <td class="px-4 py-2">Aquapanel Cement Board Outdoor</td>
                        <td class="px-4 py-2 text-center">Plafon & Dinding</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>

                    {{-- Pintu --}}
                    <tr data-category="pintu">
                        <td class="px-4 py-2">Lestari Abadi Door</td>
                        <td class="px-4 py-2 text-center">Pintu & Jendela</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>
                    <tr data-category="pintu">
                        <td class="px-4 py-2">Lestari Jendela</td>
                        <td class="px-4 py-2 text-center">Pintu & Jendela</td>
                        <td class="px-4 py-2 text-center">
                            <button class="text-blue-600 hover:underline">Pilih</button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div class="flex justify-end mt-4">
            <button onclick="closeModal()"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('productModal').classList.remove('hidden');
    document.getElementById('productModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('productModal').classList.add('hidden');
}

function filterProducts() {
    const category = document.getElementById('categoryFilter').value;
    const search = document.getElementById('searchProduct').value.toLowerCase();
    const rows = document.querySelectorAll('#productTable tr');

    rows.forEach(row => {
        const rowCategory = row.getAttribute('data-category');
        const productName = row.children[0].innerText.toLowerCase();

        const matchCategory = !category || rowCategory === category;
        const matchSearch = productName.includes(search);

        row.style.display = (matchCategory && matchSearch) ? '' : 'none';
    });
}
</script>

</x-app-layout>
