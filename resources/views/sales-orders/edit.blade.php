<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.show', $salesOrder->slug) : route('partnership.sales-orders.show', $salesOrder->slug) }}"
                   class="w-8 h-8 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center shadow-sm transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Edit Sales Order</h2>
                    <p class="text-xs text-gray-400 mt-0.5 font-mono">{{ $salesOrder->nomor_so }}</p>
                </div>
            </div>

            <!-- <div class="flex items-center gap-3">
                {{-- Status badge --}}
                @php
                    $editStatusClass = [
                        'on_process'      => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                        'pembayaran'      => 'bg-blue-100 text-blue-800 border-blue-200',
                        'barang_terkirim' => 'bg-purple-100 text-purple-800 border-purple-200',
                        'selesai'         => 'bg-green-100 text-green-800 border-green-200',
                        'batal'           => 'bg-red-100 text-red-800 border-red-200',
                    ][$salesOrder->status] ?? 'bg-gray-100 text-gray-600 border-gray-200';
                    $editStatusLabel = [
                        'on_process'      => 'On Process',
                        'pembayaran'      => 'Pembayaran SO',
                        'barang_terkirim' => 'Barang Terkirim',
                        'selesai'         => 'Selesai',
                        'batal'           => 'Batal',
                    ][$salesOrder->status] ?? $salesOrder->status;
                @endphp
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $editStatusClass }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                    {{ $editStatusLabel }}
                </span>
            </div> -->
        </div>
    </x-slot>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">

        {{-- Validation Errors --}}
        @if($errors->any())
        <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl flex gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-red-700">Terdapat {{ $errors->count() }} kesalahan:</p>
                <ul class="mt-1 text-sm text-red-600 list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
<form action="{{ 
    Auth::user()->isAdmin() ? route('admin.sales-orders.update', $salesOrder->slug) : 
    (Auth::user()->isSbu() ? route('sbu.sales-orders.update', $salesOrder->slug) : 
    route('partnership.sales-orders.update', $salesOrder->slug)) 
}}" 
    method="POST"
    enctype="multipart/form-data"
    id="so-form">
            @csrf
            @method('PUT')

            @include('sales-orders._form', [
                'salesOrder' => $salesOrder,
                'products'   => $products,
                'statusList' => $statusList,
            ])

            {{-- Action Bar --}}
            <div class="flex items-center justify-between mt-6 p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
                <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.show', $salesOrder->slug) : route('partnership.sales-orders.show', $salesOrder->slug) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Batal
                </a>

                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-400">Total:</span>
                    <span class="text-sm font-bold text-blue-700" id="action-bar-total">Rp 0</span>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        const observer = new MutationObserver(() => {
            const gt = document.getElementById('display-grand-total');
            const ab = document.getElementById('action-bar-total');
            if (gt && ab) ab.textContent = gt.textContent;
        });
        document.addEventListener('DOMContentLoaded', () => {
            const gt = document.getElementById('display-grand-total');
            if (gt) observer.observe(gt, { childList: true, subtree: true, characterData: true });
        });
    </script>
</x-app-layout>