<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center"> 
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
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
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-semibold mb-6 text-gray-800">Daftar Biaya</h2>
        
        {{-- Tombol untuk menambah biaya --}}
        <div class="mb-4 flex justify-end">
            <a href="{{ route('biaya.create') }}" class="bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">
                Tambah Biaya
            </a>
        </div>

        {{-- Tabel Daftar Biaya --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-700 border">
                <thead class="bg-gray-100 text-gray-900 uppercase text-xs">
                    <tr>
                        <th class="py-3 px-4 border-b">Nomor Biaya</th>
                        <th class="py-3 px-4 border-b">Tanggal Buat</th>
                        <th class="py-3 px-4 border-b text-right">Jumlah</th>
                        <th class="py-3 px-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Data dummy --}}
                    <tr class="bg-white">
                        <td class="py-2 px-4 border-b">BIAYA-001</td>
                        <td class="py-2 px-4 border-b">2025-05-10</td>
                        <td class="py-2 px-4 border-b text-right">Rp 1.000.000</td>
                        <td class="py-2 px-4 border-b text-center">
                            <a href="#" class="text-blue-500 hover:text-blue-700">Detail</a>
                            <span class="mx-2">|</span>
                            <a href="#" class="text-yellow-500 hover:text-yellow-700">Edit</a>
                            <span class="mx-2">|</span>
                            <a href="#" class="text-red-500 hover:text-red-700">Hapus</a>
                        </td>
                    </tr>
                    <tr class="bg-gray-50">
                        <td class="py-2 px-4 border-b">BIAYA-002</td>
                        <td class="py-2 px-4 border-b">2025-05-12</td>
                        <td class="py-2 px-4 border-b text-right">Rp 500.000</td>
                        <td class="py-2 px-4 border-b text-center">
                            <a href="#" class="text-blue-500 hover:text-blue-700">Detail</a>
                            <span class="mx-2">|</span>
                            <a href="#" class="text-yellow-500 hover:text-yellow-700">Edit</a>
                            <span class="mx-2">|</span>
                            <a href="#" class="text-red-500 hover:text-red-700">Hapus</a>
                        </td>
                    </tr>
                    <tr class="bg-white">
                        <td class="py-2 px-4 border-b">BIAYA-003</td>
                        <td class="py-2 px-4 border-b">2025-05-14</td>
                        <td class="py-2 px-4 border-b text-right">Rp 2.500.000</td>
                        <td class="py-2 px-4 border-b text-center">
                            <a href="#" class="text-blue-500 hover:text-blue-700">Detail</a>
                            <span class="mx-2">|</span>
                            <a href="#" class="text-yellow-500 hover:text-yellow-700">Edit</a>
                            <span class="mx-2">|</span>
                            <a href="#" class="text-red-500 hover:text-red-700">Hapus</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

    
</x-app-layout>