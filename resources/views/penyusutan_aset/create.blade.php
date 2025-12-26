<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Forecast Pembelian') }}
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

    <div class="py-2 px-3">
        <div class="bg-white shadow rounded-lg p-6 max-w-6xl mx-auto">
    
            <h2 class="text-2xl font-semibold mb-6">Tambah Penyusutan Aset</h2>
    
            <form action="{{ route('penyusutan-aset.store') }}" method="POST" class="space-y-6">
                @csrf
    
                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
    
                <div>
                    <label for="forecast_id" class="block text-sm font-medium text-gray-700 mb-1">Forecast Penjualan</label>
                    <select name="forecast_id" id="forecast_id" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Forecast --</option>
                        @foreach($forecasts as $fc)
                            <option value="{{ $fc->forecast_id }}">
                                {{ $fc->forecast_no }} - {{ \Carbon\Carbon::parse($fc->forecast_date)->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
    
                <h3 class="text-lg font-semibold">Detail Aset</h3>
    
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto border border-gray-300 text-sm" id="detailTable">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-3 py-2 text-left">Nama Aset</th>
                                <th class="border px-3 py-2 text-left">Harga</th>
                                <th class="border px-3 py-2 text-left">Umur (bulan)</th>
                                <th class="border px-3 py-2 text-left">Penyusutan/Bulan</th>
                                <th class="border px-3 py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border px-2 py-1">
                                    <input type="text" name="names[]" required
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </td>
                                <td class="border px-2 py-1">
                                    <input type="number" step="0.01" name="amounts[]" required
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </td>
                                <td class="border px-2 py-1">
                                    <input type="number" name="umur_bulans[]" required
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </td>
                                <td class="border px-2 py-1">
                                    <input type="number" step="0.01" name="penyusutan_perbulans[]" required
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                </td>
                                <td class="border px-2 py-1 text-center">
                                    <button type="button" class="removeRow text-red-500 hover:text-red-700 font-bold">X</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
    
                <button type="button" id="addRow"
                    class="text-sm bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    + Tambah Baris
                </button>
    
                <div class="flex gap-2">
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded">
                        Simpan
                    </button>
                    <a href="{{ route('penyusutan-aset.index') }}"
                        class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.getElementById('addRow').addEventListener('click', function () {
            const tbody = document.querySelector('#detailTable tbody');
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="border px-2 py-1">
                    <input type="text" name="names[]" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </td>
                <td class="border px-2 py-1">
                    <input type="number" step="0.01" name="amounts[]" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </td>
                <td class="border px-2 py-1">
                    <input type="number" name="umur_bulans[]" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </td>
                <td class="border px-2 py-1">
                    <input type="number" step="0.01" name="penyusutan_perbulans[]" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </td>
                <td class="border px-2 py-1 text-center">
                    <button type="button" class="removeRow text-red-500 hover:text-red-700 font-bold">X</button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('removeRow')) {
                e.target.closest('tr').remove();
            }
        });
    </script>
    
</x-app-layout>