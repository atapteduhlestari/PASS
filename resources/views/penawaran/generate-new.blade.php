<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('penawaran.show', $penawaran->slug) }}"
                   class="w-8 h-8 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center shadow-sm transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Penawaran - FORM</h2>
                </div>
            </div>

            <!-- <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div> -->
        </div>
    </x-slot>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">
        {{-- ERROR --}}
        @if ($errors->any())
            <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl flex gap-3">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-red-700">Terdapat {{ $errors->count() }} kesalahan pada form:</p>
                    <ul class="mt-1 text-sm text-red-600 list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

      <form method="POST"
      action="{{ route('penawaran.generate-new-store', $penawaran->slug) }}"
      enctype="multipart/form-data"
      id="penawaran-form">
    @csrf
           
            
            {{-- ===== IDENTITAS PENAWARAN ===== --}}
            <div class="so-section">
                <div class="so-section-header">
                    <div class="so-section-icon" style="background: #e0f2fe; color: #0369a1;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="so-section-title">Informasi Penawaran</h3>
                        <p class="so-section-subtitle">Nomor, tanggal, dan informasi dasar penawaran</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- Tanggal Penawaran --}}
                    <div>
                        <label class="so-label">
                            Tanggal Penawaran <span class="req">*</span>
                        </label>
                        <input type="date"
                               name="tanggal_penawaran"
                               value="{{ old('tanggal_penawaran', $penawaran->tanggal_penawaran ? \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('Y-m-d') : '') }}"
                               class="so-input"
                               required>
                    </div>

                    {{-- Tipe Penawaran --}}
                    <div>
    <label class="so-label">Tipe Penawaran</label>
    <select name="tipe_penawaran" id="tipe_penawaran" class="so-select">
        <option value="">-- Pilih --</option>
        <option value="Q1" {{ (old('tipe', $tipeDariModal ?? $penawaran->tipe_penawaran) == 'Q1') ? 'selected' : '' }}>Q1</option>
        <option value="Q2" {{ (old('tipe', $tipeDariModal ?? $penawaran->tipe_penawaran) == 'Q2') ? 'selected' : '' }}>Q2</option>
        <option value="Q3" {{ (old('tipe', $tipeDariModal ?? $penawaran->tipe_penawaran) == 'Q3') ? 'selected' : '' }}>Q3</option>
    </select>
</div>
                    {{-- Revisi Penawaran --}}
                    <div>
                        <label class="so-label">
                            Revisi
                        </label>
                        <input type="text" 
                               name="revisi" 
                               id="revisi" 
                               value="{{ old('revisi', $penawaran->revisi_penawaran) }}"
                               class="so-input"
                               placeholder="Contoh: Revisi 1">
                    </div>

                    {{-- No Penawaran --}}
                    <div>
                        <label class="so-label">
                            No Penawaran <span class="req">*</span>
                        </label>
                        <input type="text"
                               name="no_penawaran"
                            value="{{ old('no_penawaran', $noPenawaranBaru ?? '') }}" 
                               class="so-input readonly"
                               readonly>
                    </div>

                    {{-- Kode Wilayah --}}
                    <div>
                        <label class="so-label">
                            Kode Wilayah <span class="req">*</span>
                        </label>
                        <input type="text"
                               id="kode_wilayah_display"
                               value="{{ old('kode_wilayah_id', $penawaran->kode_wilayah_id) }} - {{ $penawaran->wilayah->nama ?? '' }}"
                               class="so-input readonly"
                               readonly>
                        <input type="hidden" 
                               name="kode_wilayah_id" 
                               id="kode_wilayah"
                               value="{{ old('kode_wilayah_id', $penawaran->kode_wilayah_id) }}">
                    </div>
                </div>
            </div>

            {{-- ===== BAGIAN UNTUK ADMIN (SBU & PARTNER) ===== --}}
            @if(auth()->user()->role === 'admin_pusat')
            <div class="so-section">
                <div class="so-section-header">
                    <div class="so-section-icon" style="background: #dbeafe; color: #1e40af;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="so-section-title">Informasi SBU & Partner</h3>
                        <p class="so-section-subtitle">Data SBU Koordinator dan Partner</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- SBU Koordinator (Readonly) --}}
                    <div>
                        <label class="so-label">
                            SBU Koordinator
                        </label>
                        <input type="text" 
                               id="sbu_display"
                               value="{{ $penawaran->partner->sbuKoordinator->nama_sbu ?? ($penawaran->partner->sbu_koordinator_id ?? '-') }}"
                               class="so-input readonly"
                               readonly>
                        <input type="hidden" name="sbu_koordinator_id" id="sbu_koordinator_id" value="{{ $penawaran->partner->sbu_koordinator_id ?? '' }}">
                    </div>

                    {{-- Partner --}}
                    <div>
                        <label class="so-label">
                            Pilih Partner <span class="req">*</span>
                        </label>
                        <select name="partner_id" 
                                id="partner_select"
                                class="so-select"
                                required>
                            <option value="">-- Pilih Partner --</option>
                            @foreach($partners as $partner)
                                <option value="{{ $partner->id }}" 
                                        data-sbu="{{ $partner->sbu_koordinator_id }}"
                                        {{ old('partner_id', $penawaran->partner_id) == $partner->id ? 'selected' : '' }}>
                                    {{ $partner->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            @endif

            {{-- ===== IDENTITAS PROYEK ===== --}}
            <div class="so-section">
                <div class="so-section-header">
                    <div class="so-section-icon" style="background: #dcfce7; color: #166534;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="so-section-title">Informasi Proyek</h3>
                        <p class="so-section-subtitle">Informasi proyek terkait penawaran</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    {{-- No Proyek --}}
                    <div>
                        <label class="so-label">
                            No Proyek <span class="req">*</span>
                        </label>
                        <select name="no_proyek" 
                                id="no_proyek"
                                class="so-select"
                                required>
                            <option value="">-- Pilih No Proyek --</option>
                            @foreach($pipelines as $pipeline)
                                <option value="{{ $pipeline->pipeline_code }}" 
                                        data-nama="{{ $pipeline->pipeline_name }}"
                                        data-info="{{ $pipeline->projectreg_type }}"
                                        {{ old('no_proyek', $penawaran->no_proyek) == $pipeline->pipeline_code ? 'selected' : '' }}>
                                    {{ $pipeline->pipeline_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nama Proyek --}}
                    <div>
                        <label class="so-label">
                            Nama Proyek <span class="req">*</span>
                        </label>
                        <input type="text"
                               name="nama_proyek"
                               id="nama_proyek"
                               value="{{ old('nama_proyek', $penawaran->nama_proyek) }}"
                               class="so-input readonly"
                               readonly
                               required>
                    </div>

                    {{-- Info Proyek --}}
                    <div>
                        <label class="so-label">
                            Info Proyek
                        </label>
                        <input type="text"
                               name="info_proyek"
                               id="info_proyek"
                               value="{{ old('info_proyek', $penawaran->info_proyek) }}"
                               class="so-input readonly"
                               readonly>
                    </div>

                    {{-- Perihal Penawaran --}}
                    <div class="md:col-span-2 lg:col-span-3">
                        <label class="so-label">
                            Perihal <span class="req">*</span>
                        </label>
                        <textarea name="perihal"
                                  rows="2"
                                  class="so-textarea"
                                  required>{{ old('perihal', $penawaran->perihal_penawaran) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ===== INFORMASI CUSTOMER ===== --}}
            <div class="so-section">
                <div class="so-section-header">
                    <div class="so-section-icon" style="background: #fef9c3; color: #854d0e;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="so-section-title">Informasi Customer</h3>
                        <p class="so-section-subtitle">Data penerima penawaran</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    {{-- Kepada --}}
                    <div class="md:col-span-2 lg:col-span-3">
                        <label class="so-label">
                            Kepada <span class="req">*</span>
                        </label>
                        <select name="kepada" 
                                id="customer_select" 
                                class="so-select"
                                required>
                            <option value="">-- Pilih Customer --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->company_name ?? $customer->customer_name }}" 
                                        data-id="{{ $customer->id }}"
                                        data-up="{{ $customer->customer_name }}"
                                        data-nohp="{{ $customer->phone }}"
                                        data-alamat="{{ $customer->address }}"
                                        {{ old('customer_id', $penawaran->customer_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->customer_name }} 
                                    @if($customer->company_name)
                                        ({{ $customer->company_name }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="customer_id" id="customer_id" value="{{ old('customer_id', $penawaran->customer_id) }}">
                    </div>

                    {{-- UP --}}
                    <div>
                        <label class="so-label">
                            UP <span class="req">*</span>
                        </label>
                        <input type="text"
                               name="up"
                               id="up_field"
                               value="{{ old('up', $penawaran->kontak_customer) }}"
                               class="so-input"
                               required>
                    </div>

                    {{-- Nomor HP --}}
                    <div>
                        <label class="so-label">
                            Nomor HP <span class="req">*</span>
                        </label>
                        <input type="text"
                               name="nomor_hp"
                               id="nomor_hp_field"
                               value="{{ old('nomor_hp', $penawaran->no_hp_customer) }}"
                               class="so-input"
                               required>
                    </div>

                    {{-- Alamat --}}
                    <div class="md:col-span-2">
                        <label class="so-label">
                            Alamat <span class="req">*</span>
                        </label>
                        <textarea name="alamat"
                                  id="alamat_field"
                                  rows="2"
                                  class="so-textarea"
                                  required>{{ old('alamat', $penawaran->alamat_kepada) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ===== INFORMASI KEUANGAN ===== --}}
            <div class="so-section">
                <div class="so-section-header">
                    <div class="so-section-icon" style="background: #e0f2fe; color: #0369a1;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="so-section-title">Informasi Keuangan</h3>
                        <p class="so-section-subtitle">Detail harga dan perhitungan</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- Sub Total --}}
                    <div>
                        <label class="so-label">Sub Total</label>
                        <div class="relative">
                            <input type="text"
                                   name="sub_total_display"
                                   value="{{ old('sub_total', $penawaran->sub_total) ? 'Rp ' . number_format(old('sub_total', $penawaran->sub_total), 0, ',', '.') : 'Rp 0' }}"
                                   class="so-input readonly jumlah-display"
                                   id="sub_total_display"
                                   readonly>
                            <input type="hidden" name="sub_total" id="sub_total" value="{{ old('sub_total', $penawaran->sub_total) }}">
                        </div>
                    </div>

                    {{-- Diskon --}}
                    <div>
                        <label class="so-label">Diskon</label>
                        <div class="relative">
                            <input type="text"
                                   name="diskon_display"
                                   value="{{ old('diskon_header', $penawaran->diskon_header) ? 'Rp ' . number_format(old('diskon_header', $penawaran->diskon_header), 0, ',', '.') : 'Rp 0' }}"
                                   class="so-input"
                                   id="diskon_display"
                                   oninput="formatInputRupiah(this)"
                                   onkeyup="formatInputRupiah(this)">
                            <input type="hidden" name="diskon" id="diskon" value="{{ old('diskon_header', $penawaran->diskon_header) }}">
                        </div>
                    </div>

                    {{-- Harga Setelah Diskon --}}
                    <div>
                        <label class="so-label">Harga Setelah Diskon</label>
                        <div class="relative">
                            <input type="text"
                                   name="harga_setelah_diskon_display"
                                   value="{{ old('harga_diskon', $penawaran->harga_diskon) ? 'Rp ' . number_format(old('harga_diskon', $penawaran->harga_diskon), 0, ',', '.') : 'Rp 0' }}"
                                   class="so-input readonly jumlah-display"
                                   id="harga_setelah_diskon_display"
                                   readonly>
                            <input type="hidden" name="harga_setelah_diskon" id="harga_setelah_diskon" value="{{ old('harga_diskon', $penawaran->harga_diskon) }}">
                        </div>
                    </div>

                    {{-- PPN --}}
                    <div>
                        <label class="so-label">PPN (11%)</label>
                        <div class="relative">
                            <input type="text"
                                   name="ppn_display"
                                   value="{{ old('ppn', $penawaran->ppn) ? 'Rp ' . number_format(old('ppn', $penawaran->ppn), 0, ',', '.') : 'Rp 0' }}"
                                   class="so-input readonly jumlah-display"
                                   id="ppn_display"
                                   readonly>
                            <input type="hidden" name="ppn" id="ppn" value="{{ old('ppn', $penawaran->ppn) }}">
                        </div>
                    </div>

                    {{-- Total Harga --}}
                    <div class="md:col-span-2 lg:col-span-4">
                        <label class="so-label">Total Harga</label>
                        <div class="relative">
                            <input type="text"
                                   name="total_harga_display"
                                   value="{{ old('total_harga', $penawaran->total_harga) ? 'Rp ' . number_format(old('total_harga', $penawaran->total_harga), 0, ',', '.') : 'Rp 0' }}"
                                   class="so-input readonly jumlah-display font-bold text-blue-700"
                                   id="total_harga_display"
                                   readonly>
                            <input type="hidden" name="total_harga" id="total_harga" value="{{ old('total_harga', $penawaran->total_harga) }}">
                            <input type="hidden" name="display-grand-total" id="display-grand-total" value="{{ old('total_harga', $penawaran->total_harga) ? 'Rp ' . number_format(old('total_harga', $penawaran->total_harga), 0, ',', '.') : 'Rp 0' }}">
                        </div>
                    </div>

                    {{-- Catatan --}}
                    <div class="md:col-span-2 lg:col-span-4">
                        <label class="so-label">Catatan</label>
                        <textarea name="catatan"
                                  rows="2"
                                  class="so-textarea">{{ old('catatan', $penawaran->catatan) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ===== DETAIL PRODUK ===== --}}
            <div class="so-section">
                <div class="so-section-header">
                    <div class="so-section-icon" style="background: #f1f5f9; color: #334155;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="so-section-title">Detail Produk</h3>
                        <p class="so-section-subtitle">Daftar produk yang ditawarkan</p>
                    </div>
                    <div class="ml-auto">
                        <button type="button" 
                                onclick="openModal()"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Pilih Produk
                        </button>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="produk-table">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Produk</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Satuan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diskon</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="produk-body">
                            @forelse($penawaran->details as $detail)
                            <tr class="produk-row">
                                <td class="px-4 py-2">
                                    <input type="text" 
                                           name="kode_produk[]" 
                                           class="kode-produk w-24 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                                           readonly
                                           value="{{ $detail->kode_produk }}">
                                    <input type="hidden" name="produk_id[]" class="produk-id" value="{{ $detail->produk_id }}">
                                     {{-- TAMBAHKAN INI: Hidden input untuk HPP --}}
            <input type="hidden" 
                   name="harga_pokok_produk[]" 
                   class="harga-pokok-hidden" 
                   value="{{ $detail->hpp_produk ?? 0 }}">
                                </td>
                                <td class="px-4 py-2">
                                    <input type="text" 
                                           name="produk_nama[]" 
                                           class="produk-nama w-40 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                                           readonly
                                           value="{{ $detail->nama_produk }}">
                                </td>
                                <td class="px-4 py-2">
                                    <input type="text" 
                                           name="kategori[]" 
                                           class="kategori w-24 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                                           readonly
                                           value="{{ $detail->kategori }}">
                                </td>
                                <td class="px-4 py-2">
                                    <input type="text" 
                                           name="tipe_produk[]" 
                                           class="tipe-produk w-24 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                                           readonly
                                           value="{{ $detail->tipe_produk }}">
                                </td>
                                <td class="px-4 py-2">
                                    <input type="text" 
                                           name="unit_produk[]" 
                                           class="unit-produk w-20 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                                           readonly
                                           value="{{ $detail->unit }}">
                                </td>
                                <td class="px-4 py-2">
                                    <input type="text" 
                                           name="harga_price_list_display[]" 
                                           class="harga-price-list-display w-32 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                                           readonly
                                           value="Rp {{ number_format($detail->harga, 0, ',', '.') }}">
                                    <input type="hidden" name="harga_price_list[]" class="harga-price-list-hidden" value="{{ $detail->harga }}">
                                </td>
                                <td class="px-4 py-2">
                                    <input type="number" 
                                           name="qty[]" 
                                           class="qty-input w-20 px-2 py-1 border border-gray-300 rounded text-sm" 
                                           min="1" 
                                           value="{{ $detail->qty }}" 
                                           required>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="flex space-x-1">
                                        <input type="number" 
                                               name="diskon_persen_produk[]" 
                                               class="diskon-persen-produk w-16 px-2 py-1 border border-gray-300 rounded text-sm" 
                                               min="0" 
                                               max="100"
                                               value="{{ $detail->diskon_persen ?? 0 }}"
                                               step="0.01"  
                                               placeholder="%">
                                        <span class="text-sm text-gray-500 self-center">/</span>
                                        <input type="text" 
                                               name="diskon_rupiah_produk_display[]" 
                                               class="diskon-rupiah-produk-display w-24 px-2 py-1 border border-gray-300 rounded text-sm" 
                                               value="{{ $detail->diskon_nominal ? 'Rp ' . number_format($detail->diskon_nominal, 0, ',', '.') : 'Rp 0' }}"
                                               placeholder="Rp"
                                               oninput="formatRupiahProduk(this)"
                                               onkeyup="formatRupiahProduk(this)">
                                        <input type="hidden" name="diskon_rupiah_produk[]" class="diskon-rupiah-produk-hidden" value="{{ $detail->diskon_nominal ?? 0 }}">
                                    </div>
                                </td>
                                {{-- Hidden input untuk harga setelah diskon per unit --}}
                                <input type="hidden" name="harga_setelah_diskon_per_unit[]" class="harga-setelah-diskon-per-unit-hidden" 
                                       value="{{ $detail->diskon_nominal ? ($detail->harga - ($detail->diskon_nominal / $detail->qty)) : $detail->harga }}">
                                <td class="px-4 py-2">
                                    <input type="text" 
                                           name="total_display[]" 
                                           class="total-display w-32 px-2 py-1 border border-gray-300 rounded text-sm bg-gray-50" 
                                           readonly
                                           value="Rp {{ number_format($detail->jumlah, 0, ',', '.') }}">
                                    <input type="hidden" name="total[]" class="total-hidden" value="{{ $detail->jumlah }}">
                                </td>
                                <td class="px-4 py-2">
                                    <div class="flex space-x-2">
                                        <button type="button" class="remove-row text-red-600 hover:text-red-800" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                        <button type="button" 
                                                class="btnAksesoris text-blue-600 hover:text-blue-800" 
                                                style="display: {{ $detail->tipe_produk == 'main' ? 'inline-block' : 'none' }};"
                                                title="Tambah Aksesoris & Jasa">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr class="produk-row">
                                <td colspan="10" class="px-4 py-2 text-center text-gray-500">
                                    Belum ada produk. Klik "Pilih Produk" untuk menambahkan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tbody id="aksesoriesContainer"></tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="10" class="px-4 py-3">
                                    <button type="button" 
                                            id="tambah-produk" 
                                            class="hidden px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded">
                                        + Tambah Baris Produk
                                    </button>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- ===== INFORMASI SISTEM ===== --}}
            <div class="so-section">
                <div class="so-section-header">
                    <div class="so-section-icon" style="background: #f1f5f9; color: #475569;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="so-section-title">Informasi Sistem</h3>
                        <p class="so-section-subtitle">Data pembuat dan pengubah</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- User Create -->
                    <div>
                        <label class="so-label">User Create</label>
                        <input type="hidden" 
                               name="user_create" 
                               id="user_create_hidden"
                               value="{{ old('user_create', Auth::id()) }}">
                        <input type="text"
                               value="{{ old('user_create', $penawaran->creator->name ?? Auth::user()->name) }}"
                               class="so-input readonly"
                               readonly>
                    </div>

                    <!-- Tanggal Create -->
                    <div>
                        <label class="so-label">Tanggal Create</label>
                        <input type="date" 
                               name="tanggal_create" 
                               id="tanggal_create"
                               value="{{ old('tanggal_create', $penawaran->tgl_create ? \Carbon\Carbon::parse($penawaran->tgl_create)->format('Y-m-d') : '') }}"
                               class="so-input readonly"
                               readonly>
                    </div>

                    <!-- User Update -->
                    <div>
                        <label class="so-label">User Update</label>
                        <input type="hidden" 
                               name="user_update" 
                               id="user_update_hidden"
                               value="{{ old('user_update', Auth::id()) }}">
                        <input type="text"
                               value="{{ old('user_update', Auth::user()->name ?? '') }}"
                               class="so-input readonly"
                               readonly>
                    </div>

                    <!-- Tanggal Update -->
                    <div>
                        <label class="so-label">Tanggal Update</label>
                        <input type="date" 
                               name="tanggal_update" 
                               id="tanggal_update"
                               value="{{ old('tanggal_update', date('Y-m-d')) }}"
                               class="so-input readonly"
                               readonly>
                    </div>
                </div>
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="flex items-center justify-between mt-6 p-4 bg-white border border-gray-100 rounded-2xl shadow-sm">
                <a href="{{ route('penawaran.show', $penawaran->slug) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Batal
                </a>

                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-400">Total:</span>
                    <span class="text-sm font-bold text-blue-700" id="action-bar-total">Rp {{ number_format($penawaran->total_harga, 0, ',', '.') }}</span>
                    <button type="submit"
                            id="btnSubmit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Penawaran
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- MODAL PILIH PRODUK --}}
    <div id="produkModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50" style="display: none;">
        <div class="relative top-20 mx-auto p-5 border w-3/4 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Pilih Produk</h3>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="mb-4 flex gap-2">
                <input type="text" 
                       id="searchProduk" 
                       placeholder="Cari produk..." 
                       class="w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                
                <select id="filterTipe" 
                        class="w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Tipe</option>
                    <option value="main">Main Product</option>
                    <option value="aksesoris">Aksesoris</option>
                    <option value="jasa">Jasa</option>
                </select>
            </div>
            
            <div class="overflow-y-auto max-h-96">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 sticky top-0">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Satuan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="produk-list">
                        @foreach($products as $product)
                        <tr class="hover:bg-gray-50 produk-item" data-tipe="{{ $product->tipe_produk ?? 'main' }}">
                            <td class="px-4 py-2 text-sm">{{ $product->kode_produk }}</td>
                            <td class="px-4 py-2 text-sm">{{ $product->nama_produk }}</td>
                            <td class="px-4 py-2 text-sm">{{ $product->category->category_name ?? '-' }}</td>
                            <td class="px-4 py-2 text-sm">{{ $product->tipe_produk ?? 'main' }}</td>
                            <td class="px-4 py-2 text-sm">{{ $product->unitData->unit_name ?? '-' }}</td>
                            <td class="px-4 py-2 text-sm">Rp {{ number_format($product->harga_price_list, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 text-sm">
                                <button type="button" 
                                        onclick="pilihProduk(
                                            {{ $product->id }}, 
                                            '{{ addslashes($product->nama_produk) }}', 
                                            {{ $product->harga_price_list }},
                                            '{{ addslashes($product->kode_produk) }}',
                                            '{{ addslashes($product->category->category_name ?? '') }}',
                                            '{{ addslashes($product->tipe_produk ?? '') }}',
                                            '{{ addslashes($product->unitData->unit_name ?? '') }}',
                                            '{{ $product->tipe_produk ?? 'main' }}',
                                             {{ $product->harga_pokok_pembelian ?? 0 }}
                                        )"
                                        class="px-3 py-1 bg-green-500 hover:bg-green-600 text-white text-xs rounded">
                                    Pilih
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="flex justify-end mt-4">
                <button type="button" 
                        onclick="closeModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</x-app-layout>

<style>
    /* ===== FORM STYLES ===== */
    .so-section {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }
    .so-section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .so-section-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .so-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
    }
    .so-section-subtitle {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 1px;
    }

    /* Input styles */
    .so-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 5px;
        letter-spacing: 0.2px;
    }
    .so-input {
        width: 100%;
        height: 38px;
        padding: 0 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1e293b;
        background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
        outline: none;
    }
    .so-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .so-input.readonly, .so-input[readonly] {
        background: #f8fafc;
        color: #64748b;
        cursor: default;
        text-overflow: ellipsis;
        overflow: hidden;
        white-space: nowrap;
    }
    .so-textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1e293b;
        background: #fff;
        transition: border-color 0.15s, box-shadow 0.15s;
        outline: none;
        resize: vertical;
        min-height: 80px;
    }
    .so-textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .so-select {
        width: 100%;
        height: 38px;
        padding: 0 32px 0 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1e293b;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E") no-repeat right 10px center / 16px 16px;
        appearance: none;
        -webkit-appearance: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        outline: none;
        cursor: pointer;
    }
    .so-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .so-input-hint {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
    }
    .req { color: #ef4444; }

    /* ===== SUMMARY PANEL ===== */
    .summary-panel {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        border-radius: 14px;
        padding: 20px 24px;
        color: #fff;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        font-size: 13px;
        border-bottom: 1px solid rgba(255,255,255,0.12);
    }
    .summary-row:last-child { border-bottom: none; }
    .summary-row.total-row {
        font-size: 16px;
        font-weight: 700;
        padding-top: 10px;
        margin-top: 4px;
        border-top: 1.5px solid rgba(255,255,255,0.3);
        border-bottom: none;
    }
    .summary-label { opacity: 0.85; }
    .summary-value { font-weight: 600; }

    /* ===== ITEM ROWS ===== */
    .item-row {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        position: relative;
        transition: border-color 0.15s;
    }
    .item-row:hover { border-color: #cbd5e1; }
    .item-number {
        position: absolute;
        top: -10px;
        left: 14px;
        background: #3b82f6;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        letter-spacing: 0.3px;
    }
    .item-remove {
        width: 32px;
        height: 38px;
        border-radius: 8px;
        background: #fee2e2;
        color: #dc2626;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s;
    }
    .item-remove:hover {
        background: #fecaca;
    }

    .jumlah-display {
        background: #eff6ff;
        border-color: #bfdbfe !important;
        color: #1d4ed8;
        font-weight: 700;
    }

    /* Style untuk item detail (hasil generate) */
    .item-row.detail-item .item-number {
        background: #10b981;
    }
    .item-row.detail-item .product-display {
        background: #f0fdf4 !important;
    }

    /* ===== FILE INPUT ===== */
    .so-file-input {
        width: 100%;
        padding: 8px 12px;
        border: 1.5px dashed #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        color: #64748b;
        background: #f8fafc;
        cursor: pointer;
        transition: border-color 0.15s;
    }
    .so-file-input:hover { border-color: #93c5fd; background: #eff6ff; }

    /* ===== STATUS BADGE ===== */
    .status-badge-on_process   { background: #fef9c3; color: #854d0e; border: 1.5px solid #fde68a; }
    .status-badge-pembayaran   { background: #dbeafe; color: #1e40af; border: 1.5px solid #bfdbfe; }
    .status-badge-barang_terkirim { background: #ede9fe; color: #5b21b6; border: 1.5px solid #ddd6fe; }
    .status-badge-selesai      { background: #dcfce7; color: #14532d; border: 1.5px solid #bbf7d0; }
    .status-badge-batal        { background: #fee2e2; color: #7f1d1d; border: 1.5px solid #fecaca; }

    /* ===== MODAL ===== */
    .so-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(2px);
        z-index: 1000;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .so-modal-overlay.is-open { display: flex; }
    .so-modal-box {
        background: #fff;
        border-radius: 16px;
        width: 100%;
        max-width: 720px;
        max-height: 85vh;
        display: flex;
        flex-direction: column;
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }
    .so-modal-header {
        padding: 18px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }
    .so-modal-body {
        overflow-y: auto;
        flex: 1;
    }
    .so-modal-footer {
        padding: 14px 20px;
        border-top: 1px solid #f1f5f9;
        flex-shrink: 0;
    }
    .modal-product-row {
        display: grid;
        grid-template-columns: 90px 1fr 100px 60px 110px 80px;
        gap: 8px;
        align-items: center;
        padding: 10px 16px;
        border-bottom: 1px solid #f8fafc;
        transition: background 0.1s;
        cursor: pointer;
    }
    .modal-product-row:hover { background: #f0f9ff; }
    .modal-product-row:last-child { border-bottom: none; }
    .modal-product-header {
        display: grid;
        grid-template-columns: 90px 1fr 100px 60px 110px 80px;
        gap: 8px;
        padding: 8px 16px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        position: sticky;
        top: 0;
    }

    /* Error input highlight */
    .so-input.is-invalid,
    .so-select.is-invalid {
        border-color: #ef4444;
    }
    .invalid-feedback {
        font-size: 11px;
        color: #ef4444;
        margin-top: 3px;
    }

    /* Modal Generate */
    .generate-item-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 6px;
    }
    .generate-item-row:hover {
        background: #f8fafc;
    }
    .generate-item-info {
        flex: 1;
    }
    .generate-item-kode {
        font-size: 11px;
        color: #64748b;
    }
    .generate-item-price {
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
    }
    .generate-item-row.opacity-50 {
        opacity: 0.6;
        background-color: #f3f4f6;
    }
    .generate-item-row input:disabled {
        cursor: not-allowed;
    }
</style>
            {{-- Scripts --}}
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    const customerSelect = $('#customer_select');
    const customerIdHidden = $('#customer_id');
    
    // Set selected option berdasarkan customer_id
    if (customerIdHidden.val()) {
        customerSelect.find('option').each(function() {
            if ($(this).data('id') == customerIdHidden.val()) {
                $(this).prop('selected', true);
                
                // Isi field UP, No HP, Alamat
                $('#up_field').val($(this).data('up'));
                $('#nomor_hp_field').val($(this).data('nohp'));
                $('#alamat_field').val($(this).data('alamat'));
                return false;
            }
        });
    }
    
    // Saat customer dipilih
    customerSelect.change(function() {
        const selected = $(this).find('option:selected');
        
        // Update hidden customer_id
        customerIdHidden.val(selected.data('id'));
        
        // Isi field lainnya
        $('#up_field').val(selected.data('up'));
        $('#nomor_hp_field').val(selected.data('nohp'));
        $('#alamat_field').val(selected.data('alamat'));
    });
});
</script>
         <script>
// ============================================
// FUNGSI-FUNGSI UTAMA
// ============================================

// Fungsi untuk mendapatkan semua produk_id yang sudah ada
function getExistingProductIds() {
    const existingIds = [];
    document.querySelectorAll('.produk-row .produk-id, .aksesories-row .produk-id').forEach(input => {
        const id = input.value;
        if (id) {
            existingIds.push(id.toString());
        }
    });
    return existingIds;
}

// Fungsi untuk cek duplikasi produk
function cekProdukSudahAda(produkId) {
    const existingIds = getExistingProductIds();
    return existingIds.includes(produkId.toString());
}

function openModal() {
    // Reset search dan filter
    const searchInput = document.getElementById('searchProduk');
    const filterTipe = document.getElementById('filterTipe');
    if (searchInput) searchInput.value = '';
    if (filterTipe) filterTipe.value = '';
    
    // Update tampilan produk yang sudah dipilih
    updateSelectedProductsInModal();
    
    // Tampilkan semua produk
    const rows = document.querySelectorAll('#produk-list .produk-item');
    rows.forEach(row => row.style.display = '');
    
    document.getElementById('produkModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('produkModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function formatRupiah(angka) {
    if (!angka) return '';
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
}

function formatInputRupiah(input) {
    let nilai = input.value.replace(/[^\d]/g, '');
    let angka = parseInt(nilai) || 0;
    
    const hiddenId = input.id.replace('_display', '');
    const hiddenInput = document.getElementById(hiddenId);
    if (hiddenInput) {
        hiddenInput.value = angka;
    }
    
    if (angka > 0) {
        input.value = 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    } else {
        input.value = 'Rp 0';
    }
    
    if (hiddenId === 'diskon') {
        calculateTotals();
    }
}

// Fungsi untuk mengupdate tampilan produk di modal (disable yang sudah dipilih)
function updateSelectedProductsInModal() {
    const existingIds = getExistingProductIds();
    const rows = document.querySelectorAll('#produk-list .produk-item');
    
    rows.forEach(row => {
        const pilihButton = row.querySelector('button[onclick*="pilihProduk"]');
        if (!pilihButton) return;
        
        // Extract produk ID dari onclick attribute
        const onclickAttr = pilihButton.getAttribute('onclick');
        const match = onclickAttr.match(/pilihProduk\((\d+)/);
        
        if (match && match[1]) {
            const produkId = match[1];
            
            if (existingIds.includes(produkId)) {
                // Produk sudah dipilih, disable button
                pilihButton.disabled = true;
                pilihButton.classList.remove('bg-green-500', 'hover:bg-green-600');
                pilihButton.classList.add('bg-gray-400', 'cursor-not-allowed');
                pilihButton.textContent = 'Sudah Dipilih';
            } else {
                // Produk belum dipilih, enable button
                pilihButton.disabled = false;
                pilihButton.classList.remove('bg-gray-400', 'cursor-not-allowed');
                pilihButton.classList.add('bg-green-500', 'hover:bg-green-600');
                pilihButton.textContent = 'Pilih';
            }
        }
    });
}
function pilihProduk(id, nama, harga, kode, kategori, tipe, unit, tipeProduk, hargaPokok) {
    console.log('pilihProduk dipanggil dengan:', { id, nama, harga, hargaPokok }); // Debug
    
    // Validasi: cek apakah produk sudah dipilih
    if (cekProdukSudahAda(id)) {
        alert(`PRODUK SUDAH ADA!\n\nProduk "${nama}" sudah ditambahkan sebelumnya.\nTidak boleh menambahkan produk yang sama.`);
        closeModal();
        return;
    }
    
    const produkRows = document.querySelectorAll('.produk-row');
    let targetRow = null;

    // Cari row kosong
    for (let row of produkRows) {
        const produkNama = row.querySelector('.produk-nama');
        if (produkNama && !produkNama.value) {
            targetRow = row;
            break;
        }
    }

    // Kalau semua row terisi, buat row baru
    if (!targetRow) {
        targetRow = tambahRowProduk();
    }

    const setValue = (selector, value) => {
        const el = targetRow.querySelector(selector);
        if (el) el.value = value;
    };

    // Set semua field produk
    setValue('.produk-id', id);
    setValue('.kode-produk', kode || '');
    setValue('.produk-nama', nama || '');
    setValue('.kategori', kategori || '-');
    setValue('.tipe-produk', tipe || '-');
    setValue('.unit-produk', unit || '-');
    setValue('.harga-price-list-display', formatRupiah(harga));
    setValue('.harga-price-list-hidden', harga);
    
    // TAMBAHKAN INI: Set harga pokok
    const hargaPokokHidden = targetRow.querySelector('.harga-pokok-hidden');
    if (hargaPokokHidden) {
        hargaPokokHidden.value = hargaPokok || 0;
    }
    
    // Reset diskon
    setValue('.diskon-persen-produk', 0);
    setValue('.diskon-rupiah-produk-display', 'Rp 0');
    const diskonRupiahHidden = targetRow.querySelector('.diskon-rupiah-produk-hidden');
    if (diskonRupiahHidden) diskonRupiahHidden.value = 0;

    // Simpan tipe produk sebagai data attribute di row
    targetRow.dataset.tipeProduk = tipeProduk || '';
    targetRow.dataset.produkId = id;
    
    // Tampilkan atau sembunyikan tombol aksesoris berdasarkan tipe
    const btnAksesoris = targetRow.querySelector('.btnAksesoris');
    if (btnAksesoris) {
        btnAksesoris.style.display = (tipeProduk === 'main') ? 'inline-block' : 'none';
    }

    const qty = parseFloat(targetRow.querySelector('.qty-input')?.value) || 1;
    const total = qty * harga;

    setValue('.total-display', formatRupiah(total));
    setValue('.total-hidden', total);
    
    // Set harga setelah diskon per unit (awalnya sama dengan harga)
    const hargaPerUnitHidden = targetRow.querySelector('.harga-setelah-diskon-per-unit-hidden');
    if (hargaPerUnitHidden) {
        hargaPerUnitHidden.value = harga;
    }

    // Update selected products di modal
    updateSelectedProductsInModal();
    
    updateGrandTotal();
    closeModal();
}

// ============================================
// FUNGSI DISKON RUPIAH PRODUK
// ============================================

function formatRupiahProduk(input) {
    // Hapus karakter selain angka
    let nilai = input.value.replace(/[^\d]/g, '');
    
    // Konversi ke number
    let angka = parseInt(nilai) || 0;
    
    // Cari row tempat input berada
    const row = input.closest('tr');
    const hiddenInput = row.querySelector('.diskon-rupiah-produk-hidden');
    
    if (hiddenInput) {
        hiddenInput.value = angka;
    }
    
    // Format tampilan
    if (angka > 0) {
        input.value = 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    } else {
        input.value = 'Rp 0';
    }
    
    // Hitung ulang total untuk row ini
    hitungDiskonProduk(row);
}

function hitungDiskonProduk(row) {
    if (!row) return;
    
    // Cari elemen-elemen yang diperlukan
    const hargaHidden = row.querySelector('.harga-price-list-hidden');
    const qtyInput = row.querySelector('.qty-input');
    const diskonPersenInput = row.querySelector('.diskon-persen-produk');
    const diskonRupiahDisplay = row.querySelector('.diskon-rupiah-produk-display');
    const diskonRupiahHidden = row.querySelector('.diskon-rupiah-produk-hidden');
    const totalDisplay = row.querySelector('.total-display');
    const totalHidden = row.querySelector('.total-hidden');
    
    // Hidden input untuk harga setelah diskon per unit
    const hargaPerUnitHidden = row.querySelector('.harga-setelah-diskon-per-unit-hidden');
    
    // Pastikan semua elemen ada
    if (!hargaHidden || !qtyInput || !diskonPersenInput || !diskonRupiahDisplay || !diskonRupiahHidden || !totalDisplay || !totalHidden) {
        return;
    }
    
    const harga = parseFloat(hargaHidden.value) || 0;
    const qty = parseFloat(qtyInput.value) || 1;
    const subtotal = harga * qty;
    
    let diskonPersen = 0;
    let diskonRupiah = 0;
    
    // Tentukan input mana yang sedang diubah
    const activeInput = document.activeElement;
    
    if (activeInput === diskonPersenInput) {
        // Jika mengubah persen, hitung rupiah berdasarkan subtotal
        diskonPersen = parseFloat(diskonPersenInput.value) || 0;
        
        // Validasi persen tidak lebih dari 100
        if (diskonPersen > 100) {
            diskonPersen = 100;
            diskonPersenInput.value = 100;
        } else if (diskonPersen < 0) {
            diskonPersen = 0;
            diskonPersenInput.value = 0;
        }
        
        // Hitung diskon dalam rupiah berdasarkan subtotal
        diskonRupiah = subtotal * (diskonPersen / 100);
        
        // Update input rupiah
        diskonRupiahHidden.value = diskonRupiah;
        if (diskonRupiah > 0) {
            diskonRupiahDisplay.value = 'Rp ' + Math.round(diskonRupiah).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        } else {
            diskonRupiahDisplay.value = 'Rp 0';
        }
        
    } else if (activeInput === diskonRupiahDisplay || activeInput === diskonRupiahHidden) {
        // Jika mengubah rupiah, hitung persen
        let rupiahText = diskonRupiahDisplay.value.replace(/[^\d]/g, '');
        diskonRupiah = parseInt(rupiahText) || 0;
        diskonRupiahHidden.value = diskonRupiah;
        
        // Hitung persen dari subtotal
        if (subtotal > 0) {
            diskonPersen = (diskonRupiah / subtotal) * 100;
            diskonPersen = Math.min(Math.round(diskonPersen * 100) / 100, 100);
            diskonPersenInput.value = diskonPersen;
        }
    } else {
        // Jika QTY berubah atau inisialisasi, PRIORITASKAN PERSEN
        diskonPersen = parseFloat(diskonPersenInput.value) || 0;
        
        // Jika ada nilai persen, hitung ulang rupiah berdasarkan subtotal baru
        if (diskonPersen > 0) {
            diskonRupiah = subtotal * (diskonPersen / 100);
            diskonRupiahHidden.value = diskonRupiah;
            diskonRupiahDisplay.value = diskonRupiah > 0 ? 'Rp ' + Math.round(diskonRupiah).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
        } else {
            // Jika tidak ada persen, gunakan nilai rupiah yang ada (validasi tidak melebihi subtotal)
            diskonRupiah = parseFloat(diskonRupiahHidden.value) || 0;
            
            if (diskonRupiah > subtotal) {
                diskonRupiah = subtotal;
                diskonRupiahHidden.value = diskonRupiah;
                diskonRupiahDisplay.value = 'Rp ' + Math.round(diskonRupiah).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
            
            // Hitung persen dari rupiah (jika ada)
            if (diskonRupiah > 0 && subtotal > 0) {
                diskonPersen = (diskonRupiah / subtotal) * 100;
                diskonPersen = Math.min(Math.round(diskonPersen * 100) / 100, 100);
                diskonPersenInput.value = diskonPersen;
            }
        }
    }
    
    // Pastikan diskon tidak melebihi subtotal
    if (diskonRupiah > subtotal) {
        diskonRupiah = subtotal;
        diskonRupiahHidden.value = diskonRupiah;
        diskonRupiahDisplay.value = 'Rp ' + Math.round(diskonRupiah).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        
        if (subtotal > 0) {
            diskonPersen = 100;
            diskonPersenInput.value = diskonPersen;
        }
    }
    
    // Hitung total setelah diskon
    let totalSetelahDiskon = subtotal - diskonRupiah;
    if (totalSetelahDiskon < 0) totalSetelahDiskon = 0;
    
    // Update total produk
    totalDisplay.value = 'Rp ' + Math.round(totalSetelahDiskon).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    totalHidden.value = totalSetelahDiskon;
    
    // HITUNG HARGA PER UNIT SETELAH DISKON (untuk qty 1)
    let hargaPerUnitSetelahDiskon = 0;
    if (qty > 0) {
        // Rumus: (harga * qty - diskonRupiah) / qty
        // Ini akan memberikan harga per unit setelah diskon
        hargaPerUnitSetelahDiskon = totalSetelahDiskon / qty;
    }
    
    // Update hidden input untuk harga setelah diskon per unit
    if (hargaPerUnitHidden) {
        hargaPerUnitHidden.value = hargaPerUnitSetelahDiskon;
    }
    
    // Update grand total
    updateGrandTotal();
}

function tambahRowProduk() {
    const tbody = document.getElementById('produk-body');
    const rows = tbody.querySelectorAll('tr.produk-row');
    
    // Clone row terakhir
    const newRow = rows[rows.length - 1].cloneNode(true);

    // Reset semua input di row baru
    newRow.querySelectorAll('input').forEach(input => {
        if (input.type === 'hidden') {
            if (input.classList.contains('harga-pokok-hidden')) {
                input.value = 0; // Reset harga pokok
            } else if (input.classList.contains('produk-id')) {
                input.value = '';
            } else if (input.classList.contains('harga-price-list-hidden')) {
                input.value = '';
            } else if (input.classList.contains('diskon-rupiah-produk-hidden')) {
                input.value = 0;
            } else if (input.classList.contains('total-hidden')) {
                input.value = '';
            } else if (input.classList.contains('harga-setelah-diskon-per-unit-hidden')) {
                input.value = 0;
            }
        } else if (input.classList.contains('diskon-persen-produk')) {
            input.value = 0;
        } else if (input.classList.contains('diskon-rupiah-produk-display')) {
            input.value = 'Rp 0';
        } else if (input.classList.contains('qty-input')) {
            input.value = 1;
        } else if (input.classList.contains('harga-price-list-display') || 
                   input.classList.contains('total-display')) {
            input.value = '';
        } else if (input.readOnly && !input.classList.contains('diskon-rupiah-produk-display')) {
            input.value = '';
        }
    });

    // Reset data attribute
    newRow.dataset.tipeProduk = '';
    newRow.dataset.produkId = '';

    // Reset tombol aksesoris
    const btnAksesoris = newRow.querySelector('.btnAksesoris');
    if (btnAksesoris) {
        btnAksesoris.style.display = 'none';
    }

    tbody.appendChild(newRow);
    return newRow;
}

function updateGrandTotal() {
    let subtotal = 0;
    document.querySelectorAll('.total-hidden').forEach(input => {
        subtotal += parseFloat(input.value) || 0;
    });
    
    const subTotalHidden = document.getElementById('sub_total');
    const subTotalDisplay = document.getElementById('sub_total_display');
    
    if (subTotalHidden && subTotalDisplay) {
        subTotalHidden.value = subtotal;
        subTotalDisplay.value = subtotal > 0 ? 'Rp ' + Math.round(subtotal).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
        calculateTotals();
    }
}

function calculateTotals() {
    const subTotal = parseFloat(document.getElementById('sub_total').value) || 0;
    const diskon = parseFloat(document.getElementById('diskon').value) || 0;
    
    const afterDiscount = subTotal - diskon;
    
    const hargaSetelahDiskon = document.getElementById('harga_setelah_diskon');
    const hargaSetelahDiskonDisplay = document.getElementById('harga_setelah_diskon_display');
    if (hargaSetelahDiskon && hargaSetelahDiskonDisplay) {
        hargaSetelahDiskon.value = afterDiscount;
        hargaSetelahDiskonDisplay.value = afterDiscount > 0 ? 'Rp ' + Math.round(afterDiscount).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
    }
    
    const ppn = afterDiscount * 0.11;
    const ppnInput = document.getElementById('ppn');
    const ppnDisplay = document.getElementById('ppn_display');
    if (ppnInput && ppnDisplay) {
        ppnInput.value = ppn;
        ppnDisplay.value = ppn > 0 ? 'Rp ' + Math.round(ppn).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
    }
    
    const total = afterDiscount + ppn;
    const totalInput = document.getElementById('total_harga');
    const totalDisplay = document.getElementById('total_harga_display');
    if (totalInput && totalDisplay) {
        totalInput.value = total;
        totalDisplay.value = total > 0 ? 'Rp ' + Math.round(total).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.') : 'Rp 0';
    }
}

// ============================================
// EVENT LISTENERS (Vanilla JavaScript)
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Search produk dan filter tipe
    const searchInput = document.getElementById('searchProduk');
    const filterTipe = document.getElementById('filterTipe');
    
    if (searchInput && filterTipe) {
        function filterProduk() {
            const searchValue = searchInput.value.toLowerCase();
            const tipeValue = filterTipe.value;
            const rows = document.querySelectorAll('#produk-list .produk-item');
            
            rows.forEach(row => {
                const kode = row.cells[0]?.textContent.toLowerCase() || '';
                const nama = row.cells[1]?.textContent.toLowerCase() || '';
                const matchesSearch = kode.includes(searchValue) || nama.includes(searchValue);
                
                const tipeRow = row.dataset.tipe || '';
                const matchesTipe = !tipeValue || tipeRow === tipeValue;
                
                row.style.display = (matchesSearch && matchesTipe) ? '' : 'none';
            });
        }
        
        searchInput.addEventListener('keyup', filterProduk);
        filterTipe.addEventListener('change', filterProduk);
    }

    // Diskon display
    const diskonDisplay = document.getElementById('diskon_display');
    if (diskonDisplay) {
        diskonDisplay.addEventListener('input', function() {
            formatInputRupiah(this);
        });
        diskonDisplay.addEventListener('keyup', function() {
            formatInputRupiah(this);
        });
    }

    // No proyek change
    const noProyekSelect = document.getElementById('no_proyek');
    if (noProyekSelect) {
        noProyekSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            document.getElementById('nama_proyek').value = selectedOption.getAttribute('data-nama') || '';
            document.getElementById('info_proyek').value = selectedOption.getAttribute('data-info') || '';
        });
    }

    // Initial calculation
    calculateTotals();
});

// Event listener untuk input di produk body
document.getElementById('produk-body').addEventListener('input', function(e) {
    const row = e.target.closest('tr.produk-row, tr.aksesories-row');
    if (!row) return;

    if (e.target.classList.contains('qty-input') || 
        e.target.classList.contains('diskon-persen-produk') || 
        e.target.classList.contains('diskon-rupiah-produk-display')) {
        
        if (e.target.classList.contains('diskon-rupiah-produk-display')) {
            formatRupiahProduk(e.target);
        } else {
            hitungDiskonProduk(row);
        }
    }
});

// Hapus baris
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-row')) {
        const row = e.target.closest('tr.produk-row, tr.aksesories-row');
        const tbody = document.getElementById('produk-body');
        
        if (tbody.querySelectorAll('.produk-row, .aksesories-row').length > 1) {
            row.remove();
            updateGrandTotal();
        } else {
            alert('Minimal satu produk harus diisi');
        }
        e.preventDefault();
    }
});

// Detail produk
document.addEventListener('click', function(e) {
    if (e.target.closest('.detail-row')) {
        const row = e.target.closest('tr');
        const produkNama = row.querySelector('.produk-nama')?.value;
        const produkKode = row.querySelector('.kode-produk')?.value;
        const produkKategori = row.querySelector('.kategori')?.value;
        const produkTipe = row.querySelector('.tipe-produk')?.value;
        const harga = row.querySelector('.harga-price-list-hidden')?.value;
        
        if (produkNama) {
            alert(`DETAIL PRODUK\n─────────────────\nKode Produk: ${produkKode}\nNama Produk: ${produkNama}\nKategori: ${produkKategori}\nTipe Produk: ${produkTipe}\nHarga: ${formatRupiah(harga)}`);
        }
    }
});

// ============================================
// JQUERY CODE - UPDATE DENGAN DISKON RUPIAH
// ============================================

$(document).ready(function() {
    
    // Load aksesoris - UPDATE dengan diskon rupiah
    $(document).on('click', '.btnAksesoris', function() {
        let mainRow = $(this).closest('tr');
        let produkId = mainRow.find('.produk-id').val();
        let produkNama = mainRow.find('.produk-nama').val();

        if (!produkId) {
            alert('Pilih produk main terlebih dahulu');
            return;
        }

        // Cek duplikasi aksesoris yang akan ditambahkan
        let existingIds = getExistingProductIds();

        $.ajax({
            url: '/penawaran/' + produkId + '/aksesories',
            type: 'GET',
            success: function(data) {
                // Filter aksesoris yang belum ada
                let aksesorisBaru = [];
                let aksesorisDuplikat = [];
                
                data.forEach(function(item) {
                    if (existingIds.includes(item.id.toString())) {
                        aksesorisDuplikat.push(item);
                    } else {
                        aksesorisBaru.push(item);
                    }
                });
                
                // Tampilkan notifikasi jika ada duplikat
                if (aksesorisDuplikat.length > 0) {
                    let pesan = `PRODUK SUDAH ADA!\n\nProduk utama: ${produkNama}\n\n`;
                    pesan += `Aksesoris/Jasa berikut sudah ada dalam daftar:\n`;
                    aksesorisDuplikat.forEach(item => {
                        pesan += `- ${item.nama_produk}\n`;
                    });
                    
                    if (aksesorisBaru.length > 0) {
                        pesan += `\n${aksesorisBaru.length} aksesoris/jasa lainnya akan ditambahkan.`;
                    }
                    
                    alert(pesan);
                }
                
                // Jika tidak ada aksesoris baru, stop
                if (aksesorisBaru.length === 0) {
                    if (aksesorisDuplikat.length === 0) {
                        alert(`Tidak ada aksesoris/jasa yang tersedia untuk produk "${produkNama}".`);
                    }
                    return;
                }
                
                let html = '';

                aksesorisBaru.forEach(function(item) {
                    let hargaFormatted = 'Rp ' + parseInt(item.harga_price_list).toLocaleString('id-ID');
                    
                    html += `
                        <tr class="aksesories-row bg-gray-50" data-parent-produk-id="${produkId}">
                            <td class="px-4 py-2">
                                <input type="text" class="kode-produk w-24 px-2 py-1 border rounded text-sm bg-gray-50"
                                       name="kode_produk[]" 
                                       value="${item.kode_produk || ''}" readonly>
                                <input type="hidden" name="produk_id[]" class="produk-id" value="${item.id}">
                                   <input type="hidden" name="harga_pokok_produk[]" class="harga-pokok-hidden" value="${item.harga_pokok_pembelian || 0}">
                            </td>
                            <td class="px-4 py-2">
                                <input type="text" class="produk-nama w-40 px-2 py-1 border rounded text-sm bg-gray-50"
                                       name="produk_nama[]" 
                                       value="${item.nama_produk}" readonly>
                            </td>
                            <td class="px-4 py-2">
                                <input type="text" class="kategori w-24 px-2 py-1 border rounded text-sm bg-gray-50"
                                       name="kategori[]" 
                                       value="${item.kategori || '-'}" readonly>
                            </td>
                            <td class="px-4 py-2">
                                <input type="text" class="tipe-produk w-24 px-2 py-1 border rounded text-sm bg-gray-50"
                                       name="tipe_produk[]" 
                                       value="${item.tipe_produk || '-'}" readonly>
                            </td>
                            <td class="px-4 py-2">
                                <input type="text" class="unit-produk w-20 px-2 py-1 border rounded text-sm bg-gray-50"
                                       name="unit_produk[]" 
                                       value="${item.unit || '-'}" readonly>
                            </td>
                            <td class="px-4 py-2">
                                <input type="text" class="harga-price-list-display w-32 px-2 py-1 border rounded text-sm bg-gray-50"
                                       value="${hargaFormatted}" readonly>
                                <input type="hidden" name="harga_price_list[]" class="harga-price-list-hidden" value="${item.harga_price_list}">
                            </td>
                            
                            <td class="px-4 py-2">
                                <input type="number" name="qty[]"
                                       class="qty-input w-20 px-2 py-1 border border-gray-300 rounded text-sm" value="1" min="1">
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex flex-col space-y-1">
                                    <div class="flex items-center space-x-1">
                                        <input type="number" 
                                               name="diskon_persen_produk[]" 
                                               class="diskon-persen-produk w-16 px-2 py-1 border border-gray-300 rounded text-sm" 
                                               min="0" max="100" value="0"  step="0.01"   placeholder="%">
                                        <span class="text-sm text-gray-500">/</span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <input type="text" 
                                               name="diskon_rupiah_produk_display[]" 
                                               class="diskon-rupiah-produk-display w-24 px-2 py-1 border border-gray-300 rounded text-sm" 
                                               value="Rp 0" placeholder="Rp">
                                        <input type="hidden" name="diskon_rupiah_produk[]" class="diskon-rupiah-produk-hidden" value="0">
                                    </div>
                                </div>
                            </td>
                            <input type="hidden" name="harga_setelah_diskon_per_unit[]" class="harga-setelah-diskon-per-unit-hidden" 
           value="{{ $detail->diskon_nominal ? ($detail->harga - ($detail->diskon_nominal / $detail->qty)) : $detail->harga }}">
                            <td class="px-4 py-2">
                                <input type="text" class="total-display w-32 px-2 py-1 border rounded text-sm bg-gray-50"
                                       value="${hargaFormatted}" readonly>
                                <input type="hidden" name="total[]" class="total-hidden" value="${item.harga_price_list}">
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex space-x-2">
                                    <button type="button" class="hapus-aksesories text-red-600 hover:text-red-800" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                });

                let newRows = $(html);
                mainRow.after(newRows);

                // Hitung ulang untuk setiap baris baru
                newRows.each(function() {
                    hitungDiskonProduk(this);
                });
                
                updateGrandTotal();
            },
            error: function(xhr) {
                alert('Gagal mengambil data aksesoris: ' + xhr.responseText);
            }
        });
    });

    // Validasi submit form - cek duplikasi
    const btnSubmit = document.getElementById('btnSubmit');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function(e) {
            const produkIds = [];
            const produkDuplikat = [];
            let duplikat = false;
            
            document.querySelectorAll('.produk-id').forEach(input => {
                if (input.value) {
                    if (produkIds.includes(input.value)) {
                        duplikat = true;
                        const row = input.closest('tr');
                        const nama = row.querySelector('.produk-nama')?.value || 'Unknown';
                        produkDuplikat.push(nama);
                    } else {
                        produkIds.push(input.value);
                    }
                }
            });
            
            if (duplikat) {
                e.preventDefault();
                let pesan = 'TERDAPAT PRODUK DUPLIKAT!\n\n';
                pesan += 'Produk berikut duplikat:\n';
                produkDuplikat.forEach(nama => {
                    pesan += `- ${nama}\n`;
                });
                pesan += '\nHarap hapus produk duplikat sebelum menyimpan.';
                alert(pesan);
            }
        });
    }

});

// Ekspos fungsi ke global
window.pilihProduk = pilihProduk;
window.openModal = openModal;
window.closeModal = closeModal;
window.formatRupiah = formatRupiah;
window.formatInputRupiah = formatInputRupiah;
window.calculateTotals = calculateTotals;
window.updateGrandTotal = updateGrandTotal;
window.cekProdukSudahAda = cekProdukSudahAda;

window.onclick = function(event) {
    const modal = document.getElementById('produkModal');
    if (event.target == modal) {
        closeModal();
    }
}
// Di bagian script view generate-new.blade.php
document.getElementById('tipe')?.addEventListener('change', function() {
    let tipe = this.value;
    let noPenawaranInput = document.getElementById('no_penawaran');
    let noPenawaranLama = noPenawaranInput.value;
    
    if (tipe && noPenawaranLama) {
        // Ubah SPH-Q1 menjadi SPH-Q2, dll
        let newNumber = noPenawaranLama.replace(/SPH-Q[1-3]/, 'SPH-' + tipe);
        noPenawaranInput.value = newNumber;
    }
});
</script>

