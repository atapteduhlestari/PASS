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
            <h2 class="text-2xl font-semibold mb-4">Daftar Penyusutan Aset</h2>
            <a href="{{ route('asset_depreciation.create') }}"
                class="mb-4 inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Tambah Penyusutan Aset
            </a>
            <table class="min-w-full table-auto">
                <thead>
                    <tr class="border-b">
                        <th class="px-4 py-2 text-left">Nama Aset</th>
                        <th class="px-4 py-2 text-left">Nilai Awal</th>
                        <th class="px-4 py-2 text-left">Nilai Penyusutan</th>
                        <th class="px-4 py-2 text-left">Tahun Penyusutan</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data dummy aset penyusutan -->
                    <tr class="border-b">
                        <td class="px-4 py-2">Laptop HP</td>
                        <td class="px-4 py-2">Rp 15.000.000</td>
                        <td class="px-4 py-2">Rp 3.000.000</td>
                        <td class="px-4 py-2">2023</td>
                        <td class="px-4 py-2">
                            <a href="#"
                                class="text-blue-600 hover:underline">Edit</a> | 
                            <a href="#"
                                class="text-red-600 hover:underline">Hapus</a>
                        </td>
                    </tr>
                    <tr class="border-b">
                        <td class="px-4 py-2">Kendaraan Operasional</td>
                        <td class="px-4 py-2">Rp 100.000.000</td>
                        <td class="px-4 py-2">Rp 10.000.000</td>
                        <td class="px-4 py-2">2022</td>
                        <td class="px-4 py-2">
                            <a href="#"
                                class="text-blue-600 hover:underline">Edit</a> | 
                            <a href="#"
                                class="text-red-600 hover:underline">Hapus</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>