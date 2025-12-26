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
<div 
    x-data="{
        masterDataOpen: {{
            request()->routeIs('resep.*') ||
            request()->routeIs('suplier.*') ||
            request()->routeIs('mitra.data-master.*') ||
            request()->routeIs('data-produk.*') ||
            request()->routeIs('wilayah.*')
            ? 'true' : 'false'
        }}
    }"
>
    <button @click="masterDataOpen = !masterDataOpen" 
        class="w-full flex justify-between items-center py-2 px-3 rounded hover:bg-gray-200 text-gray-800
        {{
            request()->routeIs('mitra.data-master.*') ||
            request()->routeIs('data-produk.*') ||
            request()->routeIs('wilayah.*')
            ? 'bg-gray-200 font-semibold' : ''
        }}">
        
        <span>Master Data</span>

        <svg xmlns="http://www.w3.org/2000/svg"
            class="h-4 w-4 transition-transform"
            fill="none" viewBox="0 0 24 24"
            stroke="currentColor"
            :class="{ 'rotate-180': masterDataOpen }">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div x-show="masterDataOpen" x-transition class="pl-4 mt-1 space-y-1">

        {{-- MITRA --}}
        <a href="{{ route('mitra.data-master.index') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200
            {{ request()->routeIs('mitra.data-master.*') ? 'bg-gray-200 font-semibold' : '' }}">
            Partner
        </a>

        {{-- PRODUK --}}
        <a href="{{ route('data-produk.index') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200
            {{ request()->routeIs('data-produk.*') ? 'bg-gray-200 font-semibold' : '' }}">
            Produk
        </a>

        {{-- WILAYAH --}}
        <div class="pt-2 border-t">
            <p class="px-3 text-xs text-gray-500 uppercase">Wilayah Indonesia</p>

            <a href="{{ route('wilayah.provinsi.index') }}"
                class="block py-2 px-3 rounded hover:bg-gray-200
                {{ request()->routeIs('wilayah.provinsi.*') ? 'bg-gray-200 font-semibold' : '' }}">
                Provinsi
            </a>

            <a href="{{ route('wilayah.kabupaten.index') }}"
                class="block py-2 px-3 rounded hover:bg-gray-200
                {{ request()->routeIs('wilayah.kabupaten.*') ? 'bg-gray-200 font-semibold' : '' }}">
                Kabupaten / Kota
            </a>

            {{-- <a href="{{ route('wilayah.kecamatan.index') }}"
                class="block py-2 px-3 rounded hover:bg-gray-200
                {{ request()->routeIs('wilayah.kecamatan.*') ? 'bg-gray-200 font-semibold' : '' }}">
                Kecamatan
            </a>

            <a href="{{ route('wilayah.kelurahan.index') }}"
                class="block py-2 px-3 rounded hover:bg-gray-200
                {{ request()->routeIs('wilayah.kelurahan.*') ? 'bg-gray-200 font-semibold' : '' }}">
                Kelurahan
            </a> --}}
        </div>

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
                {{-- Tambahkan Ini --}}
                <a href="{{ route('penjualan.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('penjualan.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Penjualan
                </a>
            </div>
        </div>
                
        {{-- <div x-data="{ productOpen: {{ request()->routeIs('produk.*') || request()->routeIs('product_unit.*') || request()->routeIs('unit.*')   ? 'true' : 'false' }} }">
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
        </div>     --}}
 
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
        {{-- <div x-data="{ biayaOpen: {{ request()->routeIs('biaya-operasional.*') || request()->routeIs('biaya-overhead.*') || request()->routeIs('penyusutan-aset.*') ? 'true' : 'false' }} }">
            <button @click="biayaOpen = !biayaOpen" 
                class="w-full flex justify-between items-center py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('biaya-operasional.*') || request()->routeIs('biaya-overhead.*') || request()->routeIs('penyusutan-aset.*') ? 'bg-gray-200 font-semibold' : '' }}">
                <span>Biaya</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" :class="{'transform rotate-180': biayaOpen}">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="biayaOpen" x-transition class="pl-4">
                <a href="{{ route('biaya-operasional.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('biaya-operasional.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Biaya Operasional
                </a>
                <a href="{{ route('biaya-overhead.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('biaya-overhead.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Biaya Overhead
                </a>
                <a href="{{ route('penyusutan-aset.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('penyusutan-aset.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Penyusutan Aset
                </a>
            </div>
        </div> --}}
        
        
        {{-- <a href="{{ route('hpp-produk.index') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('hpp-produk.*') ? 'bg-gray-200 font-semibold' : '' }}">
            HPP Produk
        </a>
        <a href="{{ route('selling-price.index') }}"
            class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800 {{ request()->routeIs('selling-price.*') ? 'bg-gray-200 font-semibold' : '' }}">
            Selling Price
        </a> --}}

        {{-- Menu Mitra --}}
        <div x-data="{ mitraOpen: {{ request()->routeIs('mitra.*') ? 'true' : 'false' }} }">
            <button @click="mitraOpen = !mitraOpen"
                class="w-full flex justify-between items-center py-2 px-3 rounded hover:bg-gray-200 text-gray-800
                {{ request()->routeIs('mitra.*') ? 'bg-gray-200 font-semibold' : '' }}">
                <span>Partner</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    :class="{ 'transform rotate-180': mitraOpen }">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="mitraOpen" x-transition class="pl-4">
                <a href="{{ route('mitra.sales-orders.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800
                    {{ request()->routeIs('mitra.sales-orders.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Sales Order
                </a>

                <a href="{{ route('mitra.purchase-orders.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800
                    {{ request()->routeIs('mitra.purchase-orders.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Purchase Order
                </a>
            </div>
        </div>

        {{-- Menu Cabang --}}
        <div x-data="{ cabangOpen: {{ request()->routeIs('cabang.*') ? 'true' : 'false' }} }">
            <button @click="cabangOpen = !cabangOpen"
                class="w-full flex justify-between items-center py-2 px-3 rounded hover:bg-gray-200 text-gray-800
                {{ request()->routeIs('cabang.*') ? 'bg-gray-200 font-semibold' : '' }}">
                <span>Cabang</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    :class="{ 'transform rotate-180': cabangOpen }">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="cabangOpen" x-transition class="pl-4">
                <a href="{{ route('cabang.purchase-orders.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800
                    {{ request()->routeIs('cabang.purchase-orders.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    PO Masuk
                </a>

                <a href="{{ route('cabang.purchase-orders.shipping') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800
                    {{ request()->routeIs('cabang.purchase-orders.shipping') ? 'bg-gray-200 font-semibold' : '' }}">
                    Pengiriman PO
                </a>

                <a href="{{ route('cabang.stocks.index') }}"
                    class="block py-2 px-3 rounded hover:bg-gray-200 text-gray-800
                    {{ request()->routeIs('cabang.stocks.*') ? 'bg-gray-200 font-semibold' : '' }}">
                    Stok Cabang
                </a>
            </div>
        </div>






    </nav>

</div>