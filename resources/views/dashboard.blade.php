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


    @php
        $hour = \Carbon\Carbon::now()->format('H');
        $greeting = 'Selamat datang';

        if ($hour >= 5 && $hour < 12) {
            $greeting = 'Selamat pagi';
        } elseif ($hour >= 12 && $hour < 15) {
            $greeting = 'Selamat siang';
        } elseif ($hour >= 15 && $hour < 18) {
            $greeting = 'Selamat sore';
        } else {
            $greeting = 'Selamat malam';
        }

        $userName = Auth::user()->name ?? 'User';
    @endphp

    <div class="py-15">
        <div class="bg-white shadow rounded-lg p-6 max-w-6xl mx-auto">
            {{-- Pesan Login --}}
            <div class="mb-6 text-gray-900 text-lg">
                {{ $greeting }}, {{ $userName }} 👋
            </div>

            {{-- Info Card --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-gray-50 shadow rounded-lg p-4">
                    <div class="text-sm text-gray-500">Total Penjualan</div>
                    <div class="text-xl font-bold text-gray-800 mt-1">Rp 120.000.000</div>
                </div>
                <div class="bg-gray-50 shadow rounded-lg p-4">
                    <div class="text-sm text-gray-500">Produk Terjual</div>
                    <div class="text-xl font-bold text-gray-800 mt-1">3.500</div>
                </div>
                <div class="bg-gray-50 shadow rounded-lg p-4">
                    <div class="text-sm text-gray-500">Transaksi</div>
                    <div class="text-xl font-bold text-gray-800 mt-1">980</div>
                </div>
            </div>

            {{-- Grafik Penjualan --}}
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-md font-semibold text-gray-800">Grafik Penjualan</h2>
                    <select id="timeFilter" class="border border-gray-300 rounded px-2 py-1 text-xs">
                        <option value="30hari">30 Hari Terakhir</option>
                        <option value="bulanan">Bulanan</option>
                        <option value="tahunan">Tahunan</option>
                    </select>
                </div>
                <canvas id="salesChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['01', '05', '10', '15', '20', '25', '30'],
                datasets: [{
                    label: '',
                    data: [12000000, 18000000, 15000000, 20000000, 17000000, 21000000, 23000000],
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: false,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        document.getElementById('timeFilter').addEventListener('change', function () {
            const value = this.value;
            if (value === 'bulanan') {
                salesChart.data.labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
                salesChart.data.datasets[0].data = [50000000, 60000000, 55000000, 65000000, 70000000, 75000000];
            } else if (value === 'tahunan') {
                salesChart.data.labels = ['2020', '2021', '2022', '2023', '2024'];
                salesChart.data.datasets[0].data = [300000000, 350000000, 400000000, 450000000, 500000000];
            } else {
                salesChart.data.labels = ['01', '05', '10', '15', '20', '25', '30'];
                salesChart.data.datasets[0].data = [12000000, 18000000, 15000000, 20000000, 17000000, 21000000, 23000000];
            }
            salesChart.update();
        });
    </script>


</x-app-layout>