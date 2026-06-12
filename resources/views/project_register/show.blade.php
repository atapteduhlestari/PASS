{{-- resources/views/project_register/show.blade.php --}}
<x-app-layout>
<x-slot name="header">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-gray-800 leading-tight">
                    Detail Project Register
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">
                    Informasi lengkap project register
                </p>
            </div>
        </div>
        
    </div>
</x-slot>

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
        .info-value.muted { color: #94a3b8; font-style: italic; font-weight: 400; }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            border: 1.5px solid;
        }
        .status-pill-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }

        .status-invoice      { background:#dbeafe; color:#1e40af; border-color:#bfdbfe; }
        .status-down_payment { background:#fef9c3; color:#854d0e; border-color:#fde68a; }
        .status-full_payment { background:#dcfce7; color:#14532d; border-color:#bbf7d0; }
        .status-packing      { background:#ede9fe; color:#5b21b6; border-color:#ddd6fe; }
        .status-on_shipment  { background:#ffe4e6; color:#9f1239; border-color:#fecdd3; }
        .status-completed    { background:#22c55e; color:#ffffff; border-color:#16a34a; }
        .status-canceled     { background:#fee2e2; color:#7f1d1f; border-color:#fecaca; }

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
        .items-table tfoot tr td {
            padding: 8px 12px;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            border-bottom: none;
        }
        .items-table tfoot tr:last-child td {
            font-size: 15px;
            font-weight: 800;
            color: #1e40af;
            padding-top: 12px;
            border-top: 2px solid #bfdbfe;
        }

        /* Documents table */
        .documents-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .documents-table th {
            padding: 8px 10px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid #e2e8f0;
        }
        .documents-table td {
            padding: 10px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        /* Summary panel */
        .show-summary {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            border-radius: 14px;
            padding: 20px 24px;
            color: white;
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
        .btn-back    { background:#f1f5f9; color:#475569; }
        .btn-back:hover { background:#e2e8f0; }
        .btn-edit    { background:#fffbeb; color:#d97706; border:1.5px solid #fde68a; }
        .btn-edit:hover { background:#fef3c7; }
        .btn-print   { background:#f0fdf4; color:#15803d; border:1.5px solid #bbf7d0; }
        .btn-print:hover { background:#dcfce7; }
        .btn-update-status { background:#2563eb; color:#fff; }
        .btn-update-status:hover { background:#1d4ed8; }
        .btn-upload { background:#2563eb; color:#fff; padding:6px 16px; border-radius:8px; font-size:12px; }
        .btn-upload:hover { background:#1d4ed8; }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Header with Actions --}}
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Detail Project Register</h1>
                <div class="flex gap-2">
                    <a href="{{ route('admin-proyek.projects.index') }}" class="action-btn btn-back">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>
                    <a href="{{ route('admin-proyek.projects.edit', $project->slug) }}" class="action-btn btn-edit">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                    <!-- <button onclick="window.print()" class="action-btn btn-print">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print
                    </button> -->
                </div>
            </div>

            {{-- Informasi Dasar Project --}}
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #e0f2fe; color: #0369a1;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">Informasi Dasar Project</h3>
            <p class="show-subtitle">Data utama project register</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Left Column --}}
        <div class="space-y-4">
            <div>
                <div class="info-label">Project Register ID</div>
                <div class="info-value">{{ $project->projectreg_code }}</div>
            </div>
            
            <div>
                <div class="info-label">Nama Project</div>
                <div class="info-value">{{ $project->projectreg_name }}</div>
            </div>

            <div>
                <div class="info-label">Sumber Informasi Project</div>
                <div class="info-value">
                  @php
    // Mapping untuk Sumber Informasi Proyek
    $tipeInfo = [
        'B' => ['class' => 'status-bci', 'text' => 'BCI Asia'],
        'O' => ['class' => 'status-other', 'text' => 'Other'],
        'L' => ['class' => 'status-lpse', 'text' => 'LPSE'],
        'W' => ['class' => 'status-website', 'text' => 'Website'],
        'S' => ['class' => 'status-sosmed', 'text' => 'Sosial Media'],
    ];
    
    $defaultTipe = ['class' => 'status-default', 'text' => '-'];
    $currentTipe = $tipeInfo[$project->projectreg_type] ?? $defaultTipe;
    $tipeClass = $currentTipe['class'];
    $tipeText = $currentTipe['text'];
@endphp
                    <span class="status-pill {{ $tipeClass }}">
                        <span class="status-pill-dot"></span>
                        {{ $tipeText }}
                    </span>
                </div>
            </div>

            @if($project->projectreg_type == 'B')
            <div>
                <div class="info-label">BCI ID</div>
                <div class="info-value">{{ $project->bci_id_manual ?? $project->bci_id ?? '-' }}</div>
            </div>

            <div>
                <div class="info-label">BCI Stage</div>
                <div class="info-value">
                    @if($project->bci)
                        {{ $project->bci->bci_stage }}%
                    @else
                        -
                    @endif
                </div>
            </div>

            <div>
                <div class="info-label">BCI Status</div>
                <div class="info-value">
                    @if($project->bciStatus)
                        <span class="badge badge-primary">{{ $project->bciStatus->bci_status_name }}</span>
                    @else
                        -
                    @endif
                </div>
            </div>
            @endif

            <div>
                <div class="info-label">Catatan</div>
                <div class="info-value">{{ $project->catatan ?? '-' }}</div>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="space-y-4">
            <div>
                <div class="info-label">Alamat Proyek</div>
                <div class="info-value">{{ $project->alamat_proyek ?? '-' }}</div>
            </div>

            <div>
                <div class="info-label">Wilayah Proyek</div>
                <div class="info-value">{{ $project->kode_wilayah_id}} - {{ $project->wilayah->nama ?? '-' }}</div>
            </div>
            <div>
                <div class="info-label">Luas Proyek</div>
                <div class="info-value">{{ $project->luas_proyek}}  m²</div>
            </div>

            <div>
    <div class="info-label">Partner Wilayah</div>
    <div class="info-value">
        {{ $project->partnerWilayah->nama_perusahaan ?? '-' }}
    </div>
</div>

            <div>
                <div class="info-label">Collaboration</div>
                <div class="info-value">
                    @php
                        $collabClass = match($project->collaboration) {
                            'C' => 'status-invoice',
                            'N' => 'status-canceled',
                            'P' => 'status-down_payment',
                            default => 'status-default'
                        };
                        $collabText = match($project->collaboration) {
                            'C' => 'Kolaborasi',
                            'N' => 'Tidak',
                            'P' => 'Proses',
                            default => '-'
                        };
                    @endphp
                    <span class="status-pill {{ $collabClass }}">
                        <span class="status-pill-dot"></span>
                        {{ $collabText }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Estimasi Nilai Proyek --}}
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #fef9c3; color: #854d0e;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">Estimasi Proyek</h3>
            <p class="show-subtitle">Perkiraan nilai dan timeline</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <div class="info-label">Estimasi Biaya</div>
            <div class="info-value font-semibold text-blue-700 text-lg">
                {{ $project->estimate_value ? 'Rp ' . number_format($project->estimate_value, 0, ',', '.') : '-' }}
            </div>
        </div>

        <div>
            <div class="info-label">Estimasi Construction Date (Start)</div>
            <div class="info-value">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-gray-700">
                        {{ $project->estimate_const_start ? \Carbon\Carbon::parse($project->estimate_const_start)->format('d/m/Y') : '-' }}
                    </span>
                </div>
            </div>
        </div>

        <div>
            <div class="info-label">Estimasi Construction Date (End)</div>
            <div class="info-value">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-gray-700">
                        {{ $project->estimate_const_end ? \Carbon\Carbon::parse($project->estimate_const_end)->format('d/m/Y') : '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Durasi (Opsional) --}}
    @if($project->estimate_const_start && $project->estimate_const_end)
        @php
            $start = \Carbon\Carbon::parse($project->estimate_const_start);
            $end = \Carbon\Carbon::parse($project->estimate_const_end);
            $duration = $start->diffInDays($end);
        @endphp
        <div class="mt-4 pt-4 border-t border-gray-200">
            <div class="flex items-center justify-end gap-2">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-sm text-gray-600">Durasi: </span>
                <span class="text-sm font-semibold text-blue-600">{{ $duration }} hari</span>
            </div>
        </div>
    @endif
</div>

{{-- Suggested Product --}}
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #d1fae5; color: #065f46;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">Suggested Product</h3>
            <p class="show-subtitle">Produk yang disarankan untuk project</p>
        </div>
    </div>
    
    <div>
        @if($project->suggested_product)
            @php
                $products = explode(', ', $project->suggested_product);
            @endphp
            <div class="space-y-1">
                @foreach($products as $product)
                    <div class="text-sm text-gray-700 py-1">
                        • {{ $product }}
                    </div>
                @endforeach
            </div>
        @else
            <span class="text-gray-500">-</span>
        @endif
    </div>
</div>

{{-- Project Stakeholders --}}
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #fef9c3; color: #854d0e;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">Project Stakeholders</h3>
            <p class="show-subtitle">Para pemangku kepentingan dalam project (Owner, Arsitek, Kontraktor)</p>
        </div>
    </div>
    
    {{-- Button Kirim Semua Pipeline (tetap di atas, untuk semua stakeholder) --}}
    @php
        // Cek apakah semua stakeholder sudah terkirim
        $allSent = true;
        foreach($project->stakeholders as $stakeholder) {
            if($stakeholder->send_status != 'S') {
                $allSent = false;
                break;
            }
        }
    @endphp
    
    @if(!$allSent && $project->stakeholders->count() > 0)
        <div class="mb-4 flex justify-end">
            <button type="button" 
                    id="btnSendAllPipeline"
                    onclick="sendAllToPipeline({{ $project->id }})"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Kirim Semua Pipeline
            </button>
        </div>
    @endif

    {{-- ========== 1. OWNER ========== --}}
    @php
        $ownerStakeholders = $project->stakeholders->filter(function($stakeholder) {
            return $stakeholder->customer && $stakeholder->customer->customerType && 
                   $stakeholder->customer->customerType->kelompok == 'owner';
        });
    @endphp
    
    @if($ownerStakeholders->count() > 0)
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-indigo-50 px-4 py-2 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <h4 class="font-semibold text-gray-800">Owner / Pemilik Proyek</h4>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="documents-table w-full" style="min-width: 800px;">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama Perusahaan</th>
                        <th width="15%">PIC</th>
                        <th width="10%">Type</th>
                        <th width="15%">Partner</th>
                        <th width="10%">SBU</th>
                        <th width="15%">Wilayah</th>
                        <th width="10%">Status Kirim</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ownerStakeholders as $index => $stakeholder)
                        @php
                            $customer = $stakeholder->customer;
                            $partner = $customer->partner;
                            $kodeWilayah = '';
                            if ($partner && $partner->kode_partner) {
                                $kodeWilayah = substr($partner->kode_partner, 0, 5);
                            }
                            $wilayah = '-';
                            if ($partner) {
                                $provinsi = $partner->provinsi ? $partner->provinsi->nama : '';
                                $kabupaten = $partner->kabupaten ? $partner->kabupaten->nama : '';
                                if ($provinsi && $kabupaten) {
                                    $wilayah = $kabupaten . ', ' . $provinsi;
                                } elseif ($provinsi) {
                                    $wilayah = $provinsi;
                                } elseif ($kabupaten) {
                                    $wilayah = $kabupaten;
                                }
                            }
                            $displayWilayah = $kodeWilayah ? $kodeWilayah . ' - ' . $wilayah : $wilayah;
                        @endphp
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="font-medium">{{ $customer->company_name ?? $customer->customer_name ?? '-' }}</td>
                            <td>{{ $customer->customer_name ?? '-' }}</td>
                            <td><span class="badge badge-default">{{ $customer->customerType->name ?? '-' }}</span></td>
                            <td>{{ $partner->nama_perusahaan ?? '-' }}</td>
                            <td>{{ $customer->sbuKoordinator->nama_sbu ?? '-' }}</td>
                            <td>{{ $displayWilayah }}</td>
                            <td class="text-center">
                                @if($stakeholder->send_status == 'S')
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Terkirim
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-700 rounded-lg text-xs font-medium">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Belum
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ========== 2. ARSITEK / CONSULTANT ========== --}}
    @php
        $arsitekStakeholders = $project->stakeholders->filter(function($stakeholder) {
            return $stakeholder->customer && $stakeholder->customer->customerType && 
                   $stakeholder->customer->customerType->kelompok == 'arsitek';
        });
    @endphp
    
    @if($arsitekStakeholders->count() > 0)
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-emerald-50 px-4 py-2 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <h4 class="font-semibold text-gray-800">Arsitek / Consultant</h4>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="documents-table w-full" style="min-width: 800px;">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama Perusahaan</th>
                        <th width="15%">PIC</th>
                        <th width="10%">Type</th>
                        <th width="15%">Partner</th>
                        <th width="10%">SBU</th>
                        <th width="15%">Wilayah</th>
                        <th width="10%">Status Kirim</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($arsitekStakeholders as $index => $stakeholder)
                        @php
                            $customer = $stakeholder->customer;
                            $partner = $customer->partner;
                            $kodeWilayah = '';
                            if ($partner && $partner->kode_partner) {
                                $kodeWilayah = substr($partner->kode_partner, 0, 5);
                            }
                            $wilayah = '-';
                            if ($partner) {
                                $provinsi = $partner->provinsi ? $partner->provinsi->nama : '';
                                $kabupaten = $partner->kabupaten ? $partner->kabupaten->nama : '';
                                if ($provinsi && $kabupaten) {
                                    $wilayah = $kabupaten . ', ' . $provinsi;
                                } elseif ($provinsi) {
                                    $wilayah = $provinsi;
                                } elseif ($kabupaten) {
                                    $wilayah = $kabupaten;
                                }
                            }
                            $displayWilayah = $kodeWilayah ? $kodeWilayah . ' - ' . $wilayah : $wilayah;
                        @endphp
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="font-medium">{{ $customer->company_name ?? $customer->customer_name ?? '-' }}</td>
                            <td>{{ $customer->customer_name ?? '-' }}</td>
                            <td><span class="badge badge-default">{{ $customer->customerType->name ?? '-' }}</span></td>
                            <td>{{ $partner->nama_perusahaan ?? '-' }}</td>
                            <td>{{ $customer->sbuKoordinator->nama_sbu ?? '-' }}</td>
                            <td>{{ $displayWilayah }}</td>
                            <td class="text-center">
                                @if($stakeholder->send_status == 'S')
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Terkirim
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-700 rounded-lg text-xs font-medium">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Belum
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ========== 3. KONTRAKTOR ========== --}}
    @php
        $kontraktorStakeholders = $project->stakeholders->filter(function($stakeholder) {
            return $stakeholder->customer && $stakeholder->customer->customerType && 
                   $stakeholder->customer->customerType->kelompok == 'contractor';
        });
    @endphp
    
    @if($kontraktorStakeholders->count() > 0)
    <div class="mb-6 border rounded-lg overflow-hidden">
        <div class="bg-amber-50 px-4 py-2 border-b">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <h4 class="font-semibold text-gray-800">Kontraktor</h4>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="documents-table w-full" style="min-width: 800px;">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama Perusahaan</th>
                        <th width="15%">PIC</th>
                        <th width="10%">Type</th>
                        <th width="15%">Partner</th>
                        <th width="10%">SBU</th>
                        <th width="15%">Wilayah</th>
                        <th width="10%">Status Kirim</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kontraktorStakeholders as $index => $stakeholder)
                        @php
                            $customer = $stakeholder->customer;
                            $partner = $customer->partner;
                            $kodeWilayah = '';
                            if ($partner && $partner->kode_partner) {
                                $kodeWilayah = substr($partner->kode_partner, 0, 5);
                            }
                            $wilayah = '-';
                            if ($partner) {
                                $provinsi = $partner->provinsi ? $partner->provinsi->nama : '';
                                $kabupaten = $partner->kabupaten ? $partner->kabupaten->nama : '';
                                if ($provinsi && $kabupaten) {
                                    $wilayah = $kabupaten . ', ' . $provinsi;
                                } elseif ($provinsi) {
                                    $wilayah = $provinsi;
                                } elseif ($kabupaten) {
                                    $wilayah = $kabupaten;
                                }
                            }
                            $displayWilayah = $kodeWilayah ? $kodeWilayah . ' - ' . $wilayah : $wilayah;
                        @endphp
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="font-medium">{{ $customer->company_name ?? $customer->customer_name ?? '-' }}</td>
                            <td>{{ $customer->customer_name ?? '-' }}</td>
                            <td><span class="badge badge-default">{{ $customer->customerType->name ?? '-' }}</span></td>
                            <td>{{ $partner->nama_perusahaan ?? '-' }}</td>
                            <td>{{ $customer->sbuKoordinator->nama_sbu ?? '-' }}</td>
                            <td>{{ $displayWilayah }}</td>
                            <td class="text-center">
                                @if($stakeholder->send_status == 'S')
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Terkirim
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-700 rounded-lg text-xs font-medium">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Belum
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
    
    @if($project->stakeholders->count() == 0)
        <p class="text-gray-500 text-sm">Tidak ada data stakeholder</p>
    @endif
</div>
            {{-- Project Documents --}}
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #ede9fe; color: #5b21b6;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">Project Documents</h3>
            <p class="show-subtitle">Dokumen-dokumen terkait project</p>
        </div>
    </div>
    
    @if($project->documents && $project->documents->count() > 0)
        <div class="overflow-x-auto">
            <table class="documents-table">
                <thead>
                     <tr>
                        <th class="text-left">Tipe Dokumen</th>
                        <th class="text-left">Nama File</th>
                        <th class="text-left">Catatan</th>  {{-- TAMBAHKAN KOLOM INI --}}
                        <th class="text-left">Aksi</th>
                     </tr>
                </thead>
                <tbody>
                    @foreach($project->documents as $doc)
                    <tr>
                        <td>{{ $doc->documentType->nama ?? '-' }}</td>
                        <td>{{ basename($doc->upload_document) }}</td>
                        <td>
                            @if($doc->catatan)
                                <span class="text-sm text-gray-600">{{ $doc->catatan }}</span>
                            @else
                                <span class="text-sm text-gray-400">-</span>
                            @endif
                        </td>  {{-- TAMBAHKAN CELL CATATAN --}}
                        <td>
                            <a href="{{ Storage::url($doc->upload_document) }}" 
                               target="_blank"
                               class="text-blue-600 hover:text-blue-900 inline-flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-500 text-sm">Tidak ada data dokumen</p>
    @endif
</div>
            {{-- Informasi Sistem --}}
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
                        <p class="show-subtitle">Data audit sistem</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="info-label">Dibuat oleh</div>
                        <div class="info-value">{{ $project->createdBy->name ?? 'System' }}</div>
                        <div class="info-value text-xs text-gray-500 mt-1">
                            {{ $project->created_at ? \Carbon\Carbon::parse($project->created_at)->format('d/m/Y H:i') : '-' }}
                        </div>
                    </div>
                    <div>
                        <div class="info-label">Diupdate oleh</div>
                        <div class="info-value">{{ $project->updatedBy->name ?? 'System' }}</div>
                        <div class="info-value text-xs text-gray-500 mt-1">
                            {{ $project->updated_at ? \Carbon\Carbon::parse($project->updated_at)->format('d/m/Y H:i') : '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function sendAllToPipeline(projectId) {
     if (!confirm('Apakah Anda yakin ingin mengirim SEMUA pipeline untuk project ini?\n\n✅ Partner Wilayah\n✅ Semua Partner dan Stakeholder\n\nData akan dikirim ke pipeline.')) {
        return;
    }
    
    const button = document.getElementById('btnSendAllPipeline');
    const originalText = button.innerHTML;
    button.innerHTML = '<svg class="animate-spin w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>Mengirim Semua...';
    button.disabled = true;
    
    fetch('{{ route("admin-proyek.projects.send-all-pipeline") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            project_id: projectId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Semua pipeline berhasil dikirim!\n\nTotal Pipeline: ${data.total_pipeline}\nTotal Stakeholder: ${data.total_stakeholder}\nTotal Dokumen: ${data.total_document}`);
            location.reload();
        } else {
            alert('Gagal mengirim: ' + (data.message || 'Unknown error'));
            button.innerHTML = originalText;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan: ' + error.message);
        button.innerHTML = originalText;
        button.disabled = false;
    });
}


function sendToPipeline(projectId, partnerId, partnerName, isPartnerWilayah = false) {
    if (!confirm(`Apakah Anda yakin ingin mengirim pipeline untuk partner "${partnerName}"?\n\nData project dan stakeholder akan dikirim ke pipeline.`)) {
        return;
    }

     console.log('Data yang dikirim:', {
        project_id: projectId,
        partner_id: partnerId,
        partner_name: partnerName,
         is_partner_wilayah: isPartnerWilayah  // ✅ TAMBAHKAN INI
    });
    
    // Tampilkan loading
    const button = event.target.closest('button');
    const originalText = button.innerHTML;
    button.innerHTML = '<svg class="animate-spin w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>Mengirim...';
    button.disabled = true;
    
    // Kirim ke server
    fetch('{{ route("admin-proyek.projects.send-to-pipeline") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            project_id: projectId,
            partner_id: partnerId,
            partner_name: partnerName,
            is_partner_wilayah: isPartnerWilayah  // ✅ TAMBAHKAN INI
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Pipeline berhasil dikirim!\n\nPartner: ${partnerName}\nPipeline ID: ${data.pipeline_id}\nStakeholder: ${data.stakeholder_count} data`);
            
            // Update status button
            button.innerHTML = '<svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Terkirim';
            button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            button.classList.add('bg-green-600');
            button.disabled = true;
            
            // Update status stakeholder
            location.reload(); // Reload untuk update status
        } else {
            alert('Gagal mengirim: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan: ' + error.message);
    })
    .finally(() => {
        if (button.innerHTML !== 'Terkirim') {
            button.innerHTML = originalText;
            button.disabled = false;
        }
    });
}
</script>
</x-app-layout>
