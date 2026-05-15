{{-- resources/views/daftar_projects/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Detail Project
        </h2>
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
            {{-- Header with Actions --}}
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Detail Project</h1>
                <div class="flex gap-2">
                    <a href="{{ route('partnership.daftar_projects.index') }}" class="action-btn btn-back">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </a>
                    <button onclick="window.print()" class="action-btn btn-print">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print
                    </button>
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
                    <div>
                        <div class="info-label">Project Code</div>
                        <div class="info-value">{{ $project->projectreg_code }}</div>
                    </div>
                    <div>
                        <div class="info-label">Project Name</div>
                        <div class="info-value">{{ $project->projectreg_name }}</div>
                    </div>
                    <div>
                        <div class="info-label">Tipe Project</div>
                        <div class="info-value">
                            @php
                                $tipeClass = $project->projectreg_type == 'B' ? 'status-invoice' : 'status-down_payment';
                                $tipeText = $project->projectreg_type == 'B' ? 'BCI Asia' : 'Other';
                            @endphp
                            <span class="status-pill {{ $tipeClass }}" style="padding: 3px 10px;">
                                <span class="status-pill-dot"></span>
                                {{ $tipeText }}
                            </span>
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

            {{-- Informasi Lokasi --}}
            <div class="show-card">
                <div class="show-section-header">
                    <div class="show-icon" style="background: #f1f5f9; color: #334155;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="show-title">Informasi Lokasi</h3>
                        <p class="show-subtitle">Alamat dan wilayah project</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="info-label">Alamat Proyek</div>
                        <div class="info-value">{{ $project->alamat_proyek ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="info-label">Wilayah</div>
                        <div class="info-value">{{ $project->wilayah->nama ?? '-' }}</div>
                    </div>
                </div>
            </div>

           @if($project->projectreg_type == 'B')
{{-- BCI Information --}}
<div class="show-card">
    <div class="show-section-header">
        <div class="show-icon" style="background: #dcfce7; color: #166534;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <div>
            <h3 class="show-title">BCI Information</h3>
            <p class="show-subtitle">Business Cycle Information</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <div class="info-label">BCI Stage</div>
            <div class="info-value">{{ $project->bci->bci_stage ?? '-' }}%</div>
        </div>
        <div>
            <div class="info-label">BCI Status</div>
            <div class="info-value">
                @if($project->bci)
                    <span class="status-pill" style="background: {{ $project->bci->warna }}20; color: {{ $project->bci->warna }}; border-color: {{ $project->bci->warna }}40; padding: 3px 10px;">
                        <span class="status-pill-dot"></span>
                        {{ $project->bci->bci_status }}
                    </span>
                @else
                    -
                @endif
            </div>
        </div>
    </div>
</div>
@endif

            {{-- Estimasi Nilai Proyek --}}
            <div class="show-card">
                <div class="show-section-header">
                    <div class="show-icon" style="background: #fef9c3; color: #854d0e;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="show-title">Estimasi Nilai Proyek</h3>
                        <p class="show-subtitle">Perkiraan nilai dan timeline</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="info-label">Estimasi Biaya</div>
                        <div class="info-value font-semibold">
                            {{ $project->estimate_value ? 'Rp ' . number_format($project->estimate_value, 0, ',', '.') : '-' }}
                        </div>
                    </div>
                    <div>
                        <div class="info-label">Suggested Product</div>
                        <div class="info-value">{{ $project->suggested_product ?? '-' }}</div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <div class="info-label">Estimasi Mulai</div>
                        <div class="info-value">{{ $project->estimate_const_start ? \Carbon\Carbon::parse($project->estimate_const_start)->format('d/m/Y') : '-' }}</div>
                    </div>
                    <div>
                        <div class="info-label">Estimasi Berakhir</div>
                        <div class="info-value">{{ $project->estimate_const_end ? \Carbon\Carbon::parse($project->estimate_const_end)->format('d/m/Y') : '-' }}</div>
                    </div>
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
            <p class="show-subtitle">Para pemangku kepentingan dalam project</p>
        </div>
    </div>
    
    @if($project->stakeholders && $project->stakeholders->count() > 0)
        <div class="overflow-x-auto">
            <table class="documents-table">
                <thead>
                    <tr>
                        <th class="text-left">No</th>
                        <th class="text-left">Nama Customer</th>
                        <th class="text-left">Type</th>
                        <th class="text-left">Alamat</th>
                        <th class="text-left">Partner Wilayah</th>
                        <th class="text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($project->stakeholders as $index => $stakeholder)
                        @if($stakeholder->customer)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="font-medium">
                                    {{ $stakeholder->customer->customer_name ?? $stakeholder->customer->company_name ?? '-' }}
                                    @if(!$stakeholder->is_my_customer && $isCollaboration)
                                        <span class="badge" style="background: #fef3c7; color: #92400e; font-size: 10px; padding: 2px 6px; margin-left: 4px;">
                                            Kolaborasi
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $stakeholder->customer->customerType->name ?? '-' }}</td>
                                <td>{{ $stakeholder->customer->address ?? '-' }}</td>
                                <td>{{ $stakeholder->customer->partner->nama_perusahaan ?? $stakeholder->customer->partner->name ?? '-' }}</td>
                                <td>
                                    @if($stakeholder->has_pipeline)
                                        {{-- SUDAH ADA PIPELINE - SEMUA PARTNER BISA LIHAT (kalo kolaborasi) --}}
                                        @if($stakeholder->is_my_customer || $isCollaboration)
                                            <a href="{{ route('partnership.pipeline.show', $stakeholder->pipeline->slug) }}" 
                                               class="action-btn" 
                                               style="background: #3b82f6; color: white; padding: 4px 12px; font-size: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; border-radius: 6px;">
                                                
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                
                                                <span>Lihat Pipeline</span>
                                                @if($stakeholder->pipeline->pipeline_code)
                                                    <span style="background: rgba(255,255,255,0.2); padding: 2px 6px; border-radius: 4px; font-size: 10px; margin-left: 4px;">
                                                        {{ $stakeholder->pipeline->pipeline_code }}
                                                    </span>
                                                @endif
                                            </a>
                                        @else
                                            <span class="text-gray-400 text-xs">Tidak ada akses</span>
                                        @endif
                                        
                                    @else
                                        {{-- BELUM ADA PIPELINE - HANYA PARTNER PEMILIK CUSTOMER YANG BISA GENERATE --}}
                                        @if($stakeholder->is_my_customer)
                                            <a href="{{ route('partnership.pipeline.create-from-project.unique', [
                                                    'customer_id' => $stakeholder->customer->id, 
                                                    'project_id' => $project->id
                                                ]) }}" 
                                               class="action-btn" 
                                               style="background: #10b981; color: white; padding: 4px 12px; font-size: 12px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; border-radius: 6px;">
                                                
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                                </svg>
                                                
                                                <span>Generate Pipeline</span>
                                            </a>
                                        @else
                                            <span class="text-gray-400 text-xs italic">-</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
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
                                    <th class="text-left">No</th>
                                    <th class="text-left">Jenis Dokumen</th>
                                    <th class="text-left">Nama File</th>
                                    <th class="text-left">Catatan</th>
                                    <th class="text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($project->documents as $index => $doc)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $doc->typeDoc->nama ?? '-' }}</td>
                                    <td>{{ basename($doc->upload_document) }}</td>
                                    <td>{{ $doc->catatan ?? '-' }}</td>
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

            {{-- Footer Actions --}}
            <div class="flex justify-end gap-2 mt-6">
                <a href="{{ route('partnership.daftar_projects.index') }}" class="action-btn btn-back">
                    Kembali
                </a>
                <button onclick="window.print()" class="action-btn btn-print">
                    Print
                </button>
            </div>
        </div>
    </div>
</x-app-layout>