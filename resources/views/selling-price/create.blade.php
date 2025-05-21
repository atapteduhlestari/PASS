<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            
            <div class="flex items-center"> 
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </x-slot>


<div class="py-8 px-4">
    <div class="bg-white shadow rounded-lg p-6 w-full">
        <h1 class="text-2xl font-bold mb-6 text-center">Selling Price Calculator</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Kolom Hasil dan Chart -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-4 text-blue-800">Hasil Perhitungan</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Harga Jual Akhir:</span>
                            <span id="harga_jual" class="text-3xl font-bold text-blue-600">Rp 0</span>
                        </div>
                        <hr class="my-2 border-blue-100">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-500 text-sm">Margin Keuntungan:</p>
                                <p id="hasil_margin" class="font-medium">Rp 0</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Harga Setelah Margin:</p>
                                <p id="harga_setelah_margin" class="font-medium">Rp 0</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">Harga Setelah Diskon:</p>
                                <p id="harga_diskon" class="font-medium">Rp 0</p>
                            </div>
                            <div>
                                <p class="text-gray-500 text-sm">PPN:</p>
                                <p id="nilai_pajak" class="font-medium">Rp 0</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Donut Chart -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">Komposisi Harga</h2>
                    <div class="flex flex-col items-center">
                        <div class="w-full max-w-xs">
                            <canvas id="profitChart"></canvas>
                        </div>
                        <div class="mt-4 flex justify-center space-x-4" id="chartLegend"></div>
                    </div>
                </div>
            </div>

            <!-- Kolom Input -->
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" class="w-full border rounded px-3 py-2" value="Roti Abon Sapi" readonly>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total HPP Produk</label>
                    <input type="text" id="total_hpp" class="w-full border rounded px-3 py-2 bg-gray-100" value="8000" readonly>
                </div>
                
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Margin (%)</label>
                        <input type="number" id="margin_percent" class="w-full border rounded px-3 py-2" placeholder="percent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Atau Harga Target</label>
                        <input type="number" id="target_price" class="w-full border rounded px-3 py-2" placeholder="Nominal Target">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Diskon (%)</label>
                        <input type="number" id="diskon" class="w-full border rounded px-3 py-2" placeholder="0%">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pajak (%)</label>
                        <input type="number" id="pajak" class="w-full border rounded px-3 py-2" placeholder="Tax percent">
                    </div>
                </div>
            </div>
        </div>
        <div class="flex justify-end mt-8 space-x-4">
            <a href="{{ route('selling-price.index') }}" class="bg-gray-200 text-gray-700 px-5 py-2 rounded hover:bg-gray-300 transition">
                Kembali
            </a>
            <button class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                 Simpan
            </button>
        </div>
    </div>
</div>

<!-- Sertakan Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Format Rupiah
    function formatRupiah(angka) {
        return 'Rp ' + parseInt(angka || 0).toLocaleString('id-ID');
    }

    // Inisialisasi chart
    let profitChart;
    const ctx = document.getElementById('profitChart').getContext('2d');
    
    function initChart(hpp, profit) {
        if (profitChart) {
            profitChart.destroy();
        }
        
        const total = hpp + profit;
        const hppPercent = Math.round((hpp / total) * 100);
        const profitPercent = Math.round((profit / total) * 100);
        
        profitChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['HPP', 'Keuntungan'],
                datasets: [{
                    data: [hpp, profit],
                    backgroundColor: [
                        '#3b82f6', // Biru untuk HPP
                        '#10b981'  // Hijau untuk Keuntungan
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '70%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const percentage = context.dataset.data[context.dataIndex] === hpp ? hppPercent : profitPercent;
                                return `${label}: ${formatRupiah(value)} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        // Update legend manual
        const legendHtml = `
            <div class="flex items-center">
                <div class="w-3 h-3 rounded-full bg-blue-500 mr-2"></div>
                <span class="text-sm">HPP: ${hppPercent}%</span>
            </div>
            <div class="flex items-center">
                <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                <span class="text-sm">Keuntungan: ${profitPercent}%</span>
            </div>
        `;
        document.getElementById('chartLegend').innerHTML = legendHtml;
    }

    // Kalkulasi
    function calculate() {
        const totalHpp = parseFloat(document.getElementById('total_hpp').value || 0);
        const marginPercent = parseFloat(document.getElementById('margin_percent').value || 0);
        const targetPrice = parseFloat(document.getElementById('target_price').value || 0);
        const diskon = parseFloat(document.getElementById('diskon').value || 0);
        const pajak = parseFloat(document.getElementById('pajak').value || 0);

        let hargaSetelahMargin = 0;
        let marginValue = 0;

        if (targetPrice > 0) {
            marginValue = targetPrice - totalHpp;
            hargaSetelahMargin = targetPrice;
        } else {
            marginValue = (marginPercent / 100) * totalHpp;
            hargaSetelahMargin = totalHpp + marginValue;
        }

        const diskonValue = (diskon / 100) * hargaSetelahMargin;
        const hargaDiskon = hargaSetelahMargin - diskonValue;
        const nilaiPajak = (pajak / 100) * hargaDiskon;
        const hargaAkhir = hargaDiskon + nilaiPajak;

        // Update hasil teks
        document.getElementById('hasil_margin').textContent = formatRupiah(marginValue);
        document.getElementById('harga_setelah_margin').textContent = formatRupiah(hargaSetelahMargin);
        document.getElementById('harga_diskon').textContent = formatRupiah(hargaDiskon);
        document.getElementById('nilai_pajak').textContent = formatRupiah(nilaiPajak);
        document.getElementById('harga_jual').textContent = formatRupiah(hargaAkhir);

        // Update chart (hanya bandingkan HPP vs Keuntungan sebelum pajak dan diskon)
        initChart(totalHpp, marginValue);
    }

    // Event listeners
    document.querySelectorAll('#margin_percent, #target_price, #diskon, #pajak').forEach(input => {
        input.addEventListener('input', () => {
            if (input.id === 'margin_percent') document.getElementById('target_price').value = '';
            if (input.id === 'target_price') document.getElementById('margin_percent').value = '';
            calculate();
        });
    });

    // Inisialisasi pertama kali
    document.addEventListener('DOMContentLoaded', () => {
        initChart(8000, 0); // Nilai default sesuai HPP awal
        calculate();
    });
</script>



</x-app-layout>