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
<div class="py-2 px-2">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-semibold mb-4 text-gray-800">Input Biaya</h2>

        
        {{-- Tombol Pilih Kategori Biaya --}}
        <div class="mb-4 flex justify-end">
            <button id="pilihKategoriBtn" class="bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">Pilih Kategori Biaya</button>
        </div>
        {{-- Info Nomor dan Tanggal --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-medium text-gray-700 mb-1">Nomor Biaya</label>
                <input type="text" id="nomorBiaya" class="w-full border p-2 rounded bg-gray-100" readonly>
            </div>
            <div>
                <label class="block font-medium text-gray-700 mb-1">Tanggal Pembuatan</label>
                <input type="text" id="tanggalBiaya" class="w-full border p-2 rounded bg-gray-100" readonly>
            </div>
        </div>

        {{-- Form input dinamis per kategori --}}
        <div id="list-biaya" class="space-y-6 mb-6"></div>

        {{-- Forecast & Jumlah Menu --}}
        <div class="border-t pt-4 mt-6">
            <div class="mb-4">
                <label for="forecastSelect" class="block font-medium text-gray-700 mb-1">Pilih Forecast Penjualan</label>
                <select id="forecastSelect" class="w-full border p-2 rounded" onchange="handleForecastChange()">
                    <option value="">-- Pilih Forecast --</option>
                    <option value="forecast1">Forecast Penjualan 1</option>
                    <option value="forecast2">Forecast Penjualan 2</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="jumlahMenu" class="block font-medium text-gray-700 mb-1">Jumlah Menu / Porsi</label>
                <input type="number" id="jumlahMenu" class="w-full border p-2 rounded bg-gray-100" readonly>
            </div>

            <div id="forecastDetail" class="mb-4 hidden">
                <h4 class="font-medium text-gray-700 mb-1">Detail Produk Forecast:</h4>
                <ul id="forecastProducts" class="list-disc list-inside text-gray-800 text-sm"></ul>
            </div>

            <p class="text-lg font-semibold text-gray-800 mb-1">Total Biaya: <span id="totalBiaya">Rp 0</span></p>
            <p class="text-lg font-semibold text-blue-600">HPP per Porsi: <span id="hasilHPP">Rp 0</span></p>
        </div>

        {{-- Tombol Kembali & Simpan --}}
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('biaya.index') }}" class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Kembali</a>
            <button type="submit" class="bg-blue-500  hover:bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </div>
</div>

<!-- Modal Pilih Kategori -->
<div id="kategoriModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-1/3">
        <h3 class="text-xl font-semibold mb-4">Pilih Kategori Biaya</h3>
        <div class="space-y-2 mb-4">
            <label class="flex items-center"><input type="checkbox" id="operasionalCheckbox" class="mr-2"> <span>Operasional</span></label>
            <label class="flex items-center"><input type="checkbox" id="overheadCheckbox" class="mr-2"> <span>Overhead</span></label>
            <label class="flex items-center"><input type="checkbox" id="penyusutanCheckbox" class="mr-2"> <span>Penyusutan Aset</span></label>
        </div>
        <div class="mt-4 text-center">
            <button onclick="pilihKategoriCheckbox()" class="py-2 px-4 bg-blue-500 text-white rounded">Pilih Kategori</button>
            <button onclick="closeModal()" class="py-2 px-4 bg-gray-500 text-white rounded ml-2">Tutup</button>
        </div>
    </div>
</div>

<script>
    const biayaContainer = document.getElementById('list-biaya');
    const kategoriSet = new Set();
    const kategoriModal = document.getElementById('kategoriModal');
    const pilihKategoriBtn = document.getElementById('pilihKategoriBtn');

    // Dummy Forecast Data
    const dummyForecasts = {
        forecast1: {
            nama: "Forecast Roti Minggu 1",
            products: [
                { nama: "Roti Abon Sapi", jumlah: 1500 },
                { nama: "Roti Cokelat", jumlah: 1000 }
            ]
        },
        forecast2: {
            nama: "Forecast Roti Minggu 2",
            products: [
                { nama: "Roti Keju", jumlah: 2000 },
                { nama: "Roti Tawar", jumlah: 500 }
            ]
        }
    };

    // Generate nomor biaya otomatis
    function generateNomorBiaya() {
        const today = new Date();
        const tanggal = today.toLocaleDateString('id-ID').replaceAll('/', '-'); // dd-mm-yyyy
        const noUrut = '01';
        const nomor = `BIA-${tanggal}-${noUrut}`;
        document.getElementById('nomorBiaya').value = nomor;
    }

    // Tanggal Pembuatan otomatis
    function setTanggalHariIni() {
        const today = new Date();
        const formatted = today.toLocaleDateString('id-ID');
        document.getElementById('tanggalBiaya').value = formatted;
    }

    // Panggil saat halaman load
    window.addEventListener('DOMContentLoaded', () => {
        generateNomorBiaya();
        setTanggalHariIni();
    });

    // Modal Kategori
    pilihKategoriBtn.addEventListener('click', () => {
        kategoriModal.classList.remove('hidden');
    });

    function closeModal() {
        kategoriModal.classList.add('hidden');
    }

    function pilihKategoriCheckbox() {
        const kategoriList = [
            { id: 'operasionalCheckbox', kategori: 'operasional' },
            { id: 'overheadCheckbox', kategori: 'overhead' },
            { id: 'penyusutanCheckbox', kategori: 'penyusutan' }
        ];
        kategoriList.forEach(item => {
            const checkbox = document.getElementById(item.id);
            if (checkbox.checked && !kategoriSet.has(item.kategori)) {
                kategoriSet.add(item.kategori);
                tampilkanKategori(item.kategori);
            }
        });
        closeModal();
    }

    function tampilkanKategori(kategori) {
        const div = document.createElement('div');
        div.className = 'biaya-section';
        div.setAttribute('data-kategori', kategori);

        div.innerHTML = `
            <div class="border rounded p-4 bg-gray-50">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-md font-semibold capitalize">${kategori}</h3>
                    <button type="button" onclick="hapusKategori('${kategori}')" class="text-red-500 text-sm hover:underline">Hapus</button>
                </div>
                <div class="space-y-2 mb-2" id="inputs-${kategori}"></div>
                <button type="button" onclick="tambahInput('${kategori}')" class="text-sm text-blue-600 hover:underline">+ Tambah Biaya</button>
                <p class="mt-2 font-medium">Subtotal: <span id="subtotal-${kategori}">Rp 0</span></p>
            </div>
        `;
        biayaContainer.appendChild(div);
        tambahInput(kategori);
        hitungTotal();
    }

    function tambahInput(kategori) {
        const container = document.getElementById(`inputs-${kategori}`);
        const row = document.createElement('div');
        row.className = 'flex space-x-2';
        row.innerHTML = `
            <input type="text" placeholder="Nama biaya" class="w-1/2 border p-2 rounded" />
            <input type="number" placeholder="Jumlah (Rp)" class="w-1/2 border p-2 rounded" oninput="hitungTotal()" />
        `;
        container.appendChild(row);
    }

    function hapusKategori(kategori) {
        const section = document.querySelector(`[data-kategori="${kategori}"]`);
        if (section) section.remove();
        kategoriSet.delete(kategori);
        hitungTotal();
    }

    function hitungTotal() {
        let total = 0;
        kategoriSet.forEach(kategori => {
            let subtotal = 0;
            const inputs = document.querySelectorAll(`#inputs-${kategori} input[type="number"]`);
            inputs.forEach(input => {
                subtotal += parseFloat(input.value) || 0;
            });
            document.getElementById(`subtotal-${kategori}`).textContent = formatRupiah(subtotal);
            total += subtotal;
        });
        document.getElementById('totalBiaya').textContent = formatRupiah(total);
        hitungHPP(total);
    }

    function hitungHPP(total = null) {
        if (total === null) {
            total = 0;
            kategoriSet.forEach(kategori => {
                const inputs = document.querySelectorAll(`#inputs-${kategori} input[type="number"]`);
                inputs.forEach(input => {
                    total += parseFloat(input.value) || 0;
                });
            });
        }
        const jumlahMenu = parseFloat(document.getElementById('jumlahMenu').value) || 1;
        const hpp = total / jumlahMenu;
        document.getElementById('hasilHPP').textContent = formatRupiah(hpp);
    }

    function handleForecastChange() {
        const selected = document.getElementById('forecastSelect').value;
        const jumlahMenuInput = document.getElementById('jumlahMenu');
        const forecastDetail = document.getElementById('forecastDetail');
        const forecastProducts = document.getElementById('forecastProducts');

        if (selected && dummyForecasts[selected]) {
            const forecast = dummyForecasts[selected];
            const totalMenu = forecast.products.reduce((sum, item) => sum + item.jumlah, 0);
            jumlahMenuInput.value = totalMenu;
            jumlahMenuInput.readOnly = true;
            forecastProducts.innerHTML = '';
            forecast.products.forEach(prod => {
                const li = document.createElement('li');
                li.textContent = `${prod.nama} - ${prod.jumlah} pcs`;
                forecastProducts.appendChild(li);
            });
            forecastDetail.classList.remove('hidden');
            hitungHPP();
        } else {
            jumlahMenuInput.value = '';
            jumlahMenuInput.readOnly = false;
            forecastProducts.innerHTML = '';
            forecastDetail.classList.add('hidden');
        }
    }

    function formatRupiah(angka) {
        return 'Rp ' + angka.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
</script>





</x-app-layout>