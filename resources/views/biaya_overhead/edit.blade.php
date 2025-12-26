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
    
            <h1 class="text-2xl font-semibold mb-4">Edit Biaya Overhead</h1>
    
            <a href="{{ route('biaya-overhead.index') }}" class="inline-block mb-4 text-sm text-gray-600 hover:text-gray-900 underline">
                ← Kembali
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
    
            <form action="{{ route('biaya-overhead.update', $biaya->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
    
                <div>
                    <label for="forecast_id" class="block text-sm font-medium text-gray-700 mb-1">Forecast Penjualan</label>
                    <select name="forecast_id" id="forecast_id" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Forecast --</option>
                        @foreach($forecasts as $forecast)
                            <option value="{{ $forecast->forecast_id }}"
                                {{ $biaya->forecast_id == $forecast->forecast_id ? 'selected' : '' }}>
                                {{ $forecast->forecast_no }} - {{ \Carbon\Carbon::parse($forecast->forecast_date)->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
    
                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" required value="{{ $biaya->tanggal }}"
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
    
                <hr class="my-6">
    
                <h2 class="text-lg font-semibold mb-2">Detail Biaya Overhead</h2>
    
                <div id="biaya-details" class="space-y-4">
                    @foreach($biaya->details as $detail)
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 biaya-item">
                            <div class="md:col-span-6">
                                <input type="text" name="names[]" required value="{{ $detail->name }}"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="md:col-span-4">
                                <input type="number" name="amounts[]" required value="{{ $detail->amount }}" min="0"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="md:col-span-2 flex items-center">
                                <button type="button" class="btn-remove text-red-600 hover:text-red-800 text-sm">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>
    
                <button type="button" id="add-biaya" class="text-sm bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    Tambah Biaya
                </button>
    
                <div>
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.getElementById('add-biaya').addEventListener('click', function () {
            const container = document.getElementById('biaya-details');
            const div = document.createElement('div');
            div.classList.add('grid', 'grid-cols-1', 'md:grid-cols-12', 'gap-4', 'biaya-item');
            div.innerHTML = `
                <div class="md:col-span-6">
                    <input type="text" name="names[]" placeholder="Nama Biaya" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="md:col-span-4">
                    <input type="number" name="amounts[]" placeholder="Jumlah (Rp)" min="0" required
                        class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="md:col-span-2 flex items-center">
                    <button type="button" class="btn-remove text-red-600 hover:text-red-800 text-sm">Hapus</button>
                </div>
            `;
            container.appendChild(div);
        });
    
        document.addEventListener('click', function(e){
            if(e.target && e.target.classList.contains('btn-remove')){
                e.target.closest('.biaya-item').remove();
            }
        });
    </script>
    

</x-app-layout>