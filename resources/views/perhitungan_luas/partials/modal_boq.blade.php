<!-- Modal BoQ -->
<div id="modalBoq" class="fixed inset-0 z-50 hidden items-center justify-center" style="display: none;">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" id="modalOverlayBoq"></div>
    
    <div class="relative bg-white rounded-lg shadow-xl max-w-5xl w-full mx-4 transform transition-all max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between p-4 border-b rounded-t bg-gradient-to-r from-teal-600 to-teal-700 text-white flex-shrink-0">
            <h3 class="text-lg font-semibold">
                <i class="fas fa-file-alt mr-2"></i> Buat Bill of Quantity (BoQ)
            </h3>
            <button type="button" class="text-white hover:text-gray-200 transition" id="closeModalBoqBtn">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div class="overflow-y-auto flex-1 p-6">
            <!-- Dropdown Brand -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Brand</label>
                <select id="selectBrand" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-teal-500 focus:border-teal-500">
                    <option value="">-- Pilih Brand --</option>
                    <option value="IKO">IKO</option>
                    <option value="PALMEX">PALMEX</option>
                    <option value="DUO">DUO</option>
                </select>
            </div>
            
            <!-- Dropdown Produk (dari database) -->
            <div class="mb-6 hidden" id="dropdownProdukContainer">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Produk</label>
                <select id="selectProduk" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-teal-500 focus:border-teal-500">
                    <option value="">-- Pilih Produk --</option>
                </select>
            </div>
            
            <!-- Form Detail (akan muncul setelah pilih produk) -->
            <div id="formDetail" class="hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Luas Permukaan Atap</label>
                        <input type="text" id="luasPermukaan" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Starter</label>
                        <input type="text" id="panjangStarter" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Nok dan Jurai</label>
                        <input type="text" id="panjangNokJurai" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Talang Jurai</label>
                        <input type="text" id="panjangTalangJurai" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Flashing</label>
                        <input type="text" id="panjangFlashing" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Wall Flashing</label>
                        <input type="number" id="panjangWallFlashing" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Input manual...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Struktur Rangka</label>
                        <select id="strukturRangka" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            <option value="">-- Pilih --</option>
                            <option value="kayu">Kayu</option>
                            <option value="baja_ringan">Baja Ringan</option>
                            <option value="baja_berat">Baja Berat</option>
                            <option value="beton">Beton</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sudut Kemiringan</label>
                        <input type="text" id="sudutKemiringan" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Waste (%)</label>
                        <input type="number" id="waste" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Contoh: 5" value="0">
                    </div>
                </div>
                
                <!-- Tabel Rincian -->
                <div class="mt-4">
                    <h4 class="text-md font-semibold text-gray-700 mb-3">Rincian Produk</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Nama Produk</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500">Qty</th>
                                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500">Unit</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Harga</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Total</th>
                                </tr>
                            </thead>
                            <tbody id="tabelRincian" class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-gray-400">Pilih brand dan produk terlebih dahulu</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex justify-end gap-3 p-4 border-t bg-gray-50 rounded-b flex-shrink-0">
            <button type="button" id="cancelModalBoqBtn" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition">Tutup</button>
            <button type="button" id="generateBoqBtn" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition flex items-center gap-2">
                <i class="fas fa-file-excel"></i> Generate BoQ
            </button>
        </div>
    </div>
</div>

<script>
let boqData = {
    luasAtap: 0,
    starting: 0,
    nokJurai: 0,
    flashing: 0,
    sudut: 0
};

let selectedProduct = null;
let productAccessories = []; // Menyimpan aksesoris dari product_accessories

function openModalBoq(luasAtap, starting, nokJurai, flashing, sudut) {
    boqData = {
        luasAtap: parseFloat(luasAtap),
        starting: parseFloat(starting),
        nokJurai: parseFloat(nokJurai),
        flashing: parseFloat(flashing),
        sudut: parseFloat(sudut)
    };
    
    // Reset form
    document.getElementById('selectBrand').value = '';
    document.getElementById('dropdownProdukContainer').classList.add('hidden');
    document.getElementById('formDetail').classList.add('hidden');
    document.getElementById('panjangWallFlashing').value = '';
    document.getElementById('strukturRangka').value = '';
    document.getElementById('waste').value = '0';
    
    const modal = document.getElementById('modalBoq');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModalBoq() {
    const modal = document.getElementById('modalBoq');
    modal.classList.remove('show');
    document.body.style.overflow = 'auto';
}

// Load produk berdasarkan brand
function loadProductsByBrand(brand) {
    const produkSelect = document.getElementById('selectProduk');
    produkSelect.innerHTML = '<option value="">Loading...</option>';
    
    fetch(`/get-products-by-brand/${brand}`)
        .then(response => response.json())
        .then(products => {
            produkSelect.innerHTML = '<option value="">-- Pilih Produk --</option>';
            products.forEach(product => {
                const option = document.createElement('option');
                option.value = product.id;
                option.textContent = product.nama_produk;
                option.setAttribute('data-price', product.harga_price_list);
                option.setAttribute('data-unit', product.unit_id);
                produkSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error:', error);
            produkSelect.innerHTML = '<option value="">Gagal memuat data</option>';
        });
}

// Load aksesoris berdasarkan product_id
function loadAccessoriesForProduct(productId) {
    return fetch(`/get-accessories/${productId}`)
        .then(response => response.json())
        .then(data => {
            productAccessories = data.accessories || [];
            return productAccessories;
        })
        .catch(error => {
            console.error('Error loading accessories:', error);
            productAccessories = [];
            return [];
        });
}

// Event listener untuk dropdown brand
document.getElementById('selectBrand')?.addEventListener('change', function() {
    const brand = this.value;
    const produkContainer = document.getElementById('dropdownProdukContainer');
    const formDetail = document.getElementById('formDetail');
    
    if (!brand) {
        produkContainer.classList.add('hidden');
        formDetail.classList.add('hidden');
        return;
    }
    
    loadProductsByBrand(brand);
    produkContainer.classList.remove('hidden');
    formDetail.classList.add('hidden');
});

// Event listener untuk dropdown produk
document.getElementById('selectProduk')?.addEventListener('change', async function() {
    const selectedOption = this.options[this.selectedIndex];
    const productId = this.value;
    const productName = selectedOption?.text || '';
    const productPrice = parseFloat(selectedOption?.getAttribute('data-price') || 0);
    const productUnit = selectedOption?.getAttribute('data-unit') || 'm²';
    
    if (!productId) {
        document.getElementById('formDetail').classList.add('hidden');
        return;
    }
    
    selectedProduct = {
        id: productId,
        name: productName,
        price: productPrice,
        unit: productUnit
    };
    
    // Load aksesoris untuk produk ini
    await loadAccessoriesForProduct(productId);
    
    // Tampilkan form detail
    document.getElementById('formDetail').classList.remove('hidden');
    
    // Isi data
    document.getElementById('luasPermukaan').value = boqData.luasAtap.toFixed(2) + ' m²';
    document.getElementById('panjangStarter').value = boqData.starting.toFixed(2) + ' m';
    document.getElementById('panjangNokJurai').value = boqData.nokJurai.toFixed(2) + ' m';
    document.getElementById('panjangTalangJurai').value = boqData.nokJurai.toFixed(2) + ' m';
    document.getElementById('panjangFlashing').value = boqData.flashing.toFixed(2) + ' m';
    document.getElementById('sudutKemiringan').value = boqData.sudut.toFixed(2) + '°';
    
    hitungRincian();
});

// Hitung rincian dengan memanggil API dari controller
function hitungRincian() {
    if (!selectedProduct) return;
    
    const waste = parseFloat(document.getElementById('waste').value) || 0;
    const productId = selectedProduct.id;
    
    // Panggil API hitungQtyIko
        fetch(`/hitung-qty-iko/${selectedProduct.id}?waste=${waste}&luas_atap=${boqData.luasAtap}&starting=${boqData.starting}&flashing=${boqData.flashing}&nok_jurai=${boqData.nokJurai}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderTabelDariAPI(data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// Render tabel dari response API
function renderTabelDariAPI(data) {
    const tbody = document.getElementById('tabelRincian');
    
    // Produk Utama
    let rows = `
        <tr>
            <td class="px-4 py-2 text-sm text-gray-800">${data.product_name} (Utama)</td>
            <td class="px-4 py-2 text-sm text-center font-bold">${data.qty_utama}</td>
            <td class="px-4 py-2 text-sm text-center">${data.unit_utama}</td>
            <td class="px-4 py-2 text-sm text-right">Rp ${data.price_utama.toLocaleString()}</td>
            <td class="px-4 py-2 text-sm text-right font-semibold">Rp ${data.total_utama.toLocaleString()}</td>
        </tr>
    `;
    
    // Aksesoris dari API (starter, flashing, nok_jurai)
    if (data.aksesoris && data.aksesoris.length > 0) {
        data.aksesoris.forEach(acc => {
            rows += `
                <tr>
                    <td class="px-4 py-2 text-sm text-gray-800">${acc.nama} (Aksesoris Wajib)</td>
                    <td class="px-4 py-2 text-sm text-center">${acc.qty}</td>
                    <td class="px-4 py-2 text-sm text-center">${acc.unit}</td>
                    <td class="px-4 py-2 text-sm text-right">-</td>
                    <td class="px-4 py-2 text-sm text-right">-</td>
                </tr>
            `;
        });
    }
    
   
    // Grand Total (hanya dari produk utama, aksesoris relasi harganya dihitung)
    let grandTotal = data.total_utama;
    if (productAccessories && productAccessories.length > 0) {
        productAccessories.forEach(acc => {
            const accName = acc.name || acc.nama_produk;
            const accPrice = acc.price || 0;
            const nameLower = (accName || '').toLowerCase();
            let qty = 0;
            if (nameLower.includes('nok') || nameLower.includes('jurai')) qty = boqData.nokJurai;
            else if (nameLower.includes('flashing')) qty = boqData.flashing;
            else if (nameLower.includes('starter')) qty = boqData.starting;
            else qty = boqData.luasAtap;
            grandTotal += qty * accPrice;
        });
    }
    
    rows += `
        <tr class="bg-gray-50">
            <td colspan="4" class="px-4 py-2 text-sm font-bold text-right">GRAND TOTAL</td>
            <td class="px-4 py-2 text-sm font-bold text-right text-teal-600">Rp ${grandTotal.toLocaleString()}</td>
        </tr>
    `;
    
    tbody.innerHTML = rows;
}

// Event listeners
document.getElementById('waste')?.addEventListener('input', hitungRincian);
document.getElementById('strukturRangka')?.addEventListener('change', hitungRincian);
document.getElementById('panjangWallFlashing')?.addEventListener('input', hitungRincian);
document.getElementById('generateBoqBtn')?.addEventListener('click', function() {
    alert('BoQ berhasil digenerate!');
    console.log('BoQ Data:', {
        produk_utama: selectedProduct,
        aksesoris: productAccessories,
        perhitungan: boqData
    });
});

// Close modal
document.getElementById('closeModalBoqBtn')?.addEventListener('click', closeModalBoq);
document.getElementById('cancelModalBoqBtn')?.addEventListener('click', closeModalBoq);
document.getElementById('modalOverlayBoq')?.addEventListener('click', closeModalBoq);
</script>