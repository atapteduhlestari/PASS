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

    <div class="py-6 px-4">
        <h1 class="text-2xl font-bold mb-4">Detail Harga Jual Produk</h1>
    
        <div class="mb-4 bg-gray-100 p-4 rounded">
            <p><strong>Forecast No:</strong> {{ $sellingPrice->forecast->forecast_no }}</p>
            <p><strong>Tanggal Forecast:</strong> {{ \Carbon\Carbon::parse($sellingPrice->forecast->forecast_date)->format('d M Y') }}</p>
        </div>
    
        <div class="bg-white rounded shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Produk: {{ $detail->menu->menu_name ?? '-' }}</h2>
    
            <table class="table-auto w-full border">
                <tbody>
                    <tr><td class="font-medium px-4 py-2">HPP Final</td><td class="px-4 py-2">Rp {{ number_format($detail->hpp_final, 0, ',', '.') }}</td></tr>
                    <tr><td class="font-medium px-4 py-2">Margin (%)</td><td class="px-4 py-2">{{ $detail->margin_percent }}%</td></tr>
                    <tr><td class="font-medium px-4 py-2">Margin (Rp)</td><td class="px-4 py-2">Rp {{ number_format($detail->margin_value, 0, ',', '.') }}</td></tr>
                    <tr><td class="font-medium px-4 py-2">Target Price</td><td class="px-4 py-2">Rp {{ number_format($detail->target_price, 0, ',', '.') }}</td></tr>
                    <tr><td class="font-medium px-4 py-2">Harga + Margin</td><td class="px-4 py-2">Rp {{ number_format($detail->harga_setelah_margin, 0, ',', '.') }}</td></tr>
                    <tr><td class="font-medium px-4 py-2">Diskon (%)</td><td class="px-4 py-2">{{ $detail->diskon_percent }}%</td></tr>
                    <tr><td class="font-medium px-4 py-2">Diskon (Rp)</td><td class="px-4 py-2">Rp {{ number_format($detail->nilai_diskon, 0, ',', '.') }}</td></tr>
                    <tr><td class="font-medium px-4 py-2">Pajak (%)</td><td class="px-4 py-2">{{ $detail->pajak_percent }}%</td></tr>
                    <tr><td class="font-medium px-4 py-2">Pajak (Rp)</td><td class="px-4 py-2">Rp {{ number_format($detail->nilai_pajak, 0, ',', '.') }}</td></tr>
                    <tr class="bg-gray-100 font-semibold">
                        <td class="px-4 py-2">Harga Jual Final</td>
                        <td class="px-4 py-2 text-green-700">Rp {{ number_format($detail->harga_jual_final, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    
        <div class="mt-6">
            <a href="{{ route('selling-price.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Kembali</a>
        </div>
    </div>



</x-app-layout>