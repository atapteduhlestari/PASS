<div class="w-64 h-screen bg-white hidden md:flex flex-col flex-shrink-0">

    {{-- Header User Info --}}
    <div class="h-20 flex items-center gap-2 px-4 bg-blue-600 text-white text-lg font-semibold">
        <img class="h-10 w-10 rounded-full border-2 border-white object-cover"
            src="{{ Auth::user()->profile_photo_url ?? 'https://www.gravatar.com/avatar/' . md5(strtolower(trim(Auth::user()->email))) . '?d=mp' }}"
            alt="{{ Auth::user()->name }}">
        <span class="truncate">
            {{ Auth::user()->name }}
        </span>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 mt-4 px-2 overflow-y-auto">
        <a href="{{ route('dashboard') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('dashboard') ? 'bg-gray-200 font-semibold' : '' }}">
            Dashboard
        </a>
        {{-- Menu Master Data --}}
        <div x-data="{ masterDataOpen: {{ request()->routeIs('resep.*') || request()->routeIs('suplier.*') ? 'true' : 'false' }} }">
            <button @click="masterDataOpen = !masterDataOpen" 
                    class="w-full flex justify-between items-center py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('resep.*') || request()->routeIs('suplier.*') ? 'bg-gray-200 font-semibold' : '' }}">
                <span>Master Data</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" :class="{'transform rotate-180': masterDataOpen}">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            
            <div x-show="masterDataOpen" x-transition class="pl-4">
                <a href="{{ route('resep.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('resep.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Resep
                </a>
                <a href="{{ route('suplier.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('suplier.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Supplier
                </a>
            </div>
        </div>
        
        {{-- Menu Transaksi --}}
                
        <div x-data="{ transaksiOpen: {{ request()->routeIs('forecast-penjualan.*') || request()->routeIs('forecast-pembelian.*') ? 'true' : 'false' }} }">
            <button @click="transaksiOpen = !transaksiOpen" 
                    class="w-full flex justify-between items-center py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('forecast-penjualan.*') || request()->routeIs('forecast-pembelian.*') ? 'bg-gray-200 font-semibold' : '' }}">
                <span>Transaksi</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" :class="{'transform rotate-180': transaksiOpen}">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            
            <div x-show="transaksiOpen" x-transition class="pl-4">
                <a href="{{ route('forecast-penjualan.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('forecast-penjualan.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Forecast Penjualan
                </a>
                <a href="{{ route('forecast_purchase.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('forecast-pembelian.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Forecast Pembelian
                </a>
            </div>
        </div>

        
        <div x-data="{ productOpen: {{ request()->routeIs('produk.*') || request()->routeIs('product_unit.*') || request()->routeIs('unit.*')   ? 'true' : 'false' }} }">
            <button @click="productOpen = !productOpen" 
                class="w-full flex justify-between items-center py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('produk.*') || request()->routeIs('product_unit.*') ||request()->routeIs('unit.*')  ? 'bg-gray-200 font-semibold' : '' }}">
                    <span>Mst Produk</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" :class="{'transform rotate-180': productOpen}">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
            </button>
            <div x-show="productOpen" x-transition class="pl-4">
                <a href="{{ route('unit.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('unit.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Unit
                </a>
                <a href="{{ route('produk.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('produk.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Produk list
                </a>
                <a href="{{ route('product_unit.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('product_unit.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Produk Unit
                </a>

            </div>
        </div>    
 
        {{-- Menu Lainnya --}}
        {{-- <a href="{{ route('produk.index') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('produk.*') ? 'bg-gray-200 font-semibold' : '' }}">
            Produk
        </a>
        <a href="{{ route('product_unit.index') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('product_unit.*') ? 'bg-gray-200 font-semibold' : '' }}">
            Produk Unit
        </a>
        <a href="{{ route('unit.index') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('unit.*') ? 'bg-gray-200 font-semibold' : '' }}">
            Unit
        </a> --}}
        <a href="{{ route('biaya.index') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('biaya.*') ? 'bg-gray-200 font-semibold' : '' }}">
            Biaya
        </a>
        <a href="{{ route('hpp-produk.index') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('hpp-produk.*') ? 'bg-gray-200 font-semibold' : '' }}">
            HPP Produk
        </a>
        <a href="{{ route('selling-price.index') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('selling-price.*') ? 'bg-gray-200 font-semibold' : '' }}">
            Selling Price
        </a>
    </nav>

</div>