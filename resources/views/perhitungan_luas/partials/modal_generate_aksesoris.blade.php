<!-- Modal Generate Aksesoris -->
<div id="modalGenerateAksesoris" class="fixed inset-0 z-50 hidden items-center justify-center" style="display: none;">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" id="modalOverlayGenerate"></div>
    
    <div class="relative bg-white rounded-lg shadow-xl max-w-5xl w-full mx-4 transform transition-all max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between p-4 border-b rounded-t bg-gradient-to-r from-purple-600 to-purple-700 text-white flex-shrink-0">
            <h3 class="text-lg font-semibold">
                <i class="fas fa-tools mr-2"></i> Pilih Aksesoris untuk <span id="generateProductName" class="font-bold"></span>
            </h3>
            <button type="button" class="text-white hover:text-gray-200 transition" id="closeModalGenerateBtn">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div class="overflow-y-auto flex-1 p-6">
            <div class="mb-4 flex gap-2">
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="searchAksesoris" 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500"
                        placeholder="Cari aksesoris...">
                </div>
                <button id="selectAllBtn" 
                    class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg transition flex items-center gap-2">
                    <i class="fas fa-check-double"></i> Pilih Semua
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <input type="checkbox" id="checkAll" class="rounded border-gray-300 text-purple-500 focus:ring-purple-500">
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Aksesoris</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Satuan</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        </tr>
                    </thead>
                    <tbody id="aksesorisList" class="bg-white divide-y divide-gray-200"></tbody>
                </table>
            </div>
        </div>
        
        <div class="flex justify-end gap-3 p-4 border-t bg-gray-50 rounded-b flex-shrink-0">
            <button type="button" id="cancelModalGenerateBtn" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition">Tutup</button>
            <button type="button" id="confirmSelectBtn" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition flex items-center gap-2">
                <i class="fas fa-shopping-cart"></i> Tambahkan yang Dipilih
            </button>
        </div>
    </div>
</div>

<script>
let currentMainProduct = null;
let currentAccessories = [];

function openGenerateAksesoris(product) {
    currentMainProduct = product;
    document.getElementById('generateProductName').innerText = product.name;
    loadAccessoriesByProduct(product.id);
    const modal = document.getElementById('modalGenerateAksesoris');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModalGenerate() {
    const modal = document.getElementById('modalGenerateAksesoris');
    modal.classList.remove('show');
    document.body.style.overflow = 'auto';
}

function loadAccessoriesByProduct(productId) {
    const tbody = document.getElementById('aksesorisList');
    tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-gray-400 text-sm"><i class="fas fa-spinner fa-spin text-2xl"></i><p class="mt-2">Memuat data aksesoris...</p></td></tr>`;
    
    fetch(`/get-accessories/${productId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success === false) throw new Error(data.message);
            currentAccessories = data.accessories || [];
            
            if (currentAccessories.length > 0) {
                renderAccessoriesTable();
            } else {
                tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-gray-400 text-sm"><i class="fas fa-inbox text-2xl"></i><p class="mt-2">Tidak ada aksesoris untuk produk ini</p></td></tr>`;
                document.getElementById('checkAll').style.display = 'none';
            }
        })
        .catch(error => {
            tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-red-400 text-sm"><i class="fas fa-exclamation-triangle text-2xl"></i><p class="mt-2">Gagal memuat data aksesoris</p></td></tr>`;
        });
}

function renderAccessoriesTable() {
    const tbody = document.getElementById('aksesorisList');
    tbody.innerHTML = '';
    
    currentAccessories.forEach((acc, index) => {
        const name = acc.name || acc.nama_produk || 'Aksesoris';
        const price = acc.harga_price_list || 0;
        const unit = acc.unit || acc.unit_name || 'm';
        const kategori = acc.kategori || acc.kategori_name || '-';
        
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50';
        row.setAttribute('data-id', acc.id);
        row.innerHTML = `
            <td class="px-4 py-3 text-center"><input type="checkbox" class="accessory-checkbox rounded border-gray-300 text-purple-500 focus:ring-purple-500" data-id="${acc.id}"></td>
            <td class="px-4 py-3 text-sm text-gray-500">${index + 1}</td>
            <td class="px-4 py-3 text-sm font-medium text-gray-800">${escapeHtml(name)}</td>
            <td class="px-4 py-3 text-sm text-gray-600">${escapeHtml(kategori)}</td>
            <td class="px-4 py-3 text-sm text-center text-gray-500">${escapeHtml(unit)}</td>
            <td class="px-4 py-3 text-sm text-right font-medium text-gray-800">Rp ${price.toLocaleString()}</td>
        `;
        tbody.appendChild(row);
    });
    
    const checkAll = document.getElementById('checkAll');
    checkAll.style.display = 'inline-block';
    checkAll.checked = false;
    checkAll.onclick = function() {
        document.querySelectorAll('.accessory-checkbox').forEach(cb => cb.checked = checkAll.checked);
    };
}

function getSelectedAccessories() {
    const selected = [];
    document.querySelectorAll('.accessory-checkbox:checked').forEach(cb => {
        const id = parseInt(cb.getAttribute('data-id'));
        const accessory = currentAccessories.find(a => a.id == id);
        if (accessory) selected.push(accessory);
    });
    return selected;
}

function addSelectedAccessories() {
    const selected = getSelectedAccessories();
    if (selected.length === 0) {
        alert('Pilih aksesoris terlebih dahulu!');
        return;
    }
    
    // Proses langsung di sini, jangan panggil window.addSelectedAccessories
    selected.forEach(aksesoris => {
        const name = aksesoris.name || aksesoris.nama_produk || 'Aksesoris';
        const price = aksesoris.harga_price_list || 0;
        const unit = aksesoris.unit || aksesoris.unit_name || 'm';
        const kategori = (aksesoris.kategori || aksesoris.kategori_name || '').toLowerCase();
        
        let kebutuhan = 0;
        if (kategori.includes('nok')) kebutuhan = currentNokJurai;
        else if (kategori.includes('flashing')) kebutuhan = currentFlashing;
        else if (kategori.includes('starting')) kebutuhan = currentStarting;
        else kebutuhan = currentLuasAtap;
        
        // Panggil addSelectedProduct dari boq-produk.js
        if (typeof addSelectedProduct === 'function') {
            addSelectedProduct({
                id: aksesoris.id,
                name: name,
                price: price,
                unit: unit,
                kategori: kategori
            }, 'aksesoris', kebutuhan);
        } else {
            console.error('addSelectedProduct tidak ditemukan');
        }
    });
    
    closeModalGenerate();
}
function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('closeModalGenerateBtn')?.addEventListener('click', closeModalGenerate);
    document.getElementById('cancelModalGenerateBtn')?.addEventListener('click', closeModalGenerate);
    document.getElementById('modalOverlayGenerate')?.addEventListener('click', closeModalGenerate);
    document.getElementById('confirmSelectBtn')?.addEventListener('click', addSelectedAccessories);
    document.getElementById('selectAllBtn')?.addEventListener('click', function() {
        const checkboxes = document.querySelectorAll('.accessory-checkbox');
        const allChecked = Array.from(checkboxes).every(cb => cb.checked);
        checkboxes.forEach(cb => cb.checked = !allChecked);
        const checkAll = document.getElementById('checkAll');
        if (checkAll) checkAll.checked = !allChecked;
    });
    document.getElementById('searchAksesoris')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('#aksesorisList tr').forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
        });
    });
});
</script>