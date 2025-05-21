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
    <div class="overflow-x-auto bg-white shadow rounded-lg p-6 max-w-xl mx-auto">
        <h1 class="text-2xl font-semibold mb-6">Tambah Biaya Bahan Baku untuk Menu</h1>

        <form>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nama Menu</label>
                <input type="text" name="menu" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Nasi Goreng" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Bahan Baku</label>
                <input type="text" name="ingredient_name" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Beras" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Jumlah</label>
                <input type="number" name="amount" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: 100" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Satuan</label>
                <input type="text" name="unit" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: gram" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Harga per Satuan (Rp)</label>
                <input type="number" name="unit_price" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: 10000" required>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">Simpan</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>