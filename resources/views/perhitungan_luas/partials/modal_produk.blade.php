<!-- Modal Pilih Produk -->
<div id="modalProduk" class="fixed inset-0 z-50 hidden items-center justify-center" style="display: none;">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" id="modalOverlayProduk"></div>
    
    <div class="relative bg-white rounded-lg shadow-xl max-w-5xl w-full mx-4 transform transition-all max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between p-4 border-b rounded-t bg-gradient-to-r from-indigo-600 to-indigo-700 text-white flex-shrink-0">
            <h3 class="text-lg font-semibold">
                <i class="fas fa-box-open mr-2"></i> Pilih Produk
            </h3>
            <button type="button" class="text-white hover:text-gray-200 transition" id="closeModalProdukBtn">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div class="overflow-y-auto flex-1 p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom Kiri: Informasi Luas Atap -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-50 p-4 rounded-lg sticky top-0">
                        <h4 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                            <i class="fas fa-info-circle text-blue-500"></i>
                            Informasi Luas Atap
                        </h4>
                        <div class="space-y-3">
                            <div class="flex justify-between pb-2 border-b">
                                <span class="text-gray-600">Jenis Atap:</span>
                                <span class="font-semibold" id="infoJenisAtap">-</span>
                            </div>
                            <div class="flex justify-between pb-2 border-b">
                                <span class="text-gray-600">Luas Atap:</span>
                                <span class="font-semibold text-blue-600" id="infoLuasAtap">-</span>
                            </div>
                            <div class="flex justify-between pb-2 border-b">
                                <span class="text-gray-600">Starting:</span>
                                <span class="font-semibold" id="infoStarting">-</span>
                            </div>
                            <div class="flex justify-between pb-2 border-b">
                                <span class="text-gray-600">Flashing:</span>
                                <span class="font-semibold" id="infoFlashing">-</span>
                            </div>
                            <div class="flex justify-between pb-2 border-b">
                                <span class="text-gray-600">Nok & Jurai:</span>
                                <span class="font-semibold" id="infoNokJurai">-</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Kolom Kanan: Daftar Produk -->
                <div class="lg:col-span-2">
                    <!-- Search Bar -->
                    <div class="mb-4">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" id="searchProduk" 
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Cari produk...">
                        </div>
                    </div>
                    
                    <!-- Tab Navigation -->
                    <div class="flex gap-2 mb-4 border-b pb-2">
                        <button id="tabMain" onclick="setActiveTab('main')" 
                            class="px-4 py-2 rounded-lg bg-indigo-500 text-white font-medium transition">
                            <i class="fas fa-crown mr-1"></i> Main
                        </button>
                        <button id="tabAksesoris" onclick="setActiveTab('aksesoris')" 
                            class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                            <i class="fas fa-tools mr-1"></i> Aksesoris
                        </button>
                        <button id="tabJasa" onclick="setActiveTab('jasa')" 
                            class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                            <i class="fas fa-hands-helping mr-1"></i> Jasa
                        </button>
                    </div>
                    
                    <!-- Container Main Products -->
                    <div id="mainContainer" class="grid grid-cols-1 gap-3">
                        <div class="text-center py-8 text-gray-400">
                            <i class="fas fa-spinner fa-spin text-2xl"></i>
                            <p class="mt-2">Memuat data produk...</p>
                        </div>
                    </div>
                    
                    <!-- Container Aksesoris (hidden by default) -->
                    <div id="aksesorisContainer" class="grid grid-cols-1 gap-3" style="display: none;">
                        <div class="text-center py-8 text-gray-400">
                            <i class="fas fa-spinner fa-spin text-2xl"></i>
                            <p class="mt-2">Memuat data aksesoris...</p>
                        </div>
                    </div>
                    
                    <!-- Container Jasa (hidden by default) -->
                    <div id="jasaContainer" class="grid grid-cols-1 gap-3" style="display: none;">
                        <div class="text-center py-8 text-gray-400">
                            <i class="fas fa-spinner fa-spin text-2xl"></i>
                            <p class="mt-2">Memuat data jasa...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="flex justify-end gap-3 p-4 border-t bg-gray-50 rounded-b flex-shrink-0">
            <button type="button" id="cancelModalProdukBtn" 
                class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition">
                Tutup
            </button>
        </div>
    </div>
</div>