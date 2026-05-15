{{-- Modal Rekapitulasi Extra Bonus --}}
@php
    // Ambil data partner langsung dari database untuk di-inject ke JavaScript
    use App\Models\Partner;
    
    $user = auth()->user();
    $partnerQuery = Partner::query();
    if ($user->isSbu()) {  // Method untuk sbu_koordinator
        $partnerQuery->where('sbu_koordinator_id', $user->sbu_id);
    } elseif ($user->isPartner()) {  // Method untuk partner
        $partnerQuery->where('id', $user->partner_id);
    }
    
    $allPartnersList = $partnerQuery->orderBy('nama_perusahaan')->get(['id', 'kode_partner', 'nama_perusahaan']);
@endphp

<script>
    // Inject data partner ke JavaScript (dari PHP)
    window.allPartnersData = @json($allPartnersList);
    console.log('Partners data injected:', window.allPartnersData);
</script>

<div id="rekapExtraBonusModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" onclick="closeRekapModal()"></div>

        <!-- Modal panel -->
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="px-6 pt-5 pb-4 bg-white">
                <div class="flex justify-between items-center border-b pb-3">
                    <h3 class="text-lg font-semibold text-gray-900" id="modal-title">
                        Rekapitulasi Extra Bonus
                    </h3>
                    <button onclick="closeRekapModal()" class="text-gray-400 hover:text-gray-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <div class="mt-4 space-y-4">
                    <!-- Filter Tahun -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                        <select id="rekap_tahun" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @php
                                $currentYear = date('Y');
                            @endphp
                            @for($year = $currentYear - 3; $year <= $currentYear + 1; $year++)
                                <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <!-- Multi Select Partner dengan Search -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Partner <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="border rounded-md p-2 min-h-[100px] max-h-[200px] overflow-y-auto bg-gray-50" id="selectedPartnersContainer">
                                <p class="text-gray-400 text-sm text-center" id="emptyPartnerText">Belum ada partner dipilih</p>
                            </div>
                            <button type="button" onclick="openPartnerSelector()" class="mt-2 inline-flex items-center px-3 py-1.5 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Partner
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
           <div class="px-6 py-3 bg-gray-50 flex justify-end space-x-3">
    <button onclick="closeRekapModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
        Batal
    </button>
    <button onclick="exportAllPartners()" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">
        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
        </svg>
        Export Semua Partner
    </button>
    <button onclick="exportRekapExcel()" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700">
        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Rekap ke Excel
    </button>
</div>
        </div>
    </div>
</div>

{{-- Modal Selector Partner (Searchable Multi Select) --}}
<div id="partnerSelectorModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" onclick="closePartnerSelector()"></div>
        
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <div class="px-6 pt-5 pb-4 bg-white">
                <div class="flex justify-between items-center border-b pb-3">
                    <h3 class="text-lg font-semibold text-gray-900">Pilih Partner</h3>
                    <button onclick="closePartnerSelector()" class="text-gray-400 hover:text-gray-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                <div class="mt-4">
                    <input type="text" id="searchPartnerInput" placeholder="Cari partner..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 mb-3">
                    
                    <div class="border rounded-md max-h-96 overflow-y-auto">
                        <div id="partnerListContainer" class="divide-y divide-gray-200">
                            <div class="p-4 text-center text-gray-500">Loading...</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-6 py-3 bg-gray-50 flex justify-end">
                <button onclick="closePartnerSelector()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// ============ VARIABEL GLOBAL ============
let selectedPartners = [];
let allPartners = [];

// ============ FUNGSI UTAMA ============

// Buka modal utama
function openRekapModal() {
    const modal = document.getElementById('rekapExtraBonusModal');
    if (modal) {
        modal.classList.remove('hidden');
        // Load data partner dari window.allPartnersData
        if (window.allPartnersData && window.allPartnersData.length > 0) {
            allPartners = window.allPartnersData;
            console.log('Partners loaded:', allPartners.length);
            renderPartnerSelector();
        } else {
            console.warn('No partner data available');
            const container = document.getElementById('partnerListContainer');
            if (container) {
                container.innerHTML = '<div class="p-4 text-center text-orange-500">⚠️ Tidak ada data partner tersedia</div>';
            }
        }
    }
}

// Tutup modal utama
function closeRekapModal() {
    const modal = document.getElementById('rekapExtraBonusModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// Render daftar partner di modal selector
function renderPartnerSelector() {
    const container = document.getElementById('partnerListContainer');
    if (!container) return;
    
    if (!allPartners || allPartners.length === 0) {
        container.innerHTML = '<div class="p-4 text-center text-gray-500">Tidak ada partner yang tersedia</div>';
        return;
    }
    
    let html = '';
    allPartners.forEach(partner => {
        const isChecked = selectedPartners.some(p => p.id === partner.id);
        html += `
            <div class="flex items-center p-3 hover:bg-gray-50 border-b">
                <input type="checkbox" 
                       id="partner_${partner.id}" 
                       value="${partner.id}" 
                       data-name="${partner.nama_perusahaan}"
                       data-code="${partner.kode_partner || ''}"
                       ${isChecked ? 'checked' : ''}
                       class="partner-checkbox w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                <label for="partner_${partner.id}" class="ml-3 flex-1 cursor-pointer">
                    <span class="text-sm font-medium text-gray-900">${partner.kode_partner || ''} - ${partner.nama_perusahaan}</span>
                </label>
            </div>
        `;
    });
    
    container.innerHTML = html;
    
    // Event listener untuk checkbox
    document.querySelectorAll('.partner-checkbox').forEach(cb => {
        cb.removeEventListener('change', handleCheckboxChange);
        cb.addEventListener('change', handleCheckboxChange);
    });
}

// Handler untuk checkbox change
function handleCheckboxChange(e) {
    const checkbox = e.target;
    const partnerId = parseInt(checkbox.value);
    const partnerName = checkbox.getAttribute('data-name');
    const partnerCode = checkbox.getAttribute('data-code');
    
    if (checkbox.checked) {
        if (!selectedPartners.some(p => p.id === partnerId)) {
            selectedPartners.push({
                id: partnerId,
                nama_perusahaan: partnerName,
                kode_partner: partnerCode
            });
        }
    } else {
        selectedPartners = selectedPartners.filter(p => p.id !== partnerId);
    }
    updateSelectedPartnersDisplay();
}

// Update tampilan partner yang dipilih
function updateSelectedPartnersDisplay() {
    const container = document.getElementById('selectedPartnersContainer');
    if (!container) return;
    
    if (selectedPartners.length === 0) {
        container.innerHTML = '<p class="text-gray-400 text-sm text-center" id="emptyPartnerText">Belum ada partner dipilih</p>';
        return;
    }
    
    let html = '<div class="flex flex-wrap gap-2">';
    selectedPartners.forEach(partner => {
        html += `
            <div class="inline-flex items-center bg-indigo-100 rounded-full px-3 py-1 text-sm">
                <span class="text-indigo-800">${partner.kode_partner || ''} - ${partner.nama_perusahaan}</span>
                <button type="button" onclick="removePartner(${partner.id})" class="ml-2 text-indigo-600 hover:text-indigo-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        `;
    });
    html += '</div>';
    container.innerHTML = html;
}

// Hapus partner dari daftar pilihan
function removePartner(partnerId) {
    selectedPartners = selectedPartners.filter(p => p.id !== partnerId);
    updateSelectedPartnersDisplay();
    
    // Update checkbox di modal selector jika terbuka
    const checkbox = document.getElementById(`partner_${partnerId}`);
    if (checkbox) checkbox.checked = false;
}

// Buka modal selector partner
function openPartnerSelector() {
    const modal = document.getElementById('partnerSelectorModal');
    if (modal) {
        modal.classList.remove('hidden');
        renderPartnerSelector();
        
        // Reset search input
        const searchInput = document.getElementById('searchPartnerInput');
        if (searchInput) {
            searchInput.value = '';
            searchInput.oninput = function() {
                const keyword = this.value.toLowerCase();
                const items = document.querySelectorAll('#partnerListContainer > div');
                items.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    item.style.display = text.includes(keyword) ? 'flex' : 'none';
                });
            };
        }
    }
}

// Tutup modal selector partner
function closePartnerSelector() {
    const modal = document.getElementById('partnerSelectorModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

// Export ke Excel
function exportRekapExcel() {
    const tahun = document.getElementById('rekap_tahun').value;
    
    if (selectedPartners.length === 0) {
        alert('Pilih minimal satu partner terlebih dahulu!');
        return;
    }
    
    const partnerIds = selectedPartners.map(p => p.id).join(',');
    const url = `/extra-bonus/export-rekap?tahun=${tahun}&partner_ids=${partnerIds}`;
    
    window.location.href = url;
}

function exportAllPartners() {
    const tahun = document.getElementById('rekap_tahun').value;
    
    if (!window.allPartnersData || window.allPartnersData.length === 0) {
        alert('Tidak ada data partner!');
        return;
    }
    
    const allPartnerIds = window.allPartnersData.map(p => p.id).join(',');
    const url = `/extra-bonus/export-rekap?tahun=${tahun}&partner_ids=${allPartnerIds}`;
    
    window.location.href = url;
}

// Tambahan: Fungsi untuk select semua partner di modal selector
function selectAllPartners() {
    // Select semua checkbox di modal selector
    const checkboxes = document.querySelectorAll('#partnerListContainer .partner-checkbox');
    checkboxes.forEach(cb => {
        if (!cb.checked) {
            cb.checked = true;
            // Trigger change event
            const event = new Event('change');
            cb.dispatchEvent(event);
        }
    });
}

// Tambahan: Fungsi untuk deselect semua partner
function deselectAllPartners() {
    const checkboxes = document.querySelectorAll('#partnerListContainer .partner-checkbox');
    checkboxes.forEach(cb => {
        if (cb.checked) {
            cb.checked = false;
            const event = new Event('change');
            cb.dispatchEvent(event);
        }
    });
}

// ============ INISIALISASI ============
document.addEventListener('DOMContentLoaded', function() {
    if (window.allPartnersData && window.allPartnersData.length > 0) {
        allPartners = window.allPartnersData;
        console.log('Partners initialized:', allPartners.length);
    }
});
</script>