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
    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Hitung HPP Produk</h1>
    
            <form action="{{ route('hpp-produk.create') }}" method="GET" class="mb-6">
                <div>
                    <label for="forecast_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Forecast Penjualan</label>
                    <select name="forecast_id" id="forecast_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" onchange="this.form.submit()" required>
                        <option value="">-- Pilih Forecast --</option>
                        @foreach($forecasts as $forecast)
                            <option value="{{ $forecast->forecast_id }}" {{ request('forecast_id') == $forecast->forecast_id ? 'selected' : '' }}>
                                {{ $forecast->forecast_no }} - {{ \Carbon\Carbon::parse($forecast->forecast_date)->format('d M Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
    
            @if($selectedForecast)
                <form action="{{ route('hpp-produk.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="forecast_id" value="{{ $selectedForecast->forecast_id }}">
    
                    <div class="p-4 bg-blue-50 border border-blue-300 text-blue-700 rounded-md">
                        <p>
                            <strong>Forecast:</strong> {{ $selectedForecast->forecast_no }} |
                            <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($selectedForecast->forecast_date)->format('d M Y') }}
                        </p>
                    </div>
    
                    @foreach($produk as $menu)
                        <div class="border border-gray-200 rounded-lg p-4 shadow-sm">
                            <h2 class="text-lg font-semibold text-gray-800 mb-2">{{ $menu->menu_name }}</h2>
                            <p><strong>HPP Bahan:</strong> Rp {{ number_format($menu->total_bahan, 0, ',', '.') }}</p>
                            <p><strong>Total hpp biaya:</strong> Rp {{ number_format($menu->total_biaya, 0, ',', '.') }}</p>
                            <p><strong>HPP Final:</strong> <span class="text-green-600 font-semibold">Rp {{ number_format($menu->hpp_final, 0, ',', '.') }}</span></p>
    
                            <h3 class="mt-4 font-medium text-gray-700">Bahan Baku:</h3>
                            <div class="overflow-x-auto mt-2">
                                <table class="min-w-full divide-y divide-gray-200 text-sm">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Bahan</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Qty Kecil</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Satuan</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">HPP (Forecast)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($menu->resep as $bahan)
                                            <tr>
                                                <td class="px-4 py-2 text-gray-700">{{ $bahan->product_name }}</td>
                                                <td class="px-4 py-2 text-gray-700">{{ $bahan->qty_kecil }}</td>
                                                <td class="px-4 py-2 text-gray-700">{{ $bahan->satuan }}</td>
                                                <td class="px-4 py-2 text-gray-700">Rp {{ number_format($bahan->hpp_price, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
    
                    <div class="flex space-x-2">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md transition duration-300">
                            Simpan Perhitungan HPP
                        </button>
                        <a href="{{ route('hpp-produk.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md transition duration-300">
                            Kembali
                        </a>
                    </div>
                </form>
            @endif
        </div>
    </div>
    








</x-app-layout>