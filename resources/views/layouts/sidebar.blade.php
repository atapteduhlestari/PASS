<div class="w-64 h-screen bg-white hidden md:flex flex-col border-r">

    {{-- USER HEADER --}}
    <div class="h-20 flex items-center gap-3 px-4 bg-blue-600 text-white">
        <img class="h-10 w-10 rounded-full border object-cover"
            src="{{ Auth::user()->profile_photo_url 
                ?? 'https://www.gravatar.com/avatar/' . md5(Auth::user()->email) . '?d=mp' }}">
        <div class="truncate">
            <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
            <p class="text-xs opacity-80">{{ str_replace('_', ' ', Auth::user()->role) }}</p>
        </div>
    </div>

    {{-- NAV --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">

        {{-- DASHBOARD (SEMUA ROLE) --}}
        <x-sidebar-link 
            :active="request()->routeIs('dashboard')" 
            href="{{ route('dashboard') }}">
            Dashboard
        </x-sidebar-link>

        {{-- ================= ADMIN PUSAT ================= --}}
        @if(auth()->user()->isAdmin())

        {{-- MASTER DATA (DIGABUNG) --}}
        <x-sidebar-group title="Master Data">
            <x-sidebar-link 
                href="{{ route('admin.wilayah.index') }}"
                :active="request()->routeIs('admin.wilayah.*')">
                Master Wilayah
            </x-sidebar-link>

            <x-sidebar-link 
                href="{{ route('admin.sbu.index') }}"
                :active="request()->routeIs('sbu.*')">
                SBU Koordinator
            </x-sidebar-link>
            {{-- PARTNER --}}
            <x-sidebar-link 
                href="{{ route('partners.index') }}"
                :active="request()->routeIs('partners.*')">
                Partner
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('admin.partner-kecamatan.index') }}"
                :active="request()->routeIs('partner-kecamatan.*')">
                Partner Kecamatan
            </x-sidebar-link>

            <x-sidebar-link 
                href="{{ route('admin.unit.index') }}" 
                :active="request()->routeIs('unit.*')">
                Unit
            </x-sidebar-link>
            
            <x-sidebar-link 
                href="{{ route('admin.kategori.index') }}" 
                :active="request()->routeIs('kategori.*')">
                Kategori
            </x-sidebar-link>

            <x-sidebar-link 
                href="{{ route('admin.master-keanggotaan.index') }}" 
                :active="request()->routeIs('master-keanggotaan.*')">
                Master Keanggotaan
            </x-sidebar-link>
            
            {{-- PRODUK --}}
            <x-sidebar-link 
                href="{{ route('admin.products.index') }}" 
                :active="request()->routeIs('products.*')">
                Produk
            </x-sidebar-link>

            <x-sidebar-link 
                href="{{ route('admin.customer-types.index') }}" 
                :active="request()->routeIs('customer-types.*')">
                Tipe Customer
            </x-sidebar-link>
            {{-- <x-sidebar-link 
                href="{{ route('suplier.index') }}" 
                :active="request()->routeIs('suplier.*')">
                Supplier
            </x-sidebar-link> --}}

        </x-sidebar-group>

        {{-- <x-sidebar-group title="Partner">

        </x-sidebar-group> --}}
        
        {{-- WILAYAH --}}
        {{-- <x-sidebar-group title="Teritori">

        </x-sidebar-group> --}}

        {{-- TRANSAKSI --}}
        <x-sidebar-group title="Transaksi">
            <x-sidebar-link 
                href="{{ route('admin.sales-orders.index') }}"
                :active="request()->routeIs('admin.sales-orders.*')">
                Sales Order
            </x-sidebar-link>

            {{-- <x-sidebar-link 
                href="{{ route('admin.purchase-orders.index') }}"
                :active="request()->routeIs('admin.purchase-orders.*')">
                Item Request
            </x-sidebar-link> --}}
        </x-sidebar-group>


        {{-- MANAJEMEN USER --}}
        <x-sidebar-group title="Manajemen User">
            <x-sidebar-link 
                href="{{ route('admin.users.index') }}"
                :active="request()->routeIs('admin.users.*')">
                User
            </x-sidebar-link>
        </x-sidebar-group>

        @endif


        {{-- ================= SBU KOORDINATOR ================= --}}
        @if(auth()->user()->isSbu())
        <x-sidebar-group title="Manajemen Partner">
            <x-sidebar-link 
                href="{{ route('partners.index') }}"
                :active="request()->routeIs('partners.*')">
                Partner
            </x-sidebar-link>
        </x-sidebar-group>
        {{-- <x-sidebar-group title="Operasional SBU">
            <x-sidebar-link href="{{ route('penjualan.index') }}">Penjualan</x-sidebar-link>
            <x-sidebar-link href="{{ route('cabang.purchase-orders.index') }}">PO Cabang</x-sidebar-link>
            <x-sidebar-link href="{{ route('cabang.stocks.index') }}">Stok Cabang</x-sidebar-link>
        </x-sidebar-group> --}}

        @endif

        {{-- ================= PARTNER ================= --}}
        @if(auth()->user()->isPartner())

        {{-- MASTER DATA PARTNER --}}
        <x-sidebar-group title="Master Data">
            <x-sidebar-link 
                href="{{ route('partnership.customers.index') }}"
                :active="request()->routeIs('partnership.customers.*')">
                Master Customer
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('partnership.projects.index') }}"
                :active="request()->routeIs('partnership.projects.*')">
                Master Proyek
            </x-sidebar-link>
        </x-sidebar-group>

        {{-- TRANSAKSI PARTNER --}}
        <x-sidebar-group title="Transaksi">
            <x-sidebar-link 
                href="{{ route('partnership.sales-orders.index') }}"
                :active="request()->routeIs('partnership.sales-orders.*')">
                Sales Order
            </x-sidebar-link>

            <x-sidebar-link 
                href="{{ route('partnership.purchase-orders.index') }}"
                :active="request()->routeIs('partnership.purchase-orders.*')">
                Purchase Order
            </x-sidebar-link>
        </x-sidebar-group>

        @endif

    </nav>
</div>
