<x-app-layout>
    <style>
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-slideInUp {
    animation: slideInUp 0.3s ease-out;
}
</style>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                        {{ __('Order Sales Tracking') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Monitoring dan tracking Sales Order</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6 px-3 sm:px-4">
        <div class="max-w-7xl mx-auto">
            
         {{-- SUMMARY CARDS - PROFESSIONAL & CLEAN --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    {{-- Total SO --}}
    <div class="bg-blue-600 rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-200">
        <p class="text-xs text-blue-100 uppercase tracking-wide">Total Sales Order</p>
        <p class="text-2xl font-bold text-white mt-2" id="total-so-count">0</p>
        <p class="text-xs text-blue-200 mt-1">Sales Order</p>
    </div>

    {{-- Total Nilai Setelah Diskon --}}
    <div class="bg-emerald-600 rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-200">
        <p class="text-xs text-emerald-100 uppercase tracking-wide">Total Nilai (Setelah Diskon)</p>
        <p class="text-2xl font-bold text-white mt-2" id="total-nilai-after-diskon">0</p>
        <p class="text-xs text-emerald-200 mt-1">Keseluruhan</p>
    </div>

    {{-- Total PPN --}}
    <div class="bg-purple-600 rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-200">
        <p class="text-xs text-purple-100 uppercase tracking-wide">Total PPN</p>
        <p class="text-2xl font-bold text-white mt-2" id="total-ppn">0</p>
        <p class="text-xs text-purple-200 mt-1">Keseluruhan</p>
    </div>

    {{-- Grand Total --}}
    <div class="bg-amber-600 rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-200">
        <p class="text-xs text-amber-100 uppercase tracking-wide">Grand Total</p>
        <p class="text-2xl font-bold text-white mt-2" id="grand-total-summary">0</p>
        <p class="text-xs text-amber-200 mt-1">Termasuk PPN</p>
    </div>
</div>
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl overflow-hidden">
                
                {{-- Header Filter - Modern Design --}}
           <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-4 sm:px-6 py-3 sm:py-4">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                            </div>
                            <h3 class="text-white font-semibold text-sm sm:text-base">Filter Pencarian</h3>
                        </div>
                        <div class="flex gap-2 w-full sm:w-auto">
                            <button id="btn-filter" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-white text-slate-700 rounded-xl text-xs sm:text-sm font-semibold hover:bg-slate-100 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                                <span class="hidden sm:inline">Cari Data</span>
                                <span class="sm:hidden">Cari</span>
                            </button>
                            <button id="btn-reset" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-white/10 text-white rounded-xl text-xs sm:text-sm font-semibold hover:bg-white/20 transition-all duration-200 backdrop-blur-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span class="hidden sm:inline">Reset Filter</span>
                                <span class="sm:hidden">Reset</span>
                            </button>
                            <button id="btn-export" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2 bg-emerald-500 text-white rounded-xl text-xs sm:text-sm font-semibold hover:bg-emerald-600 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                </svg>
                                <span class="hidden sm:inline">Export Excel</span>
                                <span class="sm:hidden">Export</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Filter Form - Modern Inputs --}}
                <div class="p-4 sm:p-6 border-b border-gray-100 bg-gradient-to-br from-gray-50 to-white">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        {{-- Partner --}}
                        <div class="group">
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1 flex items-center gap-1">
                                <span>🤝</span> Partner
                            </label>
                            @php $userRole = Auth::user()->role; @endphp
                            
                            @if($userRole == 'partner')
                                <input type="text" id="partner_text" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                                       value="{{ Auth::user()->partner->kode_partner ?? '' }} - {{ Auth::user()->partner->nama_perusahaan ?? '' }}" readonly>
                                <input type="hidden" id="partner_id" value="{{ Auth::user()->partner->id ?? '' }}">
                            @else
                                <select id="partner_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all cursor-pointer">
                                    <option value="">-- Semua Partner --</option>
                                    @if($userRole == 'sbu_koordinator')
                                        @foreach($partners as $partner)
                                            <option value="{{ $partner->id }}">{{ substr($partner->kode_partner ?? '', 0, 5) }} - {{ $partner->nama_perusahaan }}</option>
                                        @endforeach
                                    @elseif($userRole == 'admin_pusat')
                                        @foreach($allPartners as $partner)
                                            <option value="{{ $partner->id }}" data-sbu="{{ $partner->sbu_koordinator_id }}">{{ substr($partner->kode_partner ?? '', 0, 5) }} - {{ $partner->nama_perusahaan }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            @endif
                        </div>

                        {{-- Status SO --}}
                        <div class="group">
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1 flex items-center gap-1">
                                <span>📊</span> Status SO
                            </label>
                            <select id="status_so" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all cursor-pointer">
                                <option value="">-- Semua Status --</option>
                                <option value="invoice">Invoice</option>
                                <option value="down_payment">Down Payment</option>
                                <option value="full_payment">Full Payment</option>
                                <option value="packing">Packing</option>
                                <option value="on_shipment">On Shipment</option>
                                <option value="completed">Complete/Delivery</option>
                                <option value="canceled">Canceled</option>
                            </select>
                        </div>

                        {{-- SBU (Khusus Admin) --}}
                        @if($userRole == 'admin_pusat')
                        <div class="group">
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1 flex items-center gap-1">
                                <span>🏢</span> SBU
                            </label>
                            <select id="sbu_filter" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all cursor-pointer">
                                <option value="">-- Semua SBU --</option>
                                @foreach($sbus as $sbu)
                                    <option value="{{ $sbu->id }}">{{ $sbu->nama_sbu }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
                        <div class="group">
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1 flex items-center gap-1">
                                <span>🔍</span> Nomor SO
                            </label>
                            <input type="text" id="nomor_so" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                                   placeholder="Cari nomor SO...">
                        </div>

                        <div class="group">
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1 flex items-center gap-1">
                                <span>📝</span> Nama Proyek
                            </label>
                            <input type="text" id="nama_proyek" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" 
                                   placeholder="Cari nama proyek...">
                        </div>

                        <div class="group">
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1 flex items-center gap-1">
                                <span>📅</span> Due Date (Pipeline)
                            </label>
                            <div class="flex gap-2">
                                <input type="date" id="due_date_from" class="w-1/2 px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <input type="date" id="due_date_to" class="w-1/2 px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                        <div class="group">
                            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1 flex items-center gap-1">
                                <span>📆</span> Tanggal SO
                            </label>
                            <div class="flex gap-2">
                                <input type="date" id="tanggal_so_from" class="w-1/2 px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <input type="date" id="tanggal_so_to" class="w-1/2 px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Loading Animation --}}
                <div id="loadingTable" class="hidden text-center py-12">
                    <div class="inline-flex flex-col items-center gap-3">
                        <div class="relative">
                            <div class="w-12 h-12 border-4 border-gray-200 border-t-blue-600 rounded-full animate-spin"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-3 h-3 bg-blue-600 rounded-full animate-pulse"></div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-500 font-medium">Sedang memuat data...</p>
                    </div>
                </div>

                {{-- Desktop Table - Modern Design --}}
                <div class="hidden sm:block overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
    <tr>
        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Partner</th>
        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">SBU</th>
        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nomor SO</th>
        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nomor IR</th>
        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Proyek</th>
        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Sub Total</th>
        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Diskon</th>
        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">PPN</th>
        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Grand Total</th>
         <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>  {{-- TAMBAHKAN INI --}}
    </tr>
</thead>
                        <tbody id="table-body" class="bg-white divide-y divide-gray-100">
                            <tr>
                                <td colspan="10" class="px-4 py-12 text-center text-gray-400">
                                    <div class="flex flex-col items-center gap-2">
                                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                        <p>Memuat data...</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div id="mobile-card-container" class="block sm:hidden p-4 space-y-3"></div>

                {{-- Pagination --}}
                <div id="pagination-container" class="px-4 sm:px-6 py-4 bg-gray-50 border-t border-gray-200 hidden"></div>

            </div>
        </div>
    </div>

    {{-- MODAL DETAIL SALES ORDER --}}
<div id="modalDetailSO" class="fixed inset-0 z-50 hidden overflow-y-auto" style="background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px);">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden animate-slideInUp">
            {{-- Modal Header --}}
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4 flex justify-between items-center sticky top-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white" id="modal_so_number">Detail Order</h3>
                        <p class="text-xs text-blue-100" id="modal_so_nomor">Loading...</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button id="btn-print-modal" class="px-3 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-all flex items-center gap-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print PDF
                    </button>
                      {{-- Tombol Send to WA --}}
        <button id="btn-send-wa-modal" 
            class="px-3 py-2 bg-green-600/30 hover:bg-green-600/50 text-white rounded-lg transition-all flex items-center gap-2 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            Send to WA
        </button>
                    <button onclick="closeModalDetail()" class="w-8 h-8 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-all flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            
            {{-- Modal Body --}}
            <div class="overflow-y-auto p-6" style="max-height: calc(90vh - 80px);" id="modal-body-content">
                <div class="text-center py-8">
                    <div class="inline-block w-8 h-8 border-4 border-gray-200 border-t-blue-600 rounded-full animate-spin"></div>
                    <p class="text-gray-500 mt-2">Memuat detail...</p>
                </div>
            </div>
        </div>
    </div>
</div>


    {{-- Enhanced CSS Styles --}}
    <style>
        /* Modern Animations */
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.9); }
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-spin { animation: spin 0.8s linear infinite; }
        .animate-pulse { animation: pulse 1.5s ease-in-out infinite; }
        
        /* Modern Card Styles */
        .order-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            animation: slideInUp 0.3s ease-out;
        }
        
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -12px rgba(0, 0, 0, 0.15);
            border-color: #cbd5e1;
        }
        
        .order-card-body { padding: 16px; }
        
        .order-card-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 10px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .order-card-row:last-child { border-bottom: none; }
        
        .order-card-label {
            font-size: 12px;
            color: #6b7280;
            font-weight: 600;
            flex-shrink: 0;
            width: 100px;
            letter-spacing: 0.3px;
        }
        
        .order-card-value {
            font-size: 13px;
            color: #1f2937;
            font-weight: 500;
            text-align: right;
            word-break: break-word;
            flex: 1;
        }
        
        /* Modern Badge Styles */
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.3px;
            transition: all 0.2s ease;
        }
        
        .badge-status:hover {
            transform: scale(1.05);
        }
        
        .badge-status-down_payment { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706; }
        .badge-status-full_payment { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb; }
        .badge-status-packing { background: linear-gradient(135deg, #f3e8ff, #e9d5ff); color: #9333ea; }
        .badge-status-on_shipment { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4338ca; }
        .badge-status-completed { background: linear-gradient(135deg, #dcfce7, #bbf7d0); color: #166534; }
        .badge-status-canceled { background: linear-gradient(135deg, #fee2e2, #fecaca); color: #dc2626; }
        
        /* Table Row Hover Effect */
        .table-row-hover {
            transition: all 0.2s ease;
        }
        
        .table-row-hover:hover {
            background: linear-gradient(90deg, #f8fafc, #ffffff);
            transform: scale(1.01);
        }
        
        /* Modern Scrollbar */
        .overflow-x-auto::-webkit-scrollbar { height: 6px; }
        .overflow-x-auto::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 3px; }
        .overflow-x-auto::-webkit-scrollbar-thumb { 
            background: linear-gradient(135deg, #cbd5e1, #94a3b8);
            border-radius: 3px;
        }
        .overflow-x-auto::-webkit-scrollbar-thumb:hover { background: linear-gradient(135deg, #94a3b8, #64748b); }
        
        /* Mobile Responsive */
        @media (max-width: 640px) {
            select, input, button { 
                font-size: 16px !important; 
                min-height: 44px;
            }
            .order-card-label { width: 85px; font-size: 11px; }
            .order-card-value { font-size: 12px; }
        }
        
        /* Tablet Responsive */
        @media (min-width: 641px) and (max-width: 768px) {
            .order-card-label { width: 95px; }
        }
        
        /* Input Focus Effect */
        input:focus, select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        /* Button Hover Effects */
        .btn-hover-scale {
            transition: all 0.2s ease;
        }
        
        .btn-hover-scale:hover {
            transform: scale(1.05);
        }
        
        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
    </style>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // JavaScript functions (sama seperti sebelumnya)
        let currentPage = 1;
        let isLoading = false;
        let filterTimeout;
        
        let totalSummary = {
            total_count: 0,
            total_nilai_after_diskon: 0,
            total_ppn: 0,
            grand_total: 0
        };
        
        function updateSummary(data) {
    // Reset summary
    totalSummary = {
        total_count: data?.length || 0,
        total_setelah_diskon: 0,
        total_ppn: 0,
        grand_total: 0
    };
    
    // Hitung total dari data yang sudah ada
    if (data && data.length > 0) {
        $.each(data, function(index, item) {
            totalSummary.total_setelah_diskon += item.total_setelah_diskon || 0;
            totalSummary.total_ppn += item.ppn || 0;
            totalSummary.grand_total += item.grand_total || 0;
        });
    }
    
    // Update tampilan
    $('#total-so-count').text(totalSummary.total_count.toLocaleString('id-ID'));
    $('#total-nilai-after-diskon').text(formatRupiah(totalSummary.total_setelah_diskon));
    $('#total-ppn').text(formatRupiah(totalSummary.total_ppn));
    $('#grand-total-summary').text(formatRupiah(totalSummary.grand_total));
}
        
        function animateCounter(elementId, targetValue) {
            const element = $('#' + elementId);
            const startValue = parseInt(element.text()) || 0;
            const duration = 500;
            const stepTime = 20;
            const steps = duration / stepTime;
            const increment = (targetValue - startValue) / steps;
            let current = startValue;
            let step = 0;
            
            const interval = setInterval(() => {
                step++;
                current += increment;
                if (step >= steps) {
                    current = targetValue;
                    clearInterval(interval);
                }
                element.text(Math.round(current).toLocaleString('id-ID'));
            }, stepTime);
        }
        
        function loadData() {
            if (isLoading) return;
            isLoading = true;
            
            $('#loadingTable').removeClass('hidden');
            $('#table-body').html('<tr><td colspan="10" class="px-4 py-12 text-center text-gray-400"><div class="flex flex-col items-center gap-2"><svg class="w-12 h-12 text-gray-300 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg><p>Memuat data...</p></div></td></tr>');
            $('#mobile-card-container').html('<div class="text-center py-8"><div class="inline-block w-8 h-8 border-4 border-gray-200 border-t-blue-600 rounded-full animate-spin"></div><p class="text-gray-500 mt-2">Memuat data...</p></div>');
            
            const filters = {
                partner_id: $('#partner_id').val() || '',
                status_so: $('#status_so').val() || '',
                nomor_so: $('#nomor_so').val() || '',
                nama_proyek: $('#nama_proyek').val() || '',
                due_date_from: $('#due_date_from').val() || '',
                due_date_to: $('#due_date_to').val() || '',
                tanggal_so_from: $('#tanggal_so_from').val() || '',
                tanggal_so_to: $('#tanggal_so_to').val() || '',
                sbu_id: $('#sbu_filter').val() || '',
                page: currentPage
            };
            
            $.ajax({
                url: '{{ route("order-sales-tracking.data") }}',
                type: 'GET',
                data: filters,
                success: function(response) {
                    renderTable(response.data);
                    renderMobileCards(response.data);
                    renderPagination(response);
                    updateSummary(response.data);
                },
                error: function() {
                    $('#table-body').html('<tr><td colspan="10" class="px-4 py-12 text-center text-red-500"><div class="flex flex-col items-center gap-2"><svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><p>Gagal memuat data</p></div></td></tr>');
                    $('#mobile-card-container').html('<div class="text-center py-8 text-red-500"><svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><p>Gagal memuat data</p></div>');
                    updateSummary([]);
                },
                complete: function() {
                    $('#loadingTable').addClass('hidden');
                    isLoading = false;
                }
            });
        }
        
      function renderTable(data) {
    const tbody = $('#table-body');
    tbody.empty();
    
    if (!data || data.length === 0) {
        tbody.html('<tr><td colspan="12" class="px-4 py-12 text-center text-gray-400"><div class="flex flex-col items-center gap-2"><svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg><p>Tidak ada data</p></div></td>');
        return;
    }
    
    $.each(data, function(index, item) {
        const num = ((currentPage - 1) * 10) + index + 1;
        const statusClass = {
            'down_payment': 'badge-status-down_payment',
            'full_payment': 'badge-status-full_payment',
            'packing': 'badge-status-packing',
            'on_shipment': 'badge-status-on_shipment',
            'completed': 'badge-status-completed',
            'canceled': 'badge-status-canceled'
        }[item.status_so] || 'bg-gray-100 text-gray-700';
        
        const statusLabel = {
            'down_payment': 'Down Payment',
            'full_payment': 'Full Payment',
            'packing': 'Packing',
            'on_shipment': 'On Shipment',
            'completed': 'Complete',
            'canceled': 'Canceled'
        }[item.status_so] || item.status_so;
        
        // Format Nomor IR
        let irDisplay = '';
        if (item.nomor_ir) {
            irDisplay = `<span class="text-sm font-mono text-green-600">${escapeHtml(item.nomor_ir)}</span>`;
        } else {
            irDisplay = `<span class="text-xs text-orange-500">⚠️ Belum Buat IR</span>`;
        }
        
        const row = `
            <tr class="table-row-hover transition-all duration-200">
                <td class="px-4 py-3 text-sm font-medium text-gray-900">${num}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(item.nama_partner || '-')}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(item.nama_sbu || '-')}</td>
                <td class="px-4 py-3"><span class="badge-status ${statusClass}">${statusLabel}</span></td>
                <td class="px-4 py-3 text-sm font-mono font-medium text-gray-900">${escapeHtml(item.nomor_so || '-')}</td>
                <td class="px-4 py-3 text-sm">${irDisplay}</td>
                <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(item.nama_proyek || '-')}</td>
                <td class="px-4 py-3 text-right text-sm font-medium text-gray-900">${formatRupiah(item.sub_total)}</td>
                <td class="px-4 py-3 text-right text-sm text-gray-700">${formatRupiah(item.diskon)}</td>
                <td class="px-4 py-3 text-right text-sm text-gray-700">${formatRupiah(item.ppn)}</td>
                <td class="px-4 py-3 text-right text-sm font-bold text-blue-600">${formatRupiah(item.grand_total)}</td>
                <td class="px-4 py-3 text-center">
                    <button onclick="openModalDetail('${item.slug}')" class="text-blue-600 hover:text-blue-800 transition-all" title="Lihat Detail">
                        <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}
function renderMobileCards(data) {
    const container = $('#mobile-card-container');
    container.empty();
    
    if (!data || data.length === 0) {
        container.html('<div class="text-center py-8 text-gray-400"><svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg><p>Tidak ada data</p></div>');
        return;
    }
    
    $.each(data, function(index, item) {
        const num = ((currentPage - 1) * 10) + index + 1;
        const statusClass = {
            'down_payment': 'badge-status-down_payment',
            'full_payment': 'badge-status-full_payment',
            'packing': 'badge-status-packing',
            'on_shipment': 'badge-status-on_shipment',
            'completed': 'badge-status-completed',
            'canceled': 'badge-status-canceled'
        }[item.status_so] || 'bg-gray-100 text-gray-700';
        
        const statusLabel = {
            'down_payment': 'Down Payment',
            'full_payment': 'Full Payment',
            'packing': 'Packing',
            'on_shipment': 'On Shipment',
            'completed': 'Complete',
            'canceled': 'Canceled'
        }[item.status_so] || item.status_so;
        
        // Format IR info
        let irDisplay = '';
        if (item.nomor_ir) {
            irDisplay = `<span class="font-mono text-green-600">${escapeHtml(item.nomor_ir)}</span>`;
        } else {
            irDisplay = `<span class="text-orange-500">⚠️ Belum Buat IR</span>`;
        }
        
        const card = `
            <div class="order-card">
                <div class="order-card-body">
                    <div class="order-card-row">
                        <span class="order-card-label">#${num}</span>
                        <span class="order-card-value"><span class="badge-status ${statusClass}">${statusLabel}</span></span>
                    </div>
                    <div class="order-card-row">
                        <span class="order-card-label">Partner</span>
                        <span class="order-card-value">${escapeHtml(item.nama_partner || '-')}</span>
                    </div>
                    <div class="order-card-row">
                        <span class="order-card-label">SBU</span>
                        <span class="order-card-value">${escapeHtml(item.nama_sbu || '-')}</span>
                    </div>
                    <div class="order-card-row">
                        <span class="order-card-label">Nomor SO</span>
                        <span class="order-card-value font-mono">${escapeHtml(item.nomor_so || '-')}</span>
                    </div>
                    <div class="order-card-row">
                        <span class="order-card-label">Nomor IR</span>
                        <span class="order-card-value">${irDisplay}</span>
                    </div>
                    <div class="order-card-row">
                        <span class="order-card-label">Nama Proyek</span>
                        <span class="order-card-value">${escapeHtml(item.nama_proyek || '-')}</span>
                    </div>
                    <div class="order-card-row">
                        <span class="order-card-label">Grand Total</span>
                        <span class="order-card-value font-bold text-blue-600">${formatRupiah(item.grand_total)}</span>
                    </div>
                    <div class="order-card-row">
                        <span class="order-card-label">Aksi</span>
                        <span class="order-card-value">
                            <button onclick="openModalDetail('${item.slug}')" class="text-blue-600 hover:text-blue-800 transition-all" title="Lihat Detail">
                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </span>
                    </div>
                </div>
            </div>
        `;
        container.append(card);
    });
}
        
        function renderPagination(response) {
            const container = $('#pagination-container');
            if (!response.last_page || response.last_page <= 1) {
                container.addClass('hidden').empty();
                return;
            }
            
            container.removeClass('hidden');
            const current = response.current_page;
            const last = response.last_page;
            const from = response.from || 0;
            const to = response.to || 0;
            const total = response.total || 0;
            
            let html = '<div class="flex flex-col sm:flex-row justify-between items-center gap-4">';
            html += `<div class="text-sm text-gray-600">Menampilkan <span class="font-semibold">${from}</span> - <span class="font-semibold">${to}</span> dari <span class="font-semibold">${total}</span> data</div>`;
            html += '<div class="flex flex-wrap gap-2 justify-center">';
            
            if (current > 1) html += `<button onclick="changePage(${current - 1})" class="px-4 py-2 rounded-xl border border-gray-300 hover:bg-gray-100 text-sm font-medium transition-all hover:scale-105">« Sebelumnya</button>`;
            else html += `<button class="px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-400 text-sm cursor-not-allowed">« Sebelumnya</button>`;
            
            let start = Math.max(1, current - 2);
            let end = Math.min(last, current + 2);
            if (start > 1) html += `<button onclick="changePage(1)" class="px-4 py-2 rounded-xl border border-gray-300 hover:bg-gray-100 text-sm font-medium transition-all hover:scale-105">1</button>`;
            if (start > 2) html += `<span class="px-2 text-gray-400">...</span>`;
            for (let i = start; i <= end; i++) {
                if (i === current) html += `<button class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-sm font-semibold shadow-md">${i}</button>`;
                else html += `<button onclick="changePage(${i})" class="px-4 py-2 rounded-xl border border-gray-300 hover:bg-gray-100 text-sm font-medium transition-all hover:scale-105">${i}</button>`;
            }
            if (end < last - 1) html += `<span class="px-2 text-gray-400">...</span>`;
            if (end < last) html += `<button onclick="changePage(${last})" class="px-4 py-2 rounded-xl border border-gray-300 hover:bg-gray-100 text-sm font-medium transition-all hover:scale-105">${last}</button>`;
            
            if (current < last) html += `<button onclick="changePage(${current + 1})" class="px-4 py-2 rounded-xl border border-gray-300 hover:bg-gray-100 text-sm font-medium transition-all hover:scale-105">Selanjutnya »</button>`;
            else html += `<button class="px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-400 text-sm cursor-not-allowed">Selanjutnya »</button>`;
            
            html += '</div></div>';
            container.html(html);
        }
        
        function changePage(page) {
            currentPage = page;
            loadData();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        function resetFilters() {
            $('#partner_id').val('');
            $('#status_so').val('');
            $('#nomor_so').val('');
            $('#nama_proyek').val('');
            $('#due_date_from').val('');
            $('#due_date_to').val('');
            $('#tanggal_so_from').val('');
            $('#tanggal_so_to').val('');
            if ($('#sbu_filter').length) $('#sbu_filter').val('');
            currentPage = 1;
            loadData();
        }
        
        function formatRupiah(amount) {
            if (!amount && amount !== 0) return '-';
            return Number(amount).toLocaleString('id-ID');
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            return $('<div/>').text(text).html();
        }
        
        $(document).ready(function() {
            loadData();
            $('#btn-filter').on('click', function() { currentPage = 1; loadData(); });
            $('#btn-reset').on('click', resetFilters);
            $('#btn-export').on('click', function() {
                const filters = {
                    partner_id: $('#partner_id').val() || '',
                    status_so: $('#status_so').val() || '',
                    nomor_so: $('#nomor_so').val() || '',
                    nama_proyek: $('#nama_proyek').val() || '',
                    due_date_from: $('#due_date_from').val() || '',
                    due_date_to: $('#due_date_to').val() || '',
                    tanggal_so_from: $('#tanggal_so_from').val() || '',
                    tanggal_so_to: $('#tanggal_so_to').val() || '',
                    sbu_id: $('#sbu_filter').val() || ''
                };
                window.location.href = "{{ route('order-sales-tracking.export') }}?" + new URLSearchParams(filters);
            });
            
            $('#sbu_filter').on('change', function() {
                const sbuId = $(this).val();
                if (sbuId) {
                    $('#partner_id option').each(function() {
                        $(this).toggle($(this).data('sbu') == sbuId || !$(this).data('sbu'));
                    });
                    $('#partner_id').val('');
                } else {
                    $('#partner_id option').show();
                    $('#partner_id').val('');
                }
                currentPage = 1;
                loadData();
            });
            
            ['#nomor_so', '#nama_proyek'].forEach(sel => {
                $(sel).on('keyup', function() {
                    clearTimeout(filterTimeout);
                    filterTimeout = setTimeout(() => { currentPage = 1; loadData(); }, 500);
                });
            });
            
            ['#status_so', '#due_date_from', '#due_date_to', '#tanggal_so_from', '#tanggal_so_to', '#partner_id'].forEach(sel => {
                $(sel).on('change', function() { currentPage = 1; loadData(); });
            });
        });

        let currentDetailData = null;

// Fungsi untuk membuka modal detail
function openModalDetail(soSlug) {
    $('#modalDetailSO').removeClass('hidden');
    $('#modal-body-content').html(`
        <div class="text-center py-8">
            <div class="inline-block w-8 h-8 border-4 border-gray-200 border-t-blue-600 rounded-full animate-spin"></div>
            <p class="text-gray-500 mt-2">Memuat detail Sales Order...</p>
        </div>
    `);
    
    $.ajax({
        url: `/order-sales-tracking/detail/${soSlug}`,
        type: 'GET',
        success: function(response) {
            currentDetailData = response;
            renderModalDetail(response);
        },
        error: function() {
            $('#modal-body-content').html(`
                <div class="text-center py-8 text-red-500">
                    <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p>Gagal memuat detail</p>
                </div>
            `);
        }
    });
}

function closeModalDetail() {
    $('#modalDetailSO').addClass('hidden');
    currentDetailData = null;
}

function renderModalDetail(data) {
    const so = data.sales_order;
    const trackings = data.trackings || [];
    const photos = data.photos || {};
    
    // Simpan nomor WA dan info ke tombol
    const btnSendWA = document.getElementById('btn-send-wa-modal');
    if (so.wa_number) {
        btnSendWA.removeAttribute('disabled');
        btnSendWA.classList.remove('opacity-50', 'cursor-not-allowed');
        btnSendWA.setAttribute('data-wa-number', so.wa_number);
        btnSendWA.setAttribute('data-no-penawaran', so.no_penawaran || '');
        btnSendWA.setAttribute('data-so-number', so.nomor_so || '');
        btnSendWA.setAttribute('data-nama-proyek', so.nama_proyek || '');
        btnSendWA.setAttribute('data-status', so.status || '');
        btnSendWA.title = 'Kirim via WhatsApp';
    } else {
        btnSendWA.setAttribute('disabled', 'disabled');
        btnSendWA.classList.add('opacity-50', 'cursor-not-allowed');
        btnSendWA.title = 'Nomor WA partner tidak tersedia';
    }
    // Format status badge
    const statusClass = {
        'down_payment': 'badge-status-down_payment',
        'full_payment': 'badge-status-full_payment',
        'packing': 'badge-status-packing',
        'on_shipment': 'badge-status-on_shipment',
        'completed': 'badge-status-completed',
        'canceled': 'badge-status-canceled'
    }[so.status] || 'bg-gray-100 text-gray-700';
    
    const statusLabel = {
        'down_payment': 'Down Payment',
        'full_payment': 'Full Payment',
        'packing': 'Packing',
        'on_shipment': 'On Shipment',
        'completed': 'Completed/Delivered',
        'canceled': 'Canceled'
    }[so.status] || so.status;
    
    let html = `
        {{-- Header Info --}}
        <div class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-5 mb-5 border border-gray-100">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Nomor SO</p>
                    <p class="text-lg font-mono font-bold text-gray-800">${escapeHtml(so.nomor_so || '-')}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Status</p>
                    <p><span class="badge-status ${statusClass}">${statusLabel}</span></p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Partner</p>
                    <p class="text-gray-800 font-medium">${escapeHtml(so.nama_partner || '-')}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">SBU</p>
                    <p class="text-gray-800 font-medium">${escapeHtml(so.nama_sbu || '-')}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Nama Proyek</p>
                    <p class="text-gray-800">${escapeHtml(so.nama_proyek || '-')}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Tanggal SO</p>
                    <p class="text-gray-800">${so.tanggal_so ? new Date(so.tanggal_so).toLocaleDateString('id-ID') : '-'}</p>
                </div>
            </div>
        </div>
        
        {{-- Informasi Pengiriman --}}
        <div class="bg-blue-50 rounded-xl p-5 mb-5 border border-blue-100">
            <h4 class="text-sm font-semibold text-blue-800 mb-3 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Informasi Pengiriman
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs text-gray-600">Nomor Resi</p>
                    <p class="font-medium text-gray-800">${escapeHtml(so.nomor_resi || '-')}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-600">Jasa Pengiriman</p>
                    <p class="font-medium text-gray-800">${escapeHtml(so.jasa_pengiriman || '-')}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-600">Nomor BPB</p>
                    <p class="font-medium text-gray-800">${escapeHtml(so.nomor_bpb || '-')}</p>
                </div>
            </div>
        </div>
        
        {{-- History Tracking --}}
        <div class="mb-5">
            <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                History Tracking Status
            </h4>
            <div class="space-y-3">
    `;
    
    if (trackings.length === 0) {
        html += `<div class="text-center py-4 text-gray-400 bg-gray-50 rounded-lg">Belum ada history tracking</div>`;
    } else {
        $.each(trackings, function(idx, tracking) {
            const statusTrackClass = {
                'packing': 'border-l-blue-500',
                'on_shipment': 'border-l-green-500',
                'completed': 'border-l-emerald-500',
                'canceled': 'border-l-red-500'
            }[tracking.status_so] || 'border-l-gray-300';
            
            html += `
                <div class="bg-gray-50 rounded-lg p-4 border-l-4 ${statusTrackClass}">
                    <div class="flex justify-between items-start flex-wrap gap-2">
                       <div>
    <span class="font-semibold text-sm uppercase">${escapeHtml(tracking.status_so || '-')}</span>
    
    ${(() => {
        const status = tracking.status_so;
        const date = tracking.rencana_tanggal_kirim || tracking.tanggal_pengiriman || tracking.created_at;
        
        if (!date) return '';
        
        let label = '';
        let icon = '';
        
        switch(status) {
            case 'preparetion':
            case 'preparation':
                label = '📅 Rencana Kirim';
                
                break;
            case 'packing':
                label = '📦 Tanggal Packing';
              
                break;
            case 'on_shipment':
                label = '🚚 Estimasi Tiba';
              
                break;
            case 'completed':
                label = '✅ Tanggal Selesai';
               
                break;
            case 'canceled':
                label = '❌ Tanggal Batal';
               
                break;
            default:
                label = '📅 Tanggal';
              
        }
        
        return `<span class="text-xs text-gray-500 ml-2">${icon} ${label}: ${new Date(date).toLocaleDateString('id-ID')}</span>`;
    })()}
</div>
                        <span class="text-xs text-gray-400">${tracking.created_at ? new Date(tracking.created_at).toLocaleString('id-ID') : '-'}</span>
                    </div>
                    ${tracking.keterangan ? `<p class="text-sm text-gray-600 mt-2">📝 ${escapeHtml(tracking.keterangan)}</p>` : ''}
                    
                    {{-- Foto-foto --}}
                    <div class="flex gap-2 mt-3 flex-wrap" id="photos-tracking-${tracking.id}"></div>
                </div>
            `;
        });
    }
    
    html += `
            </div>
        </div>
    `;
    
    $('#modal-body-content').html(html);
    
    // Load foto untuk setiap tracking
    if (photos && Object.keys(photos).length > 0) {
        $.each(photos, function(trackingId, photoList) {
            const container = $(`#photos-tracking-${trackingId}`);
            if (container.length && photoList.length) {
                $.each(photoList, function(idx, photo) {
                    container.append(`
                        <a href="/storage/${photo.url_foto}" target="_blank" class="relative group">
                            <img src="/storage/${photo.url_foto}" class="w-16 h-16 object-cover rounded-lg border hover:shadow-md transition">
                            <span class="absolute bottom-0 left-0 right-0 bg-black/50 text-white text-xs text-center rounded-b-lg opacity-0 group-hover:opacity-100 transition">Lihat</span>
                        </a>
                    `);
                });
            }
        });
    }
    
    // Set modal title
    $('#modal_so_number').text(`Detail Sales Order`);
    $('#modal_so_nomor').text(so.nomor_so || '-');
}

// Fungsi print modal ke PDF (compact + full color)
function printModalToPDF() {
    if (!currentDetailData) return;
    
    const so = currentDetailData.sales_order;
    const trackings = currentDetailData.trackings || [];
    const photos = currentDetailData.photos || {};
    
    // Ambil base URL dari browser
    const baseUrl = window.location.origin;
    
    // Buat HTML untuk print
    let trackingHtml = '';
    
    if (trackings.length === 0) {
        trackingHtml = '<div style="text-align:center; padding:20px; color:#999;">Belum ada history tracking</div>';
    } else {
        // Urutkan dari yang terlama ke terbaru
        const sortedTrackings = [...trackings].reverse();
        
        sortedTrackings.forEach(function(tracking) {
            let dateLabel = '';
            let dateValue = '';
            let statusLabel = '';
            let statusColor = '';
            let statusBg = '';
            
            switch(tracking.status_so) {
                case 'preparetion':
                case 'preparation':
                    dateLabel = '📅 Rencana Kirim';
                    dateValue = tracking.rencana_tanggal_kirim ? new Date(tracking.rencana_tanggal_kirim).toLocaleDateString('id-ID') : '';
                    statusLabel = 'Preparation';
                    statusColor = '#1e40af';
                    statusBg = '#dbeafe';
                    break;
                case 'packing':
                    dateLabel = '📦 Tanggal Packing';
                    dateValue = tracking.rencana_tanggal_kirim ? new Date(tracking.rencana_tanggal_kirim).toLocaleDateString('id-ID') : '';
                    statusLabel = 'Packing';
                    statusColor = '#9a3412';
                    statusBg = '#ffedd5';
                    break;
                case 'on_shipment':
                    dateLabel = '🚚 Estimasi Tiba';
                    dateValue = tracking.rencana_tanggal_kirim ? new Date(tracking.rencana_tanggal_kirim).toLocaleDateString('id-ID') : '';
                    statusLabel = 'On Shipment';
                    statusColor = '#b45309';
                    statusBg = '#fef3c7';
                    break;
                case 'completed':
                    dateLabel = '✅ Tanggal Selesai';
                    dateValue = tracking.created_at ? new Date(tracking.created_at).toLocaleDateString('id-ID') : '';
                    statusLabel = 'Completed';
                    statusColor = '#166534';
                    statusBg = '#dcfce7';
                    break;
                case 'canceled':
                    dateLabel = '❌ Tanggal Batal';
                    dateValue = tracking.created_at ? new Date(tracking.created_at).toLocaleDateString('id-ID') : '';
                    statusLabel = 'Canceled';
                    statusColor = '#991b1b';
                    statusBg = '#fee2e2';
                    break;
            }
            
            // Foto untuk tracking ini
            let fotoHtml = '';
            if (photos[tracking.id] && photos[tracking.id].length > 0) {
                fotoHtml = '<div style="display: flex; gap: 8px; margin-top: 8px; flex-wrap: wrap;">';
                photos[tracking.id].forEach(function(photo) {
                    const fullImageUrl = baseUrl + '/storage/' + photo.url_foto;
                    fotoHtml += `
                        <img src="${fullImageUrl}" 
                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                    `;
                });
                fotoHtml += '</div>';
            }
            
            trackingHtml += `
                <div style="display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid #e5e7eb;">
                    <div style="min-width: 100px;">
                        <div style="font-size: 11px; font-weight: 600; color: #1e40af;">${dateValue || '-'}</div>
                    </div>
                    <div style="flex: 1;">
                        <div style="display: inline-block; font-size: 11px; font-weight: bold; color: ${statusColor}; background: ${statusBg}; padding: 2px 10px; border-radius: 20px; margin-bottom: 6px;">
                            ${escapeHtml(statusLabel)}
                        </div>
                        ${tracking.keterangan ? `<div style="font-size: 11px; color: #4b5563; margin-top: 6px;">📝 ${escapeHtml(tracking.keterangan)}</div>` : ''}
                        ${fotoHtml}
                    </div>
                </div>
            `;
        });
    }
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Sales Order Tracking - ${so.nomor_so || 'Detail'}</title>
            <meta charset="utf-8">
            <style>
                @media print {
                    body {
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                        background-color: #f5f7fa;
                    }
                    .no-break {
                        break-inside: avoid;
                        page-break-inside: avoid;
                    }
                    .print-container {
                        box-shadow: none;
                        margin: 0;
                        padding: 0;
                    }
                    .status-badge {
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                    }
                }
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                body {
                    font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
                    padding: 16px;
                    color: #1e293b;
                    background: #f5f7fa;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .print-container {
                    max-width: 700px;
                    margin: 0 auto;
                    background: white;
                    border-radius: 12px;
                    overflow: hidden;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                }
                .header {
                    text-align: center;
                    padding: 20px 16px 16px;
                    background: #1e40af;
                    color: white;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .header h1 {
                    margin: 0;
                    font-size: 18px;
                    font-weight: 600;
                    letter-spacing: 1px;
                }
                .header h5 {
                    margin: 4px 0 0;
                    font-size: 10px;
                    font-weight: 400;
                    opacity: 0.9;
                }
                .header p {
                    margin: 8px 0 0;
                    font-size: 11px;
                    font-weight: 500;
                    background: rgba(255,255,255,0.2);
                    display: inline-block;
                    padding: 3px 12px;
                    border-radius: 20px;
                }
                .content {
                    padding: 16px;
                }
                .section {
                    margin-bottom: 16px;
                }
                .section-title {
                    font-size: 13px;
                    font-weight: bold;
                    color: #1e40af;
                    border-left: 3px solid #3b82f6;
                    padding-left: 10px;
                    margin-bottom: 10px;
                }
                .grid-2 {
                    display: grid;
                    grid-template-columns: repeat(2, 1fr);
                    gap: 10px;
                }
                .info-box {
                    background: #f8fafc;
                    border-radius: 10px;
                    padding: 12px;
                    margin-bottom: 12px;
                    border: 1px solid #e2e8f0;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .info-label {
                    font-size: 9px;
                    color: #64748b;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    margin-bottom: 3px;
                }
                .info-value {
                    font-size: 12px;
                    font-weight: 500;
                    color: #1e293b;
                }
                .shipping-box {
                    background: #eff6ff;
                    border-radius: 10px;
                    padding: 12px;
                    margin-bottom: 12px;
                    border: 1px solid #bfdbfe;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .footer {
                    text-align: center;
                    padding: 12px;
                    background: #f8fafc;
                    border-top: 1px solid #e2e8f0;
                    font-size: 9px;
                    color: #94a3b8;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .no-data {
                    text-align: center;
                    padding: 20px;
                    color: #999;
                    font-size: 12px;
                }
            </style>
        </head>
        <body>
            <div class="print-container">
                <div class="header">
                    <h1>TRACKING SALES ORDER</h1>
                    <h5>PT. ATAP TEDUH LESTARI</h5>
                    <p>${escapeHtml(so.nomor_so || '-')}</p>
                </div>
                
                <div class="content">
                    <div class="info-box">
                        <div class="grid-2">
                            <div>
                                <div class="info-label">Nomor SO</div>
                                <div class="info-value">${escapeHtml(so.nomor_so || '-')}</div>
                            </div>
                            <div>
                                <div class="info-label">Status</div>
                                <div class="info-value">${escapeHtml(so.status || '-')}</div>
                            </div>
                            <div>
                                <div class="info-label">Partner</div>
                                <div class="info-value">${escapeHtml(so.nama_partner || '-')}</div>
                            </div>
                            <div>
                                <div class="info-label">SBU</div>
                                <div class="info-value">${escapeHtml(so.nama_sbu || '-')}</div>
                            </div>
                            <div>
                                <div class="info-label">Nama Proyek</div>
                                <div class="info-value">${escapeHtml(so.nama_proyek || '-')}</div>
                            </div>
                            <div>
                                <div class="info-label">Tanggal SO</div>
                                <div class="info-value">${so.tanggal_so ? new Date(so.tanggal_so).toLocaleDateString('id-ID') : '-'}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="shipping-box">
                        <div class="section-title" style="margin-top:0;">Pengiriman</div>
                        <div class="grid-2">
                            <div>
                                <div class="info-label">Nomor Resi</div>
                                <div class="info-value">${escapeHtml(so.nomor_resi || '-')}</div>
                            </div>
                            <div>
                                <div class="info-label">Jasa Pengiriman</div>
                                <div class="info-value">${escapeHtml(so.jasa_pengiriman || '-')}</div>
                            </div>
                            <div>
                                <div class="info-label">Nomor BPB</div>
                                <div class="info-value">${escapeHtml(so.nomor_bpb || '-')}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="section">
                        <div class="section-title">History Tracking</div>
                        ${trackingHtml || '<div class="no-data">Belum ada history tracking</div>'}
                    </div>
                </div>
                
                <div class="footer">
                    Dicetak: ${new Date().toLocaleString('id-ID')}
                </div>
            </div>
        </body>
        </html>
    `);
    
    printWindow.document.close();
    
    // Tunggu semua gambar selesai loading sebelum print
    function waitForImagesAndPrint() {
        const images = printWindow.document.querySelectorAll('img');
        let imagesLoaded = 0;
        const totalImages = images.length;
        
        if (totalImages === 0) {
            printWindow.print();
            return;
        }
        
        images.forEach(function(img) {
            if (img.complete) {
                imagesLoaded++;
                if (imagesLoaded === totalImages) {
                    printWindow.print();
                }
            } else {
                img.addEventListener('load', function() {
                    imagesLoaded++;
                    if (imagesLoaded === totalImages) {
                        printWindow.print();
                    }
                });
                img.addEventListener('error', function() {
                    imagesLoaded++;
                    if (imagesLoaded === totalImages) {
                        printWindow.print();
                    }
                });
            }
        });
    }
    
    setTimeout(waitForImagesAndPrint, 500);
}
// Update tombol print
$(document).on('click', '#btn-print-modal', function() {
    printModalToPDF();
});

$(document).on('click', '#btn-send-wa-modal', function() {
    const btn = this;
    if (btn.disabled) return;
    
    const waNumber = btn.getAttribute('data-wa-number');
    const soNumber = btn.getAttribute('data-so-number');
    const noPenawaran = btn.getAttribute('data-no-penawaran');
    const namaProyek = btn.getAttribute('data-nama-proyek');
    const status = btn.getAttribute('data-status');
    
    if (!waNumber) {
        Swal.fire('Error', 'Nomor WA tidak tersedia', 'error');
        return;
    }
    
    // Status label mapping
    const statusLabel = {
        'down_payment': 'Down Payment',
        'full_payment': 'Full Payment',
        'packing': 'Packing',
        'on_shipment': 'On Shipment',
        'completed': 'Completed/Delivered',
        'canceled': 'Canceled'
    }[status] || status;
    
    // Buat pesan WhatsApp
    const message = `*INFORMASI SALES ORDER*\n\n` +
        `*Nomor SO:* ${soNumber}\n` +
        `*No. Penawaran:* ${noPenawaran}\n` +
        `*Nama Proyek:* ${namaProyek}\n` +
        `*Status:* ${statusLabel}\n\n` +
        `Terima kasih atas kerja samanya.`;
    
    const encodedMessage = encodeURIComponent(message);
    window.open(`https://wa.me/${waNumber}?text=${encodedMessage}`, '_blank');
});
    </script>
    @endpush
</x-app-layout>