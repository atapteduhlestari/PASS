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
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Data Forecast Penjualan</h2>
            <a href="{{ route('forecast-penjualan.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                + Tambah Forecast
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 text-green-600 font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700">No Forecast</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700">Periode</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700">Tanggal Pembuatan</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700">Produk</th>
                        <th class="px-4 py-2 text-left font-semibold text-gray-700">Qty Total</th>
                        <th class="px-4 py-2 text-center font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($forecasts as $forecast)
                        <tr>
                            <td class="px-4 py-2">{{ $forecast->forecast_no }}</td>
                            <td class="px-4 py-2">
                                {{ \Carbon\Carbon::parse($forecast->period_start)->format('d M Y') }} -
                                {{ \Carbon\Carbon::parse($forecast->period_end)->format('d M Y') }}
                            </td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($forecast->create_date)->format('d M Y H:i') }}</td>
                
                            <!-- Kolom Menu -->
                            <td class="px-4 py-2">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($forecast->details as $detail)
                                        <li>{{ $detail->menu->menu_name ?? '-' }}</li>
                                    @endforeach
                                </ul>
                            </td>

                
                            <!-- Kolom Qty Total -->
                            <td class="px-4 py-2 text-center">
                                {{ $forecast->details->sum('qty') }}
                            </td>
                
                            <!-- Kolom Aksi -->
                            <td class="px-4 py-2">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('forecast-penjualan.show', $forecast->forecast_id) }}" 
                                       class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded flex items-center justify-center" 
                                       title="Lihat Detail">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('forecast-penjualan.edit', $forecast->forecast_id) }}" 
                                       class="bg-green-500 hover:bg-green-600 text-white p-2 rounded flex items-center justify-center" 
                                       title="Edit Forecast">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M16.5 3.75a2.25 2.25 0 113.182 3.182L7.5 19.5H4.5v-3l12-12z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('forecast-penjualan.destroy', $forecast->forecast_id) }}" method="POST" 
                                          onsubmit="return confirm('Yakin ingin menghapus forecast ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-500 hover:bg-red-600 text-white p-2 rounded flex items-center justify-center" 
                                                title="Hapus Forecast">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7L5 7M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M10 11v6M14 11v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-4 text-center text-gray-500">Belum ada data forecast.</td>
                        </tr>
                    @endforelse
                </tbody>                
            </table>
        </div>
    </div>
</div>

</x-app-layout>
