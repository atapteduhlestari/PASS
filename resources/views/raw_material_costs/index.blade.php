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
<div class="py-12 px-4">
    <div class="overflow-x-auto bg-white shadow rounded-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold">Biaya Bahan Baku per Menu</h1>
            <a href="{{ route('raw_material_costs.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Tambah Biaya Bahan Baku
            </a>
        </div>

        <table class="min-w-full border border-gray-200">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border px-4 py-2">Nama Menu</th>
                    <th class="border px-4 py-2">Bahan Baku</th>
                    <th class="border px-4 py-2">Jumlah</th>
                    <th class="border px-4 py-2">Satuan</th>
                    <th class="border px-4 py-2">Harga per Satuan (Rp)</th>
                    <th class="border px-4 py-2">Total Biaya (Rp)</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    // Dummy data untuk bahan baku per menu
                    $dummyData = [
                        [
                            'menu' => 'Nasi Goreng',
                            'ingredients' => [
                                ['bahan' => 'Beras', 'jumlah' => 100, 'satuan' => 'gram', 'harga' => 10000],
                                ['bahan' => 'Minyak Goreng', 'jumlah' => 10, 'satuan' => 'ml', 'harga' => 15000],
                                ['bahan' => 'Bumbu Instan', 'jumlah' => 20, 'satuan' => 'gram', 'harga' => 40000],
                            ]
                        ],
                        [
                            'menu' => 'Mie Goreng',
                            'ingredients' => [
                                ['bahan' => 'Mie Instan', 'jumlah' => 1, 'satuan' => 'bungkus', 'harga' => 3000],
                                ['bahan' => 'Minyak Goreng', 'jumlah' => 10, 'satuan' => 'ml', 'harga' => 15000],
                                ['bahan' => 'Bumbu Mie', 'jumlah' => 10, 'satuan' => 'gram', 'harga' => 25000],
                            ]
                        ]
                    ];
                @endphp

                @foreach($dummyData as $menu)
                    @foreach($menu['ingredients'] as $ingredient)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2">{{ $menu['menu'] }}</td>
                            <td class="border px-4 py-2">{{ $ingredient['bahan'] }}</td>
                            <td class="border px-4 py-2">{{ $ingredient['jumlah'] }}</td>
                            <td class="border px-4 py-2">{{ $ingredient['satuan'] }}</td>
                            <td class="border px-4 py-2">Rp {{ number_format($ingredient['harga'], 0, ',', '.') }}</td>
                            <td class="border px-4 py-2">
                                Rp {{ number_format($ingredient['jumlah'] * $ingredient['harga'] / 1000, 0, ',', '.') }}
                            </td>
                            <td class="border px-4 py-2 text-blue-600 underline cursor-pointer">Edit</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>


</x-app-layout>