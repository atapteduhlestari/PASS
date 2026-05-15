<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Parameter HPP</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Kelola parameter HPP produk</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                
                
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
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">
        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-5 p-4 bg-green-50 border border-green-200 rounded-xl flex gap-3">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-green-700">Berhasil!</p>
                    <p class="text-sm text-green-600">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Error Message --}}
        @if (session('error'))
            <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl flex gap-3">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-red-700">Error!</p>
                    <p class="text-sm text-red-600">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <a href="{{ route('admin.mst_parameter.create') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg transition-colors shadow-sm mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Parameter
                </a>

        {{-- Table Card --}}
        <div class="so-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jenis Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">HPP (%)</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Dibuat Oleh</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($paramaters as $index => $param)
                        <tr class="table-row-hover">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $paramaters->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $param->jenis_produk }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $param->hpp_parameter }}%
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $param->created_by ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $param->created_at ? \Carbon\Carbon::parse($param->created_at)->format('d/m/Y H:i') : '-' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex space-x-2">
                                    {{-- Edit Button --}}
                                    <a href="{{ route('admin.mst_parameter.edit', $param->id) }}" 
                                    class="table-action-btn btn-edit"
                                    title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    
                                    {{-- TOMBOL PERBARUI HARGA --}}
                                    <button type="button"
                                            onclick="confirmUpdateHarga({{ $param->id }}, '{{ $param->jenis_produk }}', {{ $param->hpp_parameter }})"
                                            class="table-action-btn btn-update"
                                            title="Perbarui Harga Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="mt-2 text-sm">Belum ada data parameter</p>
                                <a href="{{ route('admin.mst_parameter.create') }}" class="mt-2 text-indigo-600 hover:text-indigo-800 font-medium">
                                    + Tambah Parameter Baru
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($paramaters->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $paramaters->links() }}
            </div>
            @endif
        </div>
    </div>
{{-- Modal Konfirmasi Update Harga --}}
<div id="updateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50" style="display: none;">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-2">Perbarui Harga Produk</h3>
            
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500" id="modalMessage">
                    Apakah Anda yakin ingin memperbarui harga semua produk dengan jenis <span id="jenisProdukText"></span>?
                </p>
                <p class="text-xs text-gray-400 mt-2">
                    HPP akan dihitung ulang menggunakan nilai HPP baru: <span id="hppValueText"></span>%
                </p>
                <p class="text-xs font-semibold text-amber-600 mt-2">
                    ⚠️ Tindakan ini tidak dapat dibatalkan
                </p>
            </div>
            
            <div class="flex justify-center gap-3 px-4 py-3">
                <button id="cancelUpdate" 
                        class="px-4 py-2 bg-gray-200 text-gray-800 text-base font-medium rounded-md shadow-sm hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    Batal
                </button>
                <button id="confirmUpdate" 
                        class="px-4 py-2 bg-green-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Update Harga
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Loading Spinner --}}
<div id="loadingSpinner" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50" style="display: none;">
    <div class="relative top-1/3 mx-auto p-5 w-48 text-center">
        <div class="bg-white rounded-lg p-6">
            <svg class="animate-spin h-8 w-8 text-green-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="text-sm text-gray-600 mt-2">Memperbarui harga...</p>
        </div>
    </div>
</div>

<script>
// Data untuk modal update
let currentParamId = null;
let currentJenis = '';
let currentHpp = 0;

// Fungsi untuk menampilkan modal konfirmasi
function confirmUpdateHarga(paramId, jenis, hpp) {
    currentParamId = paramId;
    currentJenis = jenis;
    currentHpp = hpp;
    
    document.getElementById('jenisProdukText').textContent = jenis;
    document.getElementById('hppValueText').textContent = hpp;
    document.getElementById('modalMessage').innerHTML = 
        `Apakah Anda yakin ingin memperbarui harga semua produk dengan jenis <span class="font-semibold">${jenis}</span>?`;
    
    document.getElementById('updateModal').style.display = 'block';
}

// Tombol Batal
document.getElementById('cancelUpdate').addEventListener('click', function() {
    document.getElementById('updateModal').style.display = 'none';
});

// Tombol Konfirmasi Update
document.getElementById('confirmUpdate').addEventListener('click', function() {
    // Tutup modal
    document.getElementById('updateModal').style.display = 'none';
    
    // Tampilkan loading
    document.getElementById('loadingSpinner').style.display = 'block';
    
    // Kirim request ke server
    fetch('{{ route("admin.mst_parameter.update-harga") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            parameter_id: currentParamId,
            jenis_produk: currentJenis,
            hpp_baru: currentHpp
        })
    })
    .then(response => response.json())
    .then(data => {
        // Sembunyikan loading
        document.getElementById('loadingSpinner').style.display = 'none';
        
        if (data.success) {
            // Tampilkan notifikasi sukses
            alert(data.message);
            
            // Refresh halaman atau update UI
            window.location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        document.getElementById('loadingSpinner').style.display = 'none';
        alert('Terjadi kesalahan: ' + error);
    });
});

// Tutup modal jika klik di luar modal
window.onclick = function(event) {
    const modal = document.getElementById('updateModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>
</x-app-layout>

<style>
    .so-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.06);
    }

    .filter-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }
    .badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .badge-on_process   { background: #fef9c3; color: #854d0e; }
    .badge-on_process .badge-dot { background: #ca8a04; }
    .badge-pembayaran   { background: #dbeafe; color: #1e40af; }
    .badge-pembayaran .badge-dot { background: #3b82f6; }
    .badge-barang_terkirim { background: #ede9fe; color: #5b21b6; }
    .badge-barang_terkirim .badge-dot { background: #7c3aed; }
    .badge-selesai      { background: #dcfce7; color: #14532d; }
    .badge-selesai .badge-dot { background: #16a34a; }
    .badge-batal        { background: #fee2e2; color: #7f1d1d; }
    .badge-batal .badge-dot { background: #dc2626; }
    .badge-default      { background: #f1f5f9; color: #475569; }
    .badge-default .badge-dot { background: #94a3b8; }

    .stat-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 6px;
    }

    .table-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        transition: all 0.15s;
        text-decoration: none;
    }
    .btn-view   { color: #2563eb; background: #eff6ff; }
    .btn-view:hover { background: #dbeafe; }
    .btn-edit   { color: #d97706; background: #fffbeb; }
    .btn-edit:hover { background: #fef3c7; }
    .btn-print  { color: #059669; background: #f0fdf4; }
    .btn-print:hover { background: #dcfce7; }
    .btn-delete { color: #dc2626; background: #fef2f2; border: none; cursor: pointer; }
    .btn-delete:hover { background: #fee2e2; }

    .form-input-sm {
        height: 36px;
        font-size: 13px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0 10px;
        background: #fff;
        color: #1e293b;
        width: 100%;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .form-input-sm:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }

    .btn-primary {
        height: 36px;
        padding: 0 16px;
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s;
        white-space: nowrap;
    }
    .btn-primary:hover { background: #1d4ed8; }

    .btn-secondary {
        height: 36px;
        padding: 0 14px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s;
        white-space: nowrap;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .btn-secondary:hover { background: #e2e8f0; }

    .table-row-hover:hover { background: #f8fafc; }

    .empty-state {
        padding: 64px 20px;
        text-align: center;
        color: #94a3b8;
    }
    .empty-state svg { margin: 0 auto 12px; }

    .active-filters-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }
    .filter-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 500;
    }
    .filter-chip a {
        color: #93c5fd;
        text-decoration: none;
        font-size: 14px;
        line-height: 1;
    }
        .btn-update { 
        color: #059669; 
        background: #f0fdf4; 
    }
.btn-update:hover { 
    background: #dcfce7; 
    .filter-chip a:hover { color: #1d4ed8; }
    .badge-invoice       { background: #dbeafe; color: #1e40af; }
    .badge-invoice .badge-dot { background: #3b82f6; }
    .badge-down_payment  { background: #fef9c3; color: #854d0e; }
    .badge-down_payment .badge-dot { background: #ca8a04; }
    .badge-full_payment  { background: #dcfce7; color: #14532d; }
    .badge-full_payment .badge-dot { background: #16a34a; }
    .badge-packing       { background: #ede9fe; color: #5b21b6; }
    .badge-packing .badge-dot { background: #7c3aed; }
    .badge-on_shipment   { background: #ffe4e6; color: #9f1239; }
    .badge-on_shipment .badge-dot { background: #e11d48; }
    .badge-completed     { background: #22c55e; color: #ffffff; }
    .badge-completed .badge-dot { background: #ffffff; }
    .badge-canceled      { background: #fee2e2; color: #7f1d1f; }
    .badge-canceled .badge-dot { background: #dc2626; }
    .badge-default       { background: #f1f5f9; color: #475569; }
    .badge-default .badge-dot { background: #94a3b8; }
</style>