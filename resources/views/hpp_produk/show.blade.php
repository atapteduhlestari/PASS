<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('mst-paramater.index') }}"
                   class="w-8 h-8 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center shadow-sm transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Detail Parameter</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Informasi lengkap parameter HPP</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">
        <div class="so-section">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="so-label">HPP Produk Main</label>
                    <div class="text-lg font-semibold text-gray-900">{{ $mstParamater->par_hpp_prod_main }}%</div>
                </div>
                <div>
                    <label class="so-label">HPP Produk Aksesoris</label>
                    <div class="text-lg font-semibold text-gray-900">{{ $mstParamater->par_hpp_prod_aksesoris }}%</div>
                </div>
                <div>
                    <label class="so-label">HPP Jasa</label>
                    <div class="text-lg font-semibold text-gray-900">{{ $mstParamater->par_hpp_prod_jasa }}%</div>
                </div>
                <div>
                    <label class="so-label">Dibuat Oleh</label>
                    <div class="text-gray-700">{{ $mstParamater->created_by ?? '-' }}</div>
                </div>
                <div>
                    <label class="so-label">Tanggal Dibuat</label>
                    <div class="text-gray-700">{{ $mstParamater->created_at ? \Carbon\Carbon::parse($mstParamater->created_at)->format('d/m/Y H:i:s') : '-' }}</div>
                </div>
                <div>
                    <label class="so-label">Diupdate Oleh</label>
                    <div class="text-gray-700">{{ $mstParamater->updated_by ?? '-' }}</div>
                </div>
                <div>
                    <label class="so-label">Tanggal Update</label>
                    <div class="text-gray-700">{{ $mstParamater->updated_at ? \Carbon\Carbon::parse($mstParamater->updated_at)->format('d/m/Y H:i:s') : '-' }}</div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                <a href="{{ route('mst-paramater.edit', $mstParamater->id) }}" 
                   class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg transition-colors">
                    Edit
                </a>
                <a href="{{ route('mst-paramater.index') }}" 
                   class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</x-app-layout>