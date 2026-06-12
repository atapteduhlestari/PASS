@php
    $user = Auth::user();
    // Cari pipeline berdasarkan nomor_proyek dari tabel mst_pipeline
    $pipeline = \DB::table('mst_pipeline')->where('pipeline_code', $salesOrder->nomor_proyek)->first();
    $pipelineSlug = $pipeline->slug ?? null;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ Auth::user()->isAdmin() ? route('admin.sales-orders.index') : route('partnership.sales-orders.index') }}"
                   class="w-9 h-9 rounded-xl bg-white/80 backdrop-blur-sm border border-gray-200 hover:bg-gray-50 hover:border-gray-300 flex items-center justify-center shadow-sm transition-all duration-200">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-2xl bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Buat Item Request</h2>
                    <div class="flex items-center gap-2 mt-0.5">
                        <p class="text-xs font-mono text-gray-400">{{ $salesOrder->nomor_so }}</p>
                        <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-blue-100 text-blue-600">Sales Order</span>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6 px-4 max-w-screen-2xl mx-auto space-y-6">
        {{-- Tampilkan error jika ada --}}
        @if($errors->any())
        <div class="mb-4 p-4 bg-gradient-to-r from-red-50 to-red-100/50 border-l-4 border-red-500 rounded-xl shadow-sm">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold text-red-700">Terdapat kesalahan:</span>
            </div>
            <ul class="list-disc list-inside text-sm text-red-600 mt-2 ml-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ 
            Auth::user()->isAdmin() ? route('admin.item-requests.generate-from-so', $salesOrder->id) : 
            (Auth::user()->isSbu() ? route('sbu.item-requests.generate-from-so', $salesOrder->id) : 
            route('partnership.item-requests.generate-from-so', $salesOrder->id)) 
        }}" method="POST" id="generateForm" class="space-y-6">
            @csrf

            {{-- ============================================ --}}
            {{-- INFORMASI PARTNER --}}
            {{-- ============================================ --}}
            @if($partner)
            <div class="bg-gradient-to-r from-blue-50/50 to-indigo-50/50 rounded-2xl border border-blue-100 p-5 shadow-sm">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center shadow-md">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <span class="font-semibold text-gray-800">Informasi Partner</span>
                    <span class="text-xs text-gray-400 ml-auto">{{ $partner->kode_partner ?? '-' }}</span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-white/60 rounded-xl p-3">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Kode Partner</span>
                        <p class="text-sm font-semibold text-gray-800 mt-1">{{ $partner->kode_partner ?? '-' }}</p>
                    </div>
                    <div class="bg-white/60 rounded-xl p-3 md:col-span-2">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Nama Perusahaan</span>
                        <p class="text-sm font-semibold text-gray-800 mt-1">{{ $partner->nama_perusahaan ?? 'Data tidak tersedia' }}</p>
                        @if(empty($partner->nama_perusahaan))
                            <span class="text-xs text-orange-500 mt-1 inline-flex items-center gap-1">⚠️ Perlu diperbarui</span>
                        @endif
                    </div>
                    <div class="bg-white/60 rounded-xl p-3">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">NPWP</span>
                        <p class="text-sm font-mono font-semibold text-gray-800 mt-1">{{ $partner->no_npwp ?? '-' }}</p>
                    </div>
                </div>
                
                @if($sbuKoordinator)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 pt-4 border-t border-blue-200">
                    <div class="bg-white/60 rounded-xl p-3">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">SBU Koordinator</span>
                        <p class="text-sm font-semibold text-gray-800 mt-1">{{ $sbuKoordinator->nama_sbu }}</p>
                    </div>
                    <div class="bg-white/60 rounded-xl p-3">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Penanggung Jawab</span>
                        <p class="text-sm font-semibold text-gray-800 mt-1">{{ $sbuKoordinator->penanggung_jawab ?? '-' }}</p>
                    </div>
                </div>
                <input type="hidden" name="sbu_koordinator_id" value="{{ $sbuKoordinator->id }}">
                @endif
                
                <input type="hidden" name="kode_partner" value="{{ $partner->kode_partner }}">
                <input type="hidden" name="npwp" value="{{ $partner->no_npwp ?? '' }}">
            </div>
            @else
            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-2xl border border-yellow-200 p-5">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-yellow-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-semibold text-yellow-700">Data partner tidak ditemukan</span>
                        <p class="text-sm text-yellow-600">Item Request akan dibuat tanpa data partner. Harap lengkapi data partner terlebih dahulu.</p>
                    </div>
                </div>
                <input type="hidden" name="npwp" value="{{ $salesOrder->npwp ?? '' }}">
            </div>
            @endif

            {{-- ============================================ --}}
            {{-- INFORMASI SALES ORDER --}}
            {{-- ============================================ --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800">Informasi Sales Order</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                        <div>
                            <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">Nomor SO</div>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-sm font-bold text-gray-800 font-mono">{{ $salesOrder->nomor_so }}</span>
                                <a href="{{ $user->isAdmin() ? route('admin.sales-orders.show', $salesOrder->slug) :
                                            ($user->isSbu() ? route('sbu.sales-orders.show', $salesOrder->slug) : 
                                            route('partnership.sales-orders.show', $salesOrder->slug)) }}" 
                                   class="w-7 h-7 rounded-lg bg-gray-100 hover:bg-blue-100 text-gray-500 hover:text-blue-600 transition-all duration-200 flex items-center justify-center"
                                   title="Lihat detail SO">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">Tanggal SO</div>
                            <div class="text-sm font-semibold text-gray-800 mt-1">{{ $salesOrder->tanggal_so->format('d/m/Y') }}</div>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">Customer</div>
                            <!-- <div class="text-sm font-semibold text-gray-800 mt-1">{{ $salesOrder->pemesan}}</div> -->
                            <div class="text-sm font-semibold text-gray-800 mt-1 capitalize">
    {{ $salesOrder->customer->customer_name ?? 'N/A' }}
</div>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">Syarat Pembayaran</div>
                            <div class="text-sm font-semibold text-gray-800 mt-1">{{ $salesOrder->syarat_pembayaran ?: '-' }}</div>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">Kode Proyek</div>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-sm font-mono text-gray-700">{{ $salesOrder->nomor_proyek ?: '-' }}</span>
                                @if($salesOrder->nomor_proyek && isset($pipelineSlug))
                                    <a href="{{ $user->isAdmin() ? route('admin.pipeline.show', $pipelineSlug) :
                                                ($user->isSbu() ? route('sbu.pipeline.show', $pipelineSlug) : 
                                                route('partnership.pipeline.show', $pipelineSlug)) }}" 
                                       class="w-7 h-7 rounded-lg bg-gray-100 hover:bg-purple-100 text-gray-500 hover:text-purple-600 transition-all duration-200 flex items-center justify-center"
                                       title="Lihat Pipeline">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">Nama Proyek</div>
                            <div class="text-sm font-semibold text-gray-800 mt-1">{{ $salesOrder->nama_proyek ?: '-' }}</div>
                        </div>
                        <div class="md:col-span-2">
                            <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">Alamat Proyek</div>
                            <div class="text-sm text-gray-600 mt-1">{{ $salesOrder->alamat_proyek ?: '-' }}</div>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">Total</div>
                            <div class="text-lg font-bold text-blue-600 mt-1">Rp {{ number_format($salesOrder->total, 0, ',', '.') }}</div>
                        </div>
                        <div>
                            <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">Status SO</div>
                            <div class="mt-1">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    {{ $salesOrder->getStatusList()[$salesOrder->status] ?? $salesOrder->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="syarat_pembayaran" value="{{ $salesOrder->syarat_pembayaran }}">
            </div>

            {{-- ============================================ --}}
            {{-- FORM ITEM REQUEST --}}
            {{-- ============================================ --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800">Informasi Item Request</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Tanggal Kirim <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="tanggal_kirim" 
                                   value="{{ old('tanggal_kirim', now()->addDays(3)->format('Y-m-d')) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition-all duration-200 @error('tanggal_kirim') border-red-400 @enderror" 
                                   required>
                            @error('tanggal_kirim') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nomor Kwitansi <span class="text-gray-400 text-xs">(Opsional)</span>
                            </label>
                            <input type="text" name="nomor_kwitansi" value="{{ old('nomor_kwitansi') }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition-all duration-200"
                                   placeholder="Masukkan nomor kwitansi jika ada">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Kode Proyek
                            </label>
                            <input type="text" name="nomor_proyek" 
                                   value="{{ old('nomor_proyek', $salesOrder->nomor_proyek) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition-all duration-200"
                                   placeholder="Nomor proyek (dari SO)">
                            <p class="text-xs text-gray-400 mt-1.5">Kosongkan jika sama dengan SO</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nama Proyek
                            </label>
                            <input type="text" name="nama_proyek" 
                                   value="{{ old('nama_proyek', $salesOrder->nama_proyek) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition-all duration-200"
                                   placeholder="Nama proyek (dari SO)">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Alamat Proyek
                            </label>
                            <textarea name="alamat_proyek" rows="2" 
                                      class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition-all duration-200"
                                      placeholder="Alamat proyek (dari SO)">{{ old('alamat_proyek', $salesOrder->alamat_proyek) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Memo / Catatan
                            </label>
                            <textarea name="memo" rows="3" 
                                      class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition-all duration-200"
                                      placeholder="Catatan untuk Item Request (opsional)">{{ old('memo') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================ --}}
            {{-- RINGKASAN HARGA --}}
            {{-- ============================================ --}}
            <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-5">Ringkasan Harga</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
                        <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">Subtotal (Sebelum PPN)</div>
                        <div class="text-xl font-bold text-gray-800 mt-2">Rp {{ number_format($salesOrder->total_setelah_diskon, 0, ',', '.') }}</div>
                        <div class="text-xs text-gray-400 mt-1">Nilai setelah diskon</div>
                        <input type="hidden" name="total_sebelum_ppn" value="{{ $salesOrder->total_setelah_diskon }}">
                    </div>
                    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
                        <div class="text-xs font-medium text-gray-400 uppercase tracking-wider">PPN (11%)</div>
                        <div class="text-xl font-bold text-gray-800 mt-2">Rp {{ number_format($salesOrder->ppn, 0, ',', '.') }}</div>
                        <input type="hidden" name="ppn_penjualan" value="{{ $salesOrder->ppn }}">
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-5 border border-blue-100 shadow-md">
                        <div class="text-xs font-medium text-blue-600 uppercase tracking-wider">Total Keseluruhan</div>
                        <div class="text-2xl font-extrabold text-blue-700 mt-2">Rp {{ number_format($salesOrder->total, 0, ',', '.') }}</div>
                        <input type="hidden" name="total" value="{{ $salesOrder->total }}">
                    </div>
                </div>
                <div class="flex items-center gap-2 mt-4 text-xs text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Nilai di atas diambil dari Sales Order dan tidak dapat diubah.
                </div>
            </div>

            {{-- ============================================ --}}
            {{-- DETAIL ITEMS --}}
            {{-- ============================================ --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800">Detail Item</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Anda dapat menyesuaikan quantity untuk pengiriman bertahap</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode Produk</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Produk</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Qty SO</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Qty IR</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Diskon</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($salesOrder->items as $index => $item)
                            <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs font-mono px-2 py-1 rounded-md bg-gray-100 text-gray-600">{{ $item->kode_produk }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-sm font-medium text-gray-800">{{ $item->nama_produk }}</span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $item->kategori }}</td>
                                <td class="px-4 py-3 text-sm font-mono text-gray-500">{{ $item->unit }}</td>
                                <td class="px-4 py-3 text-right text-sm font-semibold text-gray-700">{{ number_format($item->qty, 2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <input type="number" 
                                           name="items[{{ $index }}][qty]"
                                           value="{{ old("items.$index.qty", $item->qty) }}"
                                           step="0.01" 
                                           min="0.01" 
                                           max="{{ $item->qty }}"
                                           class="w-24 px-3 py-2 text-right text-sm rounded-lg border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 transition-all duration-200 @error('items.'.$index.'.qty') border-red-400 @enderror" 
                                           required>
                                    @error('items.'.$index.'.qty')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                    
                                    <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item->product_id }}">
                                    <input type="hidden" name="items[{{ $index }}][harga]" value="{{ $item->harga }}">
                                    <input type="hidden" name="items[{{ $index }}][diskon_persen]" value="{{ $item->diskon_persen }}">
                                    <input type="hidden" name="items[{{ $index }}][unit]" value="{{ $item->unit }}">
                                    <input type="hidden" name="items[{{ $index }}][kategori]" value="{{ $item->kategori }}">
                                    <input type="hidden" name="items[{{ $index }}][kode_produk]" value="{{ $item->kode_produk }}">
                                    <input type="hidden" name="items[{{ $index }}][nama_produk]" value="{{ $item->nama_produk }}">
                                </td>
                                <td class="px-4 py-3 text-right text-sm font-medium text-gray-700">{{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-sm text-gray-500">{{ $item->diskon_persen }}%</td>
                                <td class="px-4 py-3 text-right text-sm font-bold text-blue-600">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ============================================ --}}
            {{-- TOMBOL AKSI --}}
            {{-- ============================================ --}}
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route(Auth::user()->isAdmin() ? 'admin.sales-orders.show' : 'partnership.sales-orders.show', $salesOrder->slug) }}" 
                   class="px-6 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 hover:border-gray-400 transition-all duration-200">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold shadow-md hover:from-blue-700 hover:to-indigo-700 transition-all duration-200">
                    Generate Item Request
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('generateForm').addEventListener('submit', function(e) {
            const qtyInputs = document.querySelectorAll('input[name*="[qty]"]');
            let valid = true;
            let errorMessage = '';
            
            qtyInputs.forEach(input => {
                const max = parseFloat(input.getAttribute('max'));
                const value = parseFloat(input.value);
                
                if (isNaN(value) || value <= 0) {
                    errorMessage = 'Qty harus lebih dari 0';
                    input.focus();
                    valid = false;
                    return false;
                }
                
                if (value > max) {
                    errorMessage = 'Qty IR tidak boleh melebihi Qty SO (max ' + max + ')';
                    input.focus();
                    valid = false;
                    return false;
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert(errorMessage);
            }
        });

        document.querySelectorAll('input[name*="[qty]"]').forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('border-red-400');
            });
        });
    </script>
</x-app-layout>