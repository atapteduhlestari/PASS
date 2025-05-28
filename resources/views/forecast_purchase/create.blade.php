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
    <div class="bg-white shadow rounded-lg p-6 max-w-1xl mx-auto">
        <h1 class="text-2xl font-semibold mb-6">Buat Forecast Pembelian</h1>

        {{-- Tampilkan pesan error --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Tampilkan pesan sukses --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('forecast_purchase.store') }}">
            @csrf

            <div class="mb-4">
                <label for="forecast_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Pilih Forecast Penjualan
                </label>
                <select name="forecast_id" id="forecast_id" required
                        class="block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
                    <option value="">-- Pilih Forecast Penjualan --</option>
                    @foreach($forecastSales as $fs)
                        <option value="{{ $fs->forecast_id }}" {{ old('forecast_id') == $fs->forecast_id ? 'selected' : '' }}>
                            {{ $fs->forecast_no }} ({{ $fs->getFormattedPeriodAttribute() }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="forecast_date" class="block text-sm font-medium text-gray-700 mb-1">
                    Tanggal Forecast Pembelian
                </label>
                <input type="date" id="forecast_date" name="forecast_date" required
                       value="{{ old('forecast_date', date('Y-m-d')) }}"
                       class="block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-3 py-2">
            </div>

            <div class="flex space-x-3">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg">
                    Generate Bahan Baku
                </button>
                <a href="{{ route('forecast_purchase.index') }}"
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-4 py-2 rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>


</x-app-layout>