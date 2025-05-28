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

<div class="container mx-auto px-4 py-6">
    <!-- Main White Container -->
    <div class="bg-white shadow-lg rounded-xl p-6">
        <!-- Header Section -->
        <div class="flex justify-between items-center pb-6 mb-6 border-b border-gray-100">
            <h1 class="text-3xl font-bold text-gray-800">Daftar Resep</h1>
            <a href="{{ route('resep.create') }}" 
               class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-all duration-300 transform hover:scale-105 shadow-md">
               + Tambah Resep
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6">
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Menu Grid Section -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($menus as $menu)
                <div class="group relative overflow-hidden rounded-xl shadow-md hover:shadow-xl transition-all duration-500">
                    <a href="{{ route('resep.show', $menu->menu_id) }}" class="block">
                        <!-- Image Container with Hover Effect -->
                        <div class="relative overflow-hidden h-60">
                            @if($menu->gambar)
                                <img src="{{ asset('images/'.$menu->gambar) }}" alt="{{ $menu->menu_name }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-300 flex items-center justify-center">
                                    <span class="text-gray-400 text-lg">No Image</span>
                                </div>
                            @endif
                            <!-- Dark Overlay on Hover -->
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-500"></div>
                        </div>
                        
                        <!-- Title Overlay -->
                        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black to-transparent">
                            <h2 class="text-white text-xl font-bold truncate">{{ $menu->menu_name }}</h2>
                            <div class="flex items-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <span class="text-blue-300 text-sm">Lihat resep →</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>

</x-app-layout>
