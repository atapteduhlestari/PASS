{{-- resources/views/partials/modal-generate-penawaran.blade.php --}}
<div id="modalGeneratePenawaran" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-auto my-8 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-white sticky top-0">
            <h3 class="text-lg font-bold text-gray-800">Generate Penawaran Baru</h3>
            <button onclick="closeModalGeneratePenawaran()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <form id="formGeneratePenawaran" method="GET" action="" class="flex flex-col">
            <div class="p-6 space-y-5 overflow-y-auto max-h-[calc(100vh-180px)]">
                {{-- Informasi Penawaran Asli --}}
                <div class="p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Penawaran Sumber</p>
                    <p class="text-sm font-semibold text-gray-800 mt-1" id="source_no_penawaran"></p>
                    <p class="text-xs text-gray-500 mt-1 truncate" id="source_nama_proyek"></p>
                </div>
                
                {{-- Pilih Tipe Penawaran Baru --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Penawaran Baru <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="relative flex flex-col items-center justify-center p-4 border-2 rounded-lg cursor-pointer transition-all hover:bg-blue-50 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                            <input type="radio" name="tipe_penawaran" value="Q1" class="sr-only" required>
                            <span class="block text-xl font-bold text-gray-700">Q1</span>
                        </label>
                        <label class="relative flex flex-col items-center justify-center p-4 border-2 rounded-lg cursor-pointer transition-all hover:bg-blue-50 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                            <input type="radio" name="tipe_penawaran" value="Q2" class="sr-only">
                            <span class="block text-xl font-bold text-gray-700">Q2</span>
                        </label>
                        <label class="relative flex flex-col items-center justify-center p-4 border-2 rounded-lg cursor-pointer transition-all hover:bg-blue-50 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                            <input type="radio" name="tipe_penawaran" value="Q3" class="sr-only">
                            <span class="block text-xl font-bold text-gray-700">Q3</span>
                        </label>
                    </div>
                </div>
                
                {{-- Informasi yang akan disalin --}}
                <div class="p-3 bg-blue-50 rounded-lg">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-xs text-blue-700">
                            <p class="font-semibold mb-1">Data yang akan disalin:</p>
                            <ul class="list-disc list-inside space-y-0.5">
                                <li>Semua produk dan spesifikasi</li>
                                <li>Informasi customer & proyek</li>
                                <li>Diskon dan PPN akan di-reset ke 0</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-3 bg-gray-50">
                <button type="button" onclick="closeModalGeneratePenawaran()" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-medium rounded-lg transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors shadow-sm">
                    Lanjut ke Form Penawaran
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModalGeneratePenawaran(slug, noPenawaran, namaProyek) {
    const modal = document.getElementById('modalGeneratePenawaran');
    const form = document.getElementById('formGeneratePenawaran');
    
    // Set action form dengan parameter
    form.action = '/penawaran/' + slug + '/generate-new';
    
    // Set data sumber
    document.getElementById('source_no_penawaran').textContent = noPenawaran;
    document.getElementById('source_nama_proyek').textContent = namaProyek || '-';
    
    // Reset radio button
    document.querySelectorAll('#modalGeneratePenawaran input[name="tipe_penawaran"]')
        .forEach(radio => radio.checked = false);
    
    // Tampilkan modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeModalGeneratePenawaran() {
    const modal = document.getElementById('modalGeneratePenawaran');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }
}

// Tutup modal jika klik di luar
document.addEventListener('click', function(e) {
    const modal = document.getElementById('modalGeneratePenawaran');
    if (e.target === modal) {
        closeModalGeneratePenawaran();
    }
});

// Tutup modal dengan tombol ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModalGeneratePenawaran();
    }
});
</script>