<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Project Register
            </h2>
        </div>
    </x-slot>

    <style>
        /* Searchable Dropdown Styles */
#wilayah-container .form-select {
    cursor: pointer;
    user-select: none;
}

#wilayah-options .active {
    background-color: #dbeafe;
    color: #1e40af;
}

#wilayah-options .active span {
    color: #1e40af;
}

#wilayah-options div:hover {
    background-color: #f3f4f6;
}

#wilayah-dropdown {
    transform-origin: top;
    animation: dropdownFade 0.15s ease-out;
}

@keyframes dropdownFade {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
        .badge-bci {
    background: #dbeafe;
    color: #1e40af;
}

.badge-lpse {
    background: #f3e8ff;
    color: #6b21a5;
}

.badge-website {
    background: #d1fae5;
    color: #065f46;
}

.badge-sosmed {
    background: #fed7aa;
    color: #9b2c1d;
}

.badge-other {
    background: #f1f5f9;
    color: #475569;
}
        .form-control {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13.5px;
            color: #1e293b;
            background: #fff;
            transition: all 0.15s;
            outline: none;
        }
        
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }
        
        .form-select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13.5px;
            color: #1e293b;
            background: #fff;
            transition: all 0.15s;
            outline: none;
            cursor: pointer;
        }
        
        .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }
        
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        
        .badge-bci {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-other {
            background: #f1f5f9;
            color: #475569;
        }
        
        .badge-collaboration {
            background: #dcfce7;
            color: #166534;
        }
        
        .badge-non-collaboration {
            background: #fef9c3;
            color: #854d0e;
        }
        
        .badge-process {
            background: #fed7aa;
            color: #9b2c1d;
        }
        
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #3b82f6;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state svg {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            color: #cbd5e1;
        }
        
        .empty-state h3 {
            font-size: 18px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
        }
        
        .empty-state p {
            color: #94a3b8;
            font-size: 14px;
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
           <div class="flex justify-end mb-3">
    <a href="{{ route('admin-proyek.projects.create') }}" 
       class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
        + Tambah Project
    </a>
</div>
            {{-- Filter Section --}}
            <div class="bg-white rounded-lg shadow-sm p-4 mb-6 border border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    {{-- Search --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" 
                               id="filter-search" 
                               class="form-control" 
                               placeholder="Cari nama atau kode project..."
                               autocomplete="off">
                    </div>
                    
                  {{-- Wilayah - Searchable Dropdown --}}
<div class="relative" id="wilayah-container">
    <label class="block text-sm font-medium text-gray-700 mb-1">Wilayah</label>
    <div class="relative">
        {{-- Tombol dropdown --}}
        <div id="wilayah-search-btn" class="form-select flex items-center justify-between cursor-pointer bg-white">
            <span id="wilayah-selected-text" class="text-gray-500">Semua Wilayah</span>
            <svg class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </div>
        
        {{-- Hidden input untuk menyimpan nilai --}}
        <input type="hidden" id="filter-wilayah" value="">
        
        {{-- Dropdown menu --}}
        <div id="wilayah-dropdown" class="absolute z-50 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg hidden">
            {{-- Search input --}}
            <div class="p-2 border-b border-gray-100">
                <input type="text" 
                       id="wilayah-search-input" 
                       class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-blue-400" 
                       placeholder="Cari wilayah...">
            </div>
            
            {{-- Options list --}}
            <div id="wilayah-options" class="max-h-60 overflow-y-auto">
                <div class="p-2 hover:bg-gray-50 cursor-pointer transition-colors" data-value="" data-text="Semua Wilayah">
                    <span class="text-sm text-gray-700">Semua Wilayah</span>
                </div>
                @foreach($groupedWilayah as $w)
                    <div class="p-2 hover:bg-gray-50 cursor-pointer transition-colors" data-value="{{ $w['id'] }}" data-text="{{ $w['display_name'] }}">
                        <span class="text-sm text-gray-700">{{ $w['display_name'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
                    
                    {{-- Tipe Project --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sumber Informasi Proyek</label>
                        <select id="filter-tipe" class="form-select">
                            <option value="">Semua Tipe</option>
                            <option value="B">BCI Asia</option>
                            <option value="L">LPSE</option>
                            <option value="W">Website</option>
                            <option value="S">Sosial Media</option>
                            <option value="O">Other</option>
                        </select>
                    </div>
                    
                    {{-- Collaboration --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Collaboration</label>
                        <select id="filter-collaboration" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="C">Kolaborasi</option>
                            <option value="N">Tidak</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Table Section --}}
            <div class="bg-white rounded-lg shadow-sm overflow-hidden border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Project</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode Project</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SUmber Informasi Project</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Collaboration</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estimasi Biaya</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estimasi Mulai Konstruksi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estimasi Berakhir Konstruksi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                             </tr>
                        </thead>
                        <tbody id="projects-table-body" class="bg-white divide-y divide-gray-200">
                            {{-- State awal: kosong dengan pesan filter --}}
                            <tr>
                                <td colspan="9" class="empty-state">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <h3>Belum Ada Data</h3>
                                    <p>Silahkan pilih filter untuk menampilkan data project</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                {{-- Pagination (hidden awal) --}}
                <div id="pagination-links" class="px-6 py-4 border-t border-gray-200 bg-gray-50 hidden">
                    {{-- Pagination akan muncul setelah filter --}}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let currentPage = 1;
        let isLoading = false;
        let hasFilterApplied = false;

        function loadProjects() {
            const search = document.getElementById('filter-search').value;
            const wilayah = document.getElementById('filter-wilayah').value;
            const tipe = document.getElementById('filter-tipe').value;
            const collaboration = document.getElementById('filter-collaboration').value;
            
            // Cek apakah ada filter yang diterapkan
            hasFilterApplied = !!(search || wilayah || tipe || collaboration);
            
            // Jika belum ada filter, tampilkan pesan
            if (!hasFilterApplied) {
                const tbody = document.getElementById('projects-table-body');
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9" class="empty-state">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <h3>Belum Ada Data</h3>
                            <p>Silahkan pilih filter untuk menampilkan data project</p>
                        </td>
                    </tr>
                `;
                document.getElementById('pagination-links').classList.add('hidden');
                return;
            }
            
            if (isLoading) return;
            isLoading = true;
            
            // Show loading state
            const tbody = document.getElementById('projects-table-body');
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="px-6 py-8 text-center text-gray-500">
                        <div class="flex justify-center items-center gap-2">
                            <div class="loading-spinner"></div>
                            <span>Memuat data...</span>
                        </div>
                    </td>
                </tr>
            `;
            
            $.ajax({
                url: '{{ route("admin-proyek.projects.filter") }}',
                type: 'GET',
                data: {
                    search: search,
                    wilayah: wilayah,
                    tipe: tipe,
                    collaboration: collaboration,
                    page: currentPage
                },
                success: function(response) {
                    if (response.data && response.data.length > 0) {
                        renderProjectsTable(response.data);
                        renderPagination(response);
                        document.getElementById('pagination-links').classList.remove('hidden');
                    } else {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="9" class="empty-state">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <h3>Tidak Ada Data</h3>
                                    <p>Tidak ditemukan project dengan filter yang dipilih</p>
                                </td>
                            </tr>
                        `;
                        document.getElementById('pagination-links').classList.add('hidden');
                    }
                },
                error: function(xhr) {
                    console.error('Error loading projects:', xhr);
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-red-500">
                                <svg class="w-12 h-12 mx-auto mb-3 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p>Terjadi kesalahan saat memuat data</p>
                                <p class="text-sm text-gray-400 mt-1">Silakan coba lagi</p>
                            </td>
                        </tr>
                    `;
                    document.getElementById('pagination-links').classList.add('hidden');
                },
                complete: function() {
                    isLoading = false;
                }
            });
        }

       function renderProjectsTable(projects) {
    const tbody = document.getElementById('projects-table-body');
    tbody.innerHTML = '';
    
    // Mapping tipe ke label dan class
    const getTipeInfo = (tipe) => {
        switch(tipe) {
            case 'B':
                return { label: 'BCI Asia', class: 'badge-bci' };
            case 'L':
                return { label: 'LPSE', class: 'badge-lpse' };
            case 'W':
                return { label: 'Website', class: 'badge-website' };
            case 'S':
                return { label: 'Sosial Media', class: 'badge-sosmed' };
            case 'O':
                return { label: 'Other', class: 'badge-other' };
            default:
                return { label: '-', class: 'badge-other' };
        }
    };
    
    projects.forEach((project, index) => {
        const rowNumber = ((currentPage - 1) * 10) + index + 1;
        
        const tipeInfo = getTipeInfo(project.projectreg_type);
        
        let collabClass = '';
        let collabText = '';
        switch(project.collaboration) {
            case 'C':
                collabClass = 'badge-collaboration';
                collabText = 'Kolaborasi';
                break;
            case 'N':
                collabClass = 'badge-non-collaboration';
                collabText = 'Tidak';
                break;
            case 'P':
                collabClass = 'badge-process';
                collabText = 'Proses';
                break;
            default:
                collabClass = 'badge-other';
                collabText = '-';
        }
        
        const row = `
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">${rowNumber}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">${escapeHtml(project.projectreg_name)}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-500 font-mono">${escapeHtml(project.projectreg_code)}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="badge ${tipeInfo.class}">${tipeInfo.label}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="badge ${collabClass}">${collabText}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">
                        ${project.estimate_value ? formatRupiah(project.estimate_value) : '-'}
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-500">
                        ${project.estimate_const_start ? formatDate(project.estimate_const_start) : '-'}
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-500">
                        ${project.estimate_const_end ? formatDate(project.estimate_const_end) : '-'}
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex items-center gap-2">
                        {{-- Detail Button --}}
                        <a href="/admin-proyek/projects/${project.slug}" 
                           class="inline-flex items-center gap-1 px-2 py-1.5 bg-blue-50 text-blue-600 rounded-md hover:bg-blue-100 hover:text-blue-700 transition-all duration-200"
                           title="Detail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span class="text-xs">Detail</span>
                        </a>
                        
                        {{-- Edit Button --}}
                        <a href="/admin-proyek/projects/${project.slug}/edit" 
                           class="inline-flex items-center gap-1 px-2 py-1.5 bg-yellow-50 text-yellow-600 rounded-md hover:bg-yellow-100 hover:text-yellow-700 transition-all duration-200"
                           title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            <span class="text-xs">Edit</span>
                        </a>
                        
                        {{-- Delete Button --}}
                        <button onclick="deleteProject(${project.id})" 
                                class="inline-flex items-center gap-1 px-2 py-1.5 bg-red-50 text-red-600 rounded-md hover:bg-red-100 hover:text-red-700 transition-all duration-200"
                                title="Hapus">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span class="text-xs">Hapus</span>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', row);
    });
}

        function renderPagination(response) {
            const paginationDiv = document.getElementById('pagination-links');
            if (!response.last_page || response.last_page <= 1) {
                paginationDiv.classList.add('hidden');
                return;
            }
            
            paginationDiv.classList.remove('hidden');
            
            const currentPageNum = response.current_page || 1;
            const lastPage = response.last_page || 1;
            const from = response.from || 0;
            const to = response.to || 0;
            const total = response.total || 0;
            
            let html = '<div class="flex flex-col sm:flex-row justify-between items-center gap-4">';
            html += '<div class="text-sm text-gray-500">';
            html += `Menampilkan ${from} - ${to} dari ${total} data`;
            html += '</div>';
            html += '<div class="flex gap-2">';
            
            if (currentPageNum > 1) {
                html += `<button onclick="changePage(${currentPageNum - 1})" class="px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-100 transition text-sm">← Previous</button>`;
            } else {
                html += `<button disabled class="px-3 py-1 border border-gray-200 rounded-md bg-gray-100 text-gray-400 text-sm">← Previous</button>`;
            }
            
            html += `<span class="px-3 py-1 text-sm text-gray-600">Halaman ${currentPageNum} dari ${lastPage}</span>`;
            
            if (currentPageNum < lastPage) {
                html += `<button onclick="changePage(${currentPageNum + 1})" class="px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-100 transition text-sm">Next →</button>`;
            } else {
                html += `<button disabled class="px-3 py-1 border border-gray-200 rounded-md bg-gray-100 text-gray-400 text-sm">Next →</button>`;
            }
            
            html += '</div></div>';
            paginationDiv.innerHTML = html;
        }

        function changePage(page) {
            currentPage = page;
            loadProjects();
        }

        function formatRupiah(value) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
        }

        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function deleteProject(id) {
            if (confirm('Apakah Anda yakin ingin menghapus project ini?')) {
                $.ajax({
                    url: `/admin-proyek/projects/${id}`,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            loadProjects();
                            alert('Project berhasil dihapus');
                        }
                    },
                    error: function(xhr) {
                        alert('Gagal menghapus project');
                    }
                });
            }
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Tidak load data otomatis, biarkan kosong
            let searchTimeout;
            document.getElementById('filter-search').addEventListener('keyup', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    currentPage = 1;
                    loadProjects();
                }, 500);
            });
            
            document.getElementById('filter-wilayah').addEventListener('change', function() {
                currentPage = 1;
                loadProjects();
            });
            
            document.getElementById('filter-tipe').addEventListener('change', function() {
                currentPage = 1;
                loadProjects();
            });
            
            document.getElementById('filter-collaboration').addEventListener('change', function() {
                currentPage = 1;
                loadProjects();
            });
        });
        // ========== SEARCHABLE DROPDOWN WILAYAH ==========
(function() {
    const container = document.getElementById('wilayah-container');
    const searchBtn = document.getElementById('wilayah-search-btn');
    const dropdown = document.getElementById('wilayah-dropdown');
    const searchInput = document.getElementById('wilayah-search-input');
    const optionsContainer = document.getElementById('wilayah-options');
    const hiddenInput = document.getElementById('filter-wilayah');
    const selectedText = document.getElementById('wilayah-selected-text');
    
    let allOptions = [];
    
    // Simpan semua option asli
    function saveOptions() {
        const options = optionsContainer.querySelectorAll('[data-value]');
        allOptions = Array.from(options).map(opt => ({
            element: opt,
            value: opt.getAttribute('data-value'),
            text: opt.getAttribute('data-text'),
            html: opt.innerHTML
        }));
    }
    
    // Filter options berdasarkan search
    function filterOptions(searchTerm) {
        const term = searchTerm.toLowerCase().trim();
        
        allOptions.forEach(opt => {
            const text = opt.text.toLowerCase();
            if (term === '' || text.includes(term)) {
                opt.element.style.display = 'block';
            } else {
                opt.element.style.display = 'none';
            }
        });
    }
    
    // Set selected value
    function setSelectedValue(value, text) {
        hiddenInput.value = value;
        selectedText.textContent = text || 'Semua Wilayah';
        selectedText.classList.remove('text-gray-500');
        selectedText.classList.add('text-gray-900');
        
        // Update active class pada options
        allOptions.forEach(opt => {
            if (opt.value == value) {
                opt.element.classList.add('active');
            } else {
                opt.element.classList.remove('active');
            }
        });
        
        // Tutup dropdown setelah pilih
        dropdown.classList.add('hidden');
        
        // Trigger change event untuk load data
        currentPage = 1;
        loadProjects();
    }
    
    // Toggle dropdown
    function toggleDropdown(show) {
        if (show) {
            dropdown.classList.remove('hidden');
            searchInput.value = '';
            filterOptions('');
            searchInput.focus();
        } else {
            dropdown.classList.add('hidden');
        }
    }
    
    // Event listeners
    searchBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        const isHidden = dropdown.classList.contains('hidden');
        toggleDropdown(isHidden);
    });
    
    // Search input
    searchInput.addEventListener('input', function() {
        filterOptions(this.value);
    });
    
    // Click option
    optionsContainer.addEventListener('click', function(e) {
        const optionDiv = e.target.closest('[data-value]');
        if (optionDiv) {
            const value = optionDiv.getAttribute('data-value');
            const text = optionDiv.getAttribute('data-text');
            setSelectedValue(value, text);
        }
    });
    
    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function(e) {
        if (!container.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
    
    // Inisialisasi
    saveOptions();
    
    // Set default "Semua Wilayah" sebagai active
    const defaultOption = optionsContainer.querySelector('[data-value=""]');
    if (defaultOption) {
        defaultOption.classList.add('active');
    }
})();
    </script>
    @endpush
</x-app-layout>