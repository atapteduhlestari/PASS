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
    
<div class="py-3 px-2">
    <div class="bg-white shadow rounded-lg p-6 max-w-6xl mx-auto">

        <h1 class="text-2xl font-bold mb-4">Detail Forecast Pembelian - {{ $forecastPurchase->forecast_no }}</h1>

        <div class="mb-4 text-sm text-gray-700 space-y-1">
            <p><strong>Tanggal Forecast Pembelian:</strong> {{ $forecastPurchase->forecast_date->format('d M Y') }}</p>
            <p><strong>Forecast Penjualan:</strong> {{ $forecastPurchase->forecastSales->forecast_no ?? '-' }}</p>
        </div>

        <div class="overflow-x-auto mt-4">
            <table class="min-w-full divide-y divide-gray-200 border rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Bahan Baku</th>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Satuan</th>
                        <th class="px-3 py-2 text-right text-sm font-medium text-gray-700">Qty Need</th>
                        <th class="px-3 py-2 text-left text-sm font-medium text-gray-700">Supplier</th>
                        <th class="px-3 py-2 text-right text-sm font-medium text-gray-700">Harga Satuan</th>
                        <th class="px-3 py-2 text-right text-sm font-medium text-gray-700">Qty Small</th>
                        <th class="px-3 py-2 text-right text-sm font-medium text-gray-700">Total Harga</th>
                        <th class="px-3 py-2 text-right text-sm font-medium text-gray-700">HPP</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm text-gray-800">
                    @foreach($forecastPurchase->details as $detail)
                    <tr>
                        <td class="px-3 py-2">{{ $detail->product->product_name }}</td>
                        <td class="px-3 py-2">{{ $detail->unit->unit_name }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($detail->qty_need, 2) }}</td>
                        <td class="px-3 py-2">{{ $detail->supplierDetail->supplier->supplier_name ?? '-' }}</td>
                        <td class="px-3 py-2 text-right">Rp {{ number_format($detail->unit_price, 2, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($detail->qty_small, 2) }}</td>
                        <td class="px-3 py-2 text-right">Rp {{ number_format($detail->total_price, 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right">Rp {{ number_format($detail->hpp, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50">
                        <th colspan="6" class="px-3 py-2 text-right font-semibold text-gray-700">Total</th>
                        <th class="px-3 py-2 text-right font-bold text-gray-900">Rp {{ number_format($forecastPurchase->details->sum('total_price'), 0, ',', '.') }}</th>
                        <th class="px-3 py-2 text-right font-bold text-gray-900">Rp {{ number_format($forecastPurchase->details->sum('hpp'), 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-6">
            <a href="{{ route('forecast_purchase.index') }}" class="inline-block bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400 transition">Kembali</a>
        </div>

    </div>
</div>



</x-app-layout>