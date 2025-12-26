<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Resep') }}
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

    <div class="py-2 px-3">
        <div class="bg-white shadow rounded-lg p-6 max-w-6xl mx-auto">
    
            <h2 class="text-2xl font-semibold mb-6">Edit Penyusutan Aset</h2>
    
            <a href="{{ route('penyusutan-aset.index') }}"
               class="inline-block mb-4 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                Kembali
            </a>
    
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
    
            <form action="{{ route('penyusutan-aset.update', $aset->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
    
                <div>
                    <label for="forecast_id" class="block text-sm font-medium text-gray-700 mb-1">Forecast Penjualan</label>
                    <select name="forecast_id" id="forecast_id" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Forecast --</option>
                        @foreach($forecasts as $forecast)
                            <option value="{{ $forecast->forecast_id }}"
                                {{ $aset->forecast_id == $forecast->forecast_id ? 'selected' : '' }}>
                                {{ $forecast->forecast_no }} - {{ \Carbon\Carbon::parse($forecast->forecast_date)->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
    
                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ $aset->tanggal }}" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
    
                <h3 class="text-lg font-semibold">Detail Penyusutan Aset</h3>
    
                <div id="aset-details" class="space-y-4">
                    @foreach($aset->details as $detail)
                        <div class="grid grid-cols-12 gap-2 aset-item">
                            <div class="col-span-12 md:col-span-3">
                                <input type="text" name="names[]" value="{{ $detail->name }}"
                                    placeholder="Nama Aset" required
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="col-span-12 md:col-span-2">
                                <input type="number" name="amounts[]" value="{{ $detail->amount }}"
                                    placeholder="Nilai Aset" min="0" required
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="col-span-12 md:col-span-2">
                                <input type="number" name="umur_bulans[]" value="{{ $detail->umur_bulan }}"
                                    placeholder="Umur (bulan)" min="1" required
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <input type="number" name="penyusutan_perbulans[]" value="{{ $detail->penyusutan_perbulan }}"
                                    placeholder="Penyusutan / Bulan" min="0" required
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="col-span-12 md:col-span-2 flex items-center">
                                <button type="button"
                                    class="btn-remove text-red-600 hover:text-red-800 font-bold">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
    
                <button type="button" id="add-aset"
                    class="text-sm bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    Tambah Aset
                </button>
    
                <div class="pt-4 flex gap-2">
                    <button type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.getElementById('add-aset').addEventListener('click', function () {
            const container = document.getElementById('aset-details');
            const div = document.createElement('div');
            div.classList.add('grid', 'grid-cols-12', 'gap-2', 'aset-item', 'mb-4');
            div.innerHTML = `
                <div class="col-span-12 md:col-span-3">
                    <input type="text" name="names[]" placeholder="Nama Aset" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="col-span-12 md:col-span-2">
                    <input type="number" name="amounts[]" placeholder="Nilai Aset" min="0" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="col-span-12 md:col-span-2">
                    <input type="number" name="umur_bulans[]" placeholder="Umur (bulan)" min="1" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="col-span-12 md:col-span-3">
                    <input type="number" name="penyusutan_perbulans[]" placeholder="Penyusutan / Bulan" min="0" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="col-span-12 md:col-span-2 flex items-center">
                    <button type="button" class="btn-remove text-red-600 hover:text-red-800 font-bold">
                        Hapus
                    </button>
                </div>
            `;
            container.appendChild(div);
        });
    
        document.addEventListener('click', function (e) {
            if (e.target && e.target.classList.contains('btn-remove')) {
                e.target.closest('.aset-item').remove();
            }
        });
    </script>
    


</x-app-layout>