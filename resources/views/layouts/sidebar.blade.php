{{-- Sidebar Component - TIDAK USAH PAKAI hidden md:flex --}}
<div id="sidebar" 
     class="fixed inset-y-0 left-0 z-50 w-64 bg-white flex flex-col border-r shadow-xl transform transition-transform duration-300 ease-in-out md:relative md:translate-x-0 md:shadow-none -translate-x-full">
{{-- Tombol Close untuk Mobile - WARNA MERAH --}}
<div class="absolute top-4 right-4 md:hidden">
    <button id="closeSidebarBtn" 
            class="p-2 rounded-lg bg-red-500 hover:bg-red-600 text-white transition-all duration-200 shadow-md hover:shadow-lg">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
</div>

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

        {{-- DASHBOARD (PER ROLE) --}}
        @if(auth()->user()->isAdmin())
            <x-sidebar-link 
                :active="request()->routeIs('admin.dashboard')" 
                href="{{ route('admin.dashboard') }}">
                Dashboard
            </x-sidebar-link>
        @elseif(auth()->user()->isSbu())
            <x-sidebar-link 
                :active="request()->routeIs('sbu.dashboard')" 
                href="{{ route('sbu.dashboard') }}">
                Dashboard
            </x-sidebar-link>
        @elseif(auth()->user()->isPartner())
            <x-sidebar-link 
                :active="request()->routeIs('partnership.dashboard')" 
                href="{{ route('partnership.dashboard') }}">
                Dashboard 
            </x-sidebar-link>
        @elseif(auth()->user()->isAdminProyek())
            <x-sidebar-link 
                :active="request()->routeIs('dashboard')" 
                href="{{ route('dashboard') }}">
                Dashboard
            </x-sidebar-link>
        @endif

        {{-- ================= ADMIN PUSAT ================= --}}
        @if(auth()->user()->isAdmin())

       {{-- MASTER DATA --}}
<x-sidebar-group title="Identity" :routes="[
    'admin.wilayah.*',
    'admin.sbu.*',
    'admin.master-keanggotaan.*',
    'partners.*',
    'admin.partner-kecamatan.*',
    'admin.customer-types.*',
    'admin.customers*',
    'admin.unit.*',
    'admin.kategori.*',
    'admin.products.*',
    'admin.master-type-doc.*',
    'admin.mst_parameter.*'
]">
    {{-- Menu langsung di bawah Identity --}}
    <x-sidebar-link style="margin-left: 1rem;"
        href="{{ route('admin.wilayah.index') }}"
        :active="request()->routeIs('admin.wilayah.*')">
        Wilayah
    </x-sidebar-link>

    <x-sidebar-link style="margin-left: 1rem;"
        href="{{ route('admin.sbu.index') }}"
        :active="request()->routeIs('admin.sbu.*')">
        SBU Koordinator
    </x-sidebar-link>
    
    <div style="margin-left: 1rem; margin-top: 0.5rem;">
        <x-sidebar-group title="Partner" :routes="[
            'admin.master-keanggotaan.*',
            'partners.*',
            'admin.partner-kecamatan.*'
        ]">
            <x-sidebar-link 
                href="{{ route('admin.master-keanggotaan.index') }}" 
                :active="request()->routeIs('admin.master-keanggotaan.*')" style="margin-left: 0.8rem;">
                Keanggotaan
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('partners.index') }}"
                :active="request()->routeIs('partners.*')" style="margin-left: 0.8rem;">
                Partner List
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('admin.partner-kecamatan.index') }}"
                :active="request()->routeIs('admin.partner-kecamatan.*')" style="margin-left: 0.8rem;">
                Partner Kecamatan
            </x-sidebar-link>
        </x-sidebar-group>
    </div>

    <div style="margin-left: 1rem;">
        <x-sidebar-group title="Customer" :routes="[
            'admin.customer-types.*',
            'admin.customers*'
        ]">
            <x-sidebar-link 
                href="{{ route('admin.customer-types.index') }}" 
                :active="request()->routeIs('admin.customer-types.*')" style="margin-left: 0.8rem;">
                Customer Type
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('admin.customers.index') }}" 
                :active="request()->routeIs('admin.customers*')" style="margin-left: 0.8rem;">
                Customer List
            </x-sidebar-link>
        </x-sidebar-group>
    </div>

    <div style="margin-left: 1rem;">
        <x-sidebar-group title="Produk" :routes="[
            'admin.unit.*',
            'admin.kategori.*',
            'admin.products.*'
        ]">
            <x-sidebar-link 
                href="{{ route('admin.unit.index') }}" 
                :active="request()->routeIs('admin.unit.*')" style="margin-left: 0.8rem;">
                Unit
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('admin.kategori.index') }}" 
                :active="request()->routeIs('admin.kategori.*')" style="margin-left: 0.8rem;">
                Categories
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('admin.products.index') }}" 
                :active="request()->routeIs('admin.products.*')" style="margin-left: 0.8rem;">
                Product List
            </x-sidebar-link>
        </x-sidebar-group>
    </div>

    <div style="margin-left: 1rem;">
        <x-sidebar-group title="Additional" :routes="[
            'admin.master-type-doc.*',
            'admin.mst_parameter.*'
        ]">
            <x-sidebar-link 
                href="{{ route('admin.master-type-doc.index') }}" 
                :active="request()->routeIs('admin.master-type-doc.*')" style="margin-left: 0.8rem;">
                Type Doc
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('admin.mst_parameter.index') }}" 
                :active="request()->routeIs('admin.mst_parameter.*')" style="margin-left: 0.8rem;">
                Parameter
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('admin.pipeline_pf.index') }}" 
                :active="request()->routeIs('admin.pipeline_pf.*')" style="margin-left: 0.8rem;">
                Pipeline PF
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('admin.pipeline_stage.index') }}" 
                :active="request()->routeIs('admin.pipeline_stage.*')" style="margin-left: 0.8rem;">
                Pipeline Stage
            </x-sidebar-link>
        </x-sidebar-group>
    </div>
</x-sidebar-group>

{{-- TRANSAKSI --}}
<x-sidebar-group title="Activation" :routes="[
    'admin.projects.*',
    'admin.pipeline.*',
    'admin.penawaran.*',
    'admin.sales-orders.*',
    'admin.item-requests.*'
]">
    <x-sidebar-link 
        href="{{ route('admin.projects.index') }}"
        :active="request()->routeIs('admin.projects.*')" style="margin-left: 1rem;">
        Project Register
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('admin.pipeline.index') }}"
        :active="request()->routeIs('admin.pipeline.*')" style="margin-left: 1rem;">
        Pipeline
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('admin.penawaran.index') }}"
        :active="request()->routeIs('admin.penawaran.*')" style="margin-left: 1rem;">
        Penawaran
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('admin.sales-orders.index') }}"
        :active="request()->routeIs('admin.sales-orders.*')" style="margin-left: 1rem;">
        Sales Order
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('admin.item-requests.index') }}"
        :active="request()->routeIs('admin.item-requests.*')" style="margin-left: 1rem;">
        Item Request
    </x-sidebar-link>
      <x-sidebar-link 
        href="{{ route('order-sales-tracking.index') }}"
        :active="request()->routeIs('order-sales-tracking.*')" 
        style="margin-left: 1rem;">
        Order dan Sales Tracking
    </x-sidebar-link>
</x-sidebar-group>

{{-- LAPORAN --}}
<x-sidebar-group title="Reward" :routes="[
    'admin.reports.bonus.*',
    'admin.reports.extra-bonus.*'
]">
    <x-sidebar-link 
        href="{{ route('admin.reports.bonus.index') }}"
        :active="request()->routeIs('admin.reports.bonus.*')" style="margin-left: 1rem;">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
            </svg>
            Bonus
        </div>
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('admin.reports.extra-bonus.index') }}"
        :active="request()->routeIs('admin.reports.extra-bonus.*')" style="margin-left: 1rem;">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Extra Bonus
        </div>
    </x-sidebar-link>
</x-sidebar-group>

         <x-sidebar-link 
                :
                href="https://drive.google.com/drive/folders/1mzbEHpScIXjFv_JLm-ghRUGg0Cj8tt5Z?usp=sharing" target="_blank">
                Supporting
            </x-sidebar-link>

        {{-- MANAJEMEN USER --}}
        <x-sidebar-group title="Manajemen User" :routes="[
'admin.users.*'
]">
            <x-sidebar-link 
                href="{{ route('admin.users.index') }}"
                :active="request()->routeIs('admin.users.*')" style="margin-left: 1rem;">
                User
            </x-sidebar-link>
        </x-sidebar-group>

 <form method="POST" action="{{ route('logout') }}" id="logout-form">
    @csrf
    <x-sidebar-link :href="route('logout')"
        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
        class="flex items-center text-red-600 hover:text-red-800 hover:bg-red-50 transition-colors duration-200"
        style="color: #dc2626;">
        
        <!-- Icon Logout -->
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
        </svg>
        
        <span>{{ __('Log Out') }}</span>
    </x-sidebar-link>
</form>
        @endif

        {{-- ================= SBU KOORDINATOR ================= --}}
        @if(auth()->user()->isSbu())

        {{-- MASTER DATA SBU --}}
        <x-sidebar-group title="Identity" :routes="[
    'sbu.wilayah.*',
    'sbu.sbu.*',
    'sbu.customers.*',
    'partners.*',
            'sbu.partner-kecamatan.*',
            'sbu.products.*',
]">

          <x-sidebar-link style="margin-left: 1rem;"
        href="{{ route('sbu.wilayah.index') }}"
        :active="request()->routeIs('sbu.wilayah.*')">
        Wilayah
    </x-sidebar-link>
   @php
    $sbu = \App\Models\SbuKoordinator::find(auth()->user()->sbu_id);
    $sbuSlug = $sbu->slug ?? null;
@endphp

@if($sbuSlug)
    <x-sidebar-link style="margin-left: 1rem;"
        href="{{ route('sbu.sbu.show', $sbuSlug) }}"
        :active="request()->routeIs('sbu.sbu.show')">
        SBU Koordinator
    </x-sidebar-link>
@endif

            <div style="margin-left: 1rem;">
        <x-sidebar-group title="Partner" :routes="[
            'partners.*',
            'sbu.partner-kecamatan.*' ]">
             <x-sidebar-link 
                href="{{ route('partners.index') }}"
                :active="request()->routeIs('partners.*')" style="margin-left: 1rem;">
                Partner List
            </x-sidebar-link>
               <x-sidebar-link 
                href="{{ route('sbu.partner-kecamatan.index') }}"
                :active="request()->routeIs('sbu.partner-kecamatan.*')" style="margin-left: 1rem;">
                Partner Kecamatan
            </x-sidebar-link>
        </x-sidebar-group>
    </div>  
           <x-sidebar-link 
                href="{{ route('sbu.customers.index') }}" 
                :active="request()->routeIs('sbu.customers*')" style="margin-left: 1rem;">
                Customer
            </x-sidebar-link>
            
            <x-sidebar-link 
                href="{{ route('sbu.products.index') }}" 
                :active="request()->routeIs('sbu.products.*')" style="margin-left: 1rem;">
                Produk
            </x-sidebar-link>
        </x-sidebar-group>

        {{-- TRANSAKSI SBU --}}
        <x-sidebar-group title="Activation" :routes="[
            'sbu.pipeline.*',
            'sbu.penawaran.*',
            'sbu.sales-orders.*',
            'sbu.item-request.*',
            'sbu.partner-kecamatan.*' ]">
             <x-sidebar-link 
                href="{{ route('sbu.pipeline.index') }}"
                :active="request()->routeIs('sbu.pipeline.*')" style="margin-left: 1rem;">
                Pipeline
            </x-sidebar-link>
             <x-sidebar-link 
               href="{{ route('sbu.penawaran.index') }}"
               :active="request()->routeIs('sbu.penawaran.*')" style="margin-left: 1rem;">
               Penawaran
           </x-sidebar-link>
            @if(Route::has('sbu.sales-orders.index'))
            <x-sidebar-link 
                href="{{ route('sbu.sales-orders.index') }}"
                :active="request()->routeIs('sbu.sales-orders.*')" style="margin-left: 1rem;">
                Sales Order (Read Only)
            </x-sidebar-link>
            @endif

            <x-sidebar-link 
                href="{{ route('sbu.item-requests.index') }}"
                :active="request()->routeIs('sbu.item-requests.*')" style="margin-left: 1rem;">
                Item Request (Read Only)
            </x-sidebar-link>
               <x-sidebar-link 
        href="{{ route('order-sales-tracking.index') }}"
        :active="request()->routeIs('order-sales-tracking.*')" 
        style="margin-left: 1rem;">
        Order dan Sales Tracking
    </x-sidebar-link>
        </x-sidebar-group>

        {{-- LAPORAN SBU --}}
        <x-sidebar-group title="Reward">
            <x-sidebar-link 
                href="{{ route('sbu.reports.bonus.index') }}"
                :active="request()->routeIs('sbu.reports.bonus.*')" style="margin-left: 1rem;">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                    </svg>
                    Bonus
                </div>
            </x-sidebar-link>
            <x-sidebar-link 
                href="{{ route('sbu.reports.extra-bonus.index') }}"
                :active="request()->routeIs('sbu.reports.extra-bonus.*')" style="margin-left: 1rem;">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Extra Bonus
                </div>
            </x-sidebar-link>
        </x-sidebar-group>
         <x-sidebar-link 
                :
                href="https://drive.google.com/drive/folders/1mzbEHpScIXjFv_JLm-ghRUGg0Cj8tt5Z?usp=sharing" target="_blank">
                Supporting
            </x-sidebar-link>

            <form method="POST" action="{{ route('logout') }}" id="logout-form">
    @csrf
    <x-sidebar-link :href="route('logout')"
        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
        class="flex items-center text-red-600 hover:text-red-800 hover:bg-red-50 transition-colors duration-200"
        style="color: #dc2626;">
        
        <!-- Icon Logout -->
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
        </svg>
        
        <span>{{ __('Log Out') }}</span>
    </x-sidebar-link>
</form>

        @endif 

        {{-- ================= PARTNER ================= --}}
        @if(auth()->user()->isPartner())

        {{-- MASTER DATA PARTNER --}}
<x-sidebar-group title="Identity" :routes="[
'partners.show',
    'partnership.partner-kecamatan.*',
    'partnership.products.*', 
    'partnership.customers.*',
    'partnership.wilayah.*'
]">

 <x-sidebar-link style="margin-left: 1rem;"
        href="{{ route('partnership.wilayah.index') }}"
        :active="request()->routeIs('partnership.wilayah.*')">
        Wilayah
    </x-sidebar-link>
   @php
    $user = Auth::user();
    $partner = $user->partner; // Ambil object partner
    $partnerSlug = $partner->slug ?? null; // Ambil slug
@endphp

@if($partnerSlug)
    <x-sidebar-link 
        href="{{ route('partners.show', $partnerSlug) }}"
        :active="request()->routeIs('partners.show')" 
        style="margin-left: 1rem;">
        Partner
    </x-sidebar-link>
@endif
    <x-sidebar-link 
        href="{{ route('partnership.partner-kecamatan.index') }}"
        :active="request()->routeIs('partnership.partner-kecamatan.*')" 
        style="margin-left: 1rem;">
        Partner Kecamatan
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('partnership.customers.index') }}"
        :active="request()->routeIs('partnership.customers.*')" 
        style="margin-left: 1rem;">
        Customer
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('partnership.products.index') }}"
        :active="request()->routeIs('partnership.products.*')" 
        style="margin-left: 1rem;">
        Produk
    </x-sidebar-link>
</x-sidebar-group>

{{-- TRANSAKSI PARTNER --}}
<x-sidebar-group title="Activation" :routes="[
    'partnership.pipeline.*',
    'penawaran.*',
    'partnership.sales-orders.*',
    'partnership.item-requests.*'
]">
    <x-sidebar-link 
        href="{{ route('partnership.pipeline.index') }}"
        :active="request()->routeIs('partnership.pipeline.*')" 
        style="margin-left: 1rem;">
        Pipeline
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('penawaran.index') }}"
        :active="request()->routeIs('penawaran.*')" 
        style="margin-left: 1rem;">
        Penawaran
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('partnership.sales-orders.index') }}"
        :active="request()->routeIs('partnership.sales-orders.*')" 
        style="margin-left: 1rem;">
        Sales Order
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('partnership.item-requests.index') }}"
        :active="request()->routeIs('partnership.item-requests.*')" 
        style="margin-left: 1rem;">
        Item Request
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('order-sales-tracking.index') }}"
        :active="request()->routeIs('order-sales-tracking.*')" 
        style="margin-left: 1rem;">
        Order dan Sales Tracking
    </x-sidebar-link>
</x-sidebar-group>

{{-- LAPORAN PARTNER --}}
<x-sidebar-group title="Reward" :routes="[
    'partnership.reports.bonus.*',
    'partnership.reports.extra-bonus.*'
]">
    <x-sidebar-link 
        href="{{ route('partnership.reports.bonus.index') }}"
        :active="request()->routeIs('partnership.reports.bonus.*')" 
        style="margin-left: 1rem;">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
            </svg>
            Bonus
        </div>
    </x-sidebar-link>
    <x-sidebar-link 
        href="{{ route('partnership.reports.extra-bonus.index') }}"
        :active="request()->routeIs('partnership.reports.extra-bonus.*')" 
        style="margin-left: 1rem;">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Extra Bonus
        </div>
    </x-sidebar-link>
</x-sidebar-group>
        <x-sidebar-link 
                :
                href="https://drive.google.com/drive/folders/1mzbEHpScIXjFv_JLm-ghRUGg0Cj8tt5Z?usp=sharing">
                Supporting
            </x-sidebar-link>
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
    @csrf
    <x-sidebar-link :href="route('logout')"
        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
        class="flex items-center text-red-600 hover:text-red-800 hover:bg-red-50 transition-colors duration-200"
        style="color: #dc2626;">
        
        <!-- Icon Logout -->
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
        </svg>
        
        <span>{{ __('Log Out') }}</span>
    </x-sidebar-link>
</form>

        @endif

          {{-- ================= Admin Proyek ================= --}}
        @if(auth()->user()->isAdminProyek())
<x-sidebar-group title="Identity" :routes="[
    'admin-proyek.wilayah.*',
    'admin-proyek.sbu.*',
    'partners.*',
    'admin-proyek.products.*',
]">
    {{-- Menu langsung di bawah Identity --}}
    <x-sidebar-link style="margin-left: 1rem;"
        href="{{ route('admin-proyek.wilayah.index') }}"
        :active="request()->routeIs('admin-proyek.wilayah.*')">
        Wilayah
    </x-sidebar-link>

    <x-sidebar-link style="margin-left: 1rem;"
        href="{{ route('admin-proyek.sbu.index') }}"
        :active="request()->routeIs('admin-proyek.sbu.*')">
        SBU Koordinator
    </x-sidebar-link>
    
  
      <x-sidebar-link 
                href="{{ route('admin-proyek.products.index') }}" 
                :active="request()->routeIs('admin-proyek.products.*')" style="margin-left: 1rem;">
                Product List
            </x-sidebar-link>
</x-sidebar-group>

{{-- TRANSAKSI --}}
<x-sidebar-group title="Activation" :routes="[
    'admin-proyek.projects.*'
]">
     <x-sidebar-link 
                href="{{ route('admin-proyek.projects.index') }}"
                :active="request()->routeIs('projects.index.*')" style="margin-left: 1rem;">
              Project Register
            </x-sidebar-link>
</x-sidebar-group>

<form method="POST" action="{{ route('logout') }}" id="logout-form">
    @csrf
    <x-sidebar-link :href="route('logout')"
        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
        class="flex items-center text-red-600 hover:text-red-800 hover:bg-red-50 transition-colors duration-200"
        style="color: #dc2626;">
        
        <!-- Icon Logout -->
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
        </svg>
        
        <span>{{ __('Log Out') }}</span>
    </x-sidebar-link>
</form>

        @endif

    </nav>
</div>