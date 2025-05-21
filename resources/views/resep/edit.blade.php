<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Buat Forcest Penjualan') }}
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
    <h2 class="text-2xl font-semibold mb-4">Edit Menu</h2>

    <form action="{{ route('menu.update', $menu->menu_id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-4">
        <label for="menu_name" class="block text-gray-700 font-medium mb-1">Nama Menu</label>
        <input
          type="text"
          name="menu_name"
          id="menu_name"
          value="{{ old('menu_name', $menu->menu_name) }}"
          class="w-full border border-gray-300 rounded px-3 py-2"
          required
        />
        @error('menu_name')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="product_id" class="block text-gray-700 font-medium mb-1">Produk Utama</label>
        <select name="product_id" id="product_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
          <option value="">-- Pilih Produk --</option>
          @foreach ($products as $product)
            <option value="{{ $product->product_id }}" {{ $product->product_id == old('product_id', $menu->product_id) ? 'selected' : '' }}>
              {{ $product->product_name }}
            </option>
          @endforeach
        </select>
        @error('product_id')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="gambar" class="block text-gray-700 font-medium mb-1">Gambar (URL atau Path)</label>
        <input
          type="text"
          name="gambar"
          id="gambar"
          value="{{ old('gambar', $menu->gambar) }}"
          class="w-full border border-gray-300 rounded px-3 py-2"
        />
        @error('gambar')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="flex justify-between">
        <a href="{{ route('menu.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</a>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
      </div>
    </form>
  </div>
</div>
</x-app-layout>