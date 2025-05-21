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
    
    <div class="py-12 px-4">
        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-2xl font-bold mb-6">Detail Forecast Pembelian</h1>


            <div class="mb-6">
                <p><strong>Nomor Forecast:</strong> FOP-24/04/2025-01</p>
                <p><strong>Nama Forecast:</strong> Forecast Pembelian Bulan April</p>
                <p><strong>Tanggal Pembuatan:</strong> 24/04/2025</p>
                <p><strong>Total Rencana Jual Produk:</strong> 5000</p>
            </div>


            <div class="overflow-x-auto">
                <table class="min-w-full table-auto mb-6">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">Nama Bahan Baku</th>
                                <th class="px-4 py-2 text-left">Jumlah Dibutuhkan</th>
                                <th class="px-4 py-2 text-left">Satuan</th>
                                <th class="px-4 py-2 text-left">Harga Satuan</th>
                                <th class="px-4 py-2 text-left">Qty Beli</th>
                                <th class="px-4 py-2 text-left">Satuan Beli</th>
                                <th class="px-4 py-2 text-left">Total Harga</th>
                            </tr>
                        </thead>
                    <tbody>

                        <tr>
                            <td class="px-4 py-2">Tepung Terigu</td>
                            <td class="px-4 py-2">1000</td>
                            <td class="px-4 py-2">gram</td>
                            <td class="px-4 py-2">Rp 10.000</td>
                            <td class="px-4 py-2">2</td>
                            <td class="px-4 py-2">kg</td>
                            <td class="px-4 py-2">Rp 20.000</td> 
                        </tr>

                        <tr>
                            <td class="px-4 py-2">Gula Pasir</td>
                            <td class="px-4 py-2">500</td>
                            <td class="px-4 py-2">gram</td>
                            <td class="px-4 py-2">Rp 12.000</td>
                            <td class="px-4 py-2">1</td>
                            <td class="px-4 py-2">kg</td>
                            <td class="px-4 py-2">Rp 12.000</td> 
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Ragi</td>
                            <td class="px-4 py-2">2900</td>
                            <td class="px-4 py-2">gram</td>
                            <td class="px-4 py-2">Rp 4.000</td>
                            <td class="px-4 py-2">2,9</td>
                            <td class="px-4 py-2">kg</td>
                            <td class="px-4 py-2">Rp 11.600</td> 
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Susu bubuk</td>
                            <td class="px-4 py-2">4900</td>
                            <td class="px-4 py-2">gram</td>
                            <td class="px-4 py-2">Rp 35.000</td>
                            <td class="px-4 py-2">4,9</td>
                            <td class="px-4 py-2">kg</td>
                            <td class="px-4 py-2">Rp 171.500</td> 
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Telur Ayam</td>
                            <td class="px-4 py-2">25.200</td>
                            <td class="px-4 py-2">gram</td>
                            <td class="px-4 py-2">Rp 21.000</td>
                            <td class="px-4 py-2">25,2</td>
                            <td class="px-4 py-2">kg</td>
                            <td class="px-4 py-2">Rp 529.200</td> 
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Air</td>
                            <td class="px-4 py-2">46.200</td>
                            <td class="px-4 py-2">ml</td>
                            <td class="px-4 py-2">Rp 15.000</td>
                            <td class="px-4 py-2">46,5</td>
                            <td class="px-4 py-2">liter</td>
                            <td class="px-4 py-2">Rp 697.500</td> 
                        </tr>
                        <tr>
                            <td class="px-4 py-2">Garam</td>
                            <td class="px-4 py-2">1.750</td>
                            <td class="px-4 py-2">gram</td>
                            <td class="px-4 py-2">Rp 7.000</td>
                            <td class="px-4 py-2">1,8</td>
                            <td class="px-4 py-2">kg</td>
                            <td class="px-4 py-2">Rp 12.250</td> 
                        </tr>
                    </tbody>
                    <tfoot class="bg-gray-100 font-semibold">
                        <tr>
                            <td colspan="6" class="px-4 py-2 text-center">Total Harga Seluruh Bahan</td>
                            <td class="px-2 py-2">Rp 1.454.050</td>
                        </tr>
                    </tfoot>
                </table>
            </div>


            <div class="mt-2 flex justify-end">
                <a href="{{ route('forecast-pembelian.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                    Kembali
                </a>
            </div>
        </div>
    </div>


</x-app-layout>