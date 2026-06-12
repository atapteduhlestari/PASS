<!-- Modal Form untuk Atap Pelana -->
<div id="modalPelana" class="fixed inset-0 z-50 hidden items-center justify-center" style="display: none;">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" id="modalOverlayPelana"></div>
    
    <div class="relative bg-white rounded-lg shadow-xl max-w-4xl w-full mx-4 transform transition-all max-h-[90vh] flex flex-col z-50">
        <div class="flex items-center justify-between p-4 border-b rounded-t bg-gradient-to-r from-green-600 to-green-700 text-white flex-shrink-0">
            <h3 class="text-lg font-semibold">
                <i class="fas fa-edit mr-2"></i> Form Data Atap Pelana
            </h3>
            <button type="button" class="text-white hover:text-gray-200 transition" id="closeModalPelanaBtn">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 overflow-y-auto flex-1">
            <!-- Kiri: Gambar -->
            <div class="bg-green-50 p-4 flex items-center justify-center">
                <div class="text-center">
                    <!-- Gambar Atap Pelana dengan zoom -->
                    <div class="relative group cursor-pointer" onclick="openImageZoomPelana('{{ asset('images/pelana.png') }}')">
                        <img src="{{ asset('images/pelana.png') }}" 
                             alt="Atap Pelana" 
                             class="w-48 h-48 mx-auto mb-2 object-contain rounded-lg shadow-md transition-transform duration-200 group-hover:scale-105">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 rounded-lg transition-all flex items-center justify-center">
                            <i class="fas fa-search-plus text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </div>
                    </div>
                    
                    <!-- Gambar kedua dengan zoom -->
                    <div class="relative group cursor-pointer mt-2" onclick="openImageZoomPelana('{{ asset('images/pelana2.jpg') }}')">
                        <img src="{{ asset('images/pelana2.jpg') }}" 
                             alt="Atap Pelana Detail" 
                             class="w-48 h-48 mx-auto mb-2 object-contain rounded-lg shadow-md transition-transform duration-200 group-hover:scale-105">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 rounded-lg transition-all flex items-center justify-center">
                            <i class="fas fa-search-plus text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </div>
                    </div>
                    
                    <h4 class="text-lg font-bold text-gray-700 mt-2">Atap Pelana</h4>
                    
                    <!-- Keterangan Warna -->
                    <div class="mt-4 text-left bg-white rounded-lg p-3 shadow-sm">
                        <p class="text-xs font-semibold text-gray-700 mb-2">📐 Keterangan:</p>
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-red-500 rounded-full shadow-sm"></div>
                                <span class="text-xs text-gray-700"><span class="font-medium">Merah:</span> Nok & Jurai</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-blue-500 rounded-full shadow-sm"></div>
                                <span class="text-xs text-gray-700"><span class="font-medium">Biru:</span> Sisi Miring</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-green-500 rounded-full shadow-sm"></div>
                                <span class="text-xs text-gray-700"><span class="font-medium">Hijau:</span> Starting / Flashing</span>
                            </div>
                        </div>
                    </div>
                    
                    <p class="text-xs text-gray-400 mt-2">
                        <i class="fas fa-mouse-pointer mr-1"></i> Klik gambar untuk memperbesar
                    </p>
                </div>
            </div>
            
            <!-- Kanan: Form -->
            <div class="p-4">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-arrows-alt-v text-red-500 mr-2"></i>
                            Panjang (P) - meter
                        </label>
                        <input type="number" step="any" id="panjang_pelana" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2" 
                            required placeholder="Contoh: 12">
                        <p class="text-xs text-gray-500 mt-1">Masukkan panjang bangunan dalam meter</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-arrows-alt-h text-blue-500 mr-2"></i> 
                            Lebar (L) - meter
                        </label>
                        <input type="number" step="any" id="lebar_pelana" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2" 
                            required placeholder="Contoh: 10">
                        <p class="text-xs text-gray-500 mt-1">Masukkan lebar bangunan dalam meter</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-angle-double-up text-yellow-500 mr-2"></i>
                            Sudut Kemiringan (derajat)
                        </label>
                        <input type="number" step="any" id="sudut_pelana" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2" 
                            required placeholder="Contoh: 35" value="35">
                        <p class="text-xs text-gray-500 mt-1">Sudut kemiringan atap (0-90 derajat)</p>
                    </div>
                </div>
                
                <div class="mt-4 p-3 bg-green-50 rounded-lg">
                    <p class="text-xs text-green-700 font-semibold">
                        <i class="fas fa-calculator mr-1"></i> Rumus:
                    </p>
                    <ul class="text-xs text-green-600 mt-1 space-y-0.5">
                        <li>• <span class="text-red-500">■</span> Nok & Jurai = P</li>
                        <li>• <span class="text-blue-500">■</span> Sisi Miring = √(a² + b²)</li>
                        <li>• <span class="text-green-500">■</span> Starting = (Sisi Miring × 4) + (P × 2)</li>
                        <li>• <span class="text-green-500">■</span> Flashing = Starting</li>
                        <li>• Luas = (Sisi Miring × 2) × P</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="flex justify-end gap-3 p-4 border-t bg-gray-50 rounded-b flex-shrink-0">
            <button type="button" id="cancelModalPelanaBtn" 
                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition">
                Batal
            </button>
            <button type="button" id="submitModalPelanaBtn" 
                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition">
                Hitung Luas Atap
            </button>
        </div>
    </div>
</div>

<!-- Modal Zoom Gambar untuk Pelana (z-index lebih tinggi) -->
<div id="imageZoomModalPelana" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black bg-opacity-90" style="display: none;" onclick="closeImageZoomPelana()">
    <div class="relative max-w-4xl w-full mx-4">
        <button class="absolute -top-10 right-0 text-white text-2xl hover:text-gray-300 z-[101]" onclick="closeImageZoomPelana()">
            <i class="fas fa-times-circle"></i>
        </button>
        <img id="zoomImagePelana" src="" alt="Zoom" class="w-full h-auto rounded-lg shadow-2xl">
        <div class="text-center text-white text-sm mt-4">
            <i class="fas fa-mouse-pointer mr-1"></i> Klik dimana saja untuk menutup
        </div>
    </div>
</div>

<script>
// Fungsi untuk zoom gambar Pelana
function openImageZoomPelana(imageSrc) {
    // Sembunyikan modal form sementara (opsional, biar lebih fokus)
    // document.getElementById('modalPelana').style.opacity = '0.3';
    
    const modal = document.getElementById('imageZoomModalPelana');
    const zoomImage = document.getElementById('zoomImagePelana');
    zoomImage.src = imageSrc;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeImageZoomPelana() {
    const modal = document.getElementById('imageZoomModalPelana');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    // document.getElementById('modalPelana').style.opacity = '1';
    document.body.style.overflow = 'auto';
}

// Tutup modal zoom dengan tombol Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageZoomPelana();
    }
});
</script>

<style>
    #imageZoomModalPelana {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 9999 !important;
    }
    #imageZoomModalPelana.flex {
        display: flex !important;
    }
    .group-hover\:scale-105:hover {
        transform: scale(1.05);
    }
</style>