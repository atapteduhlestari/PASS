<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            
            <div class="flex items-center"> 
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </x-slot>
<div class="py-12 px-4">
    <div class="bg-white shadow rounded-lg p-6">

        <h2 class="text-xl font-semibold mb-4 text-gray-800">Perhitungan HPP per Produk</h2>

        <!-- Button Modal -->
        <button onclick="openModal()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Input Data</button>

        <!-- MODAL -->
        <div id="modalInput" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
            <div class="bg-white w-full max-w-lg p-6 rounded-lg shadow-lg relative">
                <h3 class="text-lg font-semibold mb-4 text-gray-800">Input Data Perhitungan HPP</h3>

                <label class="block text-sm font-medium mb-1">Pilih Forecast Penjualan</label>
                <select id="forecastSelect" class="w-full border-gray-300 rounded mb-3">
                    <option value="FOP-001">FOP-001 - Januari 2025</option>
                </select>

                <label class="block text-sm font-medium mb-1">Pilih Produk</label>
                <select id="productSelect" class="w-full border-gray-300 rounded mb-3">
                    <option value="1">Roti abon sapi</option>
                </select>

                <label class="block text-sm font-medium mb-1">Pilih No. Biaya</label>
                <select id="biayaSelect" class="w-full border-gray-300 rounded mb-4">
                    <option value="BIAYA-001">BIAYA-001</option>
                </select>

                <div class="flex justify-end space-x-2">
                    <button onclick="closeModal()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Batal</button>
                    <button onclick="submitModal()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Submit</button>
                </div>
            </div>
        </div>

        <!-- SECTION HPP -->
        <div id="hppSection" style="display:none;">
            <h3 class="text-md font-semibold text-gray-800 mt-6 mb-2">Detail HPP</h3>

            <!-- Bahan Baku -->
            <div class="mb-6">
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Bahan Baku</h4>
                <table class="min-w-full bg-white border border-gray-200 text-sm rounded-lg shadow">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Nama Bahan</th>
                            <th class="px-4 py-2 text-right">HPP per Unit (Rp)</th>
                        </tr>
                    </thead>
                    <tbody id="ingredientsTable" class="text-gray-700"></tbody>
                    <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td class="px-4 py-2 text-left">Total HPP Bahan Baku</td>
                            <td class="px-4 py-2 text-right" id="totalHppBahan">Rp 0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Biaya -->
            <div class="mb-6">
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Biaya Operasional</h4>
                <table class="min-w-full bg-white border border-gray-200 text-sm rounded-lg shadow">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Jenis Biaya</th>
                            <th class="px-4 py-2 text-right">Total Biaya (Rp)</th>
                            <th class="px-4 py-2 text-right">HPP per Unit (Rp)</th>
                        </tr>
                    </thead>
                    <tbody id="costTable" class="text-gray-700"></tbody>
                    <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td class="px-4 py-2 text-left">Total</td>
                            <td class="px-4 py-2 text-right" id="totalBiaya">Rp 0</td>
                            <td class="px-4 py-2 text-right" id="totalHppBiaya">Rp 0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Tombol Hitung -->
            <button onclick="generateHPP()" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Hitung HPP</button>

            <!-- Hasil -->
            <div id="hppResult" class="mt-6 hidden">
                <h4 class="text-md font-semibold text-gray-800 mb-2">Hasil Perhitungan HPP</h4>
                <table class="min-w-full bg-white border border-gray-200 text-sm rounded-lg shadow">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">Produk</th>
                            <th class="px-4 py-2 text-left">Jumlah Jual</th>
                            <th class="px-4 py-2 text-left">Total Biaya (Rp)</th>
                            <th class="px-4 py-2 text-left">HPP / Unit (Rp)</th>
                        </tr>
                    </thead>
                    <tbody id="resultBody"></tbody>
                </table>
            </div>
        </div>
        <div class="flex justify-end mt-6 space-x-4">
            <a href="{{ route('hpp-produk.index') }}" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                Kembali
            </a>
            <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Simpan
            </button>
        </div>
    </div>
</div>

<script>
    const bahan = [
        { nama: 'Gula Pasir', hpp: 87 },
        { nama: 'Air', hpp: 241 },
        { nama: 'Telur', hpp: 182 },
        { nama: 'Tepung terigu', hpp: 288 },
        { nama: 'Ragi', hpp: 4 },
        { nama: 'Mentega', hpp: 107 }
    ];

    const biaya = [
        { nama: 'Operasional', total: 300000 },
        { nama: 'Overhead', total: 150000 },
        { nama: 'Penyusutan', total: 50000 }
    ];

    let jumlahJual = 2500;
    let namaProduk = 'Roti abon sapi';

    function openModal() {
        document.getElementById('modalInput').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('modalInput').classList.add('hidden');
    }

    function formatRupiah(angka) {
        return angka.toLocaleString('id-ID');
    }

    function submitModal() {
        namaProduk = document.getElementById('productSelect').options[document.getElementById('productSelect').selectedIndex].text;

        // Isi tabel bahan
        const tbodyBahan = document.getElementById('ingredientsTable');
        tbodyBahan.innerHTML = '';
        let totalHppBahan = 0;

        bahan.forEach(b => {
            tbodyBahan.innerHTML += `
                <tr>
                    <td class="px-4 py-2">${b.nama}</td>
                    <td class="px-4 py-2 text-right">Rp ${formatRupiah(b.hpp)}</td>
                </tr>`;
            totalHppBahan += b.hpp;
        });

        document.getElementById('totalHppBahan').innerText = 'Rp ' + formatRupiah(totalHppBahan);

        // Isi tabel biaya
        const tbodyBiaya = document.getElementById('costTable');
        tbodyBiaya.innerHTML = '';
        let totalBiaya = 0;
        let totalHppBiaya = 0;

        biaya.forEach(b => {
            const hppPerUnit = Math.round(b.total / jumlahJual);
            totalBiaya += b.total;
            totalHppBiaya += hppPerUnit;

            tbodyBiaya.innerHTML += `
                <tr>
                    <td class="px-4 py-2">${b.nama}</td>
                    <td class="px-4 py-2 text-right">Rp ${formatRupiah(b.total)}</td>
                    <td class="px-4 py-2 text-right">Rp ${formatRupiah(hppPerUnit)}</td>
                </tr>`;
        });

        document.getElementById('totalBiaya').innerText = 'Rp ' + formatRupiah(totalBiaya);
        document.getElementById('totalHppBiaya').innerText = 'Rp ' + formatRupiah(totalHppBiaya);

        document.getElementById('modalInput').classList.add('hidden');
        document.getElementById('hppSection').style.display = 'block';
        document.getElementById('hppResult').classList.add('hidden');
    }

    function generateHPP() {
        const totalBahan = bahan.reduce((acc, cur) => acc + cur.hpp, 0);
        const totalBiayaPerUnit = biaya.reduce((acc, cur) => acc + Math.round(cur.total / jumlahJual), 0);
        const totalPerUnit = totalBahan + totalBiayaPerUnit;
        const totalKeseluruhan = totalPerUnit * jumlahJual;

        const resultBody = document.getElementById('resultBody');
        resultBody.innerHTML = `
            <tr>
                <td class="px-4 py-2">${namaProduk}</td>
                <td class="px-4 py-2">${jumlahJual}</td>
                <td class="px-4 py-2">Rp ${formatRupiah(totalKeseluruhan)}</td>
                <td class="px-4 py-2">Rp ${formatRupiah(totalPerUnit)}</td>
            </tr>`;

        document.getElementById('hppResult').classList.remove('hidden');
    }
</script>








</x-app-layout>