<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Forecast Penjualan') }}
            </h2>

            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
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
            <h2 class="text-2xl font-semibold mb-6">Detail Forecast Penjualan</h2>

            <div class="mb-4">
                <strong>Nomor Forecast:</strong> {{ $forecast->forecast_no }}
            </div>

            <div class="mb-4">
                <strong>Tanggal Forecast:</strong> {{ $forecast->forecast_date->format('d-m-Y') }}
            </div>

            <div class="mb-4">
                <strong>Periode Jual:</strong> 
                {{ $forecast->period_start->format('d-m-Y') }} s/d {{ $forecast->period_end->format('d-m-Y') }}
            </div>

            <div class="mb-4">
                <strong>Dibuat oleh:</strong> {{ optional($forecast->creator)->name ?? '-' }}
            </div>

            <hr class="my-6" />

            <h3 class="text-xl font-semibold mb-4">Detail Produk</h3>

            <table class="w-full border border-gray-300 rounded">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left">Produk</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Unit</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Qty</th>
                        {{-- <th class="border border-gray-300 px-4 py-2 text-right">Konversi</th> --}}
                        {{-- <th class="border border-gray-300 px-4 py-2 text-right">Qty Kecil</th> --}}
                        <th class="border border-gray-300 px-4 py-2 text-right">Harga</th>
                        {{-- <th class="border border-gray-300 px-4 py-2 text-right">Subtotal</th> --}}
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalQty = 0;
                        $totalPrice = 0;
                    @endphp
            
                    @foreach ($forecast->details as $detail)
                        @php
                            $subtotal = $detail->qty * $detail->unit_price;
                            $totalQty += $detail->qty;
                            $totalPrice += $subtotal;
                        @endphp
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">{{ $detail->menu->menu_name ?? '-' }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $detail->unit->unit_name ?? '-' }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($detail->qty, 0) }}</td>
                            {{-- <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($detail->convertion_value, 0) }}</td> --}}
                            {{-- <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($detail->qty_small, 0) }}</td> --}}
                            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                            {{-- <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($subtotal, 2) }}</td> --}}
                        </tr>
                    @endforeach
            
                    <tr class="font-semibold bg-gray-100">
                        <td colspan="2" class="border border-gray-300 px-4 py-2 text-right">Total</td>
                        <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($totalQty, 0) }}</td>
                        {{-- Kosongkan kolom konversi dan qty kecil --}}
                        {{-- <td class="border border-gray-300 px-4 py-2"></td> --}}
                        {{-- <td class="border border-gray-300 px-4 py-2"></td> --}}
                        <td class="border border-gray-300 px-4 py-2"></td>
                    </tr>
                </tbody>
            </table>
            <div class="mt-6 flex gap-4">
                <form action="{{ route('forecast-penjualan.update-prices', $forecast->forecast_id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
                            onclick="return confirm('Update semua harga berdasarkan harga jual terbaru?')">
                        <i class="fas fa-sync-alt mr-2"></i> Perbarui Harga
                    </button>
                </form>
                <a href="{{ route('forecast-penjualan.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    Kembali
                </a>
            </div>            
        </div>
    </div>
</x-app-layout>
