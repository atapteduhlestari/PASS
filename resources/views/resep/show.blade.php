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
<div class="py-1">
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold mb-4">Detail Resep: {{ $menu->product->product_name }}</h1>

        <img src="{{ asset('images/' . $menu->gambar) }}" alt="{{ $menu->product->product_name }}" class="w-64 mb-4">

        <table class="w-full border-collapse border border-gray-300 mb-4">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border border-gray-300 px-2 py-1">Nama Bahan</th>
                    <th class="border border-gray-300 px-2 py-1">Qty</th>
                    <th class="border border-gray-300 px-2 py-1">Satuan</th>
                    <th class="border border-gray-300 px-2 py-1">Konversi</th>
                    <th class="border border-gray-300 px-2 py-1">Qty Kecil</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menu->details as $detail)
                <tr>
                    <td class="border border-gray-300 px-2 py-1">{{ $detail->product->product_name }}</td>
                    <td class="border border-gray-300 px-2 py-1">{{ $detail->qty }}</td>
                    <td class="border border-gray-300 px-2 py-1">{{ $detail->unit->unit_name }}</td>
                    <td class="border border-gray-300 px-2 py-1">{{ $detail->convertion_value }}</td>
                    <td class="border border-gray-300 px-2 py-1">{{ $detail->qty_small }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('resep.edit', $menu->menu_id) }}" 
           class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 mr-2">
           Edit
        </a>

        <form action="{{ route('resep.destroy', $menu->menu_id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin hapus resep ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Hapus
            </button>
        </form>

        <a href="{{ route('resep.index') }}" class="ml-4 text-blue-600 hover:underline">Kembali ke Daftar Resep</a>
    </div>
</div>

</x-app-layout>
