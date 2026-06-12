{{-- Sidebar Component - White Gradient Modern --}}
<div id="sidebar" 
     class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-white via-gray-50 to-gray-100 flex flex-col shadow-xl transform transition-transform duration-300 ease-in-out md:relative md:translate-x-0 -translate-x-full border-r border-gray-200">
    
    {{-- Tombol Close untuk Mobile --}}
    <div class="absolute top-4 right-4 md:hidden">
        <button id="closeSidebarBtn" 
                class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 transition-all duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    {{-- USER HEADER --}}
    <div class="relative mt-8 mb-6 mx-4 p-4 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-2xl border border-indigo-100 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="relative">
                <img class="h-12 w-12 rounded-full border-2 border-indigo-300 object-cover shadow-md"
                    src="{{ Auth::user()->profile_photo_url 
                        ?? 'https://www.gravatar.com/avatar/' . md5(Auth::user()->email) . '?d=mp' }}">
                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></div>
            </div>
            <div class="flex-1 truncate">
                <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500">{{ str_replace('_', ' ', Auth::user()->role) }}</p>
            </div>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <nav class="flex-1 overflow-y-auto px-3 py-2 space-y-1">
        
        {{-- DASHBOARD (PER ROLE) --}}
        @if(auth()->user()->isAdmin())
            <x-sidebar-link 
                :active="request()->routeIs('admin.dashboard')" 
                href="{{ route('admin.dashboard') }}"
                icon="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                Dashboard
            </x-sidebar-link>
        @elseif(auth()->user()->isSbu())
            <x-sidebar-link 
                :active="request()->routeIs('sbu.dashboard')" 
                href="{{ route('sbu.dashboard') }}"
                icon="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                Dashboard
            </x-sidebar-link>
        @elseif(auth()->user()->isPartner())
            <x-sidebar-link 
                :active="request()->routeIs('partnership.dashboard')" 
                href="{{ route('partnership.dashboard') }}"
                icon="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                Dashboard
            </x-sidebar-link>
        @elseif(auth()->user()->isAdminProyek())
            <x-sidebar-link 
                :active="request()->routeIs('dashboard')" 
                href="{{ route('dashboard') }}"
                icon="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                Dashboard
            </x-sidebar-link>
        @endif

        {{-- ================= ADMIN PUSAT ================= --}}
        @if(auth()->user()->isAdmin())
        <div class="pt-4">
            <x-sidebar-group title="Identity" icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                
                {{-- Level 1: Indentasi 0 --}}
                <x-sidebar-link href="{{ route('admin.wilayah.index') }}" :active="request()->routeIs('admin.wilayah.*')" marginLeft="0.5rem">Wilayah</x-sidebar-link>
                <x-sidebar-link href="{{ route('admin.sbu.index') }}" :active="request()->routeIs('admin.sbu.*')" marginLeft="0.5rem">SBU Koordinator</x-sidebar-link>
                
                {{-- Level 2: Partner Group dengan indentasi --}}
                <x-sidebar-group title="Partner" marginLeft="0.5rem">
                    <x-sidebar-link href="{{ route('admin.master-keanggotaan.index') }}" :active="request()->routeIs('admin.master-keanggotaan.*')" marginLeft="0">Keanggotaan</x-sidebar-link>
                    <x-sidebar-link href="{{ route('partners.index') }}" :active="request()->routeIs('partners.*')" marginLeft="0">Partner List</x-sidebar-link>
                    <x-sidebar-link href="{{ route('admin.partner-kecamatan.index') }}" :active="request()->routeIs('admin.partner-kecamatan.*')" marginLeft="0">Partner Kecamatan</x-sidebar-link>
                </x-sidebar-group>
                
                {{-- Level 2: Customer Group dengan indentasi --}}
                <x-sidebar-group title="Customer" marginLeft="0.5rem">
                    <x-sidebar-link href="{{ route('admin.customer-types.index') }}" :active="request()->routeIs('admin.customer-types.*')" marginLeft="0">Customer Type</x-sidebar-link>
                    <x-sidebar-link href="{{ route('admin.customers.index') }}" :active="request()->routeIs('admin.customers*')" marginLeft="0">Customer List</x-sidebar-link>
                </x-sidebar-group>
                
                {{-- Level 2: Produk Group dengan indentasi --}}
                <x-sidebar-group title="Produk" marginLeft="0.5rem">
                    <x-sidebar-link href="{{ route('admin.unit.index') }}" :active="request()->routeIs('admin.unit.*')" marginLeft="0">Unit</x-sidebar-link>
                    <x-sidebar-link href="{{ route('admin.kategori.index') }}" :active="request()->routeIs('admin.kategori.*')" marginLeft="0">Categories</x-sidebar-link>
                    <x-sidebar-link href="{{ route('admin.products.index') }}" :active="request()->routeIs('admin.products.*')" marginLeft="0">Product List</x-sidebar-link>
                </x-sidebar-group>
                
                {{-- Level 2: Additional Group dengan indentasi --}}
                <x-sidebar-group title="Additional" marginLeft="0.5rem">
                    <x-sidebar-link href="{{ route('admin.master-type-doc.index') }}" :active="request()->routeIs('admin.master-type-doc.*')" marginLeft="0">Type Doc</x-sidebar-link>
                    <x-sidebar-link href="{{ route('admin.mst_parameter.index') }}" :active="request()->routeIs('admin.mst_parameter.*')" marginLeft="0">Parameter</x-sidebar-link>
                    <x-sidebar-link href="{{ route('admin.pipeline_pf.index') }}" :active="request()->routeIs('admin.pipeline_pf.*')" marginLeft="0">Pipeline PF</x-sidebar-link>
                    <x-sidebar-link href="{{ route('admin.pipeline_stage.index') }}" :active="request()->routeIs('admin.pipeline_stage.*')" marginLeft="0">Pipeline Stage</x-sidebar-link>
                    <x-sidebar-link href="{{ route('perhitungan-luas.index') }}" :active="request()->routeIs('perhitungan-luas.*')" marginLeft="0">Perhitungan Luas</x-sidebar-link>
                </x-sidebar-group>
            </x-sidebar-group>

            {{-- Activation Group --}}
            <x-sidebar-group title="Activation" icon="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                <x-sidebar-link href="{{ route('admin.projects.index') }}" :active="request()->routeIs('admin.projects.*')" marginLeft="0.5rem">Project Register</x-sidebar-link>
                <x-sidebar-link href="{{ route('admin.pipeline.index') }}" :active="request()->routeIs('admin.pipeline.*')" marginLeft="0.5rem">Project List</x-sidebar-link>
                <x-sidebar-link href="{{ route('admin.penawaran.index') }}" :active="request()->routeIs('admin.penawaran.*')" marginLeft="0.5rem">Penawaran</x-sidebar-link>
                <x-sidebar-link href="{{ route('admin.sales-orders.index') }}" :active="request()->routeIs('admin.sales-orders.*')" marginLeft="0.5rem">Sales Order</x-sidebar-link>
                <x-sidebar-link href="{{ route('admin.item-requests.index') }}" :active="request()->routeIs('admin.item-requests.*')" marginLeft="0.5rem">Item Request</x-sidebar-link>
                <x-sidebar-link href="{{ route('order-sales-tracking.index') }}" :active="request()->routeIs('order-sales-tracking.*')" marginLeft="0.5rem">Order & Sales Tracking</x-sidebar-link>
            </x-sidebar-group>

            {{-- Reward Group --}}
            <x-sidebar-group title="Reward" icon="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                <x-sidebar-link href="{{ route('admin.reports.bonus.index') }}" :active="request()->routeIs('admin.reports.bonus.*')" marginLeft="0.5rem">Bonus</x-sidebar-link>
                <x-sidebar-link href="{{ route('admin.reports.extra-bonus.index') }}" :active="request()->routeIs('admin.reports.extra-bonus.*')" marginLeft="0.5rem">Extra Bonus</x-sidebar-link>
            </x-sidebar-group>

            {{-- Supporting Link --}}
            <x-sidebar-link href="https://drive.google.com/drive/folders/1mzbEHpScIXjFv_JLm-ghRUGg0Cj8tt5Z?usp=sharing" target="_blank" 
                icon="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                marginLeft="0">
                Supporting
            </x-sidebar-link>

            {{-- Manajemen User Group --}}
            <x-sidebar-group title="Manajemen User" icon="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                <x-sidebar-link href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')" marginLeft="0.5rem">User</x-sidebar-link>
            </x-sidebar-group>
        </div>
        @endif

        {{-- ================= SBU KOORDINATOR ================= --}}
        @if(auth()->user()->isSbu())
        <div class="pt-4">
            <x-sidebar-group title="Identity" icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                <x-sidebar-link href="{{ route('sbu.wilayah.index') }}" :active="request()->routeIs('sbu.wilayah.*')" marginLeft="0.5rem">Wilayah</x-sidebar-link>
                @php $sbu = \App\Models\SbuKoordinator::find(auth()->user()->sbu_id); $sbuSlug = $sbu->slug ?? null; @endphp
                @if($sbuSlug)
                <x-sidebar-link href="{{ route('sbu.sbu.show', $sbuSlug) }}" :active="request()->routeIs('sbu.sbu.show')" marginLeft="0.5rem">SBU Koordinator</x-sidebar-link>
                @endif
                
                <x-sidebar-group title="Partner" marginLeft="0.5rem">
                    <x-sidebar-link href="{{ route('partners.index') }}" :active="request()->routeIs('partners.*')" marginLeft="0">Partner List</x-sidebar-link>
                    <x-sidebar-link href="{{ route('sbu.partner-kecamatan.index') }}" :active="request()->routeIs('sbu.partner-kecamatan.*')" marginLeft="0">Partner Kecamatan</x-sidebar-link>
                </x-sidebar-group>
                
                <x-sidebar-link href="{{ route('sbu.customers.index') }}" :active="request()->routeIs('sbu.customers*')" marginLeft="0.5rem">Customer</x-sidebar-link>
                <x-sidebar-link href="{{ route('sbu.products.index') }}" :active="request()->routeIs('sbu.products.*')" marginLeft="0.5rem">Produk</x-sidebar-link>
            </x-sidebar-group>

            <x-sidebar-group title="Activation" icon="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                <x-sidebar-link href="{{ route('sbu.pipeline.index') }}" :active="request()->routeIs('sbu.pipeline.*')" marginLeft="0.5rem">Project List</x-sidebar-link>
                <x-sidebar-link href="{{ route('sbu.penawaran.index') }}" :active="request()->routeIs('sbu.penawaran.*')" marginLeft="0.5rem">Penawaran</x-sidebar-link>
                @if(Route::has('sbu.sales-orders.index'))
                <x-sidebar-link href="{{ route('sbu.sales-orders.index') }}" :active="request()->routeIs('sbu.sales-orders.*')" marginLeft="0.5rem">Sales Order</x-sidebar-link>
                @endif
                <x-sidebar-link href="{{ route('sbu.item-requests.index') }}" :active="request()->routeIs('sbu.item-requests.*')" marginLeft="0.5rem">Item Request</x-sidebar-link>
                <x-sidebar-link href="{{ route('order-sales-tracking.index') }}" :active="request()->routeIs('order-sales-tracking.*')" marginLeft="0.5rem">Order & Sales Tracking</x-sidebar-link>
            </x-sidebar-group>

            <x-sidebar-group title="Reward" icon="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                <x-sidebar-link href="{{ route('sbu.reports.bonus.index') }}" :active="request()->routeIs('sbu.reports.bonus.*')" marginLeft="0.5rem">Bonus</x-sidebar-link>
                <x-sidebar-link href="{{ route('sbu.reports.extra-bonus.index') }}" :active="request()->routeIs('sbu.reports.extra-bonus.*')" marginLeft="0.5rem">Extra Bonus</x-sidebar-link>
            </x-sidebar-group>

            <x-sidebar-link href="https://drive.google.com/drive/folders/1mzbEHpScIXjFv_JLm-ghRUGg0Cj8tt5Z?usp=sharing" target="_blank" 
                icon="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                marginLeft="0">
                Supporting
            </x-sidebar-link>
        </div>
        @endif

            {{-- ================= PARTNER ================= --}}
@if(auth()->user()->isPartner())
<div class="pt-4">
    {{-- Identity Group --}}
    <x-sidebar-group title="Identity" icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
        <x-sidebar-link href="{{ route('partnership.wilayah.index') }}" :active="request()->routeIs('partnership.wilayah.*')" marginLeft="0.5rem">Wilayah</x-sidebar-link>
        
        {{-- Partner Menu --}}
        <x-sidebar-group title="Partner" marginLeft="0.5rem">
 @php
    $user = Auth::user();
    $partner = $user->partner;
    $partnerSlug = $partner->slug ?? null;
@endphp

<x-sidebar-link href="{{ route('partners.show', $partnerSlug) }}" 
                :active="request()->routeIs('partners.show')" 
                marginLeft="1rem">
    Partner
</x-sidebar-link>
            <x-sidebar-link href="{{ route('partnership.partner-kecamatan.index') }}" :active="request()->routeIs('partnership.partner-kecamatan.*')" marginLeft="1rem">Partner Kecamatan</x-sidebar-link>
        </x-sidebar-group>
        
        <x-sidebar-link href="{{ route('partnership.customers.index') }}" :active="request()->routeIs('partnership.customers.*')" marginLeft="0.5rem">Customer</x-sidebar-link>
        <x-sidebar-link href="{{ route('partnership.products.index') }}" :active="request()->routeIs('partnership.products.*')" marginLeft="0.5rem">Produk</x-sidebar-link>
    </x-sidebar-group>

    {{-- Activation Group --}}
    <x-sidebar-group title="Activation" icon="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
        <x-sidebar-link href="{{ route('partnership.pipeline.index') }}" :active="request()->routeIs('partnership.pipeline.*')" marginLeft="0.5rem">Project List</x-sidebar-link>
        <x-sidebar-link href="{{ route('penawaran.index') }}" :active="request()->routeIs('penawaran.*')" marginLeft="0.5rem">Penawaran</x-sidebar-link>
        <x-sidebar-link href="{{ route('partnership.sales-orders.index') }}" :active="request()->routeIs('partnership.sales-orders.*')" marginLeft="0.5rem">Sales Order</x-sidebar-link>
        <x-sidebar-link href="{{ route('partnership.item-requests.index') }}" :active="request()->routeIs('partnership.item-requests.*')" marginLeft="0.5rem">Item Request</x-sidebar-link>
        <x-sidebar-link href="{{ route('order-sales-tracking.index') }}" :active="request()->routeIs('order-sales-tracking.*')" marginLeft="0.5rem">Order & Sales Tracking</x-sidebar-link>
    </x-sidebar-group>

    {{-- Reward Group --}}
    <x-sidebar-group title="Reward" icon="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
        <x-sidebar-link href="{{ route('partnership.reports.bonus.index') }}" :active="request()->routeIs('partnership.reports.bonus.*')" marginLeft="0.5rem">Bonus</x-sidebar-link>
        <x-sidebar-link href="{{ route('partnership.reports.extra-bonus.index') }}" :active="request()->routeIs('partnership.reports.extra-bonus.*')" marginLeft="0.5rem">Extra Bonus</x-sidebar-link>
    </x-sidebar-group>

    {{-- Supporting Link --}}
    <x-sidebar-link href="https://drive.google.com/drive/folders/1mzbEHpScIXjFv_JLm-ghRUGg0Cj8tt5Z?usp=sharing" target="_blank" 
        icon="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
        marginLeft="0">
        Supporting
    </x-sidebar-link>
        </div>
        @endif

        {{-- ================= ADMIN PROYEK ================= --}}
@if(auth()->user()->isAdminProyek())
<div class="pt-4">
    {{-- Identity Group --}}
    <x-sidebar-group title="Identity" icon="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
        <x-sidebar-link href="{{ route('admin-proyek.wilayah.index') }}" :active="request()->routeIs('admin-proyek.wilayah.*')" marginLeft="0.5rem">
            Wilayah
        </x-sidebar-link>
        
        <x-sidebar-link href="{{ route('admin-proyek.sbu.index') }}" :active="request()->routeIs('admin-proyek.sbu.*')" marginLeft="0.5rem">
            SBU Koordinator
        </x-sidebar-link>
        
        <x-sidebar-link href="{{ route('admin-proyek.products.index') }}" :active="request()->routeIs('admin-proyek.products.*')" marginLeft="0.5rem">
            Produk
        </x-sidebar-link>
    </x-sidebar-group>

    {{-- Activation Group --}}
    <x-sidebar-group title="Activation" icon="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
        <x-sidebar-link href="{{ route('admin-proyek.projects.index') }}" :active="request()->routeIs('admin-proyek.projects.*')" marginLeft="0.5rem">
            Project Register
        </x-sidebar-link>
    </x-sidebar-group>
</div>
@endif

        {{-- LOGOUT BUTTON --}}
        <div class="pt-4 pb-6 mt-auto border-t border-gray-200">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" 
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-xl transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </nav>
</div>