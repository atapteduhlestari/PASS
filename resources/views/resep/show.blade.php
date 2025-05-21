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
  <div class="bg-white shadow rounded-lg overflow-hidden p-6">
    <h2 class="text-xl font-semibold mb-4">Detail Resep: {{ $menu->menu_name }}</h2>

    <div class="mb-6 flex space-x-6">
      @if($menu->gambar)
        <img src="{{ asset('storage/' . $menu->gambar) }}" alt="Gambar Resep" class="w-32 h-32 object-cover rounded">
      @endif

      <div>
        <p><strong>ID:</strong> {{ $menu->menu_id }}</p>
        <p><strong>Produk terkait:</strong> {{ $menu->product ? $menu->product->product_name : '-' }}</p>
      </div>
    </div>

    <h3 class="font-semibold mb-2">Detail Bahan Baku</h3>
    <table class="min-w-full border-collapse border border-gray-300">
      <thead>
        <tr class="bg-gray-100">
          <th class="border border-gray-300 px-4 py-2 text-left">Produk</th>
          <th class="border border-gray-300 px-4 py-2 text-right">Jumlah</th>
          <th class="border border-gray-300 px-4 py-2 text-left">Satuan</th>
          <th class="border border-gray-300 px-4 py-2 text-right">Konversi</th>
          <th class="border border-gray-300 px-4 py-2 text-right">Qty Small</th>
        </tr>
      </thead>
      <tbody>
        @foreach($menu->details as $detail)
          <tr class="hover:bg-gray-50">
            <td class="border border-gray-300 px-4 py-2">{{ $detail->product ? $detail->product->product_name : '-' }}</td>
            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($detail->qty, 2) }}</td>
            <td class="border border-gray-300 px-4 py-2">{{ $detail->unit ? $detail->unit->unit_name : '-' }}</td>
            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($detail->convertion_value, 2) }}</td>
            <td class="border border-gray-300 px-4 py-2 text-right">{{ number_format($detail->qty_small, 2) }}</td>
          </tr>
        @endforeach
        @if($menu->details->isEmpty())
          <tr>
            <td colspan="5" class="text-center py-4 text-gray-500">Belum ada bahan baku.</td>
          </tr>
        @endif
      </tbody>
    </table>

    <div class="mt-6">
      <a href="{{ route('resep.index') }}" class="inline-block bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">Kembali</a>
      <a href="{{ route('resep.edit', $menu->menu_id) }}" class="inline-block bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 ml-2">Edit Resep</a>
    </div>
  </div>
</div>

</x-app-layout>
