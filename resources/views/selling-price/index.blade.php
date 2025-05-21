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

<div class="py-12">
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="px-4">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Daftar Perhitungan Harga Jual</h1>
                    <a href="{{ route('selling-price.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mt-4">+ Hitung Baru</a>
                </div>


                <table class="w-full table-auto border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-left text-sm">
                            <th class="px-4 py-2">#</th>
                            <th class="px-4 py-2">Nama Produk</th>
                            <th class="px-4 py-2">HPP</th>
                            <th class="px-4 py-2">Harga Jual Akhir</th>
                            <th class="px-4 py-2">Margin</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @php
                            $dataDummy = [
                                ['nama' => 'Roti Abon Sapi', 'hpp' => 8000, 'jual' => 12000, 'margin' => 4000],
                                ['nama' => 'Kue Brownies', 'hpp' => 10000, 'jual' => 15000, 'margin' => 5000],
                                ['nama' => 'Donat Coklat', 'hpp' => 6000, 'jual' => 9500, 'margin' => 3500],
                            ];
                        @endphp

                        @foreach($dataDummy as $i => $item)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $i + 1 }}</td>
                                <td class="px-4 py-2">{{ $item['nama'] }}</td>
                                <td class="px-4 py-2">Rp {{ number_format($item['hpp'], 0, ',', '.') }}</td>
                                <td class="px-4 py-2">Rp {{ number_format($item['jual'], 0, ',', '.') }}</td>
                                <td class="px-4 py-2">Rp {{ number_format($item['margin'], 0, ',', '.') }}</td>
                                <td class="px-4 py-2">
                                    <a href="#" class="inline-block px-2 py-1 bg-blue-500 text-white rounded text-xs hover:bg-blue-600">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</x-app-layout>