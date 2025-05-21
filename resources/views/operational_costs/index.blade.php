<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Resep Menu') }}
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
        <div class="overflow-x-auto bg-white shadow rounded-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold">Biaya Operasional Bulanan</h1>
                <a href="{{ route('operational_costs.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Tambah Biaya Operasional
                </a>
            </div>

            <table class="min-w-full border border-gray-200">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="border px-4 py-2">Nama Biaya</th>
                        <th class="border px-4 py-2">Nominal (Rp)</th>
                        <th class="border px-4 py-2">Bulan</th>
                        <th class="border px-4 py-2">Tahun</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $dummyData = [
                            ['nama' => 'Listrik', 'nominal' => 1200000, 'bulan' => 'April', 'tahun' => 2025],
                            ['nama' => 'Air', 'nominal' => 350000, 'bulan' => 'April', 'tahun' => 2025],
                            ['nama' => 'Gaji Karyawan', 'nominal' => 8500000, 'bulan' => 'April', 'tahun' => 2025],
                            ['nama' => 'Sewa Gudang', 'nominal' => 3000000, 'bulan' => 'April', 'tahun' => 2025],
                        ];
                    @endphp

                    @foreach($dummyData as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-4 py-2">{{ $item['nama'] }}</td>
                        <td class="border px-4 py-2">Rp {{ number_format($item['nominal'], 0, ',', '.') }}</td>
                        <td class="border px-4 py-2">{{ $item['bulan'] }}</td>
                        <td class="border px-4 py-2">{{ $item['tahun'] }}</td>
                        <td class="border px-4 py-2 text-blue-600 underline cursor-pointer">Edit</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>