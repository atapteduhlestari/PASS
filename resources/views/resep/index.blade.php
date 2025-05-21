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

    <div class="py-1">
      <div class="bg-white shadow rounded-lg overflow-hidden p-6">
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-xl font-semibold">Daftar Resep</h2>
          <a href="{{ route('resep.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Tambah Resep</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
          @foreach($menus as $menu)
            <a href="{{ route('resep.show', $menu->menu_id) }}" class="block rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow duration-200">
              @if($menu->gambar)
                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->menu_name }}" class="w-full h-40 object-cover">
              @else
                <div class="w-full h-40 bg-gray-200 flex items-center justify-center text-gray-400">
                  Tidak ada gambar
                </div>
              @endif
              <div class="p-4 bg-white text-center">
                <h3 class="text-lg font-medium text-gray-800">{{ $menu->menu_name }}</h3>
              </div>
            </a>
          @endforeach

          @if($menus->isEmpty())
            <p class="col-span-full text-center text-gray-500 py-6">Tidak ada data resep.</p>
          @endif
        </div>
      </div>
    </div>




</x-app-layout>
