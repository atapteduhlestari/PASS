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
                        {{ __('Data Produk') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Kelola dan pantau data produk</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6 px-3 sm:px-4">
        <div class="bg-white shadow-lg rounded-lg sm:rounded-xl overflow-hidden">

            {{-- HEADER CARD --}}
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-4 sm:px-6 py-3 sm:py-4 flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <h3 class="text-white font-semibold text-sm sm:text-base">
                        Produk List
                    </h3>
                </div>
                @if(auth()->user()->hasRole('admin_pusat'))
                <a href="{{ route('admin.products.create') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-1 px-3 sm:px-4 py-1.5 sm:py-2 bg-white/20 hover:bg-white/30 text-white text-xs sm:text-sm rounded-lg transition">
                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Produk
                </a>
                @endif
            </div>

            {{-- FILTER SECTION --}}
            <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200 bg-gray-50">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-3.5 h-3.5 sm:w-4 sm:h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" 
                               id="searchProduct" 
                               placeholder="Cari nama produk atau kode..." 
                               class="w-full pl-8 sm:pl-9 pr-3 py-1.5 sm:py-2 text-xs sm:text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <select id="filterTipe" 
                                class="w-full px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Tipe</option>
                            @foreach($tipeOptions as $tipe)
                                <option value="{{ $tipe->tipe_produk }}">{{ ucfirst($tipe->tipe_produk) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <select id="filterKategori" 
                                class="w-full px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- DROPDOWN PER_PAGE --}}
                    <div>
                        <select id="perPageSelect" 
                                class="w-full px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per halaman</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per halaman</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per halaman</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- LOADING INDICATOR --}}
            <div id="loadingTable" class="hidden text-center py-8">
                <svg class="animate-spin w-6 h-6 sm:w-8 sm:h-8 mx-auto text-blue-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="text-xs sm:text-sm text-gray-500 mt-2">Memuat data...</p>
            </div>

            {{-- MOBILE CARD VIEW --}}
            <div id="mobileCardView" class="block sm:hidden divide-y divide-gray-100">
                {{-- Akan diisi oleh JavaScript --}}
            </div>

            {{-- DESKTOP TABLE VIEW --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">No</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">Foto</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">Kode</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">Nama Produk</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">Tipe</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">Kategori</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-left font-semibold text-gray-600 uppercase tracking-wider text-xs">Unit</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-right font-semibold text-gray-600 uppercase tracking-wider text-xs">Harga (Rp)</th>
                            <th class="px-3 sm:px-4 py-2 sm:py-3 text-center font-semibold text-gray-600 uppercase tracking-wider text-xs">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="productTableBody" class="divide-y divide-gray-200 bg-white">
                        {{-- Akan diisi oleh JavaScript --}}
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div id="paginationLinks" class="px-4 sm:px-6 py-3 sm:py-4 bg-gray-50 border-t border-gray-200">
                {{-- Akan diisi oleh JavaScript --}}
            </div>

        </div>
    </div>

    <style>
        @media (max-width: 640px) {
            .pagination nav { justify-content: center; }
            .pagination .relative block { padding: 0.5rem 0.75rem; font-size: 0.75rem; }
            button, a, [role="button"], select, input[type="submit"] { min-height: 40px; }
            select, input, textarea { font-size: 16px !important; }
        }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchProduct');
        const filterTipe = document.getElementById('filterTipe');
        const filterKategori = document.getElementById('filterKategori');
        const perPageSelect = document.getElementById('perPageSelect');
        const tableBody = document.getElementById('productTableBody');
        const paginationDiv = document.getElementById('paginationLinks');
        const loadingDiv = document.getElementById('loadingTable');
        const mobileContainer = document.getElementById('mobileCardView');
        let timeoutId = null;
        
        // Ambil nilai dari URL saat halaman dimuat
        function getFilterFromUrl() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('search')) searchInput.value = urlParams.get('search');
            if (urlParams.has('tipe')) filterTipe.value = urlParams.get('tipe');
            if (urlParams.has('kategori')) filterKategori.value = urlParams.get('kategori');
            if (urlParams.has('per_page') && perPageSelect) perPageSelect.value = urlParams.get('per_page');
        }
        
        // Update URL tanpa reload
        function updateUrl() {
            const params = new URLSearchParams();
            if (searchInput.value) params.set('search', searchInput.value);
            if (filterTipe.value) params.set('tipe', filterTipe.value);
            if (filterKategori.value) params.set('kategori', filterKategori.value);
            if (perPageSelect && perPageSelect.value) params.set('per_page', perPageSelect.value);
            
            const newUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
            window.history.pushState({}, '', newUrl);
        }
        
        function fetchProducts(page = null) {
            const keyword = searchInput.value;
            const tipe = filterTipe.value;
            const kategori = filterKategori.value;
            const perPage = perPageSelect ? perPageSelect.value : 10;
            
            loadingDiv.classList.remove('hidden');
            
            let url = `{{ route('products.index') }}?search=${encodeURIComponent(keyword)}&tipe=${encodeURIComponent(tipe)}&kategori=${encodeURIComponent(kategori)}&per_page=${perPage}&ajax=1`;
            if (page) url += `&page=${page}`;
            
            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                // Update desktop table
                if (tableBody) tableBody.innerHTML = data.html;
                
                // Update mobile view dari data yang sama
                updateMobileView(data.html);
                
                // Update pagination
                paginationDiv.innerHTML = data.pagination;
                
                // Re-attach event listener ke pagination links
                attachPaginationEvents();
                
                loadingDiv.classList.add('hidden');
                updateUrl();
            })
            .catch(error => {
                console.error('Error:', error);
                loadingDiv.classList.add('hidden');
                if (tableBody) tableBody.innerHTML = '<tr><td colspan="9" class="px-4 py-8 text-center text-red-500">Gagal memuat data</td></tr>';
            });
        }
        
        function updateMobileView(html) {
            if (!mobileContainer) return;
            
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const rows = doc.querySelectorAll('tr');
            
            if (rows.length === 0 || (rows.length === 1 && rows[0].innerText.includes('Belum ada data'))) {
                mobileContainer.innerHTML = `
                <div class="px-4 py-8 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <p class="text-sm">Belum ada data produk</p>
                    @if(auth()->user()->hasRole('admin_pusat'))
                    <a href="{{ route('admin.products.create') }}" class="inline-block mt-2 text-sm text-blue-600 hover:text-blue-800">+ Tambah produk pertama</a>
                    @endif
                </div>
                `;
                return;
            }
            
            let mobileHtml = '';
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 8) {
                    // Ambil foto (cell ke-1)
                    const fotoCell = cells[1];
                    const fotoImg = fotoCell?.querySelector('img');
                    const fotoHtml = fotoImg ? `<img src="${fotoImg.src}" class="w-12 h-12 object-cover rounded-lg border">` : 
                        `<div class="w-12 h-12 bg-gray-100 rounded-lg border flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>`;
                    
                    const kode = cells[2]?.innerText || '';
                    const nama = cells[3]?.innerText || '';
                    const tipe = cells[4]?.innerText || '';
                    const kategori = cells[5]?.innerText || '';
                    const unit = cells[6]?.innerText || '';
                    const harga = cells[7]?.innerText || '';
                    
                    // Ambil link aksi
                    const detailLink = cells[8]?.querySelector('a[href*="/products/"]')?.getAttribute('href') || '#';
                    const editLink = cells[8]?.querySelector('a[href*="/admin/products/edit"]')?.getAttribute('href') || '';
                    const deleteForm = cells[8]?.querySelector('form')?.outerHTML || '';
                    
                    mobileHtml += `
                    <div class="p-4 hover:bg-gray-50 transition border-b border-gray-100">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-center gap-3">
                                ${fotoHtml}
                                <div>
                                    <div class="font-semibold text-sm text-gray-800">${escapeHtml(nama)}</div>
                                    <div class="font-mono text-xs text-gray-500 mt-0.5">${escapeHtml(kode)}</div>
                                </div>
                            </div>
                            <div class="flex gap-1.5">
                                <a href="${detailLink}" class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition" title="Detail">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                ${editLink ? `<a href="${editLink}" class="inline-flex items-center justify-center w-8 h-8 bg-yellow-50 hover:bg-yellow-100 text-yellow-700 rounded-lg transition" title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>` : ''}
                                ${deleteForm ? deleteForm.replace('inline', 'inline-block') : ''}
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 mb-2 text-xs">
                            <div><span class="text-gray-500">Tipe:</span> <span class="text-gray-700 ml-1">${escapeHtml(tipe)}</span></div>
                            <div><span class="text-gray-500">Kategori:</span> <span class="text-gray-700 ml-1">${escapeHtml(kategori)}</span></div>
                            <div><span class="text-gray-500">Unit:</span> <span class="text-gray-700 ml-1">${escapeHtml(unit)}</span></div>
                            <div class="text-right"><span class="text-gray-800 font-semibold">${escapeHtml(harga)}</span></div>
                        </div>
                    </div>
                    `;
                }
            });
            
            mobileContainer.innerHTML = mobileHtml;
        }
        
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
        
        function attachPaginationEvents() {
            document.querySelectorAll('#paginationLinks a').forEach(link => {
                link.removeEventListener('click', handlePaginationClick);
                link.addEventListener('click', handlePaginationClick);
            });
        }
        
        function handlePaginationClick(e) {
            e.preventDefault();
            const url = new URL(this.href);
            const page = url.searchParams.get('page');
            fetchProducts(page);
        }
        
        function debounceFetch() {
            if (timeoutId) clearTimeout(timeoutId);
            timeoutId = setTimeout(() => fetchProducts(), 300);
        }
        
        // Initial load: ambil filter dari URL
        getFilterFromUrl();
        
        // Event listeners
        searchInput.addEventListener('input', debounceFetch);
        filterTipe.addEventListener('change', () => fetchProducts());
        filterKategori.addEventListener('change', () => fetchProducts());
        if (perPageSelect) {
            perPageSelect.addEventListener('change', () => fetchProducts());
        }
        
        // Handle browser back/forward
        window.addEventListener('popstate', function() {
            getFilterFromUrl();
            fetchProducts();
        });
        
        // Load initial data
        fetchProducts();
    });
    </script>
</x-app-layout>