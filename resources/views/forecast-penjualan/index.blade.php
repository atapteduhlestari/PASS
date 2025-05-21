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



    <div class="py-12">
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <div class="p-6 text-gray-900">
                <a href="{{ route('forecast-penjualan.create') }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 mb-6 inline-block rounded-lg">
                    <x-heroicon-o-plus class="w-5 h-5 inline-block -mt-1 mr-1" />
                    Buat Forecast Penjualan
                </a>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <table class="min-w-full text-sm text-center text-gray-700">
                    <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="py-2 px-4 border-b">Nomor Forecast</th>
                            <th class="py-2 px-4 border-b">Tanggal Forecast</th>
                            <th class="py-2 px-4 border-b">Periode Jual</th>
                            <th class="py-2 px-4 border-b">Tanggal Pembuatan</th>
                            <th class="py-2 px-4 border-b">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($forecasts as $forecast)
                            <tr>
                                <td class="py-2 px-4 border-b">{{ $forecast->forecast_no }}</td>
                                <td class="py-2 px-4 border-b">{{ \Carbon\Carbon::parse($forecast->forecast_date)->format('d/m/Y') }}</td>
                                <td class="py-2 px-4 border-b">
                                    {{ \Carbon\Carbon::parse($forecast->period_start)->format('d/m/Y') }} -
                                    {{ \Carbon\Carbon::parse($forecast->period_end)->format('d/m/Y') }}
                                </td>
                                <td class="py-2 px-4 border-b">{{ \Carbon\Carbon::parse($forecast->create_date)->format('d/m/Y H:i') }}</td>
                                <td class="py-2 px-4 border-b">
                                    <div class="flex items-center justify-center space-x-2">
                                        {{-- Detail --}}
                                        <a href="{{ route('forecast-penjualan.show', $forecast->forecast_id) }}"
                                        title="Detail">
                                            <x-heroicon-o-eye class="w-6 h-6 text-blue-600 hover:text-blue-800" />
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('forecast-penjualan.edit', $forecast->forecast_id) }}"
                                        title="Edit">
                                            <x-heroicon-o-pencil-square class="w-6 h-6 text-yellow-600 hover:text-yellow-800" />
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('forecast-penjualan.destroy', $forecast->forecast_id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus?')"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                onclick="openDeleteModal({{ $forecast->forecast_id }}, '{{ route('forecast-penjualan.destroy', $forecast->forecast_id) }}')"
                                                title="Hapus">
                                                <x-heroicon-o-trash class="w-6 h-6 text-red-500 hover:text-red-700" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-500">Tidak ada data forecast</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Delete Confirmation -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 items-center justify-center">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Konfirmasi Hapus</h2>
            <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus data ini?</p>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openDeleteModal(id, route) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            form.action = route;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>




</x-app-layout>
