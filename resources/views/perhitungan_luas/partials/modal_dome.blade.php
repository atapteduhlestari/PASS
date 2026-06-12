<!-- Modal Form untuk Atap Dome / Setengah Lingkaran -->
<div id="modalDome" class="fixed inset-0 z-50 hidden items-center justify-center" style="display: none;">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" id="modalOverlayDome"></div>
    
    <div class="relative bg-white rounded-lg shadow-xl max-w-4xl w-full mx-4 transform transition-all">
        <div class="flex items-center justify-between p-4 border-b rounded-t bg-gradient-to-r from-pink-600 to-pink-700 text-white">
            <h3 class="text-lg font-semibold">
                <i class="fas fa-edit mr-2"></i> Form Data Atap Dome / Setengah Lingkaran
            </h3>
            <button type="button" class="text-white hover:text-gray-200 transition" id="closeModalDomeBtn">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2">
            <!-- Kiri: Gambar -->
            <div class="bg-pink-50 p-6 flex items-center justify-center rounded-l-lg">
                <div class="text-center">
                    <i class="fas fa-circle-notch text-8xl text-pink-500 mb-4"></i>
                    <h4 class="text-xl font-bold text-gray-700">Atap Dome</h4>
                    <p class="text-sm text-gray-500 mt-2">Model atap setengah lingkaran<br>(Dome / Kubah)</p>
                    
                    <div class="mt-6 text-left bg-white rounded-lg p-3">
                        <p class="text-xs font-semibold text-gray-600 mb-2">Keterangan:</p>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-pink-500 rounded-full"></div>
                                <span class="text-xs text-gray-600">Bidang Atap</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                <span class="text-xs text-gray-600">Diameter (D)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                <span class="text-xs text-gray-600">Tinggi (T)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Kanan: Form -->
            <div class="p-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-arrows-alt-h text-blue-500 mr-1"></i>
                            Diameter (D) - meter
                        </label>
                        <input type="number" step="any" id="diameter_dome" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                            required placeholder="Contoh: 10">
                        <p class="text-xs text-gray-500 mt-1">Diameter bangunan (meter)</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-arrows-alt-v text-green-500 mr-1"></i>
                            Tinggi (T) - meter
                        </label>
                        <input type="number" step="any" id="tinggi_dome" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                            required placeholder="Contoh: 5">
                        <p class="text-xs text-gray-500 mt-1">Tinggi bangunan (meter)</p>
                    </div>
                </div>
                
                <div class="mt-6 p-3 bg-pink-50 rounded-lg">
                    <p class="text-xs text-pink-700 font-semibold">
                        <i class="fas fa-calculator"></i> Rumus Atap Dome / Setengah Lingkaran:
                    </p>
                    <ul class="text-xs text-pink-600 mt-2 space-y-1">
                        <li>• Luas Atap = 2 × (22/7) × (D/2) × T</li>
                        <li>• Starting = 2 × (22/7) × (D/2)</li>
                        <li>• Flashing = Starting</li>
                        <li>• Nok & Jurai = 2 × (22/7) × (D/2)</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="flex justify-end gap-3 p-4 border-t bg-gray-50 rounded-b">
            <button type="button" id="cancelModalDomeBtn" 
                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition">
                Batal
            </button>
            <button type="button" id="submitModalDomeBtn" 
                class="px-4 py-2 bg-pink-600 hover:bg-pink-700 text-white rounded-lg transition">
                Hitung Luas Atap
            </button>
        </div>
    </div>
</div>