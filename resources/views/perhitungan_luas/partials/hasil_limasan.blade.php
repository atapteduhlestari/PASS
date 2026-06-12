<div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-100">
    <div class="p-5">
        @php $hasil = session('hasil_limasan'); @endphp
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <i class="fas fa-chart-line text-gray-400"></i>
                <h3 class="text-md font-semibold text-gray-800">Hasil Perhitungan</h3>
            </div>
            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded">{{ $hasil['jenis_atap'] }}</span>
        </div>
        
        <!-- Hasil Utama -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-5">
            <div class="text-center">
                <p class="text-xs text-gray-400 uppercase tracking-wide">Luas Atap</p>
                <p class="text-lg font-bold text-gray-800">{{ number_format($hasil['luas_atap'], 2) }} <span class="text-xs font-normal text-gray-400">m²</span></p>
            </div>
            <div class="text-center">
                <p class="text-xs text-gray-400 uppercase tracking-wide">Sisi Miring</p>
                <p class="text-lg font-bold text-gray-800">{{ number_format($hasil['panjang_sisi_miring'], 2) }} <span class="text-xs font-normal text-gray-400">m</span></p>
            </div>
            <div class="text-center">
                <p class="text-xs text-gray-400 uppercase tracking-wide">Starting</p>
                <p class="text-lg font-bold text-gray-800">{{ number_format($hasil['starting'], 2) }} <span class="text-xs font-normal text-gray-400">m</span></p>
            </div>
            <div class="text-center">
                <p class="text-xs text-gray-400 uppercase tracking-wide">Flashing</p>
                <p class="text-lg font-bold text-gray-800">{{ number_format($hasil['flashing'], 2) }} <span class="text-xs font-normal text-gray-400">m</span></p>
            </div>
            <div class="text-center">
                <p class="text-xs text-gray-400 uppercase tracking-wide">Nok & Jurai</p>
                <p class="text-lg font-bold text-gray-800">{{ number_format($hasil['nok_jurai'], 2) }} <span class="text-xs font-normal text-gray-400">m</span></p>
            </div>
        </div>
        
        <!-- Data Input -->
        <div class="pt-3 border-t border-gray-100">
            <p class="text-xs text-gray-400 mb-3">DATA INPUT</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Lebar (L)</span>
                    <span class="font-medium text-gray-800">{{ number_format($hasil['panjang'], 2) }} m</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Panjang (P)</span>
                    <span class="font-medium text-gray-800">{{ number_format($hasil['lebar'], 2) }} m</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Lebar Setengah (L/2)</span>
                    <span class="font-medium text-gray-800">{{ number_format($hasil['lebar_setengah'], 2) }} m</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Sudut Kemiringan</span>
                    <span class="font-medium text-gray-800">{{ number_format($hasil['sudut'], 2) }}°</span>
                </div>
            </div>
        </div>
        <div class="mt-3">
    <button type="button" 
        class="w-full bg-teal-500 hover:bg-teal-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center justify-center gap-2"
        onclick="openModalBoq('{{ $hasil['luas_atap'] }}', '{{ $hasil['starting'] }}', '{{ $hasil['nok_jurai'] }}', '{{ $hasil['flashing'] }}', '{{ $hasil['sudut'] }}')">
        <i class="fas fa-file-alt"></i>
        Buat BoQ
    </button>
</div>
    </div>
</div>