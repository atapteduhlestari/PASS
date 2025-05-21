<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Forecast Pembelian') }}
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
        <h1 class="text-2xl font-bold mb-6">Buat Forecast Pembelian</h1>

        <form>
            <div class="mb-4">
                <label for="nomor" class="block font-semibold mb-1">Nomor Forecast</label>
                <input type="text" id="nomor" name="nomor" class="w-full border rounded px-3 py-2 bg-gray-100" value="FOP-{{ date('d/m/Y') }}-01" readonly>
            </div>

            <div class="mb-4">
                <label for="nama" class="block font-semibold mb-1">Nama Forecast</label>
                <input type="text" id="nama" name="nama" class="w-full border rounded px-3 py-2" placeholder="Contoh: Forecast Pembelian Bulan April">
            </div>

            <div class="mb-4">
                <label for="tanggal" class="block font-semibold mb-1">Tanggal Pembuatan</label>
                <input type="date" id="tanggal" name="tanggal" class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label for="forecast_penjualan" class="block font-semibold mb-1">Pilih Forecast Penjualan</label>
                <select id="forecast_penjualan" name="forecast_penjualan" class="w-full border rounded px-3 py-2">
                    <option value="">-- Pilih Forecast Penjualan --</option>
                    <option value="1" data-total="5000">Forecast April - Total 5000</option>
                    <option value="2" data-total="3000">Forecast Mei - Total 3000</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-1">Total Rencana Jual Produk</label>
                <input type="text" id="total_penjualan" name="total_penjualan" class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
            
            <div id="resepTableWrapper" class="hidden">
                <h2 class="text-xl font-semibold mb-4">Detail Perhitungan Forecast</h2>
                <table class="min-w-full table-auto border text-sm mb-6">
                    <thead class="bg-gray-100 font-semibold">
                        <tr>
                            <th class="px-4 py-2 text-left">Nama Bahan Baku</th>
                            <th class="px-4 py-2 text-left">Jumlah Dibutuhkan</th>
                            <th class="px-4 py-2 text-left">Satuan</th>
                            <th class="px-4 py-2 text-left">Supplier</th>
                            <th class="px-4 py-2 text-left">Harga Satuan</th>
                            <th class="px-4 py-2 text-left">Qty Beli</th>
                            <th class="px-4 py-2 text-left">Satuan Beli</th>
                            <th class="px-4 py-2 text-left">Total Harga</th>
                            <th class="px-4 py-2 text-left">HPP</th>
                        </tr>
                    </thead>
                    <tbody id="resepBody">
                        <!-- Isi dinamis -->
                    </tbody>
                    <tfoot class="bg-gray-100 font-semibold">
                        <tr>
                            <td colspan="7" class="px-4 py-2 text-center">Total Harga Forecast</td>
                            <td id="totalHarga" class="px-4 py-2">Rp 0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <a href="{{ route('forecast-pembelian.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Kembali</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal -->
<div id="supplierModal" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Pilih Supplier untuk <span id="modalItemName"></span></h3>
        <div id="supplierForm">
            <input type="hidden" id="modalItemIndex">
            
            <div class="mb-4">
                <label class="block font-medium mb-1">Supplier</label>
                <select id="modalSupplier" class="w-full border px-3 py-2 rounded" onchange="updateSupplierPrice()">
                    <!-- Options akan diisi secara dinamis -->
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Harga Satuan</label>
                <input type="number" id="modalHarga" class="w-full border px-3 py-2 rounded" readonly>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Qty Beli</label>
                <input type="number" id="modalQtyBeli" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Satuan Beli</label>
                <input type="text" id="modalSatuanBeli" class="w-full border px-3 py-2 rounded" readonly>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                    Batal
                </button>
                <button type="button" onclick="saveSupplierData()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Data bahan baku awal
    const resep = [
        { nama: 'Tepung Terigu', jumlah: 100, satuan: 'gram' },
        { nama: 'Gula Pasir', jumlah: 50, satuan: 'gram' }
    ];

    // Data supplier dan harga per satuan
    const suppliers = {
        'Tepung Terigu': [
            { name: 'Supplier A', harga: 9000, satuan: 'kg' },
            { name: 'Supplier B', harga: 8500, satuan: 'kg' },
            { name: 'Supplier C', harga: 9200, satuan: 'kg' }
        ],
        'Gula Pasir': [
            { name: 'Supplier A', harga: 12000, satuan: 'kg' },
            { name: 'Supplier B', harga: 11500, satuan: 'kg' },
            { name: 'Supplier C', harga: 12500, satuan: 'kg' }
        ]
    };

    let totalRencanaJual = 0;
    const bahanData = [];

    // Event ketika forecast penjualan dipilih
    document.getElementById('forecast_penjualan').addEventListener('change', function () {
        totalRencanaJual = parseInt(this.options[this.selectedIndex].dataset.total || 0);
        document.getElementById('total_penjualan').value = totalRencanaJual;

        const tbody = document.getElementById('resepBody');
        tbody.innerHTML = '';
        bahanData.length = 0;

        resep.forEach((item, index) => {
            const jumlahDibutuhkan = item.jumlah * totalRencanaJual;

            bahanData.push({
                ...item,
                jumlah_dibutuhkan: jumlahDibutuhkan,
                supplier: '',
                harga: 0,
                qty_beli: 0,
                satuan_beli: '',
                total_harga: 0,
                hpp: 0
            });

            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="px-4 py-2">${item.nama}</td>
                <td class="px-4 py-2">${jumlahDibutuhkan}</td>
                <td class="px-4 py-2">${item.satuan}</td>
                <td class="px-4 py-2"><button type="button" onclick="openModal(${index})" class="text-blue-600 underline">Pilih Supplier</button></td>
                <td class="px-4 py-2" id="harga-${index}">-</td>
                <td class="px-4 py-2" id="qty-${index}">-</td>
                <td class="px-4 py-2" id="satuan-beli-${index}">-</td>
                <td class="px-4 py-2" id="total-${index}">-</td>
                <td class="px-4 py-2" id="hpp-${index}">-</td>
            `;
            tbody.appendChild(row);
        });

        document.getElementById('resepTableWrapper').classList.remove('hidden');
        document.getElementById('totalHarga').textContent = 'Rp 0';
    });

    // Fungsi untuk membuka modal pemilihan supplier
    function openModal(index) {
        const item = bahanData[index];
        const suppliersList = suppliers[item.nama];

        const supplierSelect = document.getElementById('modalSupplier');
        supplierSelect.innerHTML = '';
        
        suppliersList.forEach((supplier, i) => {
            const option = document.createElement('option');
            option.value = supplier.name;
            option.textContent = `${supplier.name} (Rp ${supplier.harga.toLocaleString()}/${supplier.satuan})`;
            option.dataset.harga = supplier.harga;
            option.dataset.satuan = supplier.satuan;
            supplierSelect.appendChild(option);
        });

        document.getElementById('modalItemIndex').value = index;
        document.getElementById('modalItemName').textContent = item.nama;
        
        // Set nilai default ke supplier pertama
        if (suppliersList.length > 0) {
            document.getElementById('modalHarga').value = suppliersList[0].harga;
            document.getElementById('modalSatuanBeli').value = suppliersList[0].satuan;
        }
        
        document.getElementById('modalQtyBeli').value = '';
        document.getElementById('supplierModal').classList.remove('hidden');
    }

    // Fungsi untuk update harga ketika supplier dipilih
    function updateSupplierPrice() {
        const supplierSelect = document.getElementById('modalSupplier');
        const selectedOption = supplierSelect.options[supplierSelect.selectedIndex];
        
        document.getElementById('modalHarga').value = selectedOption.dataset.harga;
        document.getElementById('modalSatuanBeli').value = selectedOption.dataset.satuan;
    }

    // Fungsi untuk menutup modal
    function closeModal() {
        document.getElementById('supplierModal').classList.add('hidden');
    }

    // Fungsi untuk menyimpan data supplier
    function saveSupplierData() {
        const index = parseInt(document.getElementById('modalItemIndex').value);
        const supplier = document.getElementById('modalSupplier').value;
        const harga = parseFloat(document.getElementById('modalHarga').value);
        const qty_beli = parseFloat(document.getElementById('modalQtyBeli').value);
        const satuan_beli = document.getElementById('modalSatuanBeli').value;

        // Validasi input
        if (isNaN(harga) || isNaN(qty_beli) || qty_beli <= 0 || !satuan_beli) {
            alert('Mohon lengkapi semua data dengan benar!\nQty beli harus lebih dari 0.');
            return;
        }

        // Hitung total harga dan HPP
        const total_harga = harga * qty_beli;
        const hpp = total_harga / totalRencanaJual;

        // Update data di array bahanData
        bahanData[index] = {
            ...bahanData[index],
            supplier,
            harga,
            qty_beli,
            satuan_beli,
            total_harga,
            hpp
        };

        // Update tampilan tabel
        document.getElementById(`harga-${index}`).textContent = 'Rp ' + harga.toLocaleString();
        document.getElementById(`qty-${index}`).textContent = qty_beli;
        document.getElementById(`satuan-beli-${index}`).textContent = satuan_beli;
        document.getElementById(`total-${index}`).textContent = 'Rp ' + total_harga.toLocaleString();
        document.getElementById(`hpp-${index}`).textContent = 'Rp ' + hpp.toFixed(2);

        // Update total forecast
        const totalForecastHarga = bahanData.reduce((sum, item) => sum + (item.total_harga || 0), 0);
        document.getElementById('totalHarga').textContent = 'Rp ' + totalForecastHarga.toLocaleString();

        // Tutup modal
        closeModal();
    }
</script>

</x-app-layout>