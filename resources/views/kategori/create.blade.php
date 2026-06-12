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
                    {{-- Pilih Jenis Atap --}}
                    <div class="mb-6">
                        <label for="jenis_atap" class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Model Atap
                        </label>
                        <select name="jenis_atap" id="jenis_atap" 
                            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                            <option value="">-- Pilih Jenis Atap --</option>
                            <option value="1">Atap Limasan</option>
                            <option value="2">Atap Pelana</option>
                            <option value="3">Atap Limas / Piramid</option>
                            <option value="4">Atap Satu Kemiringan</option>
                            <option value="5">Atap Kerucut</option>
                            <option value="6">Atap Dome / Setengah Lingkaran</option>
                        </select>
                    </div>

                    {{-- Container untuk form dinamis --}}
                    <div id="formContainer"></div>

                    {{-- Tombol Submit --}}
                    <div class="mt-6 text-center">
                        <button type="button" id="btnHitung" 
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-200">
                            Hitung Luas Atap
                        </button>
                    </div>
                </div>
            </div>

            {{-- Hasil Perhitungan --}}
            <div id="hasilPerhitungan" class="mt-6 hidden">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">
                            Hasil Perhitungan
                        </h3>
                        <div id="hasilContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

@push('scripts')
<script>
// Definisi form untuk setiap jenis atap
const formTemplates = {
    1: `{{-- Atap Limasan --}}
    <div class="mt-6 p-4 border border-blue-200 rounded-lg bg-blue-50">
        <h3 class="text-md font-semibold text-blue-800 mb-4">Form Data Atap Limasan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Sisi Miring (m)</label>
                <input type="number" step="any" id="panjang_sisi_miring" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Luas Area (m²)</label>
                <input type="number" step="any" id="luas_area" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Starting (Rp/m²)</label>
                <input type="number" step="any" id="starting" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="50000">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nok & Jurai (m)</label>
                <input type="number" step="any" id="nok_jurai" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Flashing (m)</label>
                <input type="number" step="any" id="flashing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sudut Kemiringan (derajat)</label>
                <input type="number" step="any" id="sudut_kemiringan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="30">
            </div>
        </div>
    </div>`,
    
    2: `{{-- Atap Pelana --}}
    <div class="mt-6 p-4 border border-green-200 rounded-lg bg-green-50">
        <h3 class="text-md font-semibold text-green-800 mb-4">Form Data Atap Pelana</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Sisi Miring (m)</label>
                <input type="number" step="any" id="panjang_sisi_miring" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Luas Area (m²)</label>
                <input type="number" step="any" id="luas_area" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Starting (Rp/m²)</label>
                <input type="number" step="any" id="starting" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="50000">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nok & Jurai (m)</label>
                <input type="number" step="any" id="nok_jurai" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Flashing (m)</label>
                <input type="number" step="any" id="flashing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sudut Kemiringan (derajat)</label>
                <input type="number" step="any" id="sudut_kemiringan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="30">
            </div>
        </div>
    </div>`,
    
    3: `{{-- Atap Limas/Piramid --}}
    <div class="mt-6 p-4 border border-purple-200 rounded-lg bg-purple-50">
        <h3 class="text-md font-semibold text-purple-800 mb-4">Form Data Atap Limas / Piramid</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Sisi Miring (m)</label>
                <input type="number" step="any" id="panjang_sisi_miring" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Luas Area (m²)</label>
                <input type="number" step="any" id="luas_area" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Starting (Rp/m²)</label>
                <input type="number" step="any" id="starting" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="50000">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nok & Jurai (m)</label>
                <input type="number" step="any" id="nok_jurai" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Flashing (m)</label>
                <input type="number" step="any" id="flashing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sudut Kemiringan (derajat)</label>
                <input type="number" step="any" id="sudut_kemiringan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="30">
            </div>
        </div>
    </div>`,
    
    4: `{{-- Atap Satu Kemiringan --}}
    <div class="mt-6 p-4 border border-yellow-200 rounded-lg bg-yellow-50">
        <h3 class="text-md font-semibold text-yellow-800 mb-4">Form Data Atap Satu Kemiringan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Sisi Miring (m)</label>
                <input type="number" step="any" id="panjang_sisi_miring" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Luas Area (m²)</label>
                <input type="number" step="any" id="luas_area" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Starting (Rp/m²)</label>
                <input type="number" step="any" id="starting" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="50000">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Flashing (m)</label>
                <input type="number" step="any" id="flashing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sudut Kemiringan (derajat)</label>
                <input type="number" step="any" id="sudut_kemiringan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="30">
            </div>
        </div>
    </div>`,
    
    5: `{{-- Atap Kerucut --}}
    <div class="mt-6 p-4 border border-red-200 rounded-lg bg-red-50">
        <h3 class="text-md font-semibold text-red-800 mb-4">Form Data Atap Kerucut</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panjang Sisi Miring (m)</label>
                <input type="number" step="any" id="panjang_sisi_miring" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Luas Area (m²)</label>
                <input type="number" step="any" id="luas_area" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Starting (Rp/m²)</label>
                <input type="number" step="any" id="starting" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="50000">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nok & Jurai (m)</label>
                <input type="number" step="any" id="nok_jurai" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Flashing (m)</label>
                <input type="number" step="any" id="flashing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sudut Kemiringan (derajat)</label>
                <input type="number" step="any" id="sudut_kemiringan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="30">
            </div>
        </div>
    </div>`,
    
    6: `{{-- Atap Dome --}}
    <div class="mt-6 p-4 border border-pink-200 rounded-lg bg-pink-50">
        <h3 class="text-md font-semibold text-pink-800 mb-4">Form Data Atap Dome / Setengah Lingkaran</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Luas Area (m²)</label>
                <input type="number" step="any" id="luas_area" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Starting (Rp/m²)</label>
                <input type="number" step="any" id="starting" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="50000">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Flashing (m)</label>
                <input type="number" step="any" id="flashing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sudut Kemiringan (derajat)</label>
                <input type="number" step="any" id="sudut_kemiringan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="30">
            </div>
        </div>
    </div>`
};

// Event listener untuk dropdown
document.getElementById('jenis_atap').addEventListener('change', function() {
    const selectedValue = this.value;
    const formContainer = document.getElementById('formContainer');
    
    if (selectedValue && formTemplates[selectedValue]) {
        formContainer.innerHTML = formTemplates[selectedValue];
    } else {
        formContainer.innerHTML = '';
    }
});

// Fungsi perhitungan
function hitungLuasAtap() {
    const jenisAtap = document.getElementById('jenis_atap').value;
    
    if (!jenisAtap) {
        alert('Silakan pilih jenis atap terlebih dahulu!');
        return;
    }
    
    // Ambil nilai dari form
    const panjangSisiMiring = parseFloat(document.getElementById('panjang_sisi_miring')?.value) || 0;
    const luasArea = parseFloat(document.getElementById('luas_area')?.value) || 0;
    const starting = parseFloat(document.getElementById('starting')?.value) || 0;
    const nokJurai = parseFloat(document.getElementById('nok_jurai')?.value) || 0;
    const flashing = parseFloat(document.getElementById('flashing')?.value) || 0;
    const sudut = parseFloat(document.getElementById('sudut_kemiringan')?.value) || 0;
    
    let hasil = {};
    
    // Logika perhitungan berdasarkan jenis atap
    switch(parseInt(jenisAtap)) {
        case 1: // Limasan
            const luasLimasan = 2 * (panjangSisiMiring * luasArea);
            hasil = {
                jenis: 'Atap Limasan',
                luasAtap: luasLimasan,
                volume: luasLimasan * 0.1,
                flashing: flashing * panjangSisiMiring,
                nokJurai: nokJurai * luasArea,
                biayaStarting: starting * luasLimasan,
                detail: { panjangSisiMiring, luasArea, sudut }
            };
            break;
            
        case 2: // Pelana
            const luasPelana = panjangSisiMiring * luasArea;
            hasil = {
                jenis: 'Atap Pelana',
                luasAtap: luasPelana,
                volume: luasPelana * 0.08,
                flashing: flashing * panjangSisiMiring,
                nokJurai: nokJurai * luasArea,
                biayaStarting: starting * luasPelana,
                detail: { panjangSisiMiring, luasArea, sudut }
            };
            break;
            
        case 3: // Limas/Piramid
            const sisiAlas = Math.sqrt(luasArea);
            const luasLimas = 4 * (0.5 * sisiAlas * panjangSisiMiring);
            hasil = {
                jenis: 'Atap Limas / Piramid',
                luasAtap: luasLimas,
                volume: luasLimas * 0.12,
                flashing: flashing * panjangSisiMiring,
                nokJurai: nokJurai * sisiAlas,
                biayaStarting: starting * luasLimas,
                detail: { panjangSisiMiring, luasArea, sudut, sisiAlas }
            };
            break;
            
        case 4: // Satu Kemiringan
            const rad = sudut * Math.PI / 180;
            const luasSatuKemiringan = luasArea / Math.cos(rad);
            hasil = {
                jenis: 'Atap Satu Kemiringan',
                luasAtap: luasSatuKemiringan,
                volume: luasSatuKemiringan * 0.06,
                flashing: flashing * panjangSisiMiring,
                biayaStarting: starting * luasSatuKemiringan,
                detail: { panjangSisiMiring, luasArea, sudut }
            };
            break;
            
        case 5: // Kerucut
            const jariJari = Math.sqrt(luasArea / Math.PI);
            const luasKerucut = Math.PI * jariJari * panjangSisiMiring;
            hasil = {
                jenis: 'Atap Kerucut',
                luasAtap: luasKerucut,
                volume: (1/3) * Math.PI * Math.pow(jariJari, 2) * panjangSisiMiring,
                flashing: flashing * (2 * Math.PI * jariJari),
                nokJurai: nokJurai * jariJari,
                biayaStarting: starting * luasKerucut,
                detail: { panjangSisiMiring, luasArea, sudut, jariJari }
            };
            break;
            
        case 6: // Dome
            const r = Math.sqrt(luasArea / Math.PI);
            const luasDome = 2 * Math.PI * Math.pow(r, 2);
            hasil = {
                jenis: 'Atap Dome / Setengah Lingkaran',
                luasAtap: luasDome,
                volume: (2/3) * Math.PI * Math.pow(r, 3),
                flashing: flashing * (2 * Math.PI * r),
                biayaStarting: starting * luasDome,
                detail: { luasArea, sudut, jariJari: r }
            };
            break;
    }
    
    // Tampilkan hasil
    tampilkanHasil(hasil);
}

function tampilkanHasil(hasil) {
    const hasilDiv = document.getElementById('hasilPerhitungan');
    const hasilContent = document.getElementById('hasilContent');
    
    let detailHtml = '';
    for (const [key, value] of Object.entries(hasil.detail)) {
        detailHtml += `
            <div class="flex justify-between py-1">
                <span class="text-gray-600 capitalize">${key.replace(/([A-Z])/g, ' $1')}:</span>
                <span class="font-semibold">${value.toFixed(2)}</span>
            </div>
        `;
    }
    
    hasilContent.innerHTML = `
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-4">
            <p class="font-semibold text-blue-800">Jenis Atap: ${hasil.jenis}</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-gray-700 mb-2">Luas & Volume</h4>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span>Luas Atap:</span>
                        <span class="font-bold text-green-600">${hasil.luasAtap.toFixed(2)} m²</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Volume Atap:</span>
                        <span class="font-bold text-blue-600">${hasil.volume.toFixed(2)} m³</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-gray-700 mb-2">Material & Biaya</h4>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span>Kebutuhan Flashing:</span>
                        <span>${hasil.flashing.toFixed(2)} m</span>
                    </div>
                    ${hasil.nokJurai ? `
                    <div class="flex justify-between">
                        <span>Kebutuhan Nok & Jurai:</span>
                        <span>${hasil.nokJurai.toFixed(2)} m</span>
                    </div>
                    ` : ''}
                    <div class="flex justify-between">
                        <span>Biaya Starting:</span>
                        <span class="font-bold text-purple-600">Rp ${hasil.biayaStarting.toLocaleString('id-ID')}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-gray-50 p-4 rounded-lg">
            <h4 class="font-semibold text-gray-700 mb-2">Detail Perhitungan</h4>
            ${detailHtml}
        </div>
    `;
    
    hasilDiv.classList.remove('hidden');
}

// Event listener untuk tombol hitung
document.getElementById('btnHitung').addEventListener('click', hitungLuasAtap);
</script>
@endpush