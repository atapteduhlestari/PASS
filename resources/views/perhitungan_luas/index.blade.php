<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Perhitungan Luas Atap') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form id="formAtap" method="POST" action="{{ route('perhitungan-luas.hitung') }}">
                        @csrf
                        
                        <div class="mb-8">
                            <div class="text-center mb-6">
                                <h3 class="text-2xl font-bold text-gray-800">Pilih Model Atap</h3>
                                <p class="text-gray-500 mt-1">Klik salah satu card untuk memulai perhitungan</p>
                            </div>
                            
                            <!-- Grid Card Pilihan Atap - 3 Kolom -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <!-- Card Atap Limasan -->
                                <div class="group cursor-pointer rounded-2xl bg-gradient-to-br from-blue-50 to-white p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-blue-100" onclick="selectAtapCard(1, 'Atap Limasan')">
                                    <div class="relative">
                                        <div class="absolute -top-2 -right-2 w-12 h-12 bg-blue-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <img src="{{ asset('images/iko-atap-limasan2.png') }}" alt="Atap Limasan" class="w-40 h-40 mx-auto mb-4 object-contain transform group-hover:scale-110 transition-transform duration-300">
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800">Atap Limasan</h3>
                                
                                </div>
                                
                                <!-- Card Atap Pelana -->
                                <div class="group cursor-pointer rounded-2xl bg-gradient-to-br from-green-50 to-white p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-green-100" onclick="selectAtapCard(2, 'Atap Pelana')">
                                    <div class="relative">
                                        <div class="absolute -top-2 -right-2 w-12 h-12 bg-green-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <img src="{{ asset('images/iko-atap-pelana2.png') }}" alt="Atap Pelana" class="w-40 h-40 mx-auto mb-4 object-contain transform group-hover:scale-110 transition-transform duration-300">
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800">Atap Pelana</h3>
                                </div>
                                
                                <!-- Card Atap Limas / Piramid -->
                                <div class="group cursor-pointer rounded-2xl bg-gradient-to-br from-purple-50 to-white p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-purple-100" onclick="selectAtapCard(3, 'Atap Limas / Piramid')">
                                    <div class="relative">
                                        <div class="absolute -top-2 -right-2 w-12 h-12 bg-purple-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <img src="{{ asset('images/iko-atap-piramid2.png') }}" alt="Atap Limas" class="w-40 h-40 mx-auto mb-4 object-contain transform group-hover:scale-110 transition-transform duration-300">
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800">Atap Limas</h3>
                                </div>
                                
                                <!-- Card Atap Satu Kemiringan -->
                                <div class="group cursor-pointer rounded-2xl bg-gradient-to-br from-yellow-50 to-white p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-yellow-100" onclick="selectAtapCard(4, 'Atap Satu Kemiringan')">
                                    <div class="relative">
                                        <div class="absolute -top-2 -right-2 w-12 h-12 bg-yellow-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <img src="{{ asset('images/iko-atap-satu-kemiringan2.png') }}" alt="Atap Satu Kemiringan" class="w-40 h-40 mx-auto mb-4 object-contain transform group-hover:scale-110 transition-transform duration-300">
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800">Atap Satu Kemiringan</h3>
            
                                </div>
                                
                                <!-- Card Atap Kerucut -->
                                <div class="group cursor-pointer rounded-2xl bg-gradient-to-br from-red-50 to-white p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-red-100" onclick="selectAtapCard(5, 'Atap Kerucut')">
                                    <div class="relative">
                                        <div class="absolute -top-2 -right-2 w-12 h-12 bg-red-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <img src="{{ asset('images/iko-atap-kerucut2.png') }}" alt="Atap Kerucut" class="w-40 h-40 mx-auto mb-4 object-contain transform group-hover:scale-110 transition-transform duration-300">
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800">Atap Kerucut</h3>
                                
                                </div>
                                
                                <!-- Card Atap Dome -->
                                <div class="group cursor-pointer rounded-2xl bg-gradient-to-br from-pink-50 to-white p-6 text-center shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-pink-100" onclick="selectAtapCard(6, 'Atap Dome')">
                                    <div class="relative">
                                        <div class="absolute -top-2 -right-2 w-12 h-12 bg-pink-500 rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <img src="{{ asset('images/iko-atap-dome2.png') }}" alt="Atap Dome" class="w-40 h-40 mx-auto mb-4 object-contain transform group-hover:scale-110 transition-transform duration-300">
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800">Atap Dome</h3>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hidden select untuk menyimpan nilai -->
                        <input type="hidden" name="jenis_atap" id="jenis_atap" value="">
                        <input type="hidden" name="panjang" id="hidden_panjang">
                        <input type="hidden" name="lebar" id="hidden_lebar">
                        <input type="hidden" name="sudut" id="hidden_sudut">
                        <input type="hidden" name="diameter" id="hidden_diameter">
                        <input type="hidden" name="tinggi" id="hidden_tinggi">
                        
                        <!-- <div class="text-center mt-8">
                            <button type="submit" 
                                class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                                <i class="fas fa-calculator mr-2"></i> Hitung Luas Atap
                            </button>
                        </div> -->
                        <!-- Tombol Buat BoQ -->

                    </form>
                </div>
            </div>
            
            <!-- Hasil Perhitungan -->
            @if(session('hasil_limasan'))
                @include('perhitungan_luas.partials.hasil_limasan')
            @endif
            
            @if(session('hasil_pelana'))
                @include('perhitungan_luas.partials.hasil_pelana')
            @endif

            @if(session('hasil_limas'))
                @include('perhitungan_luas.partials.hasil_limas')
            @endif

            @if(session('hasil_satu_kemiringan'))
                @include('perhitungan_luas.partials.hasil_satu_kemiringan')
            @endif

            @if(session('hasil_kerucut'))
                @include('perhitungan_luas.partials.hasil_kerucut')
            @endif

            @if(session('hasil_dome'))
                @include('perhitungan_luas.partials.hasil_dome')
            @endif
            
            @if($errors->any())
            <div class="mt-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>

<!-- Modal Components -->
@include('perhitungan_luas.partials.modal_limasan')
@include('perhitungan_luas.partials.modal_pelana')
@include('perhitungan_luas.partials.modal_limas')
@include('perhitungan_luas.partials.modal_satu_kemiringan')
@include('perhitungan_luas.partials.modal_kerucut')
@include('perhitungan_luas.partials.modal_dome')
@include('perhitungan_luas.partials.modal_boq')

<style>
    #modalLimasan, #modalPelana, #modalLimas, #modalSatuKemiringan, #modalKerucut, #modalDome {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 50;
        align-items: center;
        justify-content: center;
    }
    #modalLimasan.show, #modalPelana.show, #modalLimas.show, #modalSatuKemiringan.show, #modalKerucut.show, #modalDome.show {
        display: flex !important;
    }
    
    /* Card hover effect */
    .cursor-pointer {
        cursor: pointer;
    }
    #modalBoq {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 50;
    align-items: center;
    justify-content: center;
}
#modalBoq.show {
    display: flex !important;
}
</style>

<script>
// Fungsi untuk memilih atap dari card
function selectAtapCard(jenis, nama) {
    // Set nilai hidden select
    document.getElementById('jenis_atap').value = jenis;
    
    // Highlight card yang dipilih
    const cards = document.querySelectorAll('.grid > div');
    cards.forEach(card => {
        card.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50');
        card.classList.add('border-gray-200');
    });
    event.currentTarget.classList.remove('border-gray-200');
    event.currentTarget.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
    
    // Buka modal sesuai jenis atap
    if (jenis == '1') {
        openModalLimasan();
    } else if (jenis == '2') {
        openModalPelana();
    } else if (jenis == '3') {
        openModalLimas();
    } else if (jenis == '4') {
        openModalSatuKemiringan();
    } else if (jenis == '5') {
        openModalKerucut();
    } else if (jenis == '6') {
        openModalDome();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Ambil semua elemen modal
    const modalLimasan = document.getElementById('modalLimasan');
    const modalPelana = document.getElementById('modalPelana');
    const modalLimas = document.getElementById('modalLimas');
    const modalSatuKemiringan = document.getElementById('modalSatuKemiringan');
    const modalKerucut = document.getElementById('modalKerucut');
    const modalDome = document.getElementById('modalDome');
    const formAtap = document.getElementById('formAtap');
    
    // ==================== LIMASAN ====================
    window.openModalLimasan = function() {
        const panjangInput = document.getElementById('panjang_limasan');
        const lebarInput = document.getElementById('lebar_limasan');
        const sudutInput = document.getElementById('sudut_limasan');
        if (panjangInput) panjangInput.value = '';
        if (lebarInput) lebarInput.value = '';
        if (sudutInput) sudutInput.value = '30';
        modalLimasan.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    
    window.closeModalLimasan = function() {
        modalLimasan.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
    
    // ==================== PELANA ====================
    window.openModalPelana = function() {
        const panjangInput = document.getElementById('panjang_pelana');
        const lebarInput = document.getElementById('lebar_pelana');
        const sudutInput = document.getElementById('sudut_pelana');
        if (panjangInput) panjangInput.value = '';
        if (lebarInput) lebarInput.value = '';
        if (sudutInput) sudutInput.value = '35';
        modalPelana.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    
    window.closeModalPelana = function() {
        modalPelana.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
    
    // ==================== LIMAS / PIRAMID ====================
    window.openModalLimas = function() {
        const panjangInput = document.getElementById('panjang_limas');
        const lebarInput = document.getElementById('lebar_limas');
        const sudutInput = document.getElementById('sudut_limas');
        if (panjangInput) panjangInput.value = '';
        if (lebarInput) lebarInput.value = '';
        if (sudutInput) sudutInput.value = '30';
        modalLimas.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    
    window.closeModalLimas = function() {
        modalLimas.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
    
    // ==================== SATU KEMIRINGAN ====================
    window.openModalSatuKemiringan = function() {
        const panjangInput = document.getElementById('panjang_satu_kemiringan');
        const lebarInput = document.getElementById('lebar_satu_kemiringan');
        const sudutInput = document.getElementById('sudut_satu_kemiringan');
        if (panjangInput) panjangInput.value = '';
        if (lebarInput) lebarInput.value = '';
        if (sudutInput) sudutInput.value = '25';
        modalSatuKemiringan.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    
    window.closeModalSatuKemiringan = function() {
        modalSatuKemiringan.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
    
    // ==================== KERUCUT ====================
    window.openModalKerucut = function() {
        const diameterInput = document.getElementById('diameter_kerucut');
        const tinggiInput = document.getElementById('tinggi_kerucut');
        const sudutInput = document.getElementById('sudut_kerucut');
        if (diameterInput) diameterInput.value = '';
        if (tinggiInput) tinggiInput.value = '';
        if (sudutInput) sudutInput.value = '30';
        modalKerucut.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    
    window.closeModalKerucut = function() {
        modalKerucut.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
    
    // ==================== DOME ====================
    window.openModalDome = function() {
        const diameterInput = document.getElementById('diameter_dome');
        const tinggiInput = document.getElementById('tinggi_dome');
        if (diameterInput) diameterInput.value = '';
        if (tinggiInput) tinggiInput.value = '';
        modalDome.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    
    window.closeModalDome = function() {
        modalDome.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
    
    // ==================== EVENT LISTENERS LIMASAN ====================
    const closeModalLimasanBtn = document.getElementById('closeModalLimasanBtn');
    const cancelModalLimasanBtn = document.getElementById('cancelModalLimasanBtn');
    const modalOverlayLimasan = document.getElementById('modalOverlayLimasan');
    const submitModalLimasanBtn = document.getElementById('submitModalLimasanBtn');
    
    if (closeModalLimasanBtn) closeModalLimasanBtn.addEventListener('click', closeModalLimasan);
    if (cancelModalLimasanBtn) cancelModalLimasanBtn.addEventListener('click', closeModalLimasan);
    if (modalOverlayLimasan) modalOverlayLimasan.addEventListener('click', closeModalLimasan);
    
    if (submitModalLimasanBtn) {
        submitModalLimasanBtn.addEventListener('click', function() {
            const panjang = parseFloat(document.getElementById('panjang_limasan')?.value || 0);
            const lebar = parseFloat(document.getElementById('lebar_limasan')?.value || 0);
            const sudut = parseFloat(document.getElementById('sudut_limasan')?.value || 0);
            
            if (!panjang || panjang <= 0) {
                alert('Harap isi Lebar dengan benar!');
                return;
            }
            if (!lebar || lebar <= 0) {
                alert('Harap isi Panjang dengan benar!');
                return;
            }
            if (!sudut || sudut <= 0 || sudut >= 90) {
                alert('Harap isi Sudut Kemiringan dengan benar (0-90 derajat)!');
                return;
            }
            
            document.getElementById('hidden_panjang').value = panjang;
            document.getElementById('hidden_lebar').value = lebar;
            document.getElementById('hidden_sudut').value = sudut;
            document.getElementById('jenis_atap').value = '1';
            formAtap.submit();
            closeModalLimasan();
        });
    }
    
    // ==================== EVENT LISTENERS PELANA ====================
    const closeModalPelanaBtn = document.getElementById('closeModalPelanaBtn');
    const cancelModalPelanaBtn = document.getElementById('cancelModalPelanaBtn');
    const modalOverlayPelana = document.getElementById('modalOverlayPelana');
    const submitModalPelanaBtn = document.getElementById('submitModalPelanaBtn');
    
    if (closeModalPelanaBtn) closeModalPelanaBtn.addEventListener('click', closeModalPelana);
    if (cancelModalPelanaBtn) cancelModalPelanaBtn.addEventListener('click', closeModalPelana);
    if (modalOverlayPelana) modalOverlayPelana.addEventListener('click', closeModalPelana);
    
    if (submitModalPelanaBtn) {
        submitModalPelanaBtn.addEventListener('click', function() {
            const panjang = parseFloat(document.getElementById('panjang_pelana')?.value || 0);
            const lebar = parseFloat(document.getElementById('lebar_pelana')?.value || 0);
            const sudut = parseFloat(document.getElementById('sudut_pelana')?.value || 0);
            
            if (!panjang || panjang <= 0) {
                alert('Harap isi Panjang dengan benar!');
                return;
            }
            if (!lebar || lebar <= 0) {
                alert('Harap isi Lebar dengan benar!');
                return;
            }
            if (!sudut || sudut <= 0 || sudut >= 90) {
                alert('Harap isi Sudut Kemiringan dengan benar (0-90 derajat)!');
                return;
            }
            
            document.getElementById('hidden_panjang').value = panjang;
            document.getElementById('hidden_lebar').value = lebar;
            document.getElementById('hidden_sudut').value = sudut;
            document.getElementById('jenis_atap').value = '2';
            formAtap.submit();
            closeModalPelana();
        });
    }
    
    // ==================== EVENT LISTENERS LIMAS ====================
    const closeModalLimasBtn = document.getElementById('closeModalLimasBtn');
    const cancelModalLimasBtn = document.getElementById('cancelModalLimasBtn');
    const modalOverlayLimas = document.getElementById('modalOverlayLimas');
    const submitModalLimasBtn = document.getElementById('submitModalLimasBtn');
    
    if (closeModalLimasBtn) closeModalLimasBtn.addEventListener('click', closeModalLimas);
    if (cancelModalLimasBtn) cancelModalLimasBtn.addEventListener('click', closeModalLimas);
    if (modalOverlayLimas) modalOverlayLimas.addEventListener('click', closeModalLimas);
    
    if (submitModalLimasBtn) {
        submitModalLimasBtn.addEventListener('click', function() {
            const panjang = parseFloat(document.getElementById('panjang_limas')?.value || 0);
            const lebar = parseFloat(document.getElementById('lebar_limas')?.value || 0);
            const sudut = parseFloat(document.getElementById('sudut_limas')?.value || 0);
            
            if (!panjang || panjang <= 0) {
                alert('Harap isi Panjang dengan benar!');
                return;
            }
            if (!lebar || lebar <= 0) {
                alert('Harap isi Lebar dengan benar!');
                return;
            }
            if (!sudut || sudut <= 0 || sudut >= 90) {
                alert('Harap isi Sudut Kemiringan dengan benar (0-90 derajat)!');
                return;
            }
            
            document.getElementById('hidden_panjang').value = panjang;
            document.getElementById('hidden_lebar').value = lebar;
            document.getElementById('hidden_sudut').value = sudut;
            document.getElementById('jenis_atap').value = '3';
            formAtap.submit();
            closeModalLimas();
        });
    }
    
    // ==================== EVENT LISTENERS SATU KEMIRINGAN ====================
    const closeModalSatuKemiringanBtn = document.getElementById('closeModalSatuKemiringanBtn');
    const cancelModalSatuKemiringanBtn = document.getElementById('cancelModalSatuKemiringanBtn');
    const modalOverlaySatuKemiringan = document.getElementById('modalOverlaySatuKemiringan');
    const submitModalSatuKemiringanBtn = document.getElementById('submitModalSatuKemiringanBtn');
    
    if (closeModalSatuKemiringanBtn) closeModalSatuKemiringanBtn.addEventListener('click', closeModalSatuKemiringan);
    if (cancelModalSatuKemiringanBtn) cancelModalSatuKemiringanBtn.addEventListener('click', closeModalSatuKemiringan);
    if (modalOverlaySatuKemiringan) modalOverlaySatuKemiringan.addEventListener('click', closeModalSatuKemiringan);
    
    if (submitModalSatuKemiringanBtn) {
        submitModalSatuKemiringanBtn.addEventListener('click', function() {
            const panjang = parseFloat(document.getElementById('panjang_satu_kemiringan')?.value || 0);
            const lebar = parseFloat(document.getElementById('lebar_satu_kemiringan')?.value || 0);
            const sudut = parseFloat(document.getElementById('sudut_satu_kemiringan')?.value || 0);
            
            if (!panjang || panjang <= 0) {
                alert('Harap isi Panjang dengan benar!');
                return;
            }
            if (!lebar || lebar <= 0) {
                alert('Harap isi Lebar dengan benar!');
                return;
            }
            if (!sudut || sudut <= 0 || sudut >= 90) {
                alert('Harap isi Sudut Kemiringan dengan benar (0-90 derajat)!');
                return;
            }
            
            document.getElementById('hidden_panjang').value = panjang;
            document.getElementById('hidden_lebar').value = lebar;
            document.getElementById('hidden_sudut').value = sudut;
            document.getElementById('jenis_atap').value = '4';
            formAtap.submit();
            closeModalSatuKemiringan();
        });
    }
    
    // ==================== EVENT LISTENERS KERUCUT ====================
    const closeModalKerucutBtn = document.getElementById('closeModalKerucutBtn');
    const cancelModalKerucutBtn = document.getElementById('cancelModalKerucutBtn');
    const modalOverlayKerucut = document.getElementById('modalOverlayKerucut');
    const submitModalKerucutBtn = document.getElementById('submitModalKerucutBtn');
    
    if (closeModalKerucutBtn) closeModalKerucutBtn.addEventListener('click', closeModalKerucut);
    if (cancelModalKerucutBtn) cancelModalKerucutBtn.addEventListener('click', closeModalKerucut);
    if (modalOverlayKerucut) modalOverlayKerucut.addEventListener('click', closeModalKerucut);
    
    if (submitModalKerucutBtn) {
        submitModalKerucutBtn.addEventListener('click', function() {
            const diameter = parseFloat(document.getElementById('diameter_kerucut')?.value || 0);
            const tinggi = parseFloat(document.getElementById('tinggi_kerucut')?.value || 0);
            const sudut = parseFloat(document.getElementById('sudut_kerucut')?.value || 0);
            
            if (!diameter || diameter <= 0) {
                alert('Harap isi Diameter dengan benar!');
                return;
            }
            if (!tinggi || tinggi <= 0) {
                alert('Harap isi Tinggi dengan benar!');
                return;
            }
            if (!sudut || sudut <= 0 || sudut >= 90) {
                alert('Harap isi Sudut Kemiringan dengan benar (0-90 derajat)!');
                return;
            }
            
            document.getElementById('hidden_diameter').value = diameter;
            document.getElementById('hidden_tinggi').value = tinggi;
            document.getElementById('hidden_sudut').value = sudut;
            document.getElementById('jenis_atap').value = '5';
            formAtap.submit();
            closeModalKerucut();
        });
    }
    
    // ==================== EVENT LISTENERS DOME ====================
    const closeModalDomeBtn = document.getElementById('closeModalDomeBtn');
    const cancelModalDomeBtn = document.getElementById('cancelModalDomeBtn');
    const modalOverlayDome = document.getElementById('modalOverlayDome');
    const submitModalDomeBtn = document.getElementById('submitModalDomeBtn');
    
    if (closeModalDomeBtn) closeModalDomeBtn.addEventListener('click', closeModalDome);
    if (cancelModalDomeBtn) cancelModalDomeBtn.addEventListener('click', closeModalDome);
    if (modalOverlayDome) modalOverlayDome.addEventListener('click', closeModalDome);
    
    if (submitModalDomeBtn) {
        submitModalDomeBtn.addEventListener('click', function() {
            const diameter = parseFloat(document.getElementById('diameter_dome')?.value || 0);
            const tinggi = parseFloat(document.getElementById('tinggi_dome')?.value || 0);
            
            if (!diameter || diameter <= 0) {
                alert('Harap isi Diameter dengan benar!');
                return;
            }
            if (!tinggi || tinggi <= 0) {
                alert('Harap isi Tinggi dengan benar!');
                return;
            }
            
            document.getElementById('hidden_diameter').value = diameter;
            document.getElementById('hidden_tinggi').value = tinggi;
            document.getElementById('jenis_atap').value = '6';
            formAtap.submit();
            closeModalDome();
        });
    }
});
</script>