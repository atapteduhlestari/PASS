{{-- resources/views/penawaran/show.blade.php --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .show-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 16px;
    }
    .show-section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }
    .show-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .show-title { font-size: 15px; font-weight: 700; color: #1e293b; }
    .show-subtitle { font-size: 12px; color: #94a3b8; margin-top: 1px; }

    .info-label {
        font-size: 11px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
    }
    .info-value {
        font-size: 14px;
        color: #1e293b;
        font-weight: 500;
    }

    /* Items table */
    .items-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .items-table th {
        padding: 8px 12px;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }
    .items-table td {
        padding: 11px 12px;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .items-table tbody tr:last-child td { border-bottom: none; }
    .items-table tbody tr:hover td { background: #f8fafc; }

    /* Category section */
    .category-section {
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }
    .category-header {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        padding: 12px 20px;
        color: white;
    }
    .category-header h4 {
        font-size: 14px;
        font-weight: 700;
        margin: 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .category-subtotal {
        background: #f1f5f9;
        padding: 10px 20px;
        text-align: right;
        font-weight: 600;
        font-size: 13px;
        border-top: 1px solid #e2e8f0;
    }
    .category-subtotal span {
        color: #1e40af;
        font-size: 14px;
    }

    /* Summary panel */
    .show-summary {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        border-radius: 14px;
        padding: 20px 24px;
        color: white;
        margin-bottom: 16px;
    }
    .sum-row {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
        font-size: 13px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .sum-row:last-child { border: none; }
    .sum-row.total-row {
        font-size: 17px;
        font-weight: 800;
        padding-top: 12px;
        margin-top: 4px;
        border-top: 1.5px solid rgba(255,255,255,0.3);
    }
    .sum-label { opacity: 0.8; }

    /* Action buttons */
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s;
        border: none;
        cursor: pointer;
    }

    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .action-buttons-group {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 8px 18px;
        min-width: 110px;
        height: 38px;
        font-size: 13px;
        font-weight: 500;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        border: 1.5px solid transparent;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .action-btn svg { width: 16px; height: 16px; flex-shrink: 0; }
    .action-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
    .action-btn:active { transform: translateY(0); }

    .btn-edit { background: #eff6ff; color: #1e40af; border-color: #bfdbfe; }
    .btn-edit:hover { background: #dbeafe; border-color: #93c5fd; }
    .btn-print { background: #fef3c7; color: #92400e; border-color: #fde68a; }
    .btn-print:hover { background: #fde68a; border-color: #fcd34d; }
    .btn-laba-rugi { background: #e0f2fe; color: #0369a1; border-color: #bae6fd; }
    .btn-laba-rugi:hover { background: #bae6fd; border-color: #7dd3fc; }
    .btn-revisi { background: #fce7f3; color: #9d174d; border-color: #fbcfe8; }
    .btn-revisi:hover { background: #fbcfe8; border-color: #f9a8d4; }
    .btn-generate-so { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
    .btn-generate-so:hover { background: #dcfce7; border-color: #86efac; }
    .btn-generate-penawaran { background: #f3e8ff; color: #6b21a5; border-color: #d8b4fe; }
    .btn-generate-penawaran:hover { background: #e9d5ff; border-color: #c084fc; }
    .btn-delete { background: #fef2f2; color: #991b1b; border-color: #fecaca; }
    .btn-delete:hover { background: #fee2e2; border-color: #fca5a5; }

    .info-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        height: 38px;
        background: #f8fafc;
        color: #475569;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 500;
        border: 1px solid #e2e8f0;
    }

    .warning-badge { background: #fefce8; color: #854d0e; border-color: #fef08a; }

    @media (max-width: 768px) {
        .action-btn { min-width: auto; padding: 6px 14px; font-size: 12px; }
        .action-btn svg { width: 14px; height: 14px; }
    }

    .system-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
    }
    .system-info-item { display: flex; flex-direction: column; }
    .system-info-label {
        font-size: 10px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    .system-info-value { font-size: 13px; font-weight: 500; color: #1e293b; }
    
    .badge-main { background: #dbeafe; color: #1e40af; }
    .badge-aksesoris { background: #dcfce7; color: #166534; }
    .badge-jasa { background: #fef3c7; color: #92400e; }
    .badge-default { background: #f1f5f9; color: #475569; }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <a href="{{ route('penawaran.index') }}"
                   class="w-8 h-8 rounded-lg bg-white border border-gray-200 hover:bg-gray-50 flex items-center justify-center shadow-sm transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-xl text-gray-800 leading-tight">Detail Penawaran</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $penawaran->no_penawaran }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8 px-4 max-w-screen-xl mx-auto">
        
        {{-- Action Bar --}}
        <div class="action-bar">
            <div class="action-buttons-group">
                @php
                    $user = Auth::user();
                    $isAdmin = in_array($user->role, ['admin_pusat', 'super_admin', 'admin']);
                    $isSbu = $user->hasRole('sbu_koordinator');
                    $isOwnerPartner = ($user->partner_id == $penawaran->partner_id);
                    
                    $isPartnerTemporary = false;
                    if($penawaran->partner_id) {
                        $partner = \App\Models\Partner::find($penawaran->partner_id);
                        if($partner && $partner->partner_temporary == 'YES') {
                            $isPartnerTemporary = true;
                        }
                    }
                    
                    $canAccess = false;
                    if($isAdmin) {
                        $canAccess = true;
                    } elseif($isSbu) {
                        $canAccess = ($partner && $partner->sbu_koordinator_id == $user->sbu_id);
                    } else {
                        $canAccess = $isOwnerPartner;
                    }
                    
                    $hasSalesOrder = false;
                    if ($penawaran->projectreg_id) {
                        $pipelineCodes = \App\Models\MstPipeline::where('projectreg_id', $penawaran->projectreg_id)
                            ->whereNotNull('pipeline_code')
                            ->pluck('pipeline_code')
                            ->toArray();
                        $hasSalesOrder = \App\Models\SalesOrder::whereIn('nomor_proyek', $pipelineCodes)
                            ->where('status', '!=', 'canceled')
                            ->exists();
                    } else {
                        $hasSalesOrder = \App\Models\SalesOrder::where('no_penawaran', $penawaran->no_penawaran)
                            ->exists();
                    }

                    // Cek revisi terakhir
                    $allPenawaranSameNo = \App\Models\Penawaran::where('no_penawaran', $penawaran->no_penawaran)
                        ->where('partner_id', $penawaran->partner_id)
                        ->orderBy('revisi_penawaran', 'desc')
                        ->get();
                    
                    $maxRevisi = 0;
                    $latestPenawaranId = null;
                    foreach ($allPenawaranSameNo as $p) {
                        if ($p->revisi_penawaran !== '-' && is_numeric($p->revisi_penawaran)) {
                            $revisiAngka = (int)$p->revisi_penawaran;
                            if ($revisiAngka > $maxRevisi) {
                                $maxRevisi = $revisiAngka;
                                $latestPenawaranId = $p->id;
                            }
                        }
                    }
                    
                    if ($maxRevisi == 0) {
                        $originalPenawaran = $allPenawaranSameNo->where('revisi_penawaran', '-')->first();
                        if ($originalPenawaran) {
                            $latestPenawaranId = $originalPenawaran->id;
                        }
                    }
                    
                    $isRevisiTerakhir = ($penawaran->id == $latestPenawaranId);
                    $canEdit = $canAccess && !$hasSalesOrder;
                    $canRevisi = $canAccess && $isRevisiTerakhir && !$hasSalesOrder;
                    $canGenerateSO = $canAccess && !$hasSalesOrder;
                @endphp

                @if(!$isRevisiTerakhir && $penawaran->revisi_penawaran != '-')
                    <div class="info-badge warning-badge">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Bukan revisi terakhir (Revisi ke-{{ $penawaran->revisi_penawaran }})
                    </div>
                @endif

                @if($hasSalesOrder)
                    <div class="info-badge warning-badge">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Sales Order sudah dibuat
                    </div>
                @endif

                @if($canEdit)
                <a href="{{ route('penawaran.edit', $penawaran->slug) }}" class="action-btn btn-edit">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
                @endif

                @if($canAccess)
                <a href="{{ route('penawaran.invoice', $penawaran->slug) }}" class="action-btn btn-print" target="_blank">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak PDF
                </a>
                @endif

                @if($canAccess)
                <a href="{{ route('penawaran.laba-rugi', $penawaran->slug) }}" class="action-btn btn-laba-rugi">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    L/R
                </a>
                @endif

                @if($canRevisi)
                <a href="{{ route('penawaran.revisi', $penawaran->slug) }}" class="action-btn btn-revisi">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Buat Revisi
                </a>
                @endif

                @if($canGenerateSO)
                <button id="btn-generate-so" class="action-btn btn-generate-so">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Generate SO
                </button>
                @endif

                @if(!$hasSalesOrder && $canAccess)
                <button type="button" 
                    onclick="openModalGeneratePenawaran('{{ $penawaran->slug }}', '{{ $penawaran->no_penawaran }}', '{{ addslashes($penawaran->nama_proyek) }}')"
                    class="action-btn btn-generate-penawaran">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/>
                    </svg>
                    Copy Ke Penawaran Baru
                </button>
                @endif

                <a href="{{ route('pipeline.show', $penawaran->pipeline->slug ?? '#') }}" 
                   class="action-btn" style="background: #ecfdf5; color: #065f46; border:1.5px solid #a7f3d0;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Lihat Pipeline
                </a>

                @if($canEdit)
                <a href="#" 
                   onclick="event.preventDefault(); if(confirm('Yakin hapus?')) document.getElementById('delete-form').submit();"
                   class="action-btn btn-delete">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus
                </a>
                <form id="delete-form" action="{{ route('penawaran.destroy', $penawaran->slug) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
                @endif
            </div>
        </div>

        {{-- ==================== INFORMASI PENAWARAN + CATATAN ==================== --}}
        <div class="show-card">
            <div class="show-section-header">
                <div class="show-icon" style="background: #e0f2fe; color: #0369a1;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="show-title">Informasi Penawaran</h3>
                    <p class="show-subtitle">Data utama penawaran</p>
                </div>
            </div>

            @if($penawaran->pipeline && $penawaran->pipeline->partner && $penawaran->pipeline->partner->partner_temporary == 'YES')
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4 rounded-md">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-yellow-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span class="text-sm font-medium text-yellow-700">Partner Temporary</span>
                </div>
            </div>
            @endif
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                <div>
                    <div class="info-label">No. Penawaran</div>
                    <div class="info-value">{{ $penawaran->no_penawaran }}</div>
                </div>
                <div>
                    <div class="info-label">Tanggal</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($penawaran->tanggal_penawaran)->format('d/m/Y') }}</div>
                </div>
                <div>
                    <div class="info-label">Tipe</div>
                    <div class="info-value">{{ $penawaran->tipe_penawaran ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">Revisi ke</div>
                    <div class="info-value">{{ $penawaran->revisi_penawaran ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">Wilayah</div>
                    <div class="info-value">{{ $penawaran->wilayah->nama ?? '-' }}</div>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-gray-200">
                <div class="flex items-center gap-2 mb-3">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <div class="info-label mb-0">Catatan</div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm">{{ $penawaran->catatan ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- ==================== INFORMASI PROYEK ==================== --}}
        <div class="show-card">
            <div class="show-section-header">
                <div class="show-icon" style="background: #dcfce7; color: #166534;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="show-title">Informasi Proyek</h3>
                    <p class="show-subtitle">Data proyek terkait</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <div class="info-label">No. Proyek</div>
                    <div class="info-value">{{ $penawaran->no_proyek ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">Nama Proyek</div>
                    <div class="info-value font-semibold">{{ $penawaran->nama_proyek ?? '-' }}</div>
                </div>
                <div class="md:col-span-2">
                    <div class="info-label">Info Proyek</div>
                    <div class="info-value">
                        @php
                            $infoProyekText = match($penawaran->info_proyek) {
                                'B' => 'BCI Asia',
                                'Other', 'O' => 'Other',
                                'S' => 'Sosial Media',
                                'W' => 'Website',
                                'L', 'LPSE' => 'LPSE',
                                default => '-'
                            };
                        @endphp
                        {{ $infoProyekText }}
                    </div>
                </div>
                <div class="md:col-span-2">
                    <div class="info-label">Perihal Penawaran</div>
                    <div class="info-value">{{ $penawaran->perihal_penawaran ?? '-' }}</div>
                </div>
            </div>
        </div>

        {{-- ==================== INFORMASI CUSTOMER ==================== --}}
        <div class="show-card">
            <div class="show-section-header">
                <div class="show-icon" style="background: #fef9c3; color: #854d0e;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="show-title">Informasi Customer</h3>
                    <p class="show-subtitle">Data penerima penawaran</p>
                </div>
            </div>
            
            @php
                $customer = null;
                if ($penawaran->customer_id) {
                    try {
                        $customer = \App\Models\Customer::find((int) $penawaran->customer_id);
                    } catch (\Exception $e) {
                        $customer = null;
                    }
                }
            @endphp
            
            @if($customer)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <div class="info-label">Perusahaan</div>
                    <div class="info-value font-bold">{{ $customer->company_name ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">Contact Person</div>
                    <div class="info-value">{{ $penawaran->up ?? $customer->customer_name ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">No. HP / Telepon</div>
                    <div class="info-value">{{ $penawaran->nomor_hp ?? $customer->phone ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $customer->email ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">NPWP</div>
                    <div class="info-value">{{ $penawaran->npwp ?? $customer->npwp ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">Alamat</div>
                    <div class="info-value">{{ $penawaran->alamat ?? $customer->address ?? '-' }}</div>
                </div>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <div class="info-label">Kepada</div>
                    <div class="info-value">{{ $penawaran->penawaran_kepada ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">UP</div>
                    <div class="info-value">{{ $penawaran->up ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">No. HP</div>
                    <div class="info-value">{{ $penawaran->nomor_hp ?? '-' }}</div>
                </div>
                <div class="md:col-span-2">
                    <div class="info-label">Alamat</div>
                    <div class="info-value">{{ $penawaran->alamat ?? '-' }}</div>
                </div>
            </div>
            @endif
        </div>

        {{-- ==================== DETAIL PRODUK PER KATEGORI ==================== --}}
        @php
            // Grouping details by kategori
            $groupedDetails = $penawaran->details->groupBy(function($item) {
                return $item->kategori ?? ($item->jenis_produk ?? 'Lainnya');
            });
        @endphp

        <div class="show-card">
            <div class="show-section-header">
                <div class="show-icon" style="background: #f1f5f9; color: #334155;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="show-title">Detail Produk</h3>
                    <p class="show-subtitle">Daftar produk yang ditawarkan (per kategori)</p>
                </div>
            </div>
            
            @forelse($groupedDetails as $kategori => $items)
                @php
                    $subtotalKategori = $items->sum('jumlah');
                    $categoryBadgeClass = match(strtolower($kategori)) {
                        'main' => 'badge-main',
                        'aksesoris' => 'badge-aksesoris',
                        'jasa' => 'badge-jasa',
                        default => 'badge-default'
                    };
                @endphp
                
                <div class="category-section">
                    <div class="category-header">
                        <h4>
                            <span>
                                📦 {{ strtoupper($kategori) }}
                                <span class="ml-2 px-2 py-0.5 rounded-full text-xs {{ $categoryBadgeClass }}" style="background: rgba(255,255,255,0.2); color: white;">
                                    {{ count($items) }} item
                                </span>
                            </span>
                        </h4>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 40px;">No</th>
                                    <th>Kode Produk</th>
                                    <th>Nama Produk</th>
                                    <th style="width: 80px;">Unit</th>
                                    <th class="text-right" style="width: 130px;">Price List (Rp)</th>
                                    <th class="text-right" style="width: 130px;">HPP (Rp)</th>
                                    <th class="text-right" style="width: 80px;">Qty</th>
                                    <th class="text-right" style="width: 80px;">Diskon %</th>
                                    <th class="text-right" style="width: 130px;">Diskon Rp</th>
                                    <th class="text-right" style="width: 150px;">Total (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $index => $detail)
                                @php
                                    $product = \App\Models\Product::find($detail->product_id);
                                    $hpp = $product->hpp ?? $detail->hpp_produk ?? 0;
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="font-mono text-sm">{{ $detail->kode_produk }}</td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <span class="font-medium">{{ $detail->nama_produk }}</span>
                                            @if($detail->tipe_produk == 'main')
                                                <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-medium bg-blue-100 text-blue-700">Main</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ $detail->unit ?? '-' }}</td>
                                    <td class="text-right">{{ number_format($detail->harga, 0, ',', '.') }}</td>
                                    <td class="text-right">{{ number_format($hpp, 0, ',', '.') }}</td>
                                    <td class="text-right">{{ number_format($detail->qty, 0, ',', '.') }}</td>
                                    <td class="text-right">{{ $detail->diskon_persen ? number_format($detail->diskon_persen, 0) . '%' : '0%' }}</td>
                                    <td class="text-right">{{ $detail->diskon_nominal ? number_format($detail->diskon_nominal, 0, ',', '.') : 'Rp 0' }}</td>
                                    <td class="text-right font-semibold text-blue-700">{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="category-subtotal">
                        Subtotal {{ strtoupper($kategori) }} : 
                        <span>Rp {{ number_format($subtotalKategori, 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <p>Belum ada produk dalam penawaran ini</p>
                </div>
            @endforelse
        </div>

        {{-- ==================== NILAI PENAWARAN ==================== --}}
        <div class="show-summary">
            <h3 class="text-white font-bold mb-4 text-base">Nilai Penawaran</h3>
            
            <div class="sum-row">
                <span class="sum-label">Sub Total</span>
                <span>Rp {{ number_format($penawaran->sub_total, 0, ',', '.') }}</span>
            </div>
            
            <div class="sum-row">
                <span class="sum-label">Diskon</span>
                <span>- Rp {{ number_format($penawaran->diskon_header, 0, ',', '.') }}</span>
            </div>
            
            <div class="sum-row">
                <span class="sum-label">Harga Setelah Diskon</span>
                <span>Rp {{ number_format($penawaran->harga_diskon, 0, ',', '.') }}</span>
            </div>
            
            <div class="sum-row">
                <span class="sum-label">PPN 11%</span>
                <span>Rp {{ number_format($penawaran->ppn, 0, ',', '.') }}</span>
            </div>
            
            <div class="sum-row total-row">
                <span class="sum-label">TOTAL</span>
                <span class="font-bold">Rp {{ number_format($penawaran->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- ==================== INFORMASI SISTEM ==================== --}}
        <div class="show-card">
            <div class="show-section-header">
                <div class="show-icon" style="background: #f1f5f9; color: #475569;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="show-title">Informasi Sistem</h3>
                    <p class="show-subtitle">Data pembuat dan pengubah</p>
                </div>
            </div>
            
            <div class="system-info-grid">
                <div class="system-info-item">
                    <span class="system-info-label">Dibuat oleh</span>
                    <span class="system-info-value">
                        @if($penawaran->creator)
                            {{ $penawaran->creator->name }}
                        @else
                            {{ $penawaran->user_create ?? '-' }}
                        @endif
                    </span>
                </div>
                <div class="system-info-item">
                    <span class="system-info-label">Tanggal dibuat</span>
                    <span class="system-info-value">
                        {{ $penawaran->created_at ? \Carbon\Carbon::parse($penawaran->created_at)->format('d/m/Y H:i:s') : '-' }}
                    </span>
                </div>
                <div class="system-info-item">
                    <span class="system-info-label">Terakhir diubah oleh</span>
                    <span class="system-info-value">
                        @if($penawaran->updater)
                            {{ $penawaran->updater->name }}
                        @elseif($penawaran->user_update)
                            {{ $penawaran->user_update }}
                        @else
                            -
                        @endif
                    </span>
                </div>
                <div class="system-info-item">
                    <span class="system-info-label">Tanggal diubah</span>
                    <span class="system-info-value">
                        {{ $penawaran->updated_at ? \Carbon\Carbon::parse($penawaran->updated_at)->format('d/m/Y H:i:s') : '-' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="mt-8 text-center text-xs text-gray-400 border-t border-gray-200 pt-6">
            <p>Dokumen ini dicetak pada {{ now()->format('d F Y H:i:s') }}</p>
            <p class="mt-1">No. Penawaran: {{ $penawaran->no_penawaran }}</p>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnGenerate = document.getElementById('btn-generate-so');
        
        if (btnGenerate) {
            btnGenerate.addEventListener('click', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Memeriksa...',
                    text: 'Mohon tunggu, sedang memeriksa apakah penawaran ini sudah dibuatkan Sales Order',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                fetch('{{ route("penawaran.check-generate-so", $penawaran->slug) }}')
                    .then(response => response.json())
                    .then(data => {
                        if (data.can_generate) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Bisa Generate',
                                text: 'Penawaran ini belum memiliki Sales Order. Mengarahkan ke form...',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = '{{ route("penawaran.generate-so", $penawaran->slug) }}';
                            });
                        } else {
                            let statusHtml = '';
                            if (data.existing_so) {
                                const statusClass = data.existing_so.status === 'canceled' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700';
                                statusHtml = `
                                    <div class="mt-3 p-3 bg-gray-100 rounded-lg text-left">
                                        <p class="font-semibold text-gray-700">Sales Order yang sudah ada:</p>
                                        <p><strong>Nomor SO:</strong> ${data.existing_so.nomor_so}</p>
                                        <p><strong>Status:</strong> <span class="inline-block px-2 py-1 rounded-full text-xs ${statusClass}">${data.existing_so.status_label}</span></p>
                                        <p><strong>Tanggal SO:</strong> ${data.existing_so.tanggal_so || '-'}</p>
                                    </div>
                                    <p class="mt-3 text-sm text-gray-500">Tidak dapat generate ulang untuk nomor penawaran yang sama.</p>
                                `;
                            } else {
                                statusHtml = '<p class="mt-3 text-sm text-gray-500">Tidak dapat generate ulang untuk nomor penawaran yang sama.</p>';
                            }
                            
                            Swal.fire({
                                icon: 'error',
                                title: 'Tidak Dapat Generate Sales Order',
                                html: `
                                    <p>Penawaran dengan nomor <strong class="text-blue-600">{{ $penawaran->no_penawaran }}</strong> sudah memiliki Sales Order:</p>
                                    ${statusHtml}
                                `,
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#3085d6'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat memeriksa data. Silakan coba lagi.',
                            confirmButtonText: 'OK'
                        });
                    });
            });
        }
        
        @if(session('error_generate'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal Generate Sales Order',
                html: `{!! session('error_generate') !!}`,
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6'
            });
        @endif
    });
    </script>

    @include('penawaran.partials.modal-generate-penawaran')
    @endpush
</x-app-layout>