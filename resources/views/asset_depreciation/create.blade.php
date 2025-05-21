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

    <div class="py-12 px-4">
        <div class="overflow-x-auto bg-white shadow rounded-lg p-6">
            <h2 class="text-2xl font-semibold mb-4">Tambah Penyusutan Aset</h2>
            <form action="#" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="asset_name" class="block text-sm font-medium text-gray-700">Nama Aset</label>
                    <input type="text" id="asset_name" name="asset_name" class="mt-1 p-2 w-full border border-gray-300 rounded" placeholder="Masukkan nama aset" required>
                </div>
                <div class="mb-4">
                    <label for="initial_value" class="block text-sm font-medium text-gray-700">Nilai Awal Aset</label>
                    <input type="number" id="initial_value" name="initial_value" class="mt-1 p-2 w-full border border-gray-300 rounded" placeholder="Masukkan nilai awal aset" required>
                </div>
                <div class="mb-4">
                    <label for="depreciation_value" class="block text-sm font-medium text-gray-700">Nilai Penyusutan</label>
                    <input type="number" id="depreciation_value" name="depreciation_value" class="mt-1 p-2 w-full border border-gray-300 rounded" placeholder="Masukkan nilai penyusutan aset" required>
                </div>
                <div class="mb-4">
                    <label for="depreciation_year" class="block text-sm font-medium text-gray-700">Tahun Penyusutan</label>
                    <input type="number" id="depreciation_year" name="depreciation_year" class="mt-1 p-2 w-full border border-gray-300 rounded" placeholder="Masukkan tahun penyusutan" required>
                </div>
                <div class="mb-4">
                    <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Simpan Penyusutan Aset
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>