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

<div class="container mx-auto py-12">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Detail Forecast Penjualan</h2>

    @if (session('error'))
        <div class="text-red-500 mb-4">{{ session('error') }}</div>
    @endif

    <div class="bg-white shadow-lg rounded-lg p-6">
        <div class="space-y-6">
            
            <div>
                <h4 class="text-lg font-semibold text-gray-700">Nomor Forecast</h4>
                <p class="text-gray-600">{{ $forecast->forecast_no }}</p>
            </div>

            
            <div>
                <h4 class="text-lg font-semibold text-gray-700">Tanggal Forecast</h4>
                <p class="text-gray-600">{{ \Carbon\Carbon::parse($forecast->forecast_date)->format('d M Y') }}</p>
            </div>

            
            <div>
                <h4 class="text-lg font-semibold text-gray-700">Periode</h4>
                <p class="text-gray-600">{{ \Carbon\Carbon::parse($forecast->period_start)->format('d M Y') }} - {{ \Carbon\Carbon::parse($forecast->period_end)->format('d M Y') }}</p>
            </div>

            
            <div>
                <h4 class="text-lg font-semibold text-gray-700">Dibuat oleh</h4>
                <p class="text-gray-600">{{ $forecast->create_user }} pada {{ \Carbon\Carbon::parse($forecast->create_date)->format('d M Y H:i') }}</p>
            </div>

            
            @if($forecast->update_user)
                <div>
                    <h4 class="text-lg font-semibold text-gray-700">Diperbarui oleh</h4>
                    <p class="text-gray-600">{{ $forecast->update_user }} pada {{ \Carbon\Carbon::parse($forecast->update_date)->format('d M Y H:i') }}</p>
                </div>
            @else
                <div>
                    <h4 class="text-lg font-semibold text-gray-700">Belum ada pembaruan</h4>
                </div>
            @endif

            <hr class="border-t border-gray-300 my-6">

           
            <div>
                <h4 class="text-lg font-semibold text-gray-700">Produk dan Target Penjualan</h4>
                <div class="space-y-4">
                    @foreach ($forecast->details as $detail)
                        @php
                            // Dummy harga - bisa disesuaikan dengan logika Anda
                            $harga = $loop->iteration % 2 == 0 ? 'Rp. 0' : 'Rp. 0';
                        @endphp
                        
                        <div class="flex justify-between items-center bg-gray-50 p-4 rounded-lg shadow-sm">
                            <div class="flex items-center space-x-4">
                                <span class="font-semibold text-gray-700">{{ $detail->product->product_name }}</span>
                            </div>
                            <div class="flex items-center space-x-6">
                                <span class="text-gray-600">{{ $detail->qty }} Qty</span>
                                <div class="flex flex-col items-end">
                                    <span class="text-xs text-gray-500">Harga</span>
                                    <span class="font-medium text-blue-600">{{ $harga }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Kembali ke Daftar -->
        <div class="mt-8 flex justify-end">
            <a href="{{ route('forecast-penjualan.index') }}" class="text-white bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-md">Kembali</a>
        </div>
    </div>
</div>



</x-app-layout>
