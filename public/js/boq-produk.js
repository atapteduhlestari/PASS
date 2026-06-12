// ==================== MODAL PRODUK ====================
let currentLuasAtap = 0;
let currentJenisAtap = '';
let currentStarting = 0;
let currentFlashing = 0;
let currentNokJurai = 0;
let currentTab = 'main';
let searchQuery = '';
let allProducts = { main: [], aksesoris: [], jasa: [] };
let selectedProducts = []; // <-- TAMBAHKAN INI

function openModalProduk(jenisAtap, luasAtap, starting, flashing, nokJurai) {
    currentJenisAtap = jenisAtap;
    currentLuasAtap = parseFloat(luasAtap);
    currentStarting = parseFloat(starting);
    currentFlashing = parseFloat(flashing);
    currentNokJurai = parseFloat(nokJurai);
    
    document.getElementById('infoJenisAtap').innerText = jenisAtap;
    document.getElementById('infoLuasAtap').innerText = luasAtap + ' m²';
    document.getElementById('infoStarting').innerText = starting + ' m';
    document.getElementById('infoFlashing').innerText = flashing + ' m';
    document.getElementById('infoNokJurai').innerText = nokJurai + ' m';
    
    currentTab = 'main';
    searchQuery = '';
    if (document.getElementById('searchProduk')) document.getElementById('searchProduk').value = '';
    setActiveTab('main');
    
    loadProducts();
    
    const modalProduk = document.getElementById('modalProduk');
    if (modalProduk) modalProduk.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModalProduk() {
    const modalProduk = document.getElementById('modalProduk');
    if (modalProduk) modalProduk.classList.remove('show');
    document.body.style.overflow = 'auto';
}

function setActiveTab(tab) {
    currentTab = tab;
    const tabs = ['main', 'aksesoris', 'jasa'];
    tabs.forEach(t => {
        const btn = document.getElementById(`tab${t.charAt(0).toUpperCase() + t.slice(1)}`);
        const content = document.getElementById(`${t}Container`);
        if (btn) {
            if (t === tab) {
                btn.classList.add('bg-indigo-500', 'text-white');
                btn.classList.remove('bg-gray-200', 'text-gray-700');
            } else {
                btn.classList.remove('bg-indigo-500', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            }
        }
        if (content) {
            content.style.display = t === tab ? 'grid' : 'none';
        }
    });
    renderProducts();
}

function searchProducts() {
    searchQuery = document.getElementById('searchProduk').value.toLowerCase();
    renderProducts();
}

function loadProducts() {
    if (document.getElementById('mainContainer')) {
        document.getElementById('mainContainer').innerHTML = `<div class="text-center py-8 text-gray-400 col-span-2"><i class="fas fa-spinner fa-spin text-2xl"></i><p class="mt-2">Memuat data produk...</p></div>`;
    }
    
    fetch('/get-products')
        .then(response => response.json())
        .then(data => {
            if (data.success === false) throw new Error(data.message);
            allProducts.main = data.main || [];
            allProducts.aksesoris = data.aksesoris || [];
            allProducts.jasa = data.jasa || [];
            renderProducts();
        })
        .catch(error => {
            console.error('Error:', error);
            if (document.getElementById('mainContainer')) {
                document.getElementById('mainContainer').innerHTML = '<div class="text-center py-8 text-red-400 col-span-2">Gagal memuat data produk</div>';
            }
        });
}

function renderProducts() {
    const filterProducts = (products) => {
        if (!searchQuery) return products;
        return products.filter(p => {
            const name = (p.name || p.nama_produk || '').toLowerCase();
            const kategori = (p.kategori || p.kategori_name || '').toString().toLowerCase();
            return name.includes(searchQuery) || kategori.includes(searchQuery);
        });
    };
    
    const filteredMain = filterProducts(allProducts.main);
    if (document.getElementById('mainContainer')) {
        document.getElementById('mainContainer').innerHTML = filteredMain.length > 0 ? 
            filteredMain.map(p => renderProductCard(p, 'main')).join('') : 
            '<div class="text-center py-8 text-gray-400 col-span-2">Tidak ada produk utama</div>';
    }
    
    const filteredAksesoris = filterProducts(allProducts.aksesoris);
    if (document.getElementById('aksesorisContainer')) {
        document.getElementById('aksesorisContainer').innerHTML = filteredAksesoris.length > 0 ? 
            filteredAksesoris.map(p => renderProductCard(p, 'aksesoris')).join('') : 
            '<div class="text-center py-8 text-gray-400 col-span-2">Tidak ada aksesoris</div>';
    }
    
    const filteredJasa = filterProducts(allProducts.jasa);
    if (document.getElementById('jasaContainer')) {
        document.getElementById('jasaContainer').innerHTML = filteredJasa.length > 0 ? 
            filteredJasa.map(p => renderProductCard(p, 'jasa')).join('') : 
            '<div class="text-center py-8 text-gray-400 col-span-2">Tidak ada jasa</div>';
    }
}

function renderProductCard(product, type) {
    const name = product.name || product.nama_produk || '-';
    const price = product.price || 0;
    const unit = product.unit || product.unit_name || (type === 'jasa' ? 'paket' : 'm²');
    const kategori = product.kategori || product.kategori_name || '-';
    const icon = getIconByCategory(kategori, type);
    
    return `
        <div class="border border-gray-200 rounded-lg p-3 hover:border-indigo-500 hover:shadow-md cursor-pointer transition-all group">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3 flex-1">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-100 transition">
                        <i class="fas ${icon} text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <h5 class="font-medium text-gray-800">${escapeHtml(name)}</h5>
                        <div class="flex gap-2 mt-1">
                            <span class="text-xs text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">${escapeHtml(kategori)}</span>
                            <span class="text-xs text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">${escapeHtml(unit)}</span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">Rp ${price.toLocaleString()}</p>
                    <button onclick='selectProduct(${JSON.stringify(product)}, "${type}")' 
                        class="mt-1 px-3 py-1 bg-indigo-500 hover:bg-indigo-600 text-white text-xs rounded-lg transition">
                        Pilih
                    </button>
                </div>
            </div>
        </div>
    `;
}

function getIconByCategory(kategori, type) {
    if (type === 'jasa') return 'fa-hands-helping';
    if (type === 'aksesoris') return 'fa-tools';
    const cat = (kategori || '').toLowerCase();
    if (cat.includes('metal')) return 'fa-tile';
    if (cat.includes('tanah')) return 'fa-house-damage';
    if (cat.includes('beton')) return 'fa-cubes';
    if (cat.includes('aspal')) return 'fa-road';
    if (cat.includes('kaca')) return 'fa-glass-cheers';
    return 'fa-home';
}
// ==================== FUNGSI UNTUK PRODUK YANG DIPILIH ====================
function addSelectedProduct(product, type, kebutuhan) {
    const productId = product.id || product.product_id || Date.now();
    const name = product.name || product.product_name || 'Produk';
    const price = product.price || 0;
    const unit = product.unit || product.unit_name || (type === 'jasa' ? 'paket' : 'm²');
    const kategori = product.kategori || product.kategori_name || '-';
    
    const roundedKebutuhan = Math.ceil(kebutuhan * 100) / 100;
    const totalHarga = roundedKebutuhan * price;
    
    const newProduct = {
        id: productId,
        name: name,
        type: type,
        kategori: kategori,
        unit: unit,
        kebutuhan: roundedKebutuhan,
        price: price,
        total: totalHarga
    };
    
    selectedProducts.push(newProduct);
    renderSelectedProducts();
}

function removeSelectedProduct(id) {
    selectedProducts = selectedProducts.filter(p => p.id !== id);
    renderSelectedProducts();
}

function clearAllProducts() {
    if (confirm('Hapus semua produk yang dipilih?')) {
        selectedProducts = [];
        renderSelectedProducts();
    }
}

function renderSelectedProducts() {
    const container = document.getElementById('selectedProductsList');
    const totalSummary = document.getElementById('totalSummary');
    const grandTotalSpan = document.getElementById('grandTotal');
    
    if (!container) return;
    
    if (selectedProducts.length === 0) {
        container.innerHTML = `<tr><td colspan="8" class="px-4 py-8 text-center text-gray-400 text-sm"><i class="fas fa-inbox"></i><p class="mt-1">Belum ada produk yang dipilih</p></td></tr>`;
        if (totalSummary) totalSummary.classList.add('hidden');
        return;
    }
    
    let grandTotal = 0;
    container.innerHTML = selectedProducts.map((product, index) => {
        grandTotal += product.total;
        return `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 text-sm text-gray-500">${index + 1}</td>
                <td class="px-4 py-2 text-sm font-medium text-gray-800">${escapeHtml(product.name)}</td>
                <td class="px-4 py-2 text-sm">
                    <span class="text-xs px-2 py-0.5 rounded-full ${getTypeBadgeClass(product.type)}">
                        ${product.type === 'main' ? 'Main' : product.type === 'aksesoris' ? 'Aksesoris' : 'Jasa'}
                    </span>
                </td>
                <td class="px-4 py-2 text-sm text-center font-medium">${product.kebutuhan.toFixed(2)}</td>
                <td class="px-4 py-2 text-sm text-center text-gray-500">${escapeHtml(product.unit)}</td>
                <td class="px-4 py-2 text-sm text-right">Rp ${product.price.toLocaleString()}</td>
                <td class="px-4 py-2 text-sm text-right font-semibold text-indigo-600">Rp ${product.total.toLocaleString()}</td>
                <td class="px-4 py-2 text-sm text-center">
                    ${product.type === 'main' ? `
                        <button onclick="openGenerateAksesoris(${JSON.stringify(product).replace(/"/g, '&quot;')})" 
                            class="text-purple-500 hover:text-purple-700 transition mr-2" title="Generate Aksesoris">
                            <i class="fas fa-magic"></i>
                        </button>
                    ` : ''}
                    <button onclick="removeSelectedProduct(${product.id})" class="text-red-500 hover:text-red-700">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `;
    }).join('');
    
    if (grandTotalSpan) grandTotalSpan.innerText = `Rp ${grandTotal.toLocaleString()}`;
    if (totalSummary) totalSummary.classList.remove('hidden');
}

// ==================== GENERATE AKSESORIS ====================
function openGenerateAksesoris(product) {
    // Simpan produk utama yang dipilih
    window.currentMainProduct = product;
    
    // Cari elemen modal generate aksesoris
    const modal = document.getElementById('modalGenerateAksesoris');
    if (!modal) {
        console.error('Modal generate aksesoris tidak ditemukan');
        return;
    }
    
    // Set judul modal
    const titleSpan = document.getElementById('generateProductName');
    if (titleSpan) titleSpan.innerText = product.name;
    
    // Load aksesoris berdasarkan product_id
    if (typeof loadAccessoriesByProduct === 'function') {
        loadAccessoriesByProduct(product.id);
    } else {
        console.error('Fungsi loadAccessoriesByProduct tidak ditemukan');
    }
    
    // Tampilkan modal
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function getTypeBadgeClass(type) {
    if (type === 'main') return 'bg-blue-100 text-blue-700';
    if (type === 'aksesoris') return 'bg-purple-100 text-purple-700';
    return 'bg-green-100 text-green-700';
}

// ==================== SELECT PRODUCT ====================
window.selectProduct = function(product, type) {
    const name = product.name || product.product_name || 'Produk';
    const price = product.price || 0;
    const unit = product.unit || product.unit_name || (type === 'jasa' ? 'paket' : 'm²');
    const kategori = (product.kategori || product.kategori_name || '').toLowerCase();
    
    let kebutuhan = 0;
    
    if (type === 'main') {
        kebutuhan = currentLuasAtap;
        addSelectedProduct(product, type, kebutuhan);
        closeModalProduk();
    } else if (type === 'aksesoris') {
        if (kategori.includes('nok')) {
            kebutuhan = currentNokJurai;
        } else if (kategori.includes('flashing')) {
            kebutuhan = currentFlashing;
        } else if (kategori.includes('starting')) {
            kebutuhan = currentStarting;
        } else {
            const input = prompt(`Masukkan kebutuhan ${name} (dalam ${unit}):`, '0');
            if (!input || parseFloat(input) <= 0) return;
            kebutuhan = parseFloat(input);
        }
        addSelectedProduct(product, type, kebutuhan);
        closeModalProduk();
    } else if (type === 'jasa') {
        const input = prompt(`Masukkan volume pekerjaan ${name} (dalam ${unit}):`, '1');
        if (!input || parseFloat(input) <= 0) return;
        kebutuhan = parseFloat(input);
        addSelectedProduct(product, type, kebutuhan);
        closeModalProduk();
    }
};

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    const closeModalProdukBtn = document.getElementById('closeModalProdukBtn');
    const cancelModalProdukBtn = document.getElementById('cancelModalProdukBtn');
    const modalOverlayProduk = document.getElementById('modalOverlayProduk');
    const searchInput = document.getElementById('searchProduk');
    
    if (closeModalProdukBtn) closeModalProdukBtn.addEventListener('click', closeModalProduk);
    if (cancelModalProdukBtn) cancelModalProdukBtn.addEventListener('click', closeModalProduk);
    if (modalOverlayProduk) modalOverlayProduk.addEventListener('click', closeModalProduk);
    if (searchInput) searchInput.addEventListener('keyup', searchProducts);
});