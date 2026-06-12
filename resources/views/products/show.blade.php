<style>
    /* Modal for photo detail */
    .photo-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        cursor: pointer;
    }

    .photo-modal-content {
        position: relative;
        margin: auto;
        padding: 10px sm:20px;
        width: 95%;
        max-width: 1200px;
        top: 50%;
        transform: translateY(-50%);
    }

    .photo-modal-img {
        width: 100%;
        height: auto;
        max-height: 85vh;
        object-fit: contain;
        border-radius: 8px;
    }

    .photo-modal-close {
        position: absolute;
        top: 10px sm:20px;
        right: 15px sm:35px;
        color: #fff;
        font-size: 30px sm:40px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        z-index: 10000;
    }

    .photo-modal-close:hover {
        color: #ef4444;
    }

    /* Mobile optimizations */
    @media (max-width: 640px) {
        .prose {
            font-size: 0.875rem;
        }
        .photo-modal-close {
            font-size: 30px;
            top: 10px;
            right: 15px;
        }
    }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                        {{ __('Detail Produk') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Informasi lengkap produk</p>
                </div>
            </div>
            @php
                $isAdminPusat = auth()->user()->hasRole('admin_pusat') || auth()->user()->role === 'admin_pusat';
            @endphp
        </div>
    </x-slot>

    <div class="py-4 sm:py-8 px-3 sm:px-4">
        <div class="max-w-7xl mx-auto">
            
            {{-- Breadcrumb --}}
            <nav class="flex mb-4 sm:mb-6 text-xs sm:text-sm text-gray-500 overflow-x-auto">
                <a href="{{ route('products.index') }}" class="hover:text-blue-600 transition whitespace-nowrap">Produk</a>
                <span class="mx-1 sm:mx-2">/</span>
                <span class="text-gray-800 font-medium truncate">{{ $product->nama_produk }}</span>
            </nav>

            {{-- Main Card --}}
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl overflow-hidden">
                
                {{-- Header Card dengan Gradient --}}
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-4 sm:px-6 py-3 sm:py-4">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                        <div class="flex-1">
                            <h3 class="text-white text-base sm:text-xl font-bold break-words">
                                Detail Produk | 
                                <span class="text-white font-mono text-xs sm:text-sm">{{ $product->kode_produk }}</span>
                            </h3>
                            <p class="text-blue-100 text-xs sm:text-sm mt-1 hidden sm:block">Informasi lengkap tentang produk</p>
                        </div>
                        <div class="bg-white/20 backdrop-blur rounded-lg sm:rounded-xl px-3 sm:px-4 py-1.5 sm:py-2 w-full sm:w-auto">
                            <div class="flex gap-2 justify-end">
                                @if($isAdminPusat)
                                    <a href="{{ route('products.edit', $product) }}" 
                                       class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1 sm:gap-2 px-2 sm:px-4 py-1 sm:py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-medium transition-all shadow-sm hover:shadow-md">
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.586 2.586a2 2 0 112.828 2.828L11 15l-4 1 1-4 10.586-10.414z"/>
                                        </svg>
                                        <span class="hidden sm:inline">Edit Produk</span>
                                        <span class="sm:hidden">Edit</span>
                                    </a>
                                @endif
                                
                                <a href="{{ route('products.index') }}" 
                                   class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1 sm:gap-2 px-2 sm:px-4 py-1 sm:py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg sm:rounded-xl text-xs sm:text-sm font-medium transition-all shadow-sm hover:shadow-md">
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                    </svg>
                                    <span class="hidden sm:inline">Kembali</span>
                                    <span class="sm:hidden">Back</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div class="p-4 sm:p-6">
                    
                    {{-- Grid 2 Kolom --}}
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-8">
                        
                        {{-- KOLOM KIRI --}}
                        <div class="space-y-4 sm:space-y-5">
                            {{-- Kode Produk --}}
                            <div class="group">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
                                    📋 Kode Produk
                                </label>
                                <div class="bg-gradient-to-r from-gray-50 to-white p-2 sm:p-3 rounded-lg sm:rounded-xl border border-gray-200 font-mono text-xs sm:text-sm text-gray-800 break-all">
                                    {{ $product->kode_produk }}
                                </div>
                            </div>

                            {{-- Nama Produk --}}
                            <div class="group">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
                                    🏷️ Nama Produk
                                </label>
                                <div class="bg-gradient-to-r from-gray-50 to-white p-2 sm:p-3 rounded-lg sm:rounded-xl border border-gray-200 text-gray-800 font-medium break-words">
                                    {{ $product->nama_produk }}
                                </div>
                            </div>

                            {{-- Tipe Produk --}}
                            <div class="group">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
                                    🔖 Tipe Produk
                                </label>
                                <div class="inline-flex px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg sm:rounded-xl text-xs sm:text-sm font-semibold
                                    {{ $product->tipe_produk === 'main' ? 'bg-blue-100 text-blue-700' : ($product->tipe_produk === 'accessory' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700') }}">
                                    {{ ucfirst($product->tipe_produk) }}
                                </div>
                            </div>

                         {{-- Kategori (Multiple) --}}
<div class="group">
    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
        📂 Kategori
    </label>
    <div class="bg-gradient-to-r from-gray-50 to-white p-2 sm:p-3 rounded-lg sm:rounded-xl border border-gray-200">
        <div class="flex flex-wrap gap-1.5">
            @forelse($product->categories as $category)
                <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">
                    {{ $category->category_name }}
                </span>
            @empty
                <span class="text-gray-400 text-sm">-</span>
            @endforelse
        </div>
    </div>
</div>

                            {{-- Unit --}}
                            <div class="group">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
                                    📦 Unit
                                </label>
                                <div class="bg-gradient-to-r from-gray-50 to-white p-2 sm:p-3 rounded-lg sm:rounded-xl border border-gray-200 text-gray-800">
                                    {{ $product->unitData->unit_name ?? '-' }}
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN --}}
                        <div class="space-y-4 sm:space-y-5">
                            {{-- Harga Price List --}}
                            <div class="group">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
                                    💰 Harga Price List
                                </label>
                                <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-2 sm:p-3 rounded-lg sm:rounded-xl border border-green-200">
                                    <span class="text-base sm:text-2xl font-bold text-green-700 break-words">
                                        Rp {{ number_format($product->harga_price_list, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Harga Pokok Pembelian --}}
                            <div class="group">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
                                    🏭 Harga Pokok Pembelian (HPP)
                                </label>
                                <div class="bg-gradient-to-r from-orange-50 to-amber-50 p-2 sm:p-3 rounded-lg sm:rounded-xl border border-orange-200">
                                    <span class="text-sm sm:text-xl font-bold text-orange-700 break-words">
                                        Rp {{ number_format($product->harga_pokok_pembelian, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Margin --}}
                            <div class="group">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
                                    📈 Margin Keuntungan
                                </label>
                                <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-2 sm:p-3 rounded-lg sm:rounded-xl border border-purple-200">
                                    @php
                                        $margin = $product->harga_price_list - $product->harga_pokok_pembelian;
                                        $marginPersen = $product->harga_pokok_pembelian > 0 ? ($margin / $product->harga_pokok_pembelian) * 100 : 0;
                                    @endphp
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <span class="text-base sm:text-xl font-bold text-purple-700 break-words">
                                            Rp {{ number_format($margin, 0, ',', '.') }}
                                        </span>
                                        <span class="inline-flex px-2 py-1 bg-purple-100 text-purple-700 rounded-lg text-xs sm:text-sm font-semibold self-start sm:self-auto">
                                            +{{ number_format($marginPersen, 1) }}%
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Foto Utama --}}
                            <div class="group">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
                                    📷 Foto Utama
                                </label>
                                <div class="bg-gray-50 rounded-lg sm:rounded-xl border border-gray-200 p-3 sm:p-4 flex justify-center" id="main-photo-container">
                                    @if($product->photo_produk)
                                        <div class="relative group">
                                            <img src="{{ asset('storage/'.$product->photo_produk) }}"
                                                 class="w-32 h-32 sm:w-48 sm:h-48 object-cover rounded-lg sm:rounded-xl shadow-md group-hover:opacity-90 transition-all duration-300">
                                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg sm:rounded-xl flex items-center justify-center gap-2">
                                                <button type="button"
                                                        onclick="openPhotoModal('{{ asset('storage/'.$product->photo_produk) }}')"
                                                        class="text-white text-xs sm:text-sm bg-white/20 backdrop-blur px-2 sm:px-3 py-1 rounded-lg hover:bg-white/30 transition">
                                                    Lihat
                                                </button>
                                                @if(auth()->user()->hasRole('admin_pusat') || auth()->user()->role === 'admin_pusat')
                                                    <button type="button"
                                                            id="delete-main-photo"
                                                            data-id="{{ $product->id }}"
                                                            class="text-white text-xs sm:text-sm bg-red-500/80 backdrop-blur px-2 sm:px-3 py-1 rounded-lg hover:bg-red-600 transition">
                                                        Hapus
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <div class="w-32 h-32 sm:w-48 sm:h-48 flex flex-col items-center justify-center bg-gray-100 rounded-lg sm:rounded-xl text-gray-400">
                                            <svg class="w-8 h-8 sm:w-12 sm:h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span class="text-xs sm:text-sm">No Image</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Foto Detail --}}
                    @if($product->photos && count($product->photos) > 0)
                        <div class="mt-6 sm:mt-8">
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2 sm:mb-3">
                                🖼️ Galeri Foto Detail
                            </label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4" id="detail-photos-container">
                                @foreach($product->photos as $photo)
                                    <div class="detail-photo-item group relative bg-gray-50 rounded-lg sm:rounded-xl border border-gray-200 p-1.5 sm:p-2 hover:shadow-lg transition-all">
                                        <img src="{{ asset('storage/'.$photo->photo_path) }}"
                                             class="w-full h-24 sm:h-32 object-cover rounded-lg cursor-pointer"
                                             onclick="openPhotoModal('{{ asset('storage/'.$photo->photo_path) }}')">
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg sm:rounded-xl flex items-center justify-center gap-2">
                                            <button type="button"
                                                    onclick="openPhotoModal('{{ asset('storage/'.$photo->photo_path) }}')"
                                                    class="text-white text-xs bg-white/20 backdrop-blur px-2 py-1 rounded-lg hover:bg-white/30 transition">
                                                Lihat
                                            </button>
                                            @if(auth()->user()->hasRole('admin_pusat') || auth()->user()->role === 'admin_pusat')
                                                <button type="button"
                                                        class="delete-detail-photo text-white text-xs bg-red-500/80 backdrop-blur px-2 py-1 rounded-lg hover:bg-red-600 transition"
                                                        data-id="{{ $photo->id }}">
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Spesifikasi & Deskripsi --}}
                    <div class="mt-6 sm:mt-8 grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        {{-- Spesifikasi --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
                                ⚙️ Spesifikasi Produk
                            </label>
                            <div class="bg-gray-50 p-3 sm:p-4 rounded-lg sm:rounded-xl border border-gray-200 text-gray-700 prose prose-sm max-w-none text-xs sm:text-sm break-words">
                                {!! nl2br(e($product->spesifikasi_produk ?? '-')) !!}
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1 sm:mb-2">
                                📝 Deskripsi Produk
                            </label>
                            <div class="bg-gray-50 p-3 sm:p-4 rounded-lg sm:rounded-xl border border-gray-200 text-gray-700 prose prose-sm max-w-none text-xs sm:text-sm break-words">
                                {!! nl2br(e($product->deskripsi_produk ?? '-')) !!}
                            </div>
                        </div>
                    </div>

                    {{-- Accessories & Services (untuk tipe main) --}}
                    @if($product->tipe_produk === 'main')
                        <div class="mt-6 sm:mt-8 space-y-4 sm:space-y-6">
                            
                            {{-- TABEL AKSESORIS --}}
                            <div class="bg-white rounded-lg sm:rounded-xl border border-gray-200 overflow-hidden shadow-sm">
                                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-3 sm:px-5 py-2 sm:py-3">
                                    <h3 class="font-semibold text-white text-xs sm:text-sm flex items-center gap-2">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 7h14M5 9h14M5 11h14M5 13h14M5 15h14M5 17h14M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                        </svg>
                                        Aksesoris
                                    </h3>
                                </div>
                                
                                <div class="overflow-x-auto">
                                    <table class="w-full text-xs sm:text-sm">
                                        <thead class="bg-gray-50">
                                            <tr class="border-b border-gray-200">
                                                <th class="text-left p-2 sm:p-3 font-semibold text-gray-600">Kode</th>
                                                <th class="text-left p-2 sm:p-3 font-semibold text-gray-600">Nama Produk</th>
                                                <th class="text-right p-2 sm:p-3 font-semibold text-gray-600">Price List</th>
                                                <th class="text-right p-2 sm:p-3 font-semibold text-gray-600">HPP</th>
                                                <th class="text-left p-2 sm:p-3 font-semibold text-gray-600">Unit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($accessories as $acc)
                                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                                    <td class="p-2 sm:p-3 font-mono text-gray-600 text-xs">{{ $acc->kode_produk }}</td>
                                                    <td class="p-2 sm:p-3 font-medium text-gray-800">{{ $acc->nama_produk }}</td>
                                                    <td class="p-2 sm:p-3 text-right text-green-600 font-semibold whitespace-nowrap">
                                                        Rp {{ number_format($acc->harga_price_list, 0, ',', '.') }}
                                                    </td>
                                                    <td class="p-2 sm:p-3 text-right text-orange-600 whitespace-nowrap">
                                                        Rp {{ number_format($acc->harga_pokok_pembelian, 0, ',', '.') }}
                                                    </td>
                                                  <td class="p-2 sm:p-3 text-gray-600">
    @php
        $unitName = $acc->unitData->unit_name ?? '-';
        if ($unitName == 'Meter Persegi') {
            $unitName = 'm²';
        }
    @endphp
    {{ $unitName }}
</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="p-6 sm:p-8 text-center text-gray-400">
                                                        <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                                        </svg>
                                                        <p class="text-xs sm:text-sm">Tidak ada aksesoris</p>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- TABEL SERVICES --}}
                            <div class="bg-white rounded-lg sm:rounded-xl border border-gray-200 overflow-hidden shadow-sm">
                                <div class="bg-gradient-to-r from-purple-500 to-indigo-600 px-3 sm:px-5 py-2 sm:py-3">
                                    <h3 class="font-semibold text-white text-xs sm:text-sm flex items-center gap-2">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        Services
                                    </h3>
                                </div>
                                
                                <div class="overflow-x-auto">
                                    <table class="w-full text-xs sm:text-sm">
                                        <thead class="bg-gray-50">
                                            <tr class="border-b border-gray-200">
                                                <th class="text-left p-2 sm:p-3 font-semibold text-gray-600">Kode</th>
                                                <th class="text-left p-2 sm:p-3 font-semibold text-gray-600">Nama Produk</th>
                                                <th class="text-right p-2 sm:p-3 font-semibold text-gray-600">Harga</th>
                                                <th class="text-right p-2 sm:p-3 font-semibold text-gray-600">HPP</th>
                                                <th class="text-left p-2 sm:p-3 font-semibold text-gray-600">Unit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($services as $srv)
                                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                                    <td class="p-2 sm:p-3 font-mono text-gray-600 text-xs">{{ $srv->kode_produk }}</td>
                                                    <td class="p-2 sm:p-3 font-medium text-gray-800">{{ $srv->nama_produk }}</td>
                                                    <td class="p-2 sm:p-3 text-right text-green-600 font-semibold whitespace-nowrap">
                                                        Rp {{ number_format($srv->harga_price_list, 0, ',', '.') }}
                                                    </td>
                                                    <td class="p-2 sm:p-3 text-right text-orange-600 whitespace-nowrap">
                                                        Rp {{ number_format($srv->harga_pokok_pembelian, 0, ',', '.') }}
                                                    </td>
                                                    <td class="p-2 sm:p-3 text-gray-600">{{ $srv->unitData->unit_name ?? '-' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="p-6 sm:p-8 text-center text-gray-400">
                                                        <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                                        </svg>
                                                        <p class="text-xs sm:text-sm">Tidak ada services</p>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    {{-- Modal Popup untuk Foto --}}
    <div id="photoModal" class="photo-modal" onclick="closePhotoModal()">
        <span class="photo-modal-close" onclick="closePhotoModal()">&times;</span>
        <div class="photo-modal-content">
            <img id="modalPhoto" class="photo-modal-img" src="">
        </div>
    </div>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    $(document).ready(function() {
        // Delete foto utama
        $('#delete-main-photo').on('click', function(e) {
            e.preventDefault();
            const photoId = $(this).data('id');
            
            Swal.fire({
                title: 'Hapus Foto?',
                text: "Foto utama akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("products.delete-photo", ":id") }}'.replace(':id', photoId),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}',
                            type: 'main'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Terhapus!', response.message, 'success');
                                $('#main-photo-container').html(`
                                    <div class="w-32 h-32 sm:w-48 sm:h-48 flex flex-col items-center justify-center bg-gray-100 rounded-lg sm:rounded-xl text-gray-400">
                                        <svg class="w-8 h-8 sm:w-12 sm:h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-xs sm:text-sm">No Image</span>
                                    </div>
                                `);
                            } else {
                                Swal.fire('Gagal!', response.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Terjadi kesalahan', 'error');
                        }
                    });
                }
            });
        });
        
        // Delete foto detail
        $(document).on('click', '.delete-detail-photo', function(e) {
            e.preventDefault();
            const photoId = $(this).data('id');
            const $row = $(this).closest('.detail-photo-item');
            
            Swal.fire({
                title: 'Hapus Foto?',
                text: "Foto detail akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("products.delete-photo", ":id") }}'.replace(':id', photoId),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}',
                            type: 'detail'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Terhapus!', response.message, 'success');
                                $row.fadeOut(300, function() { $(this).remove(); });
                                
                                if ($('.detail-photo-item').length === 0) {
                                    $('#detail-photos-container').html(`
                                        <div class="col-span-full text-center py-6 sm:py-8 text-gray-400">
                                            <svg class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <p class="text-xs sm:text-sm">Tidak ada foto detail</p>
                                        </div>
                                    `);
                                }
                            } else {
                                Swal.fire('Gagal!', response.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Terjadi kesalahan', 'error');
                        }
                    });
                }
            });
        });
    });
    
    // ===== MODAL FOTO =====
    function openPhotoModal(imageUrl) {
        const modal = document.getElementById('photoModal');
        const modalImg = document.getElementById('modalPhoto');
        modal.style.display = 'block';
        modalImg.src = imageUrl;
        document.body.style.overflow = 'hidden';
    }

    function closePhotoModal() {
        const modal = document.getElementById('photoModal');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Tutup dengan tombol ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePhotoModal();
        }
    });
    </script>
    @endpush
</x-app-layout>